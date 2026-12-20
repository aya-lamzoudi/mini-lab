<?php
  require 'config/database.php';

  $data=$pdo->query("SELECT COUNT(*) FROM produits")->fetchColumn() . ' livres' . PHP_EOL;
  echo $data;
?>