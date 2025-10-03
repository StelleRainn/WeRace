<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="../jquery-3.5.1/jquery-3.5.1.js"></script>
    <script>
        $(document).ready(function() {
            $('.like-button').on('click', function() {
                var postId = $(this).data('post-id');
                var button = $(this);

                $.ajax({
                    url: 'like.php',
                    type: 'POST',
                    data: { post_id: postId },
                    success: function(response) {
                        if (response === 'liked') {
                            button.html('&#x2764;'); // Liked state (heart symbol)
                        } else if (response === 'unliked') {
                            button.html('&#x2661;'); // Unliked state (empty heart symbol)
                        }
                        location.reload();// 点赞后就自动刷新本页
                    }
                });
            });
        });
    </script>
    <title>WeRace-社区</title>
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

    $pfp = $userInfo['pfp'];

    echo "<div class='title'>";
    echo "欢迎, " . $userInfo['username'] . "<br>";
    echo "这里是社区中心，您可以查看他人的帖子并且评论点赞；当然，您也可以发布自己的内容";
    echo "</div>";

    echo "<div class='postContainer'>";

    echo "<div class='ready'>";
    echo "<form action='post.php' method='post'>
           <img src='$pfp' alt='user image'>
           <textarea name='content' placeholder='说些什么吧' required></textarea><br>
           <button type='submit'>发布</button>
           </form>";
    echo "</div>";

    echo "<div class='posts'>";
    $query = "select * from social_post order by post_date, post_time desc ";
    $result = $conn->query($query);

    while ($row = $result->fetch_assoc()) {

        // 获取发帖人的昵称和头像
        $user_id = $row['user_id'];
        $sql = "SELECT username,pfp FROM account WHERE ID = ? ";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('s', $user_id);
        $stmt->execute();
        $finding = $stmt->get_result()->fetch_assoc();
        $username = $finding['username'];
        $userImage = $finding['pfp'];

        // 检查用户是否点赞过该帖子
        $post_id = $row['post_id'];
        $check_like_query = "SELECT * FROM social_likes WHERE user_id = ? AND post_id = ?";
        $check_like_stmt = $conn->prepare($check_like_query);
        $check_like_stmt->bind_param('ss', $userInfo['ID'], $post_id);
        $check_like_stmt->execute();
        $like_result = $check_like_stmt->get_result();
        $liked = $like_result->num_rows > 0 ? true : false;

        // 帖子内容

        //随机背景色
        $colors = ['#3498db', '#e74c3c', '#f1c40f', '#2ecc71'];

        $color = $colors[rand(0,3)] ;
        echo "<div class='post' style='background-color: $color '>";

        echo "<div class='info'>";
        echo "<img src='" . $userImage . "' alt='User Image' >";
        echo "<p>" . htmlspecialchars($username) . "</p>";
        echo "</div>";

        echo "<div class='content'>";
        echo "<p> " . htmlspecialchars($row['content']) . "</p>";
        echo "</div>";

        echo "<div class='time'>";
        echo "<p> " . $row['post_date']."  ".$row['post_time'] . "</p>";
        echo "</div>";

        echo "<div class='action'>";
        echo "<button class='like-button' data-post-id='" . htmlspecialchars($post_id) . "'>";
        echo $liked ? '&#x2764;' : '&#x2661;'; // Heart symbols
        echo "</button><br>";

        echo "<div class='toView'>";
        echo "<a href='viewPost.php?post_id=".$post_id."'>去跟贴</a>";
        echo "</div>";
        echo "</div>";

        echo "</div>";
    }
    $result->free();
    $conn->close();

    echo "</div>";


} else {
    echo "<a href='logIn.php'>请先登录</a>";
}
?>
</section>
</body>
</html>