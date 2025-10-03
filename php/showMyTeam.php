<!--查看自己的车队-->
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>WeRace-我的车队</title>
    <link rel="stylesheet" href="../scss/myteam.css">
    <style>
        body{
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

<section class="section2">
    <?php

    include "conn.php";
    global $conn;

    if (isset($_GET['team_id'])) {
        $team_id = $_GET['team_id'];

        $query = "select * from team where team_id = '$team_id'";
        $result = $conn->query($query);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {

                echo "<div class='name'>";
                echo " " . $row['team_name'] . " 车队<br>";
                echo "</div>";

                echo "<div class='detail'>";
                echo "成立时间: " . $row['establishment_time'] . "<br><br>";
                $creator_id = $row['creator_id'];
                $sql = "select username from account where ID='$creator_id'";
                $name = $conn->query($sql)->fetch_assoc();
                echo "队长: " . $name['username'] . "<br><br>";

                echo "成员：</br>";
                $sql_member = "select * from account 
                        where ID in 
                        (select member_id 
                         from member_team
                         where team_id = '$team_id')";
                $findings = $conn->query($sql_member);
                if ($findings->num_rows > 0) {
                    while ($r = $findings->fetch_assoc()) {
                        echo $r['username'] . "</br>";
                    }
                }
                echo"</div>";
            }
            mysqli_free_result($result);
        } else {
            echo "未找到队伍信息。";
        }
    } else {
        echo "无效的队伍ID。";
    }

    mysqli_close($conn);

    ?>

</section>


</body>
</html>
