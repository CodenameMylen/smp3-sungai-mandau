<?php

declare(strict_types=1);

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$redirectTo = trim((string) ($_POST['redirect_to'] ?? 'index.php#kontak'));
if (!preg_match('/^[a-zA-Z0-9_\\-\\/]+\\.php(?:#[a-zA-Z0-9_\\-]+)?$/', $redirectTo)) {
    $redirectTo = 'index.php#kontak';
}

$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$phone = trim((string) ($_POST['phone'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));

if ($name === '' || $email === '' || $message === '') {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Nama, email, dan kebutuhan wajib diisi.',
    ];
    header('Location: ../' . $redirectTo);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Format email tidak valid.',
    ];
    header('Location: ../' . $redirectTo);
    exit;
}

require_once __DIR__ . '/../config/database.php';

$sql = 'INSERT INTO contact_messages (name, email, phone, message) VALUES (:name, :email, :phone, :message)';
$stmt = $pdo->prepare($sql);
$stmt->execute([
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'message' => $message,
]);

$_SESSION['flash'] = [
    'type' => 'success',
    'message' => 'Terima kasih, pesan Anda berhasil dikirim.',
];

header('Location: ../' . $redirectTo);
exit;
