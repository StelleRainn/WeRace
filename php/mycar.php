<!--查看自己的车库-->
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>WeRace-车库</title>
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

<section class="section1">
    <div class="title">
        <?php

        include "conn.php";
        global $conn;

        session_start();

        if (isset($_SESSION['userInfo'])) {
            $userInfo = $_SESSION['userInfo'];

            $userID = $userInfo['ID'];
            $query = "select * from mycar where mycar.user_id = '$userID'";
            $result = $conn->query($query);
            $total = $result->num_rows;

            echo "您的车库共有 " . $total . " 辆车<br>";

        } else {
            echo "<a href='logIn.php'>请先登录</a>";
        }
        ?>
    </div>
    <div class="carList">
        <?php
        if (isset($_SESSION['userInfo'])) {
            while ($row = $result->fetch_assoc()) {
                echo "<a href='checkCar.php?car_id=" . $row['car_id'] . "'>";
                echo "<div class='car'>";
                echo  $row['type'] . "<br>";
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
