<?php
chdir('..');
include_once "lib/utils.php";
include_once "lib/session.php";
include 'DATA/users.php';


AutoAuth(true);

function hasLoadCorrectFile(){
  return 
    isset($_FILES['photo']) && //проверка передавался ли файл?
    $_FILES['photo']['error'] == 0 && //проверка на отсутствие ошибок
    substr($_FILES['photo']['type'], 0, 6) == 'image/'; //проверка передана ли картинка? 
}

if(hasLoadCorrectFile()){
  $fileName = 'images/photos'. '/' .basename($_FILES['photo']['name']);
  move_uploaded_file($_FILES['photo']['tmp_name'], $fileName);
}

redirect();