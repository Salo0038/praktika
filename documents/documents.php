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
  <title>Документы — Социальный фонд РФ</title>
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
      <h1 class="page-title">Нормативные документы</h1>

      <div class="section fade-in">
        <h2>Федеральные законы и постановления</h2>
        <ul style="padding-left: 1.5rem; margin-top: 1rem; line-height: 1.8;">
          <li>Федеральный закон № 149-ФЗ «О социальном фонде Российской Федерации»</li>
          <li>Федеральный закон № 400-ФЗ «О страховых пенсиях»</li>
          <li>Федеральный закон № 166-ФЗ «О государственном пенсионном обеспечении»</li>
          <li>Постановление Правительства РФ от 29.12.2023 № 2540 «О порядке назначения единого пособия гражданам, имеющим детей»</li>
          <li>Постановление Правительства РФ от 15.04.2024 № 678 «Об утверждении правил формирования и ведения федерального регистра лиц, имеющих право на меры социальной поддержки»</li>
        </ul>
      </div>

      <div class="section fade-in">
        <h2>Административные регламенты</h2>
        <ul style="padding-left: 1.5rem; margin-top: 1rem; line-height: 1.8;">
          <li>Административный регламент предоставления государственной услуги по назначению пенсий</li>
          <li>Административный регламент предоставления государственной услуги по назначению единого пособия</li>
          <li>Административный регламент выдачи справок и иных документов</li>
        </ul>
      </div>

      <div class="section fade-in">
        <h2>Бланки заявлений и форм</h2>
        <p>Бланки можно скачать и заполнить вручную или подать заявление в электронном виде через портал Госуслуг.</p>
        <ul style="padding-left: 1.5rem; margin-top: 1rem; line-height: 1.8;">
          <li>Заявление о назначении единого детского пособия</li>
          <li>Заявление о назначении пенсии</li>
          <li>Заявление на получение справки о размере пенсии</li>
          <li>Согласие на обработку персональных данных</li>
        </ul>
      </div>

      <div class="section fade-in">
        <h2>Положения и методические рекомендации</h2>
        <ul style="padding-left: 1.5rem; margin-top: 1rem; line-height: 1.8;">
          <li>Положение о защите персональных данных в СФР</li>
          <li>Методические рекомендации по оформлению инвалидности</li>
          <li>Рекомендации по подаче заявлений через МФЦ</li>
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