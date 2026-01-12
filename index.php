<?php
require_once __DIR__ . '/classroom-data.php';
require_once __DIR__ . '/Student.php';
require_once __DIR__ . '/ClassRoom.php';
require_once __DIR__ . '/School.php';

$school = new School(DATA);
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iskolai Névsor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Iskolai Névsor</h1>

    <nav class="menu">
        <a href="?action=all" class="menu-btn">Teljes névsor</a>
        <a href="?action=classes" class="menu-btn">Osztályok listája</a>
    </nav>

    <main class="content">
        <?php if (isset($_GET['action'])): ?>
            <?php if ($_GET['action'] === 'student' && isset($_GET['class'], $_GET['id'])): ?>
                <?= $school->displayStudent($_GET['class'], (int)$_GET['id']) ?>
            <?php elseif ($_GET['action'] === 'all'): ?>
                <?= $school->displayAllStudents() ?>
            <?php elseif ($_GET['action'] === 'classes'): ?>
                <?= $school->displayClassesMenu() ?>
            <?php elseif ($_GET['action'] === 'class' && isset($_GET['name'])): ?>
                <?= $school->displaySingleClass($_GET['name']) ?>
            <?php endif; ?>
        <?php endif; ?>
    </main>
</div>
</body>
</html>
