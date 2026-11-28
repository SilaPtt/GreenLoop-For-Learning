<?php
require_once __DIR__ . '/../init.php';

$admin = me();
if(!$admin) go('../login.php' , 'เข้าสู่ระบบก่อน' , 'danger');
if($admin['role'] !== 'admin')  go('../index.php' , 'สำหรับแอดมิน' , 'danger');

$adminId = $admin['id'];
$where = "(user_id = $adminId OR user_id IS NULL) AND title = 'สมาชิกใหม่'";

$db->query("UPDATE notifications SET is_read = 1 where $where AND is_read = 0");
$rowNoti = $db->query("SELECT title , message , created_at  FROM notifications WHERE $where ORDER BY id DESC ")->fetch_all(1);





?>