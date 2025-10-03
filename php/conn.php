<!--数据库连接程序，修改变量以连接数据库-->
<?php

$servername = "localhost";
$username = "root";
$password = "3186287129Qq";
$dbname = "werace";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connected Failed" . $conn->connect_error);
} else
//    echo "Connected Success.\n";

mysqli_query($conn, "set names utf8");

return $conn;
?>