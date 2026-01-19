<?php
$allowed = ['home.php', 'about.php'];

if (in_array($_GET['page'], $allowed)) {
    include($_GET['page']);
} else {
    echo "Akses ditolak";
}
