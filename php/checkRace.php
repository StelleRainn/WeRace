<!--查看指定的比赛-->
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>WeRace-查看赛事</title>
    <link rel="stylesheet" href="../scss/myteam.css">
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

    if (isset($_GET['race_id'])) {
        $race_id = $_GET['race_id'];

        $query = "select * from races where race_id = '$race_id'";
        $result = $conn->query($query);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {

                echo "<div class='name'>";
                echo "赛事名称：".$row['race_name']."</div><br>";

                echo "<div class='detail'>";
                echo "比赛场地：".$row['race_place']."<br>";
                echo "距离：".$row['distance']."<br>";
                echo "赛事日期：".$row['race_time']."<br>";
                echo "报酬：".$row['reward']."<br>";
            }
            mysqli_free_result($result);
            echo "<a href='participateRace.php?race_id=" . $race_id . "' onclick='return confirmJoin()'>
                    参加比赛！
                   </a>";
            echo "<script>
                function confirmJoin() {
                    return confirm('参加此赛事？');
                    }
                    </script>";
        } else {
            echo "未找到比赛信息。";
        }
    } else {
        echo "无效的比赛ID。";
    }
    echo "</div>";

    mysqli_close($conn);

    ?>

</section>


</body>
</html>
