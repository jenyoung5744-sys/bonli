<?php
// TODO: image 자리에 실제 사진 파일 경로를 넣으면 된다. 지금은 CSS 그라디언트로 대체.
$heroSlides = [
    [
        'eyebrow' => '2026년 사목표어',
        'title' => '용서와 화해의 해, 냉담 교우 회두와 선교에 힘씁시다',
        'gradient' => 'linear-gradient(135deg, #1c2b45 0%, #2f4166 55%, #4a3a1f 100%)',
    ],
    [
        'eyebrow' => '본당 소식',
        'title' => '함께 기도하고 함께 나누는 본리성당 공동체',
        'gradient' => 'linear-gradient(135deg, #24304a 0%, #3a2f52 60%, #5c4222 100%)',
    ],
    [
        'eyebrow' => '오시는 길',
        'title' => '대구광역시 달서구 와룡로18길 26, 본리동',
        'gradient' => 'linear-gradient(135deg, #1f2d3d 0%, #35516b 55%, #3b2a1a 100%)',
    ],
];
?>
<section class="hero" aria-label="주요 소식 배너">
    <div class="hero-track" id="hero-track">
        <?php foreach ($heroSlides as $i => $slide): ?>
        <div class="hero-slide<?= $i === 0 ? ' is-active' : '' ?>" style="background-image: <?= htmlspecialchars($slide['gradient']) ?>;">
            <div class="hero-content">
                <span class="hero-rule" aria-hidden="true"></span>
                <p class="hero-eyebrow"><?= htmlspecialchars($slide['eyebrow']) ?></p>
                <h1 class="hero-title"><?= htmlspecialchars($slide['title']) ?></h1>
                <a href="#" class="pill-btn pill-btn--black hero-cta">자세히 보기 &rarr;</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <button type="button" class="hero-arrow hero-arrow--prev" id="hero-prev" aria-label="이전 슬라이드">&larr;</button>
    <button type="button" class="hero-arrow hero-arrow--next" id="hero-next" aria-label="다음 슬라이드">&rarr;</button>

    <div class="hero-dots" role="tablist" aria-label="배너 슬라이드 선택">
        <?php foreach ($heroSlides as $i => $slide): ?>
        <button type="button" class="hero-dot<?= $i === 0 ? ' is-active' : '' ?>" data-slide-index="<?= $i ?>" aria-label="<?= $i + 1 ?>번째 슬라이드"></button>
        <?php endforeach; ?>
    </div>
</section>
