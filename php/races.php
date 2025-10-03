<!--查看进行中的赛事-->
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>WeRace-赛事</title>
    <link rel="stylesheet" href="../scss/races.css">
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
<?php

require 'conn.php';
global $conn;

session_start();

if (isset($_SESSION['userInfo'])) {
    $userInfo = $_SESSION['userInfo'];

    echo "<div class='title'>";
    echo "欢迎, " . $userInfo['username'] . "<br><br>";
    echo "S1赛季将于近期开始，报名比赛以赚取排位赛积分与奖励！<br>";
    echo "</div>";

    $sql = "select * from races";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<div class='container'>";
        echo "<div class='subtitle'>";
        echo "为您找到以下正在进行的 " . $result->num_rows . " 项赛事<br>";
        echo "</div>";
        echo "<div class='raceList'>";
        while ($row = $result->fetch_assoc()) {

            echo "<a href='checkRace.php?race_id=" . $row['race_id'] . "'>";
            echo "<div class='race'>";
            echo "<h1>" . $row['race_name'] . "</h1><br>";
            echo $row['distance'] . " KM<br>";
            echo $row['race_time'] . "<br>";
            echo "</div>";
            echo "</a>";

        }
    } else {
        echo "暂无可报名赛事，请查阅我们的其他功能。";
    }
        echo "</div>";
    echo "</div>";

    mysqli_free_result($result);

    $user_id = $userInfo['ID'];
    $rgst = "select * from races as R
         where R.race_id in 
         (select race_id 
          from race_registration
          where user_id = '$user_id')";
    $rgsted = $conn->query($rgst);


    if ($rgsted->num_rows > 0) {
        echo "<div class='container'>";
        echo "<div class='subtitle'>";
        echo "您已报名的赛事如下：<br>";
        echo "</div>";
        echo "<div class='signList'>";
        while ($row = $rgsted->fetch_assoc()) {
            echo "<div class='race'>";
            echo "<strong><h1>" . $row['race_name'] . "</h1></strong><br><br>";
            echo "场地：" . $row['race_place'] . "<br>";
            echo "总距离：" . $row['distance'] . " KM<br>";
            echo "日期：" . $row['race_time'] . "<br>";
            echo "最高奖金：" . $row['reward'] . "<br>";
            echo "<a href='leaveRace.php?race_id=" . $row['race_id'] . "' onclick='return confirmJoin()'>退出此项赛事</a><br>";
            echo "<script>
                function confirmJoin() {
                    return confirm('离开此赛事？在比赛开始一天前，您仍可以报名');
                    }
                    </script>";
            echo "</div>";
        }
    } else {
        echo "您暂无报名任何赛事";
    }

    echo "</div>";
    echo "</div>";


} else {
    echo "<a href='logIn.php'>请先登录</a>";
}


?>
</section>
</body>
</html>