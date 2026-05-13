<?php
include_once "users.php";
$friends = json_decode(file_get_contents('DATA/friends.json'),  true);


function getFriendsByUserID(int $id): ?array {
  global $friends;
  $result = [];
  foreach($friends as $friend)
    if($friend['user_one_id'] == $id)
      $result[] = $friend['user_two_id'];
    elseif($friend['user_two_id'] == $id)
      $result[] = $friend['user_one_id'];

    if(count($result) > 0)
      foreach($result as &$res)
        $res = getUserByID($res);
    return $result;

}