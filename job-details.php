<?php $page_title='Job Details - HireMate'; include 'includes/header.php'; include 'includes/navbar.php';
$id=(int)($_GET['id']??0); $stmt=$conn->prepare("SELECT j.*, e.company_name,e.company_description,e.website,c.category_name FROM jobs j JOIN employers e ON j.employer_id=e.employer_id JOIN job_categories c ON j.category_id=c.category_id WHERE j.job_id=?"); $stmt->bind_param('i',$id); $stmt->execute(); $job=$stmt->get_result()->fetch_assoc();
if(!$job){ echo '<div class="container my-5"><div class="alert alert-danger">Job not found.</div></div>'; include 'includes/footer.php'; exit; }
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!is_candidate_logged_in()) redirect('candidate/login.php');
 $cover=$_POST['cover_letter']??''; $cid=$_SESSION['candidate_id'];
 $s=$conn->prepare("INSERT IGNORE INTO applications(job_id,candidate_id,cover_letter) VALUES(?,?,?)"); $s->bind_param('iis',$id,$cid,$cover); $s->execute();
 $msg = $s->affected_rows ? 'Application submitted successfully.' : 'You have already applied for this job.';
}
?>
<div class="container my-5"><div class="row g-4"><div class="col-lg-8"><div class="card p-4">
<?php if($msg): ?><div class="alert alert-info"><?php echo e($msg); ?></div><?php endif; ?>
<span class="badge badge-soft align-self-start mb-2"><?php echo e($job['category_name']); ?></span><h2 class="fw-bold"><?php echo e($job['job_title']); ?></h2><p class="text-muted"><i class="fa fa-building me-1"></i><?php echo e($job['company_name']); ?> · <i class="fa fa-location-dot ms-2 me-1"></i><?php echo e($job['location']); ?></p><hr>
<h5>Job Description</h5><p><?php echo nl2br(e($job['job_description'])); ?></p><h5>Required Skills</h5><p><?php echo e($job['skills_required']); ?></p><h5>Qualification</h5><p><?php echo e($job['qualification']); ?></p>
<form method="post" class="mt-4"><h5>Apply Now</h5><textarea name="cover_letter" class="form-control mb-3" rows="4" placeholder="Short cover letter"></textarea><button class="btn btn-primary"><i class="fa fa-paper-plane me-1"></i>Submit Application</button></form>
</div></div><div class="col-lg-4"><div class="card p-4"><h5>Job Summary</h5><p><strong>Job Type:</strong> <?php echo e($job['job_type']); ?></p><p><strong>Work Mode:</strong> <?php echo e($job['work_mode']); ?></p><p><strong>Experience:</strong> <?php echo e($job['experience_required']); ?></p><p><strong>Vacancies:</strong> <?php echo e($job['vacancies']); ?></p><p><strong>Salary:</strong> ₹<?php echo e($job['salary_min']); ?> - ₹<?php echo e($job['salary_max']); ?></p><p><strong>Last Date:</strong> <?php echo e($job['last_date']); ?></p></div></div></div></div>
<?php include 'includes/footer.php'; ?>
