<?php
require_once __DIR__ . '/../config/bootstrap.php';$user=require_role(['admin','parent']);require_once __DIR__ . '/../app/layout.php';
if(is_post()){require_role(['admin']);verify_csrf();$action=post('action','invoice');
if($action==='payment'){
 $invoiceId=(int)post('invoice_id');$amount=(float)post('amount');$method=trim((string)post('payment_method'));
 if($invoiceId>0&&$amount>0&&$method!==''){
  $pdo->beginTransaction();
  try{$q=$pdo->prepare('SELECT * FROM fee_invoices WHERE id=? FOR UPDATE');$q->execute([$invoiceId]);$inv=$q->fetch();
   if(!$inv||$inv['status']==='cancelled'||$amount>((float)$inv['amount_due']-(float)$inv['amount_paid']))throw new RuntimeException('Invoice not found or amount exceeds balance.');
   $q=$pdo->prepare('INSERT INTO fee_payments(invoice_id,amount,payment_method,reference_no,received_by,paid_at,notes) VALUES(?,?,?,?,?,NOW(),?)');
   $q->execute([$invoiceId,$amount,$method,post('reference_no')?:null,$user['id'],post('notes')?:null]);
   $paid=(float)$inv['amount_paid']+$amount;$status=$paid>=(float)$inv['amount_due']?'paid':'partial';
   $q=$pdo->prepare('UPDATE fee_invoices SET amount_paid=?,status=? WHERE id=?');$q->execute([$paid,$status,$invoiceId]);
   $pdo->commit();flash('success','Payment recorded.');
  }catch(Throwable $e){$pdo->rollBack();flash('error',$e->getMessage());}
 }else flash('error','Enter a valid invoice, amount and payment method.');
}else{$student=(int)post('student_id');$due=(float)post('amount_due');if($student&&$due>0){$s=$pdo->prepare('INSERT INTO fee_invoices(student_id,description,term,academic_year,amount_due,due_date) VALUES(?,?,?,?,?,?)');$s->execute([$student,post('description'),post('term'),post('academic_year'),$due,post('due_date')?:null]);flash('success','Fee invoice created.');}else flash('error','Check the invoice details.');}
redirect('fees.php');}
if($user['role']==='admin'){$students=$pdo->query("SELECT id,full_name,admission_no FROM students WHERE status='active' ORDER BY full_name")->fetchAll();$rows=$pdo->query('SELECT f.*,s.full_name,s.admission_no FROM fee_invoices f JOIN students s ON s.id=f.student_id ORDER BY f.id DESC')->fetchAll();}
else {$sid=student_scope($pdo,$user);$students=[];$q=$pdo->prepare('SELECT f.*,s.full_name,s.admission_no FROM fee_invoices f JOIN students s ON s.id=f.student_id WHERE f.student_id=? ORDER BY f.id DESC');$q->execute([$sid]);$rows=$q->fetchAll();}
page_start('School fees',$user);
if($user['role']==='admin'){echo '<section class="panel"><h2>Create fee invoice</h2><form method="post" class="form-grid">'.csrf_field().'<input type="hidden" name="action" value="invoice"><label>Student<select name="student_id" required><option value="">Select student</option>';foreach($students as $s)echo '<option value="'.$s['id'].'">'.e($s['admission_no'].' — '.$s['full_name']).'</option>';echo '</select></label><label>Description<input name="description" placeholder="Tuition fee" required></label><label>Term<input name="term" required></label><label>Academic year<input name="academic_year" placeholder="2026/2027" required></label><label>Amount due (₦)<input type="number" min="0.01" step="0.01" name="amount_due" required></label><label>Due date<input type="date" name="due_date"></label><button class="btn">Create invoice</button></form><p class="hint">This module records invoices only. Payment gateway integration is not configured.</p></section>';}
if($user['role']==='admin'){echo '<section class="panel"><h2>Record a payment</h2><form method="post" class="form-grid">'.csrf_field().'<input type="hidden" name="action" value="payment"><label>Invoice<select name="invoice_id" required><option value="">Select invoice</option>';
foreach($rows as $inv){$balance=(float)$inv['amount_due']-(float)$inv['amount_paid'];if($balance>0&&$inv['status']!=='cancelled')echo '<option value="'.$inv['id'].'">#'.$inv['id'].' — '.e($inv['full_name']).' — '.money($balance).' balance</option>';}
echo '</select></label><label>Amount received (₦)<input type="number" name="amount" min="0.01" step="0.01" required></label><label>Payment method<input name="payment_method" placeholder="Cash / Bank transfer" required></label><label>Reference number<input name="reference_no"></label><label>Notes<input name="notes"></label><button class="btn">Record payment</button></form></section>';}
echo '<section class="panel"><h2>Invoices and balances</h2><div class="table-wrap"><table><thead><tr><th>Student</th><th>Description</th><th>Term</th><th>Amount due</th><th>Paid</th><th>Balance</th><th>Status</th></tr></thead><tbody>';foreach($rows as $r)echo '<tr><td>'.e($r['full_name']).'</td><td>'.e($r['description']).'</td><td>'.e($r['term']).'</td><td>'.money($r['amount_due']).'</td><td>'.money($r['amount_paid']).'</td><td>'.money((float)$r['amount_due']-(float)$r['amount_paid']).'</td><td>'.e($r['status']).'</td></tr>';if(!$rows)table_empty('No invoices found.');echo '</tbody></table></div></section>';page_end();
