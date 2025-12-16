<?php
$wrapper_classes = array('wp-block-fc-block-fc-button-inner');
if (!empty($columnAlignment)) {
    $wrapper_classes[] = 'align-' . sanitize_html_class($columnAlignment);
}

$link_classes = array('general-button', 'wp-block-fc-block-fc-button-inner');
if (!empty($className)) {
    $extra_classes = preg_split('/\s+/', $className);
    foreach ($extra_classes as $extra_class) {
        if ($extra_class) {
            $link_classes[] = sanitize_html_class($extra_class);
        }
    }
}
if (!empty($backgroundColor)) {
    $link_classes[] = 'has-' . sanitize_html_class($backgroundColor) . '-background-color';
}
if (!empty($textColor)) {
    $link_classes[] = 'has-' . sanitize_html_class($textColor) . '-color';
}

$style_attr = '';
if (!empty($fontSize)) {
    $style_attr = sprintf('style="font-size:%dpx;"', intval($fontSize));
}
$link_href = !empty($buttonLink) ? esc_url($buttonLink) : '';
$link_title = !empty($title) ? esc_attr($title) : '';
?>
<div class="<?php echo esc_attr(implode(' ', array_filter($wrapper_classes))); ?>">
    <a class="<?php echo esc_attr(implode(' ', array_filter($link_classes))); ?>"
        <?php if ($link_href) { ?>href="<?php echo $link_href; ?>"<?php } ?>
        <?php if ($link_title) { ?>title="<?php echo $link_title; ?>"<?php } ?>
        <?php if (!empty($newTab)) { ?>target="_blank" rel="noopener noreferrer"<?php } ?>
        <?php echo $style_attr; ?>>
        <?php if (isset($imageSide) && $imageSide === 'left' && !empty($imageOption) && $imageOption !== 'none') { ?>
            <i class="left-image fa-solid fa-<?php echo esc_attr($imageOption); ?>" aria-hidden="true"></i>
        <?php } ?>
        <?php echo isset($text) ? wp_kses_post($text) : ''; ?>
        <?php if (isset($imageSide) && $imageSide === 'right' && !empty($imageOption) && $imageOption !== 'none' && $imageOption !== 'undefined') { ?>
            <i class="right-image fa-solid fa-<?php echo esc_attr($imageOption); ?>" aria-hidden="true"></i>
        <?php } ?>
    </a>
</div>
