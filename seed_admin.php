<?php
// Run once to create admin user with hashed password
require 'db.php';
// Change these values as needed
$adminName = 'Admin';
$adminEmail = 'admin@infinitybliss.local';
$adminPass = 'admin123';
try{
  $stmt=$pdo->prepare('SELECT id FROM users WHERE email=?');$stmt->execute([$adminEmail]);if($stmt->fetch()){echo "Admin already exists\n";exit;}
  $hash=password_hash($adminPass,PASSWORD_DEFAULT);
  $pdo->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,"admin")')->execute([$adminName,$adminEmail,$hash]);
  echo "Admin created: $adminEmail (password: $adminPass)\n";
}catch(Exception $e){echo 'Error: '.$e->getMessage();}
