<?php

function db(){
    $pdo = new PDO( 
        "mysql:host=localhost;dbname=velo_nador;charset=utf8mb4",
        "root",
        "Younes-2005",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
        return $pdo;
}