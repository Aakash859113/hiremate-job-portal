<?php $page_title='Search Jobs - HireMate'; include 'includes/header.php'; 
$q=$_GET['q']??''; $loc=$_GET['location']??''; $cat=$_GET['category']??'';
$sql="SELECT j.*, e.company_name, c.category_name FROM jobs j JOIN employers e ON j.employer_id=e.employer_id JOIN job_categories c ON j.category_id=c.category_id WHERE j.job_status='Approved'";
$params=[]; $types='';
if($q){$sql.=" AND (j.job_title LIKE ? OR j.skills_required LIKE ? OR e.company_name LIKE ?)"; $like="%$q%"; $params=[$like,$like,$like]; $types.='sss';}
if($loc){$sql.=" AND j.location LIKE ?"; $params[]="%$loc%"; $types.='s';}
if($cat){$sql.=" AND j.category_id=?"; $params[]=$cat; $types.='i';}
$sql.=" ORDER BY j.job_id DESC";
$stmt=$conn->prepare($sql); if($params){$stmt->bind_param($types, ...$params);} $stmt->execute(); $res=$stmt->get_result();
$categories=$conn->query("SELECT * FROM job_categories WHERE status='Active'");
?>
<div class="container my-5">
  <h2 class="fw-bold mb-3">Search Jobs</h2>
  <form class="card p-3 mb-4" method="get"><div class="row g-2">
    <div class="col-md-4"><input name="q" value="<?php echo e($q); ?>" class="form-control" placeholder="Title, skill or company"></div>
    <div class="col-md-3"><input name="location" value="<?php echo e($loc); ?>" class="form-control" placeholder="Location"></div>
    <div class="col-md-3"><select name="category" class="form-select"><option value="">All Categories</option><?php while($c=$categories->fetch_assoc()): ?><option value="<?php echo $c['category_id']; ?>" <?php if($cat==$c['category_id']) echo 'selected'; ?>><?php echo e($c['category_name']); ?></option><?php endwhile; ?></select></div>
    <div class="col-md-2"><button class="btn btn-primary w-100">Search</button></div>
  </div></form>
  <div class="row g-4">
  <?php while($j=$res->fetch_assoc()): ?>
    <div class="col-md-6"><div class="card p-4 job-card"><div class="d-flex justify-content-between"><span class="badge badge-soft"><?php echo e($j['category_name']); ?></span><small class="text-muted"><?php echo e($j['job_type']); ?></small></div><h4 class="mt-2"><?php echo e($j['job_title']); ?></h4><p class="text-muted mb-1"><i class="fa fa-building me-1"></i><?php echo e($j['company_name']); ?></p><p class="text-muted mb-1"><i class="fa fa-location-dot me-1"></i><?php echo e($j['location']); ?> · <?php echo e($j['work_mode']); ?></p><p class="mb-3"><strong>Salary:</strong> ₹<?php echo e($j['salary_min']); ?> - ₹<?php echo e($j['salary_max']); ?></p><a href="job-details.php?id=<?php echo $j['job_id']; ?>" class="btn btn-outline-primary">View & Apply</a></div></div>
  <?php endwhile; if($res->num_rows==0): ?><div class="col-12"><div class="alert alert-warning">No jobs found.</div></div><?php endif; ?>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
