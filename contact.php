//設問3-1, 設問3-2
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせフォーム</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h2>お問い合わせフォーム</h2>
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
        <form id="contactForm" action="confirm.php" method="post">
            <div class="form-box">
                <div class="form-area">
                    <table border="3">
                        <tr>
                            <th colspan="2">お名前</th>
                            <td><input type="text" id="name" name="name" size="40"></td>
                        </tr>
                        <tr>
                            <th colspan="2">会社名</th>
                            <td><input type="text" id="companyName" name="companyName" size="40"></td>
                        </tr>
                        <tr>
                            <th colspan="2">メールアドレス</th>
                            <td><input type="email" id="email" name="email" size="40"></td>
                        </tr>
                        <tr>
                            <th colspan="2">年齢</th>
                            <td><input type="text" id="age" name="age" size="40"></td>
                        </tr>
                        <tr>
                            <th colspan="2">お問い合わせ内容</th>
                            <td><textarea id="message" name="message" cols="50" rows="5" placeholder="お問い合わせ内容"></textarea></td>
                        </tr>
                    </table>
                </div>

                <div class="button-row">
                    <input type="submit" value="送信" id="submitBtn" name="submitBtn">
                </div>
            </div>
        </form>
    </main>
</div>
<footer>
    <br>横のボタンを押すとfooterの背景色が変わります。<br>
    <p><button id="changeBtn" type="button">押してみてね！</button></p>
</footer>

<script src="style.js" defer></script>

</body>
</html>