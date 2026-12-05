<?php
require_once __DIR__ . '/../includes/admin_helpers.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals(csrf_token(), admin_request_string($_POST, 'csrf_token'))) {
    http_response_code(400);
    exit('Permintaan logout tidak valid.');
}
unset($_SESSION['admin_id'], $_SESSION['admin_username']);
session_regenerate_id(true);
header('Location: login.php');
exit;
