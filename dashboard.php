<?php
require_once __DIR__ . '/includes/bootstrap.php';
$name=trim((string)($_GET['name']??'')); $status=(string)($_GET['status']??''); $gender=(string)($_GET['gender']??'');
$min=trim((string)($_GET['min_score']??'')); $max=trim((string)($_GET['max_score']??''));
$where=[]; $params=[];
if($name!==''){$where[]="CONCAT_WS(' ',first_name,middle_name,last_name) LIKE :name";$params[':name']='%'.$name.'%';}
if(in_array($status,['admitted','undecided'],true)){$where[]='admission_status=:status';$params[':status']=$status;}
if(in_array($gender,['Male','Female','Other'],true)){$where[]='gender=:gender';$params[':gender']=$gender;}
if($min!==''&&ctype_digit($min)&&(int)$min<=400){$where[]='jamb_score>=:min';$params[':min']=(int)$min;}
if($max!==''&&ctype_digit($max)&&(int)$max<=400){$where[]='jamb_score<=:max';$params[':max']=(int)$max;}
$sql='SELECT id,first_name,middle_name,last_name,gender,jamb_score,admission_status FROM students';
if($where)$sql.=' WHERE '.implode(' AND ',$where); $sql.=' ORDER BY created_at DESC,id DESC';
$stmt=$pdo->prepare($sql);$stmt->execute($params);$students=$stmt->fetchAll();
$total=(int)$pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
$admitted=(int)$pdo->query("SELECT COUNT(*) FROM students WHERE admission_status='admitted'")->fetchColumn();
$undecided=$total-$admitted;
$pageTitle='Student dashboard';$activeNav='dashboard';require __DIR__.'/includes/header.php';
?>
<section class="page-heading heading-row"><div><span class="eyebrow">RECORD MANAGEMENT</span><h1>Student dashboard</h1><p>Search, filter and review registered student records.</p></div><a class="btn btn-primary" href="register.php">＋ Add student</a></section>
<section class="stats-grid"><article class="stat-card"><span>Total students</span><strong><?= $total ?></strong><small>All registration records</small></article><article class="stat-card"><span>Admitted</span><strong><?= $admitted ?></strong><small>Admission confirmed</small></article><article class="stat-card"><span>Undecided</span><strong><?= $undecided ?></strong><small>Awaiting a decision</small></article></section>
<form class="filter-card" method="get"><div class="filter-heading"><div><h2>Find student records</h2><p>Combine filters to narrow the results.</p></div><a class="text-link" href="dashboard.php">Clear filters</a></div>
<div class="filter-grid">
<label class="field">Student name<input name="name" value="<?= e($name) ?>" placeholder="Search first or last name"></label>
<label class="field">Admission status<select name="status"><option value="">All statuses</option><option value="admitted" <?= $status==='admitted'?'selected':'' ?>>Admitted</option><option value="undecided" <?= $status==='undecided'?'selected':'' ?>>Undecided</option></select></label>
<label class="field">Gender<select name="gender"><option value="">All genders</option><?php foreach(['Male','Female','Other'] as $g): ?><option value="<?= e($g) ?>" <?= $gender===$g?'selected':'' ?>><?= e($g) ?></option><?php endforeach; ?></select></label>
<label class="field">Minimum JAMB score<input type="number" name="min_score" min="0" max="400" value="<?= e($min) ?>" placeholder="e.g. 200"></label>
<label class="field">Maximum JAMB score<input type="number" name="max_score" min="0" max="400" value="<?= e($max) ?>" placeholder="e.g. 350"></label>
<div class="filter-submit"><button class="btn btn-primary" type="submit">Apply filters</button></div>
</div></form>
<section class="table-card"><div class="table-heading"><div><h2>Student records</h2><p><?= count($students) ?> matching record(s)</p></div></div><div class="table-scroll">
<table><thead><tr><th>Student name</th><th>Gender</th><th>JAMB score</th><th>Admission status</th><th>Action</th></tr></thead><tbody>
<?php foreach($students as $student): ?><tr>
<td><strong><?= e(trim($student['first_name'].' '.($student['middle_name']??'').' '.$student['last_name'])) ?></strong><small class="row-id">Student #<?= (int)$student['id'] ?></small></td>
<td><?= e($student['gender']) ?></td><td><span class="score-pill"><?= (int)$student['jamb_score'] ?></span></td>
<td><span class="status <?= $student['admission_status']==='admitted'?'status-admitted':'status-undecided' ?>"><?= $student['admission_status']==='admitted'?'Admitted':'Undecided' ?></span></td>
<td><a class="btn btn-small btn-outline" href="view.php?id=<?= (int)$student['id'] ?>">View record →</a></td></tr><?php endforeach; ?>
<?php if(!$students): ?><tr><td colspan="5" class="empty-state"><strong>No matching students found.</strong><span>Try changing or clearing your filters.</span></td></tr><?php endif; ?>
</tbody></table></div></section>
<?php require __DIR__.'/includes/footer.php'; ?>
