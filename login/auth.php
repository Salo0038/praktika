<?php
require_once __DIR__ . '/../config.php';

$error = '';
$show_login = true;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'register') {
        $full_name = trim($_POST['full_name'] ?? '');
        $snils_raw = trim($_POST['snils'] ?? '');
        $birth_date = $_POST['birth_date'] ?? '';
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (strlen($full_name) < 5) {
            $error = 'ФИО должно быть не короче 5 символов';
        } elseif (strlen($password) < 6) {
            $error = 'Пароль — не менее 6 символов';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Неверный email';
        } else {
            $snils_digits = preg_replace('/\D/', '', $snils_raw);
            if (strlen($snils_digits) !== 11) {
                $error = 'СНИЛС должен содержать 11 цифр';
            } else {
                $snils = substr($snils_digits, 0, 3) . '-' .
                         substr($snils_digits, 3, 3) . '-' .
                         substr($snils_digits, 6, 3) . ' ' .
                         substr($snils_digits, 9, 2);

                if (empty($birth_date)) {
                    $error = 'Укажите дату рождения';
                } else {
                    $stmt = $pdo->prepare("SELECT id FROM users WHERE snils = ? OR email = ?");
                    $stmt->execute([$snils, $email]);
                    if ($stmt->fetch()) {
                        $error = 'Пользователь с таким СНИЛС или email уже существует';
                    } else {
                        $hash = password_hash($password, PASSWORD_DEFAULT);
                        $stmt = $pdo->prepare("
                            INSERT INTO users (full_name, snils, birth_date, email, password_hash)
                            VALUES (?, ?, ?, ?, ?)
                        ");
                        $stmt->execute([$full_name, $snils, $birth_date, $email, $hash]);

                        // Автоматический вход
                        $stmt = $pdo->prepare("SELECT id, full_name, email FROM users WHERE email = ?");
                        $stmt->execute([$email]);
                        $user = $stmt->fetch();
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['user_name'] = $user['full_name'];

                        // Перенаправление: админ → в админку, обычный → на главную
                        if ($user['email'] === 'admin@admin.ru') {
                            header('Location: ../admin/index.php');
                        } else {
                            header('Location: ../index.php');
                        }
                        exit;
                    }
                }
            }
        }
        $show_login = false;

    } elseif (isset($_POST['action']) && $_POST['action'] === 'login') {
        $email = trim($_POST['login_email'] ?? '');
        $password = $_POST['login_password'] ?? '';

        if (!$email || !$password) {
            $error = 'Заполните все поля';
        } else {
            $stmt = $pdo->prepare("SELECT id, full_name, email, password_hash FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];

                // Перенаправление в зависимости от email
                if ($user['email'] === 'admin@admin.ru') {
                    header('Location: ../admin/index.php');
                } else {
                    header('Location: ../index.php');
                }
                exit;
            } else {
                $error = 'Неверный email или пароль';
            }
        }
        $show_login = true;
    }
}

require_once 'auth-form.php';
?>