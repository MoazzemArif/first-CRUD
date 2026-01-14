<?php
if(!isset($_POST["title"]) or !isset($_POST["memo"])){
    header("Location:input.php");
    exit();
}
// とりあえずぽst送信された内容を変数に入れよう
// まずは
$title =htmlspecialchars($_POST["title"], ENT_QUOTES);
$memo = htmlspecialchars($_POST["memo"],ENT_QUOTES);
$id = htmlspecialchars($_POST["id"],ENT_QUOTES);
// var_dump($memo);

require('db.php');
    // まずはsql文を作る
    // 作ったsql
    $out_str =" INSERT INTO memos SET  title =? ,memo=?,
     created_at = NOW()";
    $kekka = $db -> prepare($out_str);
    $kekka2 = $kekka -> execute([$title,$memo]);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
var_dump($kekka);
var_dump($kekka2);
?>

    
</body>
</html>