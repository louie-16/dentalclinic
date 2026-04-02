<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: booking.php');
    exit;
}

$firstName = trim($_POST['firstName'] ?? '');
$lastName = trim($_POST['lastName'] ?? '');
$email = trim($_POST['email'] ?? '');
$treatment = trim($_POST['treatment'] ?? '');
$appointmentDate = trim($_POST['appointmentDate'] ?? '');
$time = trim($_POST['time'] ?? '');
$message = trim($_POST['message'] ?? '');
$recordImage = null;

// Upload handling
if (isset($_FILES['record_image']) && $_FILES['record_image']['error'] === UPLOAD_ERR_OK) {
    $uploadsDir = __DIR__ . '/uploads';
    if (!is_dir($uploadsDir)) {
        mkdir($uploadsDir, 0755, true);
    }

    $fileTmpPath = $_FILES['record_image']['tmp_name'];
    $fileName = basename($_FILES['record_image']['name']);
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowedExt = ['jpg', 'jpeg', 'png', 'gif'];

    if (in_array($fileExt, $allowedExt, true)) {
        $newFileName = time() . '_' . bin2hex(random_bytes(8)) . '.' . $fileExt;
        $destPath = $uploadsDir . '/' . $newFileName;

        if (move_uploaded_file($fileTmpPath, $destPath)) {
            $recordImage = $newFileName;
        }
    }
}

$stmt = $conn->prepare('INSERT INTO appointments (first_name, last_name, email, treatment, appointment_date, appointment_time, message, record_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
$stmt->bind_param('ssssssss', $firstName, $lastName, $email, $treatment, $appointmentDate, $time, $message, $recordImage);

if ($stmt->execute()) {
    header('Location: booking.php?success=1');
    exit;
}

header('Location: booking.php?success=0');
exit;
