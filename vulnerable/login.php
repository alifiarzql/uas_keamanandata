<?php
if ($_POST) {
    if ($_POST['username'] == 'admin' && $_POST['password'] == '123456') {
        echo "Login berhasil";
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
