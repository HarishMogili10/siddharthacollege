<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$page_title = 'Home';
$page_description = 'Y.V. Rao Siddhartha College of Education, Kanuru, Vijayawada — Established in 1983 by Siddhartha Academy, NCTE approved, and permanently affiliated to Krishna University.';

$departments = get_pedagogy_departments();
$facilities = array_slice(get_facilities_data(), 0, 6);
$galleryPreview = array_slice(get_gallery_items(), 0, 8);

include __DIR__ . '/includes/header.php';
?>

<!-- 1. Hero Banner -->
<section class="hero-section">
    <div id="heroCarousel" class="carousel slide carousel-fade hero-bg-carousel" data-bs-ride="carousel" data-bs-interval="5500" aria-hidden="true">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="<?= e(asset('images/CollegeBuilding.jpg')) ?>" class="hero-bg-img" alt="Y.V. Rao Siddhartha College of Education Campus Building">
            </div>
            <div class="carousel-item">
                <img src="<?= e(asset('images/slide-1.jpg')) ?>" class="hero-bg-img" alt="College Faculty Group">
            </div>
            <div class="carousel-item">
                <img src="<?= e(asset('images/slide-2.jpg')) ?>" class="hero-bg-img" alt="B.Ed. Student Teachers and Faculty">
            </div>
            <div class="carousel-item">
                <img src="<?= e(asset('images/slide-3.jpg')) ?>" class="hero-bg-img" alt="National Science Day Celebrations">
            </div>
            <div class="carousel-item">
                <img src="<?= e(asset('images/slide-4.jpg')) ?>" class="hero-bg-img" alt="Campus Academic Gathering">
            </div>
        </div>
    </div>
    <div class="hero-overlay"></div>

    <div class="container position-relative z-2 py-5">
        <div class="row align-items-center g-4 py-lg-4">
            <div class="col-lg-7">
                <span class="hero-eyebrow d-inline-block mb-3">
                    <i class="bi bi-patch-check-fill me-1"></i> NCTE Approved &bull; Krishna University Affiliated
                </span>
                <h1 class="hero-title mb-3">
                    Shaping Dedicated Educators &amp; Nation Builders Since 1983
                </h1>
                <p class="hero-lead mb-4">
                    Welcome to <strong><?= e(COLLEGE_NAME) ?></strong>, Kanuru, Vijayawada — an institution of the <?= e(TRUST_NAME) ?> committed to value-based teacher education, pedagogical innovation, and holistic academic excellence.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= e(url('academics.php')) ?>" class="btn btn-gold btn-lg px-4">
                        <i class="bi bi-mortarboard-fill me-2"></i>Explore Programs
                    </a>
                    <a href="<?= e(url('admissions.php')) ?>" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-journal-check me-2"></i>Admissions &amp; Eligibility
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="hero-stat-card">
                            <div class="hero-stat-value">1983</div>
                            <div class="hero-stat-label">Established by Siddhartha Academy</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="hero-stat-card">
                            <div class="hero-stat-value">100</div>
                            <div class="hero-stat-label">Annual B.Ed. Sanctioned Intake</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="hero-stat-card">
                            <div class="hero-stat-value">8,221+</div>
                            <div class="hero-stat-label">Library Books &amp; 42 Journals</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="hero-stat-card">
                            <div class="hero-stat-value">100%</div>
                            <div class="hero-stat-label">Practical Pass &amp; Placement Focus</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Institutional Trust Strip -->
<section class="trust-strip">
    <div class="container">
        <div class="row g-3">
            <div class="col-sm-6 col-lg-3">
                <div class="trust-item">
                    <span class="trust-icon"><i class="bi bi-shield-check"></i></span>
                    <div>
                        <div class="fw-bold small text-white">NCTE Recognized</div>
                        <div class="small text-white-50">Southern Regional Committee</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="trust-item">
                    <span class="trust-icon"><i class="bi bi-bank"></i></span>
                    <div>
                        <div class="fw-bold small text-white">Permanent Affiliation</div>
                        <div class="small text-white-50">Krishna University, Machilipatnam</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="trust-item">
                    <span class="trust-icon"><i class="bi bi-building"></i></span>
                    <div>
                        <div class="fw-bold small text-white">Siddhartha Academy</div>
                        <div class="small text-white-50">15 Educational Institutions (Est. 1975)</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="trust-item">
                    <span class="trust-icon"><i class="bi bi-geo-alt"></i></span>
                    <div>
                        <div class="fw-bold small text-white">Kanuru Campus</div>
                        <div class="small text-white-50">Vijayawada - 520007, A.P.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. College Introduction & History -->
<section class="section-pad">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="position-relative">
                    <img src="<?= e(asset('images/CollegeBuilding.jpg')) ?>" alt="Y.V. Rao Siddhartha College of Education Campus" class="img-fluid rounded-4 shadow-lg w-100" style="max-height: 440px; object-fit: cover;">
                    <div class="bg-navy text-white p-3 rounded-3 shadow position-absolute bottom-0 start-0 m-3 d-none d-sm-block" style="max-width: 260px;">
                        <div class="text-gold fw-bold small text-uppercase">Legacy of Excellence</div>
                        <div class="small">Inaugurated on 23rd January 1984 &bull; Renamed on 10-02-2000</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="section-kicker">About Our Institution</span>
                <h2 class="section-title">Four Decades of Teacher Education Excellence</h2>
                <div class="title-accent mb-4"></div>
                <p>
                    The <strong><?= e(TRUST_NAME) ?></strong>, Vijayawada was established in 1975 and runs 15 educational institutions across school, intermediate, degree, postgraduate, engineering, law, medicine, pharmacy, dental, and teacher education streams.
                </p>
                <p>
                    With an ambition to provide pre-service teacher training to the youth of Andhra Pradesh, the Academy established <strong><?= e(COLLEGE_NAME) ?></strong> in 1983, with the first batch commencing in 1984. Inaugurated by Prof. K. Rama Mohan Rao (then Vice-Chancellor of Acharya Nagarjuna University) on 23rd January 1984, the college has trained thousands of B.Ed. graduates to serve the nation as dedicated educators.
                </p>

                <div class="row g-3 my-3">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-light-academic border h-100">
                            <h3 class="h6 fw-bold text-navy mb-1"><i class="bi bi-eye-fill text-gold me-2"></i>Our Vision</h3>
                            <p class="small mb-0">To create teachers of tomorrow with the transformative knowledge of Indian tradition and usher in a new era of teacher education focused on integral development.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-light-academic border h-100">
                            <h3 class="h6 fw-bold text-navy mb-1"><i class="bi bi-bullseye text-gold me-2"></i>Our Mission</h3>
                            <p class="small mb-0">To provide integrated courses in teacher education marked and defined by value education, global outlook, and interdisciplinary study.</p>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="<?= e(url('about-college.php')) ?>" class="btn btn-royal px-4">
                        Read Full History <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    <a href="<?= e(url('principal.php')) ?>" class="btn btn-outline-secondary px-4">
                        Principal's Profile
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. Academic Programs -->
<section class="section-pad bg-light-academic">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-kicker">Academic Offerings</span>
            <h2 class="section-title">Teacher Education &amp; Skill Programs</h2>
            <p class="section-lead mx-auto">Structured curricula aligned with Krishna University and NCTE norms, blending theoretical foundations with intensive classroom teaching practice.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="academic-card p-4 d-flex flex-column">
                    <div class="icon-badge mb-3"><i class="bi bi-mortarboard-fill"></i></div>
                    <h3 class="h5 fw-bold mb-2">Bachelor of Education (B.Ed.)</h3>
                    <p class="small text-royal fw-semibold mb-2">Two-Year Programme &bull; 100 Seats Intake</p>
                    <p class="small text-muted flex-grow-1">
                        Pre-service secondary teacher education programme affiliated to Krishna University. Admissions are conducted via AP Ed.CET (75 Convener Quota seats &amp; 25 Management Quota seats).
                    </p>
                    <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                        <a href="<?= e(url('academics.php')) ?>" class="fw-semibold small">Learn More <i class="bi bi-arrow-right"></i></a>
                        <a href="<?= e(asset('downloads/BEd-Curriculum.pdf')) ?>" target="_blank" rel="noopener noreferrer" class="badge bg-light text-navy border">Curriculum PDF</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="academic-card p-4 d-flex flex-column">
                    <div class="icon-badge icon-badge-gold mb-3"><i class="bi bi-pc-display-horizontal"></i></div>
                    <h3 class="h5 fw-bold mb-2">Computer Education &amp; PGDCA</h3>
                    <p class="small text-royal fw-semibold mb-2">Mandatory ICT + AP Productivity Council</p>
                    <p class="small text-muted flex-grow-1">
                        Mandatory computer training, practical records, and PPT lesson preparation for all student-teachers, plus P.G. Diploma in Computer Application (PGDCA) in collaboration with AP Productivity Council.
                    </p>
                    <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                        <a href="<?= e(url('laboratories.php#lab-computer')) ?>" class="fw-semibold small">Explore Computer Lab <i class="bi bi-arrow-right"></i></a>
                        <span class="badge bg-light text-navy border">20 LAN Systems</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-12">
                <div class="academic-card p-4 d-flex flex-column">
                    <div class="icon-badge mb-3"><i class="bi bi-journal-bookmark-fill"></i></div>
                    <h3 class="h5 fw-bold mb-2">Soft Skills &amp; JKC Training</h3>
                    <p class="small text-royal fw-semibold mb-2">Jawahar Knowledge Centre &bull; Career Prep</p>
                    <p class="small text-muted flex-grow-1">
                        Registered with Jawahar Knowledge Centre (JKC), a State Government organization imparting communication, soft skills, seminar presentation, and interview readiness to student-teachers.
                    </p>
                    <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                        <a href="<?= e(url('academics.php')) ?>" class="fw-semibold small">Academic Framework <i class="bi bi-arrow-right"></i></a>
                        <a href="<?= e(url('download.php')) ?>" class="badge bg-light text-navy border">All Downloads</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. Why Choose Our College -->
<section class="section-pad">
    <div class="container">
        <div class="row g-4 align-items-end mb-4">
            <div class="col-lg-7">
                <span class="section-kicker">Why Choose YVRSCED</span>
                <h2 class="section-title mb-0">Institutional Strengths &amp; Educational Pillars</h2>
            </div>
            <div class="col-lg-5 text-lg-end">
                <a href="<?= e(url('disclosure.php')) ?>" class="btn btn-outline-primary btn-sm fw-semibold">
                    <i class="bi bi-file-earmark-check me-1"></i> View Mandatory Disclosure
                </a>
            </div>
        </div>

        <div class="row g-4">
            <?php
            $pillars = [
                [
                    'icon' => 'bi-award-fill',
                    'title' => 'Academic Excellence',
                    'desc' => 'Consistently achieving above 90% in university theory examinations and 100% in practicals, with University Gold Medalists and prize winners.',
                ],
                [
                    'icon' => 'bi-people-fill',
                    'title' => 'Experienced Faculty',
                    'desc' => 'Led by Principal Dr. S. Seshasree (33 years experience), supported by qualified B.Ed. and M.Ed. educators across core methodologies.',
                ],
                [
                    'icon' => 'bi-building-check',
                    'title' => 'Dedicated Infrastructure',
                    'desc' => '12 classrooms, 8,221+ library books, digital library access, 4 science & pedagogy labs, Educational Technology lab, and playground.',
                ],
                [
                    'icon' => 'bi-briefcase-fill',
                    'title' => '100% Placement Focus',
                    'desc' => 'Strong school network and campus placement support in Vijayawada, preparing confident, classroom-ready teachers.',
                ],
                [
                    'icon' => 'bi-easel2-fill',
                    'title' => 'Micro-Teaching & ICT',
                    'desc' => 'Camcorder & pen-cam lesson recording, LCD/overhead projection practice, and mandatory computer literacy for modern classrooms.',
                ],
                [
                    'icon' => 'bi-lightbulb-fill',
                    'title' => 'Holistic Development',
                    'desc' => 'SUPW craft training, Fine Arts, seminars, debates, quizzes, expert guest lectures, and indoor/outdoor sports activities.',
                ],
            ];
            foreach ($pillars as $pillar):
            ?>
                <div class="col-md-6 col-lg-4">
                    <div class="academic-card p-4">
                        <div class="d-flex align-items-start gap-3">
                            <span class="icon-badge"><i class="bi <?= e($pillar['icon']) ?>"></i></span>
                            <div>
                                <h3 class="h6 fw-bold mb-2"><?= e($pillar['title']) ?></h3>
                                <p class="small text-muted mb-0"><?= e($pillar['desc']) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 5. Departments / Pedagogy Methodologies -->
<section class="section-pad bg-light-academic">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-kicker">Pedagogy &amp; Specializations</span>
            <h2 class="section-title">Teaching Methodology Departments</h2>
            <p class="section-lead mx-auto">Each methodology stream is backed by specialized faculty and subject-specific laboratories with Classes VI–X school teaching resources.</p>
        </div>

        <div class="row g-4">
            <?php foreach ($departments as $dept): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="academic-card d-flex flex-column">
                        <img src="<?= e(asset($dept['image'])) ?>" alt="<?= e($dept['title']) ?> Laboratory" class="card-img-cover" loading="lazy">
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="bi <?= e($dept['icon']) ?> text-royal fs-5"></i>
                                <h3 class="h5 fw-bold mb-0"><?= e($dept['title']) ?></h3>
                            </div>
                            <p class="small text-muted flex-grow-1 mb-3"><?= e($dept['description']) ?></p>
                            <a href="<?= e(url($dept['link'])) ?>" class="fw-semibold small">
                                View Lab &amp; Details <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 6. Campus Facilities -->
<section class="section-pad">
    <div class="container">
        <div class="row align-items-end g-3 mb-5">
            <div class="col-lg-8">
                <span class="section-kicker">Infrastructure &amp; Facilities</span>
                <h2 class="section-title mb-2">Campus Laboratories &amp; Learning Spaces</h2>
                <p class="section-lead mb-0">Purpose-built academic rooms, science &amp; language laboratories, library resources, and sports facilities on our Kanuru campus.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="<?= e(url('laboratories.php')) ?>" class="btn btn-royal">
                    Explore All 11 Facilities <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($facilities as $facility): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="academic-card p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="icon-badge"><i class="bi <?= e($facility['icon']) ?>"></i></span>
                            <?php if (!empty($facility['worth'])): ?>
                                <span class="badge bg-light text-navy border small"><?= e($facility['worth']) ?></span>
                            <?php endif; ?>
                        </div>
                        <h3 class="h6 fw-bold mb-2"><?= e($facility['name']) ?></h3>
                        <p class="small text-muted flex-grow-1 mb-3"><?= e($facility['short']) ?></p>
                        <a href="<?= e(url('laboratories.php#' . $facility['id'])) ?>" class="small fw-semibold">
                            Read Specifications <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 7. Placements, Academic Results & Career Readiness -->
<section class="section-pad bg-navy text-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="hero-eyebrow d-inline-block mb-3">Results &amp; Career Readiness</span>
                <h2 class="h1 text-white fw-bold mb-3">Proven Academic Results &amp; Campus Placements</h2>
                <p class="text-white-50 mb-4">
                    Our examination results have remained consistently strong — above 90% in university theory papers and 100% in practicals every year. Recognized as a pioneer in Vijayawada for 100% campus placements among education colleges, we also train students in communication and interview readiness through Jawahar Knowledge Centre (JKC).
                </p>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10">
                            <div class="fw-bold text-gold mb-1">99% Peak Pass Rate</div>
                            <div class="small text-white-50">Recorded in 2006–07 University B.Ed. Examinations</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10">
                            <div class="fw-bold text-gold mb-1">100% Practicals</div>
                            <div class="small text-white-50">Consistent Part-II practical pass record every year</div>
                        </div>
                    </div>
                </div>

                <a href="<?= e(url('results.php')) ?>" class="btn btn-gold px-4">
                    View University Results Table <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="col-lg-6">
                <div class="bg-white text-dark rounded-4 p-4 p-md-5 shadow-lg">
                    <h3 class="h5 fw-bold text-navy mb-3"><i class="bi bi-trophy-fill text-gold me-2"></i>University Medalists &amp; Prize Winners</h3>
                    <div class="d-flex flex-column gap-3">
                        <div class="p-3 rounded-3 bg-light-academic border">
                            <div class="fw-bold text-navy">Ms. Nelluri Naga Mohini</div>
                            <div class="small text-muted">Awarded Prof. G.L. Benny Gold Medal (1998), Acharya Nagarjuna University</div>
                        </div>
                        <div class="p-3 rounded-3 bg-light-academic border">
                            <div class="fw-bold text-navy">Ms. B. Sujatha</div>
                            <div class="small text-muted">Awarded Prof. G.L. Benny Gold Medal &amp; Sri Anna Maria Award (2001), Acharya Nagarjuna University</div>
                        </div>
                        <div class="p-3 rounded-3 bg-light-academic border">
                            <div class="fw-bold text-navy">Miss T. Rajyalakshmi (Physics &amp; Maths, 2003–04 Batch)</div>
                            <div class="small text-muted">Awarded Prize Money by Acharya Nagarjuna University (March 2005)</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 8. College Gallery Preview -->
<section class="section-pad">
    <div class="container">
        <div class="row align-items-end g-3 mb-4">
            <div class="col-lg-8">
                <span class="section-kicker">Campus Life in Pictures</span>
                <h2 class="section-title mb-0">College Photo Gallery</h2>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="<?= e(url('gallery.php')) ?>" class="btn btn-outline-primary fw-semibold">
                    View Full Gallery (<?= count(get_gallery_items()) ?> Photos) <i class="bi bi-images ms-1"></i>
                </a>
            </div>
        </div>

        <div class="row g-3">
            <?php foreach ($galleryPreview as $photo): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="<?= e(asset($photo['src'])) ?>"
                       class="gallery-tile d-block"
                       data-lightbox="true"
                       data-src="<?= e(asset($photo['src'])) ?>"
                       data-title="<?= e($photo['title']) ?>">
                        <img src="<?= e(asset($photo['thumb'])) ?>" alt="<?= e($photo['title']) ?>" loading="lazy">
                        <div class="gallery-tile-overlay">
                            <span class="small fw-semibold"><i class="bi bi-zoom-in me-1"></i><?= e($photo['title']) ?></span>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 9. Latest News, Events & Academic Updates -->
<section class="section-pad bg-light-academic">
    <div class="container">
        <div class="row align-items-end g-3 mb-4">
            <div class="col-lg-8">
                <span class="section-kicker">Campus Happenings &amp; Notices</span>
                <h2 class="section-title mb-0">Events, Alumni Meets &amp; Academic Updates</h2>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="<?= e(url('events.php')) ?>" class="btn btn-outline-primary fw-semibold">
                    All Events &amp; Updates <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="academic-card d-flex flex-column">
                    <img src="<?= e(asset('images/slide-3.jpg')) ?>" alt="National Science Day Celebrations" class="card-img-cover" loading="lazy">
                    <div class="p-4 flex-grow-1 d-flex flex-column">
                        <span class="badge bg-primary-subtle text-primary align-self-start mb-2">Academic Event</span>
                        <h3 class="h5 fw-bold mb-2">National Science Day Celebrations</h3>
                        <p class="small text-muted flex-grow-1">Faculty, dignitaries, and student-teachers celebrating scientific inquiry and releasing college academic publications.</p>
                        <a href="<?= e(url('events.php')) ?>" class="small fw-semibold">Explore Events <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="academic-card d-flex flex-column">
                    <img src="<?= e(asset('images/gal/2nd Alumni meet.jpg')) ?>" alt="Alumni Meet" class="card-img-cover" loading="lazy">
                    <div class="p-4 flex-grow-1 d-flex flex-column">
                        <span class="badge bg-warning-subtle text-dark align-self-start mb-2">Alumni Network</span>
                        <h3 class="h5 fw-bold mb-2">Alumni Meets &amp; Teacher Connect</h3>
                        <p class="small text-muted flex-grow-1">Graduates serving across schools and educational institutions reconnect during campus Alumni Meets to mentor current batches.</p>
                        <a href="<?= e(url('events.php#alumni')) ?>" class="small fw-semibold">View Alumni Highlights <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-md-12 col-lg-4">
                <div class="academic-card p-4 d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge bg-success-subtle text-success mb-2">Official Academic Links</span>
                        <h3 class="h5 fw-bold mb-3">Quick Academic Resources</h3>
                        <ul class="list-group list-group-flush small">
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <a href="<?= e(url('studentslist.php')) ?>" class="fw-semibold">B.Ed. 2023-24 Students List</a>
                                <i class="bi bi-file-earmark-pdf text-danger"></i>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <a href="<?= e(asset('downloads/BEd-Curriculum.pdf')) ?>" target="_blank" rel="noopener noreferrer" class="fw-semibold">B.Ed. Curriculum &amp; Syllabus</a>
                                <i class="bi bi-file-earmark-pdf text-danger"></i>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <a href="<?= e(asset('downloads/AcademicCalander(B.Ed)-2021-22.pdf')) ?>" target="_blank" rel="noopener noreferrer" class="fw-semibold">B.Ed. Academic Calendar</a>
                                <i class="bi bi-calendar-check text-primary"></i>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <a href="<?= e(url('download.php')) ?>" class="fw-semibold">NCTE &amp; Krishna Univ. Orders</a>
                                <i class="bi bi-patch-check text-success"></i>
                            </li>
                        </ul>
                    </div>
                    <a href="<?= e(url('download.php')) ?>" class="btn btn-royal btn-sm mt-3">
                        Go to Downloads Center
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 10. Principal Leadership & Institutional Recognition -->
<section class="section-pad">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-7">
                <div class="academic-card p-4 p-md-5">
                    <div class="d-flex flex-column flex-sm-row gap-4 align-items-sm-center">
                        <img src="<?= e(asset('images/sesha.jpg')) ?>" alt="Dr. Smt. S. Seshasree, Principal" class="rounded-3 shadow-sm flex-shrink-0" style="width: 150px; height: 150px; object-fit: cover;">
                        <div>
                            <span class="section-kicker mb-1">Academic Leadership</span>
                            <h2 class="h4 fw-bold mb-1"><?= e(PRINCIPAL_NAME) ?></h2>
                            <p class="small text-royal fw-semibold mb-2">Principal &bull; <?= e(PRINCIPAL_QUALIFICATION) ?> &bull; 31+ Years in Teaching &amp; Research</p>
                            <p class="small text-muted mb-3">
                                Board of Studies Member (since 2018) and Supervisory Board Member (since 2015) at Krishna University, Co-investigator in Andhra Pradesh Primary Education projects, and author of multiple pedagogy textbooks.
                            </p>
                            <a href="<?= e(url('principal.php')) ?>" class="btn btn-outline-primary btn-sm fw-semibold">
                                Read Full Principal Profile <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="academic-card p-4 p-md-5 bg-light-academic">
                    <span class="section-kicker mb-1">Official Recognition</span>
                    <h2 class="h4 fw-bold mb-3">Verified Statutory Approvals</h2>
                    <ul class="list-unstyled small mb-4 d-flex flex-column gap-2">
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i><strong>NCTE Order:</strong> <?= e(NCTE_ORDER_NO) ?> (<?= e(NCTE_ORDER_DATE) ?>)</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i><strong>University Affiliation:</strong> Permanent Affiliation by <?= e(AFFILIATING_UNIVERSITY) ?></li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i><strong>Faculty Team:</strong> Dedicated teaching &amp; non-teaching staff directory</li>
                    </ul>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="<?= e(url('faculty.php')) ?>" class="btn btn-royal btn-sm">Meet Our Faculty</a>
                        <a href="<?= e(url('download.php')) ?>" class="btn btn-outline-secondary btn-sm">View Orders</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 11. Admissions Call to Action -->
<section class="pb-5">
    <div class="container">
        <div class="cta-banner p-4 p-md-5 shadow-lg">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="hero-eyebrow d-inline-block mb-2">Admissions &amp; Enquiries</span>
                    <h2 class="h2 text-white fw-bold mb-2">Begin Your Teaching Career at Y.V. Rao Siddhartha College of Education</h2>
                    <p class="text-white-50 mb-0">
                        Admissions to the Two-Year B.Ed. Programme are conducted through AP Ed.CET (A.P. State Council for Higher Education) under Convener (75%) and Management (25%) quotas. Reach out to our Kanuru office for guidance.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                        <a href="<?= e(url('admissions.php')) ?>" class="btn btn-gold px-4 py-2">
                            Eligibility &amp; Fee Details
                        </a>
                        <a href="<?= e(url('contact.php')) ?>" class="btn btn-outline-light px-4 py-2">
                            Contact Office
                        </a>
                    </div>
                    <div class="small text-white-50 mt-2">
                        <i class="bi bi-telephone me-1"></i> <?= e(PHONE_PRIMARY) ?> &bull; <?= e(PHONE_SECONDARY) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
include __DIR__ . '/includes/lightbox.php';
include __DIR__ . '/includes/footer.php';
?>
