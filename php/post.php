<?php

date_default_timezone_set('Asia/Shanghai'); // 根据你的实际时区设置

include 'conn.php';
global $conn;

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $post_id = uniqid();//用rand()也行
    $user_id = $_SESSION['userInfo']['ID'];
    $content = $_POST['content'];
    $post_date = date('Y-m-d');
    $post_time = date('H:i:s');

    $query = "INSERT INTO social_post (post_id, user_id, content, post_date, post_time) VALUES (?, ?, ?, ?, ?)";
    if ($stmt = $conn->prepare($query)) {
        $stmt->bind_param('sssss', $post_id, $user_id, $content, $post_date, $post_time);
        if ($stmt->execute()) {
            echo "帖子发布成功";
        } else {
            echo "帖子发布失败: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "预处理查询失败: " . $conn->error;
    }

    $conn->close();
}

header("Location: socialCommunity.php"); // 跳转回主页面
exit;
?>

