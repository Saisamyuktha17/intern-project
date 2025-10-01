<?php
header('Content-Type: application/json');
require_once 'config.php';

// Check for Authorization header
$headers = getallheaders();
if (!isset($headers['Authorization'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'No authorization token provided']);
    exit;
}

// Validate token
$token = str_replace('Bearer ', '', $headers['Authorization']);
$redis = getRedisConnection();
$userId = $redis->get("token:{$token}");

if (!$userId) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Invalid or expired token']);
    exit;
}

try {
    // Handle GET request (fetch profile)
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $pdo = getMySQLConnection();
        $stmt = $pdo->prepare("SELECT * FROM profile_details WHERE user_id = ?");
        $stmt->execute([$userId]);
        $profile = $stmt->fetch(PDO::FETCH_ASSOC);

        echo json_encode([
            'success' => true,
            'data' => $profile ?: []
        ]);
    }
    // Handle POST request (update profile)
    else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Validate required fields
        if (!isset($data['fullName']) || !isset($data['age']) || !isset($data['dob']) || !isset($data['contact'])) {
            throw new Exception('Missing required fields');
        }

        $pdo = getMySQLConnection();
        
        // Check if profile exists
        $stmt = $pdo->prepare("SELECT id FROM profile_details WHERE user_id = ?");
        $stmt->execute([$userId]);
        $exists = $stmt->fetch();

        if ($exists) {
            // Update existing profile
            $stmt = $pdo->prepare("
                UPDATE profile_details 
                SET full_name = ?, age = ?, dob = ?, contact = ?, address = ?
                WHERE user_id = ?
            ");
        } else {
            // Insert new profile
            $stmt = $pdo->prepare("
                INSERT INTO profile_details (full_name, age, dob, contact, address, user_id)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
        }

        $stmt->execute([
            $data['fullName'],
            $data['age'],
            $data['dob'],
            $data['contact'],
            $data['address'] ?? '',
            $userId
        ]);

        echo json_encode([
            'success' => true,
            'message' => $exists ? 'Profile updated successfully' : 'Profile created successfully'
        ]);
    }

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>