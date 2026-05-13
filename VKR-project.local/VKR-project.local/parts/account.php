<?php
  include_once "DATA/friends.php";
  $friends = getFriendsByUserID($user['id']);
?>

<section class="account">
  <div class="account-menu">

  </div>

  <section class="account-main-content">

    <?php if(isset($error)): ?>
      <div class="error"><?= $error ?></div>
    <?php endif; ?>
     
    <form action="/POST/saveProfile.php" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="uid" value="<?= $user['id'] ?>">
      <table style="line-height: 2;">
        <tr>
          <td>Логин</td>
          <td><input required autocomplete="off" name="login" value="<?= $user['login'] ?>"></td>
        </tr>
        <tr>
          <td>Введите пароль</td>
          <td><input autocomplete="off" type="password" name="pass"></td>
        </tr>
        <tr>
          <td>Повторите пароль</td>
          <td><input autocomplete="off" type="password" name="pass_two"></td>
        </tr>
        <tr>
          <td>Аватар</td>
          <td>
            <?php if(!empty($user['avatar'])): ?>
              <div class="card-avatar" style="background-image: url(<?= $user['avatar'] ?>); margin: 0;"></div>
            <?php endif ?>
              <input type="file" name="avatar">
          </td>
        </tr>
        <tr>
          <td>ФИО</td>
          <td><input autocomplete="off" name="fio" value="<?= $user['fio'] ?>"></td>
        </tr>
        <tr>
          <td>Город</td>
          <td><input autocomplete="off" name="city" value="<?= $user['city'] ?>"></td>
        </tr>
        <tr>
          <td>Телефон</td>
          <td><input autocomplete="off" type="tel" name="tel" value="<?= $user['tel'] ?>"></td>
        </tr>
        <tr>
          <td>Возраст</td>
          <td><input autocomplete="off" type="number" min=18 max=100 name="age" value="<?= $user['age'] ?>"></td>
        </tr>
        <tr>
          <td></td>
          <td><input type="submit" value="Сохранить"></td>
        </tr>
      </table>
    </form>

  </section>
  <aside class="account-card">
    <div class="card-avatar" style="background-image: url(<?= $user['avatar'] ?>);"></div>
    <h3 class="card-name"><?= $user['fio'] ?></h3>
    <table class="card-info">
      <tr>
        <td>Город:</td> <td><?= $user['city'] ?></td>
      </tr>
      <tr>
        <td>Телефон:</td> <td><?= $user['tel'] ?></td>
      </tr>
      <tr>
        <td>Возраст:</td> <td><?= $user['age'] ?></td>
      </tr>      
    </table>

    <div class="friends">
      <h3>Друзья</h3>
      <div class="friends-as">
      <?php foreach($friends as $friend): ?>
      <article class="friend" onclick="location='?action=friend&uid=<?= $friend['id']?>'">
        <div class="friend-avatar" style="background-image: url(<?= $friend['avatar'] ?> ?>);"></div>
        <h4><?= $friend['fio'] ?></h4>        
      </article>
      <?php endforeach; ?>
      </div>
    </div>
  </aside>

</section>