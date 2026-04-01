<?php
session_start();
include("connect.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['session_ID']; 
    $content = trim($_POST['post_content']);
    $imageName = null;

    // Handle image upload
    if (!empty($_FILES['post_image']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $imageName = time() . "_" . basename($_FILES['post_image']['name']);
        $targetFile = $targetDir . $imageName;

        if (move_uploaded_file($_FILES['post_image']['tmp_name'], $targetFile)) {
            // uploaded successfully
        } else {
            $imageName = null;
        }
    }

    $stmt = $connectDB->prepare("INSERT INTO tbl_post (user_id, post_content, post_image, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())");
    $stmt->bind_param("iss", $user_id, $content, $imageName);

    if ($stmt->execute()) {
        header("Location: admin_addpost.php?e=Post added successfully");
    } else {
        header("Location: admin_addpost.php?e=Error adding post");
    }
    $stmt->close();
}
?>
