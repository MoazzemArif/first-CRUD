


<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h2>PHP memo App</h2>
<form action="input_do.php" method="POST">
    <div>
        <label>Title</label><br>
        <input type="text" name="title" required>
    </div>
    <br>
    <div>
        <label for="">日記</label><br>
        <textarea name="memo" cols="50" rows="10" placeholder="自由にメモを残してください"></textarea>
    </div>
    <br>
    <p><button type="submit">Registration</button></p>
</form>
    
</body>
</html>