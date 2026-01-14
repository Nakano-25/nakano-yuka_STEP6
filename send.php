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

    function h($str) {
        return htmlspecialchars($str, ENT_QUOTES, "UTF-8");
    }

    $to = "example@example.com";

    $subject = "【お問い合わせ】" . $name . " 様";

    $body = "お問い合わせがありました。\n\n"
            . "【お名前】{$name}\n"
            . "【会社名】{$companyName}\n"
            . "【メールアドレス】{$email}\n"
            . "【年齢】{$age}\n"
            . "【お問い合わせ内容】\n{$message}\n";

    $headers = "From: noreply@example.com\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
            

    $isSent = mail($to, $subject, $body, $headers);
?>

//設問3-5, 設問3-6
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせフォーム - 送信完了画面</title>
</head>
<body>
<header>
    <h1>お問い合わせフォーム - 送信完了画面</h1>
</header>
<div class="container">
    <main>
    <?php if ($isSent): ?>
        <p>お問い合わせが送信されました。ありがとうございます！</p>
    <?php else: ?>
        <p style="color:red; font-weight:bold;">メール送信に失敗しました。</p>
        <p style="color:red;">お手数ですが、時間をおいて再度お試しください。</p>
    <?php endif; ?>
        <p>
            <a href="contact.php">お問い合わせフォームに戻る</a>
        </p>
    </main>
</div>
<footer></footer>
</body>
</html>