<?php
header('Content-Type: application/json');
require_once 'config.php';

// Get JSON input
$data = json_decode(file_get_contents('php://input'), true);

try {
    // Validate input
    if (!isset($data['username']) || !isset($data['email']) || !isset($data['password'])) {
        throw new Exception('Missing required fields');
    }

    // Sanitize input
    $username = filter_var($data['username'], FILTER_SANITIZE_STRING);
    $email = filter_var($data['email'], FILTER_VALIDATE_EMAIL);
    $password = $data['password'];

    if (!$email) {
        throw new Exception('Invalid email format');
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists in MongoDB
    $mongodb = getMongoDBConnection();
    $collection = $mongodb->selectCollection(MONGODB_COLLECTION);
    
    $existingUser = $collection->findOne(['email' => $email]);
    if ($existingUser) {
        throw new Exception('Email already registered');
    }

    // Insert user data into MongoDB
    $result = $collection->insertOne([
        'username' => $username,
        'email' => $email,
        'password' => $hashedPassword,
        'created_at' => new MongoDB\BSON\UTCDateTime()
    ]);

    if ($result->getInsertedCount() > 0) {
        echo json_encode([
            'success' => true,
            'message' => 'Registration successful'
        ]);
    } else {
        throw new Exception('Failed to create user');
    }

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>