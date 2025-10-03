<!--创建一个车队-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>WeRace-创建车队</title>
    <link rel="stylesheet" href="../scss/myteam.css">
    <style>
        html {
        background-image:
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
<form action="createTeam.php" method="post">
    <div class="title">创建车队</div>
    <input class="textField" type="text" name="team_id" placeholder="自选ID">
    <input class="textField" type="text" name="team_name" placeholder="队伍名字">
    <input class="textField" type="date" name="establishment_time" placeholder="成立时间">
    <input type="submit" value="提交">
</form>
</section>
</body>
</html>


<?php
include 'conn.php';
global $conn;

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $team_id = $_POST['team_id'];
    $team_name = $_POST['team_name'];
    $establishment_time = $_POST['establishment_time'];

    // 检查是否有空值
    if (!empty($team_id) && !empty($team_name) && !empty($establishment_time)) {
        // 插入数据到数据库
        $userInfo = $_SESSION['userInfo'];
        $creator_id = $userInfo['ID'];
        $query = "INSERT INTO team (team_id, team_name, establishment_time, creator_id) VALUES ('$team_id', '$team_name', '$establishment_time', '$creator_id')";

        if ($conn->query($query) === TRUE) {
            echo "新车队创建成功";
            // 更新人员-车队表
            $sync = "update member_team set  team_id = '$team_id', join_time = '$establishment_time' where member_id = '$creator_id'";
            $conn->query($sync);
        } else {
            echo "错误: " . $query . "<br>" . $conn->error;
        }
    } else {
        echo "所有字段均为必填项";
    }

    $conn->close();
}
?>


