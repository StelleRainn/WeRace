<!--退出一个赛事的处理程序-->
<?php

include 'conn.php';
global $conn;

session_start();

if(isset($_GET['race_id'])) {

    $user_id=$_SESSION['userInfo']['ID'];
    $race_id=$_GET['race_id'];

    $query="delete  from race_registration
       where race_id = '$race_id' and user_id = '$user_id' ";
    if($conn->query($query)==true){
        echo " <script>
            alert('您已退出此赛事');   
            setTimeout(function() {
                window.location.replace('races.php');
            },100);
            </script> ";
    } else {
        echo "错误: " . $query . "<br>" . $conn->error;
    }
}
?>
