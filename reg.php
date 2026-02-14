<?php
include "./app/connect.php";
// include_once "./app/nav.php";
$errormessage = "";
$login_errormessage = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'register' && !empty($_POST['email']) && !empty($_POST['password'])) {
        try {
            // Проверяем, существует ли уже такой email
            $stmt = $conn->prepare("SELECT id FROM info WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => $_POST['email']]);

            if ($stmt->rowCount() > 0) {
                $errormessage = 'Пользователь с таким email уже зарегистрирован';
            } else {
                // Регистрируем нового пользователя
                $stmt = $conn->prepare("
                    INSERT INTO info 
                    (email, password, number) 
                    VALUES 
                    (:email, :password, :number)
                ");

                $stmt->execute([
                    'email'    => trim($_POST['email']),
                    'password' => $_POST['password'], 
                    'number'   => '',
                ]);

                // Успешная регистрация
                setcookie("email", $_POST['email'], time() + 3600 * 24 * 30, "/");
                header("Location: ac.php");
                exit;
            }
        } catch (PDOException $e) {
            $errormessage = "Ошибка базы данных: " . $e->getMessage();
        }
    } elseif ($action === 'login' && !empty($_POST['email']) && !empty($_POST['password'])) {
        try {
            $stmt = $conn->prepare("SELECT id, email, password FROM info WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => $_POST['email']]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && $_POST['password'] === $user['password']) { 
                setcookie("email", $user['email'], time() + 3600 * 24 * 30, "/");
                header("Location: ac.php");
                exit;
            } else {
                $login_errormessage = 'Неверный email или пароль';
            }
        } catch (PDOException $e) {
            $login_errormessage = "Ошибка базы данных: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>It-nakhodka</title>
    <link rel="stylesheet" href="/css/reg.css">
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
    <div class="low"></div>
    
    <div class="txt">
        <a>Впервые на сайте? Зарегистрируйтесь.</a>
    </div>
    <?php if (!empty($errormessage)): ?>
        <div class="error"><?php echo $errormessage; ?></div>
    <?php endif; ?>
    <form method="post">
        <input type="hidden" name="action" value="register">
        <div class="reg1">
            <a>Электронная почта</a> 
            <div class="v">
                <input name="email" type="email" placeholder="abc@mail.ru" required>
            </div>
            <a>Пароль</a>
            <div class="v">
                <input name="password" type="password" placeholder="123456" required>
            </div>
            <div class="b">
                <button type="submit">Зарегистрироваться</button>
            </div>
        </div>
    </form>
    
    <div class="low"></div>
    
    <div class="txt">
        <a>Уже зарегистрированы? Войдите.</a>
    </div>
    <?php if (!empty($login_errormessage)): ?>
        <div class="error"><?php echo $login_errormessage; ?></div>
    <?php endif; ?>
    <form method="post">
        <input type="hidden" name="action" value="login">
        <div class="reg1">
            <a>Электронная почта</a>
            <div class="v">
                <input name="email" type="email" placeholder="abc@mail.ru" required>
            </div>
            <a>Пароль</a>
            <div class="v">
                <input name="password" type="password" placeholder="123456" required>
            </div>
            <div class="b">
                <button type="submit">Войти</button>
            </div>
        </div>
    </form>
    
    <footer>
        <div class="foot"></div>
        <div class="foot2"></div>
    </footer>
</body>
</html>