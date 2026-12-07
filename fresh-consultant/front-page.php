<?php
/**
 * Front page: the training catalogue.
 *
 * @package FreshConsultant
 */

get_header();

get_template_part( 'template-parts/hero', 'listing' );
get_template_part( 'template-parts/catalogue' );

get_footer();
