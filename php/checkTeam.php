<!--查看指定的队伍-->
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>WeRace-加入车队</title>
    <link rel="stylesheet" href="../scss/myteam.css">
    <style>
        html{
            background-color: #000000;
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
                echo "队伍名字: " . $row['team_name'] . "<br>";
                echo "</div>";

                echo "<div class='detail'>";
                echo "成立时间: " . $row['establishment_time'] . "<br><br>";
                $creator_id = $row['creator_id'];
                $sql = "select username from account where ID='$creator_id'";
                $name = $conn->query($sql)->fetch_assoc();
                echo "队长: " . $name['username'] . "<br><br>";

            }
            mysqli_free_result($result);
            echo "<a href='joinIn.php?team_id=" . $team_id . "' onclick='return confirmJoin()'>
                    加入车队
                   </a>";
            echo "<script>
                function confirmJoin() {
                    return confirm('你确定要加入本队伍吗？');
                    }
                    </script>";
            echo"</div>";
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
