<?php
chdir('..');
include_once "lib/utils.php";
include_once "lib/session.php";
include 'DATA/users.php';

$user = getUserByLogin($_POST['login']);


if($user === null){
  header('Location: '. $_SERVER['HTTP_REFERER']);
  exit;
}

if($user['password'] != $_POST['pass']){
  header('Location: '. $_SERVER['HTTP_REFERER']);
  exit;
}

$_SESSION['hasAuth'] = true;
$_SESSION['UID'] = $user['id'];
header('Location: index.php');