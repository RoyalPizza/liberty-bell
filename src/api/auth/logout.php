<?php
require_once '../_global.php';
require_once '_auth.php';

removeAuthCookies();

// TODO: Not sure I can do this
header('Location: ' . ROUTE_LOGIN);
exit;