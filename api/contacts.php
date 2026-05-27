<?php
// api/contacts.php
// Main API entry point — handles all CRUD operations for contacts

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight OPTIONS request (needed for CORS from the frontend)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$id     = isset($_GET['id']) ? (int) $_GET['id'] : null;

switch ($method) {
    case 'GET':
        if ($id) {
            getContact($id);
        } else {
            getContacts();
        }
        break;

    case 'POST':
        createContact();
        break;

    case 'PUT':
        if (!$id) sendError(400, 'Contact ID is required for update.');
        updateContact($id);
        break;

    case 'DELETE':
        if (!$id) sendError(400, 'Contact ID is required for deletion.');
        deleteContact($id);
        break;

    default:
        sendError(405, 'Method not allowed.');
}

// ─── Helper ────────────────────────────────────────────────────────────────

function sendError(int $code, string $message): void {
    http_response_code($code);
    echo json_encode(['success' => false, 'message' => $message]);
    exit;
}

function sendSuccess($data = null, string $message = 'OK', int $code = 200): void {
    http_response_code($code);
    $response = ['success' => true, 'message' => $message];
    if ($data !== null) $response['data'] = $data;
    echo json_encode($response);
    exit;
}

function getBody(): array {
    $raw  = file_get_contents('php://input');
    $body = json_decode($raw, true);
    return is_array($body) ? $body : [];
}

// ─── CRUD functions ────────────────────────────────────────────────────────

// GET /api/contacts.php — list all contacts (with optional search)
function getContacts(): void {
    $pdo    = getDBConnection();
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';

    if ($search !== '') {
        $like = '%' . $search . '%';
        $stmt = $pdo->prepare(
            'SELECT * FROM contacts
             WHERE first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR phone LIKE ?
             ORDER BY first_name, last_name'
        );
        $stmt->execute([$like, $like, $like, $like]);
    } else {
        $stmt = $pdo->query('SELECT * FROM contacts ORDER BY first_name, last_name');
    }

    sendSuccess($stmt->fetchAll());
}

// GET /api/contacts.php?id=1 — fetch one contact
function getContact(int $id): void {
    $pdo  = getDBConnection();
    $stmt = $pdo->prepare('SELECT * FROM contacts WHERE id = ?');
    $stmt->execute([$id]);
    $contact = $stmt->fetch();

    if (!$contact) sendError(404, 'Contact not found.');
    sendSuccess($contact);
}

// POST /api/contacts.php — create a new contact
function createContact(): void {
    $body = getBody();

    $firstName = trim($body['first_name'] ?? '');
    $lastName  = trim($body['last_name']  ?? '');
    $email     = trim($body['email']      ?? '');
    $phone     = trim($body['phone']      ?? '');
    $address   = trim($body['address']    ?? '');

    if ($firstName === '') sendError(400, 'First name is required.');
    if ($lastName  === '') sendError(400, 'Last name is required.');
    if ($email     === '') sendError(400, 'Email is required.');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) sendError(400, 'Invalid email format.');

    $pdo  = getDBConnection();

    // Check for duplicate email
    $check = $pdo->prepare('SELECT id FROM contacts WHERE email = ?');
    $check->execute([$email]);
    if ($check->fetch()) sendError(409, 'A contact with this email already exists.');

    $stmt = $pdo->prepare(
        'INSERT INTO contacts (first_name, last_name, email, phone, address)
         VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([$firstName, $lastName, $email, $phone, $address]);

    $newId = (int) $pdo->lastInsertId();
    getContact($newId); // Return the newly created contact
}

// PUT /api/contacts.php?id=1 — update a contact
function updateContact(int $id): void {
    $pdo  = getDBConnection();

    // Verify contact exists
    $check = $pdo->prepare('SELECT id FROM contacts WHERE id = ?');
    $check->execute([$id]);
    if (!$check->fetch()) sendError(404, 'Contact not found.');

    $body = getBody();

    $firstName = trim($body['first_name'] ?? '');
    $lastName  = trim($body['last_name']  ?? '');
    $email     = trim($body['email']      ?? '');
    $phone     = trim($body['phone']      ?? '');
    $address   = trim($body['address']    ?? '');

    if ($firstName === '') sendError(400, 'First name is required.');
    if ($lastName  === '') sendError(400, 'Last name is required.');
    if ($email     === '') sendError(400, 'Email is required.');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) sendError(400, 'Invalid email format.');

    // Check email uniqueness (exclude current record)
    $emailCheck = $pdo->prepare('SELECT id FROM contacts WHERE email = ? AND id != ?');
    $emailCheck->execute([$email, $id]);
    if ($emailCheck->fetch()) sendError(409, 'Another contact already uses this email.');

    $stmt = $pdo->prepare(
        'UPDATE contacts
         SET first_name = ?, last_name = ?, email = ?, phone = ?, address = ?
         WHERE id = ?'
    );
    $stmt->execute([$firstName, $lastName, $email, $phone, $address, $id]);

    getContact($id); // Return updated contact
}

// DELETE /api/contacts.php?id=1 — delete a contact
function deleteContact(int $id): void {
    $pdo  = getDBConnection();
    $stmt = $pdo->prepare('SELECT id FROM contacts WHERE id = ?');
    $stmt->execute([$id]);

    if (!$stmt->fetch()) sendError(404, 'Contact not found.');

    $del = $pdo->prepare('DELETE FROM contacts WHERE id = ?');
    $del->execute([$id]);

    sendSuccess(null, 'Contact deleted successfully.');
}
