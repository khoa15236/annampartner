<?php
/**
 * Default Page Template Wrapper
 *
 * @package Annam_Partners
 */

get_header();

while ( have_posts() ) {
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<!-- Luxury corporate page banner -->
		<div class="page-banner">
			<div class="hexagon-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/image/hexagon-pattern.svg' ); ?>'); opacity: 0.04;"></div>
			<div class="container" style="position: relative; z-index: 5;">
				<span class="eyebrow"><?php bloginfo( 'name' ); ?></span>
				<h1><?php the_title(); ?></h1>
			</div>
		</div>

		<!-- Main content wrapper -->
		<div class="section-padding" style="background-color: var(--bg-main);">
			<div class="container" style="max-width: 800px; line-height: 1.85;">
				<div class="entry-content" style="color: var(--text-main);">
					<?php the_content(); ?>
				</div>
			</div>
		</div>
	</article>
	<?php
}

get_footer();
