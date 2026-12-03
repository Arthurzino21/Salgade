<?php

session_start();

unset($_SESSION['AdminLogado']);
unset($_SESSION['AdminLogin']);

header("Location: login.php");
exit;

?>
