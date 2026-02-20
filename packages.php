<?php
session_start();
header('Content-Type: application/json');
require 'db.php';

if($_SERVER['REQUEST_METHOD']==='GET'){
  $stmt=$pdo->query('SELECT * FROM packages ORDER BY id');echo json_encode($stmt->fetchAll());exit;
}

if($_SERVER['REQUEST_METHOD']==='POST'){
  if(empty($_SESSION['role']) || $_SESSION['role']!=='admin'){echo json_encode(['error'=>'Not allowed']);exit;}
  $action=$_POST['action'] ?? 'create';
  try{
    if($action==='create'){
      $name=$_POST['name']??''; $price=$_POST['price']??''; $desc=$_POST['description']??'';
      $stmt=$pdo->prepare('INSERT INTO packages (name,price,description) VALUES (?,?,?)');$stmt->execute([$name,$price,$desc]);echo json_encode(['success'=>true]);exit;
    }
    if($action==='update'){
      $id=$_POST['id'];$stmt=$pdo->prepare('UPDATE packages SET name=?,price=?,description=? WHERE id=?');$stmt->execute([$_POST['name'],$_POST['price'],$_POST['description'],$id]);echo json_encode(['success'=>true]);exit;
    }
    if($action==='delete'){
      $id=$_POST['id'];$pdo->prepare('DELETE FROM packages WHERE id=?')->execute([$id]);echo json_encode(['success'=>true]);exit;
    }
  }catch(Exception $e){http_response_code(500);echo json_encode(['error'=>$e->getMessage()]);exit;}
}

http_response_code(405);echo json_encode(['error'=>'Method not allowed']);
