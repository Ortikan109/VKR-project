<header class="header">
    <a class="logo" href="">
      <img class="logo_dog" src="/images/main_logo.svg" alt="Главный логотип сайта. Собачка с сердечком на носу">
    </a>
    <h1 class="headline">Найди себе пушистого друга</h1>
    <div class="person">

        <?php if(!$isAuth): ?>
        <a class="reg" href="">Регистрация</a>
        <?php endif; ?>
        
        <?php if($isAuth): ?>
        <form style="margin-right: 10px;" action="logout.php" method="post">
             <button type="submit">Выход</button>
        </form>
        <?php endif; ?>
        
        <?php if($isAuth): ?>
        <a class="person-account" href="">
            <div class="avatar" style="background-image: url(<?= $user['avatar'] ?>);"></div>
            <div>
                <h2 class="person-name"><?= $user['fio'] ?></h2>
                <a class="person-account" href="/?action=account">Личный кабинет</a>
            </div>
        </a>
        <?php endif; ?>
    </div>
</header>