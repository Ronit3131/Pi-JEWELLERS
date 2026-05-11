<?php
require(__DIR__ . "/includes/user_auth.php");
include("includes/db.php");

$user_id = $_SESSION['user_id'] ?? 0;

if ($user_id == 0) {
    echo json_encode(["status" => "error", "message" => "Please log in to use the wishlist."]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;

    if ($product_id <= 0) {
        echo json_encode(["status" => "error", "message" => "Invalid product ID."]);
        exit();
    }

    if ($action === 'add') {
        $check = mysqli_query($conn, "SELECT id FROM wishlist WHERE user_id=$user_id AND product_id=$product_id");
        if (mysqli_num_rows($check) == 0) {
            $stmt = $conn->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
            $stmt->bind_param("ii", $user_id, $product_id);
            if ($stmt->execute()) {
                echo json_encode(["status" => "added"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Database error."]);
            }
        } else {
            // Un-toggle if clicked again while already added
            $stmt = $conn->prepare("DELETE FROM wishlist WHERE user_id=? AND product_id=?");
            $stmt->bind_param("ii", $user_id, $product_id);
            if ($stmt->execute()) {
                echo json_encode(["status" => "removed"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Database error."]);
            }
        }
    } elseif ($action === 'remove') {
        $stmt = $conn->prepare("DELETE FROM wishlist WHERE user_id=? AND product_id=?");
        $stmt->bind_param("ii", $user_id, $product_id);
        if ($stmt->execute()) {
            echo json_encode(["status" => "removed"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Database error."]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid action."]);
    }
}
?>
