<?php
/**
 * Reserved for a future admin dashboard (content management, student
 * portal, attendance, fee management, etc.). Not implemented yet.
 */
http_response_code(404);
require_once __DIR__ . '/../includes/config.php';
header('Location: ' . BASE_URL . '/404.php');
exit;
