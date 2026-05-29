<?php
require_once 'config.php';
startSession();
session_unset();
session_destroy();
header('Location: ' . APP_URL . '/login.php');
exit;
