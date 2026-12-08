<?php
require_once __DIR__ . '/../config/bootstrap.php';
$user = require_login();
require_once __DIR__ . '/../app/layout.php';
page_start('Dashboard', $user);
$role = $user['role'];
if ($role === 'admin') {
    $stats = [
        'Students' => (int)$pdo->query("SELECT COUNT(*) FROM students WHERE status='active'")->fetchColumn(),
        'Staff' => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='teacher' AND is_active=1")->fetchColumn(),
        'Classes' => (int)$pdo->query("SELECT COUNT(*) FROM classes")->fetchColumn(),
        'Unpaid fee balance' => (float)$pdo->query("SELECT COALESCE(SUM(amount_due-amount_paid),0) FROM fee_invoices WHERE status <> 'cancelled'")->fetchColumn(),
    ];
} else {
    $studentId = $role === 'student' ? (int)($pdo->query('SELECT id FROM students WHERE user_id='.(int)$user['id'])->fetchColumn() ?: 0) : (int)($user['linked_student_id'] ?? 0);
    if ($role === 'parent' && !$studentId) {
        $q = $pdo->prepare('SELECT id FROM students WHERE parent_user_id=? LIMIT 1'); $q->execute([$user['id']]); $studentId=(int)($q->fetchColumn() ?: 0);
    }
    $stats = ['My student record' => $studentId ? 1 : 0];
    if ($studentId) {
        $q=$pdo->prepare('SELECT COUNT(*) FROM attendance WHERE student_id=? AND status="present"');$q->execute([$studentId]);$stats['Present days']=(int)$q->fetchColumn();
        $q=$pdo->prepare('SELECT COUNT(*) FROM results WHERE student_id=?');$q->execute([$studentId]);$stats['Published results']=(int)$q->fetchColumn();
        $q=$pdo->prepare('SELECT COALESCE(SUM(amount_due-amount_paid),0) FROM fee_invoices WHERE student_id=? AND status <> "cancelled"');$q->execute([$studentId]);$stats['Fee balance']=(float)$q->fetchColumn();
    }
}
echo '<div class="stats">';
foreach ($stats as $label=>$value) echo '<div class="stat"><span>'.e($label).'</span><strong>'.(str_contains(strtolower($label),'balance')?money($value):number_format((float)$value)).'</strong></div>';
echo '</div><section class="panel"><h2>Welcome, '.e($user['full_name']).'</h2><p class="muted">Use the menu to manage school activities and view your records. Access is controlled by your account role.</p>';
if ($role==='admin') echo '<p class="muted">Start by adding classes, subjects, students and staff. Create individual accounts from the Users section.</p>';
echo '</section>';
page_end();
