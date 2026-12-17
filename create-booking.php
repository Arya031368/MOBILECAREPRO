<?php
require_once __DIR__ . '/../session.php';
require_once __DIR__ . '/../db.php';

if (empty($_SESSION['user_id'])) {
    header('Location: ../frontend/login.php?error=login_required');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../frontend/booking.php');
    exit;
}

$brand = trim($_POST['brand'] ?? '');
$model = trim($_POST['model'] ?? '');
$issue = trim($_POST['issue'] ?? '');
$date = trim($_POST['booking-date'] ?? '');
$time = trim($_POST['booking_time'] ?? '');
if ($brand === '' || $model === '' || $issue === '' || $date === '' || $time === '') {
    exit('Please fill in all required fields. Use your browser back button to return to the form.');
}

$imagePath = null;
if (isset($_FILES['repair_image']) && $_FILES['repair_image']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['repair_image']['error'] !== UPLOAD_ERR_OK || $_FILES['repair_image']['size'] > 5 * 1024 * 1024) {
        exit('Image upload failed. Please use an image under 5 MB.');
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($_FILES['repair_image']['tmp_name']);
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($allowed[$mime])) exit('Please upload a JPG, PNG, or WEBP image.');
    $uploadDir = __DIR__ . '/../uploads/repairs';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) exit('Could not create image upload folder.');
    $fileName = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($_FILES['repair_image']['tmp_name'], $uploadDir . '/' . $fileName)) exit('Could not save the uploaded image.');
    $imagePath = 'uploads/repairs/' . $fileName;
}

$userId = (int) $_SESSION['user_id'];
$stmt = $conn->prepare('INSERT INTO bookings (user_id, brand, model, issue, booking_date, booking_time, image) VALUES (?, ?, ?, ?, ?, ?, ?)');
$stmt->bind_param('issssss', $userId, $brand, $model, $issue, $date, $time, $imagePath);
$stmt->execute();
$bookingId = $stmt->insert_id;

// Notifications are optional in some existing database versions.
try {
    $message = 'New repair booking #' . $bookingId . ' received';
    $notice = $conn->prepare('INSERT INTO notifications (message) VALUES (?)');
    $notice->bind_param('s', $message);
    $notice->execute();
} catch (mysqli_sql_exception $e) {
    // The booking is already saved; do not fail it if notifications table is absent.
}
header('Location: ../frontend/dashboard.php?booking=success');
exit;
?>
