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
  <title>Новости — Социальный фонд РФ</title>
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
      <h1 class="page-title">Новости</h1>

      <div class="section fade-in">
        <h2><a href="news-detail.php" style="color: var(--primary); text-decoration: none;">С 1 октября 2025 года увеличены детские пособия</a></h2>
        <p><em>22 октября 2025 г.</em></p>
        <p>
          Размер единого детского пособия повышен на 8,5% в связи с индексацией прожиточного минимума. Теперь максимальная выплата составляет 100% ПМ на ребёнка.
        </p>
      </div>

      <div class="section fade-in">
        <h2>Запущен новый раздел «Финансовая безопасность»</h2>
        <p><em>15 октября 2025 г.</em></p>
        <p>
          На сайте СФР появился специальный раздел с рекомендациями по защите от мошенников. Гражданам напоминают: сотрудники фонда никогда не звонят с просьбой назвать СНИЛС или коды из СМС.
        </p>
      </div>

      <div class="section fade-in">
        <h2>Более 5 млн семей получили единое пособие в 2025 году</h2>
        <p><em>5 октября 2025 г.</em></p>
        <p>
          С момента запуска программы в январе 2023 года фонд назначил выплаты более чем 12 миллионам детей.
        </p>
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