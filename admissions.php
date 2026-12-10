<?php
require_once __DIR__ . '/includes/config.php';

$page_title = 'Admissions & Eligibility';
$page_description = 'B.Ed. admissions process via AP Ed.CET, seat distribution (Convener & Management quota), eligibility norms, and fee structure at Y.V. Rao Siddhartha College of Education.';

include __DIR__ . '/includes/header.php';

render_page_banner(
    'Admissions & Eligibility',
    'Transparent admissions guided by A.P. State Council for Higher Education (AP Ed.CET) and NCTE norms.',
    [
        ['label' => 'Admissions'],
    ],
    'images/slide-4.jpg'
);
?>

<section class="section-pad">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-lg-7">
                <span class="section-kicker">Admission Categories</span>
                <h2 class="section-title">B.Ed. Seat Distribution &amp; Process</h2>
                <div class="title-accent mb-4"></div>
                <p>
                    Admissions into the Two-Year Bachelor of Education (B.Ed.) programme are made through the Common Entrance Test (<strong>AP Ed.CET</strong>) conducted by the <strong>A.P. State Council for Higher Education</strong>.
                </p>
                <p>
                    As per state regulations (A.P. Educational Institutions Regulations and Admission Order 1974 as amended in G.O.P. No. 646(W) Dept. dated 10th July 1979), <strong>85% of seats are allotted to local candidates</strong> and <strong>15% to non-local candidates</strong>.
                </p>

                <div class="table-responsive mt-4">
                    <table class="table table-bordered table-academic mb-0">
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th class="text-center">Convener Quota (75%)</th>
                                <th class="text-center">Management Quota (25%)</th>
                                <th class="text-center">Total Sanctioned Intake</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-bold text-navy">Bachelor of Education (B.Ed.)</td>
                                <td class="text-center">75</td>
                                <td class="text-center">25</td>
                                <td class="text-center fw-bold">100</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="academic-card p-4 bg-light-academic h-100">
                    <span class="section-kicker">Fee Details</span>
                    <h3 class="h4 fw-bold text-navy mb-3">Approved Fee Structure</h3>
                    <div class="table-responsive mb-3">
                        <table class="table table-bordered table-academic mb-0 bg-white">
                            <thead>
                                <tr>
                                    <th>Course</th>
                                    <th>Tuition Fee</th>
                                    <th>Univ. Infrastructure Fee</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold">B.Ed.</td>
                                    <td>Rs. 21,000/-</td>
                                    <td>Rs. 1,325/-</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <p class="small text-muted mb-3">
                        <i class="bi bi-info-circle-fill text-royal me-1"></i>
                        <strong>Fee Payment Schedule:</strong> Fee payment is structured in two terms.
                    </p>
                    <div class="d-grid gap-2">
                        <a href="<?= e(url('contact.php')) ?>" class="btn btn-gold">
                            <i class="bi bi-envelope-paper me-1"></i> Enquire with College Office
                        </a>
                        <a href="<?= e(url('disclosure.php')) ?>" class="btn btn-outline-secondary btn-sm">
                            View Full Mandatory Disclosure
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Eligibility Criteria -->
        <div class="academic-card p-4 p-md-5">
            <span class="section-kicker">NCTE &amp; AP Ed.CET Norms</span>
            <h2 class="h4 fw-bold text-navy mb-3">Eligibility Criteria for B.Ed. Admission</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="p-3 rounded-3 bg-light-academic border h-100">
                        <h3 class="h6 fw-bold text-navy mb-2">1. Nationality &amp; Entrance</h3>
                        <p class="small text-muted mb-0">Candidates should be of Indian Nationality and qualify in the AP Ed.CET Common Entrance Test conducted by the A.P. State Council for Higher Education.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded-3 bg-light-academic border h-100">
                        <h3 class="h6 fw-bold text-navy mb-2">2. Age Requirement</h3>
                        <p class="small text-muted mb-0">Candidates should have completed the age of 19 years on the date of entry into the course as announced by the Ed.CET committee.</p>
                    </div>
                </div>
                <div class="col-12">
                    <div class="p-3 rounded-3 bg-light-academic border">
                        <h3 class="h6 fw-bold text-navy mb-2">3. Qualifying Degree &amp; Marks</h3>
                        <p class="small text-muted mb-2">
                            Candidates who have passed qualifying degree examinations i.e., <strong>B.A. / B.Sc. / B.Com. / B.Sc. (Home Science) / B.C.A. / B.B.M.</strong> with an aggregate of <strong>50% marks and above</strong> in Part I &amp; Part II (<strong>40%</strong> is sufficient in the case of SC/ST candidates), subject to percentage norms prescribed by NCTE.
                        </p>
                        <p class="small text-muted mb-0">
                            Candidates with B.E. / B.Tech. / M.B.B.S. / Ag. B.Sc. / Oriental courses, or candidates holding a Master's degree without undergraduate study, are not eligible as per the disclosed eligibility rules.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
