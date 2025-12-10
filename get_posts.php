<?php
include 'config.php';

$sql = "SELECT * FROM posts ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo '<div class="empty-message">No posts yet. Be the first to share</div>';
    exit;
}

while ($row = mysqli_fetch_assoc($result)) {
    $post_id = $row['id'];
    $content = htmlspecialchars($row['content']);
    $category = $row['category'];
    $created_at = $row['created_at'];
    
    $time_ago = time_ago($created_at);
    
    $reaction_sql = "SELECT 
                        SUM(CASE WHEN emoji = 'like' THEN 1 ELSE 0 END) as likes,
                        SUM(CASE WHEN emoji = 'heart' THEN 1 ELSE 0 END) as hearts,
                        SUM(CASE WHEN emoji = 'laugh' THEN 1 ELSE 0 END) as laughs
                     FROM reactions WHERE post_id = $post_id";
    
    $reaction_result = mysqli_query($conn, $reaction_sql);
    $reactions = mysqli_fetch_assoc($reaction_result);
    
    $likes = $reactions['likes'] ? $reactions['likes'] : 0;
    $hearts = $reactions['hearts'] ? $reactions['hearts'] : 0;
    $laughs = $reactions['laughs'] ? $reactions['laughs'] : 0;
    
    echo '<div class="post-card">';
    echo '<div class="post-header">';
    echo '<span class="category ' . $category . '">' . $category . '</span>';
    echo '<span class="time">' . $time_ago . '</span>';
    echo '</div>';
    echo '<div class="post-content">' . nl2br($content) . '</div>';
    echo '<div class="reactions">';
    echo '<button onclick="addReaction(' . $post_id . ', \'like\')">👍 ' . $likes . '</button>';
    echo '<button onclick="addReaction(' . $post_id . ', \'heart\')">❤️ ' . $hearts . '</button>';
    echo '<button onclick="addReaction(' . $post_id . ', \'laugh\')">😂 ' . $laughs . '</button>';
    echo '</div>';
    echo '</div>';
}

mysqli_close($conn);

function time_ago($timestamp) {
    //unix time
    $time_ago = strtotime($timestamp);
    $current_time = time();
    $time_difference = $current_time - $time_ago;
    
    $seconds = $time_difference;
    $minutes = round($seconds / 60);
    $hours = round($seconds / 3600);
    $days = round($seconds / 86400);
    
    if ($seconds <= 60) {
        return "Just now";
    } else if ($minutes <= 60) {
        return $minutes . "m ago";
    } else if ($hours <= 24) {
        return $hours . "h ago";
    } else {
        return $days . "d ago";
    }
}
?>