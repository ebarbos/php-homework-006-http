<?php
declare(strict_types=1);

session_start();

if (!isset($_SESSION['counter'])) {
    $_SESSION['counter'] = 0;
}

$_SESSION['counter']++;

if ($_SESSION['counter'] % 3 === 0) {
    header('Location: result.php');  // редирект на четвёртую страницу
    exit;
}