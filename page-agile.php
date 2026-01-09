<?php
/**
 * Template Name: Library – Agile
 */

get_header();

$agile_category_id = 2231;

// Library topics in the exact order required, with emojis in headings.
$library_topics = array(
	array(
		'term_id' => 2957,
		'heading' => '🌱 Agile mindset, principles, and culture',
	),
	array(
		'term_id' => 2958,
		'heading' => '🛠️ Agile practices and techniques',
	),
	array(
		'term_id' => 2959,
		'heading' => '🔁 Retrospectives and continuous improvement',
	),
	array(
		'term_id' => 2960,
		'heading' => '👥 Team facilitation and collaboration',
	),
	array(
		'term_id' => 2961,
		'heading' => '🧑‍🎓 Learning and community',
	),
);

/**
 * Render a list of posts for a given category + library_topic term.
 */
function ds45_render_agile_topic_posts_list( int $cat_id, int $term_id, int $per_page = 100 ): void {

	$q = new WP_Query( array(
		'post_type'           => 'post',
		'posts_per_page'      => $per_page,
		'orderby'             => 'date',
		'order'               => 'DESC',
		'ignore_sticky_posts' => true,
		'cat'                 => $cat_id,
		'tax_query'           => array(
			array(
				'taxonomy' => 'library_topic',
				'field'    => 'term_id',
				'terms'    => array( $term_id ),
			),
		),
	) );

	if ( $q->have_posts() ) {
		echo '<ul class="library-list">';
		while ( $q->have_posts() ) {
			$q->the_post();
			echo '<li><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></li>';
		}
		echo '</ul>';
	}

	wp_reset_postdata();
}

while ( have_posts() ) :
	the_post();
	?>
	<div id="primary" class="content-area">
		<main id="main" class="site-main" role="main">

			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<header class="entry-header">
					<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
				</header>

				<div class="entry-content">
					<?php the_content(); ?>

					<hr>
					<h2>Writing on Agile</h2>

					<?php foreach ( $library_topics as $topic ) : ?>

						<?php
						$term = get_term( (int) $topic['term_id'], 'library_topic' );
						?>

						<h3><?php echo esc_html( $topic['heading'] ); ?></h3>

						<?php if ( $term && ! is_wp_error( $term ) && ! empty( $term->description ) ) : ?>
							<p class="library-topic-description">
								<?php echo wp_kses_post( wpautop( $term->description ) ); ?>
							</p>
						<?php endif; ?>

						<?php ds45_render_agile_topic_posts_list( $agile_category_id, (int) $topic['term_id'], 100 ); ?>

					<?php endforeach; ?>

					<hr>
					<p>If you’re also working on personal effectiveness and sustainable delivery habits, explore the <a href="https://www.garethjmsaunders.co.uk/personal-productivity/">Personal productivity</a> page.</p>
				</div>
			</article>

		</main>
	</div>
	<?php
endwhile;

get_sidebar();
get_footer();
