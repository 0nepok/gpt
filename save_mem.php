<?php
include "connect.php";

$mem_id = $_POST['mem_id'];
$mem_name = $_POST['mem_name'];
$mem_username = $_POST['mem_username'];
$mem_password = $_POST['mem_password'];
$mem_email = $_POST['mem_email'];

$sql = "UPDATE member SET 
            mem_name='$mem_name',
            mem_username='$mem_username',
            mem_password='$mem_password',
            mem_email='$mem_email'
        WHERE mem_id='$mem_id'";
$result = mysqli_query($con, $sql);

if($result){
    header("Location: showMem.php");
}else{
    echo "ไม่สามารถอัพเดทข้อมูลได้: " . mysqli_error($con);
}
?>
