<?php
require_once __DIR__ . '/config.php';
$pdo = db();
$slotId = filter_input(INPUT_GET, 'slot', FILTER_VALIDATE_INT);
if (!$slotId) { flash('error','Please select a valid available time slot.'); redirect('index.php'); }
$stmt=$pdo->prepare("SELECT ts.*,pd.presentation_date FROM time_slots ts JOIN presentation_dates pd ON pd.id=ts.presentation_date_id WHERE ts.id=? AND pd.is_published=1");
$stmt->execute([$slotId]); $slot=$stmt->fetch();
if(!$slot || $slot['status']!=='available' || active_booking_for_slot($pdo,$slotId)){flash('error','This time slot is no longer available. Please choose another slot.');redirect('index.php');}
$pageTitle='Complete your group booking';
require __DIR__.'/includes/header.php';
?>
<main class="container"><div class="form-card">
<div class="eyebrow" style="color:var(--maroon)">Group project presentation</div><h1 style="font:800 25px Manrope;margin:8px 0">Complete your booking</h1>
<p class="hint">Selected slot: <strong><?= e(date('l, d F Y',strtotime($slot['presentation_date']))) ?> · <?= e(format_time($slot['start_time']).' – '.format_time($slot['end_time'])) ?></strong></p>
<form action="actions/save-booking.php" method="post" enctype="multipart/form-data">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="slot_id" value="<?= (int)$slotId ?>">
<div class="form-grid">
<div class="field"><label>Group number *</label><input name="group_number" required maxlength="30" placeholder="e.g. 01"></div>
<div class="field"><label>Group project name *</label><input name="project_name" required maxlength="180" placeholder="Enter project title"></div>
<div class="field full"><label>Group members and university IDs *</label><div id="members"><div class="member-row"><input name="member_name[]" required maxlength="120" placeholder="Member name"><input name="university_id[]" required maxlength="40" placeholder="University ID"><button type="button" class="add-member" onclick="this.parentElement.remove()">Remove</button></div></div><button type="button" class="add-member" onclick="addMemberRow()">+ Add another member</button></div>
<div class="field full"><label>Project folder (ZIP file) *</label><input type="file" name="project_zip" accept=".zip,application/zip" required><span class="hint">ZIP files only. Maximum upload size: 100 MB. Keep a copy of your project file.</span></div>
</div>
<button class="submit" type="submit">Confirm presentation booking <i class="fa-solid fa-arrow-right"></i></button>
</form></div></main>
<?php require __DIR__.'/includes/footer.php'; ?>
