<?php
require __DIR__ . '/_auth.php';
do_logout();
header('Location: login.php');
exit;
