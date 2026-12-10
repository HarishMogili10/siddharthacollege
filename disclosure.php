<?php
require_once __DIR__ . '/includes/config.php';

$page_title = 'Mandatory Disclosure';
$page_description = 'Mandatory statutory disclosures for Y.V. Rao Siddhartha College of Education: institution details, Krishna University affiliation, governance board, courses, fees, and infrastructure.';

include __DIR__ . '/includes/header.php';

render_page_banner(
    'Mandatory Disclosures',
    'Statutory institutional details published in accordance with NCTE Regulations and Krishna University norms.',
    [
        ['label' => 'About', 'url' => 'about-college.php'],
        ['label' => 'Mandatory Disclosure'],
    ],
    'images/disclosure.jpg'
);
?>

<section class="section-pad">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 no-print">
            <div>
                <span class="section-kicker mb-0">Statutory Compliance</span>
                <h2 class="h4 fw-bold text-navy mb-0">Institutional Disclosure Document</h2>
            </div>
            <div class="d-flex gap-2">
                <button type="button" onclick="window.print()" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-printer me-1"></i> Print Disclosure
                </button>
                <a href="<?= e(url('download.php')) ?>" class="btn btn-royal btn-sm">
                    <i class="bi bi-file-earmark-check me-1"></i> View Orders &amp; PDFs
                </a>
            </div>
        </div>

        <div class="row g-4">
            <!-- I & II: Institution & University -->
            <div class="col-lg-6">
                <div class="academic-card p-4">
                    <h3 class="h5 fw-bold text-navy mb-3">I. Name &amp; Address of the Institution</h3>
                    <table class="table table-sm table-borderless mb-0 small">
                        <tbody>
                            <tr><th class="text-muted" style="width: 34%;">Name</th><td class="fw-bold"><?= e(COLLEGE_NAME) ?></td></tr>
                            <tr><th class="text-muted">Address</th><td>Kanuru, Vijayawada, Penamaluru Mandal, Krishna District, Andhra Pradesh — Pin: 520007</td></tr>
                            <tr><th class="text-muted">Phone</th><td><?= e(PHONE_PRIMARY) ?>, <?= e(PHONE_SECONDARY) ?></td></tr>
                            <tr><th class="text-muted">Email</th><td><a href="mailto:<?= e(COLLEGE_EMAIL) ?>"><?= e(COLLEGE_EMAIL) ?></a></td></tr>
                            <tr><th class="text-muted">Website</th><td><a href="<?= e(url('index.php')) ?>">www.yvraosiddhartha.edu.in</a></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="academic-card p-4">
                    <h3 class="h5 fw-bold text-navy mb-3">II. Affiliating University &amp; Recognition</h3>
                    <table class="table table-sm table-borderless mb-0 small">
                        <tbody>
                            <tr><th class="text-muted" style="width: 34%;">Affiliation</th><td class="fw-bold">Approved by National Council for Teacher Education (NCTE) and accorded permanent affiliation by Krishna University.</td></tr>
                            <tr><th class="text-muted">University Address</th><td>Krishna University, Machilipatnam, Andhra Pradesh — 521001</td></tr>
                            <tr><th class="text-muted">NCTE Order</th><td><?= e(NCTE_ORDER_NO) ?> (<?= e(NCTE_ORDER_DATE) ?>)</td></tr>
                            <tr><th class="text-muted">KRU Order</th><td><?= e(KRU_AFFILIATION_ORDER) ?> (<?= e(KRU_AFFILIATION_DATE) ?>)</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- III. Profile of the Principal -->
            <div class="col-lg-6">
                <div class="academic-card p-4">
                    <h3 class="h5 fw-bold text-navy mb-3">III. Profile of the Principal</h3>
                    <table class="table table-sm table-bordered mb-0 small">
                        <tbody>
                            <tr><th style="width: 38%;">Name</th><td class="fw-bold">Smt. Dr. S. Sesha Sree</td></tr>
                            <tr><th>Date of Birth</th><td>28/08/1964</td></tr>
                            <tr><th>Educational Qualifications</th><td>M.Sc., M.Ed., Ph.D.</td></tr>
                            <tr>
                                <th>Experience</th>
                                <td>
                                    <ul class="mb-0 ps-3">
                                        <li>Teaching Experience: 30+ years</li>
                                        <li>Lecturer in Biological Sciences in M.M.C.E, Vijayawada — 10 Years</li>
                                        <li>Principal, Y.V. Rao Siddhartha College of Education, Vijayawada</li>
                                    </ul>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- IV. Governance -->
            <div class="col-lg-6">
                <div class="academic-card p-4">
                    <h3 class="h5 fw-bold text-navy mb-3">IV. Governance &amp; Members of the Board</h3>
                    <table class="table table-sm table-bordered mb-0 small">
                        <tbody>
                            <tr><th style="width: 42%;">President</th><td class="fw-bold">Sri Dr. C. Nageswara Rao</td></tr>
                            <tr><th>Vice President</th><td>Sri M. Rajayya<br>Sri V. Nagabhushana Rao</td></tr>
                            <tr><th>Secretary</th><td>Sri P. Lakshmana Rao</td></tr>
                            <tr><th>Treasurer</th><td>Sri S. Venkateswara Rao</td></tr>
                            <tr><th>Joint-Secretaries</th><td>Sri N. Lalitha Prasad<br>S. Vishnu</td></tr>
                            <tr><th>College Committee Convenor</th><td>Smt. Vellanki Lalitha</td></tr>
                            <tr><th>College Committee Members</th><td>Sri P. Prabhas<br>Sri V. Ram Prasad<br>Sri G. Prasanth</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- V, VI, VII, VIII: Courses, Fee, Admissions -->
            <div class="col-12">
                <div class="academic-card p-4">
                    <h3 class="h5 fw-bold text-navy mb-3">V–VIII. Courses Offered, Intake, Admissions &amp; Fee Structure</h3>
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <h4 class="h6 fw-bold text-royal">Courses Offered &amp; Seat Intake</h4>
                            <div class="table-responsive">
                                <table class="table table-bordered table-academic table-sm mb-3">
                                    <thead>
                                        <tr>
                                            <th>Course</th>
                                            <th class="text-center">Duration</th>
                                            <th class="text-center">Convener (75%)</th>
                                            <th class="text-center">Management (25%)</th>
                                            <th class="text-center">Total Intake</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="fw-semibold">Bachelor of Education (B.Ed.)</td>
                                            <td class="text-center">Two Year</td>
                                            <td class="text-center">75</td>
                                            <td class="text-center">25</td>
                                            <td class="text-center fw-bold">100</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <p class="small text-muted mb-0">
                                <strong>Fee Payment Schedule:</strong> Fee payment mode in two terms. Local candidates: 85% seats; Non-local: 15% seats (G.O.P. No. 646(W) Dept. dated 10th July 1979).
                            </p>
                        </div>
                        <div class="col-lg-6">
                            <h4 class="h6 fw-bold text-royal">Fee Structure &amp; Eligibility</h4>
                            <div class="table-responsive">
                                <table class="table table-bordered table-academic table-sm mb-3">
                                    <thead>
                                        <tr>
                                            <th>Course</th>
                                            <th>Tuition Fee</th>
                                            <th>University Infrastructure Fee</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="fw-semibold">B.Ed.</td>
                                            <td>Rs. 21,000/-</td>
                                            <td>Rs. 1,325/-</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <p class="small text-muted mb-0">
                                <strong>Eligibility:</strong> Indian Nationality, qualified in AP Ed.CET, minimum age 19 years, qualifying degree (B.A./B.Sc./B.Com./B.Sc. Home Science/B.C.A./B.B.M.) with 50% aggregate (40% for SC/ST) as per NCTE norms.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- IX, X, XI: Curriculum, Academic Calendar, Infrastructure -->
            <div class="col-lg-5">
                <div class="academic-card p-4 h-100">
                    <h3 class="h5 fw-bold text-navy mb-3">IX–X. Curriculum &amp; Academic Calendar</h3>
                    <div class="d-flex flex-column gap-2 mb-4">
                        <a href="<?= e(asset('downloads/BEd-Curriculum.pdf')) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary text-start d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-file-earmark-pdf text-danger me-2"></i>B.Ed. Curriculum</span>
                            <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                        <a href="<?= e(asset('downloads/AcademicCalander(B.Ed)-2021-22.pdf')) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary text-start d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-calendar-check text-primary me-2"></i>B.Ed. Academic Calendar</span>
                            <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                    </div>
                    <h4 class="h6 fw-bold text-royal mb-2">Co-Curricular &amp; Sports Facilities</h4>
                    <p class="small text-muted mb-2">
                        Indoor games (Carroms, Chess) and outdoor games (Volley Ball, Tennikoit, Shuttle). Students actively participate in seminars, paper contests, group discussions, debates, essay writing, and expert lectures.
                    </p>
                    <p class="small text-muted mb-0">
                        Registered with <strong>Jawahar Knowledge Centre (JKC)</strong> for student communication and soft-skills development.
                    </p>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="academic-card p-4 h-100">
                    <h3 class="h5 fw-bold text-navy mb-3">XI. Instructional Area &amp; Computing Facilities</h3>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <table class="table table-sm table-bordered mb-0 small">
                                <thead class="table-light">
                                    <tr><th>Instructional Area</th><th class="text-center">Rooms</th></tr>
                                </thead>
                                <tbody>
                                    <tr><td>Class Rooms</td><td class="text-center">12</td></tr>
                                    <tr><td>English Lab</td><td class="text-center">1</td></tr>
                                    <tr><td>Computer Labs</td><td class="text-center">1</td></tr>
                                    <tr><td>Library</td><td class="text-center">1</td></tr>
                                    <tr><td>Science Laboratories</td><td class="text-center">4</td></tr>
                                    <tr><td>Waiting Room etc.</td><td class="text-center">1</td></tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-sm table-bordered mb-0 small">
                                <thead class="table-light">
                                    <tr><th>Computing Facilities</th><th>Details</th></tr>
                                </thead>
                                <tbody>
                                    <tr><td>Computer Terminals</td><td>20</td></tr>
                                    <tr><td>LAN/WAN Terminals</td><td>2</td></tr>
                                    <tr><td>Printers</td><td>12</td></tr>
                                    <tr><td>Internet Accessibility</td><td>2 MBPS</td></tr>
                                    <tr><td>Library Holdings</td><td>8,221+ Books, 42 Journals</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
