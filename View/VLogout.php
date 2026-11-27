<?php
session_start();
session_destroy();
header("Location: VLogin.php");
exit;
?>
