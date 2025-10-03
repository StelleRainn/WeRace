<!--选择车队并加入-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>WeRace-加入车队</title>
    <link rel="stylesheet" href="../scss/myteam.css">
    <style>
        body {
        background-image:
            linear-gradient(to top, rgba(0, 0, 0, 1), rgba(0, 0, 0, 0)), /* 线性渐变，从黑色到透明 */
            url('../image/cross.png');
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
        }
    </style>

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

<section >
    <div class="titles">
        <?php

        include "conn.php";
        global $conn;

        session_start();

        if (isset($_SESSION['userInfo'])) {

            echo "选择一个车队并加入";

        } else {
            echo "<a href='logIn.php'>请先登录</a>";
        }
        ?>
    </div>
    <div class="teamList">
        <?php
        if (isset($_SESSION['userInfo'])) {
            $query = "select * from team";
            $result = $conn->query($query);

            while ($row = $result->fetch_assoc()) {
                echo "<a href='checkTeam.php?team_id=" . $row['team_id'] . "'>";//传递参数给点击的div块
                echo "<div class='team'>";
                echo  $row['team_name'] . "<br>";
                $creator_id=$row['creator_id'];
                $sql="select username from account where ID='$creator_id'";
                $name=$conn->query($sql)->fetch_assoc();
                echo "队长: " . $name['username'] . "<br>";
                echo "</div>";
                echo "</a>";

            }
            mysqli_free_result($result);
        }
        mysqli_close($conn);
        ?>
    </div>
</section>

</body>
</html>
