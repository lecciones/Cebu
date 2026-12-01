<?php
// Shared renderer for the individual Cebu local-food detail pages.
$food = $foodDetail ?? null;
if (!$food) { http_response_code(404); exit('Food guide not found.'); }
$title = htmlspecialchars($food['name'], ENT_QUOTES, 'UTF-8');
$description = htmlspecialchars($food['description'], ENT_QUOTES, 'UTF-8');
$image = htmlspecialchars($food['image'], ENT_QUOTES, 'UTF-8');
$category = htmlspecialchars($food['category'], ENT_QUOTES, 'UTF-8');
$story = htmlspecialchars($food['story'], ENT_QUOTES, 'UTF-8');
$how = htmlspecialchars($food['how'], ENT_QUOTES, 'UTF-8');
$where = htmlspecialchars($food['where'], ENT_QUOTES, 'UTF-8');
$search = rawurlencode($food['map'] ?? $food['name'] . ' Cebu');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= $description ?>">
    <title><?= $title ?> | Cebu Food Guide</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/Cebu/assets/css/style.css">
    <link rel="stylesheet" href="/Cebu/assets/css/food.css">
    <style>
      .local-food-detail{max-width:1120px;margin:0 auto;padding:54px 24px 76px}
      .local-food-hero{min-height:460px;position:relative;display:flex;align-items:flex-end;background-size:cover;background-position:center;color:#fff}
      .local-food-hero:before{content:"";position:absolute;inset:0;background:linear-gradient(90deg,rgba(7,29,42,.86),rgba(7,29,42,.25))}
      .local-food-hero-inner{position:relative;z-index:1;width:min(1120px,100%);margin:0 auto;padding:90px 28px 86px}
      .local-food-hero h1{max-width:760px;margin:14px 0;color:#fff;font:700 clamp(42px,6vw,72px)/1.08 'DM Sans',Arial,sans-serif;letter-spacing:-1.8px}
      .local-food-hero h1 em{font:700 1em 'Playfair Display',Georgia,serif;color:#f4c95d;font-style:normal}
      .local-food-hero p{max-width:650px;color:#eef4f6;line-height:1.8;font-size:16px}
      .food-detail-grid{display:grid;grid-template-columns:minmax(0,1.4fr) minmax(250px,.8fr);gap:28px;align-items:start}
      .food-detail-panel,.food-detail-aside{background:#fff;border:1px solid #e7e5df;border-radius:18px;padding:30px;box-shadow:0 12px 32px rgba(18,54,66,.06)}
      .food-detail-panel h2,.food-detail-aside h2{font-family:'Playfair Display',Georgia,serif;color:#123642;margin:0 0 14px}
      .food-detail-panel p,.food-detail-aside p{color:#5e7077;line-height:1.85}
      .food-detail-aside{background:#fffdf8}
      .food-detail-actions{display:flex;flex-wrap:wrap;gap:12px;margin-top:24px}
      .food-detail-actions a{display:inline-flex;align-items:center;justify-content:center;text-decoration:none;border-radius:999px;padding:12px 20px;font-weight:700;font-size:13px}
      .food-detail-primary{background:#123642;color:#fff}.food-detail-secondary{border:1px solid #d8c48b;color:#123642;background:#fff}
      @media(max-width:760px){.local-food-hero{min-height:390px}.food-detail-grid{grid-template-columns:1fr}.food-detail-panel,.food-detail-aside{padding:22px}}
    </style>
</head>
<body>
<header class="site-header" id="home">
  <a class="brand" href="/Cebu/index.php"><span class="brand-mark">✦</span><span>Smart Tourist <strong>Navigator</strong></span></a>
  <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation" aria-expanded="false">☰</button>
  <nav class="nav-links" id="navLinks">
    <a href="/Cebu/index.php">Home</a><a href="/Cebu/pages/destination.php">Destinations</a>
    <a href="/Cebu/index.php#map-section">Map & Routes</a><a href="/Cebu/pages/food.php">Local Food</a>
    <a href="/Cebu/pages/transport.php">Transport</a><a href="/Cebu/index.php#plan">Plan Trip</a>
  </nav>
  <a href="/Cebu/pages/food.php" class="header-cta">Food Guide ↗</a>
</header>
<main>
  <section class="local-food-hero" style="background-image:url('/Cebu/assets/images/destination/<?= $image ?>')">
    <div class="local-food-hero-inner"><span class="hero-eyebrow"><?= $category ?> · CEBU, PHILIPPINES</span><h1><?= $title ?> <em>in Cebu.</em></h1><p><?= $description ?></p></div>
  </section>
  <section class="local-food-detail">
    <div class="food-detail-grid">
      <article class="food-detail-panel"><span class="eyebrow">LOCAL FOOD SPOTLIGHT</span><h2>About <?= $title ?></h2><p><?= $story ?></p><h2 style="margin-top:28px">How to enjoy it</h2><p><?= $how ?></p>
        <div class="food-detail-actions"><a class="food-detail-primary" href="https://www.google.com/maps/search/?api=1&query=<?= $search ?>" target="_blank" rel="noopener noreferrer">Find food spots ↗</a><a class="food-detail-secondary" href="/Cebu/pages/food.php">Back to Food Guide</a></div>
      </article>
      <aside class="food-detail-aside"><span class="eyebrow">WHERE TO TRY</span><h2>Where to find it</h2><p><?= $where ?></p><p>Food stalls, menus, and availability can change. Check current opening hours and prices before visiting.</p><a class="food-detail-secondary" style="display:inline-flex;text-decoration:none;border-radius:999px;padding:11px 17px;font-weight:700" href="/Cebu/pages/destination.php">Browse Cebu Destinations ↗</a></aside>
    </div>
  </section>
</main>
<footer class="site-footer"><div class="footer-bottom"><span>© <span id="currentYear"></span> Smart Tourist Navigator — Cebu</span><a href="/Cebu/index.php" style="color:inherit">Back to Home</a></div></footer>
<script>
document.getElementById('currentYear').textContent=new Date().getFullYear();
const toggle=document.getElementById('menuToggle'),nav=document.getElementById('navLinks');
if(toggle&&nav)toggle.addEventListener('click',()=>{nav.classList.toggle('open');toggle.setAttribute('aria-expanded',nav.classList.contains('open')?'true':'false')});
</script>
</body></html>
