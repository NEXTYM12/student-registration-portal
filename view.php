<?php
require_once __DIR__ . '/includes/bootstrap.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
if(!$id||$id<1){http_response_code(400);exit('A valid student record ID is required.');}
if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();
    $newStatus=(string)($_POST['admission_status']??'undecided');
    if(!in_array($newStatus,['admitted','undecided'],true))set_flash('error','Choose a valid admission status.');
    else{$update=$pdo->prepare('UPDATE students SET admission_status=:status WHERE id=:id');$update->execute([':status'=>$newStatus,':id'=>$id]);set_flash('success','Admission status updated successfully.');}
    header('Location: view.php?id='.$id);exit;
}
$stmt=$pdo->prepare('SELECT * FROM students WHERE id=:id');$stmt->execute([':id'=>$id]);$student=$stmt->fetch();
if(!$student){http_response_code(404);exit('Student record not found.');}
$fullName=trim($student['first_name'].' '.($student['middle_name']??'').' '.$student['last_name']);
$pageTitle='Student profile';$activeNav='dashboard';require __DIR__.'/includes/header.php';
?>
<div class="breadcrumbs"><a href="dashboard.php">Dashboard</a><span>/</span><span>Student #<?= (int)$student['id'] ?></span></div>
<section class="profile-header"><img class="profile-photo" src="<?= e($student['profile_image']) ?>" alt="<?= e($fullName) ?> profile image">
<div class="profile-intro"><span class="eyebrow">STUDENT PROFILE · #<?= (int)$student['id'] ?></span><h1><?= e($fullName) ?></h1><p><?= e($student['email']) ?></p><span class="status <?= $student['admission_status']==='admitted'?'status-admitted':'status-undecided' ?>"><?= $student['admission_status']==='admitted'?'Admitted':'Undecided' ?></span></div>
<a class="btn btn-outline back-button" href="dashboard.php">← Back to dashboard</a></section>
<div class="profile-layout">
<section class="detail-card"><div class="card-heading"><h2>Personal information</h2><span>01</span></div><dl class="details-grid">
<div><dt>First name</dt><dd><?= e($student['first_name']) ?></dd></div><div><dt>Middle name</dt><dd><?= e($student['middle_name']?:'—') ?></dd></div>
<div><dt>Last name</dt><dd><?= e($student['last_name']) ?></dd></div><div><dt>Email address</dt><dd><?= e($student['email']) ?></dd></div>
<div><dt>Date of birth</dt><dd><?= e(date('d M Y',strtotime($student['date_of_birth']))) ?></dd></div><div><dt>Gender</dt><dd><?= e($student['gender']) ?></dd></div>
<div><dt>Phone number</dt><dd><?= e($student['phone_number']) ?></dd></div><div class="detail-full"><dt>Residential address</dt><dd><?= nl2br(e($student['address'])) ?></dd></div>
</dl></section>
<section class="detail-card"><div class="card-heading"><h2>Origin &amp; academic details</h2><span>02</span></div><dl class="details-grid">
<div><dt>State of origin</dt><dd><?= e($student['state_of_origin']) ?></dd></div><div><dt>Local government</dt><dd><?= e($student['local_government']) ?></dd></div>
<div><dt>Next of kin</dt><dd><?= e($student['next_of_kin']) ?></dd></div><div><dt>JAMB score</dt><dd><strong class="large-score"><?= (int)$student['jamb_score'] ?></strong> <span class="muted">/ 400</span></dd></div>
</dl></section>
<section class="detail-card admission-card"><div class="card-heading"><h2>Admission decision</h2><span>03</span></div><p>Update this student's status. The change is saved to the database and appears on the dashboard.</p>
<form method="post" class="admission-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label class="admission-toggle"><span class="toggle-copy"><strong>Mark as admitted</strong><small>Leave unchecked if the student is still undecided.</small></span>
<input type="checkbox" name="admission_status" value="admitted" <?= $student['admission_status']==='admitted'?'checked':'' ?>><span class="toggle-ui" aria-hidden="true"></span></label>
<button class="btn btn-primary" type="submit">Save admission status</button></form></section>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>
