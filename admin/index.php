<?php
require_once __DIR__ . '/../config.php';

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login/auth.php');
    exit;
}

// Проверка прав администратора
$stmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user || $user['email'] !== 'admin@admin.ru') {
    die('<h2 style="text-align:center; margin-top:50px; color:#d9534f;">Доступ запрещён</h2>');
}

// Обработка изменения статуса
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['application_id']) && isset($_POST['status'])) {
    $id = (int)$_POST['application_id'];
    $status = $_POST['status'];
    if (in_array($status, ['processing', 'approved', 'pending'])) {
        $stmt = $pdo->prepare("UPDATE applications SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        header('Location: index.php?updated=1');
        exit;
    }
}

// Загрузка данных
$stmt = $pdo->prepare("
    SELECT a.*, u.full_name AS user_full_name, u.email AS user_email
    FROM applications a
    JOIN users u ON a.user_id = u.id
    ORDER BY a.submit_date DESC
");
$stmt->execute();
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Админка — Управление заявками</title>
  <link rel="stylesheet" href="../style.css">
  <style>
    .admin-container { max-width: 1400px; margin: 0 auto; padding: 0 1rem; }
    table { width: 100%; border-collapse: collapse; background: white; margin-top: 1rem; box-shadow: var(--shadow); }
    th, td { padding: 1rem; text-align: left; border-bottom: 1px solid #eee; }
    th { background: #e9ecef; font-weight: 600; }
    .status-processing { background: #fff3cd; color: #856404; }
    .status-approved   { background: #d4edda; color: #155724; }
    .status-pending    { background: #cce5ff; color: #004085; }
    .btn {
      background: #003a70;
      color: white;
      border: none;
      padding: 0.4rem 0.8rem;
      border-radius: 6px;
      cursor: pointer;
    }
    .alert-success {
      background: #d4edda;
      color: #155724;
      padding: 0.8rem;
      border-radius: 8px;
      margin: 1rem 0;
    }
  </style>
</head>
<body>

<header class="header">
  <div class="container">
    <div class="logo">Социальный фонд РФ — Админка</div>
    <nav class="main-nav">
      <ul>
        <li><a href="../index.php">На главную</a></li>
        <li><a href="../logout.php" style="color:#ff6b6b;">Выйти</a></li>
      </ul>
    </nav>
  </div>
</header>

<div class="admin-container">
  <h1 class="page-title">Управление заявками</h1>

  <?php if (isset($_GET['updated'])): ?>
    <div class="alert-success">✅ Статус заявки успешно обновлён!</div>
  <?php endif; ?>

  <?php if (empty($applications)): ?>
    <p style="text-align:center; padding:2rem; color:#666;">Нет заявок.</p>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Пользователь</th>
          <th>ФИО в заявке</th>
          <th>СНИЛС</th>
          <th>Тип пособия</th>
          <th>Дата</th>
          <th>Статус</th>
          <th>Действие</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($applications as $app): ?>
          <tr>
            <td><?= htmlspecialchars($app['id']) ?></td>
            <td><?= htmlspecialchars($app['user_full_name']) ?><br><small><?= htmlspecialchars($app['user_email']) ?></small></td>
            <td><?= htmlspecialchars($app['full_name']) ?></td>
            <td><?= htmlspecialchars($app['snils']) ?></td>
            <td><?= getBenefitName($app['benefit_type']) ?></td>
            <td><?= date('d.m.Y H:i', strtotime($app['submit_date'])) ?></td>
            <td>
              <span class="app-status status-<?= htmlspecialchars($app['status']) ?>">
                <?= getStatusLabel($app['status']) ?>
              </span>
            </td>
            <td>
              <form method="POST">
                <input type="hidden" name="application_id" value="<?= (int)$app['id'] ?>">
                <select name="status">
                  <option value="processing" <?= $app['status'] === 'processing' ? 'selected' : '' ?>>На рассмотрении</option>
                  <option value="approved"   <?= $app['status'] === 'approved'   ? 'selected' : '' ?>>Обработана</option>
                  <option value="pending"    <?= $app['status'] === 'pending'    ? 'selected' : '' ?>>Требует уточнения</option>
                </select>
                <button type="submit" class="btn">Сохранить</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<?php
function getBenefitName($code) {
    return [
        'child' => 'Единое детское пособие',
        'pension' => 'Пенсия',
        'pre-pension' => 'Льготы предпенсионерам',
        'social' => 'Меры соцподдержки',
        'volunteer' => 'Выплаты волонтёрам'
    ][$code] ?? $code;
}

function getStatusLabel($status) {
    return [
        'processing' => 'На рассмотрении',
        'approved' => 'Обработана',
        'pending' => 'Требует уточнения'
    ][$status] ?? $status;
}
?>
</body>
</html>