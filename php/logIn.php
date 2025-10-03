<!--登录-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>WeRace-登录</title>
    <link rel="stylesheet" href="../scss/log&sign.css">
</head>
<body>

<form action="logIn.php" method="post">
    <div class="title">登录</div>
    <input class="textField" type="text" name="tel" placeholder="输入注册电话号码"><br>
    <input class="textField" type="password" name="psw" placeholder="请输入密码"><br>
    <div class="btn">
        <input class="btnn" type="submit" value="登入">
        <input class="btnn" type="reset" value="重置"><br>
    </div>
    <a href="signUp.php">没有账号？现在就去注册!</a>
</form>


</body>
<?php
require 'conn.php';
global $conn;

if (isset($_POST['tel']) && isset($_POST['psw'])) {
    $tel = $_POST['tel'];
    $psw = $_POST['psw'];

    //查询数据库中是否存在此账号
    $query = "SELECT * FROM account WHERE tel= '$tel' ";
    $result = $conn->query($query);

    //启用会话
    session_start();
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($psw, $user['password'])) {
            // 在登录成功时
            // 创建用户信息session
            $_SESSION['userInfo'] = $user;
            echo " <script>
            alert('登录成功，点击确定跳转至主页');   
            setTimeout(function() {
                window.location.replace('home.php');
            },300);
            </script> ";
        } else {
            echo "<script>alert('密码错误');</script>";
        }
    } else {
        echo "<script>alert('手机号未注册或密码错误');</script>";
    }
}
?>
</html>



