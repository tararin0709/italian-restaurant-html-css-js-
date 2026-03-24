<?php
session_start();

$error = "";

if(isset($_POST["password"])){

    if($_POST["password"] === "1"){
        $_SESSION["login"] = true;
        header("Location: admin.php");
        exit;
    }else{
        $error = "パスワードが違います";
    }
}
?>

<h1>予約管理ログイン</h1>

<form method="post">
パスワード：
<input type="password" name="password">

<button type="submit">ログイン</button>
</form>

<p style="color:red;"><?php echo $error; ?></p>