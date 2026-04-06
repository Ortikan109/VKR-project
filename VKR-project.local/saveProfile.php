<?php

include_once "lib/utils.php";
include_once "lib/session.php";
include 'DATA/users.php';

$isAuth = isset($_SESSION['hasAuth']);
$user = $isAuth ? getUserByID($_SESSION['UID']) : null;

if(!$user) 
  redirect();

unset($_SESSION['error']);

if(isset($_POST['pass']) && $_POST['pass']){
  if($_POST['pass'] !== ($_POST['pass_two'] ?? '')){
    $_SESSION['error'] = 'Не совпадают введенные пароли';
    redirect();
  }
  $user['password'] = $_POST['pass'];
  }

if(isset($_POST['login']) && !$_POST['login']){
  $_SESSION['error'] = 'Недопустимо вводить пустой логин';
  redirect();
}

$user['login'] = $_POST['login'];
$user['fio'] = $_POST['fio'];
$user['city'] = $_POST['city'];
$user['tel'] = $_POST['tel'];
$user['age'] = $_POST['age'];

if(isset($_FILES['card-avatar']) && $_FILES['card-avatar']['error'] == 0){
  $fileName = $user['id']. '_' .basename($_FILES['card-avatar']['name']);
  move_uploaded_file($_FILES['card-avatar']['tmp_name'], 'images/.$fileName');
  $user['card-avatar'] = '/images/'.$fileName;
}

if(!saveUserData($user['id'], $user))
  $_SESSION['error'] = 'Не удалось сохранить';

redirect();