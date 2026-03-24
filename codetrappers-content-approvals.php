<?php
/**
 * Plugin Name: Codetrappers Content Approvals
 * Description: Starter editorial workflow plugin with approval states and review metadata.
 * Version: 0.1.0
 * Author: Codetrappers
 * License: GPL-2.0-or-later
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Text Domain: codetrappers-content-approvals
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'COETRAPPERS_CONTENT_APPROVALS_VERSION', '0.1.0' );
define( 'COETRAPPERS_CONTENT_APPROVALS_FILE', __FILE__ );
define( 'COETRAPPERS_CONTENT_APPROVALS_PATH', plugin_dir_path( __FILE__ ) );
define( 'COETRAPPERS_CONTENT_APPROVALS_URL', plugin_dir_url( __FILE__ ) );

require_once COETRAPPERS_CONTENT_APPROVALS_PATH . 'includes/class-codetrappers-content-approvals.php';

function codetrappers_content_approvals_bootstrap() {
	$plugin = new \Codetrappers\CodetrappersContentApprovals\CodetrappersContentApprovalsPlugin();
	$plugin->boot();
}

codetrappers_content_approvals_bootstrap();
