<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$user = require_role(['volunteer']);

$stmt = db()->prepare("SELECT o.*
    FROM applications ap
    JOIN opportunities o ON o.id = ap.opportunity_id
    WHERE ap.user_id = ? AND ap.status IN ('accepted','completed') AND o.start_date IS NOT NULL
    ORDER BY o.start_date ASC");
$stmt->execute([(int) $user['id']]);
$rows = $stmt->fetchAll();

header('Content-Type: text/calendar; charset=utf-8');
header('Content-Disposition: attachment; filename="ataa-calendar.ics"');

echo "BEGIN:VCALENDAR\r\nVERSION:2.0\r\nPRODID:-//Ataa Hail//EN\r\nCALSCALE:GREGORIAN\r\n";
foreach ($rows as $row) {
    $start = date('Ymd', strtotime($row['start_date']));
    $endBase = $row['end_date'] ?: $row['start_date'];
    $end = date('Ymd', strtotime($endBase . ' +1 day'));
    $title = str_replace(["\r", "\n", ','], ['', ' ', '\\,'], loc($row, 'title'));
    $loc = str_replace(["\r", "\n", ','], ['', ' ', '\\,'], (string) $row['location']);
    $uid = 'ataa-' . $row['id'] . '-' . $user['id'] . '@ataa-hail';
    echo "BEGIN:VEVENT\r\n";
    echo "UID:{$uid}\r\n";
    echo "DTSTAMP:" . gmdate('Ymd\THis\Z') . "\r\n";
    echo "DTSTART;VALUE=DATE:{$start}\r\n";
    echo "DTEND;VALUE=DATE:{$end}\r\n";
    echo "SUMMARY:{$title}\r\n";
    echo "LOCATION:{$loc}\r\n";
    echo "END:VEVENT\r\n";
}
echo "END:VCALENDAR\r\n";
exit;
