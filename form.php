<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>フォーム入力</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
    <h1>フォーム入力</h1>
    <div class="form">
    <form action="conform.php" method="post" novalidate>
        <div class="form-group">
            <label for="name">名前</label>
            <p><input type="text" id="name" name="name" required></p>
        </div>

        <div class="form-group">
            <label for="age">年齢:</label>
            <p><input type="text" id="age" name="age" min="0" max="150" required></p>
        </div>

        <div class="form-group">
            <label for="phone">電話番号</label>
            <p><input type="text" id="phone" name="phone" required></p>
        </div>

        <div class="form-group">
            <label for="email">メールアドレス</label>
            <p><input type="text" id="email" name="email" required></p>
        </div>

        <div class="form-group">
            <label for="address">住所:</label>
            <p><input type="text" id="address" name="address" required></input></p>
        </div>

        <div class="form-group">
            <label for="question">質問:</label>
            <p><textarea id="question" name="question"></textarea></p>
        </div>

        <div class="form-group">
            <label for="gender">性別:</label>
            <p>
                <select id="gender" name="gender">
                <option value="male">男性</option>
                <option value="female">女性</option>
                </select>
            </p>
        </div>
        <div class="form-actions">
        <button type="submit">送信</button>
        </div>
    </form>
    </div>
    </main> 
</body>
</html>
