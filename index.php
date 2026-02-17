<?php

$file = "apps.txt";
$search = isset($_GET['s']) ? strtolower(trim($_GET['s'])) : "";

$demandedAppsNames = [
'capcut','youtube','spotify','netflix',
'camscanner','netmirror','tiktok','whatsapp plus'
];

$demandedGamesNames = [
'freefire','pubg','minecraft',
'mobile legends','gta vice city',
'call of duty','gta san andreas'
];

$apps=[]; 
$games=[];

if(file_exists($file)){
  foreach(file($file) as $line){
    $d = array_map('trim', explode("|",$line));
    $name = strtolower($d[0] ?? '');
    $cat  = strtolower($d[4] ?? 'app');

    if($search && strpos($name,$search)===false) continue;

    if($cat==="app")  $apps[]=$d;
    if($cat==="game") $games[]=$d;
  }
}

function splitItems($items,$demandedList){
  $demanded=[]; $featured=[];
  foreach($items as $item){
    if(in_array(strtolower($item[0]),$demandedList)) $demanded[]=$item;
    else $featured[]=$item;
  }
  return [$demanded,$featured];
}

list($demandedApps,$featuredApps)=splitItems($apps,$demandedAppsNames);
list($demandedGames,$featuredGames)=splitItems($games,$demandedGamesNames);

?>
<!DOCTYPE html>
<html>
<head>
<title>moDix – Premium MOD APK</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
:root{
--bg:#070f22;
--card:#0e1a38;
--text:#fff;
--btn:#1e66ff;
}

body{
margin:0;
background:var(--bg);
color:var(--text);
font-family:Segoe UI,system-ui;
}

/* LOGO */
.logo{
text-align:center;
padding:24px 0 8px;
font-size:42px;
font-weight:900;
background:linear-gradient(90deg,#00c6ff,#0072ff);
-webkit-background-clip:text;
color:transparent;
}

/* SEARCH BAR SMALLER */
.search{
max-width:300px;
margin:10px auto 25px;
}

.search input{
width:100%;
padding:8px 14px;
border-radius:25px;
border:none;
font-size:14px;
outline:none;
}

/* SECTION TITLE */
.section-title{
margin:15px 15px 5px;
font-size:20px;
font-weight:800;
}

/* SCROLL AREA */
.scroll{
display:flex;
gap:14px;
overflow-x:auto;
padding:12px 15px 25px;
scroll-behavior:smooth;
}

.scroll::-webkit-scrollbar{
height:5px;
}
.scroll::-webkit-scrollbar-thumb{
background:#1e66ff;
border-radius:10px;
}

/* CARD SMALLER */
.card{
min-width:180px;
background:var(--card);
border-radius:16px;
padding:14px;
text-align:center;
box-shadow:0 6px 18px rgba(0,0,0,.35);
transition:.3s;
opacity:0;
transform:translateX(25px);
}

.card.show{
opacity:1;
transform:none;
}

.card:hover{
transform:translateY(-4px);
box-shadow:0 10px 25px rgba(0,0,0,.5);
}

.card img{
width:70px;
height:70px;
border-radius:18px;
margin-bottom:6px;
}

.card h3{
margin:8px 0 4px;
font-size:14px;
font-weight:600;
}

.btn{
display:inline-block;
margin-top:5px;
padding:5px 12px;
background:var(--btn);
color:#fff;
border-radius:10px;
text-decoration:none;
font-weight:600;
font-size:12px;
}
</style>
</head>

<body>

<header class="logo">moDix</header>

<div class="search">
<form>
<input name="s" placeholder="Search..." value="<?= htmlspecialchars($search) ?>">
</form>
</div>

<?php
function renderSection($title,$items){
if(!count($items)) return;
echo "<h2 class='section-title'>$title</h2>";
echo "<div class='scroll'>";
foreach($items as $i=>$d){
$show = $i < 2 ? "show" : "";
echo "
<div class='card $show'>
<img src='".htmlspecialchars($d[1])."'>
<h3>".htmlspecialchars($d[0])."</h3>
<a class='btn' href='".htmlspecialchars($d[3])."' target='_blank'>Download</a>
</div>";
}
echo "</div>";
}
?>

<?php renderSection("🔥 Demanded Apps",$demandedApps); ?>
<?php renderSection("⭐ Featured Apps",$featuredApps); ?>
<?php renderSection("🎮 Demanded Games",$demandedGames); ?>
<?php renderSection("🏆 Featured Games",$featuredGames); ?>

<script>
const observer=new IntersectionObserver(entries=>{
entries.forEach((e,i)=>{
if(e.isIntersecting && !e.target.classList.contains("show")){
setTimeout(()=>e.target.classList.add("show"),i*100);
}
});
},{threshold:.3});

document.querySelectorAll(".card").forEach(c=>observer.observe(c));
</script>

</body>
</html>
