<?php
require_once __DIR__ . '/../login/config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login/auth.php');
    exit;
}

// Загрузка заявок пользователя
$stmt = $pdo->prepare("SELECT * FROM applications WHERE user_id = ? ORDER BY submit_date DESC");
$stmt->execute([$_SESSION['user_id']]);
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Мои заявки — Социальный фонд РФ</title>
  <link rel="stylesheet" href="../style.css">
  <style>
    .page-layout {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 2rem;
      margin-top: 2rem;
    }
    .form-section, .history-section {
      background: white;
      padding: 2rem;
      border-radius: 14px;
      box-shadow: var(--shadow);
    }
    .form-group {
      margin-bottom: 1.2rem;
    }
    .form-group label {
      display: block;
      margin-bottom: 0.4rem;
      font-weight: 600;
      color: var(--primary);
    }
    .form-group input,
    .form-group select {
      width: 100%;
      padding: 0.75rem;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 1rem;
    }
    .btn {
      background: var(--primary);
      color: white;
      border: none;
      padding: 0.8rem 1.8rem;
      font-size: 1.05rem;
      border-radius: 8px;
      cursor: pointer;
      transition: var(--transition);
    }
    .btn:hover {
      background: var(--primary-dark);
    }
    .app-list {
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }
    .app-item {
      padding: 1rem;
      border: 1px solid #e0e6ed;
      border-radius: 10px;
      background: #fafcff;
    }
    .app-id {
      font-weight: 600;
      color: var(--primary);
    }
    .app-status {
      display: inline-block;
      padding: 0.25rem 0.75rem;
      border-radius: 20px;
      font-size: 0.9rem;
      font-weight: 600;
      margin-top: 0.4rem;
    }
    .status-processing { background: #fff3cd; color: #856404; }
    .status-approved   { background: #d4edda; color: #155724; }
    .status-pending    { background: #cce5ff; color: #004085; }

    .empty-list {
      color: var(--text-light);
      font-style: italic;
      text-align: center;
      padding: 1.5rem;
    }
    @media (max-width: 900px) {
      .page-layout {
        grid-template-columns: 1fr;
      }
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
          <li><a href="../logout.php">Выйти</a></li>
        </ul>
      </nav>
    </div>
  </header>
  

  <main class="main-content">
    <div class="container">
      <h1 class="page-title">Мои заявки</h1>

      <div class="page-layout">
        <!-- Форма подачи заявки -->
        <div class="form-section">
          <h2>Подать новую заявку</h2>
          <form id="applicationForm">
            <div class="form-group">
              <label for="fullName">ФИО полностью</label>
              <input type="text" id="fullName" required minlength="5" placeholder="Иванов Иван Иванович">
            </div>
            <div class="form-group">
              <label for="snils">СНИЛС</label>
              <input type="text" id="snils" required placeholder="12345678900">
            </div>
            <div class="form-group">
              <label for="birthDate">Дата рождения</label>
              <input type="date" id="birthDate" required>
            </div>
            <div class="form-group">
              <label for="benefitType">Тип пособия</label>
              <select id="benefitType" required>
                <option value="">— Выберите —</option>
                <option value="child">Единое детское пособие</option>
                <option value="pension">Пенсия</option>
                <option value="pre-pension">Льготы предпенсионерам</option>
                <option value="social">Меры соцподдержки</option>
                <option value="volunteer">Выплаты волонтёрам</option>
              </select>
            </div>
            <div class="form-group">
              <label for="phone">Телефон (необязательно)</label>
              <input type="tel" id="phone" placeholder="+7 (999) 123-45-67">
            </div>
            <button type="submit" class="btn">Подать заявку</button>
            <div id="formMessage" style="margin-top: 1rem;"></div>
          </form>
        </div>

        <!-- История заявок -->
        <div class="history-section">
          <h2>История заявлений</h2>
          <div id="applicationsList" class="app-list">
            <?php if (empty($applications)): ?>
              <div class="empty-list">Нет поданных заявлений</div>
            <?php else: ?>
              <?php foreach ($applications as $app): ?>
                <div class="app-item">
                  <div class="app-id">Заявка № <?= htmlspecialchars($app['id']) ?></div>
                  <div><strong>Тип:</strong> <?= getBenefitName($app['benefit_type']) ?></div>
                  <div><strong>ФИО:</strong> <?= htmlspecialchars($app['full_name']) ?></div>
                  <div><strong>СНИЛС:</strong> <?= htmlspecialchars($app['snils']) ?></div>
                  <div><strong>Дата:</strong> <?= date('d.m.Y', strtotime($app['submit_date'])) ?></div>
                  <div>
                    <strong>Статус:</strong>
                    <span class="app-status status-<?= htmlspecialchars($app['status']) ?>">
                      <?= getStatusLabel($app['status']) ?>
                    </span>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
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

<script>
function getBenefitName(code) {
  const map = {
    'child': 'Единое детское пособие',
    'pension': 'Пенсия',
    'pre-pension': 'Льготы предпенсионерам',
    'social': 'Меры соцподдержки',
    'volunteer': 'Выплаты волонтёрам'
  };
  return map[code] || 'Неизвестно';
}

function getStatusLabel(status) {
  const labels = {
    'processing': 'На рассмотрении',
    'approved': 'Обработана',
    'pending': 'Требует уточнения'
  };
  return labels[status] || status;
}

document.getElementById('applicationForm').addEventListener('submit', async function(e) {
  e.preventDefault();
  const msg = document.getElementById('formMessage');
  msg.innerHTML = '';

  const fd = new FormData();
  fd.append('full_name', document.getElementById('fullName').value);
  fd.append('snils', document.getElementById('snils').value);
  fd.append('birth_date', document.getElementById('birthDate').value);
  fd.append('benefit_type', document.getElementById('benefitType').value);
  fd.append('phone', document.getElementById('phone').value);

  try {
    const res = await fetch('../submit-application.php', { method: 'POST', body: fd });
    const data = await res.json();

    if (data.success) {
      msg.innerHTML = '<div style="color:green;">✅ Заявка подана!</div>';
      this.reset();
      // Обновить страницу через 1 сек
      setTimeout(() => location.reload(), 1000);
    } else {
      msg.innerHTML = '<div style="color:red;">' + (data.errors?.join('<br>') || data.message) + '</div>';
    }
  } catch (err) {
    msg.innerHTML = '<div style="color:red;">Ошибка соединения</div>';
  }
});
</script>

</body>
</html>

<?php
// Вспомогательные функции
function getBenefitName($code) {
  $map = [
    'child' => 'Единое детское пособие',
    'pension' => 'Пенсия',
    'pre-pension' => 'Льготы предпенсионерам',
    'social' => 'Меры соцподдержки',
    'volunteer' => 'Выплаты волонтёрам'
  ];
  return $map[$code] ?? 'Неизвестно';
}

function getStatusLabel($status) {
  $labels = [
    'processing' => 'На рассмотрении',
    'approved' => 'Обработана',
    'pending' => 'Требует уточнения'
  ];
  return $labels[$status] ?? $status;
}
?>