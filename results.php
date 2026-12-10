<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$page_title = 'University Results';
$page_description = 'University examination results, 100% practical pass records, and gold medalists of Y.V. Rao Siddhartha College of Education, Vijayawada.';

$results = get_results_data();

include __DIR__ . '/includes/header.php';

render_page_banner(
    'University Examination Results',
    'Consistent academic performance — over 90% pass in theory examinations and 100% in Part-II practicals.',
    [
        ['label' => 'Academics', 'url' => 'academics.php'],
        ['label' => 'University Results'],
    ],
    'images/results.jpg'
);
?>

<section class="section-pad">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-lg-7">
                <span class="section-kicker">Academic Performance</span>
                <h2 class="section-title">Examination Results &amp; University Distinctions</h2>
                <div class="title-accent mb-4"></div>
                <p>
                    The university examination results of Y.V. Rao Siddhartha College of Education across the years have been uniformly high — consistently <strong>above 90% in Part-I (Theory)</strong> and <strong>100% in Part-II (Practicals)</strong> every year.
                </p>
                <p class="mb-0">
                    The table below records the University Examination Results of the college across successive academic sessions.
                </p>
            </div>

            <div class="col-lg-5">
                <div class="academic-card p-4 bg-light-academic">
                    <h3 class="h5 fw-bold text-navy mb-3"><i class="bi bi-award-fill text-gold me-2"></i>Gold Medalists &amp; Prize Winners</h3>
                    <ul class="list-unstyled small mb-0 d-flex flex-column gap-3">
                        <li class="p-3 bg-white rounded-3 border">
                            <strong class="d-block text-navy">Ms. Nelluri Naga Mohini</strong>
                            <span class="text-muted">Secured Prof. G.L. Benny Gold Medal (1998) from Acharya Nagarjuna University.</span>
                        </li>
                        <li class="p-3 bg-white rounded-3 border">
                            <strong class="d-block text-navy">Ms. B. Sujatha</strong>
                            <span class="text-muted">Secured Prof. G.L. Benny Gold Medal &amp; Sri Anna Maria Award (2001) from Acharya Nagarjuna University.</span>
                        </li>
                        <li class="p-3 bg-white rounded-3 border">
                            <strong class="d-block text-navy">Miss T. Rajyalakshmi (Physics &amp; Maths, 2003–04 Batch)</strong>
                            <span class="text-muted">Awarded prize money by Acharya Nagarjuna University in March 2005.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="academic-card p-3 p-md-4">
            <h3 class="h5 fw-bold text-navy mb-3">Year-Wise University Examination Record</h3>
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-academic mb-0">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 12%;">S.No.</th>
                            <th>Academic Session / Year</th>
                            <th class="text-center">No. of Students Appeared</th>
                            <th class="text-center">% of Pass (Theory)</th>
                            <th class="text-center">Part-II Practicals</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $row): ?>
                            <tr>
                                <td class="text-center fw-semibold"><?= e((string) $row['sno']) ?></td>
                                <td class="fw-semibold text-navy"><?= e($row['year']) ?></td>
                                <td class="text-center"><?= e($row['appeared']) ?></td>
                                <td class="text-center">
                                    <?php if ($row['pass'] !== '—'): ?>
                                        <span class="badge bg-success-subtle text-success px-3 py-2"><?= e($row['pass']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center"><span class="badge bg-primary-subtle text-primary">100%</span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
