<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $content = trim($_POST['content']);
    $category = $_POST['category'];
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $timestamp = date('Y-m-d H:i:s');
    
    // validation(if post is empty)
    if (empty($content)) {
        $_SESSION['error'] = "Post content cannot be empty!";
        header('Location: index.php');
        exit;
    }
    
    if (strlen($content) < 5) {
        $_SESSION['error'] = "Post must be at least 5 characters long!";
        header('Location: index.php');
        exit;
    }
    
    // safe data from sql injection
    $content = mysqli_real_escape_string($conn, $content);
    $category = mysqli_real_escape_string($conn, $category);
    $ip_address = mysqli_real_escape_string($conn, $ip_address);
    
    // Insert post
    $sql = "INSERT INTO posts (content, category, ip_address, created_at) 
            VALUES ('$content', '$category', '$ip_address', '$timestamp')";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = "✅ Post published successfully!";
    } else {
        $_SESSION['error'] = "❌ Error: " . mysqli_error($conn);
    }
    //disconnect with databse
    mysqli_close($conn);
    header('Location: index.php');
    exit;
} else {
    header('Location: index.php');
    exit;
}
?>