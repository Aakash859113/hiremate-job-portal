<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HireMate</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">

    <style>
        body{
            background:#f5f7fb;
            font-family:'Segoe UI',Arial,sans-serif;
        }

        .navbar{
            background:#ffffff;
            box-shadow:0 2px 12px rgba(0,0,0,.06);
        }

        .navbar-brand{
            font-size:24px;
            font-weight:700;
            color:#0f172a;
        }

        .navbar-brand span{
            color:#2563eb;
        }

        .nav-link{
            color:#334155;
            font-weight:500;
        }

        .nav-link:hover{
            color:#2563eb;
        }

        .hero{
            background:linear-gradient(135deg,#eff6ff,#ffffff);
            padding:70px 0;
        }

        .hero h1{
            font-size:52px;
            font-weight:800;
            color:#0f172a;
        }

        .hero h1 span{
            color:#2563eb;
        }

        .hero p{
            color:#64748b;
            font-size:18px;
        }

        .search-box{
            background:#ffffff;
            padding:12px;
            border-radius:14px;
            box-shadow:0 12px 30px rgba(15,23,42,.10);
        }

        .search-box .form-control,
        .search-box .form-select{
            height:50px;
            border:1px solid #e2e8f0;
        }

        .btn-primary{
            background:#2563eb;
            border:none;
        }

        .quick-card{
            background:#ffffff;
            border-radius:16px;
            padding:25px;
            box-shadow:0 12px 30px rgba(15,23,42,.10);
        }

        .quick-item{
            display:flex;
            align-items:center;
            gap:15px;
            padding:15px 0;
            border-bottom:1px solid #e2e8f0;
            text-decoration:none;
            color:#0f172a;
        }

        .quick-item:last-child{
            border-bottom:none;
        }

        .quick-icon{
            width:45px;
            height:45px;
            border-radius:12px;
            display:flex;
            align-items:center;
            justify-content:center;
            background:#eff6ff;
            color:#2563eb;
            font-size:20px;
        }

        .feature-card{
            background:#ffffff;
            border:none;
            border-radius:14px;
            padding:25px;
            height:100%;
            box-shadow:0 5px 20px rgba(15,23,42,.07);
            transition:.3s;
        }

        .feature-card:hover{
            transform:translateY(-5px);
        }

        .feature-card i{
            font-size:28px;
            color:#2563eb;
            margin-bottom:15px;
        }

        @media(max-width:768px){
            .hero h1{
                font-size:38px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg py-3">
    <div class="container">
        <a class="navbar-brand" href="#">
            <i class="fa-solid fa-briefcase text-primary"></i>
            Hire<span>Mate</span>
        </a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="jobs.php">Jobs</a></li>
                <li class="nav-item"><a class="nav-link" href="companies.php">Companies</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                <li class="nav-item">
                    <a class="btn btn-outline-primary" href="login.php">Login</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-primary" href="register.php">Register</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-8">
                <span class="badge bg-primary-subtle text-primary mb-3">
                    D&NH and DD Local Job Portal
                </span>

                <h1>
                    Find Your Dream Job in
                    <span>D&NH and DD</span>
                </h1>

                <p class="mt-3">
                    Discover local job opportunities, connect with employers and build your career with HireMate.
                </p>

                <form action="jobs.php" method="GET" class="search-box mt-4">
                    <div class="row g-2">
                        <div class="col-md-5">
                            <input type="text" name="keyword" class="form-control"
                                   placeholder="Job title or skill">
                        </div>

                        <div class="col-md-4">
                            <select name="location" class="form-select">
                                <option value="">Select Location</option>
                                <option>Silvassa</option>
                                <option>Daman</option>
                                <option>Diu</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <button class="btn btn-primary w-100 h-100">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                Search Jobs
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="col-lg-4">
                <div class="quick-card">
                    <h4 class="fw-bold mb-3">Quick Access</h4>

                    <a href="candidate/login.php" class="quick-item">
                        <div class="quick-icon">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <div>
                            <strong>For Candidates</strong>
                            <div class="text-muted small">Find and apply for jobs</div>
                        </div>
                    </a>

                    <a href="employer/login.php" class="quick-item">
                        <div class="quick-icon">
                            <i class="fa-solid fa-building"></i>
                        </div>
                        <div>
                            <strong>For Employers</strong>
                            <div class="text-muted small">Post jobs and hire candidates</div>
                        </div>
                    </a>

                    <a href="admin/login.php" class="quick-item">
                        <div class="quick-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <div>
                            <strong>Admin Panel</strong>
                            <div class="text-muted small">Manage the job portal</div>
                        </div>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">

            <div class="col-md-4">
                <div class="feature-card">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <h5 class="fw-bold">Smart Job Search</h5>
                    <p class="text-muted mb-0">
                        Search jobs by title, skill and location.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <i class="fa-solid fa-file-arrow-up"></i>
                    <h5 class="fw-bold">Resume Upload</h5>
                    <p class="text-muted mb-0">
                        Upload your resume and apply directly.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <i class="fa-solid fa-calendar-check"></i>
                    <h5 class="fw-bold">Interview Scheduling</h5>
                    <p class="text-muted mb-0">
                        Employers can shortlist and schedule interviews.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>