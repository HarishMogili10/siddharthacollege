<?php
require_once __DIR__ . '/includes/config.php';

$page_title = 'Events & Alumni';
$page_description = 'Campus events, National Science Day celebrations, co-curricular activities, cultural programmes, and alumni meets at Y.V. Rao Siddhartha College of Education.';

include __DIR__ . '/includes/header.php';

render_page_banner(
    'Events, Co-Curriculars & Alumni',
    'Vibrant academic seminars, cultural celebrations under Siddhartha Academy, and our thriving teacher alumni network.',
    [
        ['label' => 'Campus', 'url' => 'laboratories.php'],
        ['label' => 'Events & Alumni'],
    ],
    'images/slide-3.jpg'
);
?>

<section class="section-pad">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-md-6 col-lg-4">
                <div class="academic-card d-flex flex-column">
                    <img src="<?= e(asset('images/slide-3.jpg')) ?>" alt="National Science Day Celebrations" class="card-img-cover" loading="lazy">
                    <div class="p-4 flex-grow-1">
                        <span class="badge bg-primary-subtle text-primary mb-2">Science &amp; Academics</span>
                        <h2 class="h5 fw-bold text-navy mb-2">National Science Day Celebrations</h2>
                        <p class="small text-muted mb-0">Celebrating scientific temper and pedagogical innovation with dignitaries, faculty members, and student-teachers releasing institutional publications.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="academic-card d-flex flex-column">
                    <img src="<?= e(asset('images/gal/slide-6.jpg')) ?>" alt="Siddhartha Kalapeetham One India Event" class="card-img-cover" style="object-position: top;" loading="lazy">
                    <div class="p-4 flex-grow-1">
                        <span class="badge bg-warning-subtle text-dark mb-2">Cultural &amp; Academy</span>
                        <h2 class="h5 fw-bold text-navy mb-2">Siddhartha Kalapeetham &amp; One India</h2>
                        <p class="small text-muted mb-0">Inter-institutional cultural showcases, Republic Day celebrations, and memorial Best Teacher &amp; Best Student awards organized under Siddhartha Academy.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-12 col-lg-4">
                <div class="academic-card d-flex flex-column">
                    <img src="<?= e(asset('images/slide-2.jpg')) ?>" alt="Freshers Day and Academic Orientation" class="card-img-cover" loading="lazy">
                    <div class="p-4 flex-grow-1">
                        <span class="badge bg-success-subtle text-success mb-2">Student Life</span>
                        <h2 class="h5 fw-bold text-navy mb-2">Freshers' Day &amp; Academic Orientation</h2>
                        <p class="small text-muted mb-0">Welcoming incoming B.Ed. trainees into the Siddhartha educational community with orientation sessions, group activities, and cultural programmes.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Co-Curricular Activities -->
        <div class="academic-card p-4 p-md-5 mb-5 bg-light-academic">
            <span class="section-kicker">Beyond the Classroom</span>
            <h2 class="h4 fw-bold text-navy mb-3">Co-Curricular Activities &amp; Expert Lectures</h2>
            <div class="row g-4">
                <div class="col-md-6">
                    <p class="small text-muted mb-2">
                        Students are encouraged to actively participate throughout the academic year in:
                    </p>
                    <ul class="small text-muted mb-0 d-flex flex-column gap-1">
                        <li><i class="bi bi-check2-circle text-royal me-2"></i>Inter-collegiate Paper Contest programmes</li>
                        <li><i class="bi bi-check2-circle text-royal me-2"></i>Group discussions and technical quiz programmes</li>
                        <li><i class="bi bi-check2-circle text-royal me-2"></i>Extempore speaking, debates, essay writing, and seminars</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <p class="small text-muted mb-2">
                        The institution regularly invites eminent personalities across Science, Arts, and Commerce to deliver expert guest lectures, alongside indoor &amp; outdoor sports events.
                    </p>
                    <a href="<?= e(url('gallery.php')) ?>" class="btn btn-royal btn-sm mt-2">
                        <i class="bi bi-images me-1"></i> View Event Photos in Gallery
                    </a>
                </div>
            </div>
        </div>

        <!-- Alumni Section -->
        <div id="alumni" class="row g-4 align-items-center">
            <div class="col-lg-6">
                <span class="section-kicker">Alumni Connect</span>
                <h2 class="section-title">Alumni Meets &amp; Educator Network</h2>
                <div class="title-accent mb-4"></div>
                <p>
                    Since the first batch commenced in 1984, Y.V. Rao Siddhartha College of Education has trained thousands of teachers serving across schools and educational institutions. Our Alumni Meets bring together former batches, faculty, and current trainees to share classroom experiences and professional guidance.
                </p>
                <a href="<?= e(url('contact.php')) ?>" class="btn btn-outline-primary">
                    Connect with Alumni Office <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6">
                        <a href="<?= e(asset('images/gal/Alumni Meet.jpg')) ?>"
                           class="gallery-tile d-block"
                           data-lightbox="true"
                           data-src="<?= e(asset('images/gal/Alumni Meet.jpg')) ?>"
                           data-title="Alumni Meet Celebration">
                            <img src="<?= e(asset('images/thumbnails/yv/Alumni Meet.jpg')) ?>" alt="Alumni Meet" loading="lazy">
                            <div class="gallery-tile-overlay">
                                <span class="small fw-semibold"><i class="bi bi-zoom-in me-1"></i>Alumni Meet</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="<?= e(asset('images/gal/2nd Alumni meet.jpg')) ?>"
                           class="gallery-tile d-block"
                           data-lightbox="true"
                           data-src="<?= e(asset('images/gal/2nd Alumni meet.jpg')) ?>"
                           data-title="2nd Alumni Meet">
                            <img src="<?= e(asset('images/thumbnails/yv/2nd Alumni meet.jpg')) ?>" alt="2nd Alumni Meet" loading="lazy">
                            <div class="gallery-tile-overlay">
                                <span class="small fw-semibold"><i class="bi bi-zoom-in me-1"></i>2nd Alumni Meet</span>
                            </div>
                        </a>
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
