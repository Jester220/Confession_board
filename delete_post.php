<?php
session_start();

//check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin.php');
    exit;
}

include 'config.php';

//check if id is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = " No post ID provided";
    header('Location: admin_panel.php');
    exit;
}

$id = $_GET['id'];
$id = mysqli_real_escape_string($conn, $id);

//first delete reactions of  this post
$delete_reactions = "DELETE FROM reactions WHERE post_id = '$id'";
mysqli_query($conn, $delete_reactions);

//then delete the post
$sql = "DELETE FROM posts WHERE id = '$id'";

if (mysqli_query($conn, $sql)) {
    if (mysqli_affected_rows($conn) > 0) {
        $_SESSION['success'] = " Post deleted successfully!";
    } else {
        $_SESSION['error'] = " Post not found or already deleted";
    }
} else {
    $_SESSION['error'] = " Error deleting post: " . mysqli_error($conn);
}

mysqli_close($conn);

//redirect back to admin panel
header('Location: admin_panel.php');
exit;
?>
