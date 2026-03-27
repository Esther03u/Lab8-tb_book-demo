<?php
    $link = mysqli_connect("localhost","root"," ","cs67", 3307);
    $check = mysqli_close($link);
    if($check) {
        echo "ปิดการเชื่อมต่อฐานข้อมูล MySQL";
    }
?>