<!--更新用户信息的程序-->
<?php
include 'conn.php'; // 引入连接数据库的文件
global $conn;

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ID = $_POST['ID'];
    $name = $_POST['name'];
    $username = $_POST['username'];
    $tel = $_POST['tel'];
    $password = $_POST['password'];
    $hashedPsw = password_hash($password,PASSWORD_DEFAULT); //加密
    $sex = $_POST['sex'];
    $age = $_POST['age'];

    // 处理文件上传
    $target_dir = "../image/";
    $target_file = $target_dir . basename($_FILES["pfp"]["name"]);
    move_uploaded_file($_FILES["pfp"]["tmp_name"], $target_file);

    $preID = $_SESSION['userInfo']['ID'];

    // 更新数据库
    $query = "UPDATE account SET ID='$ID', name='$name', username='$username', tel='$tel', password='$hashedPsw', sex='$sex', age='$age', pfp='$target_file' WHERE ID='$preID'";
    $conn->query($query);

    // 更新会话信息
    $userInfo = $_SESSION['userInfo'];
    $userInfo['ID'] = $ID;
    $userInfo['name'] = $name;
    $userInfo['username'] = $username;
    $userInfo['tel'] = $tel;
    $userInfo['password'] = $hashedPsw;
    $userInfo['sex'] = $sex;
    $userInfo['age'] = $age;
    $userInfo['pfp'] = $target_file;
    $_SESSION['userInfo'] = $userInfo;

    // 重定向回主页
    echo "<script>
            window.alert('更新成功，返回资料页');
                setTimeout(function() {
                window.location.replace('account.php');
                },300)
         </script>";

}
?>
