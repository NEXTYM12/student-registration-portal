<?php
require_once __DIR__ . '/includes/bootstrap.php';
$errors = [];
$fields = ['first_name','middle_name','last_name','email','date_of_birth','gender','phone_number','address','state_of_origin','local_government','next_of_kin','jamb_score'];
$old = array_fill_keys($fields, '');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    foreach ($fields as $field) $old[$field] = trim((string) ($_POST[$field] ?? ''));
    if ($old['first_name'] === '' || $old['last_name'] === '') $errors[] = 'First name and last name are required.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    $birthDate = DateTime::createFromFormat('Y-m-d', $old['date_of_birth']);
    if (!$birthDate || $birthDate->format('Y-m-d') !== $old['date_of_birth'] || $old['date_of_birth'] > date('Y-m-d')) $errors[] = 'Enter a valid date of birth that is not in the future.';
    if (!in_array($old['gender'], ['Male','Female','Other'], true)) $errors[] = 'Choose a valid gender.';
    if ($old['phone_number'] === '' || !preg_match('/^[0-9+() .-]{7,30}$/', $old['phone_number'])) $errors[] = 'Enter a valid phone number.';
    foreach (['address','state_of_origin','local_government','next_of_kin'] as $field) if ($old[$field] === '') $errors[] = ucfirst(str_replace('_',' ',$field)) . ' is required.';
    $locationFile = __DIR__ . '/data/states-localgovts.json';
    $locationData = is_file($locationFile) ? json_decode((string) file_get_contents($locationFile), true) : null;
    $validLocation = false;
    foreach (($locationData['states'] ?? []) as $location) {
        if (($location['state'] ?? '') === $old['state_of_origin'] && in_array($old['local_government'], $location['local'] ?? [], true)) { $validLocation = true; break; }
    }
    if (!$validLocation) $errors[] = 'Choose a valid local government area belonging to the selected state.';
    if ($old['jamb_score'] === '' || filter_var($old['jamb_score'], FILTER_VALIDATE_INT) === false || (int)$old['jamb_score'] < 0 || (int)$old['jamb_score'] > 400) $errors[] = 'JAMB score must be a whole number from 0 to 400.';
    if (!$errors) {
        $imagePath = null;
        try {
            $imagePath = upload_profile_image($_FILES['profile_image'] ?? []);
            $sql = 'INSERT INTO students (profile_image,first_name,middle_name,last_name,email,date_of_birth,gender,phone_number,address,state_of_origin,local_government,next_of_kin,jamb_score) VALUES (:image,:first,:middle,:last,:email,:dob,:gender,:phone,:address,:state,:lga,:kin,:score)';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':image'=>$imagePath, ':first'=>$old['first_name'], ':middle'=>$old['middle_name'] !== '' ? $old['middle_name'] : null,
                ':last'=>$old['last_name'], ':email'=>$old['email'], ':dob'=>$old['date_of_birth'], ':gender'=>$old['gender'],
                ':phone'=>$old['phone_number'], ':address'=>$old['address'], ':state'=>$old['state_of_origin'],
                ':lga'=>$old['local_government'], ':kin'=>$old['next_of_kin'], ':score'=>(int)$old['jamb_score']
            ]);
            set_flash('success','Student registration submitted successfully. The record is now available on the dashboard.');
            header('Location: register.php'); exit;
        } catch (PDOException $exception) {
            if ($imagePath !== null) {
                $savedImage = __DIR__ . '/' . $imagePath;
                if (is_file($savedImage)) unlink($savedImage);
            }
            $errors[] = $exception->getCode() === '23000' ? 'That email address is already registered.' : 'The record could not be saved. Check the database setup.';
        } catch (RuntimeException $exception) { $errors[] = $exception->getMessage(); }
    }
}
$pageTitle='Student registration'; $activeNav='register';
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading"><span class="eyebrow">STUDENT ENROLMENT</span><h1>Student registration</h1><p>Complete all required fields. Profile image: JPG, PNG or WebP, maximum 3 MB.</p></section>
<?php if ($errors): ?><div class="alert error" role="alert"><strong>Please correct the following:</strong><ul><?php foreach($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form class="form-card" method="post" enctype="multipart/form-data">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="form-section"><div class="section-title"><span>01</span><div><h2>Profile information</h2><p>Upload a clear photograph and enter your name.</p></div></div>
<div class="form-grid">
<label class="field full">Profile image *<input type="file" name="profile_image" accept="image/jpeg,image/png,image/webp" required><small>JPG, PNG or WebP · Maximum 3 MB</small></label>
<label class="field">First name *<input name="first_name" maxlength="80" value="<?= e($old['first_name']) ?>" required></label>
<label class="field">Middle name<input name="middle_name" maxlength="80" value="<?= e($old['middle_name']) ?>"></label>
<label class="field">Last name *<input name="last_name" maxlength="80" value="<?= e($old['last_name']) ?>" required></label>
<label class="field">Email address *<input type="email" name="email" maxlength="190" value="<?= e($old['email']) ?>" required></label>
<label class="field">Date of birth *<input type="date" name="date_of_birth" max="<?= date('Y-m-d') ?>" value="<?= e($old['date_of_birth']) ?>" required></label>
<label class="field">Gender *<select name="gender" required><option value="">Select gender</option><?php foreach(['Male','Female','Other'] as $g): ?><option <?= $old['gender']===$g?'selected':'' ?> value="<?= e($g) ?>"><?= e($g) ?></option><?php endforeach; ?></select></label>
<label class="field">Phone number *<input type="tel" name="phone_number" maxlength="30" value="<?= e($old['phone_number']) ?>" required></label>
</div></div>
<div class="form-section"><div class="section-title"><span>02</span><div><h2>Location &amp; contact</h2><p>Provide your address and origin details.</p></div></div>
<div class="form-grid">
<label class="field full">Residential address *<textarea name="address" rows="3" required><?= e($old['address']) ?></textarea></label>
<label class="field">State of origin *<select id="state_of_origin" name="state_of_origin" data-selected="<?= e($old['state_of_origin']) ?>" required><option value="">Loading states…</option></select></label>
<label class="field">Local government area *<select id="local_government" name="local_government" data-selected="<?= e($old['local_government']) ?>" required disabled><option value="">Select a state first</option></select></label>
<label class="field full">Next of kin *<input name="next_of_kin" maxlength="160" value="<?= e($old['next_of_kin']) ?>" required></label>
</div></div>
<div class="form-section"><div class="section-title"><span>03</span><div><h2>Academic information</h2><p>Enter your JAMB examination score.</p></div></div>
<div class="form-grid"><label class="field">JAMB score *<input type="number" name="jamb_score" min="0" max="400" step="1" value="<?= e($old['jamb_score']) ?>" required><small>Enter a score between 0 and 400.</small></label></div></div>
<div class="form-actions"><a class="text-link" href="index.php">← Back to home</a><button class="btn btn-primary" type="submit">Submit registration →</button></div>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
