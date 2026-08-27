<?php
// TODO: 실제 소식 데이터로 교체 (이후 게시판 DB 연동 시 이 배열을 쿼리 결과로 대체)
$newsItems = [
    ['title' => '본리 차벽 파티', 'date' => '2026.07.13', 'hue' => '210'],
    ['title' => '은빛대 제주도 피정 대구공항 환영', 'date' => '2026.07.13', 'hue' => '30'],
    ['title' => '혼인갱신식', 'date' => '2026.05.24', 'hue' => '350'],
    ['title' => '혼인갱신식 특강', 'date' => '2026.05.23', 'hue' => '150'],
];
?>
<section class="news" aria-label="본당 소식">
    <div class="news-header">
        <h2>본당 소식</h2>
        <a href="#" class="news-more">더보기 &rarr;</a>
    </div>
    <ul class="news-list">
        <?php foreach ($newsItems as $item): ?>
        <li class="news-card">
            <a href="#">
                <span class="news-thumb-wrap">
                    <span class="news-thumb" style="background-image: linear-gradient(135deg, hsl(<?= (int)$item['hue'] ?> 45% 30%), hsl(<?= (int)$item['hue'] ?> 35% 55%));" aria-hidden="true"></span>
                    <span class="news-tag">소식</span>
                </span>
                <span class="news-body">
                    <span class="news-title"><?= htmlspecialchars($item['title']) ?></span>
                    <span class="news-date"><?= htmlspecialchars($item['date']) ?></span>
                </span>
            </a>
        </li>
        <?php endforeach; ?>
    </ul>
</section>
