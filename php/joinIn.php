<!--加入车队的处理程序-->
<?php

include 'conn.php';
global $conn;

session_start();

if(isset($_GET['team_id'])) {
    $team_id= $_GET['team_id'];
    $currentDate= date('Y-m-d');

    $member_id=$_SESSION['userInfo']['ID'];

    $query="update member_team set team_id = '$team_id' , join_time='$currentDate' 
            where member_id = '$member_id'";
    if($conn->query($query)==true){
        echo " <script>
            alert('入队成功，点击返回');   
            setTimeout(function() {
                window.location.replace('myteam.php');
            },300);
            </script> ";
    } else {
        echo "错误: " . $query . "<br>" . $conn->error;
    }

}

?>