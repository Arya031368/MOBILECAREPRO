
<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../db.php';

$trackingId = trim($_GET['tracking_id'] ?? '');

if ($trackingId === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Please enter a tracking ID.'
    ]);
    exit;
}

try {
    /*
      Assumes the bookings table contains:
      id, user_id, status

      If your database uses different column names,
      update the query to match your actual schema.
    */
    $sql = "SELECT b.id, b.status, u.name
            FROM bookings b
            INNER JOIN users u ON u.id = b.user_id
            WHERE CAST(b.id AS CHAR) = ?
            LIMIT 1";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $trackingId);
    $stmt->execute();

    $result = $stmt->get_result();
    $booking = $result->fetch_assoc();

    if (!$booking) {
        echo json_encode([
            'success' => false,
            'message' => "Tracking ID doesn't exist. The customer profile or repair booking may not have been created."
        ]);
        exit;
    }

    echo json_encode([
        'success' => true,
        'message' => 'Repair booking found.',
        'tracking_id' => $booking['id'],
        'customer_name' => $booking['name'],
        'status' => $booking['status']
    ]);
} catch (mysqli_sql_exception $e) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to check tracking details. Verify your database table and column names.'
    ]);
}
?>

