<?php
require_once 'config.php';
if (is_login()) {
    header('Location: ' . BASE_URL . (is_admin() ? 'admin/dashboard.php' : 'beranda.php'));
} else {
    header('Location: ' . BASE_URL . 'login.php');
}
exit;
