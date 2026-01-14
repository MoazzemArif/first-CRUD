<?php 
require('db.php')
?>
<!-- Conncet with Database -->

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h1>Edit the Article</h1>
<?php
$id = $_GET["id"];
$memos = $db -> prepare("SELECT * FROM memos WHERE id=?");
$memos ->execute([$id]);
$memo = $memos -> fetch(PDO::FETCH_ASSOC);
var_dump($memo);
?>
<form action="update_do.php" method="POST">
    <input type="hidden" name="id" value="<?php print($id); ?>">
    <p>
        <label for="title">Title</label>
        <input type="text" name="title" id = "title" value="<?php ($memo["title"]);?>">
</p>
    
    <p>
        <label for="memo">日記</label>
        <textarea name="memo" id = "memo" ><?php print ($memo["memo"]); ?></textarea>
</p>
    
    <p><button type="submit">Registration</button></p>
</form>
    
</body>
</html>