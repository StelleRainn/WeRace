<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>WeRace-发表评论</title>
    <link rel="stylesheet" href="../scss/social.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+SC:wght@200..900&display=swap" rel="stylesheet">
</head>
<body>


<!--header-->
<header>
    <nav id = centerLogo>
        <img src="../icon/svg.svg">
    </nav>
    <nav id="navContent">
        <div class="centerItem">
            <ul class="navItem">
                <li><a href="home.php">首页</a></li>
                <li><a href="mycar.php">车库</a></li>
                <li><a href="myteam.php">车队</a></li>
                <li><a href="races.php">赛事</a></li>
                <li><a href="socialCommunity.php">社交</a></li>
            </ul>
        </div>
    </nav>
</header>

<section class="section3">
<?php
include "conn.php";
global $conn;

session_start();

if (isset($_SESSION['userInfo'])) {
    $userInfo = $_SESSION['userInfo'];

    echo "<div class='title'>自觉遵守网络发言守则，请勿对他人发表恶意评论，为WeRace营造良好网络环境</div><br>";

    if (isset($_GET['post_id'])) {

        // 获取发帖人昵称
        $post_id = $_GET['post_id'];
        $sql = "select username 
            from account 
            where ID = 
                  (select user_id 
                   from social_post
                   where post_id = '$post_id' )";
        $username = $conn->query($sql)->fetch_assoc();

        // 展示帖子
        echo "<div class='viewContainer'>";
        $query = "select * from social_post where post_id = '$post_id'";
        $result = $conn->query($query);
        while ($row = $result->fetch_assoc()) {
            echo "来自用户 " . $username['username'] . " 的帖子</br>";
            echo "<div class='viewContent'>";
            echo htmlspecialchars($row['content']);
            echo "</div>";
        }

        // 发表回复，即跟帖
        echo "<div class='reply'>";
        echo "<form action='comment.php' method='post'>
           <textarea name='content' placeholder='发表你的神回复' required></textarea><br>
           <input type='hidden' name='post_id' value='" . htmlspecialchars($post_id) . "'>
           <button type='submit'>发布</button>
           </form>";
        echo "<a href='socialCommunity.php'>返回社区</a>";
        echo "</div>";

        // 展示跟帖（如果有的话）
        echo "<div class='replies'>";
        $stmt = "select * from social_comment where post_id = '$post_id'";
        $exec = $conn->query($stmt);
        if ($exec->num_rows > 0) {
            while ($row = $exec->fetch_assoc()) {
                echo "<div class='aReply'>";
                echo $row['content'] . "</br>";
                echo "</div>";
            }
        } else {
            echo "还没有回复哦！打破这份沉寂吧！";
        }
        echo "</div>";
        echo "</div>";

    } else {
        echo "跟踪帖子错误，请返回重试";
    }
} else {
    echo "<a href='logIn.php'>请先登录</a>";
}
?>
</section>
</body>
</html>
