<?php
$mainMenu = wp_get_nav_menu_items('Main Menu');
?>
<div class="mobile-menu closed">
	<ul>
		<li>
			<a class="open-days" href="/open-days/" title="Open Days">
				Open Days
			</a>
		</li>
		<?php if ($mainMenu) { ?>
			<?php foreach ($mainMenu as $nav) { ?>
				<li class="with-child">
					<span><a href="<?php echo esc_url($nav->url); ?>" title="Go to <?php echo strip_tags($nav->title); ?>"><?php echo esc_html($nav->title); ?></a></span><i class="fa-solid fa-chevron-down open-sub-menu" aria-hidden="true"></i>
					<ul class="sub-menu">
						<?php for($i=0; $i<7; $i++){ ?>
						<li><a href="#">Example</a></li>
						<?php } ?>
					</ul>
				</li>
			<?php } ?>
		<?php } ?>
	</ul>
</div>