<?php
// xampp 
try{
    //データベースに接続
    $db = new PDO('mysql:dbname=4697939_hosain;host=fdb1034.awardspace.net;
    charset=utf8','root','');
    // var_dump($db);
}catch(PDOException $e){
    print("接続エラー");
}
