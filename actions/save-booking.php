<?php
require_once __DIR__ . '/../config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');
verify_csrf();
$pdo=db();
$slotId=filter_input(INPUT_POST,'slot_id',FILTER_VALIDATE_INT);
$group=trim($_POST['group_number']??'');
$project=trim($_POST['project_name']??'');
$names=$_POST['member_name']??[]; $ids=$_POST['university_id']??[];
if(!$slotId || $group==='' || $project==='' || !is_array($names) || !is_array($ids) || count($names)===0 || count($names)!==count($ids)){
    flash('error','Please complete all required group details.'); redirect('index.php');
}
if(strlen($group)>30 || strlen($project)>180){flash('error','Group number or project name is too long.');redirect('index.php');}
$members=[];
foreach($names as $i=>$name){$name=trim((string)$name);$uid=trim((string)($ids[$i]??''));if($name===''||$uid===''){flash('error','Every group member must have a name and university ID.');redirect('booking.php?slot='.$slotId);} $members[]=[$name,$uid];}
$file=$_FILES['project_zip']??null;
if(!$file || $file['error']!==UPLOAD_ERR_OK){flash('error','Please upload a valid ZIP project file.');redirect('booking.php?slot='.$slotId);}
if($file['size']>MAX_UPLOAD_BYTES){flash('error','The ZIP file exceeds the 100 MB limit.');redirect('booking.php?slot='.$slotId);}
$ext=strtolower(pathinfo($file['name'],PATHINFO_EXTENSION));
$zipMime=(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
if($ext!=='zip' || !in_array($zipMime,['application/zip','application/x-zip','application/x-zip-compressed','application/octet-stream'],true)){flash('error','Only ZIP files are accepted.');redirect('booking.php?slot='.$slotId);}
$zip=new ZipArchive();
if($zip->open($file['tmp_name'])!==true){flash('error','The uploaded ZIP file is not valid.');redirect('booking.php?slot='.$slotId);}
$zip->close();
$uploadDir=__DIR__.'/../uploads/projects';
if(!is_dir($uploadDir))mkdir($uploadDir,0750,true);
$storedName=bin2hex(random_bytes(18)).'.zip';
$relativePath='uploads/projects/'.$storedName;
try{
    $pdo->beginTransaction();
    $stmt=$pdo->prepare("SELECT ts.id,ts.status,pd.is_published FROM time_slots ts JOIN presentation_dates pd ON pd.id=ts.presentation_date_id WHERE ts.id=? FOR UPDATE");
    $stmt->execute([$slotId]);$locked=$stmt->fetch();
    if(!$locked || $locked['status']!=='available' || (int)$locked['is_published']!==1){throw new RuntimeException('This slot is no longer available.');}
    $check=$pdo->prepare("SELECT id FROM bookings WHERE slot_id=? AND status='confirmed'");$check->execute([$slotId]);
    if($check->fetch()){throw new RuntimeException('Another group has already booked this slot.');}
    if(!move_uploaded_file($file['tmp_name'],$uploadDir.'/'.$storedName)){throw new RuntimeException('Unable to save the project ZIP file.');}
    $bookingRef='GD-'.strtoupper(bin2hex(random_bytes(4)));
    $stmt=$pdo->prepare("INSERT INTO bookings (slot_id,booking_reference,group_number,project_name,original_file_name,stored_file_path,file_size,status,created_at) VALUES (?,?,?,?,?,?,?,'confirmed',NOW())");
    $stmt->execute([$slotId,$bookingRef,$group,$project,basename($file['name']),$relativePath,(int)$file['size']]);
    $bookingId=(int)$pdo->lastInsertId();
    $memberStmt=$pdo->prepare("INSERT INTO group_members (booking_id,member_name,university_id) VALUES (?,?,?)");
    foreach($members as $m)$memberStmt->execute([$bookingId,$m[0],$m[1]]);
    $pdo->commit();
    $_SESSION['booking_confirmation']=['reference'=>$bookingRef,'group'=>$group,'project'=>$project,'slot_id'=>$slotId];
    redirect('booking-success.php');
}catch(Throwable $ex){
    if($pdo->inTransaction())$pdo->rollBack();
    if(isset($relativePath)&&is_file($uploadDir.'/'.$storedName))@unlink($uploadDir.'/'.$storedName);
    flash('error',$ex instanceof RuntimeException?$ex->getMessage():'Booking could not be completed. Please try again.');
    redirect('index.php');
}
