<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Метод не разрешён']);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Требуется авторизация']);
    exit;
}

$data = $_POST;
$errors = [];

if (strlen($data['full_name'] ?? '') < 5) $errors[] = 'ФИО должно быть не короче 5 символов';
if (empty($data['birth_date'])) $errors[] = 'Укажите дату рождения';
if (!in_array($data['benefit_type'] ?? '', ['child', 'pension', 'pre-pension', 'social', 'volunteer'])) {
    $errors[] = 'Неверный тип пособия';
}

$snils_digits = preg_replace('/\D/', '', $data['snils'] ?? '');
if (strlen($snils_digits) !== 11) {
    $errors[] = 'СНИЛС должен содержать 11 цифр';
}
$snils = substr($snils_digits,0,3).'-'.substr($snils_digits,3,3).'-'.substr($snils_digits,6,3).' '.substr($snils_digits,9,2);

if (!empty($errors)) {
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

$stmt = $pdo->prepare("
    INSERT INTO applications (user_id, full_name, snils, birth_date, benefit_type, phone)
    VALUES (?, ?, ?, ?, ?, ?)
");
$stmt->execute([
    $_SESSION['user_id'],
    $data['full_name'],
    $snils,
    $data['birth_date'],
    $data['benefit_type'],
    $data['phone'] ?? null
]);

echo json_encode(['success' => true, 'message' => 'Заявка подана!']);
?>