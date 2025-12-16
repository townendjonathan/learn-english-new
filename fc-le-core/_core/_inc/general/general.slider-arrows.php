<?php if(isset($sliderPrev) && $sliderPrev){ ?>
<a class="slider-general-previous-next slider-general-previous <?php echo $sliderPrev; ?>" href="#" title="previous">
    <img src="<?php echo TEMPLATE_URL; ?>/images/svgs/structure/arrow-left.svg" alt="Previous arrow" />
</a>
<?php } if(isset($sliderNext) && $sliderNext){ ?>
<a class="slider-general-previous-next slider-general-next <?php echo $sliderNext; ?>" href="#" title="previous">
    <img src="<?php echo TEMPLATE_URL; ?>/images/svgs/structure/arrow-right.svg" alt="Previous arrow" />
</a>
<?php } ?>

<?php unset($sliderPrev, $sliderNext); ?>