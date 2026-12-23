<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$user = require_role(['volunteer']);

$stmt = db()->prepare("SELECT o.*, a.name_ar AS association_name_ar, a.name_en AS association_name_en, ap.status AS app_status
    FROM applications ap
    JOIN opportunities o ON o.id = ap.opportunity_id
    JOIN associations a ON a.id = o.association_id
    WHERE ap.user_id = ? AND ap.status IN ('accepted','completed')
    ORDER BY o.start_date ASC");
$stmt->execute([(int) $user['id']]);
$rows = $stmt->fetchAll();

$events = [];
foreach ($rows as $row) {
    if (!$row['start_date']) {
        continue;
    }
    $events[] = [
        'title' => loc($row, 'title'),
        'start' => $row['start_date'],
        'end' => $row['end_date'] ?: $row['start_date'],
        'url' => app_url('opportunity.php?id=' . $row['id']),
        'location' => $row['location'],
        'time' => format_time($row['start_time'] ?? null),
    ];
}

$dashTitle = t('my_calendar');
$dashPage = 'calendar';
require dirname(__DIR__, 2) . '/includes/dash-start.php';
?>
<div class="dash-head">
    <div>
        <h2><?= e(t('my_calendar')) ?></h2>
        <p><?= e(t('calendar_sub')) ?></p>
    </div>
    <?php if ($events): ?>
        <a class="btn btn-secondary" href="<?= e(app_url('dashboard/volunteer/calendar-ics.php')) ?>"><i class="fas fa-download"></i> <?= e(t('export_ics')) ?></a>
    <?php endif; ?>
</div>
<section class="panel-card">
    <?php if (!$events): ?>
        <div class="table-empty"><i class="fas fa-calendar"></i><?= e(t('no_calendar_events')) ?></div>
    <?php else: ?>
        <div class="calendar-list">
            <?php foreach ($events as $ev): ?>
                <article class="calendar-item">
                    <div class="calendar-date">
                        <strong><?= e(date('d', strtotime($ev['start']))) ?></strong>
                        <span><?= e(date('M', strtotime($ev['start']))) ?></span>
                    </div>
                    <div>
                        <h3><a href="<?= e($ev['url']) ?>"><?= e($ev['title']) ?></a></h3>
                        <p>
                            <i class="fas fa-clock"></i> <?= e($ev['time']) ?>
                            · <i class="fas fa-map-marker-alt"></i> <?= e($ev['location']) ?>
                            · <?= e(format_date($ev['start'])) ?><?= $ev['end'] !== $ev['start'] ? ' - ' . e(format_date($ev['end'])) : '' ?>
                        </p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php require dirname(__DIR__, 2) . '/includes/dash-end.php'; ?>
