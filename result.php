<?php
declare(strict_types=1);

session_start();

$counter = $_SESSION['counter'] ?? 0;
echo $counter;