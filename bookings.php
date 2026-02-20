<?php
session_start();
header('Content-Type: application/json');
require 'db.php';

$method=$_SERVER['REQUEST_METHOD'];
if($method==='GET'){
  // list bookings: admin all, else user's bookings
  if(!empty($_SESSION['role']) && $_SESSION['role']==='admin'){
    $stmt=$pdo->query('SELECT e.*, u.name as user_name, u.email as user_email FROM events e LEFT JOIN users u ON e.user_id=u.id ORDER BY e.date DESC');
    echo json_encode($stmt->fetchAll());
    exit;
  }
  if(!empty($_SESSION['user_id'])){
    $stmt=$pdo->prepare('SELECT e.*, u.name as user_name FROM events e LEFT JOIN users u ON e.user_id=u.id WHERE e.user_id=? ORDER BY e.date DESC');
    $stmt->execute([$_SESSION['user_id']]);
    echo json_encode($stmt->fetchAll());exit;
  }
  // public: show upcoming approved events (optional)
  $stmt=$pdo->query("SELECT e.id,e.event_type,e.date,e.package,e.status FROM events e WHERE e.status='approved' ORDER BY e.date DESC");
  echo json_encode($stmt->fetchAll());exit;
}

// POST actions: create/update/delete/approve
if($method==='POST'){
  $action=$_POST['action'] ?? 'create';
  try{
    if($action==='create'){
      $user_id = $_SESSION['user_id'] ?? null;
      $event_type = $_POST['event_type'] ?? '';
      $date = $_POST['date'] ?? null;
      $guests = $_POST['guests'] ?? null;
      $package = $_POST['package'] ?? null;
      $status = 'pending';
      $stmt=$pdo->prepare('INSERT INTO events (user_id,event_type,date,guests,package,status) VALUES (?,?,?,?,?,?)');
      $stmt->execute([$user_id,$event_type,$date,$guests,$package,$status]);
      echo json_encode(['success'=>true,'id'=>$pdo->lastInsertId()]);exit;
    }
    if($action==='update'){
      if(empty($_POST['id'])){echo json_encode(['error'=>'Missing id']);exit;}
      $id=$_POST['id'];
      // permission: admin or owner and pending
      $stmt=$pdo->prepare('SELECT user_id,status FROM events WHERE id=?');$stmt->execute([$id]);$e=$stmt->fetch();
      if(!$e){echo json_encode(['error'=>'Not found']);exit;}
      if($_SESSION['role']!=='admin'){
        if($e['user_id']!=$_SESSION['user_id'] || $e['status']!=='pending'){echo json_encode(['error'=>'Not allowed']);exit;}
      }
      $stmt=$pdo->prepare('UPDATE events SET event_type=?,date=?,guests=?,package=? WHERE id=?');
      $stmt->execute([$_POST['event_type'],$_POST['date'],$_POST['guests'],$_POST['package'],$id]);
      echo json_encode(['success'=>true]);exit;
    }
    if($action==='delete'){
      $id=$_POST['id'] ?? 0; if(!$id){echo json_encode(['error'=>'Missing']);exit;}
      // only admin or owner
      $stmt=$pdo->prepare('SELECT user_id FROM events WHERE id=?');$stmt->execute([$id]);$e=$stmt->fetch();if(!$e){echo json_encode(['error'=>'Not found']);exit;}
      if($_SESSION['role']!=='admin' && $e['user_id']!=$_SESSION['user_id']){echo json_encode(['error'=>'Not allowed']);exit;}
      $pdo->prepare('DELETE FROM events WHERE id=?')->execute([$id]);echo json_encode(['success'=>true]);exit;
    }
    if($action==='approve'){
      if($_SESSION['role']!=='admin'){echo json_encode(['error'=>'Not allowed']);exit;}
      $id=$_POST['id'] ?? 0; $status=$_POST['status'] ?? 'approved';
      $pdo->prepare('UPDATE events SET status=? WHERE id=?')->execute([$status,$id]);echo json_encode(['success'=>true]);exit;
    }
  }catch(Exception $e){http_response_code(500);echo json_encode(['error'=>$e->getMessage()]);exit;}
}

http_response_code(405);echo json_encode(['error'=>'Method not allowed']);
