<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    setcookie("language", $_POST['language'], time() + (86400 * 30));
    setcookie("theme", $_POST['theme'], time() + (86400 * 30));
}

header("Location: index.php");
exit;
