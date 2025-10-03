<!--退出一个车队的程序-->
<?php

include 'conn.php';
global $conn;

session_start();

if(isset($_GET['team_id'])) {

    $member_id=$_SESSION['userInfo']['ID'];

    $query="update member_team set team_id = NULL , join_time=NULL 
            where member_id = '$member_id'";
    if($conn->query($query)==true){
        echo " <script>
            alert('您已退出此车队');   
            setTimeout(function() {
                window.location.replace('myteam.php');
            },300);
            </script> ";
    } else {
        echo "错误: " . $query . "<br>" . $conn->error;
    }

}
?>