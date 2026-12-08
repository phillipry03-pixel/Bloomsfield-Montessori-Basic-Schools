<?php
declare(strict_types=1);
function page_start(string $title, array $user = []): void {
    $app = e(app_config('app_name', 'Bloomsfield School'));
    $flash = get_flash();
    $role = $user['role'] ?? '';
    $nav = [
        'admin' => [['Dashboard','index.php'],['Students','students.php'],['Staff','staff.php'],['Classes','classes.php'],['Subjects','subjects.php'],['Attendance','attendance.php'],['Results','results.php'],['Assignments','assignments.php'],['Fees','fees.php'],['Announcements','announcements.php'],['Users','users.php']],
        'teacher' => [['Dashboard','index.php'],['Attendance','attendance.php'],['Results','results.php'],['Assignments','assignments.php'],['Announcements','announcements.php']],
        'parent' => [['Dashboard','index.php'],['Attendance','attendance.php'],['Results','results.php'],['Fees','fees.php'],['Announcements','announcements.php']],
        'student' => [['Dashboard','index.php'],['Attendance','attendance.php'],['Results','results.php'],['Assignments','assignments.php'],['Announcements','announcements.php']],
    ][$role] ?? [];
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . e($title) . ' · ' . $app . '</title><link rel="stylesheet" href="assets/portal.css"></head><body>';
    echo '<header class="top"><a class="brand" href="index.php"><span class="brand-icon">B✿</span><span><b>BLOOMSFIELD</b><small>MONTESSORI BASIC SCHOOLS</small></span></a><div class="top-right"><span>' . e($user['full_name'] ?? '') . ' · ' . ucfirst(e($role)) . '</span><form method="post" action="logout.php">' . csrf_field() . '<button class="logout">Sign out</button></form></div></header>';
    echo '<div class="shell"><aside class="sidebar"><div class="side-label">SCHOOL PORTAL</div>';
    foreach ($nav as [$label,$href]) {
        $active = basename($_SERVER['PHP_SELF']) === $href ? ' active' : '';
        echo '<a class="side-link' . $active . '" href="' . e($href) . '">' . e($label) . '</a>';
    }
    echo '</aside><main class="main"><div class="page-heading"><div><p class="eyebrow">BLOOMSFIELD MONTESSORI</p><h1>' . e($title) . '</h1></div></div>';
    if ($flash) echo '<div class="alert ' . e($flash['type']) . '">' . e($flash['message']) . '</div>';
}
function page_end(): void {
    echo '</main></div><footer class="portal-footer">© ' . date('Y') . ' Bloomsfield Montessori Basic Schools · School management portal</footer><script src="assets/portal.js"></script></body></html>';
}
function table_empty(string $message): void {
    echo '<tr><td colspan="20" class="empty">' . e($message) . '</td></tr>';
}
