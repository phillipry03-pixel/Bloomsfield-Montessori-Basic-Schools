<?php
/*
 * Payment recording endpoint is intentionally not exposed as a general form yet.
 * It should be added behind admin-only authentication and a receipt workflow.
 * This file documents the intended atomic update logic for a future payment UI.
 */
require_once __DIR__ . '/../config/bootstrap.php';
require_role(['admin']);
if (!is_post()) { http_response_code(405); exit('POST only'); }
verify_csrf();
$invoiceId = (int)post('invoice_id');
$amount = (float)post('amount');
$method = trim((string)post('payment_method'));
if ($invoiceId < 1 || $amount <= 0 || $method === '') { http_response_code(422); exit('Invalid payment details.'); }
$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare('SELECT * FROM fee_invoices WHERE id=? FOR UPDATE');
    $stmt->execute([$invoiceId]);
    $invoice = $stmt->fetch();
    if (!$invoice || $invoice['status'] === 'cancelled' || $amount > ((float)$invoice['amount_due'] - (float)$invoice['amount_paid'])) {
        throw new RuntimeException('Invoice not found or payment exceeds the outstanding balance.');
    }
    $stmt = $pdo->prepare('INSERT INTO fee_payments(invoice_id,amount,payment_method,reference_no,received_by,paid_at,notes) VALUES(?,?,?,?,?,NOW(),?)');
    $stmt->execute([$invoiceId,$amount,$method,post('reference_no') ?: null,$user['id'],post('notes') ?: null]);
    $newPaid = (float)$invoice['amount_paid'] + $amount;
    $status = $newPaid >= (float)$invoice['amount_due'] ? 'paid' : 'partial';
    $stmt = $pdo->prepare('UPDATE fee_invoices SET amount_paid=?,status=? WHERE id=?');
    $stmt->execute([$newPaid,$status,$invoiceId]);
    $pdo->commit();
    flash('success','Payment recorded.');
} catch (Throwable $e) {
    $pdo->rollBack();
    flash('error',$e->getMessage());
}
redirect('fees.php');
