<!--查看个人资料-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>WeRace-个人资料</title>
    <link rel="stylesheet" href="../scss/account.css"/>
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

<?php
include 'conn.php'; // 引入连接数据库的文件
global $conn;

session_start();

if (isset($_SESSION['userInfo'])) {
    $userInfo = $_SESSION['userInfo'];

    // 身份证，手机号加密
    $maskedID = '********' . substr($userInfo['ID'], -4);
    $maskedTel = '********' . substr($userInfo['tel'], -4);

    // 密码完全不显示
    $maskedPassword = '********';

    echo "<form class='A'>";
    echo "<img src='" . $userInfo['pfp'] . "' alt='User Image' >";
    echo "<h3>欢迎使用，" . $userInfo['username'] . "</h3>";
    echo "<ul>";
    echo "<li>绑定的身份证号码：" . $maskedID . "</li><br>";
    echo "<li>实名信息：" . $userInfo['name'] . "</li><br>";
    echo "<li>用户昵称：" . $userInfo['username'] . "</li><br>";
    echo "<li>电话：" . $maskedTel . "</li><br>";
    echo "<li>密码：" . $maskedPassword . "</li><br>";
    echo "<li>性别：" . $userInfo['sex'] . "</li><br>";
    echo "<li>年龄：" . $userInfo['age'] . "</li><br>";
    echo "</ul>";
    echo "<a href='manage_account.php'>修改个人信息<br><br>";
    echo "<a href='home.php'>返回主页";
    echo "</from>";

}
?>
</body>

</html>