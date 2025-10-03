<?php
include 'conn.php';
global $conn;

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['userInfo'])) {
    $user_id = $_SESSION['userInfo']['ID'];
    $post_id = $_POST['post_id'];

    // 检查是否已经点赞
    $check_like_query = "SELECT * FROM social_likes WHERE user_id = ? AND post_id = ?";
    $stmt = $conn->prepare($check_like_query);
    $stmt->bind_param('ss', $user_id, $post_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // 已经点赞，执行取消点赞操作
        $delete_like_query = "DELETE FROM social_likes WHERE user_id = ? AND post_id = ?";
        $delete_stmt = $conn->prepare($delete_like_query);
        $delete_stmt->bind_param('ss', $user_id, $post_id);
        if ($delete_stmt->execute()) {
            echo 'unliked';
        } else {
            echo 'error';
        }
        $delete_stmt->close();
    } else {
        // 未点赞，执行点赞操作
        $like_id = uniqid();
        $insert_like_query = "INSERT INTO social_likes (likes_id, user_id, post_id) VALUES (?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_like_query);
        $insert_stmt->bind_param('sss', $like_id, $user_id, $post_id);
        if ($insert_stmt->execute()) {
            echo 'liked';
        } else {
            echo 'error';
        }
        $insert_stmt->close();
    }
    $stmt->close();
}

$conn->close();
?>
