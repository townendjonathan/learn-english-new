<?php

$orgEmail = get_theme_mod('themeOpt_CI_Email');
$orgPhone = get_theme_mod('themeOpt_CI_Telephone');
$orgAddress = get_theme_mod('themeOpt_CI_Address');

?>
<div
	class="wp-block-fc-block-fc-core-header <?php /* if not homepage add class */ echo esc_attr(is_front_page() ? '' : 'not-homepage'); ?>">
	<div class="header__inner pg-sec-inner">
		<div class="header__inner__top">
			<a href="<?php echo esc_url(home_url('/')); ?>" class="header-inner__logo first-link" title="Chichester University Home">
				<?php if (is_front_page()) : ?>
					<img src="<?php echo esc_url(IMAGES_FOLDER . '/logos/Chi-Uni-logo-full-colour-white-rgb-1.svg'); ?>" alt="<?php echo esc_attr('Chi Uni logo'); ?>" />
				<?php else : ?>
					<img src="<?php echo esc_url(IMAGES_FOLDER . '/logos/footer-site-logo.svg'); ?>" alt="<?php echo esc_attr('Chi Uni logo'); ?>" />
				<?php endif; ?>
			</a>
			<ul class="header__inner__top__mobile-menu">
				<li>
					<a class="mobile-search-button search-popup-button" href="#" aria-label="Open search popup">
						<i class="fa-solid fa-magnifying-glass"></i>
					</a>
				</li>
				<li>
					<?php include(locate_template(FRAMEWORK_INCS . 'general/general.burger.php')); ?>
				</li>
			</ul>
			<ul class="header__inner__top-menu">
				<li>
					<a href="#" class="dropdown-button with-child styled-button">Information for <i class="fa-solid fa-chevron-down"></i></a>
					<div class="dropdown-menu ">
						<div class="dropdown-menu__inner">
							<ul class="top-dropdown-menu">
								<?php
								// Output the WordPress menu called "Top dropdown menu"
								wp_nav_menu([
									'theme_location' => '',
									'menu' => 'Top dropdown menu',
									'container' => false,
									'items_wrap' => '%3$s', // Only output <li> elements
									'fallback_cb' => false
								]);
								?>
							</ul>
						</div>
					</div>
				</li>
				<li>
					<a href="#" class="styled-button search-popup-button">Search <i class="fa-solid fa-search"></i></a>
				</li>
				<li>
					<a class="general-button" href="#" title="Open Days">Open Days</a>
				</li>
				<li>
					<a class="general-button clearing-button blue-button" href="#" title="Clearing">Clearing</a>
				</li>
			</ul>
		</div>
		<?php echo wp_kses_post($content); ?>
	</div>
	<?php
	if (function_exists('yoast_breadcrumb') && !is_front_page()) {
		global $post;
		$original_post = $post;
	?>
		<div class="breadcrumb-container">
			<div class="pg-sec-inner breadcrumb-spacing">
				<?php yoast_breadcrumb('<div class="wp-block-fc-block-fc-banner-image-breadcrumbs">', '</div>'); ?>
			</div>
		</div>
	<?php $post = $original_post;
		setup_postdata($post);
	} ?>
</div>

<?php include(locate_template(FRAMEWORK_INCS . 'menus/menu.mobile-menu.php')); ?>

<?php include_once(locate_template(FRAMEWORK_INCS . 'popups/popup.video.php')) ?>
<?php include_once(locate_template(FRAMEWORK_INCS . 'popups/popup.search.php')) ?>
