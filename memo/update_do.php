<?php
// update.phpデフォむに
require("db.php");

$title = 
htmlspecialchars($_POST["title"],ENT_QUOTES);
$memo =
 htmlspecialchars($_POST["memo"],ENT_QUOTES);
$id =
htmlspecialchars($_POST["id"],ENT_QUOTES);
 var_dump($title);
var_dump($memo);
var_dump("$id");
$out_str = "UPDATE memos SET title =?, memo= ? WHERE id= ?";
$kekka = $db -> prepare($out_str);
$kekka = $db ->prepare($out_str);
$s = $kekka -> execute([$title,$memo,$id]);
var_dump($s);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finish the update page</title>
</head>
<body>
<p><a href="list.php">一覧ページ</a></p>
<?php 




?>
    
</body>
</html>