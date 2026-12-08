<?php
require_once __DIR__ . '/../config/bootstrap.php';
$user=require_role(['admin']);
require_once __DIR__ . '/../app/layout.php';
if(is_post()){verify_csrf();$name=trim((string)post('full_name'));$email=strtolower(trim((string)post('email')));$password=(string)post('password');if($name&&filter_var($email,FILTER_VALIDATE_EMAIL)&&strlen($password)>=10){try{$s=$pdo->prepare("INSERT INTO users(full_name,email,password_hash,role,is_active) VALUES(?,?,?,'teacher',1)");$s->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);flash('success','Teacher account created.');}catch(PDOException $e){flash('error','Could not create account. The email may already exist.');}}else flash('error','Enter a name, valid email and password of at least 10 characters.');redirect('staff.php');}
$rows=$pdo->query("SELECT id,full_name,email,is_active,created_at FROM users WHERE role='teacher' ORDER BY full_name")->fetchAll();
page_start('Staff',$user);
echo '<div class="grid-two"><section class="panel"><h2>Create teacher account</h2><form method="post" class="stack">'.csrf_field().'<label>Full name<input name="full_name" required></label><label>Email<input type="email" name="email" required></label><label>Temporary password<input type="password" name="password" minlength="10" required></label><button class="btn">Create account</button><p class="hint">Share the temporary password securely and ask the teacher to change it after first sign-in.</p></form></section><section class="panel"><h2>Teachers</h2><div class="table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Status</th></tr></thead><tbody>';
foreach($rows as $r)echo '<tr><td>'.e($r['full_name']).'</td><td>'.e($r['email']).'</td><td>'.((int)$r['is_active']?'Active':'Inactive').'</td></tr>';
if(!$rows)table_empty('No teacher accounts yet.');echo '</tbody></table></div></section></div>';page_end();
