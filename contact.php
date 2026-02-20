<?php
header('Content-Type: application/json');
require 'db.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){echo json_encode(['error'=>'Invalid method']);exit;}
$name=trim($_POST['name'] ?? '');
$email=trim($_POST['email'] ?? '');
$phone=trim($_POST['phone'] ?? '');
$eventType=trim($_POST['eventType'] ?? $_POST['event_type'] ?? '');
$date=trim($_POST['date'] ?? '');
$guests=trim($_POST['guests'] ?? null);
$package=trim($_POST['package'] ?? null);
$message=trim($_POST['message'] ?? '');
if(!$name || !$email || !$eventType){echo json_encode(['error'=>'Missing fields']);exit;}
try{
  $stmt=$pdo->prepare('INSERT INTO contacts (name,email,phone,event_type,event_date,guests,package,message,created_at) VALUES (?,?,?,?,?,?,?,?,NOW())');
  $stmt->execute([$name,$email,$phone,$eventType,$date,$guests,$package,$message]);
  echo json_encode(['success'=>true]);
}catch(Exception $e){http_response_code(500);echo json_encode(['error'=>$e->getMessage()]);}
