<?php if(!is_front_page() ){ ?>
<div class="page-breadcrumb <?php echo isset($standard_breadcrumb) && $standard_breadcrumb ? 'relative-breadcrumb' : null; ?>">
    <div class="pg-sec-inner no-padding-bottom <?php echo isset($whiteHeader) && $whiteHeader ? 'white-text' : null; ?>">
        <?php
            if ( function_exists('yoast_breadcrumb')) {
                yoast_breadcrumb( '<span class="breadCrumb">','</span>' );
            }
        ?>
        <?php if(isset($back_to_link) && $back_to_link) { ?>
        <a href="<?php echo $back_to_link; ?>" title="<?php echo $back_to_text; ?>" class="back-to-link"><?php echo $back_to_text; ?></a>
        <?php } ?>
    </div>
</div> 
<?php } ?>
 
