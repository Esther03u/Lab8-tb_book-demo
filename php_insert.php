<?php
$link = mysqli_connect("localhost", "root", "", "cs67", 3307);
if ($link) {
    //echo "เชื่อมต่อฐานข้อมูลสำเร็จ";
    mysqli_set_charset($link, "utf8");
} else {
    echo "เชื่อมต่อฐานข้อมูลไม่สำเร็จ";
    exit();
}
$sql = "insert into tb_book (id,title,author)
        values(null,'PHP & MySQL','Khanisorn')";
$result = mysqli_query($link, $sql);
if ($result) {
    echo "สามารถแทรกข้อมูลเสร็จเรียบร้อยแล้ว";
} else {
    echo "ไม่สามารถแทรกข้อมูลได้";
}
mysqli_close($link);
?>