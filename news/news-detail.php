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
  <title>С 1 октября 2025 года увеличены детские пособия — Новости</title>
  <link rel="stylesheet" href="../style.css">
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
      <h1 class="page-title">С 1 октября 2025 года увеличены детские пособия</h1>
      <p style="color: var(--text-light); margin-bottom: 1.5rem;">22 октября 2025 г.</p>

      <div class="section fade-in">
        <img src="https://sfr.gov.ru/files/id/press_center/news/2025/Chirkov_Minnihanov_2.jpg" alt="Встреча представителей СФР" style="width:100%; max-height:400px; object-fit:cover; border-radius:12px; margin-bottom:1.5rem;">
        
        <p>
          С 1 октября 2025 года размеры единого детского пособия проиндексированы на 8,5% в соответствии с ростом прожиточного минимума в целом по РФ.
        </p>
        <p>
          Теперь семьи с низкими доходами могут получать:
        </p>
        <ul>
          <li><strong>50% ПМ</strong> — при соблюдении критериев нуждаемости</li>
          <li><strong>75% ПМ</strong> — при низких доходах и занятости родителей</li>
          <li><strong>100% ПМ</strong> — при отсутствии доходов и выполнении условия «нулевого дохода»</li>
        </ul>
        <p>
          Напоминаем, что подать заявление можно через портал Госуслуг, в МФЦ или клиентской службе СФР.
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