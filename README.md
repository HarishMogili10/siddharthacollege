# Y.V. Rao Siddhartha College of Education — Website (PHP)

Redesigned, responsive Core PHP + Bootstrap 5 website for **Y.V. Rao Siddhartha College of Education** (Kanuru, Vijayawada - 520007, Andhra Pradesh), sponsored by **Siddhartha Academy of General & Technical Education**, approved by **NCTE**, and permanently affiliated to **Krishna University**.

## Project Structure

- `index.php` — Redesigned homepage (Hero, College Heritage, Academic Programs, Institutional Pillars, Methodologies, Campus Facilities, Results & Placements, Gallery Preview, Events & Updates, Principal & Recognition, Admissions CTA)
- `about-college.php` — College history, Siddhartha Academy background, inauguration milestones, vision, mission, and affiliation
- `principal.php` — Principal Dr. Smt. S. Seshasree's profile, research, authored books, and workshops
- `academics.php` — Two-year B.Ed. programme, pedagogy methodologies, ICT/PGDCA & JKC training, curricula links
- `admissions.php` — AP Ed.CET admission process, Convener/Management quota distribution, eligibility norms, and fee structure
- `disclosure.php` — Statutory Mandatory Disclosures (Governance Board, College Committee, Courses, Fees, Instructional Area)
- `faculty.php` — Searchable and filterable directory of Principal, B.Ed. Staff, M.Ed. Staff, and Non-Teaching Staff
- `laboratories.php` — Campus Building, Central & Digital Library, Computer Lab, EdTech Lab, Science/Language/Maths/Social/SUPW Labs, and Playground
- `results.php` — University Examination Results and Gold Medalists / Prize Winners
- `studentslist.php` — Batch-wise B.Ed. & M.Ed. student list PDFs and NCTE information
- `download.php` — NCTE & Krishna University Orders, Curricula, Academic Calendars, and Student Lists
- `gallery.php` — Filterable Campus Photo Gallery with interactive Lightbox modal
- `events.php` — Campus events, co-curricular activities, and Alumni Meet highlights
- `contact.php` — Google Map, contact details, and CSRF-protected enquiry form
- `includes/` — Shared `config.php`, `functions.php`, `data.php`, `header.php`, `navbar.php`, `footer.php`, `lightbox.php`
- `assets/` — Custom design system (`assets/css/style.css`) and interactive UI script (`assets/js/script.js`)
- `images/`, `Staff/`, `downloads/` — Verified institutional photos, staff portraits, and official PDFs

## Running Locally (XAMPP / PHP)

1. Place the project in `C:\xampp\htdocs\yvrao`.
2. Start Apache in XAMPP Control Panel and visit `http://localhost/yvrao/`.
3. Or run with PHP built-in server: `php -S 127.0.0.1:8085` and open `http://127.0.0.1:8085/`.
