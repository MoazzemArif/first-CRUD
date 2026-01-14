</php
require('db.php');
$out_str = "DELETE FROM memos WHERE id =?;
$kekka = $db -> prepare ($out_str);
$s = $kekka -> execute(["$id"]);
var_dump($s);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<p>Delete</p>
<p><a href="list.php">一覧ページへ</a></p>
    
</body>
</html>