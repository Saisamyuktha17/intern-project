<?php
// Database configuration
define('MYSQL_HOST', 'localhost');
define('MYSQL_USER', 'root');
define('MYSQL_PASSWORD', '');
define('MYSQL_DB', 'user_profiles');

define('MONGODB_URI', 'mongodb://localhost:27017');
define('MONGODB_DB', 'user_auth');
define('MONGODB_COLLECTION', 'users');

define('REDIS_HOST', '127.0.0.1');
define('REDIS_PORT', 6379);

// Initialize MySQL connection
function getMySQLConnection() {
    try {
        $conn = new PDO(
            "mysql:host=" . MYSQL_HOST . ";dbname=" . MYSQL_DB,
            MYSQL_USER,
            MYSQL_PASSWORD
        );
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    } catch(PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
}

// Initialize MongoDB connection
function getMongoDBConnection() {
    try {
        $client = new MongoDB\Client(MONGODB_URI);
        return $client->selectDatabase(MONGODB_DB);
    } catch(Exception $e) {
        die("MongoDB Connection failed: " . $e->getMessage());
    }
}

// Initialize Redis connection
function getRedisConnection() {
    try {
        $redis = new Predis\Client([
            'scheme' => 'tcp',
            'host'   => REDIS_HOST,
            'port'   => REDIS_PORT,
        ]);
        return $redis;
    } catch(Exception $e) {
        die("Redis Connection failed: " . $e->getMessage());
    }
}
?>