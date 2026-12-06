<?php
require_once dirname(__DIR__, 2) . '/includes/auth.php';
require_once dirname(__DIR__, 2) . '/includes/db.php';
require_login();

$u = current_user();
$error = '';

// Handle "remove save" POST (unchanged behavior)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)($_POST['destination_id'] ?? 0);
    $action = $_POST['action'] ?? 'save';
    if ($id > 0) {
        if ($action === 'remove') {
            $q = $pdo->prepare('DELETE FROM saved_destinations WHERE user_id=? AND destination_id=?');
            $q->execute([$u['user_id'], $id]);
        } else {
            $q = $pdo->prepare('INSERT IGNORE INTO saved_destinations(user_id,destination_id) VALUES(?,?)');
            $q->execute([$u['user_id'], $id]);
        }
    }
    redirect_to('/Cebu/pages/account/saves.php');
}

// Real saved destinations for this user (drives the Favorites card + grid)
$q = $pdo->prepare('
    SELECT d.destination_id, d.name, d.location, d.detail_url, d.category_name,
           sd.created_at
    FROM saved_destinations sd
    JOIN destinations d ON d.destination_id = sd.destination_id
    WHERE sd.user_id = ?
    ORDER BY sd.created_at DESC
');
$q->execute([$u['user_id']]);
$items = $q->fetchAll();

$favoritesCount = count($items);

// Destination options for the drawer's datalist
$destinationOptions = $pdo->query('SELECT destination_id, name, location FROM destinations ORDER BY name')->fetchAll();

$pageTitle = 'Your Saves';
require dirname(__DIR__, 2) . '/includes/page-shell.php';
?>

<section class="stn-container profile-dashboard">
  <div class="profile-layout-new">
    <aside class="profile-sidebar">
      <div class="profile-user-card">
        <div class="dash-avatar"><?= strtoupper(substr($u['full_name'], 0, 1)) ?></div>
        <strong><?= e($u['full_name']) ?></strong>
      </div>
      <nav class="profile-nav" aria-label="Profile navigation">
        <a href="/Cebu/pages/profile.php"><svg class="profile-nav-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m3.5 10 8.5-7 8.5 7v10.5h-6v-6h-5v6h-6z"/></svg><span>Home</span></a>
        <a href="/Cebu/pages/profile.php?tab=activity"><svg class="profile-nav-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 6h11M9 12h11M9 18h11"/><circle cx="4.5" cy="6" r=".8"/><circle cx="4.5" cy="12" r=".8"/><circle cx="4.5" cy="18" r=".8"/></svg><span>Activity Feed</span></a>
        <a href="/Cebu/pages/account/saves.php" class="active" aria-current="page"><svg class="profile-nav-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 4.5h12v16l-6-3.8-6 3.8z"/></svg><span>Your saves</span></a>
        <hr>
        <a href="/Cebu/pages/edit-profile.php"><svg class="profile-nav-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m4 16.8-.8 4 4-.8L19 8.2 15.8 5z"/><path d="m14.8 6 3.2 3.2"/></svg><span>Edit Profile</span></a>
        <a href="/Cebu/pages/profile.php?tab=public"><svg class="profile-nav-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3.5 12h17M12 3c2.3 2.5 3.4 5.5 3.4 9s-1.1 6.5-3.4 9c-2.3-2.5-3.4-5.5-3.4-9S9.7 3 12 3z"/></svg><span>Public View</span></a>
      </nav>
    </aside>
    <main class="profile-main">
      <section class="saves-page">

  <div class="saves-page-heading">
    <div>
      <h1>Your saves</h1>
      <p class="stn-muted">
        <?php if ($favoritesCount > 0): ?>
          <?= $favoritesCount ?> saved destination<?= $favoritesCount === 1 ? '' : 's' ?> · <?= $favoritesCount ?> in Favorites
        <?php else: ?>
          Start by tapping the heart on any destination, or create a trip to plan ahead.
        <?php endif; ?>
      </p>
    </div>
    <button class="trip-create-trigger" type="button" data-open-trip-drawer>Create a new trip</button>
  </div>

  <!-- Favorites card (backed by saved_destinations) -->
  <div class="saves-card-grid">
    <a class="saves-card" href="#favorites-list" aria-label="View Favorites (<?= $favoritesCount ?> saved destinations)">
      <div class="saves-card-hero">
        <span class="saves-card-heart" aria-hidden="true">♥</span>
      </div>
      <div class="saves-card-body">
        <h3>Favorites</h3>
        <p>Default list</p>
        <span class="saves-card-count"><?= $favoritesCount ?> item<?= $favoritesCount === 1 ? '' : 's' ?></span>
      </div>
    </a>
  </div>

  <!-- Saved destinations (real DB rows, only if any exist) -->
  <?php if ($favoritesCount > 0): ?>
    <section id="favorites-list" class="saves-favorites-list" aria-labelledby="favoritesListTitle">
      <h2 id="favoritesListTitle" class="saves-favorites-title">Destinations in Favorites</h2>
      <div class="saves-items-grid">
        <?php foreach ($items as $d): ?>
          <article class="saves-item-card">
            <h3><a href="<?= e($d['detail_url']) ?>"><?= e($d['name']) ?></a></h3>
            <p><?= e($d['location']) ?></p>
            <div class="saves-item-actions">
              <a href="<?= e($d['detail_url']) ?>">View destination</a>
              <form method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="destination_id" value="<?= (int)$d['destination_id'] ?>">
                <input type="hidden" name="action" value="remove">
                <button class="stn-btn stn-btn-secondary" type="submit">Remove save</button>
              </form>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>

  <!-- Right-side drawer: always rendered (not only in empty state) -->
  <div class="trip-drawer-backdrop" data-trip-backdrop hidden></div>
  <aside class="trip-create-drawer" id="tripCreateDrawer" aria-labelledby="tripDrawerTitle" aria-modal="true" role="dialog" hidden>
    <div class="trip-drawer-top">
      <button class="trip-drawer-close" type="button" data-close-trip-drawer aria-label="Close">×</button>
    </div>
    <div class="trip-drawer-content">
      <h2 id="tripDrawerTitle">Create a trip</h2>
      <form id="quickTripForm" class="quick-trip-form" action="/Cebu/pages/plan-trip.php" method="get">
        <label for="quickTripName">Trip name</label>
        <input id="quickTripName" name="trip_name" type="text" maxlength="80" required placeholder="e.g., Summer vacation in Cebu">
        <small class="trip-name-counter"><span id="quickTripCount">0</span>/80 max characters</small>

        <label for="quickTripDestinationSearch">Destination</label>
        <div class="quick-destination-wrap">
          <span aria-hidden="true">⌕</span>
          <input id="quickTripDestinationSearch" type="text" list="quickTripDestinationList" placeholder="Where to?" autocomplete="off" required>
          <input id="quickTripDestinationId" type="hidden" name="destination_id">
          <datalist id="quickTripDestinationList">
            <?php foreach ($destinationOptions as $destination): ?>
              <option value="<?= e($destination['name'] . ($destination['location'] ? ' — ' . $destination['location'] : '')) ?>" data-destination-id="<?= (int)$destination['destination_id'] ?>"></option>
            <?php endforeach; ?>
          </datalist>
        </div>

        <p class="trip-updates-copy">You can continue to the full trip planner to add dates, traveler details, and more destinations.</p>

        <div class="trip-drawer-actions">
          <button class="trip-cancel-link" type="button" data-close-trip-drawer>Cancel</button>
          <button class="trip-create-submit" type="submit">Create trip</button>
        </div>
      </form>
    </div>
  </aside>

      </section>
    </main>
  </div>
</section>

<script>
(() => {
  const drawer = document.getElementById('tripCreateDrawer');
  const backdrop = document.querySelector('[data-trip-backdrop]');
  const openBtn = document.querySelector('[data-open-trip-drawer]');
  const closeBtns = document.querySelectorAll('[data-close-trip-drawer]');
  const nameInput = document.getElementById('quickTripName');
  const count = document.getElementById('quickTripCount');
  const destinationSearch = document.getElementById('quickTripDestinationSearch');
  const destinationId = document.getElementById('quickTripDestinationId');
  const destinationOptions = [...(document.getElementById('quickTripDestinationList')?.options || [])];
  const quickForm = document.getElementById('quickTripForm');
  if (!drawer || !backdrop || !openBtn) return;

  const open = () => {
    drawer.hidden = false;
    backdrop.hidden = false;
    document.body.classList.add('trip-drawer-open');
    nameInput?.focus();
  };
  const close = () => {
    drawer.hidden = true;
    backdrop.hidden = true;
    document.body.classList.remove('trip-drawer-open');
    openBtn.focus();
  };

  openBtn.addEventListener('click', open);
  closeBtns.forEach(b => b.addEventListener('click', close));
  backdrop.addEventListener('click', close);
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && !drawer.hidden) close();
  });

  nameInput?.addEventListener('input', () => {
    count.textContent = String(nameInput.value.length);
  });

  destinationSearch?.addEventListener('input', () => {
    const match = destinationOptions.find(o => o.value === destinationSearch.value);
    destinationId.value = match?.dataset.destinationId || '';
  });

  quickForm?.addEventListener('submit', event => {
    const match = destinationOptions.find(o => o.value === destinationSearch.value);
    if (!match) {
      event.preventDefault();
      destinationSearch.setCustomValidity('Choose a destination from the suggestions.');
      destinationSearch.reportValidity();
      return;
    }
    destinationSearch.setCustomValidity('');
    destinationId.value = match.dataset.destinationId;
  });
})();
</script>

<?php require dirname(__DIR__, 2) . '/includes/page-end.php'; ?>