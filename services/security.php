<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$is_authorized = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Финансовая безопасность — Социальный фонд РФ</title>
  <link rel="stylesheet" href="../style.css" />
</head>
<body>



  <header class="header">
    <div class="container">
      <div class="logo">Социальный фонд РФ</div>
      <nav class="main-nav">
        <ul>
          <li><a href="../index.php">Главная</a></li>
          <li><a href="../about/ofonde.php">О фонде</a></li>
          
          <li class="dropdown">
            <a class="dropbtn">Услуги</a>
            <ul class="dropdown-menu">
              <li><a href="../services/child-benefit.php">Единое детское пособие</a></li>
              <li><a href="../services/pension.php">Пенсии</a></li>
              <li><a href="../services/pre-pension.php">Льготы предпенсионерам</a></li>
              <li><a href="../services/social-support.php">Меры соцподдержки</a></li>
              <li><a href="../services/volunteers.php">Выплаты волонтёрам</a></li>
              <li><a href="../services/security.php">Финансовая безопасность</a></li>
            </ul>
          </li>

          <li><a href="../documents/documents.php">Документы</a></li>
          <li><a href="../contacts/info.php">Контакты</a></li>
          <li><a href="../news/new.php">Новости</a></li>
          <li><a href="../applications/my-applications.php">Мои заявки</a></li>

          <?php if ($is_authorized): ?>
            <li><a href="../logout.php">Выйти</a></li>
          <?php else: ?>
            <li><a href="../login/auth.php">Зарегистрироваться/Войти</a></li>
          <?php endif; ?>
        </ul>
      </nav>
    </div>
  </header>
  

  <main class="main-content">
    <div class="container">
      <h1 class="page-title">Ваша финансовая безопасность</h1>

      <div class="section fade-in">
        <h2>Будьте осторожны с мошенниками!</h2>
        <p>
          Сотрудники Социального фонда РФ <strong>никогда не запрашивают</strong>:
        </p>
        <ul>
          <li>Номер СНИЛС по телефону</li>
          <li>Пароли от Госуслуг</li>
          <li>Коды из SMS или электронной почты</li>
          <li>Переводы денег «для подтверждения счёта»</li>
        </ul>
      </div>

      <div class="section fade-in">
        <h2>Как защитить себя?</h2>
        <ul>
          <li>Не сообщайте персональные данные по телефону</li>
          <li>Не переходите по ссылкам из SMS и писем</li>
          <li>Используйте только официальные сайты: <strong>sfr.gov.ru</strong>, <strong>gosuslugi.ru</strong></li>
          <li>Установите двухфакторную аутентификацию в Госуслугах</li>
        </ul>
      </div>

      <div class="section fade-in">
        <h2>Что делать, если вы стали жертвой мошенников?</h2>
        <ul>
          <li>Немедленно заблокируйте карту через банк</li>
          <li>Смените пароли в Госуслугах</li>
          <li>Обратитесь в полицию</li>
          <li>Сообщите в СФР по горячей линии: 8 (800) 123-45-67</li>
        </ul>
      </div>
    </div>
  </main>

<footer class="footer">
  <div class="container">
    <div>
      <h3>О фонде</h3>
      <ul>
        <li><a href="../about/ofonde.php">Общая информация</a></li>
        <li><a href="../about/history.php">История</a></li>
        <li><a href="../about/structure.php">Структура</a></li>
      </ul>
    </div>
    <div>
      <h3>Услуги</h3>
      <ul>
        <li><a href="../services/child-benefit.php">Детские пособия</a></li>
        <li><a href="../services/pension.php">Пенсии</a></li>
        <li><a href="../services/pre-pension.php">Предпенсионеры</a></li>
      </ul>
    </div>
    <div>
      <h3>Контакты</h3>
      <ul>
        <li><a href="../contacts/info.php">Обратная связь</a></li>
        <li><a href="../contacts/offices.php">Отделения</a></li>
      </ul>
    </div>
  </div>
  <div class="educational-note">
    <p>Учебный проект по производственной практике. Не является официальным сайтом СФР РФ.</p>
  </div>
</footer>

  <script src="../script.js"></script>
</body>
</html>