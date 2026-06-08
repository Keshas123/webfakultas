<?php
session_start(); // Start session for tracking likes
require_once 'config.php'; // Database connection

header('Content-Type: application/json');

$response = ['success' => false, 'message' => 'Invalid request'];

// Pastikan koneksi database tersedia
if (!isset($conn) || $conn->connect_error) {
    $response['message'] = 'Database connection error: ' . ($conn->connect_error ?? 'Unknown error');
    echo json_encode($response);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $type = filter_input(INPUT_POST, 'type', FILTER_SANITIZE_STRING);

    if ($id && ($type === 'berita' || $type === 'kegiatan')) {
        $table = ($type === 'berita') ? 'berita' : 'kegiatan';
        
        // Simple check to prevent multiple likes from the same session
        // In a real application, you might want to track by user ID or IP address more robustly
        $session_key = 'liked_' . $type . '_' . $id;
        
        if (isset($_SESSION[$session_key]) && $_SESSION[$session_key] === true) {
            // Already liked in this session, just return current count
            $response = ['success' => false, 'message' => 'Already liked this item.', 'likes' => get_current_likes($conn, $table, $id)];
        } else {
            $stmt = $conn->prepare("UPDATE {$table} SET likes = likes + 1 WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param('i', $id);
                if ($stmt->execute()) {
                    $_SESSION[$session_key] = true; // Mark as liked in session
                    $new_likes = get_current_likes($conn, $table, $id);
                    $response = ['success' => true, 'likes' => $new_likes];
                } else {
                    $response = ['success' => false, 'message' => 'Database update failed.', 'error' => $conn->error];
                }
                $stmt->close();
            } else {
                $response = ['success' => false, 'message' => 'Failed to prepare statement.', 'error' => $conn->error];
            }
        }
    }
}

echo json_encode($response);

function get_current_likes($conn, $table, $id) {
    $stmt = $conn->prepare("SELECT likes FROM {$table} WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            return $row['likes'];
        }
    }
    return 0;
}
?>