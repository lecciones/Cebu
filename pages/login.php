<?php
// Legacy URL compatibility: sign-in is now handled by the site-wide popup.
require_once dirname(__DIR__) . '/includes/bootstrap.php';
if (empty($_SESSION['user'])) {
    header('Location: /Cebu/index.php?signin=1');
    exit;
}
header('Location: /Cebu/index.php');
exit;
