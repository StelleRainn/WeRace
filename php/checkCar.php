<!--查看车库中的指定车辆-->
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>WeRace-车型查看</title>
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

<section class="section2">
    <?php

    include "conn.php";
    global $conn;

    if (isset($_GET['car_id'])) {
        $car_id = $_GET['car_id'];

        $query = "select * from mycar where car_id = '$car_id'";
        $result = $conn->query($query);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='name'>";
                echo $row['type'] . "<br></div>";

                echo "<div class='detail'>";
                echo "性能参数：</br></br>";
                echo "马力: " . $row['horsepower'] . "<br><br>";
                echo "扭矩: " . $row['torque'] . "<br><br>";
                echo "零百: " . $row['accelerate'] . "<br><br>";
                echo "</div>";
            }
            mysqli_free_result($result);
        } else {
            echo "未找到车辆信息。";
        }
    } else {
        echo "无效的车辆ID。";
    }


    mysqli_close($conn);

    ?>

</section>


</body>
</html>
