<?php
/**
 * Theme Enterprise Capability Bento-Item Template Part
 *
 * @package Annam_Partners
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Retrieve data arguments passed from parent template layout-controller
$title   = isset( $args['title'] ) ? $args['title'] : '';
$desc    = isset( $args['desc'] ) ? $args['desc'] : '';
$percent = isset( $args['percent'] ) ? $args['percent'] : '85';
$icon    = isset( $args['icon'] ) ? $args['icon'] : '';
?>

<div class="bento-card fade-up">
	<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 25px;">
		<!-- SVG Circle Progress Ring -->
		<div class="progress-container" data-percent="<?php echo esc_attr( $percent ); ?>">
			<svg class="progress-circle" width="60" height="60" viewBox="0 0 60 60">
				<!-- Background Circle -->
				<circle class="progress-ring-bg" cx="30" cy="30" r="24" />
				<!-- Filled Animated Circle (stroke-dasharray="151") -->
				<circle class="progress-ring-fill" cx="30" cy="30" r="24" />
			</svg>
			<div class="progress-number"><?php echo esc_html( $percent ); ?>%</div>
		</div>

		<!-- Optional Icon Graphic -->
		<?php if ( ! empty( $icon ) ) : ?>
			<div class="bento-icon-wrapper" style="color: var(--text-accent); width: 36px; height: 36px; display: flex; align-items: center;">
				<?php echo $icon; // Renders enqueued raw vector markup safely ?>
			</div>
		<?php endif; ?>
	</div>

	<!-- Info Specs -->
	<h3 class="bento-card-title"><?php echo esc_html( $title ); ?></h3>
	<p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.65;"><?php echo esc_html( $desc ); ?></p>
</div>
