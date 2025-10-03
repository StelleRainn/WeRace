<!--注册程序-->
<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/html">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>WeRace-注册</title>
    <link rel="stylesheet" href="../scss/log&sign.css">
</head>
<body>

<form action="signUp.php" method="post">
    <div class="title">注册</div>
    <input class="textField" type="text" name="ID" placeholder="公民身份证号码"><br>
    <input class="textField" type="text" name="name" placeholder="姓名"><br>
    <input class="textField" type="text" name="tel" placeholder="电话"><br>
    <input class="textField" type="text" name="age" placeholder="年龄"><br>
    <input class="textField" type="text" name="username" placeholder="昵称"><br>

    <select name="sex" id="sex">
        <option value="">选择您的性别</option>
        <option value="男">男</option>
        <option value="女">女</option>
        <option value="保密">非二元/保密</option>
    </select>

    <input class="textField" type="password" name="psw" placeholder="密码"><br>
    <input class="textField" type="password" name="confirmPsw" placeholder="再次输入密码"><br>
    <div class="btn">
        <input class="btnn" type="submit" name= "submit" value="注册" >
        <input class="btnn" type="reset" name="reset" value="重置"><br>
    </div>
    <a href="logIn.php">已有账号？点击这里去登录</a>

</form>


</body>
<?php
require 'conn.php';
global $conn;

if (isset($_POST['ID']) && isset($_POST['name']) && isset($_POST['tel']) && isset($_POST['psw']) && isset($_POST['confirmPsw'])) {
    //print_r($_POST);

    //获取表单数据
    $ID = $_POST['ID'];
    $name = $_POST['name'];
    $age = $_POST['age'];
    $tel = $_POST['tel'];
    $username = $_POST['username'];
    $sex = $_POST['sex'];
    $psw = $_POST['psw'];
    $confirmPsw = $_POST['confirmPsw'];

    //密码验证
    if ($psw == $confirmPsw) {

        //检查该手机号是否已经被注册
        $query = "select * from account where tel = '$tel' ";
        $result = $conn->query($query);

        if ($result->num_rows == 0) { //没有被注册
            //对密码进行哈希处理
            $hashedPsw = password_hash($psw,PASSWORD_DEFAULT);
            $sql = "INSERT INTO account(ID, name, tel, age, username, sex, password) 
                    values ('$ID','$name','$tel', '$age', '$username', '$sex', '$hashedPsw')";
            if ($conn->query($sql)) {
                //先手加入成员-车队表
                $sync = "insert into member_team(member_id)
                         values ('$ID')";
                $conn->query($sync);
                echo " <script>alert('注册成功，现在就去登录！'); </script> ";
                echo "<script> 
                      setTimeout(function () {
                            window.location.replace('logIn.php');
                      },300) </script>";

            } else {
                echo "<script>alert('注册异常，请重试'); </script>";
            }
        } else {
            echo "<script>alert('该手机号码已被注册'); </script>";
        }
    } else {
        echo "<script>alert('两次密码不一致'); </script>";
    }
}


?>

</html>
