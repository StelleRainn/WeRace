<!--主页-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>WeRace-主页</title>
    <link rel="stylesheet" href="../scss/home.css">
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

<section class="section1">

    <div class="video-background">
        <video autoplay muted loop id="myVideo">
            <source src="../video/mclaren.mp4" type="video/mp4">
        </video>
    </div>

    <div class="title">
        <?php
        include "conn.php";
        global $conn;

        session_start();

        if (isset($_SESSION['userInfo'])) {
            $userInfo = $_SESSION['userInfo'];

            echo "欢迎, " . $userInfo['username'] . "<br>";
        } else {
            echo "<a href='logIn.php'>请先登录</a>";
        }

        echo "<div class='title_link'>
                <a href='races.php'>立即寻找赛事</a>
                </div>";
        ?>
    </div>
</section>

<section class="section2">

    <div class="background"
         style="background-image: url(../image/lambor.jpg)"
    ></div>

    <a href="account.php">
        <div class="function" style="background-image: url(../image/1359032.png)">账号管理</div>
    </a>
    <a href="mycar.php">
        <div class="function" style="background-image: url(../image/1360344.jpeg)">车库</div>
    </a>
    <a href="myteam.php">
        <div class="function" style="background-image: url(../image/aston.jpg)">我的车队</div>
    </a>
    <a href="socialCommunity.php">
        <div class="function" style="background-image: url(../image/1358129.png)">社交</div>
    </a>

</section>
</body>
</html>