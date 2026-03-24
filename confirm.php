<?php
// -------------------------
// POSTデータ取得
// -------------------------
$name   = $_POST["name"];
$phone  = $_POST["phone"];
$date   = $_POST["date"];
$time   = $_POST["time"];
$guests = (int)$_POST["guests"];

// 名前には数字は入れれないからな
if (!preg_match('/^[\p{Hiragana}\p{Katakana}\p{Han}A-Za-z]+$/u', $name)) {
    exit("お名前にはひらがな、カタカナ、漢字、英字のみ使用できます（数字は禁止）");
}

// 電話番号には数字しか入れれないからな
if (!preg_match('/^[0-9]+$/', $phone)) {
    exit("電話番号は数字のみ入力可能です");
}

// -------------------------
// 過去日チェック（サーバー側）
// -------------------------
$today = date("Y-m-d");
if ($date < $today) {
    exit("過去の日付は予約できません");
}

// -------------------------
// MariaDB接続設定
// -------------------------
$host = '127.0.0.1';
$db   = 'trattoria';
$user = 'root';
$pass = ''; // XAMPPなら空パス
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    exit("DB接続失敗: " . $e->getMessage());
}

// -------------------------
// 満席チェック（最大5組）
// -------------------------
$maxGuestsPerSlot = 5;

// 同じ日・同じ時間の予約件数取得
$stmt = $pdo->prepare("SELECT COUNT(*) AS cnt FROM reservations WHERE date = :date AND time = :time");
$stmt->execute(['date'=>$date,'time'=>$time]);
$row = $stmt->fetch();

if ($row && $row['cnt'] >= $maxGuestsPerSlot) {
    exit("この時間は満席です。別の時間でご予約ください。");
}

// -------------------------
// 予約登録
// -------------------------
$stmt = $pdo->prepare("INSERT INTO reservations (name, phone, date, time, guests) VALUES (:name, :phone, :date, :time, :guests)");
$stmt->execute([
    'name'   => $name,
    'phone'  => $phone,
    'date'   => $date,
    'time'   => $time,
    'guests' => $guests
]);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>予約完了</title>
<style>
body{
  font-family:"Hiragino Sans","Yu Gothic",sans-serif;
  background:#fff8f3;
  text-align:center;
  margin:0;
  padding:0;
}
.reservation-box{
  max-width:500px;
  margin:80px auto;
  background:white;
  padding:40px;
  border-radius:15px;
  box-shadow:0 5px 20px rgba(0,0,0,0.1);
}
.reservation-box h1{
  color:#c0392b;
  margin-bottom:10px;
}
.brand{
  color:#c0392b;
  font-weight:bold;
}
.divider{
  width:60px;
  height:3px;
  background:#c0392b;
  margin:15px auto 25px auto;
}
.reservation-box p{
  font-size:16px;
  margin:8px 0;
}
.btn-home{
  display:inline-block;
  margin-top:25px;
  padding:12px 25px;
  background:#c0392b;
  color:white;
  text-decoration:none;
  border-radius:30px;
  transition:0.3s;
}
.btn-home:hover{
  background:#a93226;
}
.note{
  color:#888;
  font-size:14px;
  margin-top:20px;
}
</style>
</head>
<body>
<div class="reservation-box">
<h1>🍝 ご予約ありがとうございました</h1>
<div class="divider"></div>
<p>
<span class="brand">Trattoria Bella Pasta</span> をご利用いただきありがとうございます。<br>
以下の内容でご予約を受け付けました。
</p>
<br>
<p>👤 お名前：<?php echo htmlspecialchars($name, ENT_QUOTES); ?></p>
<p>📞 電話番号：<?php echo htmlspecialchars($phone, ENT_QUOTES); ?></p>
<p>📅 来店日：<?php echo htmlspecialchars($date, ENT_QUOTES); ?></p>
<p>⏰ 来店時間：<?php echo htmlspecialchars($time, ENT_QUOTES); ?></p>
<p>🍷 人数：<?php echo htmlspecialchars($guests, ENT_QUOTES); ?>名</p>
<br>
<p>
スタッフ一同、<br>
お会いできるのを楽しみにしております✨
</p>
<p class="note">
※ご予約内容の変更はお電話にてお願いいたします
</p>
<a href="index.html" class="btn-home">🏠 トップページへ戻る</a>
</div>
</body>
</html>