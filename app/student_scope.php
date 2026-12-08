<?php
declare(strict_types=1);
function student_scope(PDO $pdo, array $user): int {
    if ($user['role'] === 'student') {
        $s=$pdo->prepare('SELECT id FROM students WHERE user_id=? LIMIT 1');$s->execute([$user['id']]);return (int)($s->fetchColumn() ?: 0);
    }
    if ($user['role'] === 'parent') {
        $s=$pdo->prepare('SELECT id FROM students WHERE parent_user_id=? ORDER BY id LIMIT 1');$s->execute([$user['id']]);return (int)($s->fetchColumn() ?: 0);
    }
    return (int)($user['linked_student_id'] ?? 0);
}
