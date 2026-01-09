<?php
add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'twentyfifteen-parent',
        get_template_directory_uri() . '/style.css'
    );
    wp_enqueue_style(
        'twentyfifteen-child',
        get_stylesheet_uri(),
        array('twentyfifteen-parent'),
        wp_get_theme()->get('Version')
    );
});

/**
 * Library topics taxonomy (for grouping Agile/Productivity posts into subsections).
 */
add_action( 'init', function () {

    $labels = array(
        'name'              => 'Library topics',
        'singular_name'     => 'Library topic',
        'search_items'      => 'Search library topics',
        'all_items'         => 'All library topics',
        'parent_item'       => 'Parent library topic',
        'parent_item_colon' => 'Parent library topic:',
        'edit_item'         => 'Edit library topic',
        'update_item'       => 'Update library topic',
        'add_new_item'      => 'Add new library topic',
        'new_item_name'     => 'New library topic name',
        'menu_name'         => 'Library topics',
    );

    register_taxonomy(
        'library_topic',
        array( 'post' ),
        array(
            'hierarchical'      => true,   // checkboxes (category-like)
            'labels'            => $labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,   // required for block editor support
            'query_var'         => true,
            'rewrite'           => array( 'slug' => 'library-topic' ),
        )
    );

}, 0 );

function ds45_render_category_posts_list( int $cat_id, int $per_page = 20 ): void {
    $paged = max( 1, (int) get_query_var( 'paged' ) );

    $q = new WP_Query(array(
        'post_type'           => 'post',
        'cat'                 => $cat_id,
        'posts_per_page'      => $per_page,
        'paged'               => $paged,
        'orderby'             => 'date',
        'order'               => 'DESC',
        'ignore_sticky_posts' => true,
    ));

    if ( $q->have_posts() ) {
        echo '<ul class="library-list">';
        while ( $q->have_posts() ) {
            $q->the_post();
            echo '<li>';
            echo '<a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a>';
            // echo ' <span class="posted-on">(' . esc_html( get_the_date() ) . ')</span>';
            echo '</li>';
        }
        echo '</ul>';

        echo paginate_links(array(
            'current' => $paged,
            'total'   => (int) $q->max_num_pages,
        ));
    } else {
        echo '<p>No posts found.</p>';
    }

    wp_reset_postdata();
}
