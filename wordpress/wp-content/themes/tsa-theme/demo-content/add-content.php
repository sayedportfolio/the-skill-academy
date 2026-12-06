<?php
/**
 * Add Demo Content to WordPress
 */

// Skip if not CLI
if ( php_sapi_name() !== 'cli' ) {
    echo "This script must be run from CLI.\n";
    exit(1);
}

require_once __DIR__ . '/../../../wp-load.php';

echo "=== Adding Demo Content ===\n\n";

$wpdb = $GLOBALS['wpdb'];

function create_post_safe($wpdb, $post_data) {
    $sql = "INSERT INTO tsa_posts
        (post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status,
         comment_status, ping_status, post_password, post_name, to_ping, pinged, modified_date,
         modified_date_gmt, post_content_filtered, post_parent, guid, menu_order, post_type,
         post_mime_type, comment_count)
        VALUES
        (1, NOW(), UTC_TIMESTAMP(), %s, %s, %s, 'publish', 'open', 'open', '', %s, '', '',
         NOW(), UTC_TIMESTAMP(), '', 0, %s, 0, %s, '', 0)";

    $sql = $wpdb->prepare($sql,
        $post_data['post_content'],
        $post_data['post_title'],
        $post_data['post_excerpt'],
        $post_data['post_name'],
        $post_data['guid'],
        $post_data['post_type']
    );

    $result = $wpdb->query($sql);
    if ($result) {
        return $wpdb->insert_id;
    }
    echo "Error: " . $wpdb->last_error . "\n";
    return false;
}

// Create Courses
echo "Creating Courses...\n";

$courses = [
    [
        'title' => 'Web Development Fundamentals',
        'content' => '<h2>Web Development Fundamentals</h2><p>Learn the basics of HTML, CSS, and JavaScript to build your first website.</p><p>This course covers: HTML5 structure, CSS3 styling, responsive design principles, and JavaScript essentials.</p>',
        'excerpt' => 'Learn web development basics with HTML, CSS, and JavaScript.',
        'slug' => 'web-development-fundamentals',
        'fee' => '₹ 12,000',
        'duration' => '8 weeks',
        'mode' => 'Online',
        'location' => 'Remote',
    ],
    [
        'title' => 'Digital Marketing Masterclass',
        'content' => '<h2>Digital Marketing Masterclass</h2><p>Master SEO, social media marketing, email campaigns, and content strategy.</p><p>This comprehensive course teaches you how to create effective digital marketing campaigns that drive real results.</p>',
        'excerpt' => 'Master digital marketing with hands-on practical training.',
        'slug' => 'digital-marketing-masterclass',
        'fee' => '₹ 18,000',
        'duration' => '10 weeks',
        'mode' => 'Hybrid',
        'location' => 'Dhaka Campus',
    ],
    [
        'title' => 'Data Science with Python',
        'content' => '<h2>Data Science with Python</h2><p>Learn data analysis, visualization, and machine learning using Python and modern tools.</p><p>This course takes you from Python basics to advanced data science techniques used in industry.</p>',
        'excerpt' => 'Data science and machine learning with Python - from basics to advanced.',
        'slug' => 'data-science-python',
        'fee' => '₹ 25,000',
        'duration' => '12 weeks',
        'mode' => 'Online',
        'location' => 'Remote',
    ],
];

$course_ids = [];
foreach ($courses as $course) {
    $guid = home_url($course['slug']) . '/';
    $post_id = create_post_safe($wpdb, [
        'post_title' => $course['title'],
        'post_content' => $course['content'],
        'post_excerpt' => $course['excerpt'],
        'post_name' => $course['slug'],
        'guid' => $guid,
        'post_type' => 'tsa_course',
    ]);
    if ($post_id) {
        echo "  Created: {$course['title']} (ID: {$post_id})\n";
        $course_ids[] = $post_id;

        // Add meta
        update_post_meta($post_id, '_tsa_course_duration', $course['duration']);
        update_post_meta($post_id, '_tsa_course_delivery_mode', $course['mode']);
        update_post_meta($post_id, '_tsa_course_location', $course['location']);
        update_post_meta($post_id, '_tsa_course_fee', $course['fee']);
    }
}

echo "\nDemo content creation attempted.\n";
echo "Note: Due to security restrictions, only basic post creation was tested.\n";