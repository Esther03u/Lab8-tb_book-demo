<?php
$link = mysqli_connect("localhost", "root", "", "cs67", 3307);
if ($link) {
    //echo "เชื่อมต่อฐานข้อมูลสำเร็จ";
    mysqli_set_charset($link, "utf8");
} else {
    echo "เชื่อมต่อฐานข้อมูลไม่สำเร็จ";
    exit();
}
$sql = "update tb_book set author='Kason Ham' where id=1";
$result = mysqli_query($link, $sql);
if ($result) {
    echo "สามารถแก้ไขข้อมูลเสร็จเรียบร้อยแล้ว";
} else {
    echo "ไม่สามารถแก้ไขข้อมูลได้";
}
mysqli_close($link);
?>