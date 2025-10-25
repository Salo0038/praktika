<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Вход и регистрация — Социальный фонд РФ</title>
  <link rel="stylesheet" href="../style.css" />
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: Arial, sans-serif;
      background: #f5f7fa;
      color: #333;
    }
    .container {
      width: 90%;
      max-width: 1000px;
      margin: 2rem auto;
    }
    .tabs {
      display: flex;
      gap: 1rem;
      margin-bottom: 2rem;
    }
    .tab-btn {
      padding: 0.8rem 1.5rem;
      background: #e0e6ed;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
    }
    .tab-btn.active {
      background: #003a70;
      color: white;
    }
    .form-box {
      background: white;
      padding: 2rem;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    .form-group {
      margin-bottom: 1.2rem;
    }
    .form-group label {
      display: block;
      margin-bottom: 0.4rem;
      font-weight: 600;
    }
    .form-group input {
      width: 100%;
      padding: 0.75rem;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    .btn {
      background: #003a70;
      color: white;
      border: none;
      padding: 0.8rem;
      border-radius: 6px;
      width: 100%;
      cursor: pointer;
      font-size: 1.05rem;
    }
    .alert-error {
      background: #f8d7da;
      color: #721c24;
      padding: 0.8rem;
      border-radius: 6px;
      margin-bottom: 1.5rem;
    }
  </style>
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
  

<div class="container">
  <h1 style="text-align: center; margin-bottom: 2rem;">Вход и регистрация</h1>

  <?php if (!empty($error)): ?>
    <div class="alert-error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <div class="tabs">
    <button class="tab-btn <?= $show_login ? 'active' : '' ?>" onclick="showTab('login')">Вход</button>
    <button class="tab-btn <?= !$show_login ? 'active' : '' ?>" onclick="showTab('register')">Регистрация</button>
  </div>

  <div id="login-form" class="form-box" style="display: <?= $show_login ? 'block' : 'none' ?>;">
    <form method="POST">
      <input type="hidden" name="action" value="login">
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="login_email" required>
      </div>
      <div class="form-group">
        <label>Пароль</label>
        <input type="password" name="login_password" required minlength="6">
      </div>
      <button type="submit" class="btn">Войти</button>
    </form>
  </div>

  <div id="register-form" class="form-box" style="display: <?= $show_login ? 'none' : 'block' ?>;">
    <form method="POST">
      <input type="hidden" name="action" value="register">
      <div class="form-group">
        <label>ФИО полностью</label>
        <input type="text" name="full_name" required minlength="5" placeholder="Иванов Иван Иванович">
      </div>
      <div class="form-group">
        <label>СНИЛС</label>
        <input type="text" name="snils" required placeholder="12345678900">
      </div>
      <div class="form-group">
        <label>Дата рождения</label>
        <input type="date" name="birth_date" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" required>
      </div>
      <div class="form-group">
        <label>Пароль</label>
        <input type="password" name="password" required minlength="6">
      </div>
      <button type="submit" class="btn">Зарегистрироваться</button>
    </form>
  </div>
</div>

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

<script>
  function showTab(tab) {
    document.getElementById('login-form').style.display = tab === 'login' ? 'block' : 'none';
    document.getElementById('register-form').style.display = tab === 'register' ? 'block' : 'none';
  }
</script>

</body>
</html>