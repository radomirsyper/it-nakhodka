<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>It-nakhodka</title>
    <link rel="stylesheet" href="css/ac.css">
</head>
<body>
    <div class="verh">
        <a href="index.php">
            <img src="pics/logo-Photoroom.png">
        </a>
        <a href="service.php">
            <button>Сервисный центр</button>
        </a>
        <a href="info.php">
        <button>О магазине</button>
        </a>
        <a href="contacts.php">
            <button>Контакты</button>
        </a>
        <a href="reg.php">
            <button>Авторизация</button>
        </a>
    </div>
        <div class="low">
    </div>
    <div class="txt">
        <a>Добро пожаловать!</a>
    </div>
    <div class="txt">
        <a>Текушие заказы: 1</a>
    </div>
    <div class="txt">
        <a>Статус заказа: Ремонт</a>
    </div>
    <div class="txt">
        <a>Информация о заказе</a>
    </div>
    <div class="txt">
        <a>Устройство: Телефон</a>
    </div>
    <div class="txt">
        <a>Модель: Iphone X</a>
    </div>
        </div>
        </div>
        <div class="low">
    </div>

        
    
    <div class="txt">
        <a>Ваша электронная почта: </a>
        <?php echo  $_COOKIE['email'] ?>
    </div>
    <div class="b">
        <!-- <button>Сменить номер или почту</button> -->
        <a href="index.php">
            <button>Выйти</button>
        </a>
    </div>
    <footer>
        <div class="foot">
        </div>
        <div class="foot2">
        </div>
        </footer>
</body>
</html>