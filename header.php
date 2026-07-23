<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Woodland
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<script src="https://cdn.tailwindcss.com"></script>

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<header id="masthead" class="sticky shadow-lg top-2.5 p-2.5 site-header flex items-center justify-between lg:max-w-[1200px] w-full mx-auto bg-black/30 rounded-full border border-white/50">
		<div class="site-branding flex items-center justify-center w-[60px] h-[60px] p-1 rounded-full border border-green-300 bg-white">
			<?php the_custom_logo(); ?>
		</div>

		<nav id="site-navigation" class="flex items-center gap-8">
			<?php wp_nav_menu(array(
    			'theme_location' => 'menu-1',
    			'menu_id' => 'primary-menu',
    			'menu_class' => 'flex gap-8',
    			'link_before' => '<span class="text-base text-white hover:text-[#05B084] transition-all">',
    			'link_after' => '</span>',
			));
			?>
		<button class="flex items-center justify-center rounded-xl px-5 py-2 border-[#05B084]/30 text-base bg-[#05B084] text-white hover:bg-[#015A84] transition-all">Забронировать</button>
		</nav>
	</header>
