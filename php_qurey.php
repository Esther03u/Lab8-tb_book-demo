<?php
    $link = mysqli_connect("localhost", "root", "", "cs67", 3307);
    if ($link) {
        //echo "เชื่อมต่อฐานข้อมูลสำเร็จ";
        mysqli_set_charset($link, "utf8");
    } else {
        echo "เชื่อมต่อฐานข้อมูลไม่สำเร็จ";
        exit();
    }
    echo "<h3>::รายการหนังสือ::</h3>";
    $sql = "select * from tb_book";
    $result = mysqli_query($link, $sql);
    while ($row = mysqli_fetch_row($result)) {
    $id = $row[0];
    $title = $row[1];
    $author = $row[2];
    echo "$id, $title , $author <br/>";
    }

    mysqli_close($link);
?>