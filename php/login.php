<?php
header('Content-Type: application/json');
require_once 'config.php';

// Get JSON input
$data = json_decode(file_get_contents('php://input'), true);

try {
    // Validate input
    if (!isset($data['email']) || !isset($data['password'])) {
        throw new Exception('Missing required fields');
    }

    $email = filter_var($data['email'], FILTER_VALIDATE_EMAIL);
    $password = $data['password'];

    if (!$email) {
        throw new Exception('Invalid email format');
    }

    // Get user from MongoDB
    $mongodb = getMongoDBConnection();
    $collection = $mongodb->selectCollection(MONGODB_COLLECTION);
    
    $user = $collection->findOne(['email' => $email]);
    
    if (!$user || !password_verify($password, $user['password'])) {
        throw new Exception('Invalid email or password');
    }

    // Generate token
    $token = bin2hex(random_bytes(32));
    
    // Store token in Redis with expiration (24 hours)
    $redis = getRedisConnection();
    $redis->setex("token:{$token}", 86400, (string)$user['_id']);

    echo json_encode([
        'success' => true,
        'token' => $token,
        'userId' => (string)$user['_id']
    ]);

} catch (Exception $e) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>