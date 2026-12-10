<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Contact Us';
$page_description = 'Contact Y.V. Rao Siddhartha College of Education, Kanuru, Vijayawada - 520007. Phone: 0866-2583313, 8074468544. Email: yvraosiddhartha@gmail.com.';

$errors = [];
$successMessage = '';
$formData = [
    'name' => '',
    'email' => '',
    'phone' => '',
    'address' => '',
    'message' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your form session expired. Please refresh and submit again.';
    } else {
        $formData['name'] = trim((string) ($_POST['name'] ?? ''));
        $formData['email'] = trim((string) ($_POST['email'] ?? ''));
        $formData['phone'] = trim((string) ($_POST['phone'] ?? ''));
        $formData['address'] = trim((string) ($_POST['address'] ?? ''));
        $formData['message'] = trim((string) ($_POST['message'] ?? ''));

        if ($formData['name'] === '' || mb_strlen($formData['name']) < 2) {
            $errors[] = 'Please enter your full name.';
        }
        if ($formData['email'] === '' || !filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }
        if ($formData['phone'] === '' || !preg_match('/^[0-9+\-\s]{10,15}$/', $formData['phone'])) {
            $errors[] = 'Please enter a valid 10-digit contact number.';
        }
        if ($formData['message'] === '' || mb_strlen($formData['message']) < 5) {
            $errors[] = 'Please enter your enquiry message.';
        }

        if (empty($errors)) {
            $storageDir = __DIR__ . '/storage';
            if (!is_dir($storageDir)) {
                @mkdir($storageDir, 0755, true);
            }
            $htaccessFile = $storageDir . '/.htaccess';
            if (!file_exists($htaccessFile)) {
                @file_put_contents($htaccessFile, "Require all denied\n");
            }

            $entry = [
                'submitted_at' => date('c'),
                'name' => $formData['name'],
                'email' => $formData['email'],
                'phone' => $formData['phone'],
                'address' => $formData['address'],
                'message' => $formData['message'],
            ];

            $saved = @file_put_contents(
                $storageDir . '/enquiries.log',
                json_encode($entry, JSON_UNESCAPED_UNICODE) . PHP_EOL,
                FILE_APPEND | LOCK_EX
            );

            if ($saved !== false) {
                $successMessage = 'Thank you, ' . $formData['name'] . '. Your enquiry has been recorded. For immediate assistance, please call ' . PHONE_PRIMARY . ' or ' . PHONE_SECONDARY . '.';
                $formData = ['name' => '', 'email' => '', 'phone' => '', 'address' => '', 'message' => ''];
            } else {
                $errors[] = 'We could not save your enquiry right now. Please reach us directly at ' . COLLEGE_EMAIL . ' or ' . PHONE_PRIMARY . '.';
            }
        }
    }
}

include __DIR__ . '/includes/header.php';

render_page_banner(
    'Contact Us',
    'Reach our administrative office in Kanuru, Vijayawada for admissions, academic enquiries, and official correspondence.',
    [
        ['label' => 'Contact Us'],
    ],
    'images/contactr.jpg'
);
?>

<section class="section-pad">
    <div class="container">
        <!-- Map -->
        <div class="academic-card p-2 mb-5">
            <div class="ratio ratio-21x9 rounded-3 overflow-hidden" style="min-height: 280px;">
                <iframe src="<?= e(GOOGLE_MAPS_EMBED) ?>"
                        title="Y.V. Rao Siddhartha College of Education Location Map"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>

        <div class="row g-4">
            <!-- Address & Details -->
            <div class="col-lg-5">
                <div class="academic-card p-4 p-md-5 bg-light-academic h-100">
                    <span class="section-kicker">Campus Address</span>
                    <h2 class="h4 fw-bold text-navy mb-3"><?= e(COLLEGE_NAME) ?></h2>
                    <div class="title-accent mb-4"></div>

                    <div class="d-flex flex-column gap-4 small">
                        <div class="d-flex gap-3">
                            <span class="icon-badge"><i class="bi bi-geo-alt-fill"></i></span>
                            <div>
                                <div class="fw-bold text-navy mb-1">College Address</div>
                                <div class="text-muted">
                                    <?= e(COLLEGE_ADDRESS_LINE1) ?>,<br>
                                    <?= e(COLLEGE_ADDRESS_LINE2) ?>,<br>
                                    <?= e(COLLEGE_ADDRESS_STATE) ?>.
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <span class="icon-badge"><i class="bi bi-telephone-fill"></i></span>
                            <div>
                                <div class="fw-bold text-navy mb-1">Phone Numbers</div>
                                <div><a href="tel:08662583313"><?= e(PHONE_PRIMARY) ?></a></div>
                                <div><a href="tel:8074468544"><?= e(PHONE_SECONDARY) ?></a></div>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <span class="icon-badge"><i class="bi bi-envelope-fill"></i></span>
                            <div>
                                <div class="fw-bold text-navy mb-1">Email Address</div>
                                <div><a href="mailto:<?= e(COLLEGE_EMAIL) ?>"><?= e(COLLEGE_EMAIL) ?></a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Enquiry Form -->
            <div class="col-lg-7">
                <div class="academic-card p-4 p-md-5 h-100">
                    <span class="section-kicker">Send a Message</span>
                    <h2 class="h4 fw-bold text-navy mb-3">Admissions &amp; General Enquiry Form</h2>
                    <div class="title-accent mb-4"></div>

                    <?php if ($successMessage !== ''): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i><?= e($successMessage) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0 ps-3 small">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= e($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="<?= e(url('contact.php')) ?>" method="POST" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="contactName" class="form-label fw-semibold small text-navy">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="contactName" name="name" value="<?= e($formData['name']) ?>" required placeholder="Enter your full name">
                            </div>
                            <div class="col-md-6">
                                <label for="contactEmail" class="form-label fw-semibold small text-navy">E-mail Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="contactEmail" name="email" value="<?= e($formData['email']) ?>" required placeholder="you@example.com">
                            </div>
                            <div class="col-md-6">
                                <label for="contactPhone" class="form-label fw-semibold small text-navy">Contact No. <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" id="contactPhone" name="phone" value="<?= e($formData['phone']) ?>" maxlength="15" required placeholder="10-digit mobile number">
                            </div>
                            <div class="col-md-6">
                                <label for="contactAddress" class="form-label fw-semibold small text-navy">Address / City</label>
                                <input type="text" class="form-control" id="contactAddress" name="address" value="<?= e($formData['address']) ?>" placeholder="City / District">
                            </div>
                            <div class="col-12">
                                <label for="contactMessage" class="form-label fw-semibold small text-navy">Message <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="contactMessage" name="message" rows="4" required placeholder="Write your admission or general enquiry..."><?= e($formData['message']) ?></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-royal px-4 py-2">
                                    <i class="bi bi-send-fill me-2"></i>Submit Enquiry
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
