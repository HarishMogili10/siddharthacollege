<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$page_title = 'Infrastructure & Laboratories';
$page_description = 'Explore the campus building, library (8,221+ books), computer lab, educational technology lab, science & language labs, SUPW, and playground at Y.V. Rao Siddhartha College of Education.';

$facilities = get_facilities_data();

include __DIR__ . '/includes/header.php';

render_page_banner(
    'Infrastructure & Laboratories',
    'Specialized pedagogy laboratories, digital library resources, computing facilities, and outdoor sports grounds supporting hands-on teacher training.',
    [
        ['label' => 'Campus', 'url' => 'laboratories.php'],
        ['label' => 'Infrastructure & Labs'],
    ],
    'images/lab.jpg'
);
?>

<section class="section-pad">
    <div class="container">
        <!-- Quick Jump Pills -->
        <div class="d-flex flex-wrap gap-2 mb-5">
            <?php foreach ($facilities as $item): ?>
                <a href="#<?= e($item['id']) ?>" class="btn btn-outline-primary btn-sm">
                    <i class="bi <?= e($item['icon']) ?> me-1"></i><?= e($item['name']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="row g-4">
            <?php foreach ($facilities as $item): ?>
                <div class="col-12" id="<?= e($item['id']) ?>">
                    <div class="academic-card p-3 p-md-4">
                        <div class="row g-4 align-items-center">
                            <div class="col-lg-4">
                                <img src="<?= e(asset($item['image'])) ?>" alt="<?= e($item['name']) ?>" class="img-fluid rounded-3 w-100" style="height: 240px; object-fit: cover;" loading="lazy">
                            </div>
                            <div class="col-lg-8">
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="icon-badge"><i class="bi <?= e($item['icon']) ?>"></i></span>
                                        <h2 class="h4 fw-bold text-navy mb-0"><?= e($item['name']) ?></h2>
                                    </div>
                                    <?php if (!empty($item['worth'])): ?>
                                        <span class="badge bg-warning-subtle text-dark border px-3 py-2 fw-semibold"><?= e($item['worth']) ?></span>
                                    <?php endif; ?>
                                </div>
                                <p class="text-muted mb-0"><?= e($item['description']) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
