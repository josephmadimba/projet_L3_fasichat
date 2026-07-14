<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Services\AuthService;

$auth = new AuthService();
$auth->logout();

header('Location: login.php');
exit;