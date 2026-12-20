<?php
  $host="localhost";
  $dbname="minilab";
  $user="root";
  $password="root";
  $port=3307;


  try{
  
    $pdo= new PDO(
    "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
    $user,
    $password,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // erreur SQL = exception
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
     );
    // echo "connected" .  "<br>"; 
    
  }catch (PDOException $e){
    die('Connexion impossible : ' . $e->getMessage());
  }

?>