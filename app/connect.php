<?php
$DB = "nakhodka";
$user = "root";
$password = "";
try {
    $conn = new PDO("mysql:host=localhost;dbname=".$DB,$user,$password);
} catch(PDOException $err){
    echo 'ОШИБКА ПОДКЛЮЧЕНИЯ' . $err -> getMessage();
}
?>