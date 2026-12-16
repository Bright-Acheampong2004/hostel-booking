<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: payments.php'); exit; }
verify_csrf();

$id = (int)($_POST['payment_id'] ?? 0);
$action = $_POST['action'] ?? '';
if (!$id || !in_array($action, ['paid', 'failed'], true)) { header('Location: payments.php'); exit; }

$status = $action === 'paid' ? 'paid' : 'failed';
$q = $pdo->prepare("UPDATE payments SET status = ?, paid_at = NOW() WHERE payment_id = ? AND status = 'pending'");
$q->execute([$status, $id]);

header('Location: payments.php?updated=1');
exit;