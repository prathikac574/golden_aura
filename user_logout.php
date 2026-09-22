<?php
require 'includes/functions.php';

logoutUser();
header('Location: user_login.php');
exit;
?>
