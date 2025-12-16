<?php 
    $notice_title = get_theme_mod('themeOpt_CK_NoticeTitle');
    $notice_introduction = get_theme_mod('themeOpt_CK_NoticeIntroduction');
    $policy_link = get_theme_mod('themeOpt_CK_PolicyLink');
?>
<div class="cookies-popout" data-random-string="<?php echo strtoupper(bin2hex(random_bytes(30))); ?>">
    <div class="cookies-popout__inner">
        <div class="cookies-popout__content scrollBar">
            <p class="has-standard-text-font-size"><?php echo $notice_title ? $notice_title : 'This site uses cookies to store information on your computer.'; ?></p>
            <div class="cookie-row accept-all-row">
                <div class="accept-row accept-row__all">
                    <p class="has-standard-text-font-size">Accept all</p>
                    <a href="#" class="general-button cookie-accept-all green-background" title="Click to accept all site cookies">Accept all</a>
                </div>
            </div>
            <p class="has-small-text-font-size"><strong>&hellip;or choose your personal preferences using the information and options below:</strong></p>
            <?php if($notice_introduction) { ?>
                <p class="has-small-text-font-size"><?php echo $notice_introduction; ?></p>
            <?php } ?>
            <?php if($policy_link) { ?>
                <p class="has-small-text-font-size">You can review our full cookies policy <a href="<?php echo $policy_link; ?>" title="Cookies policy" target="_blank">here</a></p>
            <?php } ?>
            <form name="cookie-settings" action="<?php echo get_permalink($active_record_id); ?>" method="post" class="after">
            
                <div class="cookie-row">
                    <div class="accept-row">
                        <label for="cookies-analytics" class="has-standard-text-font-size">Analytics</label>
                        <input class="toggle" name="analytics" id="cookies-analytics" type="checkbox" value="Accepted">
                    </div>
                    <div class="mainContent">
                        <p class="has-small-text-font-size">We use analytics cookies to anonymously track your user journey and interactions with our website. This information is used to help us understand the user experience and to work towards improving the website and the content we publish.</p>
                    </div>
                </div>
            
                <div class="cookie-row">
                    <div class="accept-row">
                        <label for="cookies-ux" class="has-standard-text-font-size">User Experience</label>
                        <input class="toggle" name="functional" type="checkbox" id="cookies-ux" value="Accepted">
                    </div>
                    <div class="mainContent">
                        <p class="has-small-text-font-size">We use these cookies to ensure you have the best user experience possible on our site and so that we do not serve you the same messages multiple times in a session.</p>
                    </div>
                </div>
                
                <div class="cookie-row">
                    <div class="accept-row">
                        <label for="cookies-marketing" class="has-standard-text-font-size">Marketing</label>
                        <input class="toggle" name="marketing" type="checkbox" id="cookies-marketing" value="Accepted">
                    </div>
                    
                    <div class="mainContent">
                        <p class="has-small-text-font-size">We use these cookies to measure the effectiveness of our marketing, to offer you the most relevant insights and information and to tailor our communications with you.</p>
                    </div>
                </div>
                
                <button class="general-button turqiouse-button">Save and close</button>
                <input type="hidden" name="postAction" value="cookie-settings" />
            </form>

        </div>
    </div>
    <span class="expand-cookie-popout"><img src="<?php echo IMAGES_FOLDER; ?>/shapes/arrow_down.svg" alt="Expand and shrink"> <span>Expand</span></span>
</div>
<?php /*
<a href="/#" class="close-open-cookie">
    <img src="<?php echo IMAGES_FOLDER; ?>/shapes/cog.svg" alt="Close">
</a>
*/ ?>