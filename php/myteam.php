<!--查看车队初步-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>WeRace-队伍</title>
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

<section>
<?php
include "conn.php";
global $conn;

session_start();


if (isset($_SESSION['userInfo'])) {

    $userInfo = $_SESSION['userInfo'];



    $user_id = $userInfo['ID'];
    $query = "select * from member_team where member_id = '$user_id'";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    if (!isset($row['team_id'])) { //未加入车队，创建或加入车队
        echo "<div class='titles'>";
        echo "欢迎, " . $userInfo['username'] . "<br>";
        echo "你尚未加入任何车队，现在就加入车队吧！或者自己组建一支队伍，并培养起来";
        echo "</div>";
        echo "<div class='choices'>";
        echo "<a href='createTeam.php'>
                <div class='creat'>
                创建车队
                </div></a>";
        echo "<a href='joinTeam.php'>
                <div class='join'>
                加入车队
                </div></a>";
        echo "</div>";
    } else { //已是车队成员，
        echo "<div class='titles'>欢迎回到车队<br></div> ";
        echo "<div class='teamCard'> ";
        $team_id = $row['team_id'];
        $search = "select * from team as T where T.team_id='$team_id'";
        $finding = $conn->query($search);
        $line = $finding->fetch_assoc();
        echo $line['team_name']."</br></br>";
        echo "<a href='showMyTeam.php?team_id=" . $line['team_id'] . "' >
                    查看队伍
               </a>";
        echo "<a href='leaveTeam.php?team_id=" . $line['team_id'] . "' onclick='return confirmLeave()'>退出本队伍</a>";
        echo "<script>
                function confirmLeave() {
                    return confirm('你确定要退出本队伍吗？');
                    }
                    </script>";
    }
    echo "</div>";

} else {
    echo "<a href='logIn.php'>请先登录</a>";
}


?>
</section>
</body>
</html>