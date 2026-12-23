<?php
require_once __DIR__ . '/includes/init.php';

$stmt = db()->query("SELECT o.id, o.title_ar, o.title_en, o.location, o.lat, o.lng, o.start_date, o.category,
    a.name_ar AS association_name_ar, a.name_en AS association_name_en
    FROM opportunities o
    JOIN associations a ON a.id = o.association_id
    WHERE o.status = 'open' AND o.lat IS NOT NULL AND o.lng IS NOT NULL
    ORDER BY o.start_date ASC");
$items = $stmt->fetchAll();
$mapData = [];
foreach ($items as $item) {
    $mapData[] = [
        'id' => (int) $item['id'],
        'title' => loc($item, 'title'),
        'assoc' => loc($item, 'association_name'),
        'location' => $item['location'],
        'date' => format_date($item['start_date']),
        'lat' => (float) $item['lat'],
        'lng' => (float) $item['lng'],
        'url' => app_url('opportunity.php?id=' . $item['id']),
        'remote' => is_remote_location($item['location']),
    ];
}

$pageTitle = t('map_title');
$bodyClass = 'page-body';
require __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<section class="page-hero opps-hero">
    <div class="page-hero-overlay"></div>
    <div class="container page-hero-inner">
        <div class="page-hero-copy">
            <span class="hero-badge"><i class="fas fa-map-marked-alt"></i> <?= e(t('site_tagline')) ?></span>
            <h1><?= e(t('map_title')) ?></h1>
            <p class="page-hero-sub"><?= e(t('map_sub')) ?></p>
        </div>
        <div class="opps-hero-count">
            <strong><?= count($mapData) ?></strong>
            <span><?= e(t('map_points')) ?></span>
        </div>
    </div>
</section>
<section class="inner-section">
    <div class="container">
        <div id="oppsMap" class="opps-map" data-points='<?= e(json_encode($mapData, JSON_UNESCAPED_UNICODE)) ?>'></div>
        <div class="map-list">
            <?php foreach ($mapData as $p): ?>
                <article class="map-list-item">
                    <div>
                        <h3><?= e($p['title']) ?></h3>
                        <p><?= e($p['assoc']) ?> · <?= e($p['location']) ?> · <?= e($p['date']) ?></p>
                    </div>
                    <div class="row-actions">
                        <a class="btn btn-secondary btn-sm" target="_blank" rel="noopener"
                           href="https://www.google.com/maps/dir/?api=1&destination=<?= e($p['lat'] . ',' . $p['lng']) ?>"><?= e(t('directions')) ?></a>
                        <a class="btn btn-gold btn-sm" href="<?= e($p['url']) ?>"><?= e(t('details')) ?></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById('oppsMap');
    if (!el || !window.L) return;
    const points = JSON.parse(el.dataset.points || '[]');
    const map = L.map(el).setView([27.5114, 41.7208], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);
    const bounds = [];
    points.forEach((p) => {
        const marker = L.marker([p.lat, p.lng]).addTo(map);
        marker.bindPopup(`<strong>${p.title}</strong><br>${p.assoc}<br>${p.location}<br><a href="${p.url}">${<?= json_encode(t('details')) ?>}</a>`);
        bounds.push([p.lat, p.lng]);
    });
    if (bounds.length) map.fitBounds(bounds, { padding: [30, 30] });
});
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
