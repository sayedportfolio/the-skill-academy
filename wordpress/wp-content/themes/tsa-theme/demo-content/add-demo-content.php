<?php
/**
 * Add Demo Content to WordPress — Robust Version
 *
 * Creates all demo content using WordPress APIs (wp_insert_post, update_post_meta, etc.)
 * instead of direct SQL. Handles duplicates, validation, and proper error reporting.
 *
 * Usage: php wordpress/wp-content/themes/tsa-theme/demo-content/add-demo-content.php
 */

// Must run from CLI
if (php_sapi_name() !== 'cli') {
    fwrite(STDERR, "Error: This script must be run from CLI.\n");
    exit(1);
}

// Bootstrap WordPress
$wp_load_path = 'C:/xampp/htdocs/the-skill-academy/wordpress/wp-load.php';
if (!file_exists($wp_load_path)) {
    fwrite(STDERR, "Error: Cannot find wp-load.php at {$wp_load_path}\n");
    exit(1);
}
require_once $wp_load_path;

if (!function_exists('wp_insert_post')) {
    fwrite(STDERR, "Error: WordPress not loaded properly.\n");
    exit(1);
}

echo "=== The Skill Academy — Demo Content Setup ===\n\n";

/**
 * Check if a post with given slug and type already exists
 */
function post_exists_by_slug(string $slug, string $post_type): ?int {
    global $wpdb;
    $table = $wpdb->prefix . 'posts';
    return (int) $wpdb->get_var($wpdb->prepare(
        "SELECT ID FROM $table WHERE post_name = %s AND post_type = %s AND post_status != 'trash' LIMIT 1",
        $slug, $post_type
    ));
}

/**
 * Safely create or update a post
 */
function create_or_update_post(array $post_data, array $meta = []): ?int {
    $slug = $post_data['post_name'] ?? sanitize_title($post_data['post_title'] ?? '');
    $post_type = $post_data['post_type'] ?? 'post';

    $existing_id = post_exists_by_slug($slug, $post_type);

    if ($existing_id) {
        // Update existing
        $post_data['ID'] = $existing_id;
        $result = wp_update_post($post_data, true);
        if (is_wp_error($result)) {
            echo "  ⚠ Update failed for '{$post_data['post_title']}': {$result->get_error_message()}\n";
            return null;
        }
        echo "  ↻ Updated: {$post_data['post_title']} (ID: {$existing_id})\n";
        $post_id = $existing_id;
    } else {
        // Create new
        $result = wp_insert_post($post_data, true);
        if (is_wp_error($result)) {
            echo "  ✗ Create failed for '{$post_data['post_title']}': {$result->get_error_message()}\n";
            return null;
        }
        echo "  ✓ Created: {$post_data['post_title']} (ID: {$result})\n";
        $post_id = $result;
    }

    // Add/update meta
    foreach ($meta as $key => $value) {
        update_post_meta($post_id, $key, $value);
    }

    return $post_id;
}

/**
 * Create a term if it doesn't exist
 */
function create_term_if_not_exists(string $taxonomy, string $name, string $slug = ''): ?int {
    if (term_exists($slug ?: sanitize_title($name), $taxonomy)) {
        return null;
    }
    $result = wp_insert_term($name, $taxonomy, ['slug' => $slug ?: sanitize_title($name)]);
    if (is_wp_error($result)) {
        echo "  ✗ Term creation failed for '$name' ($taxonomy): {$result->get_error_message()}\n";
        return null;
    }
    return (int) $result['term_id'];
}

/**
 * Assign terms to post
 */
function assign_terms(int $post_id, string $taxonomy, array $term_names): void {
    $term_ids = [];
    foreach ($term_names as $name) {
        $term = term_exists(sanitize_title($name), $taxonomy);
        if ($term) {
            $term_ids[] = (int) $term['term_id'];
        }
    }
    if ($term_ids) {
        wp_set_object_terms($post_id, $term_ids, $taxonomy);
    }
}

// ============================================================
// MAIN EXECUTION
// ============================================================

$created = [];
$errors = 0;

// ------------------------------------------------------------------
// 1. PAGES
// ------------------------------------------------------------------
echo "\n--- Creating Pages ---\n";

$pages = [
    [
        'post_title'   => 'Home',
        'post_name'    => 'home',
        'post_content' => '<h1>Welcome to The Skill Academy</h1><p>Empowering learners with industry-relevant skills.</p>',
        'post_excerpt' => 'Skill Academy homepage',
        'post_type'    => 'page',
        'post_status'  => 'publish',
    ],
    [
        'post_title'   => 'About Us',
        'post_name'    => 'about',
        'post_content' => '<h1>About The Skill Academy</h1><p>We are committed to delivering quality education through innovative learning methods.</p>',
        'post_excerpt' => 'About the academy',
        'post_type'    => 'page',
        'post_status'  => 'publish',
    ],
    [
        'post_title'   => 'Courses',
        'post_name'    => 'courses',
        'post_content' => '<h1>Our Courses</h1><p>Explore our comprehensive course offerings designed by industry experts.</p>',
        'post_excerpt' => 'Browse our courses',
        'post_type'    => 'page',
        'post_status'  => 'publish',
    ],
    [
        'post_title'   => 'Career & Updates',
        'post_name'    => 'career-updates',
        'post_content' => '<h1>Career & Updates</h1><p>Latest job opportunities, career advice, and industry news.</p>',
        'post_excerpt' => 'Career resources',
        'post_type'    => 'page',
        'post_status'  => 'publish',
    ],
    [
        'post_title'   => 'Contact Us',
        'post_name'    => 'contact',
        'post_content' => '<h1>Contact Us</h1><p>Get in touch with our team for any inquiries.</p>',
        'post_excerpt' => 'Contact page',
        'post_type'    => 'page',
        'post_status'  => 'publish',
    ],
    [
        'post_title'   => 'Blog',
        'post_name'    => 'blog',
        'post_content' => '<h1>Blog</h1><p>Latest news and updates from The Skill Academy.</p>',
        'post_excerpt' => 'Blog posts',
        'post_type'    => 'page',
        'post_status'  => 'publish',
    ],
];

$page_ids = [];
foreach ($pages as $page) {
    $id = create_or_update_post($page);
    if ($id) {
        $page_ids[$page['post_name']] = $id;
    } else {
        $errors++;
    }
}

// Set homepage and blog page options
if (isset($page_ids['home'], $page_ids['blog'])) {
    update_option('show_on_front', 'page');
    update_option('page_on_front', $page_ids['home']);
    update_option('page_for_posts', $page_ids['blog']);
    echo "  ✓ Homepage set to 'Home' (ID: {$page_ids['home']}), Blog page set to 'Blog' (ID: {$page_ids['blog']})\n";
}

// ------------------------------------------------------------------
// 2. COURSES (tsa_course)
// ------------------------------------------------------------------
// Approved courses per SITEMAP v1.3 — placeholder content only.
// Do NOT invent facts: duration, fees, syllabus, etc. are marked as [TBD - awaiting owner input].
echo "\n--- Creating Courses ---\n";

$courses = [
    [
        'post_title'   => 'CITA',
        'post_name'    => 'cita',
        'post_content' => '<h2>CITA</h2><p>[Course description placeholder - awaiting approved content]</p>',
        'post_excerpt' => 'Certificate in Information Technology Applications — placeholder.',
        'post_type'    => 'tsa_course',
        'post_status'  => 'publish',
        'meta'         => [
            '_tsa_course_duration'       => '[TBD]',
            '_tsa_course_delivery_mode'  => '[TBD]',
            '_tsa_course_location'       => '[TBD]',
            '_tsa_course_audience'       => '[TBD]',
            '_tsa_course_eligibility'    => '[TBD]',
            '_tsa_course_prerequisites'  => '[TBD]',
            '_tsa_course_schedule'       => '[TBD]',
            '_tsa_course_certificate'    => '[TBD]',
            '_tsa_course_fee'            => '[TBD]',
        ],
    ],
    [
        'post_title'   => 'DITA',
        'post_name'    => 'dita',
        'post_content' => '<h2>DITA</h2><p>[Course description placeholder - awaiting approved content]</p>',
        'post_excerpt' => 'Diploma in Information Technology Applications — placeholder.',
        'post_type'    => 'tsa_course',
        'post_status'  => 'publish',
        'meta'         => [
            '_tsa_course_duration'       => '[TBD]',
            '_tsa_course_delivery_mode'  => '[TBD]',
            '_tsa_course_location'       => '[TBD]',
            '_tsa_course_audience'       => '[TBD]',
            '_tsa_course_eligibility'    => '[TBD]',
            '_tsa_course_prerequisites'  => '[TBD]',
            '_tsa_course_schedule'       => '[TBD]',
            '_tsa_course_certificate'    => '[TBD]',
            '_tsa_course_fee'            => '[TBD]',
        ],
    ],
    [
        'post_title'   => 'Diploma in AI',
        'post_name'    => 'diploma-in-ai',
        'post_content' => '<h2>Diploma in AI</h2><p>[Course description placeholder - awaiting approved content]</p>',
        'post_excerpt' => 'Diploma in Artificial Intelligence — placeholder.',
        'post_type'    => 'tsa_course',
        'post_status'  => 'publish',
        'meta'         => [
            '_tsa_course_duration'       => '[TBD]',
            '_tsa_course_delivery_mode'  => '[TBD]',
            '_tsa_course_location'       => '[TBD]',
            '_tsa_course_audience'       => '[TBD]',
            '_tsa_course_eligibility'    => '[TBD]',
            '_tsa_course_prerequisites'  => '[TBD]',
            '_tsa_course_schedule'       => '[TBD]',
            '_tsa_course_certificate'    => '[TBD]',
            '_tsa_course_fee'            => '[TBD]',
        ],
    ],
    [
        'post_title'   => 'Tally',
        'post_name'    => 'tally',
        'post_content' => '<h2>Tally</h2><p>[Course description placeholder - awaiting approved content]</p>',
        'post_excerpt' => 'Tally accounting software course — placeholder.',
        'post_type'    => 'tsa_course',
        'post_status'  => 'publish',
        'meta'         => [
            '_tsa_course_duration'       => '[TBD]',
            '_tsa_course_delivery_mode'  => '[TBD]',
            '_tsa_course_location'       => '[TBD]',
            '_tsa_course_audience'       => '[TBD]',
            '_tsa_course_eligibility'    => '[TBD]',
            '_tsa_course_prerequisites'  => '[TBD]',
            '_tsa_course_schedule'       => '[TBD]',
            '_tsa_course_certificate'    => '[TBD]',
            '_tsa_course_fee'            => '[TBD]',
        ],
    ],
    [
        'post_title'   => 'Freelancing',
        'post_name'    => 'freelancing',
        'post_content' => '<h2>Freelancing</h2><p>[Course description placeholder - awaiting approved content]</p>',
        'post_excerpt' => 'Freelancing skills and career building — placeholder.',
        'post_type'    => 'tsa_course',
        'post_status'  => 'publish',
        'meta'         => [
            '_tsa_course_duration'       => '[TBD]',
            '_tsa_course_delivery_mode'  => '[TBD]',
            '_tsa_course_location'       => '[TBD]',
            '_tsa_course_audience'       => '[TBD]',
            '_tsa_course_eligibility'    => '[TBD]',
            '_tsa_course_prerequisites'  => '[TBD]',
            '_tsa_course_schedule'       => '[TBD]',
            '_tsa_course_certificate'    => '[TBD]',
            '_tsa_course_fee'            => '[TBD]',
        ],
    ],
    [
        'post_title'   => 'Digital Marketing',
        'post_name'    => 'digital-marketing',
        'post_content' => '<h2>Digital Marketing</h2><p>[Course description placeholder - awaiting approved content]</p>',
        'post_excerpt' => 'Digital Marketing course — placeholder.',
        'post_type'    => 'tsa_course',
        'post_status'  => 'publish',
        'meta'         => [
            '_tsa_course_duration'       => '[TBD]',
            '_tsa_course_delivery_mode'  => '[TBD]',
            '_tsa_course_location'       => '[TBD]',
            '_tsa_course_audience'       => '[TBD]',
            '_tsa_course_eligibility'    => '[TBD]',
            '_tsa_course_prerequisites'  => '[TBD]',
            '_tsa_course_schedule'       => '[TBD]',
            '_tsa_course_certificate'    => '[TBD]',
            '_tsa_course_fee'            => '[TBD]',
        ],
    ],
    [
        'post_title'   => 'Web Development',
        'post_name'    => 'web-development',
        'post_content' => '<h2>Web Development</h2><p>[Course description placeholder - awaiting approved content]</p>',
        'post_excerpt' => 'Web Development course — placeholder.',
        'post_type'    => 'tsa_course',
        'post_status'  => 'publish',
        'meta'         => [
            '_tsa_course_duration'       => '[TBD]',
            '_tsa_course_delivery_mode'  => '[TBD]',
            '_tsa_course_location'       => '[TBD]',
            '_tsa_course_audience'       => '[TBD]',
            '_tsa_course_eligibility'    => '[TBD]',
            '_tsa_course_prerequisites'  => '[TBD]',
            '_tsa_course_schedule'       => '[TBD]',
            '_tsa_course_certificate'    => '[TBD]',
            '_tsa_course_fee'            => '[TBD]',
        ],
    ],
    [
        'post_title'   => 'Mobile App Development',
        'post_name'    => 'mobile-app-development',
        'post_content' => '<h2>Mobile App Development</h2><p>[Course description placeholder - awaiting approved content]</p>',
        'post_excerpt' => 'Mobile App Development course — placeholder.',
        'post_type'    => 'tsa_course',
        'post_status'  => 'publish',
        'meta'         => [
            '_tsa_course_duration'       => '[TBD]',
            '_tsa_course_delivery_mode'  => '[TBD]',
            '_tsa_course_location'       => '[TBD]',
            '_tsa_course_audience'       => '[TBD]',
            '_tsa_course_eligibility'    => '[TBD]',
            '_tsa_course_prerequisites'  => '[TBD]',
            '_tsa_course_schedule'       => '[TBD]',
            '_tsa_course_certificate'    => '[TBD]',
            '_tsa_course_fee'            => '[TBD]',
        ],
    ],
];

$course_ids = [];
foreach ($courses as $course) {
    $meta = $course['meta'] ?? [];
    unset($course['meta']);
    $id = create_or_update_post($course, $meta);
    if ($id) {
        $course_ids[] = $id;
    } else {
        $errors++;
    }
}

// ------------------------------------------------------------------
// 3. NEWS (tsa_news)
// ------------------------------------------------------------------
echo "\n--- Creating News Items ---\n";

$news_items = [
    [
        'post_title'   => 'The Skill Academy Partners with TechBridge for New Initiative',
        'post_name'    => 'techbridge-partnership',
        'post_content' => '<p><strong>DHAKA, Bangladesh</strong> – The Skill Academy is proud to announce a new partnership with TechBridge Foundation to bring technology education to underserved communities across the country.</p><p>The three-year initiative will train 500 young professionals in digital skills, with the first cohort launching in March 2024.</p>',
        'post_excerpt' => 'New partnership announced to bring tech education to underserved communities.',
        'post_type'    => 'tsa_news',
        'post_status'  => 'publish',
        'post_date'    => '2024-01-14 10:00:00',
        'meta'         => [
            '_tsa_news_source_name'    => 'Tech News Daily',
            '_tsa_news_source_url'     => 'https://technews.example.com/partnership',
            '_tsa_news_original_date'  => '2024-01-15',
            '_tsa_news_verified_at'    => '2024-01-16',
        ],
    ],
    [
        'post_title'   => 'Bangladesh IT Sector Growth Surpasses Expectations',
        'post_name'    => 'it-sector-growth',
        'post_content' => '<p>New government data reveals the IT sector in Bangladesh has grown by 25% year-over-year, exceeding initial projections.</p><p>The growth is attributed to increased investment in digital infrastructure and skills development programs.</p>',
        'post_excerpt' => 'Bangladesh IT sector growth has surpassed expectations with 25% YoY growth.',
        'post_type'    => 'tsa_news',
        'post_status'  => 'publish',
        'post_date'    => '2024-01-13 10:00:00',
        'meta'         => [
            '_tsa_news_source_name'    => 'BD Daily Times',
            '_tsa_news_source_url'     => 'https://bddaily.example.com/it-growth-2024',
            '_tsa_news_original_date'  => '2024-01-10',
            '_tsa_news_verified_at'    => '2024-01-11',
        ],
    ],
    [
        'post_title'   => 'New Remote Work Policy Announced by Ministry of IT',
        'post_name'    => 'remote-work-policy',
        'post_content' => '<p>The Ministry of Information Technology has released new guidelines supporting remote and hybrid work arrangements for the tech sector.</p><p>The policy aims to improve work-life balance and attract international talent to Bangladesh.</p>',
        'post_excerpt' => 'Government announces supportive remote work policies for IT sector.',
        'post_type'    => 'tsa_news',
        'post_status'  => 'publish',
        'post_date'    => '2024-01-12 10:00:00',
        'meta'         => [
            '_tsa_news_source_name'    => 'Government Gazette',
            '_tsa_news_source_url'     => 'https://gov.bd/it-remote-policy',
            '_tsa_news_original_date'  => '2024-01-05',
            '_tsa_news_verified_at'    => '2024-01-06',
        ],
    ],
];

foreach ($news_items as $news) {
    $meta = $news['meta'] ?? [];
    unset($news['meta']);
    $id = create_or_update_post($news, $meta);
    if (!$id) $errors++;
}

// ------------------------------------------------------------------
// 4. JOBS (tsa_job)
// ------------------------------------------------------------------
echo "\n--- Creating Jobs ---\n";

$jobs = [
    [
        'post_title'   => 'Junior Software Developer',
        'post_name'    => 'junior-software-developer',
        'post_content' => '<h2>Junior Software Developer</h2><p>Join our growing engineering team and work on cutting-edge projects.</p><p><strong>Responsibilities:</strong></p><ul><li>Develop and maintain web applications</li><li>Collaborate with senior developers</li><li>Write clean, testable code</li></ul>',
        'post_excerpt' => 'Entry-level position for aspiring software developers.',
        'post_type'    => 'tsa_job',
        'post_status'  => 'publish',
        'post_date'    => '2024-01-11 10:00:00',
        'meta'         => [
            '_tsa_job_employer'     => 'TechNova Solutions Ltd.',
            '_tsa_job_role'         => 'Junior Software Developer',
            '_tsa_job_location'     => 'Dhaka, Bangladesh',
            '_tsa_job_work_mode'    => 'Hybrid',
            '_tsa_job_eligibility'  => 'BS/BCSE degree in CS or related field. Experience with JavaScript, React, Node.js preferred but not mandatory.',
            '_tsa_job_vacancies'    => '3 positions',
            '_tsa_job_deadline'     => '2024-02-28',
            '_tsa_job_status'       => 'Open',
            '_tsa_job_source_name'  => 'BD Jobs Portal',
            '_tsa_job_source_url'   => 'https://bdjobs.com/job/12345',
            '_tsa_job_verified_at'  => '2024-01-20',
        ],
    ],
    [
        'post_title'   => 'Digital Marketing Specialist',
        'post_name'    => 'digital-marketing-specialist',
        'post_content' => '<h2>Digital Marketing Specialist</h2><p>We seek a creative Digital Marketing Specialist to drive our online presence and grow our audience.</p><p><strong>What you will do:</strong></p><ul><li>Develop and execute digital marketing campaigns</li><li>Manage social media channels</li><li>Analyze campaign performance metrics</li></ul>',
        'post_excerpt' => 'Seeking a creative marketer to drive our digital presence.',
        'post_type'    => 'tsa_job',
        'post_status'  => 'publish',
        'post_date'    => '2024-01-10 10:00:00',
        'meta'         => [
            '_tsa_job_employer'     => 'MarketLeaders Agency',
            '_tsa_job_role'         => 'Digital Marketing Specialist',
            '_tsa_job_location'     => 'Chattogram, Bangladesh',
            '_tsa_job_work_mode'    => 'In-person',
            '_tsa_job_eligibility'  => 'Minimum 2 years of experience in digital marketing. Proficiency in Google Ads, Facebook Ads, and analytics tools.',
            '_tsa_job_vacancies'    => '2 positions',
            '_tsa_job_deadline'     => '2024-02-15',
            '_tsa_job_status'       => 'Open',
            '_tsa_job_source_name'  => 'LinkedIn Jobs',
            '_tsa_job_source_url'   => 'https://linkedin.com/jobs/67890',
            '_tsa_job_verified_at'  => '2024-01-18',
        ],
    ],
    [
        'post_title'   => 'Data Analyst Intern',
        'post_name'    => 'data-analyst-intern',
        'post_content' => '<h2>Data Analyst Intern</h2><p>Join our data analytics team and gain hands-on experience with real business data.</p><p><strong>Internship Benefits:</strong></p><ul><li>Mentorship from senior data scientists</li><li>Hands-on project experience</li><li>Potential for full-time offer</li></ul>',
        'post_excerpt' => 'Data analyst internship with mentorship and growth opportunities.',
        'post_type'    => 'tsa_job',
        'post_status'  => 'publish',
        'post_date'    => '2024-01-09 10:00:00',
        'meta'         => [
            '_tsa_job_employer'     => 'DataInsight Analytics',
            '_tsa_job_role'         => 'Data Analyst Intern',
            '_tsa_job_location'     => 'Remote',
            '_tsa_job_work_mode'    => 'Remote',
            '_tsa_job_eligibility'  => 'Currently pursuing degree in Statistics, Mathematics, or related field. Familiarity with Excel and basic SQL.',
            '_tsa_job_vacancies'    => '5 positions',
            '_tsa_job_deadline'     => '2024-02-10',
            '_tsa_job_status'       => 'Open',
            '_tsa_job_source_name'  => 'Internshala',
            '_tsa_job_source_url'   => 'https://internshala.com/internship/data-analyst-56789',
            '_tsa_job_verified_at'  => '2024-01-15',
        ],
    ],
];

foreach ($jobs as $job) {
    $meta = $job['meta'] ?? [];
    unset($job['meta']);
    $id = create_or_update_post($job, $meta);
    if (!$id) $errors++;
}

// ------------------------------------------------------------------
// 5. OPPORTUNITIES (tsa_opportunity)
// ------------------------------------------------------------------
echo "\n--- Creating Career Opportunities ---\n";

$opportunities = [
    [
        'post_title'   => 'Women in Tech Scholarship Program 2024',
        'post_name'    => 'women-in-tech-scholarship-2024',
        'post_content' => '<h2>Women in Tech Scholarship Program 2024</h2><p>A fully-funded scholarship program for women pursuing technology education in Bangladesh.</p><p><strong>Benefits:</strong></p><ul><li>Full tuition coverage for any TSA course</li><li>Monthly stipend of ₹ 5,000</li><li>Mentorship from industry leaders</li><li>Internship placement guarantee</li></ul><p>Applications open until March 31, 2024.</p>',
        'post_excerpt' => 'Fully-funded scholarship for women in technology with stipend and mentorship.',
        'post_type'    => 'tsa_opportunity',
        'post_status'  => 'publish',
        'post_date'    => '2024-01-14 10:00:00',
        'meta'         => [
            '_tsa_opp_provider'       => 'TechBridge Foundation',
            '_tsa_opp_type'           => 'Scholarship',
            '_tsa_opp_location'       => 'Bangladesh (Remote)',
            '_tsa_opp_deadline'       => '2024-03-31',
            '_tsa_opp_status'         => 'Open',
            '_tsa_opp_source_name'    => 'TechBridge Foundation',
            '_tsa_opp_source_url'     => 'https://techbridge.example.com/scholarship',
            '_tsa_opp_verified_at'    => '2024-01-15',
        ],
    ],
    [
        'post_title'   => 'Government ICT Fellowship Program',
        'post_name'    => 'government-ict-fellowship-program',
        'post_content' => '<h2>Government ICT Fellowship Program</h2><p>A prestigious fellowship program by the Ministry of ICT for recent graduates.</p><p><strong>Program Details:</strong></p><ul><li>Duration: 12 months</li><li>Monthly allowance: ₹ 25,000</li><li>Placement in government tech projects</li><li>Certification upon completion</li></ul><p>Open to graduates from 2022 onwards.</p>',
        'post_excerpt' => 'Government ICT fellowship with monthly allowance and project placement.',
        'post_type'    => 'tsa_opportunity',
        'post_status'  => 'publish',
        'post_date'    => '2024-01-10 10:00:00',
        'meta'         => [
            '_tsa_opp_provider'       => 'Ministry of ICT, Bangladesh',
            '_tsa_opp_type'           => 'Fellowship',
            '_tsa_opp_location'       => 'Dhaka, Bangladesh',
            '_tsa_opp_deadline'       => '2024-02-28',
            '_tsa_opp_status'         => 'Open',
            '_tsa_opp_source_name'    => 'ICT Division Portal',
            '_tsa_opp_source_url'     => 'https://ictd.gov.bd/fellowship',
            '_tsa_opp_verified_at'    => '2024-01-12',
        ],
    ],
];

foreach ($opportunities as $opp) {
    $meta = $opp['meta'] ?? [];
    unset($opp['meta']);
    $id = create_or_update_post($opp, $meta);
    if (!$id) $errors++;
}

// ------------------------------------------------------------------
// 6. ARTICLES (tsa_article)
// ------------------------------------------------------------------
echo "\n--- Creating Articles & Guidance ---\n";

$articles = [
    [
        'post_title'   => 'How to Choose the Right Programming Course for Your Career',
        'post_name'    => 'choose-right-programming-course',
        'post_content' => '<h2>How to Choose the Right Programming Course for Your Career</h2><p>With so many programming courses available, making the right choice can be overwhelming. Here\'s a practical guide to help you decide.</p><h3>1. Define Your Career Goals</h3><p>Are you looking to become a web developer, data scientist, mobile app developer, or something else? Different roles require different skill sets.</p><h3>2. Consider Learning Format</h3><p>Online, in-person, or hybrid? Each has pros and cons. Online offers flexibility; in-person provides networking.</p><h3>3. Check Curriculum Relevance</h3><p>Ensure the course teaches current, in-demand technologies. Look for courses updated within the last year.</p><h3>4. Evaluate Instructor Experience</h3><p>Instructors with industry experience bring practical insights that pure academics may lack.</p><h3>5. Review Outcomes</h3><p>Look for job placement rates, portfolio projects, and alumni testimonials.</p>',
        'post_excerpt' => 'A practical guide to selecting the right programming course for your career goals.',
        'post_type'    => 'tsa_article',
        'post_status'  => 'publish',
        'post_date'    => '2024-01-15 10:00:00',
        'meta'         => [
            '_tsa_article_byline'  => 'Abu Sayed, Senior Instructor',
            '_tsa_article_sources' => 'Internal expertise; industry hiring trends 2023-2024',
        ],
    ],
    [
        'post_title'   => 'Building a Tech Portfolio That Gets You Hired',
        'post_name'    => 'building-tech-portfolio-gets-hired',
        'post_content' => '<h2>Building a Tech Portfolio That Gets You Hired</h2><p>Your portfolio is often the first thing employers see. Make it count with these strategies.</p><h3>Quality Over Quantity</h3><p>Three polished projects beat ten half-finished ones. Each project should demonstrate a specific skill.</p><h3>Show Your Process</h3><p>Include problem statements, your approach, challenges faced, and solutions. Employers value thinking process.</p><h3>Deploy Everything</h3><p>Live demos speak louder than GitHub links. Use free hosting (Netlify, Vercel, GitHub Pages) for web projects.</p><h3>Tailor to the Role</h3><p>Highlight projects relevant to the job you\'re applying for. A data science role wants to see data projects.</p><h3>Keep It Updated</h3><p>Refresh your portfolio quarterly. Remove outdated work, add new skills.</p>',
        'post_excerpt' => 'Strategies for creating a compelling tech portfolio that attracts employers.',
        'post_type'    => 'tsa_article',
        'post_status'  => 'publish',
        'post_date'    => '2024-01-12 10:00:00',
        'meta'         => [
            '_tsa_article_byline'  => 'Farhana Rahman, Career Counselor',
            '_tsa_article_sources' => 'Hiring manager interviews; portfolio review best practices',
        ],
    ],
];

foreach ($articles as $article) {
    $meta = $article['meta'] ?? [];
    unset($article['meta']);
    $id = create_or_update_post($article, $meta);
    if (!$id) $errors++;
}

// ------------------------------------------------------------------
// 7. ANNOUNCEMENTS (tsa_announcement)
// ------------------------------------------------------------------
echo "\n--- Creating Institute Announcements ---\n";

$announcements = [
    [
        'post_title'   => 'New Campus Opening in Chattogram - March 2024',
        'post_name'    => 'new-campus-chattogram-march-2024',
        'post_content' => '<h2>New Campus Opening in Chattogram - March 2024</h2><p>We are thrilled to announce the opening of our new campus in Chattogram this March!</p><p><strong>Location:</strong> Agrabad Commercial Area, Chattogram</p><p><strong>Features:</strong></p><ul><li>Modern classrooms with latest tech</li><li>Dedicated lab facilities</li><li>Student lounge and collaboration spaces</li><li>Easy access via public transport</li></ul><p>Courses offered initially: Web Development Fundamentals, Digital Marketing Masterclass.</p><p>Open house: March 15-16, 2024. Everyone welcome!</p>',
        'post_excerpt' => 'Announcing new Chattogram campus opening March 2024 with open house events.',
        'post_type'    => 'tsa_announcement',
        'post_status'  => 'publish',
        'post_date'    => '2024-01-14 10:00:00',
        'meta'         => [
            '_tsa_announcement_type'     => 'Campus Update',
            '_tsa_announcement_priority' => 'High',
            '_tsa_announcement_audience' => 'Public',
        ],
    ],
    [
        'post_title'   => 'Course Schedule Update: Summer 2024 Intake',
        'post_name'    => 'course-schedule-update-summer-2024',
        'post_content' => '<h2>Course Schedule Update: Summer 2024 Intake</h2><p>Important updates to our Summer 2024 course schedule:</p><ul><li><strong>Web Development Fundamentals:</strong> New batch starts May 6 (was April 29)</li><li><strong>Digital Marketing Masterclass:</strong> Additional weekend batch added</li><li><strong>Data Science with Python:</strong> Early bird discount extended to April 15</li></ul><p>All enrolled students have been notified via email. Please check your inbox for details.</p><p>For questions, contact admissions@theskillacademy.example.com</p>',
        'post_excerpt' => 'Summer 2024 course schedule changes: new batch dates, additional weekend batch, extended early bird.',
        'post_type'    => 'tsa_announcement',
        'post_status'  => 'publish',
        'post_date'    => '2024-01-10 10:00:00',
        'meta'         => [
            '_tsa_announcement_type'     => 'Schedule Change',
            '_tsa_announcement_priority' => 'Medium',
            '_tsa_announcement_audience' => 'Students',
        ],
    ],
];

foreach ($announcements as $ann) {
    $meta = $ann['meta'] ?? [];
    unset($ann['meta']);
    $id = create_or_update_post($ann, $meta);
    if (!$id) $errors++;
}

// ------------------------------------------------------------------
// 8. TAXONOMY TERMS (optional - for filtering)
// ------------------------------------------------------------------
echo "\n--- Creating Taxonomy Terms ---\n";

// Course categories
create_term_if_not_exists('tsa_course_category', 'Programming', 'programming');
create_term_if_not_exists('tsa_course_category', 'Marketing', 'marketing');
create_term_if_not_exists('tsa_course_category', 'Data Science', 'data-science');

// News topics
create_term_if_not_exists('tsa_news_topic', 'Industry News', 'industry-news');
create_term_if_not_exists('tsa_news_topic', 'Partnerships', 'partnerships');
create_term_if_not_exists('tsa_news_topic', 'Policy', 'policy');

// Article topics
create_term_if_not_exists('tsa_article_topic', 'Career Guidance', 'career-guidance');
create_term_if_not_exists('tsa_article_topic', 'Skill Development', 'skill-development');

// Assign terms to courses (example)
if (!empty($course_ids)) {
    assign_terms($course_ids[0], 'tsa_course_category', ['Programming']);
    assign_terms($course_ids[1], 'tsa_course_category', ['Marketing']);
    assign_terms($course_ids[2], 'tsa_course_category', ['Data Science']);
}

// ------------------------------------------------------------------
// SUMMARY
// ------------------------------------------------------------------
echo "\n=== Summary ===\n";
echo "Pages:       " . count($page_ids) . " created/updated\n";
echo "Courses:     " . count($course_ids) . " created/updated\n";
echo "News:        " . count($news_items) . " created/updated\n";
echo "Jobs:        " . count($jobs) . " created/updated\n";
echo "Opportunities: " . count($opportunities) . " created/updated\n";
echo "Articles:    " . count($articles) . " created/updated\n";
echo "Announcements: " . count($announcements) . " created/updated\n";

if ($errors > 0) {
    echo "\n⚠ Completed with {$errors} error(s). Check output above.\n";
    exit(1);
} else {
    echo "\n✓ All demo content created successfully!\n";
    echo "\nNext steps:\n";
    echo "  1. Visit your site homepage\n";
    echo "  2. Check Courses page: /courses/\n";
    echo "  3. Check Career & Updates hub: /career-updates/\n";
    echo "  4. Verify individual post URLs work\n";
    echo "  5. Run: wp rewrite flush (if permalinks don't work)\n";
    exit(0);
}