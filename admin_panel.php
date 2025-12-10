<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin.php');
    exit;
}

include 'config.php';

// Get success/error messages
$success_msg = isset($_SESSION['success']) ? $_SESSION['success'] : '';
$error_msg = isset($_SESSION['error']) ? $_SESSION['error'] : '';
unset($_SESSION['success']);
unset($_SESSION['error']);


$sql = "SELECT posts.*, 
        (SELECT COUNT(*) FROM posts p2 WHERE p2.ip_address = posts.ip_address) as ip_post_count
        FROM posts 
        ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
$total_posts = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Admin Panel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h2> Admin Panel</h2>
            <a href="logout.php" class="logout-btn"> Logout</a>
        </div>

        <?php if ($success_msg): ?>
            <div class="alert alert-success"><?php echo $success_msg; ?></div>
        <?php endif; ?>

        <?php if ($error_msg): ?>
            <div class="alert alert-error"><?php echo $error_msg; ?></div>
        <?php endif; ?>

        <div class="stats">
            <p><strong> Total Posts:</strong> <?php echo $total_posts; ?></p>
        </div>

        <?php if ($total_posts > 0): ?>
        <div style="overflow-x: auto;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category</th>
                        <th>Content</th>
                        <th>IP Address</th>
                        <th>Posts from IP</th>
                        <th>Time</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td>
                            <span class="category <?php echo $row['category']; ?>">
                                <?php 
                                if($row['category'] == 'confession') echo '';
                                if($row['category'] == 'compliment') echo '';
                                if($row['category'] == 'thought') echo '';
                                echo ' ' . ucfirst($row['category']); 
                                ?>
                            </span>
                        </td>
                        <td class="content-cell">
                            <?php echo htmlspecialchars(substr($row['content'], 0, 100)); ?>
                            <?php if(strlen($row['content']) > 100) echo '...'; ?>
                        </td>
                        <td style="font-family: monospace; font-size: 13px;">
                            <?php 
                            $ip = $row['ip_address'];
                            echo ($ip == '::1') ? '127.0.0.1 (localhost)' : $ip;
                            ?>
                        </td>
                        <td>
                            <?php 
                            $count = $row['ip_post_count'];
                            $warning_class = $count > 5 ? 'warning' : '';
                            echo "<span class='$warning_class'>$count posts</span>";
                            ?>
                        </td>
                        <td><?php echo date('M d, H:i', strtotime($row['created_at'])); ?></td>
                        <td>
                            <a href="delete_post.php?id=<?php echo $row['id']; ?>" 
                               class="delete-btn"
                               onclick="return confirm(' Are you sure you want to delete this post?');">
                                 Delete
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-message">
            <p> No posts yet!</p>
        </div>
        <?php endif; ?>
    </div>

    <script>
        // Auto-hide alerts after 3 seconds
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

<?php mysqli_close($conn); ?>

