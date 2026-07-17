<?php
/**
 * Default Single Post Template
 *
 * @package Annam_Partners
 */

get_header();

while ( have_posts() ) {
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<!-- Luxury article banner -->
		<div class="page-banner">
			<div class="hexagon-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/image/hexagon-pattern.svg' ); ?>'); opacity: 0.04;"></div>
			<div class="container" style="position: relative; z-index: 5;">
				<span class="eyebrow" style="color: var(--color-gold);"><?php echo get_the_date(); ?></span>
				<h1 style="max-width: 900px; margin: 0 auto;"><?php the_title(); ?></h1>
			</div>
		</div>

		<!-- Body area -->
		<div class="section-padding" style="background-color: var(--bg-main);">
			<div class="container" style="max-width: 800px; line-height: 1.85;">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="fade-up" style="margin-bottom: 45px; border-radius: 4px; overflow: hidden; box-shadow: var(--card-shadow);">
						<?php the_post_thumbnail( 'large', array( 'style' => 'width: 100%; height: auto;' ) ); ?>
					</div>
				<?php endif; ?>
				
				<div class="entry-content fade-up" style="color: var(--text-main);">
					<?php the_content(); ?>
				</div>
			</div>
		</div>
	</article>
	<?php
}

get_footer();
