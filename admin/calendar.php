<?php
require_once __DIR__.'/../config.php';require_admin();$pdo=db();$adminPageTitle='Presentation calendar';$active='calendar';
$dates=$pdo->query("SELECT pd.presentation_date,COUNT(ts.id) slot_count,SUM(ts.status='unavailable') unavailable_count,COUNT(b.id) booking_count FROM presentation_dates pd LEFT JOIN time_slots ts ON ts.presentation_date_id=pd.id LEFT JOIN bookings b ON b.slot_id=ts.id AND b.status='confirmed' WHERE pd.is_published=1 GROUP BY pd.id")->fetchAll();
$selected=$_GET['date']??($dates[0]['presentation_date']??date('Y-m-d'));$slots=get_day_slots($pdo,$selected);$selectedSlotId=filter_input(INPUT_GET,'slot',FILTER_VALIDATE_INT)?:0;$slotSequence=$selectedSlotId?get_adjacent_slots($pdo,$selectedSlotId):['previous'=>null,'current'=>null,'next'=>null];if(!empty($slotSequence['current'])&&$slotSequence['current']['presentation_date']!==$selected){$slotSequence=['previous'=>null,'current'=>null,'next'=>null];}
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$slotId=(int)($_POST['slot_id']??0);$status=$_POST['status']??'';if(in_array($status,['available','unavailable'],true)){
 $stmt=$pdo->prepare("SELECT id FROM bookings WHERE slot_id=? AND status='confirmed'");$stmt->execute([$slotId]);if($stmt->fetch()){flash('error','A booked slot cannot be marked unavailable. Cancel the booking first.');}else{$up=$pdo->prepare("UPDATE time_slots SET status=? WHERE id=?");$up->execute([$status,$slotId]);flash('success','Time slot status updated.');}
}redirect('admin/calendar.php?date='.urlencode($selected));}
$map=[];foreach($dates as $d)$map[$d['presentation_date']]=$d;
require __DIR__.'/../includes/header.php';require __DIR__.'/_layout.php';
?>
<div class="admin-content"><div class="admin-heading"><div><h1>Presentation calendar</h1><p>Select a date to inspect its booked, available and unavailable slots.</p></div><a class="btn-primary" href="<?= e(url('admin/manage-dates.php')) ?>">Manage dates</a></div>
<div class="admin-card"><div class="calendar-wrap"><div class="calendar-box"><div class="calendar-head"><button class="month-btn" id="calPrev"><i class="fa-solid fa-chevron-left"></i></button><strong id="adminMonth"></strong><button class="month-btn" id="calNext"><i class="fa-solid fa-chevron-right"></i></button></div><div class="calendar-grid" id="adminCalendar"></div></div><div class="date-summary"><span class="summary-label">Selected date</span><h4><?= e(date('l, d F Y',strtotime($selected))) ?></h4><p><?= count($slots) ?> time slots. Choose any slot below to inspect booking details or change its availability.</p></div></div></div>
<?php if (!empty($slotSequence['current'])): ?>
<div class="admin-card">
  <h3>Selected slot and neighbouring groups</h3>
  <p style="font-size:11px;color:var(--muted)">The immediately preceding and following time slots on <?= e(date('d F Y',strtotime($selected))) ?>.</p>
  <div class="slot-sequence">
    <div class="sequence-grid">
      <?php foreach (['previous'=>'Previous slot','current'=>'Selected slot','next'=>'Next slot'] as $key=>$label): $seq=$slotSequence[$key]; ?>
      <article class="sequence-card <?= $key==='current'?'sequence-current':'' ?>">
        <small><?= e($label) ?></small>
        <?php if($seq): ?>
          <b><?= e(format_time($seq['start_time']).' – '.format_time($seq['end_time'])) ?></b>
          <span><?= !empty($seq['booking_id'])?'Group '.e($seq['group_number']):(($seq['status']==='unavailable')?'Unavailable':'Not booked') ?></span>
          <?php if(!empty($seq['project_name'])): ?><em><?= e($seq['project_name']) ?></em><?php endif; ?>
          <?php if(!empty($seq['booking_id'])): ?><a href="<?= e(url('admin/booking-details.php?id='.(int)$seq['booking_id'])) ?>">View group details</a><?php endif; ?>
        <?php else: ?><b>—</b><span>No adjacent slot</span><?php endif; ?>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php endif; ?>
<div class="admin-card"><h3>Time slots · <?= e(date('d M Y',strtotime($selected))) ?></h3><table class="data-table"><thead><tr><th>Time</th><th>Group</th><th>Project</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php foreach($slots as $s):$status=!empty($s['booking_id'])?'booked':$s['status'];?><tr><td><?= e(format_time($s['start_time']).' – '.format_time($s['end_time'])) ?></td><td><?= !empty($s['booking_id'])?'Group '.e($s['group_number']):'—' ?></td><td><?= e($s['project_name']??'—') ?></td><td><span class="pill <?= e($status) ?>"><?= e(status_label($status)) ?></span></td><td><a href="<?= e(url('admin/calendar.php?date='.urlencode($selected).'&slot='.(int)$s['id'])) ?>">View sequence</a><?php if(!empty($s['booking_id'])):?> · <a href="<?= e(url('admin/booking-details.php?id='.(int)$s['booking_id'])) ?>">View group</a><?php else:?> · <form method="post" style="display:inline-flex;gap:5px"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="slot_id" value="<?= (int)$s['id'] ?>"><input type="hidden" name="status" value="<?= $status==='unavailable'?'available':'unavailable' ?>"><button class="btn-secondary"><?= $status==='unavailable'?'Make available':'Mark unavailable' ?></button></form><?php endif;?></td></tr><?php endforeach;?>
<?php if(!$slots):?><tr><td colspan="5">No slots configured for this date.</td></tr><?php endif;?></tbody></table></div></div>
<script>
const adminDates=<?= json_encode(array_keys($map),JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT) ?>;let month=new Date(<?= json_encode($selected) ?>+'T00:00:00');const picked=<?= json_encode($selected) ?>;
function drawAdminCalendar(){let g=document.getElementById('adminCalendar');g.innerHTML='';document.getElementById('adminMonth').textContent=month.toLocaleDateString('en-GB',{month:'long',year:'numeric'});['Su','Mo','Tu','We','Th','Fr','Sa'].forEach(x=>{let d=document.createElement('div');d.className='calendar-weekday';d.textContent=x;g.appendChild(d)});let first=new Date(month.getFullYear(),month.getMonth(),1).getDay(),days=new Date(month.getFullYear(),month.getMonth()+1,0).getDate();for(let i=0;i<first;i++)g.appendChild(document.createElement('div'));for(let n=1;n<=days;n++){let key=month.getFullYear()+'-'+String(month.getMonth()+1).padStart(2,'0')+'-'+String(n).padStart(2,'0'),b=document.createElement('button');b.type='button';b.className='calendar-day'+(adminDates.includes(key)?' has-slots':'')+(key===picked?' selected':'');b.textContent=n;b.onclick=()=>location.href='?date='+key;g.appendChild(b)}}
document.getElementById('calPrev').onclick=()=>{month.setMonth(month.getMonth()-1);drawAdminCalendar()};document.getElementById('calNext').onclick=()=>{month.setMonth(month.getMonth()+1);drawAdminCalendar()};drawAdminCalendar();
</script>
<?php require __DIR__.'/_footer.php'; ?>
