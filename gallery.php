<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$page_title = 'Photo Gallery';
$page_description = 'Explore campus life, academic gatherings, celebrations, and alumni meets at Y.V. Rao Siddhartha College of Education, Vijayawada.';

$photos = get_gallery_items();

include __DIR__ . '/includes/header.php';

render_page_banner(
    'Campus Photo Gallery',
    'Moments from academic seminars, celebrations, teaching practice, and alumni meets at Y.V. Rao Siddhartha College of Education.',
    [
        ['label' => 'Campus', 'url' => 'laboratories.php'],
        ['label' => 'Photo Gallery'],
    ],
    'images/gallery.jpg'
);
?>

<section class="section-pad">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-royal btn-sm active" data-gallery-filter="all">All Photos (<?= count($photos) ?>)</button>
                <button type="button" class="btn btn-outline-secondary btn-sm" data-gallery-filter="campus">Campus &amp; Academics</button>
                <button type="button" class="btn btn-outline-secondary btn-sm" data-gallery-filter="events">Events &amp; Celebrations</button>
                <button type="button" class="btn btn-outline-secondary btn-sm" data-gallery-filter="alumni">Alumni Meets</button>
            </div>
            <span class="small text-muted"><i class="bi bi-info-circle me-1"></i>Click any photo to open lightbox view</span>
        </div>

        <div class="row g-3">
            <?php foreach ($photos as $photo): ?>
                <div class="col-6 col-md-4 col-lg-3" data-gallery-item data-category="<?= e($photo['category']) ?>">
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

<?php
include __DIR__ . '/includes/lightbox.php';
include __DIR__ . '/includes/footer.php';
?>
