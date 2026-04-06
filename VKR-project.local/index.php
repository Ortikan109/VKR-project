<?php

    include_once "lib/session.php";
    include_once "DATA/users.php";

    
    $action = $_GET['action'] ?? 'main';
    if(!file_exists("parts/$action.php")){
        $action = '404';
        http_response_code(404);
    }
    $isAuth = isset($_SESSION['hasAuth']);
    $user = $isAuth ? getUserByID($_SESSION['UID']) : null;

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

        <?php if($isAuth): ?> 
        <aside class="sidebar">           
            <?php                
                include "parts/menu.php";
            ?>           
        </aside>                
        <?php endif; ?>

        <?php
            if(!$isAuth) 
                include "parts/auth.php"
        ?>
        

        <?php if($isAuth): ?>
        <section class="content">
            <?php                
                include "parts/$action.php";                
             ?>            
        </section>
        <?php endif; ?>

    </section>

    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
    <script src="JS/swiper.js"></script>     
</body>

</html>