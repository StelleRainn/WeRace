<?php

include "conn.php";
global $conn;

session_start();

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $comment_id = uniqid();
    $user_id = $_SESSION['userInfo']['ID'];
    $post_id = $_POST['post_id'];
    $content = $_POST['content'];
    $comment_time = date('Y-m-d');

    $query = "insert into social_comment (comment_id, user_id, post_id, content, comment_time)
                values (?,?,?,?,?)";

    if ($stmt = $conn->prepare($query)) {
        $stmt->bind_param('sssss', $comment_id, $user_id, $post_id, $content, $comment_time);
        if ($stmt->execute()) {
            echo "评论发布成功";
        } else {
            echo "评论发布失败: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "预处理查询失败: " . $conn->error;
    }
}
header("Location: viewPost.php?post_id=$post_id"); // 跳转回主页面并传递post_id
exit;
?>