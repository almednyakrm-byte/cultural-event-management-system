<?php

// Import database connection settings
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get input data from JSON body
$input = json_decode(file_get_contents('php://input'), true);

// Handle GET request to retrieve all tickets
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        // Prepare SQL query to select all tickets
        $stmt = $pdo->prepare('SELECT * FROM تذاكر');
        $stmt->execute();
        $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Return tickets as JSON response
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($tickets);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
    }
}

// Handle POST request to create a new ticket
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate input data
    if (!isset($input['title']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }
    
    // Sanitize input data
    $title = filter_var($input['title'], FILTER_SANITIZE_STRING);
    $description = filter_var($input['description'], FILTER_SANITIZE_STRING);
    
    try {
        // Prepare SQL query to insert new ticket
        $stmt = $pdo->prepare('INSERT INTO تذاكر (title, description) VALUES (:title, :description)');
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->execute();
        
        // Return newly created ticket as JSON response
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(['id' => $pdo->lastInsertId()]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
    }
}

// Handle GET request to retrieve a single ticket
elseif (isset($input['id']) && $_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        // Prepare SQL query to select ticket by ID
        $stmt = $pdo->prepare('SELECT * FROM تذاكر WHERE id = :id');
        $stmt->bindParam(':id', $input['id']);
        $stmt->execute();
        $ticket = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Return ticket as JSON response
        if ($ticket) {
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($ticket);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Ticket not found']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
    }
}

// Handle PUT request to update an existing ticket
elseif (isset($input['id']) && $_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if user is admin
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
    
    // Validate input data
    if (!isset($input['title']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }
    
    // Sanitize input data
    $title = filter_var($input['title'], FILTER_SANITIZE_STRING);
    $description = filter_var($input['description'], FILTER_SANITIZE_STRING);
    
    try {
        // Prepare SQL query to update ticket
        $stmt = $pdo->prepare('UPDATE تذاكر SET title = :title, description = :description WHERE id = :id');
        $stmt->bindParam(':id', $input['id']);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->execute();
        
        // Return updated ticket as JSON response
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Ticket updated successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
    }
}

// Handle DELETE request to delete a ticket
elseif (isset($input['id']) && $_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if user is admin
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
    
    try {
        // Prepare SQL query to delete ticket
        $stmt = $pdo->prepare('DELETE FROM تذاكر WHERE id = :id');
        $stmt->bindParam(':id', $input['id']);
        $stmt->execute();
        
        // Return deleted ticket as JSON response
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Ticket deleted successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
    }
}

// Return 405 Method Not Allowed for unsupported methods
else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}