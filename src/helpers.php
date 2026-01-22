<?php
// Helper functions

function dd($value)
{
    echo "<pre>";
    var_dump($value);
    echo "</pre>";
    die();
}

function e($value)
{
    if ($value === null) {
        $value = '';
    } elseif (!is_string($value)) {
        $value = is_numeric($value) ? (string)$value : '';
    }
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function handle_upload($file)
{
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $target_dir = __DIR__ . '/../public/uploads/';
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $safe_filename = uniqid() . '.' . $file_extension;
    $target_file = $target_dir . $safe_filename;

    // Check file size
    if ($file['size'] > 5000000) { // 5MB
        return null;
    }

    // Allow certain file formats
    $allowed_types = ['jpg', 'png', 'jpeg', 'gif'];
    if (!in_array(strtolower($file_extension), $allowed_types)) {
        return null;
    }

    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return '/public/uploads/' . $safe_filename;
    }

    return null;
}

function image_url($path)
{
    if ($path === null || $path === '') {
        return null;
    }
    if (preg_match('/^https?:\/\//i', $path)) {
        return $path;
    }
    if (str_starts_with($path, '/uploads/')) {
        return '/public' . $path;
    }
    if (str_starts_with($path, '/')) {
        return $path;
    }
    if (str_starts_with($path, 'uploads/')) {
        return '/public/' . $path;
    }
    return '/' . $path;
}
