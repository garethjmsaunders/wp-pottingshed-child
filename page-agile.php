<?php
/**
 * Template Name: Library – Agile
 */

get_header();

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
					<?php ds45_render_category_posts_list( 2231, 100 ); ?>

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