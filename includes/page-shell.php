<?php
require_once __DIR__ . '/bootstrap.php';
$pageTitle = $pageTitle ?? 'Smart Tourist Navigator';
?>
<!doctype html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/Cebu/assets/css/style.css"><link rel="stylesheet" href="/Cebu/assets/css/account.css"><link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
</head><body><header class="site-header"><a class="brand" href="/Cebu/index.php"><span class="brand-mark">✦</span><span>Smart Tourist <strong>Navigator</strong></span></a><button class="menu-toggle" id="accountMenuToggle" type="button" aria-label="Toggle navigation" aria-expanded="false">☰</button><nav class="nav-links" id="accountNavLinks"><a href="/Cebu/index.php">Home</a><a href="/Cebu/pages/destination.php">Destinations</a><a href="/Cebu/pages/plan-trip.php">Plan Trip</a><a href="/Cebu/pages/transportation-request.php">Transportation</a></nav><?php require __DIR__ . '/account-menu.php'; ?></header>
<script>document.addEventListener("DOMContentLoaded",()=>{const b=document.getElementById("accountMenuToggle"),n=document.getElementById("accountNavLinks");if(b&&n)b.addEventListener("click",()=>{const open=n.classList.toggle("open");b.setAttribute("aria-expanded",open?"true":"false");});});</script><main class="stn-page"><div class="stn-container"><?php show_flash(); ?>
