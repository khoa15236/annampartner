<?php
/**
 * Frontend Homepage Router (Precedence over index.php fallback)
 *
 * @package Annam_Partners
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Load the custom home page template layout automatically
include get_template_directory() . '/template-trangchu.php';
