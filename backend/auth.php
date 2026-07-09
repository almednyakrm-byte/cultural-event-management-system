<?php
// Start the session to handle user authentication
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response with their details
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    $response = array('status' => 'logged_in', 'user_id' => $user_id, 'username' => $username);
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Check if the user is attempting to register or login
if (isset($_POST['action'])) {
    $action = $_POST['action'];

    // Check if the user is attempting to register
    if ($action == 'register') {
        // Check if all required fields are present
        if (isset($_POST['username'], $_POST['email'], $_POST['password'], $_POST['confirm_password'])) {
            // Sanitize and validate user input
            $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
            $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
            $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);
            $confirm_password = filter_var($_POST['confirm_password'], FILTER_SANITIZE_STRING);

            // Check if the password and confirm password match
            if ($password == $confirm_password) {
                // Hash the password using password_hash()
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Prepare the SQL query to insert the user into the database
                $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $username, $email, $hashed_password);

                // Execute the query
                if ($stmt->execute()) {
                    // If the user is registered successfully, return a JSON response with a success message
                    $response = array('status' => 'registered', 'message' => 'User registered successfully');
                    header('Content-Type: application/json');
                    echo json_encode($response);
                } else {
                    // If there's an error registering the user, return a JSON response with an error message
                    $response = array('status' => 'error', 'message' => 'Error registering user');
                    header('Content-Type: application/json');
                    echo json_encode($response);
                }
            } else {
                // If the password and confirm password don't match, return a JSON response with an error message
                $response = array('status' => 'error', 'message' => 'Passwords do not match');
                header('Content-Type: application/json');
                echo json_encode($response);
            }
        } else {
            // If any of the required fields are missing, return a JSON response with an error message
            $response = array('status' => 'error', 'message' => 'Missing required fields');
            header('Content-Type: application/json');
            echo json_encode($response);
        }
    }

    // Check if the user is attempting to login
    elseif ($action == 'login') {
        // Check if all required fields are present
        if (isset($_POST['username'], $_POST['password'])) {
            // Sanitize and validate user input
            $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
            $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

            // Prepare the SQL query to select the user from the database
            $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->bind_param("s", $username);

            // Execute the query
            $stmt->execute();
            $result = $stmt->get_result();

            // Check if the user exists in the database
            if ($result->num_rows == 1) {
                // Fetch the user's details from the database
                $user = $result->fetch_assoc();

                // Verify the user's password using password_verify()
                if (password_verify($password, $user['password'])) {
                    // If the password is correct, log the user in and return a JSON response with their details
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $response = array('status' => 'logged_in', 'user_id' => $user['id'], 'username' => $user['username']);
                    header('Content-Type: application/json');
                    echo json_encode($response);
                } else {
                    // If the password is incorrect, return a JSON response with an error message
                    $response = array('status' => 'error', 'message' => 'Incorrect password');
                    header('Content-Type: application/json');
                    echo json_encode($response);
                }
            } else {
                // If the user doesn't exist in the database, return a JSON response with an error message
                $response = array('status' => 'error', 'message' => 'User not found');
                header('Content-Type: application/json');
                echo json_encode($response);
            }
        } else {
            // If any of the required fields are missing, return a JSON response with an error message
            $response = array('status' => 'error', 'message' => 'Missing required fields');
            header('Content-Type: application/json');
            echo json_encode($response);
        }
    }

    // Check if the user is attempting to logout
    elseif ($action == 'logout') {
        // Destroy the user's session and return a JSON response with a success message
        session_destroy();
        $response = array('status' => 'logged_out', 'message' => 'User logged out successfully');
        header('Content-Type: application/json');
        echo json_encode($response);
    }
}
?>