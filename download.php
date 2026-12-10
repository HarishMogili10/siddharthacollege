<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$page_title = 'Downloads & Official Orders';
$page_description = 'Download B.Ed. & M.Ed. curricula, academic calendars, student lists, NCTE recognition orders, and Krishna University permanent affiliation order.';

$orders = get_official_orders();
$academicDocs = get_academic_documents();
$studentLists = get_student_lists();

include __DIR__ . '/includes/header.php';

render_page_banner(
    'Downloads & Official Orders',
    'Access official NCTE recognition orders, Krishna University permanent affiliation records, curricula, academic calendars, and student lists.',
    [
        ['label' => 'Campus', 'url' => 'laboratories.php'],
        ['label' => 'Downloads'],
    ],
    'images/gallery.jpg'
);
?>

<section class="section-pad">
    <div class="container">
        <!-- Official Recognition & Affiliation Orders -->
        <div class="mb-5">
            <span class="section-kicker">Statutory Records</span>
            <h2 class="section-title">NCTE Recognition &amp; University Affiliation Orders</h2>
            <div class="title-accent mb-4"></div>

            <div class="row g-4">
                <?php foreach ($orders as $order): ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="academic-card d-flex flex-column">
                            <a href="<?= e(asset($order['image'])) ?>"
                               class="gallery-tile d-block"
                               data-lightbox="true"
                               data-src="<?= e(asset($order['image'])) ?>"
                               data-title="<?= e($order['title']) ?>">
                                <img src="<?= e(asset($order['thumb'])) ?>" alt="<?= e($order['title']) ?>" loading="lazy">
                                <div class="gallery-tile-overlay">
                                    <span class="small fw-semibold"><i class="bi bi-zoom-in me-1"></i>Inspect Document</span>
                                </div>
                            </a>
                            <div class="p-3 flex-grow-1 d-flex flex-column justify-content-between">
                                <div>
                                    <h3 class="h6 fw-bold text-navy mb-1"><?= e($order['title']) ?></h3>
                                    <p class="small text-muted mb-2"><?= e($order['subtitle']) ?></p>
                                </div>
                                <a href="<?= e(asset($order['image'])) ?>" target="_blank" rel="noopener noreferrer" class="small fw-semibold">
                                    Open Full Resolution <i class="bi bi-box-arrow-up-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Curricula & Academic Calendars + Student Lists -->
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="academic-card p-4">
                    <h2 class="h4 fw-bold text-navy mb-3"><i class="bi bi-journal-text text-gold me-2"></i>Curricula &amp; Academic Calendars</h2>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($academicDocs as $doc): ?>
                            <div class="p-3 rounded-3 bg-light-academic border d-flex justify-content-between align-items-center gap-3">
                                <div>
                                    <span class="badge bg-white text-royal border mb-1"><?= e($doc['category']) ?></span>
                                    <div class="fw-bold small text-navy"><?= e($doc['title']) ?></div>
                                    <div class="text-muted" style="font-size: 0.78rem;"><?= e($doc['meta']) ?></div>
                                </div>
                                <a href="<?= e(asset($doc['file'])) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-royal btn-sm flex-shrink-0">
                                    <i class="bi bi-download me-1"></i> PDF
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="academic-card p-4">
                    <h2 class="h4 fw-bold text-navy mb-3"><i class="bi bi-people-fill text-gold me-2"></i>Student Lists (PDF)</h2>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($studentLists as $item): ?>
                            <div class="p-3 rounded-3 bg-light-academic border d-flex justify-content-between align-items-center gap-3">
                                <div>
                                    <div class="fw-bold small text-navy"><?= e($item['title']) ?></div>
                                    <div class="text-muted" style="font-size: 0.78rem;"><?= e($item['program']) ?> &bull; <?= e($item['batch']) ?></div>
                                </div>
                                <a href="<?= e(asset($item['file'])) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary btn-sm flex-shrink-0">
                                    <i class="bi bi-file-earmark-pdf me-1"></i> View
                                </a>
                            </div>
                        <?php endforeach; ?>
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
