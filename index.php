<?php
/**
 * Fallback Site Loop
 *
 * @package Annam_Partners
 */

get_header();
?>

<div class="section-padding">
	<div class="container">
		<div class="section-title-wrap fade-up">
			<span class="eyebrow"><?php echo esc_html( annam_t( 'Tin tức & Sự kiện' ) ); ?></span>
			<h1 class="section-title"><?php echo esc_html( annam_t( 'Tin tức & Phân tích' ) ); ?></h1>
		</div>
		
		<div class="grid-3 fade-up" style="margin-top: 50px;">
			<?php
			if ( have_posts() ) {
				while ( have_posts() ) {
					the_post();
					?>
					<article <?php post_class('service-card'); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="project-thumb" style="height: 200px; margin-bottom: 25px; overflow: hidden; border-radius: 4px;">
								<a href="<?php the_permalink(); ?>">
									<?php the_post_thumbnail('medium_large', array('style' => 'width:100%; height:100%; object-fit:cover;')); ?>
								</a>
							</div>
						<?php endif; ?>
						<h3 class="service-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<div class="service-desc" style="margin-bottom: 20px;">
							<?php the_excerpt(); ?>
						</div>
						<a href="<?php the_permalink(); ?>" class="project-card-btn">
							<?php echo esc_html( annam_t( 'Chi tiết' ) ); ?> &rarr;
						</a>
					</article>
					<?php
				}
			} else {
				echo '<div style="grid-column: 1/-1; text-align: center;"><p>' . esc_html( annam_t( 'Chưa có bài viết nào.' ) ) . '</p></div>';
			}
			?>
		</div>
		
		<div class="fade-up" style="margin-top: 60px; display: flex; justify-content: center;">
			<?php
			the_posts_pagination( array(
				'mid_size'  => 2,
				'prev_text' => __( '« Trước', 'annam' ),
				'next_text' => __( 'Sau »', 'annam' ),
			) );
			?>
		</div>
	</div>
</div>

<?php
get_footer();
