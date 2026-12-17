<?php
require_once __DIR__.'/../config.php';require_admin();$pdo=db();$adminPageTitle='Manage dates & slots';$active='dates';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$date=$_POST['presentation_date']??'';$start=$_POST['start_time']??'';$end=$_POST['end_time']??'';$duration=(int)($_POST['duration']??30);
 $startObj=DateTime::createFromFormat('H:i',$start);$endObj=DateTime::createFromFormat('H:i',$end);
 if(!$date||!$startObj||!$endObj||$endObj<=$startObj||!in_array($duration,[15,20,30,45,60],true)){flash('error','Please enter a valid date, time range and slot duration.');redirect('admin/manage-dates.php');}
 try{$pdo->beginTransaction();$stmt=$pdo->prepare("INSERT INTO presentation_dates (presentation_date,is_published,created_at) VALUES (?,1,NOW()) ON DUPLICATE KEY UPDATE is_published=1");$stmt->execute([$date]);$q=$pdo->prepare("SELECT id FROM presentation_dates WHERE presentation_date=?");$q->execute([$date]);$dateId=(int)$q->fetchColumn();
 $slot=$pdo->prepare("INSERT IGNORE INTO time_slots (presentation_date_id,start_time,end_time,status) VALUES (?,?,?,'available')");
 $cursor=clone $startObj;while($cursor<$endObj){$next=clone $cursor;$next->modify("+$duration minutes");if($next>$endObj)break;$slot->execute([$dateId,$cursor->format('H:i:s'),$next->format('H:i:s')]);$cursor=$next;}
 $pdo->commit();flash('success','Presentation date saved and time slots generated. Existing bookings were preserved.');
 }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();flash('error','Could not create schedule: '.$e->getMessage());}
 redirect('admin/manage-dates.php');
}
$dates=$pdo->query("SELECT pd.id,pd.presentation_date,pd.is_published,COUNT(ts.id) AS slot_count,SUM(ts.status='unavailable') AS unavailable_count FROM presentation_dates pd LEFT JOIN time_slots ts ON ts.presentation_date_id=pd.id GROUP BY pd.id ORDER BY pd.presentation_date DESC")->fetchAll();
require __DIR__.'/../includes/header.php';require __DIR__.'/_layout.php';
?>
<div class="admin-content"><div class="admin-heading"><div><h1>Manage presentation dates</h1><p>Create a date and automatically generate consecutive presentation slots.</p></div></div>
<div class="admin-card"><h3>Create schedule</h3><form method="post" class="admin-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="field"><label>Presentation date</label><input type="date" name="presentation_date" min="<?= e(date('Y-m-d')) ?>" required></div><div class="field"><label>Slot duration</label><select name="duration"><option value="30">30 minutes</option><option value="15">15 minutes</option><option value="20">20 minutes</option><option value="45">45 minutes</option><option value="60">60 minutes</option></select></div><div class="field"><label>Starting time</label><input type="time" name="start_time" value="08:00" required></div><div class="field"><label>Ending time</label><input type="time" name="end_time" value="17:00" required></div><div class="field full"><span class="hint">Example: 08:00 to 17:00 with 30-minute duration generates 18 consecutive slots. Existing slots are not duplicated or overwritten.</span><button class="btn-primary">Save date & generate slots</button></div></form></div>
<div class="admin-card"><h3>Configured presentation dates</h3><table class="data-table"><thead><tr><th>Date</th><th>Slots</th><th>Unavailable</th><th>Status</th><th></th></tr></thead><tbody><?php foreach($dates as $d):?><tr><td><?= e(date('d M Y',strtotime($d['presentation_date']))) ?></td><td><?= (int)$d['slot_count'] ?></td><td><?= (int)$d['unavailable_count'] ?></td><td><span class="pill available">Published</span></td><td><a href="<?= e(url('admin/calendar.php?date='.$d['presentation_date'])) ?>">Manage slots</a></td></tr><?php endforeach;?><?php if(!$dates):?><tr><td colspan="5">No presentation dates configured.</td></tr><?php endif;?></tbody></table></div></div>
<?php require __DIR__.'/_footer.php'; ?>
