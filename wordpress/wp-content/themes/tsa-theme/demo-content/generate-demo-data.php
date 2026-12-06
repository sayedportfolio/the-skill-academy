<?php
/**
 * Demo Content Generator for The Skill Academy
 *
 * Run this file via CLI: php generate-demo-data.php
 */

// Skip if not CLI
if ( php_sapi_name() !== 'cli' ) {
    wp_die( 'This script can only be run from CLI.' );
}

// Load WordPress
require_once __DIR__ . '/../../../wp-load.php';

echo "=== The Skill Academy Demo Content Generator ===\n\n";

function create_post( $post_data ) {
    $post_id = wp_insert_post( $post_data );
    if ( is_wp_error( $post_id ) ) {
        echo "Error creating post: " . $post_id->get_error_message() . "\n";
        return false;
    }
    echo "  Created: {$post_data['post_title']} (ID: {$post_id})\n";
    return $post_id;
}

function set_post_meta_safe( $post_id, $key, $value ) {
    if ( ! empty( $value ) ) {
        update_post_meta( $post_id, $key, $value );
    }
}

echo "\n--- Creating Pages ---\n";

// Home Page
create_post( [
    'post_title'   => 'The Skill Academy',
    'post_content' => '<h1>Welcome to The Skill Academy</h1><p>Empowering learners with industry-relevant skills.</p>',
    'post_status'  => 'publish',
    'post_type'    => 'page',
    'post_name'    => 'home',
] );

// About Page
create_post( [
    'post_title'   => 'About Us',
    'post_content' => '<h1>About The Skill Academy</h1><p>We are committed to delivering quality education.</p>',
    'post_status'  => 'publish',
    'post_type'    => 'page',
    'post_name'    => 'about',
] );

// Courses Page
create_post( [
    'post_title'   => 'Courses',
    'post_content' => '<h1>Our Courses</h1><p>Explore our comprehensive course offerings.</p>',
    'post_status'  => 'publish',
    'post_type'    => 'page',
    'post_name'    => 'courses',
] );

// Career & Updates Page
create_post( [
    'post_title'   => 'Career & Updates',
    'post_content' => '<h1>Career & Updates</h1><p>Latest job opportunities and industry updates.</p>',
    'post_status'  => 'publish',
    'post_type'    => 'page',
    'post_name'    => 'career-updates',
] );

// Contact Page
create_post( [
    'post_title'   => 'Contact Us',
    'post_content' => '<h1>Contact Us</h1><p>Get in touch with our team.</p>',
    'post_status'  => 'publish',
    'post_type'    => 'page',
    'post_name'    => 'contact',
] );

echo "\n--- Creating Course Posts (tsa_course) ---\n";

$courses = [
    [
        'title' => 'Web Development Fundamentals',
        'content' => '<h2>Web Development Fundamentals</h2><p>Learn the basics of HTML, CSS, and JavaScript to build your first website.</p><p>This course covers: HTML5 structure, CSS3 styling, responsive design principles, and JavaScript essentials.</p>',
        'excerpt' => 'Learn web development basics with HTML, CSS, and JavaScript.',
        'meta' => [
            '_tsa_course_duration' => '8 weeks',
            '_tsa_course_delivery_mode' => 'Online',
            '_tsa_course_location' => 'Remote',
            '_tsa_course_audience' => 'Beginner developers, designers, and anyone starting their tech journey',
            '_tsa_course_eligibility' => 'No prior experience required',
            '_tsa_course_prerequisites' => 'None - open to all beginners',
            '_tsa_course_schedule' => 'Monday, Wednesday, Friday 6:00 PM - 8:00 PM (Local Time)',
            '_tsa_course_certificate' => 'Certificate of Completion issued upon successful completion of all assignments.',
            '_tsa_course_fee' => '₹ 12,000',
        ]
    ],
    [
        'title' => 'Digital Marketing Masterclass',
        'content' => '<h2>Digital Marketing Masterclass</h2><p>Master SEO, social media marketing, email campaigns, and content strategy.</p><p>This comprehensive course teaches you how to create effective digital marketing campaigns that drive real results.</p>',
        'excerpt' => 'Master digital marketing with hands-on practical training.',
        'meta' => [
            '_tsa_course_duration' => '10 weeks',
            '_tsa_course_delivery_mode' => 'Hybrid',
            '_tsa_course_location' => 'Dhaka Campus',
            '_tsa_course_audience' => 'Marketers, entrepreneurs, business owners',
            '_tsa_course_eligibility' => 'Basic computer skills and interest in marketing',
            '_tsa_course_prerequisites' => 'None - open to all experience levels',
            '_tsa_course_schedule' => 'Tuesday, Thursday 5:00 PM - 7:30 PM (In-person), Saturday 10:00 AM - 1:00 PM (Online)',
            '_tsa_course_certificate' => 'Digital Marketing Professional Certificate',
            '_tsa_course_fee' => '₹ 18,000',
        ]
    ],
    [
        'title' => 'Data Science with Python',
        'content' => '<h2>Data Science with Python</h2><p>Learn data analysis, visualization, and machine learning using Python and modern tools.</p><p>This course takes you from Python basics to advanced data science techniques used in industry.</p>',
        'excerpt' => 'Data science and machine learning with Python - from basics to advanced.',
        'meta' => [
            '_tsa_course_duration' => '12 weeks',
            '_tsa_course_delivery_mode' => 'Online',
            '_tsa_course_location' => 'Remote',
            '_tsa_course_audience' => 'Data analysts, developers, researchers, and statisticians',
            '_tsa_course_eligibility' => 'Basic knowledge of any programming language (optional but helpful)',
            '_tsa_course_prerequisites' => 'None for fundamentals - advanced modules require Python basics',
            '_tsa_course_schedule' => 'Saturday, Sunday 9:00 AM - 12:00 PM (Live)',
            '_tsa_course_certificate' => 'Data Science Specialist Certificate',
            '_tsa_course_fee' => '₹ 25,000',
        ]
    ],
    [
        'title' => 'UI/UX Design Workshop',
        'content' => '<h2>UI/UX Design Workshop</h2><p>Create intuitive user interfaces and exceptional user experiences.</p><p>Learn design thinking, wireframing, prototyping, and user research in this hands-on workshop.</p>',
        'excerpt' => 'Hands-on UI/UX design workshop for creating user-centered digital experiences.',
        'meta' => [
            '_tsa_course_duration' => '6 weeks',
            '_tsa_course_delivery_mode' => 'In-person',
            '_tsa_course_location' => 'Chattogram Hub',
            '_tsa_course_audience' => 'Designers, developers, product managers',
            '_tsa_course_eligibility' => 'Interest in design - no prior experience needed',
            '_tsa_course_prerequisites' => 'None - suitable for beginners',
            '_tsa_course_schedule' => 'Wednesday, Friday 3:00 PM - 5:30 PM',
            '_tsa_course_certificate' => 'UI/UX Design Certificate',
            '_tsa_course_fee' => '₹ 15,000',
        ]
    ],
    [
        'title' => 'Cybersecurity Essentials',
        'content' => '<h2>Cybersecurity Essentials</h2><p>Protect organizations from cyber threats with essential security knowledge.</p><p>Learn about network security, encryption, threat analysis, and incident response.</p>',
        'excerpt' => 'Essential cybersecurity knowledge to protect against modern cyber threats.',
        'meta' => [
            '_tsa_course_duration' => '8 weeks',
            '_tsa_course_delivery_mode' => 'Online',
            '_tsa_course_location' => 'Remote',
            '_tsa_course_audience' => 'IT professionals, students, business owners',
            '_tsa_course_eligibility' => 'Basic IT knowledge helpful but not required',
            '_tsa_course_prerequisites' => 'Computer fundamentals - no advanced skills needed',
            '_tsa_course_schedule' => 'Monday, Thursday 4:00 PM - 6:00 PM',
            '_tsa_course_certificate' => 'Cybersecurity Fundamentals Certificate',
            '_tsa_course_fee' => '₹ 14,000',
        ]
    ],
];

foreach ( $courses as $course ) {
    $post_id = create_post( [
        'post_title'   => $course['title'],
        'post_content' => $course['content'],
        'post_status'  => 'publish',
        'post_type'    => 'tsa_course',
        'post_excerpt' => $course['excerpt'],
    ] );

    if ( $post_id ) {
        foreach ( $course['meta'] as $key => $value ) {
            set_post_meta_safe( $post_id, $key, $value );
        }
    }
}

echo "\n--- Creating News Posts (tsa_news) ---\n";

$news_items = [
    [
        'title' => 'The Skill Academy Partners with TechBridge for New Initiative',
        'content' => '<p><strong>DHAKA, Bangladesh</strong> – The Skill Academy is proud to announce a new partnership with TechBridge Foundation to bring technology education to underserved communities across the country.</p><p>The three-year initiative will train 500 young professionals in digital skills, with the first cohort launching in March 2024.</p>',
        'excerpt' => 'New partnership announced to bring tech education to underserved communities.',
        'meta' => [
            '_tsa_news_source_name' => 'Tech News Daily',
            '_tsa_news_source_url' => 'https://technews.example.com/partnership',
            '_tsa_news_original_date' => '2024-01-15',
            '_tsa_news_verified_at' => '2024-01-16',
        ]
    ],
    [
        'title' => 'Bangladesh IT Sector Growth Surpasses Expectations',
        'content' => '<p>New government data reveals the IT sector in Bangladesh has grown by 25% year-over-year, exceeding initial projections.</p><p>The growth is attributed to increased investment in digital infrastructure and skills development programs.</p>',
        'excerpt' => 'Bangladesh IT sector growth has surpassed expectations with 25% YoY growth.',
        'meta' => [
            '_tsa_news_source_name' => 'BD Daily Times',
            '_tsa_news_source_url' => 'https://bddaily.example.com/it-growth-2024',
            '_tsa_news_original_date' => '2024-01-10',
            '_tsa_news_verified_at' => '2024-01-11',
        ]
    ],
    [
        'title' => 'New Remote Work Policy Announced by Ministry of IT',
        'content' => '<p>The Ministry of Information Technology has released new guidelines supporting remote and hybrid work arrangements for the tech sector.</p><p>The policy aims to improve work-life balance and attract international talent to Bangladesh.</p>',
        'excerpt' => 'Government announces supportive remote work policies for IT sector.',
        'meta' => [
            '_tsa_news_source_name' => 'Government Gazette',
            '_tsa_news_source_url' => 'https://gov.bd/it-remote-policy',
            '_tsa_news_original_date' => '2024-01-05',
            '_tsa_news_verified_at' => '2024-01-06',
        ]
    ],
];

foreach ( $news_items as $news ) {
    $post_id = create_post( [
        'post_title'   => $news['title'],
        'post_content' => $news['content'],
        'post_status'  => 'publish',
        'post_type'    => 'tsa_news',
        'post_excerpt' => $news['excerpt'],
    ] );

    if ( $post_id ) {
        foreach ( $news['meta'] as $key => $value ) {
            set_post_meta_safe( $post_id, $key, $value );
        }
    }
}

echo "\n--- Creating Job Posts (tsa_job) ---\n";

$jobs = [
    [
        'title' => 'Junior Software Developer',
        'content' => '<h2>Junior Software Developer</h2><p>Join our growing engineering team and work on cutting-edge projects.</p><p><strong>Responsibilities:</strong></p><ul><li>Develop and maintain web applications</li><li>Collaborate with senior developers</li><li>Write clean, testable code</li></ul>',
        'excerpt' => 'Entry-level position for aspiring software developers.',
        'meta' => [
            '_tsa_job_employer' => 'TechNova Solutions Ltd.',
            '_tsa_job_role' => 'Junior Software Developer',
            '_tsa_job_location' => 'Dhaka, Bangladesh',
            '_tsa_job_work_mode' => 'Hybrid',
            '_tsa_job_eligibility' => 'BS/BCSE degree in CS or related field. Experience with JavaScript, React, Node.js preferred but not mandatory.',
            '_tsa_job_vacancies' => '3 positions',
            '_tsa_job_deadline' => '2024-02-28',
            '_tsa_job_status' => 'Open',
            '_tsa_job_source_name' => 'BD Jobs Portal',
            '_tsa_job_source_url' => 'https://bdjobs.com/job/12345',
            '_tsa_job_verified_at' => '2024-01-20',
        ]
    ],
    [
        'title' => 'Digital Marketing Specialist',
        'content' => '<h2>Digital Marketing Specialist</h2><p>We seek a creative Digital Marketing Specialist to drive our online presence and grow our audience.</p><p><strong>What you will do:</strong></p><ul><li>Develop and execute digital marketing campaigns</li><li>Manage social media channels</li><li>Analyze campaign performance metrics</li></ul>',
        'excerpt' => 'Seeking a creative marketer to drive our digital presence.',
        'meta' => [
            '_tsa_job_employer' => 'MarketLeaders Agency',
            '_tsa_job_role' => 'Digital Marketing Specialist',
            '_tsa_job_location' => 'Chattogram, Bangladesh',
            '_tsa_job_work_mode' => 'In-person',
            '_tsa_job_eligibility' => 'Minimum 2 years of experience in digital marketing. Proficiency in Google Ads, Facebook Ads, and analytics tools.',
            '_tsa_job_vacancies' => '2 positions',
            '_tsa_job_deadline' => '2024-02-15',
            '_tsa_job_status' => 'Open',
            '_tsa_job_source_name' => 'LinkedIn Jobs',
            '_tsa_job_source_url' => 'https://linkedin.com/jobs/67890',
            '_tsa_job_verified_at' => '2024-01-18',
        ]
    ],
    [
        'title' => 'Data Analyst Intern',
        'content' => '<h2>Data Analyst Intern</h2><p>Join our data analytics team and gain hands-on experience with real business data.</p><p><strong>Internship Benefits:</strong></p><ul><li>Mentorship from senior data scientists</li><li>Hands-on project experience</li><li>Potential for full-time offer</li></ul>',
        'excerpt' => 'Data analyst internship with mentorship and growth opportunities.',
        'meta' => [
            '_tsa_job_employer' => 'DataInsight Analytics',
            '_tsa_job_role' => 'Data Analyst Intern',
            '_tsa_job_location' => 'Remote',
            '_tsa_job_work_mode' => 'Remote',
            '_tsa_job_eligibility' => 'Currently pursuing degree in Statistics, Mathematics, or related field. Familiarity with Excel and basic SQL.',
            '_tsa_job_vacancies' => '5 positions',
            '_tsa_job_deadline' => '2024-02-10',
            '_tsa_job_status' => 'Open',
            '_tsa_job_source_name' => 'Internshala',
            '_tsa_job_source_url' => 'https://internshala.com/internship/data-analyst-56789',
            '_tsa_job_verified_at' => '2024-01-15',
        ]
    ],
];

foreach ( $jobs as $job ) {
    $post_id = create_post( [
        'post_title'   => $job['title'],
        'post_content' => $job['content'],
        'post_status'  => 'publish',
        'post_type'    => 'tsa_job',
        'post_excerpt' => $job['excerpt'],
    ] );

    if ( $post_id ) {
        foreach ( $job['meta'] as $key => $value ) {
            set_post_meta_safe( $post_id, $key, $value );
        }
    }
}

echo "\n--- Creating Career Opportunity Posts (tsa_opportunity) ---\n";

$opportunities = [
    [
        'title' => 'Government Scholarship for Women in Technology',
        'content' => '<h2>Government Scholarship for Women in Technology</h2><p>The Ministry of Education offers scholarships for women pursuing degrees in computer science and IT-related fields.</p><p>Full tuition coverage plus a monthly stipend of ₹ 5,000 for living expenses.</p>',
        'excerpt' => 'Scholarship opportunity for women pursuing technology education.',
        'meta' => [
            '_tsa_opportunity_provider' => 'Ministry of Education, Government of Bangladesh',
            '_tsa_opportunity_location' => 'Nationwide',
            '_tsa_opportunity_work_mode' => 'Not applicable',
            '_tsa_opportunity_eligibility' => 'Female students pursuing undergraduate degrees in Computer Science, IT, or related fields at accredited universities.',
            '_tsa_opportunity_compensation' => '₹ 12,000 per semester (tuition) + ₹ 5,000 monthly stipend',
            '_tsa_opportunity_deadline' => '2024-03-31',
            '_tsa_opportunity_status' => 'Open',
            '_tsa_opportunity_source_name' => 'Education Ministry Website',
            '_tsa_opportunity_source_url' => 'https://education.gov.bd/scholarships',
            '_tsa_opportunity_action_url' => 'https://education.gov.bd/apply-scholarship',
            '_tsa_opportunity_verified_at' => '2024-01-20',
        ]
    ],
    [
        'title' => 'FAANG Internship Program',
        'content' => '<h2>FAANG Internship Program</h2><p>Apply for prestigious internships at top global technology companies.</p><p>Program includes mentorship, competitive compensation, and potential full-time offers.</p>',
        'excerpt' => 'Internships at leading global technology companies.',
        'meta' => [
            '_tsa_opportunity_provider' => 'Global Tech Recruitment',
            '_tsa_opportunity_location' => 'USA, Canada, UK',
            '_tsa_opportunity_work_mode' => 'Remote',
            '_tsa_opportunity_eligibility' => 'Currently enrolled in undergraduate or graduate program in Computer Science or related field. GPA of 3.5 or higher.',
            '_tsa_opportunity_compensation' => '$8,000 - $12,000 USD (3-4 months)',
            '_tsa_opportunity_deadline' => '2024-02-15',
            '_tsa_opportunity_status' => 'Open',
            '_tsa_opportunity_source_name' => 'LinkedIn Global Talent',
            '_tsa_opportunity_source_url' => 'https://linkedin.com/talent/faang-internships',
            '_tsa_opportunity_action_url' => 'https://globaltechrecruit.com/apply',
            '_tsa_opportunity_verified_at' => '2024-01-18',
        ]
    ],
];

foreach ( $opportunities as $opp ) {
    $post_id = create_post( [
        'post_title'   => $opp['title'],
        'post_content' => $opp['content'],
        'post_status'  => 'publish',
        'post_type'    => 'tsa_opportunity',
        'post_excerpt' => $opp['excerpt'],
    ] );

    if ( $post_id ) {
        foreach ( $opp['meta'] as $key => $value ) {
            set_post_meta_safe( $post_id, $key, $value );
        }
    }
}

echo "\n--- Creating Article Posts (tsa_article) ---\n";

$articles = [
    [
        'title' => 'The Future of Work in Bangladesh',
        'content' => '<h2>The Future of Work in Bangladesh</h2><p>Bangladesh is rapidly emerging as a hub for technology and innovation. This article explores the changing landscape of work and career opportunities in the digital age.</p><p>Key trends include remote work adoption, growth of the gig economy, and increasing demand for tech skills.</p>',
        'excerpt' => 'Exploring career opportunities in Bangladesh\'s rapidly growing digital economy.',
        'meta' => [
            '_tsa_article_byline' => 'By Sarah Ahmed, Career Advisor',
            '_tsa_article_sources' => 'World Bank Report 2023, BdJobs Career Survey 2023',
        ]
    ],
    [
        'title' => 'How to Build a Portfolio for Your Tech Career',
        'content' => '<h2>How to Build a Portfolio for Your Tech Career</h2><p>Your portfolio is your passport to landing your dream job. This guide covers essential elements and best practices for showcasing your work.</p><p><strong>What to include:</strong></p><ul><li>Personal projects with live demos</li><li>Case studies showing problem-solving</li><li>Contributions to open source</li><li>Blog posts or technical writing</li></ul>',
        'excerpt' => 'A comprehensive guide to building a standout tech portfolio.',
        'meta' => [
            '_tsa_article_byline' => 'By Rahman Karim, Senior Developer',
            '_tsa_article_sources' => 'GitHub Portfolio Guidelines, Dribbble Design Principles',
        ]
    ],
];

foreach ( $articles as $article ) {
    $post_id = create_post( [
        'post_title'   => $article['title'],
        'post_content' => $article['content'],
        'post_status'  => 'publish',
        'post_type'    => 'tsa_article',
        'post_excerpt' => $article['excerpt'],
    ] );

    if ( $post_id ) {
        foreach ( $article['meta'] as $key => $value ) {
            set_post_meta_safe( $post_id, $key, $value );
        }
    }
}

echo "\n--- Creating Announcement Posts (tsa_announcement) ---\n";

$announcements = [
    [
        'title' => 'The Skill Academy - Official Website Launch',
        'content' => '<h2>The Skill Academy - Official Website Launch</h2><p>We are thrilled to announce the official launch of The Skill Academy website!</p><p>Explore our courses, read industry insights, and find career opportunities. Visit us today!</p>',
        'meta' => [
            '_tsa_announcement_date' => '2024-01-10',
        ]
    ],
    [
        'title' => 'New Batch Starting February 2024',
        'content' => '<h2>New Batch Starting February 2024</h2><p>Registration is now open for our February 2024 batch! Limited seats available.</p><p>Enroll now to secure your place in courses including Web Development, Digital Marketing, and Data Science.</p>',
        'meta' => [
            '_tsa_announcement_date' => '2024-01-20',
        ]
    ],
];

foreach ( $announcements as $ann ) {
    $post_id = create_post( [
        'post_title'   => $ann['title'],
        'post_content' => $ann['content'],
        'post_status'  => 'publish',
        'post_type'    => 'tsa_announcement',
    ] );

    if ( $post_id ) {
        foreach ( $ann['meta'] as $key => $value ) {
            set_post_meta_safe( $post_id, $key, $value );
        }
    }
}

// Set homepage
echo "\n--- Setting Homepage ---\n";
update_option( 'show_on_front', 'page' );
$home_page = get_page_by_path( 'home', 'page' );
if ( $home_page ) {
    update_option( 'page_on_front', $home_page->ID );
    echo "Homepage set to: {$home_page->post_title}\n";
}

// Flush rewrite rules
flush_rewrite_rules();
echo "\nRewrite rules flushed.\n";

echo "\n=== Demo Content Generation Complete ===\n";

// Count created posts
$post_counts = [];
$post_types = ['page', 'tsa_course', 'tsa_news', 'tsa_job', 'tsa_opportunity', 'tsa_article', 'tsa_announcement'];
foreach ( $post_types as $ptype ) {
    $count = wp_count_posts( $ptype );
    $post_counts[$ptype] = isset( $count->publish ) ? $count->publish : 0;
}
echo "\nPost Summary:\n";
foreach ( $post_counts as $ptype => $count ) {
    echo "  $ptype: $count posts\n";
}