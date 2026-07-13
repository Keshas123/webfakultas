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
    $type = isset($_POST['type']) ? trim($_POST['type']) : '';

    if ($id && ($type === 'berita' || $type === 'kegiatan')) {
        $table = ($type === 'berita') ? 'berita' : 'kegiatan';

        // Cek status like saat ini di session untuk menentukan aksi: like atau unlike
        $session_key = 'liked_' . $type . '_' . $id;
        $already_liked = isset($_SESSION[$session_key]) && $_SESSION[$session_key] === true;

        if ($already_liked) {
            // Unlike: kurangi 1, tidak boleh sampai di bawah 0
            $stmt = $conn->prepare("UPDATE {$table} SET likes = GREATEST(likes - 1, 0) WHERE id = ?");
        } else {
            // Like: tambah 1
            $stmt = $conn->prepare("UPDATE {$table} SET likes = likes + 1 WHERE id = ?");
        }

        if ($stmt) {
            $stmt->bind_param('i', $id);
            if ($stmt->execute()) {
                $_SESSION[$session_key] = !$already_liked; // Toggle status like di session
                $new_likes = get_current_likes($conn, $table, $id);
                $response = ['success' => true, 'liked' => !$already_liked, 'likes' => $new_likes];
            } else {
                $response = ['success' => false, 'message' => 'Database update failed.', 'error' => $conn->error];
            }
            $stmt->close();
        } else {
            $response = ['success' => false, 'message' => 'Failed to prepare statement.', 'error' => $conn->error];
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