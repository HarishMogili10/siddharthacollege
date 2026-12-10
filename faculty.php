<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$page_title = 'Faculty Profiles';
$page_description = 'Meet the Principal, B.Ed. teaching faculty, M.Ed. faculty, and non-teaching staff of Y.V. Rao Siddhartha College of Education, Vijayawada.';

$faculty = get_faculty_data();

$groups = [
    ['key' => 'principal', 'title' => 'Principal', 'subtitle' => 'Head of Institution & Academic Leadership', 'members' => $faculty['principal']],
    ['key' => 'bed', 'title' => 'B.Ed. Teaching Faculty', 'subtitle' => 'Methodology Lecturers, Librarian, Fine Arts Instructor & Physical Director', 'members' => $faculty['bed']],
    ['key' => 'med', 'title' => 'M.Ed. Faculty', 'subtitle' => 'Postgraduate Education Faculty & Research Mentors', 'members' => $faculty['med']],
    ['key' => 'non_teaching', 'title' => 'Non-Teaching & Administrative Staff', 'subtitle' => 'Office, Laboratory & Campus Support Team', 'members' => $faculty['non_teaching']],
];

include __DIR__ . '/includes/header.php';

render_page_banner(
    'Faculty & Staff Directory',
    'Experienced educators, researchers, and administrative staff dedicated to mentoring future school teachers.',
    [
        ['label' => 'Academics', 'url' => 'academics.php'],
        ['label' => 'Faculty Profiles'],
    ],
    'images/team001.jpg'
);
?>

<section class="section-pad">
    <div class="container">
        <!-- Filter & Search Toolbar -->
        <div class="academic-card p-3 p-md-4 mb-5">
            <div class="row g-3 align-items-center">
                <div class="col-lg-7">
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-royal btn-sm active" data-faculty-filter="all">All Staff</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-faculty-filter="principal">Principal (<?= count($faculty['principal']) ?>)</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-faculty-filter="bed">B.Ed. Staff (<?= count($faculty['bed']) ?>)</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-faculty-filter="med">M.Ed. Staff (<?= count($faculty['med']) ?>)</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-faculty-filter="non_teaching">Non-Teaching (<?= count($faculty['non_teaching']) ?>)</button>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="search" id="facultySearchInput" class="form-control" placeholder="Search by name, qualification, designation, or subject..." aria-label="Search faculty">
                    </div>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div id="facultyEmptyState" class="alert alert-light border text-center py-4 d-none">
            <i class="bi bi-search fs-3 text-muted d-block mb-2"></i>
            No staff members matched your search. Clear the filter to view all faculty profiles.
        </div>

        <?php foreach ($groups as $group): ?>
            <div class="mb-5" data-faculty-group="<?= e($group['key']) ?>">
                <div class="mb-4">
                    <h2 class="h3 fw-bold text-navy mb-1"><?= e($group['title']) ?></h2>
                    <p class="small text-muted mb-2"><?= e($group['subtitle']) ?></p>
                    <div class="title-accent"></div>
                </div>

                <div class="row g-4">
                    <?php foreach ($group['members'] as $member): ?>
                        <?php
                        $searchBlob = implode(' ', [
                            $member['name'],
                            $member['qualification'],
                            $member['designation'],
                            $member['subject'],
                        ]);
                        ?>
                        <div class="col-lg-6"
                             data-faculty-card
                             data-category="<?= e($group['key']) ?>"
                             data-search="<?= e($searchBlob) ?>">
                            <div class="faculty-card p-3 p-sm-4">
                                <div class="d-flex flex-column flex-sm-row gap-3 gap-sm-4">
                                    <div class="faculty-photo-wrap mx-auto mx-sm-0">
                                        <img src="<?= e(asset($member['photo'])) ?>" alt="<?= e($member['name']) ?>" class="faculty-photo" loading="lazy">
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-1">
                                            <h3 class="h5 fw-bold text-navy mb-0"><?= e($member['name']) ?></h3>
                                            <span class="badge bg-primary-subtle text-primary"><?= e($member['designation']) ?></span>
                                        </div>
                                        <p class="small text-royal fw-semibold mb-2"><?= e($member['qualification']) ?></p>

                                        <ul class="list-unstyled faculty-meta-list text-muted mb-0">
                                            <li><strong>Subject / Area:</strong> <?= e($member['subject']) ?></li>
                                            <li><strong>Date of Birth:</strong> <?= e($member['dob']) ?></li>
                                            <li><strong>Date of Joining:</strong> <?= e($member['doj']) ?></li>
                                            <li><strong>Total Experience:</strong> <?= e($member['experience']) ?></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
