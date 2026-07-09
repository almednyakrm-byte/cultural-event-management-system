<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get user role
$user_role = $_SESSION['user_role'];

// Check if user is admin
$is_admin = ($user_role == 'admin');

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Handle GET request
if ($method == 'GET') {
    // Get parameters
    $params = json_decode(file_get_contents('php://input'), true);

    // Validate parameters
    if (!isset($params['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Missing id parameter'));
        exit;
    }

    // Sanitize id parameter
    $id = intval($params['id']);

    // Prepare SQL query
    $stmt = $pdo->prepare('SELECT * FROM المالية WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Fetch result
    $result = $stmt->fetch();

    // Check if result exists
    if ($result) {
        http_response_code(200);
        echo json_encode($result);
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Not found'));
    }
} elseif ($method == 'POST') {
    // Get parameters
    $params = json_decode(file_get_contents('php://input'), true);

    // Validate parameters
    if (!isset($params['name']) || !isset($params['amount'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Missing name or amount parameter'));
        exit;
    }

    // Sanitize parameters
    $name = trim($params['name']);
    $amount = floatval($params['amount']);

    // Prepare SQL query
    $stmt = $pdo->prepare('INSERT INTO المالية (name, amount) VALUES (:name, :amount)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':amount', $amount);
    $stmt->execute();

    // Get inserted id
    $id = $pdo->lastInsertId();

    // Return inserted id
    http_response_code(201);
    echo json_encode(array('id' => $id));
} elseif ($method == 'PUT') {
    // Get parameters
    $params = json_decode(file_get_contents('php://input'), true);

    // Validate parameters
    if (!isset($params['id']) || !isset($params['name']) || !isset($params['amount'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Missing id, name, or amount parameter'));
        exit;
    }

    // Sanitize parameters
    $id = intval($params['id']);
    $name = trim($params['name']);
    $amount = floatval($params['amount']);

    // Check if user is admin
    if (!$is_admin) {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('UPDATE المالية SET name = :name, amount = :amount WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':amount', $amount);
    $stmt->execute();

    // Check if updated
    if ($stmt->rowCount() == 1) {
        http_response_code(200);
        echo json_encode(array('message' => 'Updated successfully'));
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Not found'));
    }
} elseif ($method == 'DELETE') {
    // Get parameters
    $params = json_decode(file_get_contents('php://input'), true);

    // Validate parameters
    if (!isset($params['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Missing id parameter'));
        exit;
    }

    // Sanitize id parameter
    $id = intval($params['id']);

    // Check if user is admin
    if (!$is_admin) {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('DELETE FROM المالية WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Check if deleted
    if ($stmt->rowCount() == 1) {
        http_response_code(200);
        echo json_encode(array('message' => 'Deleted successfully'));
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Not found'));
    }
} else {
    http_response_code(405);
    echo json_encode(array('error' => 'Method not allowed'));
}