<?php
// Контролер для прийому усіх даних, що надходять з форм сайту (Рисунок 17 методички)

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "lib/database_class.php";
require_once "lib/manage_class.php";

$db = new Database();
$manage = new Manage($db);

if (isset($_POST["reg"])) {
    $r = $manage->regUser();     // реєстрація нового користувача
}
else if (isset($_POST["auth"])) {
    $r = $manage->login();       // вхід користувача на сайт
}
else if (isset($_POST["logout"])) {
    $r = $manage->logout();      // вихід користувача з сайту
}
else exit;

$manage->redirect($r);
?>
