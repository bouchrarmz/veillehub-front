<?php
 try{
 $pdo = new PDO(
    'mysql: host=127.0.0.1 ; port=3308 ; dbname= veillehub ;charset=utf8mb4 ',
    'root',
    '123456',
    [
        PDO:: ATTR_ERRMODE => PDO::ERRMODE_EXEPTION,
        PDO:: ATRR_DEFFAULT_FETCH_MODE => PDO:: FETCH_ASSOC,
    ]
 );
 }
 catch(PDOExptoin $e){
    die('Connexion à la base impossible. Le conteneur est-il lancé ?');

 }