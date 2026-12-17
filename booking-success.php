<?php
require_once __DIR__.'/config.php';
$data=$_SESSION['booking_confirmation']??null;
if(!$data)redirect('index.php');
unset($_SESSION['booking_confirmation']);
$pdo=db();$stmt=$pdo->prepare("SELECT pd.presentation_date,ts.start_time,ts.end_time FROM time_slots ts JOIN presentation_dates pd ON pd.id=ts.presentation_date_id WHERE ts.id=?");$stmt->execute([$data['slot_id']]);$slot=$stmt->fetch();
$pageTitle='Booking confirmed';require __DIR__.'/includes/header.php';
?>
<main class="container"><div class="form-card" style="text-align:center;max-width:600px"><div style="font-size:48px;color:var(--green)"><i class="fa-regular fa-circle-check"></i></div><h1 style="font:800 25px Manrope">Booking confirmed!</h1><p>Your group presentation slot has been successfully reserved.</p><div class="admin-card" style="text-align:left"><p><strong>Booking reference:</strong> <?= e($data['reference']) ?></p><p><strong>Group:</strong> <?= e($data['group']) ?></p><p><strong>Project:</strong> <?= e($data['project']) ?></p><p><strong>Date:</strong> <?= e(date('l, d F Y',strtotime($slot['presentation_date']))) ?></p><p><strong>Time:</strong> <?= e(format_time($slot['start_time']).' – '.format_time($slot['end_time'])) ?></p></div><a class="btn-primary" href="<?= e(url('index.php')) ?>">Return to schedule</a></div></main>
<?php require __DIR__.'/includes/footer.php'; ?>
