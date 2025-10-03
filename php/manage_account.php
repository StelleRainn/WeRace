<!--修改个人资料-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>WeRace修改个人资料</title>

    <!--    样式表-->
    <link rel="stylesheet" href="../scss/account.css" />
    <link rel="stylesheet" href="../scss/mycar.css">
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

if(isset($_SESSION['userInfo'])) {
    $userInfo = $_SESSION['userInfo'];

    echo "<form class='B' method='post' action='update_user_info.php' enctype='multipart/form-data'>";
    echo "<h3>重要消息：您正在更改您的个人资料</h3>";
    echo "<img src='" . $userInfo['pfp'] . "' alt='User Image' > <br>";
    echo "<ul>";
    echo "<li>更改头像：<input type='file' name='pfp'</li><br>";
    echo "<li>身份证号码：<input type='text' name='ID' placeholder='新身份证号码'> </li><br>";
    echo "<li>实名信息：<input type='text' name='name' placeholder='您的真实姓名'> </li><br>";
    echo "<li>用户昵称：<input type='text' name='username' placeholder='昵称，用于展示，可随意修改'></li><br>";
    echo "<li>电话：<input type='text' name='tel' placeholder='您的电话'></li><br>";
    echo "<li>密码：<input type='password' name='password' placeholder='新的密码'></li><br>";
    echo "<li>性别：<select name='sex'>
                    <option value=''>your sex</option>
                    <option value='男'>男</option>
                    <option value='女'>女</option>
                    <option value='保密'>非二元/保密</option>
                    </select>
                    </li><br>";
    echo "<li>年龄：<input type='text' name='age' placeholder='您的年龄'></li><br>";
    echo "</ul>";
    echo "<button class='btn' type='submit'>提交修改</button>";
    echo "<a href='account.php'>取消并返回</a>";
    echo "</form>";

}
?>

</body>

</html>