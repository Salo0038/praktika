<?php
// Проверка авторизации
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
  <title>Социальный фонд РФ — Главная</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <header class="header">
    <div class="container">
      <div class="logo">Социальный фонд РФ</div>
      <nav class="main-nav">
        <ul>
          <li><a href="index.php">Главная</a></li>
          <li><a href="about/ofonde.php">О фонде</a></li>
          
          <li class="dropdown">
            <a class="dropbtn">Услуги</a>
            <ul class="dropdown-menu">
              <li><a href="services/child-benefit.php">Единое детское пособие</a></li>
              <li><a href="services/pension.php">Пенсии</a></li>
              <li><a href="services/pre-pension.php">Льготы предпенсионерам</a></li>
              <li><a href="services/social-support.php">Меры соцподдержки</a></li>
              <li><a href="services/volunteers.php">Выплаты волонтёрам</a></li>
              <li><a href="services/security.php">Финансовая безопасность</a></li>
            </ul>
          </li>

          <li><a href="documents/documents.php">Документы</a></li>
          <li><a href="contacts/info.php">Контакты</a></li>
          <li><a href="news/new.php">Новости</a></li>
          <li><a href="applications/my-applications.php">Мои заявки</a></li>

          <?php if ($is_authorized): ?>
            <li><a href="logout.php">Выйти</a></li>
          <?php else: ?>
            <li><a href="login/auth.php">Зарегистрироваться/Войти</a></li>
          <?php endif; ?>
        </ul>
      </nav>
    </div>
  </header>

  <section class="hero">
    <div class="container">
      <h1>Социальная поддержка для каждого гражданина</h1>
      <p>Назначение пенсий, пособий и мер социальной защиты — быстро, прозрачно, в одном окне.</p>
    </div>
  </section>

  <main class="main-content">
    <div class="container">
      <div class="grid-3">
        <a href="services/child-benefit.php" class="card fade-in">
          <img src="https://sfr.gov.ru/data/mainpage/c85c9d7a-9a31-42e8-9d40-7ca150afb95b-small.jpg" alt="Единое детское пособие" class="card-img">
          <div class="card-body">
            <h3>Единое детское пособие</h3>
            <p>Для семей с детьми от 0 до 17 лет. Назначается с учётом доходов и имущества.</p>
          </div>
        </a>

        <a href="services/pension.php" class="card fade-in">
          <img src="https://sfr.gov.ru/data/mainpage/f23c3813-3276-4460-bec4-fe144eaa8d3c-small.jpg" alt="Пенсия" class="card-img">
          <div class="card-body">
            <h3>Выплата и доставка пенсии</h3>
            <p>Пенсии выплачиваются ежемесячно через банк, Почту России или доставочную организацию.</p>
          </div>
        </a>

        <a href="services/pre-pension.php" class="card fade-in">
          <img src="https://sfr.gov.ru/data/mainpage/c8760105-b7ae-4eeb-8bd6-1d816bc687b2-small.jpg" alt="Предпенсионеры" class="card-img">
          <div class="card-body">
            <h3>Льготы предпенсионерам</h3>
            <p>Налоговые, трудовые и социальные гарантии за 5 лет до пенсии.</p>
          </div>
        </a>

        <a href="services/social-support.php" class="card fade-in">
          <img src="https://sfr.gov.ru/data/mainpage/622923b4-506e-4be0-8864-754cfa878739-small.jpg" alt="Соцподдержка" class="card-img">
          <div class="card-body">
            <h3>Меры соцподдержки</h3>
            <p>Для инвалидов, ветеранов, многодетных семей и других категорий граждан.</p>
          </div>
        </a>

        <a href="services/volunteers.php" class="card fade-in">
          <img src="https://sfr.gov.ru/data/mainpage/67ce75da-ceb8-49e9-89f5-d837007fab4f-small.jpg" alt="Волонтёры" class="card-img">
          <div class="card-body">
            <h3>Выплаты волонтёрам</h3>
            <p>Единовременные выплаты за участие в гуманитарных миссиях в новых регионах РФ.</p>
          </div>
        </a>

        <a href="services/security.php" class="card fade-in">
          <img src="https://sfr.gov.ru/data/mainpage/a47682e2-5745-4bc3-9cbc-752932df1bb7-small.jpg" alt="Безопасность" class="card-img">
          <div class="card-body">
            <h3>Финансовая безопасность</h3>
            <p>Как избежать мошенничества и защитить свои персональные данные.</p>
          </div>
        </a>
      </div>
    </div>
  </main>

  <footer class="footer">
    <div class="container">
      <div>
        <h3>О фонде</h3>
        <ul>
          <li><a href="about/ofonde.php">Общая информация</a></li>
          <li><a href="about/history.php">История</a></li>
          <li><a href="about/structure.php">Структура</a></li>
        </ul>
      </div>
      <div>
        <h3>Услуги</h3>
        <ul>
          <li><a href="services/child-benefit.php">Детские пособия</a></li>
          <li><a href="services/pension.php">Пенсии</a></li>
          <li><a href="services/pre-pension.php">Предпенсионеры</a></li>
        </ul>
      </div>
      <div>
        <h3>Контакты</h3>
        <ul>
          <li><a href="contacts/info.php">Обратная связь</a></li>
          <li><a href="contacts/offices.php">Отделения</a></li>
        </ul>
      </div>
    </div>
    <div class="educational-note">
      <p>Учебный проект по производственной практике. Не является официальным сайтом СФР РФ.</p>
    </div>
  </footer>

  <script src="script.js"></script>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Дропдаун работает без изменений — ID не используются, так как нет клика на десктопе
      const dropdowns = document.querySelectorAll('.dropdown');
      dropdowns.forEach(dropdown => {
        const toggle = dropdown.querySelector('.dropbtn');
        const menu = dropdown.querySelector('.dropdown-menu');

        if (toggle && menu) {
          // На мобильных — по клику
          toggle.addEventListener('click', function(e) {
            if (window.innerWidth < 769) {
              e.preventDefault();
              menu.classList.toggle('show');
            }
          });

          // Закрытие при клике вне
          document.addEventListener('click', function(e) {
            if (!dropdown.contains(e.target)) {
              menu.classList.remove('show');
            }
          });
        }
      });
    });
  </script>
</body>
</html>