<?php
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        header("Location: contact.php");
        exit;
    }

    $name        = trim($_POST["name"] ?? "");
    $companyName = trim($_POST["companyName"] ?? "");
    $email       = trim($_POST["email"] ?? "");
    $age         = trim($_POST["age"] ?? "");
    $message     = trim($_POST["message"] ?? "");

    $errors = [];

    if ($name === "")        $errors[] = "お名前が未入力です。";
    if ($companyName === "") $errors[] = "会社名が未入力です。";
    if ($email === "")       $errors[] = "メールアドレスが未入力です。";
    if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL))
        $errors[] = "メールアドレスの形式が正しくありません。";
    if ($age === "")         $errors[] = "年齢が未入力です。";
    if ($age !== "" && !ctype_digit($age))
        $errors[] = "年齢は数字で入力してください。";
    if ($message === "")     $errors[] = "お問い合わせ内容が未入力です。";

    function h($str) {
        return htmlspecialchars($str, ENT_QUOTES, "UTF-8");
    }
    ?>

//設問3-3, 設問3-4, 設問4-1
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせフォーム - 確認画面</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h2>お問い合わせフォーム - 確認画面</h2>
</header>
<div class="container">
    <nav class="sidebar">
        <ul>
            <li><a href="index.php">トップページ</a></li>
            <li><a href="popPost.php">人気投稿</a></li>
            <li><a href="goods.php">エンジニアおすすめ商品</a></li>
            <li><a href="article.php">エンジニアおすすめ記事</a></li>
            <li><a href="post.php">投稿ページ</a></li>
        </ul>
    </nav>
    <main>

    <?php if (!empty($errors)) : ?>
        <p style="color:red; font-weight:bold;">入力エラーがあります：</p>
        <ul style="color:red;">
            <?php foreach ($errors as $err) : ?>
                <li><?= h($err) ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" onclick="history.back()">戻る</button>

    <?php else : ?>

        <form action="send.php" method="post">
            <div class="form-box">
                <div class="form-area">
                    <table border="3">
                        <tr>
                            <th colspan="2">お名前</th>
                            <td><?= h($name) ?></td>
                        </tr>
                        <tr>
                            <th colspan="2">会社名</th>
                            <td><?= h($companyName) ?></td>
                        </tr>
                        <tr>
                            <th colspan="2">メールアドレス</th>
                            <td><?= h($email) ?></td>
                        </tr>
                        <tr>
                            <th colspan="2">年齢</th>
                            <td><?= h($age) ?></td>
                        </tr>
                        <tr>
                            <th colspan="2">お問い合わせ内容</th>
                            <td><?= nl2br(h($message), false) ?></td>
                        </tr>
                    </table>
                </div>

        <input type="hidden" name="name" value="<?= h($name) ?>">
        <input type="hidden" name="companyName" value="<?= h($companyName) ?>">
        <input type="hidden" name="email" value="<?= h($email) ?>">
        <input type="hidden" name="age" value="<?= h($age) ?>">
        <input type="hidden" name="message" value="<?= h(str_replace(["\r","\n"], " ", $message)) ?>">

                <div class="button-row">
                    <input type="button" value="戻る" id="backBtn" onclick="history.back()" name="backBtn">
                    <input type="submit" value="送信" id="submitBtnConfirm" name="submitBtnConfirm">
                </div>
            </div>
        </form>
    <?php endif; ?>
    </main>
</div>
<footer></footer>
</body>
</html>