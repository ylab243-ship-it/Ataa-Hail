<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$user = require_assoc_perm('opportunities');
$aid = (int) $user['association_id'];
$id = (int) ($_GET['id'] ?? 0);
$item = [
    'title_ar' => '', 'title_en' => '', 'description_ar' => '', 'description_en' => '',
    'goals_ar' => '', 'goals_en' => '', 'tasks_ar' => '', 'tasks_en' => '',
    'requirements_ar' => '', 'requirements_en' => '', 'skills' => '',
    'category' => 'community', 'location' => 'حائل', 'start_date' => '', 'end_date' => '',
    'start_time' => '', 'end_time' => '', 'duration_ar' => '', 'duration_en' => '',
    'apply_deadline' => '', 'hours_required' => 8, 'volunteers_needed' => 10, 'status' => 'open',
    'lat' => null, 'lng' => null, 'qr_token' => null,
];
if ($id) {
    $stmt = db()->prepare('SELECT * FROM opportunities WHERE id = ? AND association_id = ?');
    $stmt->execute([$id, $aid]);
    $item = $stmt->fetch() ?: $item;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $data = [
        trim((string) $_POST['title_ar']),
        trim((string) $_POST['title_en']),
        trim((string) $_POST['description_ar']),
        trim((string) $_POST['description_en']),
        trim((string) $_POST['goals_ar']),
        trim((string) $_POST['goals_en']),
        trim((string) $_POST['tasks_ar']),
        trim((string) $_POST['tasks_en']),
        trim((string) $_POST['requirements_ar']),
        trim((string) $_POST['requirements_en']),
        trim((string) $_POST['skills']),
        (string) $_POST['category'],
        trim((string) $_POST['location']),
        $_POST['start_date'] ?: null,
        $_POST['end_date'] ?: null,
        $_POST['start_time'] ?: null,
        $_POST['end_time'] ?: null,
        trim((string) $_POST['duration_ar']),
        trim((string) $_POST['duration_en']),
        $_POST['apply_deadline'] ?: null,
        (float) $_POST['hours_required'],
        (int) $_POST['volunteers_needed'],
        in_array($_POST['status'], ['open', 'closed', 'completed'], true) ? $_POST['status'] : 'open',
    ];
    $coords = hail_location_coords((string) $data[12]);
    if ($data[0] === '' || $data[1] === '') {
        flash('error', t('fill_required'));
    } elseif ($id) {
        $data[] = $coords['lat'];
        $data[] = $coords['lng'];
        $data[] = $id;
        $data[] = $aid;
        db()->prepare('UPDATE opportunities SET title_ar=?, title_en=?, description_ar=?, description_en=?, goals_ar=?, goals_en=?, tasks_ar=?, tasks_en=?, requirements_ar=?, requirements_en=?, skills=?, category=?, location=?, start_date=?, end_date=?, start_time=?, end_time=?, duration_ar=?, duration_en=?, apply_deadline=?, hours_required=?, volunteers_needed=?, status=?, lat=?, lng=? WHERE id=? AND association_id=?')
            ->execute($data);
        flash('success', t('saved'));
        redirect('dashboard/association/opportunities.php');
    } else {
        $token = bin2hex(random_bytes(16));
        $data[] = $coords['lat'];
        $data[] = $coords['lng'];
        $data[] = $token;
        $data[] = $aid;
        $data[] = $user['id'];
        db()->prepare('INSERT INTO opportunities (title_ar, title_en, description_ar, description_en, goals_ar, goals_en, tasks_ar, tasks_en, requirements_ar, requirements_en, skills, category, location, start_date, end_date, start_time, end_time, duration_ar, duration_en, apply_deadline, hours_required, volunteers_needed, status, lat, lng, qr_token, association_id, created_by) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)')
            ->execute($data);
        $newId = (int) db()->lastInsertId();
        if (($data[22] ?? 'open') === 'open') {
            notify_volunteers_new_opportunity([
                'id' => $newId,
                'title_ar' => $data[0],
                'title_en' => $data[1],
            ]);
        }
        flash('success', t('saved'));
        redirect('dashboard/association/opportunities.php');
    }
}

$categories = ['education', 'environment', 'health', 'events', 'digital', 'community'];
$dashTitle = $id ? t('edit_opportunity') : t('new_opportunity');
$dashPage = 'opps';
require dirname(__DIR__, 2) . '/includes/dash-start.php';
?>
<div class="dash-head">
    <div>
        <h2><?= e($dashTitle) ?></h2>
        <p><?= e(t('assoc_home_sub')) ?></p>
    </div>
    <a class="btn btn-secondary" href="<?= e(app_url('dashboard/association/opportunities.php')) ?>"><?= e(t('back')) ?></a>
</div>
<div class="panel-card form-card">
    <form method="post">
        <?= csrf_field() ?>
        <div class="form-grid">
            <div class="form-group"><label><?= e(t('title_ar')) ?></label><input name="title_ar" value="<?= e($item['title_ar']) ?>" required></div>
            <div class="form-group"><label><?= e(t('title_en')) ?></label><input name="title_en" value="<?= e($item['title_en']) ?>" required></div>
            <div class="form-group full"><label><?= e(t('desc_ar')) ?></label><textarea name="description_ar"><?= e($item['description_ar']) ?></textarea></div>
            <div class="form-group full"><label><?= e(t('desc_en')) ?></label><textarea name="description_en"><?= e($item['description_en']) ?></textarea></div>
            <div class="form-group full"><label><?= e(t('goals_ar')) ?></label><textarea name="goals_ar"><?= e((string) ($item['goals_ar'] ?? '')) ?></textarea></div>
            <div class="form-group full"><label><?= e(t('goals_en')) ?></label><textarea name="goals_en"><?= e((string) ($item['goals_en'] ?? '')) ?></textarea></div>
            <div class="form-group full"><label><?= e(t('tasks_ar')) ?></label><textarea name="tasks_ar"><?= e((string) ($item['tasks_ar'] ?? '')) ?></textarea></div>
            <div class="form-group full"><label><?= e(t('tasks_en')) ?></label><textarea name="tasks_en"><?= e((string) ($item['tasks_en'] ?? '')) ?></textarea></div>
            <div class="form-group full"><label><?= e(t('requirements_ar')) ?></label><textarea name="requirements_ar"><?= e((string) ($item['requirements_ar'] ?? '')) ?></textarea></div>
            <div class="form-group full"><label><?= e(t('requirements_en')) ?></label><textarea name="requirements_en"><?= e((string) ($item['requirements_en'] ?? '')) ?></textarea></div>
            <div class="form-group full"><label><?= e(t('skills')) ?></label><input name="skills" value="<?= e((string) ($item['skills'] ?? '')) ?>" placeholder="<?= e(t('skills_placeholder')) ?>"></div>
            <div class="form-group">
                <label><?= e(t('category')) ?></label>
                <select name="category">
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= e($c) ?>" <?= $item['category'] === $c ? 'selected' : '' ?>><?= e(category_label($c)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group"><label><?= e(t('location')) ?></label><input name="location" value="<?= e($item['location']) ?>"></div>
            <div class="form-group"><label><?= e(t('start_date')) ?></label><input type="date" name="start_date" value="<?= e((string) $item['start_date']) ?>"></div>
            <div class="form-group"><label><?= e(t('end_date')) ?></label><input type="date" name="end_date" value="<?= e((string) $item['end_date']) ?>"></div>
            <div class="form-group"><label><?= e(t('start_time')) ?></label><input type="time" name="start_time" value="<?= e(substr((string) ($item['start_time'] ?? ''), 0, 5)) ?>"></div>
            <div class="form-group"><label><?= e(t('end_time')) ?></label><input type="time" name="end_time" value="<?= e(substr((string) ($item['end_time'] ?? ''), 0, 5)) ?>"></div>
            <div class="form-group"><label><?= e(t('duration_ar')) ?></label><input name="duration_ar" value="<?= e((string) ($item['duration_ar'] ?? '')) ?>"></div>
            <div class="form-group"><label><?= e(t('duration_en')) ?></label><input name="duration_en" value="<?= e((string) ($item['duration_en'] ?? '')) ?>"></div>
            <div class="form-group"><label><?= e(t('apply_deadline')) ?></label><input type="date" name="apply_deadline" value="<?= e((string) ($item['apply_deadline'] ?? '')) ?>"></div>
            <div class="form-group"><label><?= e(t('hours_required')) ?></label><input type="number" step="0.5" name="hours_required" value="<?= e((string) $item['hours_required']) ?>"></div>
            <div class="form-group"><label><?= e(t('volunteers_needed')) ?></label><input type="number" name="volunteers_needed" value="<?= e((string) $item['volunteers_needed']) ?>"></div>
            <div class="form-group">
                <label><?= e(t('status')) ?></label>
                <select name="status">
                    <?php foreach (['open', 'closed', 'completed'] as $st): ?>
                        <option value="<?= $st ?>" <?= $item['status'] === $st ? 'selected' : '' ?>><?= e(status_label($st)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <button class="btn btn-primary" type="submit"><?= e(t('save')) ?></button>
    </form>
    <?php if ($id && !empty($item['qr_token'])): ?>
        <div class="qr-box">
            <h3><?= e(t('qr_attendance')) ?></h3>
            <p><?= e(t('qr_assoc_hint')) ?></p>
            <?php $checkUrl = absolute_url('checkin.php?token=' . $item['qr_token']); ?>
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=<?= rawurlencode($checkUrl) ?>" alt="QR">
            <p class="qr-link"><a href="<?= e($checkUrl) ?>" target="_blank" rel="noopener"><?= e($checkUrl) ?></a></p>
        </div>
    <?php endif; ?>
</div>
<?php require dirname(__DIR__, 2) . '/includes/dash-end.php'; ?>
