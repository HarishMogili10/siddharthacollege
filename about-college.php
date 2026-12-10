<?php
require_once __DIR__ . '/includes/config.php';

$page_title = 'About College';
$page_description = 'Learn about the history, inauguration, Siddhartha Academy sponsorship, vision, mission, and Krishna University permanent affiliation of Y.V. Rao Siddhartha College of Education.';

include __DIR__ . '/includes/header.php';

render_page_banner(
    'About the College',
    'Tracing our journey from 1983 under Siddhartha Academy of General & Technical Education to a premier teacher education institution in Vijayawada.',
    [
        ['label' => 'About'],
        ['label' => 'About College'],
    ],
    'images/CollegeBuilding.jpg'
);
?>

<section class="section-pad">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-8">
                <span class="section-kicker">Our Heritage &amp; Purpose</span>
                <h2 class="section-title">Siddhartha Academy &amp; College Foundation</h2>
                <div class="title-accent mb-4"></div>

                <p>
                    The <strong>Siddhartha Academy of General and Technical Education</strong>, Vijayawada was established in 1975 with a galaxy of enlightened and elite persons of Andhra Pradesh, transforming the educational landscape of the region. The Academy has been running 15 educational institutions spanning school education, Intermediate, Degree, Postgraduate levels, Engineering, Technology, Law, Teacher Education, Medicine, Nursing, Pharmacy, and Dental education.
                </p>
                <p>
                    The Academy brought the aspirations of common families for higher education directly to Vijayawada, enabling thousands of students to pursue quality education across diverse disciplines.
                </p>
                <p>
                    With an ambition to provide pre-service teacher training to the youth of Andhra Pradesh, the Academy established <strong>Y.V. Rao Siddhartha College of Education in the year 1983</strong>. The first batch of students commenced their training programme in the year 1984. Since then, the college has produced thousands of B.Ed. trainees serving the nation as dedicated teachers and nation-builders.
                </p>
                <p>
                    Y.V. Rao Siddhartha College of Education has continuously contributed to the advancement of intellectual and human resource capacity of the nation through teacher training. Our faculty firmly believes that the quality of education—and life in general—depends directly on the quality of the teacher in the classroom.
                </p>

                <hr class="my-4">

                <h3 class="h4 fw-bold text-navy mb-3"><i class="bi bi-calendar-event text-gold me-2"></i>Inauguration &amp; Milestones</h3>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 bg-light-academic border h-100">
                            <div class="fw-bold text-royal mb-1">1983 – 23 Jan 1984</div>
                            <p class="small mb-0">Established in 1983 to provide pre-service secondary teacher training (B.Ed.). Inaugurated by Prof. K. Rama Mohan Rao, then Vice-Chancellor of Acharya Nagarjuna University, on 23rd January 1984.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 bg-light-academic border h-100">
                            <div class="fw-bold text-royal mb-1">New College Building</div>
                            <p class="small mb-0">Inaugural function presided over by Sri Garapati Venkateswara Rao (Vice President, Siddhartha Academy) and inaugurated by Sri Devineni Venkata Ramana, Hon'ble Minister for Secondary School Education, A.P.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 bg-light-academic border h-100">
                            <div class="fw-bold text-royal mb-1">10 February 2000</div>
                            <p class="small mb-0">The institution was formally renamed as <strong>Y.V. Rao Siddhartha College of Education</strong> on 10-02-2000.</p>
                        </div>
                    </div>
                </div>

                <h3 class="h4 fw-bold text-navy mb-3"><i class="bi bi-patch-check-fill text-gold me-2"></i>Recognition &amp; Affiliation</h3>
                <div class="p-4 rounded-4 bg-light-academic border mb-4">
                    <p class="mb-2">
                        Approved by the <strong>National Council for Teacher Education (NCTE)</strong> (Southern Regional Committee Order <code><?= e(NCTE_ORDER_NO) ?></code> dated <?= e(NCTE_ORDER_DATE) ?>) and accorded <strong>Permanent Affiliation</strong> by <strong><?= e(AFFILIATING_UNIVERSITY) ?></strong> (Order <code><?= e(KRU_AFFILIATION_ORDER) ?></code> dated <?= e(KRU_AFFILIATION_DATE) ?>).
                    </p>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <a href="<?= e(url('download.php')) ?>" class="btn btn-royal btn-sm">View Official Orders</a>
                        <a href="<?= e(url('disclosure.php')) ?>" class="btn btn-outline-secondary btn-sm">Mandatory Disclosure</a>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="academic-card p-4 mb-4">
                    <img src="<?= e(asset('images/CollegeBuilding.jpg')) ?>" alt="College Building" class="img-fluid rounded-3 mb-3">
                    <h3 class="h5 fw-bold text-navy mb-2">Vision, Mission &amp; Goals</h3>
                    <div class="mb-3">
                        <h4 class="h6 fw-bold text-royal">Our Vision</h4>
                        <p class="small text-muted mb-0">To create teachers of tomorrow with the transformative knowledge of Indian tradition and usher in a new era of Teacher Education focusing upon the integral development of teachers.</p>
                    </div>
                    <div class="mb-3">
                        <h4 class="h6 fw-bold text-royal">Our Mission</h4>
                        <p class="small text-muted mb-0">To provide integrated courses in Teacher Education marked and defined by value education, global outlook, and interdisciplinary learning.</p>
                    </div>
                    <div>
                        <h4 class="h6 fw-bold text-royal">Our Goals</h4>
                        <ul class="list-unstyled small text-muted mb-0 d-flex flex-column gap-1">
                            <li><i class="bi bi-check2 text-gold me-2"></i>Professional Education</li>
                            <li><i class="bi bi-check2 text-gold me-2"></i>Advanced Study</li>
                            <li><i class="bi bi-check2 text-gold me-2"></i>Teaching and Learning</li>
                            <li><i class="bi bi-check2 text-gold me-2"></i>Outreach and Engagement Goal</li>
                        </ul>
                    </div>
                </div>

                <div class="academic-card p-4 bg-navy text-white">
                    <h3 class="h5 fw-bold text-white mb-2">Explore Further</h3>
                    <p class="small text-white-50 mb-3">Meet our academic leadership, faculty members, and campus facilities.</p>
                    <div class="d-grid gap-2">
                        <a href="<?= e(url('principal.php')) ?>" class="btn btn-gold btn-sm">Principal's Profile</a>
                        <a href="<?= e(url('faculty.php')) ?>" class="btn btn-outline-light btn-sm">Faculty Directory</a>
                        <a href="<?= e(url('laboratories.php')) ?>" class="btn btn-outline-light btn-sm">Infrastructure &amp; Labs</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
