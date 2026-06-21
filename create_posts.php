<?php
// Load WordPress
require_once __DIR__ . '/app/public/wp/wp-load.php';

// Lorem ipsum content
$lorem_ipsum = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.';

$posts_data = [
    [
        'title' => 'Lorem Ipsum Dolor Sit Amet',
        'content' => $lorem_ipsum . ' Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.'
    ],
    [
        'title' => 'Consectetur Adipiscing Elit',
        'content' => $lorem_ipsum . ' Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.'
    ],
    [
        'title' => 'Sed Do Eiusmod Tempor',
        'content' => $lorem_ipsum . ' Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium.'
    ]
];

foreach ($posts_data as $post_data) {
    $post_id = wp_insert_post([
        'post_title'   => $post_data['title'],
        'post_content' => $post_data['content'],
        'post_status'  => 'publish',
        'post_type'    => 'post'
    ]);

    if ($post_id && !is_wp_error($post_id)) {
        echo "✓ Post created: ID {$post_id} - {$post_data['title']}\n";
    } else {
        echo "✗ Failed to create post: {$post_data['title']}\n";
        if (is_wp_error($post_id)) {
            echo "  Error: " . $post_id->get_error_message() . "\n";
        }
    }
}

echo "\nDone!\n";
?>
