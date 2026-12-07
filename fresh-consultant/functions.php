<?php
/**
 * Theme bootstrap.
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

define( 'FC_VERSION', '1.0.0' );
define( 'FC_DIR', get_template_directory() );
define( 'FC_URI', get_template_directory_uri() );

require_once FC_DIR . '/inc/setup.php';
require_once FC_DIR . '/inc/enqueue.php';
require_once FC_DIR . '/inc/post-types.php';
require_once FC_DIR . '/inc/taxonomies.php';
require_once FC_DIR . '/inc/meta-fields.php';
require_once FC_DIR . '/inc/meta-boxes.php';
require_once FC_DIR . '/inc/template-tags.php';
require_once FC_DIR . '/inc/ajax.php';
require_once FC_DIR . '/inc/mailer.php';
require_once FC_DIR . '/inc/demo-import.php';
