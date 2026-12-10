<?php
require_once __DIR__ . '/includes/config.php';

$page_title = "Principal's Profile";
$page_description = 'Profile of Principal Dr. S. Seshasree — over 31 years of teaching and research experience in Teacher Education at Y.V. Rao Siddhartha College of Education.';

include __DIR__ . '/includes/header.php';

render_page_banner(
    "Principal's Profile",
    'Leadership committed to pedagogical rigor, educational research, and teacher empowerment.',
    [
        ['label' => 'About', 'url' => 'about-college.php'],
        ['label' => "Principal's Profile"],
    ],
    'images/gallery.jpg'
);
?>

<section class="section-pad">
    <div class="container">
        <div class="row g-5 align-items-start">
            <!-- Profile Card -->
            <div class="col-lg-4">
                <div class="academic-card p-4 text-center">
                    <img src="<?= e(asset('images/sesha.jpg')) ?>" alt="Dr. Smt. S. Seshasree" class="rounded-4 shadow-sm mb-3 img-fluid" style="width: 220px; height: 220px; object-fit: cover;">
                    <h2 class="h4 fw-bold text-navy mb-1">Dr. Smt. S. Seshasree</h2>
                    <p class="small text-royal fw-semibold mb-3">Principal &bull; <?= e(COLLEGE_NAME) ?></p>

                    <ul class="list-unstyled text-start small faculty-meta-list mb-0">
                        <li><strong>Qualifications:</strong> M.Sc. (Botany), M.Ed., Ph.D.</li>
                        <li><strong>Date of Birth:</strong> 28-08-1964</li>
                        <li><strong>Date of Joining:</strong> 31-01-2018</li>
                        <li><strong>Total Experience:</strong> 31+ Years in Teaching &amp; Research</li>
                        <li><strong>University Roles:</strong> Board of Studies Member (since 2018) &amp; Supervisory Board Member (since 2015), Krishna University</li>
                    </ul>
                </div>
            </div>

            <!-- Detailed Biography -->
            <div class="col-lg-8">
                <span class="section-kicker">Academic &amp; Administrative Leadership</span>
                <h2 class="section-title">About the Principal</h2>
                <div class="title-accent mb-4"></div>

                <p>
                    <strong>Dr. S. Seshasree</strong> is a passionate educator and currently Principal of Y.V. Rao Siddhartha College of Education. She has been the driving force for hundreds of students in B.Ed. and M.Ed. over the past 31+ years in teaching and research.
                </p>
                <p>
                    Over her vast academic career, she gained deep expertise in diverse areas of education including <strong>Biological Sciences, Environmental Education, Philosophical and Sociological Foundations, Psychological Foundations</strong> (perspectives in child development, learning &amp; teaching, and classroom management), along with <strong>Research Methodology</strong> for M.Ed. scholars.
                </p>

                <h3 class="h5 fw-bold text-navy mt-4 mb-3">Academic Governance, Research &amp; Authored Books</h3>
                <p>
                    Dr. Seshasree has served as a <strong>Supervisory Board Member since 2015</strong> and <strong>Board of Studies Member since 2018</strong> at Krishna University. She worked as Co-Investigator in a project concerning Andhra Pradesh Primary Education and researched on a comprehensive study of the creativity of Science and Social Studies teachers at the secondary grade level.
                </p>

                <div class="p-4 rounded-4 bg-light-academic border my-3">
                    <h4 class="h6 fw-bold text-navy mb-2"><i class="bi bi-book-half text-gold me-2"></i>Authored &amp; Co-Authored Books</h4>
                    <ul class="mb-0 small d-flex flex-column gap-1">
                        <li><em>Pedagogy of Biological Sciences</em></li>
                        <li><em>School Culture, Leadership and Teacher Development</em></li>
                        <li><em>Classroom Management, Leadership and Action Research</em></li>
                        <li><em>Methods of Teaching Biological Science</em></li>
                    </ul>
                </div>

                <h3 class="h5 fw-bold text-navy mt-4 mb-3">Prior Academic Leadership &amp; Experience</h3>
                <p>
                    Dr. Seshasree has always been humble, dedicated, collaborative, and inspiring—reflected in her service across distinguished institutions:
                </p>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border bg-white h-100">
                            <div class="fw-bold small text-navy">Principal (2.5 Years)</div>
                            <div class="small text-muted">Siddhartha College of Education &amp; Dr. K.K.R's Gowtham College of Education</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border bg-white h-100">
                            <div class="fw-bold small text-navy">Lecturer in Biological Sciences (18 Years)</div>
                            <div class="small text-muted">DNR College of Education, Bhimavaram</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border bg-white h-100">
                            <div class="fw-bold small text-navy">Lecturer (8.5 Years)</div>
                            <div class="small text-muted">Montessori Mahila College of Education, Vijayawada</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border bg-white h-100">
                            <div class="fw-bold small text-navy">Post Graduate Teacher (1+ Year)</div>
                            <div class="small text-muted">KCP Siddhartha Adarsh Residential Public School</div>
                        </div>
                    </div>
                </div>

                <h3 class="h5 fw-bold text-navy mt-4 mb-3">National Workshops &amp; Training Programmes</h3>
                <ul class="small text-muted d-flex flex-column gap-2">
                    <li><i class="bi bi-check-circle-fill text-royal me-2"></i>Workshops organized by <strong>SCERT</strong> and <strong>SGS IASE, Rajahmundry</strong>.</li>
                    <li><i class="bi bi-check-circle-fill text-royal me-2"></i>Training programme in <em>"Motivation for Primary Teachers"</em> organized by <strong>Regional Institute of Education (RIE), Mysore (NCERT)</strong>.</li>
                    <li><i class="bi bi-check-circle-fill text-royal me-2"></i>Master Trainer training programme for <strong>National Green Corps</strong> at Hyderabad by Andhra Pradesh Pollution Control Board.</li>
                    <li><i class="bi bi-check-circle-fill text-royal me-2"></i><strong>UGC</strong> sponsored orientation programme at Andhra University.</li>
                    <li><i class="bi bi-check-circle-fill text-royal me-2"></i>Orientation training programme by <strong>CCRT, New Delhi</strong> held at Bangalore.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
