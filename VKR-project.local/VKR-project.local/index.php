<?php

    include_once "lib/session.php";
    include_once "DATA/users.php";

    
    $action = $_GET['action'] ?? 'main';
    if(!file_exists("parts/$action.php")){
        $action = '404';
        http_response_code(404);
    }
    AutoAuth(false);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Найди себе пушистого друга</title>
    
    <link rel="stylesheet" href="/styles/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css"/>        
</head>

<body>
    <section class="main-container">
        <?php
            include "parts/header.php";
        ?>

         
        <aside class="sidebar">           
            <?php                
                include "parts/menu.php";
            ?>           
        </aside>                
        

        <div class="form-auth">
            <form class="auth-form" action="auth.php" method="POST">
            <table class="auth-tab">
                <tr>
                    <td>Логин</td>            
                    <td><input class="log-pass" name="login" placeholder="Введите свой логин"></td>
                </tr>

                <tr>
                    <td>Пароль</td>
                    <td><input class="log-pass" name="pass" type="password"placeholder="***********"></td>
                </tr>
            </table>
        <input class="auth-btn" type="submit" value="Войти"></td>
            </form >
        </div>
        

        
        <section class="content">
            <?php                
                include "parts/$action.php";                
             ?>            
        </section>
        

    </section>

    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
    <script src="JS/swiper.js"></script>
    <script src="JS/auth.js" defer></script>     
</body>

</html>