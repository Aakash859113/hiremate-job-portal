<?php
require 'config/db.php';
include 'includes/header.php';
?>

<section class="py-5" style="background:#f4f7fb; min-height:75vh;">
    <div class="container">

        <div class="text-center mb-5">
            <h1 class="fw-bold">Create Your HireMate Account</h1>
            <p class="text-muted">
                Join HireMate — D&NH and DD Local Job Portal
            </p>
        </div>

        <div class="row justify-content-center g-4">

            <!-- Candidate Account -->
            <div class="col-md-5">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-4 text-center">

                        <div class="mb-3">
                            <div style="width:70px;height:70px;border-radius:50%;background:#e0ecff;margin:auto;display:flex;align-items:center;justify-content:center;">
                                <i class="fa-solid fa-user-graduate fa-2x text-primary"></i>
                            </div>
                        </div>

                        <h3 class="fw-bold">Candidate Account</h3>

                        <p class="text-muted">
                            Create your profile, search local jobs, upload resume and apply for jobs in Silvassa, Daman, Diu and nearby areas.
                        </p>

                        <ul class="list-unstyled text-start mt-3 mb-4">
                            <li class="mb-2">
                                <i class="fa-solid fa-check text-success me-2"></i>
                                Search local jobs
                            </li>
                            <li class="mb-2">
                                <i class="fa-solid fa-check text-success me-2"></i>
                                Apply online
                            </li>
                            <li class="mb-2">
                                <i class="fa-solid fa-check text-success me-2"></i>
                                Track application status
                            </li>
                            <li class="mb-2">
                                <i class="fa-solid fa-check text-success me-2"></i>
                                Get interview updates
                            </li>
                        </ul>

                        <a href="candidate/register.php" class="btn btn-primary w-100">
                            Create Candidate Account
                        </a>

                        <div class="mt-3">
                            <a href="candidate/login.php" class="text-decoration-none">
                                Already registered? Login here
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Employer Account -->
            <div class="col-md-5">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-4 text-center">

                        <div class="mb-3">
                            <div style="width:70px;height:70px;border-radius:50%;background:#ede9fe;margin:auto;display:flex;align-items:center;justify-content:center;">
                                <i class="fa-solid fa-building fa-2x" style="color:#7c3aed;"></i>
                            </div>
                        </div>

                        <h3 class="fw-bold">Employer Account</h3>

                        <p class="text-muted">
                            Register your company, post job vacancies, manage applications and hire local candidates from D&NH and DD.
                        </p>

                        <ul class="list-unstyled text-start mt-3 mb-4">
                            <li class="mb-2">
                                <i class="fa-solid fa-check text-success me-2"></i>
                                Post local jobs
                            </li>
                            <li class="mb-2">
                                <i class="fa-solid fa-check text-success me-2"></i>
                                View candidates
                            </li>
                            <li class="mb-2">
                                <i class="fa-solid fa-check text-success me-2"></i>
                                Shortlist applicants
                            </li>
                            <li class="mb-2">
                                <i class="fa-solid fa-check text-success me-2"></i>
                                Schedule interviews
                            </li>
                        </ul>

                        <a href="employer/register.php" class="btn btn-dark w-100">
                            Create Employer Account
                        </a>

                        <div class="mt-3">
                            <a href="employer/login.php" class="text-decoration-none">
                                Already registered? Login here
                            </a>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        <div class="text-center mt-5">
            <p class="text-muted mb-2">Are you admin?</p>
            <a href="admin/login.php" class="btn btn-outline-primary">
                Admin Login
            </a>
        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>