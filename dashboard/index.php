<?php
require_once dirname(__DIR__) . '/includes/init.php';
$user = require_login();
redirect(dashboard_home($user));
