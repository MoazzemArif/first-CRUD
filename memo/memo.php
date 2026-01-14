<?php
$id = 
htmlspecialchars($_GET["id"] ??'', ENT_QUOTES);
// $id = htmlspecialchars($_GET["id"],ENT_QUOTES);
require('db.php');
$out_str = "SELECT * FROM memos WHERE id =?";
$kekka = $db -> prepare($out_str);
$kekka -> execute([$id]);
$kekka2 = $kekka -> fetch();
// var_dump($kekka2);

?>


<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>記事詳細</title>
</head>
<body>

<h1>記事詳細</h1>
    <h2><?php print($kekka2["title"]); ?></h2>
    <p><?php print(nl2br($kekka2["memo"])); ?></p>
    <?php print($kekka2["created_at"]); ?>
    <p><a href="update.php?id=<?php print($kekka2["id"]); ?>">編集する</a></p>
    <p><a href="delete.php">Delete</a></p>
    <p><a href="list.php">一覧に戻る</a></p>

    
</body>
</html>