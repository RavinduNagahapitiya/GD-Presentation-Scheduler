<?php
require_once __DIR__ . '/config.php';
$pdo = db();
$pageTitle = 'Presentation booking';
$dates = $pdo->query("SELECT id, presentation_date FROM presentation_dates WHERE is_published = 1 ORDER BY presentation_date")->fetchAll();
$selectedDate = $_GET['date'] ?? ($dates[0]['presentation_date'] ?? sri_lanka_now()->format('Y-m-d'));
$validDates = array_column($dates, 'presentation_date');
if (!in_array($selectedDate, $validDates, true)) {
    $selectedDate = $validDates[0] ?? sri_lanka_now()->format('Y-m-d');
}
$slots = get_day_slots($pdo, $selectedDate);
$selectedSlotId = filter_input(INPUT_GET, 'slot', FILTER_VALIDATE_INT) ?: 0;
$slotSequence = $selectedSlotId ? get_adjacent_slots($pdo, $selectedSlotId) : ['previous'=>null,'current'=>null,'next'=>null];
if (!empty($slotSequence['current']) && $slotSequence['current']['presentation_date'] !== $selectedDate) {
    $slotSequence = ['previous'=>null,'current'=>null,'next'=>null];
}
$live = get_live_slots($pdo, sri_lanka_now()->format('Y-m-d'));
require __DIR__ . '/includes/header.php';
function live_title(?array $slot): string {
    if (!$slot) return 'No scheduled slot';
    if (($slot['status'] ?? '') === 'unavailable') return 'Unavailable';
    return !empty($slot['booking_id']) ? 'Group ' . $slot['group_number'] : 'Not booked';
}
?>
<section class="hero"><div class="hero-inner"><div class="eyebrow">Graphic Design · Internal Course</div><h1>Your presentation.<br>One slot. One smooth booking.</h1><p>Choose your group's presentation date and reserve an available time slot. Submit your group details and project ZIP file through one simple portal.</p><div class="hero-bottom"><a class="btn-gold" href="#schedule"><i class="fa-regular fa-calendar-check"></i> Explore available slots</a><span class="hero-note"><i class="fa-solid fa-shield-halved"></i> One booking per presentation slot</span></div></div></section>
<main class="container">
<?php
$glanceSlots = !empty($slotSequence['current']) ? $slotSequence : $live;
$glanceDate = !empty($slotSequence['current']) ? $selectedDate : sri_lanka_now()->format('Y-m-d');
$glanceHeading = !empty($slotSequence['current']) ? 'Selected presentation sequence' : 'Live presentation sequence';
?>
<div class="section-head">
  <div><h2>Presentation at a glance</h2><p><?= e($glanceHeading) ?> · Sri Lanka Standard Time.</p></div>
  <div class="date-pill"><i class="fa-regular fa-calendar"></i> <?= e(date('l, d F Y', strtotime($glanceDate))) ?><?= empty($slotSequence['current']) ? ' · ' . e(sri_lanka_now()->format('h:i A')) : '' ?></div>
</div>
<section class="live-grid">
<?php foreach (['previous'=>'Previous presentation','current'=>'Current presentation','next'=>'Next presentation'] as $key=>$label): $slot=$glanceSlots[$key] ?? null; ?>
<article class="live-card <?= $key==='current'?'current':'' ?>">
  <div class="live-label"><i class="fa-solid <?= $key==='previous'?'fa-clock-rotate-left':($key==='current'?'fa-circle-play':'fa-forward-step') ?>"></i> <?= e($label) ?></div>
  <h3><?= e(live_title($slot)) ?></h3>
  <p><?= $slot ? e(format_time($slot['start_time']).' – '.format_time($slot['end_time'])) : 'No scheduled slot' ?></p>
  <?php if ($slot && !empty($slot['project_name'])): ?><div class="live-foot"><?= e($slot['project_name']) ?></div>
  <?php else: ?><div class="live-foot"><?= $key==='current' ? (!empty($slotSequence['current']) ? 'Selected time slot' : 'Live schedule · Asia/Colombo') : ($key==='previous'?'Immediately preceding slot':'Immediately following slot') ?></div><?php endif; ?>
</article>
<?php endforeach; ?>
</section>
<section id="schedule" class="content-grid">
<div class="panel">
<div class="panel-head"><h3><i class="fa-regular fa-calendar-days" style="color:var(--maroon);margin-right:7px"></i>Select a date & time</h3><span class="date-pill"><?= e(date('d M Y',strtotime($selectedDate))) ?></span></div>
<div class="calendar-wrap">
<div class="calendar-box"><div class="calendar-head"><button class="month-btn" type="button" id="prevMonth"><i class="fa-solid fa-chevron-left"></i></button><strong id="calendarMonth"></strong><button class="month-btn" type="button" id="nextMonth"><i class="fa-solid fa-chevron-right"></i></button></div><div class="calendar-grid" id="calendarGrid"></div></div>
<div class="date-summary"><span class="summary-label">Selected presentation date</span><h4 id="selectedDateHeading"><?= e(date('l, d F Y',strtotime($selectedDate))) ?></h4><p id="selectedDateDescription"><?= count($slots) ?> time slots configured. Select an available slot to begin your group booking.</p></div>
</div>
<div class="legend" style="margin-bottom:15px"><span><i style="background:#16845b"></i>Available</span><span><i style="background:#b84343"></i>Booked</span><span><i style="background:#9b9690"></i>Unavailable</span><span><i style="background:var(--gold)"></i>Dates with schedules</span></div>
<div class="slot-list" id="slotList">
<?php if (!$slots): ?><div class="no-slots">No presentation schedule has been published for this date.</div><?php endif; ?>
<?php foreach($slots as $slot): $status=!empty($slot['booking_id'])?'booked':$slot['status']; ?>
<?php if ($status === 'available'): ?>
<div class="slot-item"><button class="slot available" type="button" onclick="location.href='booking.php?slot=<?= (int)$slot['id'] ?>'">
<?php else: ?>
<a class="slot <?= e($status) ?> slot-view" href="?date=<?= e(urlencode($selectedDate)) ?>&slot=<?= (int)$slot['id'] ?>#schedule">
<?php endif; ?>
<span class="slot-time"><?= e(format_time($slot['start_time']).' – '.format_time($slot['end_time'])) ?></span><span class="slot-status">● <?= e(status_label($status)) ?></span>
<?php if($status==='booked'): ?><span class="slot-group">Group <?= e($slot['group_number']) ?></span><?php endif; ?>
<?php if ($status !== 'available'): ?><span class="slot-group">View surrounding slots</span><?php endif; ?>
<?php if ($status === 'available'): ?></button><a class="slot-sequence-link" href="?date=<?= e(urlencode($selectedDate)) ?>&slot=<?= (int)$slot['id'] ?>#schedule">View surrounding groups</a></div><?php else: ?></a><?php endif; ?>
<?php endforeach; ?>
</div>
<p class="hint" style="margin-top:14px">Select a date on the calendar to view that day's schedule. Choose an available slot to book it, or select a booked slot to see the group in the preceding and following slots.</p>
</div>
<aside class="side-panel" id="how"><div class="panel"><div class="panel-head"><h3>How booking works</h3><i class="fa-solid fa-arrow-right-long" style="color:var(--gold)"></i></div><div class="steps"><?php foreach(['Select a date and slot|Choose an available presentation time.','Add your group details|Enter your group number and member information.','Upload your project|Attach the complete project folder as a ZIP file.','Confirm your booking|Review your details before submitting.'] as $i=>$step): [$title,$desc]=explode('|',$step); ?><div class="step"><span class="step-no"><?= sprintf('%02d',$i+1) ?></span><div><strong><?= e($title) ?></strong><small><?= e($desc) ?></small></div></div><?php endforeach; ?></div></div><div class="info-box"><h4><i class="fa-solid fa-circle-info"></i> Before you book</h4><p>Please have your group number, all members' names and university IDs, project title and final ZIP file ready. Only one group can reserve each time slot.</p></div></aside>
</section></main>
<script>
const publishedDates = <?= json_encode($validDates, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT) ?>;
const selectedDateInitial = <?= json_encode($selectedDate) ?>;
let calendarMonth = new Date(selectedDateInitial+'T00:00:00');
function renderCalendar(){
 const grid=document.getElementById('calendarGrid'); if(!grid)return;
 document.getElementById('calendarMonth').textContent=calendarMonth.toLocaleDateString('en-GB',{month:'long',year:'numeric'});
 grid.innerHTML=''; ['Su','Mo','Tu','We','Th','Fr','Sa'].forEach(x=>{let d=document.createElement('div');d.className='calendar-weekday';d.textContent=x;grid.appendChild(d)});
 const first=new Date(calendarMonth.getFullYear(),calendarMonth.getMonth(),1).getDay(), total=new Date(calendarMonth.getFullYear(),calendarMonth.getMonth()+1,0).getDate();
 for(let i=0;i<first;i++)grid.appendChild(document.createElement('div'));
 for(let n=1;n<=total;n++){let dt=new Date(calendarMonth.getFullYear(),calendarMonth.getMonth(),n), key=dt.getFullYear()+'-'+String(dt.getMonth()+1).padStart(2,'0')+'-'+String(n).padStart(2,'0');let b=document.createElement('button');b.type='button';b.className='calendar-day'+(publishedDates.includes(key)?' has-slots':'')+(key===selectedDateInitial?' selected':'');b.textContent=n;b.title=publishedDates.includes(key)?'View presentation slots':'No schedule published';b.addEventListener('click',()=>{if(publishedDates.includes(key))location.href='?date='+key+'#schedule';else{document.getElementById('selectedDateHeading').textContent=dt.toLocaleDateString('en-GB',{weekday:'long',day:'numeric',month:'long',year:'numeric'});document.getElementById('selectedDateDescription').textContent='No presentation schedule has been published for this date.';document.getElementById('slotList').innerHTML='<div class="no-slots">No time slots available for this date.</div>';document.querySelectorAll('.calendar-day').forEach(x=>x.classList.remove('selected'));b.classList.add('selected')}});grid.appendChild(b)}
}
document.getElementById('prevMonth').addEventListener('click',()=>{calendarMonth.setMonth(calendarMonth.getMonth()-1);renderCalendar()});
document.getElementById('nextMonth').addEventListener('click',()=>{calendarMonth.setMonth(calendarMonth.getMonth()+1);renderCalendar()});
renderCalendar();
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
