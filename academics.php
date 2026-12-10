<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$page_title = 'Academics & Programs';
$page_description = 'Explore the Two-Year B.Ed. programme, pedagogy methodologies, curriculum, academic calendar, and ICT training at Y.V. Rao Siddhartha College of Education.';

$departments = get_pedagogy_departments();
$docs = get_academic_documents();

include __DIR__ . '/includes/header.php';

render_page_banner(
    'Academic Programs & Curriculum',
    'Two-Year Bachelor of Education (B.Ed.) aligned with NCTE norms and Krishna University syllabus, enriched by ICT and soft-skills training.',
    [
        ['label' => 'Academics'],
        ['label' => 'Programs & Curriculum'],
    ],
    'images/slide-2.jpg'
);
?>

<section class="section-pad">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-8">
                <div class="academic-card p-4 p-md-5">
                    <span class="section-kicker">Core Academic Programme</span>
                    <h2 class="section-title">Bachelor of Education (B.Ed.)</h2>
                    <div class="title-accent mb-4"></div>

                    <p>
                        The <strong>Bachelor of Education (B.Ed.)</strong> is a two-year pre-service secondary teacher training programme approved by the <strong>National Council for Teacher Education (NCTE)</strong> and permanently affiliated to <strong><?= e(AFFILIATING_UNIVERSITY) ?></strong>.
                    </p>
                    <p>
                        The degree of Bachelor of Education is conferred upon candidates who, after admission through AP Ed.CET, pursue a regular course of study prescribed by Krishna University and fulfill all theoretical, micro-teaching, block teaching practice, computer education, and practical examination requirements.
                    </p>

                    <div class="row g-3 my-3">
                        <div class="col-sm-4">
                            <div class="p-3 rounded-3 bg-light-academic border text-center">
                                <div class="h4 fw-bold text-navy mb-0">2 Years</div>
                                <div class="small text-muted">Programme Duration</div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="p-3 rounded-3 bg-light-academic border text-center">
                                <div class="h4 fw-bold text-navy mb-0">100 Seats</div>
                                <div class="small text-muted">Sanctioned Annual Intake</div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="p-3 rounded-3 bg-light-academic border text-center">
                                <div class="h4 fw-bold text-navy mb-0">Krishna Univ.</div>
                                <div class="small text-muted">Prescribed Curriculum</div>
                            </div>
                        </div>
                    </div>

                    <h3 class="h5 fw-bold text-navy mt-4 mb-2">Co-Curricular, ICT &amp; Skill Integration</h3>
                    <ul class="small text-muted d-flex flex-column gap-2 mb-0">
                        <li><i class="bi bi-check-circle-fill text-royal me-2"></i><strong>Mandatory Computer Education:</strong> Hands-on training in the 20-system LAN Computer Lab, practical records, and PowerPoint presentation preparation, plus <strong>PGDCA</strong> in collaboration with AP Productivity Council.</li>
                        <li><i class="bi bi-check-circle-fill text-royal me-2"></i><strong>Compulsory Library Period:</strong> Dedicated timetable slots for reading in our 8,221+ volume central library and digital library.</li>
                        <li><i class="bi bi-check-circle-fill text-royal me-2"></i><strong>Jawahar Knowledge Centre (JKC):</strong> Communication and soft-skills training for interview readiness.</li>
                        <li><i class="bi bi-check-circle-fill text-royal me-2"></i><strong>SUPW &amp; Cultural Activities:</strong> Craft production, seminars, group discussions, debates, essay writing, and expert lectures.</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="academic-card p-4 bg-light-academic d-flex flex-column justify-content-between">
                    <div>
                        <span class="section-kicker">Curricula &amp; Calendars</span>
                        <h3 class="h5 fw-bold text-navy mb-3">Official Academic Documents</h3>
                        <div class="d-flex flex-column gap-3">
                            <?php foreach ($docs as $doc): ?>
                                <a href="<?= e(asset($doc['file'])) ?>" target="_blank" rel="noopener noreferrer" class="p-3 rounded-3 bg-white border d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-bold small text-navy"><?= e($doc['title']) ?></div>
                                        <div class="text-muted" style="font-size: 0.78rem;"><?= e($doc['meta']) ?></div>
                                    </div>
                                    <i class="bi bi-file-earmark-pdf-fill text-danger fs-4 ms-2"></i>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="mt-4 d-grid gap-2">
                        <a href="<?= e(url('admissions.php')) ?>" class="btn btn-gold">View Admissions &amp; Fees</a>
                        <a href="<?= e(url('faculty.php')) ?>" class="btn btn-outline-primary">View Faculty Profiles</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-pad bg-light-academic">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-kicker">Methodologies &amp; Departments</span>
            <h2 class="section-title">Pedagogy Specializations</h2>
            <p class="section-lead mx-auto">Student-teachers train across core school subjects supported by subject laboratories and experienced methodology faculty.</p>
        </div>
        <div class="row g-4">
            <?php foreach ($departments as $dept): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="academic-card p-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="icon-badge"><i class="bi <?= e($dept['icon']) ?>"></i></span>
                            <h3 class="h5 fw-bold mb-0"><?= e($dept['title']) ?></h3>
                        </div>
                        <p class="small text-muted mb-3"><?= e($dept['description']) ?></p>
                        <a href="<?= e(url($dept['link'])) ?>" class="small fw-semibold">Explore Lab Resources <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
