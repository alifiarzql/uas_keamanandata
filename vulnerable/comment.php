<?php
if ($_POST) {
    echo "Komentar: " . $_POST['comment'];
}
?>

<form method="POST">
    <textarea name="comment"></textarea>
    <button>Kirim</button>
</form>
