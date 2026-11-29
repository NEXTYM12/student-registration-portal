<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Welcome'; $activeNav = 'home';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
<div class="hero-copy">
<span class="eyebrow"><span class="eyebrow-dot"></span> STUDENT REGISTRATION PORTAL</span>
<h1>Your next chapter<br><span>starts here.</span></h1>
<p class="hero-text">A simple and organised way to submit student information, keep registration records, and track admission decisions.</p>
<div class="hero-actions"><a class="btn btn-primary" href="register.php">Start registration <span>→</span></a><a class="btn btn-outline" href="dashboard.php">View dashboard</a></div>
<div class="hero-note"><span class="note-check">✓</span> Quick registration &nbsp; <span class="note-check">✓</span> Organised records</div>
</div>
<div class="hero-art" aria-hidden="true"><div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
<div class="hero-card"><div class="mini-top"><span class="mini-icon">✦</span> STUDENT PROFILE <span class="mini-status">● ACTIVE</span></div>
<div class="avatar-placeholder">SP</div><div class="fake-line line-wide"></div><div class="fake-line line-short"></div>
<div class="mini-stats"><div><strong>01</strong><small>PROFILE</small></div><div><strong>✓</strong><small>REGISTERED</small></div></div></div>
<div class="floating-chip chip-top"><span>✓</span> Registration made simple</div><div class="floating-chip chip-bottom"><span class="chip-dot"></span> Admission records</div>
</div></section>
<section class="feature-row">
<article class="feature"><span class="feature-icon">01</span><div><h3>Register</h3><p>Submit personal and academic information.</p></div></article>
<article class="feature"><span class="feature-icon">02</span><div><h3>Review</h3><p>Find student records using dashboard filters.</p></div></article>
<article class="feature"><span class="feature-icon">03</span><div><h3>Track</h3><p>View profiles and update admission decisions.</p></div></article>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
