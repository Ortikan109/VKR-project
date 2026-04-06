<?php
function redirect($toUrl = ''){
  if(empty($toUrl))
    $toUrl = $_SERVER['HTTP_REFERER'];
  header('Location:' . $toUrl);
  exit;
}