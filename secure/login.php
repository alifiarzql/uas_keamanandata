<?php
$hash = password_hash("123456", PASSWORD_BCRYPT);

if ($_POST) {
    if ($_POST['username'] === 'admin' &&
        password_verify($_POST['password'], $hash)) {
        echo "Login aman berhasil";
    } else {
        echo "Login gagal";
    }
}
?>

<form method="POST">
    <input name="username">
    <input name="password" type="password">
    <button>Login</button>
</form>
