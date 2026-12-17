<?php
require_once __DIR__.'/../config.php';require_admin();$pdo=db();$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);$st=$pdo->prepare("SELECT b.*,ts.start_time,ts.end_time,pd.presentation_date FROM bookings b JOIN time_slots ts ON ts.id=b.slot_id JOIN presentation_dates pd ON pd.id=ts.presentation_date_id WHERE b.id=?");$st->execute([$id]);$b=$st->fetch();if(!$b){flash('error','Booking not found.');redirect('admin/bookings.php');}
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$pdo->beginTransaction();$pdo->prepare("UPDATE bookings SET status='cancelled' WHERE id=?")->execute([$id]);$pdo->prepare("UPDATE time_slots SET status='available' WHERE id=?")->execute([$b['slot_id']]);$pdo->commit();flash('success','Booking cancelled and slot released.');redirect('admin/booking-details.php?id='.$id);}
$slotSequence=get_adjacent_slots($pdo,(int)$b['slot_id']);
$members=$pdo->prepare('SELECT member_name,university_id FROM group_members WHERE booking_id=? ORDER BY id');$members->execute([$id]);$members=$members->fetchAll();$adminPageTitle='Booking details';$active='bookings';require __DIR__.'/../includes/header.php';require __DIR__.'/_layout.php';
?>
<div class="admin-content"><div class="admin-heading"><div><h1>Group <?= e($b['group_number']) ?></h1><p>Booking reference: <?= e($b['booking_reference']) ?></p></div><a class="btn-secondary" href="<?= e(url('admin/bookings.php')) ?>">Back to bookings</a></div>
<div class="admin-card">
<h3>Presentation sequence</h3>
<p style="font-size:11px;color:var(--muted)">Groups scheduled immediately before and after this group's presentation.</p>
<div class="slot-sequence"><div class="sequence-grid">
<?php foreach(['previous'=>'Previous slot','current'=>"This group's slot",'next'=>'Next slot'] as $key=>$label):$seq=$slotSequence[$key];?>
<article class="sequence-card <?= $key==='current'?'sequence-current':'' ?>"><small><?= e($label) ?></small>
<?php if($seq):?><b><?= e(format_time($seq['start_time']).' – '.format_time($seq['end_time'])) ?></b>
<span><?= !empty($seq['booking_id'])?'Group '.e($seq['group_number']):(($seq['status']==='unavailable')?'Unavailable':'Not booked') ?></span>
<?php if(!empty($seq['project_name'])):?><em><?= e($seq['project_name']) ?></em><?php endif;?>
<?php if(!empty($seq['booking_id'])&&(int)$seq['booking_id']!==(int)$id):?><a href="<?= e(url('admin/booking-details.php?id='.(int)$seq['booking_id'])) ?>">Open group</a><?php endif;?>
<?php else:?><b>—</b><span>No adjacent slot</span><?php endif;?></article>
<?php endforeach;?>
</div></div></div>
<div class="admin-grid"><div class="admin-card"><h3>Presentation details</h3><p><strong>Project:</strong> <?= e($b['project_name']) ?></p><p><strong>Date:</strong> <?= e(date('l, d F Y',strtotime($b['presentation_date']))) ?></p><p><strong>Time:</strong> <?= e(format_time($b['start_time']).' – '.format_time($b['end_time'])) ?></p><p><strong>Booking reference:</strong> <?= e($b['booking_reference']) ?></p><h3>Group members</h3><table class="data-table"><thead><tr><th>Name</th><th>University ID</th></tr></thead><tbody><?php foreach($members as $m):?><tr><td><?= e($m['member_name']) ?></td><td><?= e($m['university_id']) ?></td></tr><?php endforeach;?></tbody></table></div>
<div class="admin-card"><h3>Submitted project</h3><p><strong>File:</strong> <?= e($b['original_file_name']) ?></p><p><strong>Size:</strong> <?= number_format($b['file_size']/1024/1024,2) ?> MB</p><p><strong>Uploaded:</strong> <?= e($b['created_at']) ?></p><a class="btn-primary" href="<?= e(url('admin/project-download.php?id='.(int)$b['id'])) ?>"><i class="fa-solid fa-download"></i> Download ZIP</a><hr style="border:0;border-top:1px solid var(--line);margin:20px 0"><form method="post" onsubmit="return confirm('Cancel this booking and release the slot?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><button class="btn-secondary">Cancel booking & release slot</button></form></div></div></div>
<?php require __DIR__.'/_footer.php'; ?>
