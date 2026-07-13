<?php
// Utility functions for the admin panel

/**
 * Mengecek apakah file upload valid (ada dan tidak error).
 * Dipakai bersama oleh semua fungsi upload di bawah agar tidak ada pengecekan yang berulang-ulang.
 */
function is_valid_uploaded_file($file) {
    return isset($file) && $file['error'] === UPLOAD_ERR_OK;
}

/**
 * Core function to handle file movement and naming
 */
function move_uploaded_file_to_target($file) {
    if (!is_valid_uploaded_file($file)) {
        return null;
    }
    // Menentukan lokasi penyimpanan (folder assets/uploads)
    $target_dir = __DIR__ . '/../assets/uploads/';
    if (!is_dir($target_dir)) { // Jika foldernya belum ada, buat otomatis
        mkdir($target_dir, 0777, true);
    }

    // Membuat nama file baru yang unik (menggunakan angka waktu + id unik) agar tidak bentrok
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $name = time() . '_' . uniqid() . '.' . $ext;
    $target_file = $target_dir . $name;

    // Memindahkan file dari folder sementara (temp) ke folder tujuan asli
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return 'assets/uploads/' . $name; // Mengembalikan alamat file untuk disimpan di database
    }

    return null;
}

/**
 * Handles image upload with specific validation.
 */
function upload_image($file) {
    if (!is_valid_uploaded_file($file)) {
        return null;
    }

    // Membatasi jenis file: hanya boleh JPG, PNG, atau WEBP
    $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($file['type'], $allowed_types)) {
        return null;
    }

    return move_uploaded_file_to_target($file);
}

/**
 * Handles general file upload (documents, etc.), sanitizes filename, and moves it to the uploads directory.
 *
 * @param array|null $file The $_FILES['input_name'] array.
 * @return string|null The path to the uploaded file relative to the project root, or null on failure.
 */
function upload_document($file) {
    if (!is_valid_uploaded_file($file)) {
        return null;
    }

    // Membatasi jenis file yang diizinkan (contoh: PDF, DOCX, XLSX, PPTX, ZIP, RAR)
    $allowed_types = [
        'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.ms-powerpoint', 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'application/zip', 'application/x-rar-compressed'
    ];
    if (!in_array($file['type'], $allowed_types)) {
        return null; // Tipe file tidak diizinkan
    }

    return move_uploaded_file_to_target($file);
}

/**
 * Handles video upload with specific validation.
 */
function upload_video($file) {
    if (!is_valid_uploaded_file($file)) {
        return null;
    }

    // Membatasi jenis file video (MP4, WebM, OGG)
    $allowed_types = ['video/mp4', 'video/webm', 'video/ogg'];
    if (!in_array($file['type'], $allowed_types)) {
        return null;
    }

    return move_uploaded_file_to_target($file);
}
?>