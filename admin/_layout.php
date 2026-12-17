<?php
require_admin();
$adminPageTitle=$adminPageTitle??'Dashboard';
?>
<div class="admin-layout">
<aside class="sidebar"><div class="sidebar-logo seal-logo"><img src="<?= e(url('assets/images/university-seal.png')) ?>" alt="University of Peradeniya seal"></div>
<div class="side-label">WORKSPACE</div>
<a class="side-link <?= $active==='dashboard'?'active':'' ?>" href="<?= e(url('admin/dashboard.php')) ?>"><i class="fa-solid fa-chart-pie"></i><span>Dashboard</span></a>
<a class="side-link <?= $active==='calendar'?'active':'' ?>" href="<?= e(url('admin/calendar.php')) ?>"><i class="fa-regular fa-calendar"></i><span>Presentation calendar</span></a>
<a class="side-link <?= $active==='dates'?'active':'' ?>" href="<?= e(url('admin/manage-dates.php')) ?>"><i class="fa-solid fa-calendar-plus"></i><span>Manage dates & slots</span></a>
<a class="side-link <?= $active==='bookings'?'active':'' ?>" href="<?= e(url('admin/bookings.php')) ?>"><i class="fa-solid fa-users"></i><span>Group bookings</span></a>
<a class="side-link <?= $active==='reports'?'active':'' ?>" href="<?= e(url('admin/reports.php')) ?>"><i class="fa-solid fa-chart-column"></i><span>Reports</span></a>
<div class="side-label">ACCOUNT</div><a class="side-link" href="<?= e(url('index.php')) ?>"><i class="fa-solid fa-arrow-up-right-from-square"></i><span>Student portal</span></a><a class="side-link" href="<?= e(url('admin/logout.php')) ?>"><i class="fa-solid fa-right-from-bracket"></i><span>Sign out</span></a></aside>
<div class="admin-main"><header class="admin-top"><div><strong><?= e($adminPageTitle) ?></strong><br><small style="color:var(--muted)">University of Peradeniya · Asia/Colombo</small></div><div><i class="fa-solid fa-user-shield" style="color:var(--maroon)"></i> <?= e($_SESSION['admin_name']??'Administrator') ?></div></header>
<?php if($f=get_flash()): ?><div class="flash <?= e($f['type']) ?>"><?= e($f['message']) ?></div><?php endif; ?>
