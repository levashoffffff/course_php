<?php return ['title' => 'Загрузка файлов', 'content' => <<<'HTML'
<h1>Загрузка файлов</h1>
<p>Загрузка изображений и файлов — частая задача в веб-разработке.</p>

<h2>HTML форма для загрузки</h2>
<pre><code class="language-html">&lt;!-- ВАЖНО: enctype="multipart/form-data" обязателен! --&gt;
&lt;form method="POST" enctype="multipart/form-data"&gt;
    &lt;input type="file" name="photo" accept="image/*"&gt;
    &lt;button type="submit"&gt;Загрузить&lt;/button&gt;
&lt;/form&gt;</code></pre>

<h2>Обработка загруженного файла</h2>
<pre><code class="language-php">&lt;?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['photo'])) {
    $file = $_FILES['photo'];

    // $_FILES содержит:
    // $file['name']     — оригинальное имя файла
    // $file['type']     — MIME тип (не доверяй!)
    // $file['size']     — размер в байтах
    // $file['tmp_name'] — временный путь на сервере
    // $file['error']    — код ошибки

    // 1. Проверить ошибки загрузки
    if ($file['error'] !== UPLOAD_ERR_OK) {
        die("Ошибка загрузки файла");
    }

    // 2. Проверить размер (5 MB максимум)
    $maxSize = 5 * 1024 * 1024;
    if ($file['size'] > $maxSize) {
        die("Файл слишком большой");
    }

    // 3. Проверить тип через MIME (не через $_FILES['type']!)
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mimeType, $allowedTypes)) {
        die("Разрешены только изображения");
    }

    // 4. Сгенерировать уникальное имя файла
    $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('img_', true) . '.' . strtolower($ext);
    $uploadDir = __DIR__ . '/../images/';
    $uploadPath = $uploadDir . $filename;

    // 5. Переместить из временного места
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        echo "Файл загружен: " . htmlspecialchars($filename);
    } else {
        die("Не удалось сохранить файл");
    }
}</code></pre>

<div class="info-box danger">
    <div class="info-box-title">🔴 Никогда не используй оригинальное имя файла!</div>
    <p>Пользователь может загрузить файл с именем <code>../../config.php</code> и перезаписать твой конфиг. Всегда генерируй новое имя через <code>uniqid()</code> или <code>uuid</code>.</p>
</div>

<h2>Ресайз изображения (как в твоём проекте)</h2>
<pre><code class="language-php">function resizeImage(string $tmpPath, string $savePath, int $maxWidth = 800): bool {
    $info = getimagesize($tmpPath);
    if (!$info) return false;

    [$origW, $origH, $type] = $info;

    // Создаём ресурс из файла
    $src = match($type) {
        IMAGETYPE_JPEG => imagecreatefromjpeg($tmpPath),
        IMAGETYPE_PNG  => imagecreatefrompng($tmpPath),
        IMAGETYPE_GIF  => imagecreatefromgif($tmpPath),
        IMAGETYPE_WEBP => imagecreatefromwebp($tmpPath),
        default        => false,
    };

    if (!$src) return false;

    // Считаем новые размеры
    $newW = min($origW, $maxWidth);
    $newH = (int)($origH * ($newW / $origW));

    // Создаём новое изображение
    $dst = imagecreatetruecolor($newW, $newH);

    // Для PNG/GIF — сохраняем прозрачность
    if ($type === IMAGETYPE_PNG || $type === IMAGETYPE_GIF) {
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
    }

    imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);

    // Сохраняем
    $result = match($type) {
        IMAGETYPE_JPEG => imagejpeg($dst, $savePath, 90),
        IMAGETYPE_PNG  => imagepng($dst, $savePath),
        IMAGETYPE_GIF  => imagegif($dst, $savePath),
        IMAGETYPE_WEBP => imagewebp($dst, $savePath, 90),
    };

    imagedestroy($src);
    imagedestroy($dst);

    return $result;
}</code></pre>

<h2>Настройки php.ini для загрузки</h2>
<pre><code class="language-ini">file_uploads = On
upload_max_filesize = 10M   ; максимальный размер файла
post_max_size = 12M         ; максимальный размер POST запроса
max_file_uploads = 20       ; максимальное кол-во файлов</code></pre>
HTML];
