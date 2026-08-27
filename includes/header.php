<?php
$navItems = require __DIR__ . '/nav-data.php';
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>본리성당 | 천주교대구대교구</title>
<meta name="description" content="천주교대구대교구 본리성당 홈페이지">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <a href="index.php" class="brand">
            <span class="brand-badge" aria-hidden="true">✝</span>
            <span class="brand-text">
                <span class="brand-diocese">천주교대구대교구</span>
                <span class="brand-name">본리성당</span>
            </span>
        </a>

        <button type="button" class="menu-toggle" aria-expanded="false" aria-controls="primary-nav" aria-label="메뉴 열기">
            <span></span><span></span><span></span>
        </button>

        <nav class="primary-nav" id="primary-nav">
            <ul class="nav-list">
                <?php foreach ($navItems as $item): ?>
                <li class="nav-item">
                    <button type="button" class="nav-link" aria-expanded="false">
                        <?= htmlspecialchars($item['title']) ?>
                    </button>
                    <ul class="mega-dropdown">
                        <?php foreach ($item['children'] as $child): ?>
                        <li><a href="<?= htmlspecialchars($child['href']) ?>"><?= htmlspecialchars($child['title']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </div>
</header>
