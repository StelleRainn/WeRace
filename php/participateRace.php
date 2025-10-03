<!--赛事报名处理程序-->
<?php

include 'conn.php';
global $conn;

session_start();

if (isset($_GET['race_id'])) {
    $race_id = $_GET['race_id'];
    $user_id = $_SESSION['userInfo']['ID'];
    $sign_time = date('Y-m-d');

    $query = "INSERT INTO race_registration (race_id, user_id, sign_time) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);

    if ($stmt) {
        $stmt->bind_param('sss', $race_id, $user_id, $sign_time);

        try {
            $stmt->execute();
            echo " <script>
                alert('报名成功');   
                setTimeout(function() {
                    window.location.replace('races.php');
                }, 300);
                </script> ";
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) { // Duplicate entry error code
                echo " <script>
                    alert('您已报名过此赛事！');   
                    setTimeout(function() {
                        window.location.replace('races.php');
                    }, 300);
                    </script> ";
            } else {
                echo " <script>
                    alert('报名失败，请稍后重试。');   
                    setTimeout(function() {
                        window.location.replace('races.php');
                    }, 300);
                    </script> ";
            }
        }

        $stmt->close();
    } else {
        echo " <script>
            alert('数据库查询预处理失败，请稍后重试。');   
            setTimeout(function() {
                window.location.replace('races.php');
            }, 300);
            </script> ";
    }

    $conn->close();
}
?>

