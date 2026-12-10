<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$page_title = 'Students Data & NCTE';
$page_description = 'Admitted B.Ed. and M.Ed. student lists (PDFs) and official NCTE information for Y.V. Rao Siddhartha College of Education.';

$lists = get_student_lists();
$currentLists = array_filter($lists, static fn(array $item): bool => !$item['archived']);
$archivedLists = array_filter($lists, static fn(array $item): bool => $item['archived']);

include __DIR__ . '/includes/header.php';

render_page_banner(
    'Students Data & NCTE Information',
    'Batch-wise admitted student lists and National Council for Teacher Education (NCTE) regulatory reference.',
    [
        ['label' => 'Academics', 'url' => 'academics.php'],
        ['label' => 'Students Data'],
    ],
    'images/stu.jpg'
);
?>

<section class="section-pad">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <span class="section-kicker">Admitted Batches</span>
                <h2 class="section-title">B.Ed. Students Data (PDF)</h2>
                <div class="title-accent mb-4"></div>

                <div class="d-flex flex-column gap-3 mb-5">
                    <?php foreach ($currentLists as $item): ?>
                        <div class="academic-card p-4 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                            <div>
                                <span class="badge bg-primary-subtle text-primary mb-2"><?= e($item['program']) ?> &bull; <?= e($item['batch']) ?></span>
                                <h3 class="h6 fw-bold text-navy mb-0"><?= e($item['title']) ?></h3>
                            </div>
                            <a href="<?= e(asset($item['file'])) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-royal btn-sm flex-shrink-0">
                                <i class="bi bi-file-earmark-pdf me-1"></i> Open PDF
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>

                <h3 class="h5 fw-bold text-navy mb-3">Previous Batch Archives</h3>
                <div class="d-flex flex-column gap-2">
                    <?php foreach ($archivedLists as $item): ?>
                        <div class="p-3 rounded-3 border bg-light-academic d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                            <div class="small fw-semibold text-navy">
                                <i class="bi bi-archive me-2 text-muted"></i><?= e($item['title']) ?>
                            </div>
                            <a href="<?= e(asset($item['file'])) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary btn-sm flex-shrink-0">
                                View PDF
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="academic-card p-4 bg-light-academic">
                    <span class="section-kicker">Regulatory Body</span>
                    <h3 class="h5 fw-bold text-navy mb-3">NCTE Information</h3>
                    <p class="small text-muted mb-3">
                        Y.V. Rao Siddhartha College of Education is recognized by the National Council for Teacher Education (NCTE), Southern Regional Committee.
                    </p>
                    <div class="p-3 rounded-3 bg-white border mb-3 small">
                        <div class="text-muted">Recognition Order</div>
                        <div class="fw-bold text-navy"><?= e(NCTE_ORDER_NO) ?></div>
                        <div class="text-muted mt-1">Dated: <?= e(NCTE_ORDER_DATE) ?></div>
                    </div>
                    <div class="d-grid gap-2">
                        <a href="https://ncte.gov.in/" target="_blank" rel="noopener noreferrer" class="btn btn-gold">
                            <i class="bi bi-box-arrow-up-right me-1"></i> Visit NCTE Official Website
                        </a>
                        <a href="<?= e(url('download.php')) ?>" class="btn btn-outline-primary btn-sm">
                            View Recognition &amp; Affiliation Orders
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
