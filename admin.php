<?php
session_start();
include 'db.php';

/* ======================
   ADMIN LOGIN
====================== */
if (isset($_POST['login'])) {
    if ($_POST['admin_pass'] === "xirusfamily977") {
        $_SESSION['is_admin'] = true;
        header("Location: admin.php"); exit;
    } else {
        $error = "ACCESS DENIED";
    }
}

/* ======================
   LOGOUT
====================== */
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php"); exit;
}

/* ======================
   FEATURES LIST (MASTER)
====================== */
$allFeatures = [
    "maintenance_mode",
    "api_rate_limit",
    "device_limit_enforce",
    "auto_delete_expired",
    "ip_blocker",
    "vpn_block",
    "telegram_alerts",
    "system_logs",
    "key_clone_detect",
    "auto_backup"
];

/* ======================
   INIT FEATURES (AUTO)
====================== */
foreach ($allFeatures as $f) {
    $conn->query("INSERT IGNORE INTO system_features (feature_key,status) VALUES ('$f',1)");
}

/* ======================
   TOGGLE FEATURE
====================== */
if (isset($_GET['toggle']) && isset($_SESSION['is_admin'])) {
    $f = $conn->real_escape_string($_GET['toggle']);
    $conn->query("
        UPDATE system_features
        SET status = IF(status=1,0,1)
        WHERE feature_key='$f'
    ");
    header("Location: admin.php"); exit;
}

/* ======================
   LOAD FEATURES
====================== */
$features = [];
$r = $conn->query("SELECT * FROM system_features");
while ($row = $r->fetch_assoc()) {
    $features[$row['feature_key']] = $row['status'];
}

/* ======================
   STATS
====================== */
$vipTotal = $conn->query("SELECT COUNT(*) c FROM premium_keys")->fetch_assoc()['c'];
$freeTotal = $conn->query("SELECT COUNT(*) c FROM ip_logs")->fetch_assoc()['c'];
?>

<!DOCTYPE html>
<html>
<head>
<title>XIRUS MODZ • ADMIN</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&display=swap" rel="stylesheet">

<style>
body{margin:0;background:#050008;color:#fff;font-family:Orbitron}
.container{max-width:1000px;margin:auto;padding:20px}
.card{background:#0d001a;border-radius:15px;padding:20px;margin-bottom:20px;
box-shadow:0 0 25px rgba(161,0,255,.4)}
.neon{text-shadow:0 0 10px #a100ff}
table{width:100%;border-collapse:collapse}
th,td{padding:10px;border-bottom:1px solid #222;font-size:13px}
th{color:#00f2ff}
a.btn{
display:inline-block;padding:6px 12px;border-radius:8px;
border:1px solid #ff003c;color:#ff003c;text-decoration:none
}
a.btn.on{border-color:#00ff9c;color:#00ff9c}
a.btn:hover{background:#ff003c;color:#fff}
.top{display:flex;justify-content:space-between;align-items:center}
input,button{
width:100%;padding:12px;margin-bottom:12px;
background:#080012;border:1px solid #333;color:#fff;border-radius:8px}
button{background:linear-gradient(90deg,#a100ff,#ff003c)}
</style>
</head>

<body>
<div class="container">

<?php if(!isset($_SESSION['is_admin'])): ?>

<div class="card" style="max-width:400px;margin:120px auto;text-align:center">
<h2 class="neon">XIRUS MODZ</h2>
<form method="post">
<input type="password" name="admin_pass" placeholder="ADMIN PASSWORD">
<button name="login">LOGIN</button>
</form>
<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
</div>

<?php else: ?>

<div class="top">
<h2 class="neon">XIRUS MODZ ADMIN</h2>
<a href="?logout=1" class="btn">LOGOUT</a>
</div>

<div class="card">
VIP KEYS: <?= $vipTotal ?> | FREE LOGS: <?= $freeTotal ?>
</div>

<div class="card">
<h3 class="neon">⚙ FEATURE CONTROL (CLICK TO TOGGLE)</h3>
<table>
<tr><th>FEATURE</th><th>STATUS</th><th>ACTION</th></tr>

<?php foreach($features as $name=>$st): ?>
<tr>
<td><?= strtoupper(str_replace("_"," ",$name)) ?></td>
<td style="color:<?= $st?'#00ff9c':'#ff004c' ?>">
<?= $st?'ENABLED':'DISABLED' ?>
</td>
<td>
<a class="btn <?= $st?'on':'' ?>" href="?toggle=<?= $name ?>">
<?= $st?'TURN OFF':'TURN ON' ?>
</a>
</td>
</tr>
<?php endforeach; ?>

</table>
</div>

<?php endif; ?>

</div>
</body>
</html>
