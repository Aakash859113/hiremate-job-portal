<?php
// Sample companies.
// Later, you can replace this array with a database query.
$companies = [
    [
        'name' => 'TechNova Solutions',
        'industry' => 'IT & Software',
        'location' => 'Silvassa, D&NH',
        'jobs' => 8,
        'logo' => 'TN',
        'description' => 'Software development, web applications and IT services.'
    ],
    [
        'name' => 'Prime Industries',
        'industry' => 'Manufacturing',
        'location' => 'Silvassa, D&NH',
        'jobs' => 5,
        'logo' => 'PI',
        'description' => 'Manufacturing and industrial employment opportunities.'
    ],
    [
        'name' => 'Secure Finance',
        'industry' => 'Banking & Finance',
        'location' => 'Daman',
        'jobs' => 4,
        'logo' => 'SF',
        'description' => 'Financial services, sales and customer support jobs.'
    ],
    [
        'name' => 'MCTC Institute',
        'industry' => 'Education & Training',
        'location' => 'Silvassa, D&NH',
        'jobs' => 3,
        'logo' => 'MC',
        'description' => 'Computer education, teaching and office administration jobs.'
    ],
    [
        'name' => 'Bright Retail',
        'industry' => 'Retail',
        'location' => 'Daman',
        'jobs' => 6,
        'logo' => 'BR',
        'description' => 'Retail sales, billing and store management opportunities.'
    ],
    [
        'name' => 'BuildTech Engineering',
        'industry' => 'Engineering',
        'location' => 'Silvassa, D&NH',
        'jobs' => 7,
        'logo' => 'BT',
        'description' => 'Engineering, maintenance and production-related jobs.'
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Companies - HireMate</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --dark: #0f172a;
            --muted: #64748b;
            --light: #f5f7fb;
            --white: #ffffff;
            --border: #e2e8f0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--light);
            color: var(--dark);
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .navbar {
            background: var(--white);
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.07);
        }

        .navbar-brand {
            font-size: 24px;
            font-weight: 800;
            color: var(--dark);
        }

        .navbar-brand span {
            color: var(--primary);
        }

        .navbar-brand i {
            color: var(--primary);
        }

        .nav-link {
            color: #334155;
            font-weight: 500;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--primary);
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .page-header {
            background:
                linear-gradient(135deg, #eff6ff, #ffffff);
            padding: 65px 0;
            border-bottom: 1px solid var(--border);
        }

        .page-header h1 {
            font-size: 46px;
            font-weight: 800;
            color: var(--dark);
        }

        .page-header h1 span {
            color: var(--primary);
        }

        .page-header p {
            color: var(--muted);
            font-size: 18px;
            max-width: 650px;
        }

        .search-panel {
            background: var(--white);
            padding: 16px;
            border-radius: 16px;
            box-shadow: 0 12px 35px rgba(15, 23, 42, 0.08);
            margin-top: -32px;
            position: relative;
            z-index: 2;
        }

        .form-control,
        .form-select {
            min-height: 50px;
            border: 1px solid var(--border);
        }

        .company-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            height: 100%;
            transition: 0.3s;
        }

        .company-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 35px rgba(15, 23, 42, 0.1);
            border-color: #bfdbfe;
        }

        .company-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
        }

        .company-logo {
            width: 62px;
            height: 62px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eff6ff;
            color: var(--primary);
            border: 1px solid #dbeafe;
            font-size: 20px;
            font-weight: 800;
        }

        .verified-badge {
            background: #ecfdf5;
            color: #15803d;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .company-card h3 {
            font-size: 20px;
            font-weight: 700;
            margin-top: 18px;
            margin-bottom: 6px;
        }

        .industry {
            color: var(--primary);
            font-size: 14px;
            font-weight: 600;
        }

        .company-description {
            color: var(--muted);
            font-size: 14px;
            margin: 14px 0;
            min-height: 42px;
        }

        .company-info {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 18px;
        }

        .company-info i {
            color: var(--primary);
            margin-right: 5px;
        }

        .company-footer {
            border-top: 1px solid var(--border);
            padding-top: 17px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .job-count {
            color: var(--dark);
            font-weight: 600;
            font-size: 14px;
        }

        .section-title {
            font-size: 30px;
            font-weight: 800;
        }

        .footer {
            background: var(--dark);
            color: #cbd5e1;
            padding: 45px 0 20px;
            margin-top: 70px;
        }

        .footer h5 {
            color: var(--white);
            font-weight: 700;
        }

        .footer a {
            display: block;
            text-decoration: none;
            color: #cbd5e1;
            margin-bottom: 8px;
        }

        .footer a:hover {
            color: var(--white);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            margin-top: 30px;
            padding-top: 20px;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 36px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg py-3">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            <i class="fa-solid fa-briefcase"></i>
            Hire<span>Mate</span>
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainMenu">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainMenu">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="jobs.php">
                        Jobs
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="companies.php">
                        Companies
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        About
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        Contact
                    </a>
                </li>

                <li class="nav-item">
                    <a class="btn btn-outline-primary"
                       href="login.php">
                        Login
                    </a>
                </li>

                <li class="nav-item">
                    <a class="btn btn-primary"
                       href="register.php">
                        Register
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<section class="page-header">
    <div class="container">

        <span class="badge bg-primary-subtle text-primary mb-3">
            Verified Local Employers
        </span>

        <h1>
            Find Top <span>Companies</span>
        </h1>

        <p>
            Discover verified employers and explore available job
            opportunities across D&NH and Daman & Diu.
        </p>

    </div>
</section>

<div class="container">
    <form class="search-panel" method="GET">

        <div class="row g-3">

            <div class="col-md-5">
                <input
                    type="text"
                    name="company"
                    class="form-control"
                    placeholder="Search company name">
            </div>

            <div class="col-md-4">
                <select name="industry" class="form-select">
                    <option value="">Select Industry</option>
                    <option>IT & Software</option>
                    <option>Manufacturing</option>
                    <option>Banking & Finance</option>
                    <option>Education & Training</option>
                    <option>Retail</option>
                    <option>Engineering</option>
                </select>
            </div>

            <div class="col-md-3">
                <button class="btn btn-primary w-100 h-100">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    Search Companies
                </button>
            </div>

        </div>

    </form>
</div>

<section class="py-5">
    <div class="container">

        <div class="d-flex justify-content-between
                    align-items-center mb-4">

            <div>
                <h2 class="section-title mb-1">
                    Featured Companies
                </h2>

                <p class="text-muted mb-0">
                    Browse verified companies currently hiring.
                </p>
            </div>

            <span class="text-muted">
                <?= count($companies); ?> Companies
            </span>

        </div>

        <div class="row g-4">

            <?php foreach ($companies as $company): ?>

                <div class="col-lg-4 col-md-6">

                    <div class="company-card">

                        <div class="company-top">

                            <div class="company-logo">
                                <?= htmlspecialchars($company['logo']); ?>
                            </div>

                            <span class="verified-badge">
                                <i class="fa-solid fa-circle-check"></i>
                                Verified
                            </span>

                        </div>

                        <h3>
                            <?= htmlspecialchars($company['name']); ?>
                        </h3>

                        <div class="industry">
                            <?= htmlspecialchars($company['industry']); ?>
                        </div>

                        <p class="company-description">
                            <?= htmlspecialchars($company['description']); ?>
                        </p>

                        <div class="company-info">

                            <span>
                                <i class="fa-solid fa-location-dot"></i>

                                <?= htmlspecialchars($company['location']); ?>
                            </span>

                            <span>
                                <i class="fa-solid fa-briefcase"></i>

                                <?= (int)$company['jobs']; ?> Open Jobs
                            </span>

                        </div>

                        <div class="company-footer">

                            <span class="job-count">
                                <?= (int)$company['jobs']; ?>
                                Positions Available
                            </span>

                            <a href="jobs.php?company=<?= urlencode($company['name']); ?>"
                               class="btn btn-sm btn-outline-primary">

                                View Jobs
                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>
</section>

<footer class="footer">
    <div class="container">

        <div class="row g-4">

            <div class="col-lg-5">

                <h3 class="text-white fw-bold">
                    <i class="fa-solid fa-briefcase text-primary"></i>
                    HireMate
                </h3>

                <p>
                    Connecting local candidates with verified employers
                    across Dadra & Nagar Haveli and Daman & Diu.
                </p>

            </div>

            <div class="col-lg-2 col-md-4">

                <h5>Quick Links</h5>

                <a href="index.php">Home</a>
                <a href="jobs.php">Jobs</a>
                <a href="companies.php">Companies</a>

            </div>

            <div class="col-lg-2 col-md-4">

                <h5>Candidates</h5>

                <a href="register.php">Register</a>
                <a href="login.php">Login</a>
                <a href="jobs.php">Search Jobs</a>

            </div>

            <div class="col-lg-3 col-md-4">

                <h5>Contact</h5>

                <p class="mb-2">
                    <i class="fa-solid fa-envelope me-2"></i>
                    support@hiremate.in
                </p>

                <p>
                    <i class="fa-solid fa-location-dot me-2"></i>
                    Silvassa, D&NH
                </p>

            </div>

        </div>

        <div class="footer-bottom d-flex
                    justify-content-between flex-wrap gap-2">

            <span>
                © <?= date('Y'); ?> HireMate.
                All rights reserved.
            </span>

            <span>
                Local Job Portal for D&NH and Daman & Diu
            </span>

        </div>

    </div>
</footer>

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>