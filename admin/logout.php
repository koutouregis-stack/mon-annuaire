<?php
require_once '../includes/config.php';

$user = new User();
$user->logout();

redirect('../');
