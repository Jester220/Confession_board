<?php
session_start();

// isset checks for success message
$success_msg = isset($_SESSION['success']) ? $_SESSION['success'] : '';
$error_msg = isset($_SESSION['error']) ? $_SESSION['error'] : '';
//remove messages from session cz we only want to show them once
unset($_SESSION['success']);
unset($_SESSION['error']);

//get all post from databse
include 'config.php';

$sql = "SELECT * FROM posts ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Anonymous Confession Board</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1> Anonymous Confession Board</h1>
        <p class="subtitle">Share your thoughts anonymously</p>

        <?php if ($success_msg): ?>
            <div class="alert alert-success"><?php echo $success_msg; ?></div>
        <?php endif; ?>

        <?php if ($error_msg): ?>
            <div class="alert alert-error"><?php echo $error_msg; ?></div>
        <?php endif; ?>

        <div class="post-form">
            <h3> Create New Post</h3>
            
            <form method="POST" action="add_post.php">
                <div class="category-buttons">
                    <label>
                        <input type="radio" name="category" value="confession" checked>
                         Confession
                    </label>
                    <label>
                        <input type="radio" name="category" value="compliment">
                         Compliment
                    </label>
                    <label>
                        <input type="radio" name="category" value="thought">
                         Thought
                    </label>
                </div>

                <textarea name="content" id="content" placeholder="Write your post here..." maxlength="500" required></textarea>
                <div class="char-count">
                    <span id="count">0</span>/500 characters
                </div>

                <button type="submit"> Post Anonymously</button>
            </form>
        </div>

        <div class="posts-section">
            <?php if (mysqli_num_rows($result) == 0): ?>
                <div class="empty-message">
                    <p> No posts yet. Be the first to share!</p>
                </div>
            <?php else: ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <?php
                    $post_id = $row['id'];
                    $content = htmlspecialchars($row['content']);
                    $category = $row['category'];
                    $created_at = $row['created_at'];
                    
                    //Calculate time ago
                    $time_ago = time_ago($created_at);
                    
                    //count reactions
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
                    ?>

                    <div class="post-card">
                        <div class="post-header">
                            <span class="category <?php echo $category; ?>">
                                <?php 
                                if($category == 'confession') echo '';
                                if($category == 'compliment') echo '';
                                if($category == 'thought') echo '';
                                echo ' ' . ucfirst($category); 
                                ?>
                            </span>
                            <span class="time"> <?php echo $time_ago; ?></span>
                        </div>
                        <div class="post-content">
                            <?php echo nl2br($content); ?>
                        </div>
                        <div class="reactions">
                            <form method="POST" action="add_reaction.php" style="display: inline;">
                                <input type="hidden" name="post_id" value="<?php echo $post_id; ?>">
                                <input type="hidden" name="emoji" value="like">
                                <button type="submit">👍 <?php echo $likes; ?></button>
                            </form>
                            
                            <form method="POST" action="add_reaction.php" style="display: inline;">
                                <input type="hidden" name="post_id" value="<?php echo $post_id; ?>">
                                <input type="hidden" name="emoji" value="heart">
                                <button type="submit">❤️ <?php echo $hearts; ?></button>
                            </form>
                            
                            <form method="POST" action="add_reaction.php" style="display: inline;">
                                <input type="hidden" name="post_id" value="<?php echo $post_id; ?>">
                                <input type="hidden" name="emoji" value="laugh">
                                <button type="submit">😂 <?php echo $laughs; ?></button>
                            </form>
                        </div>
                    </div>

                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Character counter
        const textarea = document.getElementById('content');
        const counter = document.getElementById('count');
        
        textarea.addEventListener('input', function() {
            counter.textContent = this.value.length;
        });

        // Auto hide alerts after 3 seconds
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }, 3000);
        });
    </script>
</body>
</html>

<?php
mysqli_close($conn);

function time_ago($timestamp) {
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