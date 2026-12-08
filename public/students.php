<?php
require_once __DIR__ . '/../config/bootstrap.php';
$user=require_role(['admin']);
require_once __DIR__ . '/../app/layout.php';
if (is_post()) {
    verify_csrf();
    $action=post('action');
    if ($action==='save') {
        $name=trim((string)post('full_name')); $admission=trim((string)post('admission_no'));
        if ($name && $admission) {
            $stmt=$pdo->prepare('INSERT INTO students (admission_no,full_name,gender,date_of_birth,class_id,parent_user_id,user_id,status) VALUES (?,?,?,?,?,?,?,?)');
            $stmt->execute([$admission,$name,post('gender') ?: null,post('date_of_birth') ?: null,(int)post('class_id') ?: null,(int)post('parent_user_id') ?: null,(int)post('user_id') ?: null,post('status','active')]);
            flash('success','Student record added.');
        } else flash('error','Name and admission number are required.');
    } elseif ($action==='delete') { $pdo->prepare('DELETE FROM students WHERE id=?')->execute([(int)post('id')]); flash('success','Student record deleted.'); }
    redirect('students.php');
}
$students=$pdo->query('SELECT s.*,c.name class_name FROM students s LEFT JOIN classes c ON c.id=s.class_id ORDER BY s.id DESC')->fetchAll();
$classes=$pdo->query('SELECT id,name FROM classes ORDER BY name')->fetchAll();
$parents=$pdo->query("SELECT id,full_name FROM users WHERE role='parent' AND is_active=1 ORDER BY full_name")->fetchAll();
$studentUsers=$pdo->query("SELECT id,full_name FROM users WHERE role='student' AND is_active=1 ORDER BY full_name")->fetchAll();
page_start('Students',$user);
echo '<div class="grid-two"><section class="panel"><h2>Add student</h2><form method="post" class="stack">'.csrf_field().'<input type="hidden" name="action" value="save"><label>Full name<input name="full_name" required></label><label>Admission number<input name="admission_no" required></label><div class="form-row"><label>Gender<select name="gender"><option value="">Select</option><option>Female</option><option>Male</option><option>Other</option></select></label><label>Date of birth<input type="date" name="date_of_birth"></label></div><label>Class<select name="class_id"><option value="">Unassigned</option>';
foreach($classes as $c) echo '<option value="'.$c['id'].'">'.e($c['name']).'</option>';
echo '</select></label><label>Parent account<select name="parent_user_id"><option value="">Not linked</option>';
foreach($parents as $p) echo '<option value="'.$p['id'].'">'.e($p['full_name']).'</option>';
echo '</select></label><label>Student login account<select name="user_id"><option value="">Not linked</option>';
foreach($studentUsers as $su) echo '<option value="'.$su['id'].'">'.e($su['full_name']).'</option>';
echo '</select></label><label>Status<select name="status"><option value="active">Active</option><option value="inactive">Inactive</option><option value="graduated">Graduated</option></select></label><button class="btn">Save student</button></form></section><section class="panel"><h2>Student records</h2><div class="table-wrap"><table><thead><tr><th>Admission no.</th><th>Name</th><th>Class</th><th>Status</th><th></th></tr></thead><tbody>';
foreach($students as $s){echo '<tr><td>'.e($s['admission_no']).'</td><td>'.e($s['full_name']).'</td><td>'.e($s['class_name']??'—').'</td><td>'.e($s['status']).'</td><td><form method="post" onsubmit="return confirm(\'Delete this student?\')">'.csrf_field().'<input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="'.$s['id'].'"><button class="link-danger">Delete</button></form></td></tr>';}
if(!$students)table_empty('No student records yet.');
echo '</tbody></table></div></section></div>';
page_end();
