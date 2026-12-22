<?php
/** Entry point of the application: opens the page named in the link. */
require __DIR__ . '/../src/autoload.php';

date_default_timezone_set('Asia/Gaza');
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

$pages = [
    'menu' => MenuPage::class,
    'register' => RegisterPage::class,
    'login' => LoginPage::class,
    'cart' => CartPage::class,
    'payment' => PaymentPage::class,
    'track' => TrackOrderPage::class,
    'staff-orders' => StaffOrdersPage::class,
    'manage-menu' => ManageMenuPage::class,
];

$name = $_GET['page'] ?? 'menu';
if ($name === 'logout') {
    (new LoginPage())->logout();
}
$pageClass = is_string($name) && isset($pages[$name]) ? $pages[$name] : MenuPage::class;
(new $pageClass())->show();
