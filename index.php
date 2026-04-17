<?php
session_start();

/* ---------------- CSS (INLINE FOR SINGLE FILE) ---------------- */
echo "<style>
body{
    font-family: Arial;
    margin:0;
    background:#f4f7fc;
}

h2{
    background: linear-gradient(90deg,#4e73df,#224abe);
    color:white;
    padding:15px;
    margin:0;
    text-align:center;
}

.container{
    width:420px;
    margin:60px auto;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

input{
    width:100%;
    padding:10px;
    margin:8px 0;
    border:1px solid #ccc;
    border-radius:8px;
}

button, input[type=submit]{
    width:100%;
    padding:10px;
    background:#4e73df;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
}

button:hover{
    background:#2e59d9;
}

a{
    display:block;
    margin-top:10px;
    color:#4e73df;
    text-decoration:none;
}

.menu a{
    background:white;
    padding:12px;
    margin:10px 0;
    border-radius:10px;
    text-align:center;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
    font-weight:bold;
}

table{
    width:90%;
    margin:20px auto;
    border-collapse:collapse;
    background:white;
    border-radius:10px;
    overflow:hidden;
}

th{
    background:#4e73df;
    color:white;
    padding:10px;
}

td{
    text-align:center;
    padding:10px;
    border-bottom:1px solid #eee;
}
</style>";

/* ---------------- XML FILE SETUP ---------------- */
if (!file_exists("users.xml") || filesize("users.xml")==0) {
    file_put_contents("users.xml","<?xml version='1.0'?><users></users>");
}
if (!file_exists("data.xml") || filesize("data.xml")==0) {
    file_put_contents("data.xml","<?xml version='1.0'?><fitness></fitness>");
}

libxml_use_internal_errors(true);
$usersXml = simplexml_load_file("users.xml");
if ($usersXml === false) $usersXml = new SimpleXMLElement("<users></users>");

$dataXml = simplexml_load_file("data.xml");
if ($dataXml === false) $dataXml = new SimpleXMLElement("<fitness></fitness>");

/* ---------------- LOGIN ---------------- */
if (isset($_POST['login'])) {
    if (isset($usersXml->user)) {
        foreach ($usersXml->user as $u) {
            if ($_POST['username']==$u->username && $_POST['password']==$u->password) {
                $_SESSION['user']=$_POST['username'];
                header("Location: index.php?page=home");
                exit;
            }
        }
    }
    $error="Invalid Login";
}

/* ---------------- REGISTER ---------------- */
if (isset($_POST['reg'])) {
    $u=$usersXml->addChild("user");
    $u->addChild("username",$_POST['username']);
    $u->addChild("password",$_POST['password']);
    $usersXml->asXML("users.xml");
    $msg="Registered Successfully";
}

/* ---------------- ADD DATA ---------------- */
if (isset($_POST['add'])) {
    $xml=simplexml_load_file("data.xml");

    $e=$xml->addChild("entry");
    $e->addChild("name",$_POST['name']);
    $e->addChild("date",$_POST['date']);
    $e->addChild("steps",$_POST['steps']);
    $e->addChild("calories",$_POST['calories']);

    $xml->asXML("data.xml");
    header("Location: index.php?page=home");
    exit;
}

/* ---------------- DELETE ---------------- */
if (isset($_GET['delete'])) {
    if (isset($dataXml->entry[0])) {
        unset($dataXml->entry[0]);
        $dataXml->asXML("data.xml");
    }
    header("Location: index.php?page=view");
    exit;
}

$page=$_GET['page']??'login';
?>

<?php

/* ================= LOGIN ================= */
if ($page=="login") {
?>
<div class="container">
<h2>🔐 Login</h2>

<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>

<form method="post">
<input name="username" placeholder="Username">
<input type="password" name="password" placeholder="Password">
<button name="login">Login</button>
</form>

<a href="index.php?page=register">Create Account</a>
</div>

<?php
}

/* ================= REGISTER ================= */
elseif ($page=="register") {
?>
<div class="container">
<h2>📝 Register</h2>

<?php if(isset($msg)) echo "<p style='color:green'>$msg</p>"; ?>

<form method="post">
<input name="username" placeholder="Username">
<input type="password" name="password" placeholder="Password">
<button name="reg">Register</button>
</form>

<a href="index.php?page=login">Back</a>
</div>

<?php
}

/* ================= HOME ================= */
elseif ($page=="home") {

if(!isset($_SESSION['user'])){
header("Location: index.php?page=login");
exit;
}
?>
<div class="container">
<h2>🏋️ Dashboard</h2>

<p>Welcome <b><?php echo $_SESSION['user']; ?></b></p>

<div class="menu">
<a href="index.php?page=add">➕ Add Data</a>
<a href="index.php?page=view">📊 View Records</a>
<a href="index.php?page=status">⚡ Status</a>
<a href="index.php?page=graph">📈 Graph</a>
<a href="index.php?page=delete&delete=1">🗑 Delete First</a>
<a href="index.php?page=logout">🚪 Logout</a>
</div>
</div>

<?php
}

/* ================= ADD ================= */
elseif ($page=="add") {
?>
<div class="container">
<h2>Add Fitness Data</h2>

<form method="post">
<input name="name" placeholder="Name">
<input type="date" name="date">
<input type="number" name="steps" placeholder="Steps">
<input type="number" name="calories" placeholder="Calories">
<button name="add">Save</button>
</form>
</div>

<?php
}

/* ================= VIEW ================= */
elseif ($page=="view") {
?>
<h2>Records</h2>
<table>
<tr><th>Name</th><th>Date</th><th>Steps</th><th>Calories</th></tr>

<?php foreach($dataXml->entry as $e){ ?>
<tr>
<td><?=$e->name?></td>
<td><?=$e->date?></td>
<td><?=$e->steps?></td>
<td><?=$e->calories?></td>
</tr>
<?php } ?>
</table>

<?php
}

/* ================= STATUS ================= */
elseif ($page=="status") {
?>
<h2>Status</h2>
<table>
<tr><th>Date</th><th>Steps</th><th>Status</th></tr>

<?php foreach($dataXml->entry as $e){
$steps=(int)$e->steps;

if($steps>=10000)$s="Excellent 💪";
elseif($steps>=5000)$s="Average 🙂";
else $s="Low ⚠️";
?>
<tr>
<td><?=$e->date?></td>
<td><?=$steps?></td>
<td><?=$s?></td>
</tr>
<?php } ?>
</table>

<?php
}

/* ================= GRAPH ================= */
elseif ($page=="graph") {

$dates=[];
$steps=[];

foreach($dataXml->entry as $e){
$dates[]=(string)$e->date;
$steps[]=(int)$e->steps;
}
?>
<div class="container">
<h2>Steps Graph</h2>
</div>

<canvas id="c"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById("c"),{
type:"line",
data:{
labels:<?=json_encode($dates)?>,
datasets:[{label:"Steps",data:<?=json_encode($steps)?>}]
}
});
</script>

<?php
}

/* ================= LOGOUT ================= */
elseif ($page=="logout") {
session_destroy();
header("Location: index.php?page=login");
exit;
}
?>
