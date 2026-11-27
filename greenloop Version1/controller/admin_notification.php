<?php
require_once __DIR__ . '/../init.php';
$admin = me();

if(!$admin) go('../login.php' , 'กรูณาล็อกอิน' , 'warning');
if($admin['role'] !== 'admin') go('../index.php' , 'สำหรับแอดมิน' , 'danger');


$adminId = (int) $admin['id'];
$where = "(user_id = $adminId OR user_id IS NULL) AND title = 'สมาชิกใหม่'";

$db->query("UPDATE notifications SET is_read = 1 WHERE $where AND is_read = 0");
$rows = $db->query("SELECT title,message,created_at FROM notifications where $where ORDER BY id DESC")->fetch_all(1);


?>