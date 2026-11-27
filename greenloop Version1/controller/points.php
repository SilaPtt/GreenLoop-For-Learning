    <?php
    require_once __DIR__ . '/../init.php';
    $u = me();
    if(!$u) go('../login.php' , 'เข้าสู่ระบบ' , 'danger');

$uId = (int) $u['id'];
$user = $db->query("SELECT points from users where id = $uId ")->fetch_assoc();

$u['points'] = (int) $user['points'];
$_SESSION['user']['points'] = $u['points'];

$sumRecycles = $db->query("SELECT COUNT(*) AS n , COALESCE(SUM(weight_kg), 0) AS kg, COALESCE(SUM(co2_kg), 0) AS co2 FROM recycles where STATUS = 'done'")->fetch_assoc();
$topUser = $db->query("SELECT id,name,points FROM users where status ='active' AND role = 'user' ORDER BY users . points ASC")->fetch_all(1);