<?php
$modules = require __DIR__ . '/modules.php';

$moduleId = $_GET['module'] ?? '';
$lessonId = $_GET['lesson'] ?? '';

$currentModule = null;
$currentLesson = null;
$prevLesson    = null;
$nextLesson    = null;

foreach ($modules as $module) {
    if ($module['id'] === $moduleId) {
        $currentModule = $module;
        $count = count($module['lessons']);
        foreach ($module['lessons'] as $idx => $lesson) {
            if ($lesson['id'] === $lessonId) {
                $currentLesson = $lesson;
                if ($idx > 0) {
                    $prevLesson = ['module' => $moduleId, 'lesson' => $module['lessons'][$idx - 1]];
                } else {
                    // Previous module last lesson
                    foreach ($modules as $mi => $m) {
                        if ($m['id'] === $moduleId && $mi > 0) {
                            $pm = $modules[$mi - 1];
                            $prevLesson = ['module' => $pm['id'], 'lesson' => $pm['lessons'][count($pm['lessons']) - 1]];
                        }
                    }
                }
                if ($idx < $count - 1) {
                    $nextLesson = ['module' => $moduleId, 'lesson' => $module['lessons'][$idx + 1]];
                } else {
                    foreach ($modules as $mi => $m) {
                        if ($m['id'] === $moduleId && isset($modules[$mi + 1])) {
                            $nm = $modules[$mi + 1];
                            $nextLesson = ['module' => $nm['id'], 'lesson' => $nm['lessons'][0]];
                        }
                    }
                }
            }
        }
    }
}

if (!$currentModule || !$currentLesson) {
    header('Location: index.php');
    exit;
}

$contentFile = __DIR__ . '/content/' . $moduleId . '/' . $lessonId . '.php';
$lessonData  = file_exists($contentFile) ? require $contentFile : ['title' => $currentLesson['title'], 'content' => '<p class="text-muted">Урок в разработке...</p>'];

$progressFile = __DIR__ . '/data/progress.json';
$progress     = file_exists($progressFile) ? json_decode(file_get_contents($progressFile), true) : [];
$completed    = $progress['completed'] ?? [];
$currentKey   = $moduleId . '/' . $lessonId;
$isDone       = in_array($currentKey, $completed);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($currentLesson['title']) ?> — PHP Курс</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/themes/prism-tomorrow.min.css" rel="stylesheet">
    <link href="../learn/assets/style.css" rel="stylesheet">
</head>
<body>

<div class="lesson-layout">

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="index.php" class="sidebar-back">← Все модули</a>
        </div>
        <div class="sidebar-module-info" style="border-left: 4px solid <?= $currentModule['color'] ?>;">
            <div class="sidebar-module-icon"><?= $currentModule['icon'] ?></div>
            <div class="sidebar-module-name"><?= htmlspecialchars($currentModule['title']) ?></div>
            <?php
                $doneInModule = count(array_filter($currentModule['lessons'], fn($l) => in_array($moduleId . '/' . $l['id'], $completed)));
                $totalInModule = count($currentModule['lessons']);
            ?>
            <div class="sidebar-module-progress"><?= $doneInModule ?>/<?= $totalInModule ?> уроков</div>
        </div>
        <nav class="sidebar-nav">
            <ul class="sidebar-lessons show">
                <?php foreach ($currentModule['lessons'] as $idx => $lesson):
                    $key     = $moduleId . '/' . $lesson['id'];
                    $isDoneL = in_array($key, $completed);
                    $isActive = $lesson['id'] === $lessonId;
                ?>
                <li>
                    <a href="lesson.php?module=<?= $moduleId ?>&lesson=<?= $lesson['id'] ?>"
                       class="sidebar-lesson <?= $isActive ? 'active' : '' ?> <?= $isDoneL ? 'done' : '' ?>">
                        <span class="sidebar-lesson-num"><?= $isDoneL ? '✅' : ($isActive ? '▶' : ($idx + 1)) ?></span>
                        <?= htmlspecialchars($lesson['title']) ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </aside>

    <!-- Main content -->
    <main class="lesson-main">
        <div class="lesson-topbar">
            <button class="btn btn-sm btn-outline-secondary d-lg-none" onclick="toggleSidebar()">☰</button>
            <div class="lesson-breadcrumb">
                <span style="color:<?= $currentModule['color'] ?>"><?= $currentModule['icon'] ?> <?= htmlspecialchars($currentModule['title']) ?></span>
                <span class="text-muted mx-2">/</span>
                <span><?= htmlspecialchars($currentLesson['title']) ?></span>
            </div>
            <span class="text-muted small"><?= $currentLesson['duration'] ?></span>
        </div>

        <article class="lesson-content">
            <?= $lessonData['content'] ?>
        </article>

        <div class="lesson-footer">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <?php if ($prevLesson): ?>
                    <a href="lesson.php?module=<?= $prevLesson['module'] ?>&lesson=<?= $prevLesson['lesson']['id'] ?>"
                       class="btn btn-outline-secondary">
                        ← <?= htmlspecialchars($prevLesson['lesson']['title']) ?>
                    </a>
                    <?php endif; ?>
                </div>

                <button id="completeBtn"
                        class="btn <?= $isDone ? 'btn-success' : 'btn-primary' ?>"
                        onclick="markComplete('<?= $currentKey ?>')"
                        <?= $isDone ? 'disabled' : '' ?>>
                    <?= $isDone ? '✅ Урок пройден' : 'Отметить как пройденный' ?>
                </button>

                <div>
                    <?php if ($nextLesson): ?>
                    <a href="lesson.php?module=<?= $nextLesson['module'] ?>&lesson=<?= $nextLesson['lesson']['id'] ?>"
                       class="btn btn-outline-primary" id="nextBtn">
                        <?= htmlspecialchars($nextLesson['lesson']['title']) ?> →
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/components/prism-core.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/plugins/autoloader/prism-autoloader.min.js"></script>
<script src="../learn/assets/app.js"></script>
<script>
function markComplete(key) {
    fetch('progress_handler.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({action: 'complete', key: key})
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const btn = document.getElementById('completeBtn');
            btn.textContent = '✅ Урок пройден';
            btn.classList.replace('btn-primary', 'btn-success');
            btn.disabled = true;

            // Update sidebar
            document.querySelectorAll('.sidebar-lesson').forEach(el => {
                if (el.href.includes(key.replace('/', '&lesson='))) {
                    el.classList.add('done');
                    el.querySelector('span').textContent = '✅';
                }
            });
        }
    });
}

function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('show');
}
</script>
</body>
</html>
