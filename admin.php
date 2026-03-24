<?php
session_start();

if(!isset($_SESSION["login"])){
    header("Location: admin_login.php");
    exit;
}

$file = fopen("reservations.csv","r");

echo "<h1>予約管理画面</h1>";
echo "<table border='1'>";
echo "<tr>
<th>名前</th>
<th>電話</th>
<th>日付</th>
<th>時間</th>
<th>人数</th>
<th>削除</th>
</tr>";

$index = 0;

while($data = fgetcsv($file)){

echo "<tr>";

foreach($data as $value){
echo "<td>$value</td>";
}

echo "<td>
<a href='delete.php?id=$index'>削除</a>
</td>";

echo "</tr>";

$index++;

}

echo "</table>";

fclose($file);
?>