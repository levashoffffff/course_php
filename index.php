<?php
$modules = require __DIR__ . '/modules.php';

$progressFile = __DIR__ . '/data/progress.json';
$progress     = file_exists($progressFile) ? json_decode(file_get_contents($progressFile), true) : [];
$completed    = $progress['completed'] ?? [];

$totalLessons    = 0;
$completedCount  = 0;
foreach ($modules as $module) {
    foreach ($module['lessons'] as $lesson) {
        $totalLessons++;
        if (in_array($module['id'] . '/' . $lesson['id'], $completed)) {
            $completedCount++;
        }
    }
}
$percent = $totalLessons > 0 ? round(($completedCount / $totalLessons) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Курс — Junior to Middle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark" style="background:#0f172a;">
    <div class="container-fluid px-4">
        <span class="navbar-brand fw-bold fs-5">🐘 PHP Курс: Junior → Middle</span>
        <span class="text-light small">Прогресс: <?= $completedCount ?>/<?= $totalLessons ?> уроков</span>
    </div>
</nav>

<div class="container py-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold mb-2">Твой путь в PHP-разработке</h1>
        <p class="text-muted mb-4">7 модулей · 37 уроков · реальные проекты</p>

        <div class="progress-wrapper mx-auto mb-2" style="max-width:600px;">
            <div class="progress" style="height:20px; border-radius:10px; background:#1e293b;">
                <div class="progress-bar progress-bar-striped progress-bar-animated"
                     style="width:<?= $percent ?>%; background: linear-gradient(90deg,#22c55e,#3b82f6); border-radius:10px;"
                     role="progressbar">
                    <?php if ($percent > 5): ?><?= $percent ?>%<?php endif; ?>
                </div>
            </div>
        </div>
        <small class="text-muted"><?= $percent ?>% пройдено</small>
    </div>

    <div class="row g-4">
        <?php foreach ($modules as $i => $module):
            $modTotal     = count($module['lessons']);
            $modCompleted = 0;
            foreach ($module['lessons'] as $l) {
                if (in_array($module['id'] . '/' . $l['id'], $completed)) $modCompleted++;
            }
            $modPercent  = round(($modCompleted / $modTotal) * 100);
            $firstLesson = $module['lessons'][0]['id'];

            $levelClass = $module['level'] === 'Junior' ? 'badge-junior' : 'badge-middle';
        ?>
        <div class="col-md-6 col-lg-4">
            <div class="card module-card h-100" style="border-top: 4px solid <?= $module['color'] ?>;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="module-icon"><?= $module['icon'] ?></span>
                        <span class="badge <?= $levelClass ?>"><?= $module['level'] ?></span>
                    </div>
                    <h5 class="card-title fw-bold"><?= htmlspecialchars($module['title']) ?></h5>
                    <p class="card-text text-muted small"><?= htmlspecialchars($module['description']) ?></p>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between small text-muted mb-1">
                            <span><?= $modCompleted ?>/<?= $modTotal ?> уроков</span>
                            <span><?= $modPercent ?>%</span>
                        </div>
                        <div class="progress" style="height:6px; background:#1e293b; border-radius:3px;">
                            <div class="progress-bar" style="width:<?= $modPercent ?>%; background:<?= $module['color'] ?>; border-radius:3px;"></div>
                        </div>
                    </div>

                    <ul class="lesson-list mb-3">
                        <?php foreach ($module['lessons'] as $lesson):
                            $key       = $module['id'] . '/' . $lesson['id'];
                            $isDone    = in_array($key, $completed);
                        ?>
                        <li class="lesson-list-item <?= $isDone ? 'done' : '' ?>">
                            <span class="lesson-check"><?= $isDone ? '✅' : '○' ?></span>
                            <a href="lesson.php?module=<?= $module['id'] ?>&lesson=<?= $lesson['id'] ?>" class="lesson-link">
                                <?= htmlspecialchars($lesson['title']) ?>
                            </a>
                            <span class="lesson-duration"><?= $lesson['duration'] ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>

                    <a href="lesson.php?module=<?= $module['id'] ?>&lesson=<?= $firstLesson ?>"
                       class="btn btn-sm w-100"
                       style="background:<?= $module['color'] ?>; color:#fff; border:none;">
                        <?= $modCompleted === 0 ? 'Начать модуль' : ($modCompleted === $modTotal ? '✅ Повторить' : 'Продолжить') ?>
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php if ($completedCount > 0): ?>
    <div class="text-center mt-5">
        <button class="btn btn-outline-danger btn-sm" onclick="resetProgress()">Сбросить прогресс</button>
    </div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function resetProgress() {
    if (!confirm('Сбросить весь прогресс?')) return;
    fetch('progress_handler.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({action: 'reset'})
    }).then(() => location.reload());
}
</script>
</body>
</html>
