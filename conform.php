<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>入力内容の確認</title>
    <link rel="stylesheet" href="style_confirm.css">
</head>
<body>
    <h1>入力内容の確認</h1>

<?php
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $question = $_POST['question'];
    $gender = $_POST['gender'];

    //バリエーション
    if (!preg_match("/^[あ-んァ-ヶーー-龠a-zA-Z\s]+$/", $name)) {
        echo"名前はひらがな、カタカナ、漢字、英字のみ使用できます。</p>";
    }    elseif (!preg_match("/^[0-9]{0,150}+$/", $age)) {
        echo"年齢は0から150の間で入力してください。</p>";
    }    elseif (!preg_match("/^[0-9-]+$/", $phone)) {
        echo"電話番号は半角数字とハイフンのみ使用できます。</p>";
    }    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo"メールアドレスの形式が正しくありません。</p>";
    }    elseif (!preg_match("/^[あ-んァ-ヶーー-龠a-zA-Z0-9-\s]+$/", $address)) {
        echo"住所はひらがな、カタカナ、漢字、英字のみ使用できます。</p>";
    }    else {
    //入力内容の表示
    echo"名前：{$name}</p>";
    echo"年齢：{$age}</p>";
    echo"電話番号：{$phone}</p>";
    echo"メールアドレス：{$email}</p>";
    echo"住所：{$address}</p>";
    echo"質問：{$question}</p>";
    echo"性別：{$gender}</p>";
    }
} else {
    echo"<p>データが送信されていません。</p>";
}
?>

    <div class="confirm-actions">
        <a href="form.php">入力画面に戻る</a>
    </div>
</body>
</html>
