<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank you!</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
$csv_path = __DIR__ . '/data/data.csv';
$messages = [];

if (file_exists($csv_path) && ($fh = fopen($csv_path, 'r')) !== false) {
    while (($row = fgetcsv($fh)) !== false) {
        if (count($row) >= 3) {
            $messages[] = ['name' => $row[1], 'text' => $row[2]];
        }
    }
    fclose($fh);
}
$messages = array_reverse($messages);
?>

<div class="phone-frame">
    <div class="page-thanks">
        <h1>Thank you!</h1>
        <div class="deco-top">
            <span class="deco-quote">&ldquo;</span>
            <div class="deco-line"></div>
        </div>
        <div class="messages-wrapper">
            <div class="messages-scroll">
                <?php foreach ($messages as $msg): ?>
                <div class="message-item">
                    <div class="message-name">
                        <?= htmlspecialchars($msg['name']) ?>&nbsp;<span>さん</span>
                    </div>
                    <div class="message-text"><?= nl2br(htmlspecialchars($msg['text'])) ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="deco-bottom">
            <div class="deco-line"></div>
            <span class="deco-quote">&rdquo;</span>
        </div>
        <a href="index.php" class="back-link">← もう一度送る</a>
    </div>
</div>

</body>
</html>
