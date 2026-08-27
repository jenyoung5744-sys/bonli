<?php
$quickMenu = [
    ['label' => '미사와 성사안내', 'href' => '#', 'icon' => 'chalice'],
    ['label' => '예비신자교리안내', 'href' => '#', 'icon' => 'dove'],
    ['label' => '공지사항', 'href' => '#', 'icon' => 'bubble'],
    ['label' => '본당주보 보기', 'href' => '#', 'icon' => 'book'],
    ['label' => '본당일정', 'href' => '#', 'icon' => 'church'],
    ['label' => '오시는길', 'href' => '#', 'icon' => 'pin'],
];

$quickIcons = [
    'chalice' => '<path d="M8 3h8M12 3v7a5 5 0 0 1-5 5M12 10a5 5 0 0 0 5-5M12 15v6M9 21h6"/>',
    'dove' => '<path d="M3 12c3-4 7-4 9-1 1-3 5-5 9-3-3 1-4 3-4 5 0 3-3 5-6 5-1 2-3 3-5 3 1-2 1-3 0-4-2 0-3-2-3-5z"/>',
    'bubble' => '<path d="M4 5h16v10H9l-4 4V5z"/><circle cx="9" cy="10" r="0.6" fill="currentColor" stroke="none"/><circle cx="12" cy="10" r="0.6" fill="currentColor" stroke="none"/><circle cx="15" cy="10" r="0.6" fill="currentColor" stroke="none"/>',
    'book' => '<path d="M4 5h7v15H4zM20 5h-7v15h7z"/><path d="M6 9h3M6 12h3M15 9h3M15 12h3"/>',
    'church' => '<path d="M12 3v3M10 5h4M6 21V11l6-5 6 5v10zM6 21h12M10 21v-5h4v5"/>',
    'pin' => '<path d="M12 21s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12z"/><circle cx="12" cy="9" r="2.4"/>',
];
?>
<section class="quick-menu" aria-label="바로가기 메뉴">
    <ul class="quick-menu-list">
        <?php foreach ($quickMenu as $item): ?>
        <li>
            <a href="<?= htmlspecialchars($item['href']) ?>" class="quick-menu-item">
                <span class="quick-menu-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <?= $quickIcons[$item['icon']] ?>
                    </svg>
                </span>
                <span class="quick-menu-label"><?= htmlspecialchars($item['label']) ?></span>
            </a>
        </li>
        <?php endforeach; ?>
    </ul>
</section>
