<?php
try{
    //データベースに接続
    $db = new PDO('mysql:dbname=mydb;host=127.0.0.1;
    charset=utf8','root','');
    // var_dump($db);
}catch(PDOException $e){
    print("接続エラー");
}
$kekka = $db -> query("SELECT * FROM memos ORDER BY id DESC");
 

?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>日配の一覧ページ</h1>
<p><a href="input.php">日配を書</a></p>
<div class="contents">
<?php
while($line = $kekka -> fetch(PDO:: FETCH_ASSOC)) :?>
 
記事番号<?php print($line["id"]); ?>
<p class="right"><?php print ($line["created_at"]); ?></p>
<h2><?php  print($line["title"]);?></h2>
<p><?php print(mb_substr(nl2br($line["memo"]),0,5));?></p>
<p><a href="memo.php?id=<?php print($line["id"]); ?>">komakai</a></p>
 
<hr>
<?php endwhile; ?>
</div>
var_dump($kekka);
    
</body>
</html>