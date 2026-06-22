<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>がんばれNagamix</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
$csv_path = __DIR__ . '/data/data.csv';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']    ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') {
        $errors[] = 'お名前を入力してください。';
    }
    if ($message === '') {
        $errors[] = '応援メッセージを入力してください。';
    }

    if (empty($errors)) {
        $fp = fopen($csv_path, 'a');
        if ($fp) {
            fputcsv($fp, [date('Y-m-d H:i:s'), $name, $message]);
            fclose($fp);
        }
        header('Location: thank.php');
        exit;
    }
}
?>

<div class="phone-frame">
    <div class="page-form">
        <h1>がんばれNagamix</h1>
        <form method="post" action="">
            <div class="form-group">
                <label>お名前（ニックネーム）</label>
                <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES) ?>" placeholder="">
                <?php foreach ($errors as $e): if (strpos($e, 'お名前') !== false): ?>
                    <div class="error-msg"><?= htmlspecialchars($e) ?></div>
                <?php endif; endforeach; ?>
            </div>
            <div class="form-group">
                <label>応援メッセージ</label>
                <textarea name="message" placeholder=""><?= htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES) ?></textarea>
                <?php foreach ($errors as $e): if (strpos($e, 'メッセージ') !== false): ?>
                    <div class="error-msg"><?= htmlspecialchars($e) ?></div>
                <?php endif; endforeach; ?>
            </div>
            <button type="submit" class="btn-submit">送る</button>
        </form>
    </div>
</div>

</body>
</html>
