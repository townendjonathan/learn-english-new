<?php
	$mainMenu = wp_get_nav_menu_items('Main Menu'); 

	$orgEmail = get_theme_mod('themeOpt_CI_Email');
	$orgPhone = get_theme_mod('themeOpt_CI_Telephone');
	$orgAddress = get_theme_mod('themeOpt_CI_Address');
	$orgAddressShort = get_theme_mod('themeOpt_CI_Address_Short');
?>
<div class="main-menu-surround">
	<ul class="contact-info">
		<?php if($orgPhone) { ?>
		<li class="contact-info">
			<a href="tel:<?php echo $orgPhone; ?>" title="Phone us"><?php echo $orgPhone; ?></a>
		</li>
		<?php } if($orgEmail) { ?>
		<li class="contact-info">
			<a href="mailto:<?php echo $orgEmail; ?>" title="Email us"><?php echo $orgEmail; ?></a>
		</li>
		<?php } ?>
		<?php if($orgAddressShort){ ?>
		<li class="contact-address">
			<span><?php echo nl2br((esc_html($orgAddressShort))); ?></span>
		</li>
		<?php } ?>
	</ul>
	<?php if($mainMenu) { ?>
	<ul class="main-menu">
		<?php foreach($mainMenu as $nav) { $classes = isset($nav->classes) && is_array($nav->classes) && array_filter($nav->classes) ? implode(' ', array_filter($nav->classes)) : null; ?>
		<li><a  href="<?php echo esc_url($nav->url); ?>" title="Go to <?php echo strip_tags($nav->title); ?>" <?php if($classes) { ?>class="<?php echo $classes; ?>"<?php } ?>><?php echo esc_html($nav->title); ?></a></li>
		<?php } ?>
	</ul>
	<?php } ?>
	<?php include(locate_template(FRAMEWORK_INCS.'general/general.burger.php')); ?> 
</div>