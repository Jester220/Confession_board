<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $post_id = $_POST['post_id'];
    $emoji = $_POST['emoji'];
    $ip_address = $_SERVER['REMOTE_ADDR'];
    
    //safe data from sql injection
    $post_id = mysqli_real_escape_string($conn, $post_id);
    $emoji = mysqli_real_escape_string($conn, $emoji);
    $ip_address = mysqli_real_escape_string($conn, $ip_address);
    
    // Check if user already reacted with this emoji
    $check_sql = "SELECT * FROM reactions 
                  WHERE post_id = '$post_id' 
                  AND ip_address = '$ip_address' 
                  AND emoji = '$emoji'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {
        // Remove reaction (toggle off)
        $delete_sql = "DELETE FROM reactions 
                       WHERE post_id = '$post_id' 
                       AND ip_address = '$ip_address' 
                       AND emoji = '$emoji'";
        mysqli_query($conn, $delete_sql);
    } else {
        // Add reaction (toggle on)
        $insert_sql = "INSERT INTO reactions (post_id, emoji, ip_address) 
                       VALUES ('$post_id', '$emoji', '$ip_address')";
        mysqli_query($conn, $insert_sql);
    }
    
    mysqli_close($conn);
    header('Location: index.php');
    exit;
} else {
    header('Location: index.php');
    exit;
}
?>
