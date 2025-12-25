<?php
include "connect.php";

$mem_id = $_GET['mem_id'];
$sql = "DELETE FROM member WHERE mem_id='$mem_id'";
$result = mysqli_query($con, $sql);

if($result){
    header("Location: showMem.php");
}else{
    echo "ไม่สามารถลบข้อมูลได้: " . mysqli_error($con);
}
?>
