<?php
$name = $_POST["name"];
$email = $_POST["email"];
$age = $_POST["age"];

?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ユーザー老録情報(2/3)確認画面</title>
</head>

<body>
    <h1>入力内容確認</h1>
    <form action="complete.php" method="post">

        <p>お名前：<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></p>
        <p>メールアドレス：<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?></p>
        <p>年齢：<?php echo htmlspecialchars($age, ENT_QUOTES, 'UTF-8') ?></p>

        <button type="submit" class="btn">戻る</button>
        <button type="submit" class="btn">登録する</button>
    </form>
</body>

</html>