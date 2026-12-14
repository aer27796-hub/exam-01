<?php
require_once __DIR__ . 'server/config.php';
function back_error(){ header('Location: signup.php?error=1'); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: signup.php'); exit; }
$name = trim($_POST['name'] ?? ''); $phone = trim($_POST['phone'] ?? ''); $email = trim($_POST['email'] ?? ''); $course = trim($_POST['course'] ?? '');
$allowed = ['Английский','Немецкий','Испанский','Французский'];
if (!preg_match('/^[А-Яа-яЁё]+(?:\s+[А-Яа-яЁё]+)*$/u', $name) || !preg_match('/^\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}$/', $phone) || !filter_var($email, FILTER_VALIDATE_EMAIL) || !in_array($course,$allowed,true) || empty($_POST['consent'])) back_error();
try { $pdo = get_db_connection(); $stmt = $pdo->prepare('INSERT INTO bookings (full_name, phone, email, course) VALUES (:name,:phone,:email,:course)'); $stmt->execute(['name'=>$name,'phone'=>$phone,'email'=>$email,'course'=>$course]); header('Location: signup.php?success=1'); exit; }
catch (Throwable $e) { error_log($e->getMessage()); back_error(); }
