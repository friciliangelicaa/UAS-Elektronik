<?php

$connect = new
mysqli("localhost", "root", "", "db_elektronik");
if($connect){
    }else{
        echo "Koneksi gagal";
        exit();
    }

?>