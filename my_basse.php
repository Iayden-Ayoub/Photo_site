<?php
 $host='localhost';
 $user='root';
 $password='';
 $db='botola';
 $port=308;
 $conn=new PDO("mysql:host=$host;dbname=$db;port=$port",$user,$password);
 $conn->SetAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
?>
