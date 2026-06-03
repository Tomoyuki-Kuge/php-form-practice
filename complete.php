<?php

$name = $_POST["name"];
$email = $_POST["email"];
?>


<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>登録完了画面</title>
</head>

<body>

    <h1>登録完了画面</h1>

    <p><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "さん、登録完了しました。" ?></p>
    <p><?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "に確認のメールを送信しました。" ?></p>
    <a href="input.php">最初に戻る</a>

</body>

</html>