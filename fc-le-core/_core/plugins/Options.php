<?php

class Options {
    
    public function __construct()
	{ 
        add_action('customize_register', array($this, 'themeOpts_SiteIdentity'));

        add_action('customize_register', array($this, 'themeOpts_ContactInfo'));

        add_action('customize_register', array($this, 'themeOpts_SocialMedia'));

        //add_action('customize_register', array($this, 'themeOpts_Tracking'));
    }

    

    public function themeOpts_SiteIdentity($wp_customize) 
    { 
        $wp_customize->add_setting('themeOpt_SI_Default_InfoBreak1', array('sanitize_callback' => '__return_null'));
        $wp_customize->add_control('themeOpt_SI_Default_InfoBreak1', array(
            'type' => 'hidden',
            'label' => '----------------------------------------',
            'section' => 'title_tagline',
            'settings' => 'themeOpt_SI_Default_InfoBreak1',
        ));
        
        $wp_customize->add_setting('themeOpt_SI_Logo');
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'themeOpt_SI_Logo', array(
            'label' => 'Site Logo',
            'description' => 'Upload a logo for your site',
            'section' => 'title_tagline',
            'settings' => 'themeOpt_SI_Logo',
        )));

        $wp_customize->add_setting('themeOpt_SI_LogoWT');
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'themeOpt_SI_LogoWT', array(
            'label' => 'Site Logo White Text',
            'description' => 'Upload a logo for your site with white text',
            'section' => 'title_tagline',
            'settings' => 'themeOpt_SI_LogoWT',
        )));

        $wp_customize->add_setting('themeOpt_SI_Default_InfoBreak2', array('sanitize_callback' => '__return_null'));
        $wp_customize->add_control('themeOpt_SI_Default_InfoBreak2', array(
            'type' => 'hidden',
            'label' => '----------------------------------------',
            'section' => 'title_tagline',
            'settings' => 'themeOpt_SI_Default_InfoBreak2',
        ));
    }

    public function themeOpts_ContactInfo($wp_customize) 
    {
        $wp_customize->add_section( 'themeOptSection_ContactInfo', array(
            'title' => 'Contact Information',
            'priority' => 50,
        ));

        $wp_customize->add_setting('themeOpt_CI_OrgName', array('sanitize_callback' => 'sanitize_text_field'));
        $wp_customize->add_control('themeOpt_CI_OrgName', array(
            'type' => 'text',
            'label' => 'Organisation Name',
            'description' => 'The name of your organisation',
            'section' => 'themeOptSection_ContactInfo',
            'settings' => 'themeOpt_CI_OrgName',
        ));

        $wp_customize->add_setting('themeOpt_CI_Address', array('sanitize_callback' => 'sanitize_textarea_field'));
        $wp_customize->add_control('themeOpt_CI_Address', array(
            'type' => 'textarea',
            'label' => 'Primary Address',
            'description' => 'The physical address of your organisation',
            'section' => 'themeOptSection_ContactInfo',
            'settings' => 'themeOpt_CI_Address',
        ));

        $wp_customize->add_setting('themeOpt_MA_Default_InfoBreak1', array('sanitize_callback' => '__return_null'));
        $wp_customize->add_control('themeOpt_MA_Default_InfoBreak1', array(
            'type' => 'hidden',
            'label' => '----------------------------------------',
            'section' => 'themeOptSection_ContactInfo',
            'settings' => 'themeOpt_MA_Default_InfoBreak1',
        ));

        $wp_customize->add_setting('themeOpt_CI_Telephone', array('sanitize_callback' => 'sanitize_text_field'));
        $wp_customize->add_control('themeOpt_CI_Telephone', array(
            'type' => 'text',
            'label' => 'General Contact Telephone Number',
            'description' => 'The primary contact telephone number',
            'section' => 'themeOptSection_ContactInfo',
            'settings' => 'themeOpt_CI_Telephone',
            'input_attrs' => array('placeholder' => 'e.g. 01234 567 890')
        ));

        $wp_customize->add_setting('themeOpt_CI_Email', array('sanitize_callback' => 'sanitize_text_field'));
        $wp_customize->add_control('themeOpt_CI_Email', array(
            'type' => 'text',
            'label' => 'General Contact Email Address',
            'description' => 'The primary contact email address',
            'section' => 'themeOptSection_ContactInfo',
            'settings' => 'themeOpt_CI_Email',
            'input_attrs' => array('placeholder' => 'e.g. info@organisation.com')
        ));

        $alt_contacts = array(
            'Visits' => 'Visits',
            'Tours' => 'Tours',
            'OpenDay' => 'Open Days'
        );
        foreach ($alt_contacts as $key => $label)
        {

            $wp_customize->add_setting('themeOpt_MA_Default_InfoBreak'.$key, array('sanitize_callback' => '__return_null'));
            $wp_customize->add_control('themeOpt_MA_Default_InfoBreak'.$key, array(
                'type' => 'hidden',
                'label' => '----------------------------------------',
                'section' => 'themeOptSection_ContactInfo',
                'settings' => 'themeOpt_MA_Default_InfoBreak'.$key,
            ));

            $wp_customize->add_setting('themeOpt_CI_'.$key.'Telephone', array('sanitize_callback' => 'sanitize_text_field'));
            $wp_customize->add_control('themeOpt_CI_'.$key.'Telephone', array(
                'type' => 'text',
                'label' => $label.' Contact Telephone Number',
                'description' => 'The primary contact telephone number for '.$label,
                'section' => 'themeOptSection_ContactInfo',
                'settings' => 'themeOpt_CI_'.$key.'Telephone',
                'input_attrs' => array('placeholder' => 'e.g. 01234 567 890')
            ));

            $wp_customize->add_setting('themeOpt_CI_'.$key.'Email', array('sanitize_callback' => 'sanitize_text_field'));
            $wp_customize->add_control('themeOpt_CI_'.$key.'Email', array(
                'type' => 'text',
                'label' => $label.' Contact Email Address',
                'description' => 'The email address for '.$label,
                'section' => 'themeOptSection_ContactInfo',
                'settings' => 'themeOpt_CI_'.$key.'Email',
                'input_attrs' => array('placeholder' => 'e.g. '.strtolower($key).'@organisation.com')
            ));

        }

        
    }

    public function themeOpts_SocialMedia($wp_customize) 
    {
        $wp_customize->add_section( 'themeOptSection_SocialMedia', array(
            'title' => 'Social Media Accounts',
            'priority' => 50,
        ));

        $wp_customize->add_setting('themeOpt_SM_FacebookLink', array('sanitize_callback' => 'sanitize_url'));
        $wp_customize->add_control('themeOpt_SM_FacebookLink', array(
            'type' => 'text',
            'label' => 'Facebook Account URL',
            'description' => 'The full URL to your public Facebook profile',
            'section' => 'themeOptSection_SocialMedia',
            'settings' => 'themeOpt_SM_FacebookLink',
            'input_attrs' => array('placeholder' => 'e.g. https://www.facebook.com/myaccount')
        ));

        $wp_customize->add_setting('themeOpt_SM_InstagramLink', array('sanitize_callback' => 'sanitize_url'));
        $wp_customize->add_control('themeOpt_SM_InstagramLink', array(
            'type' => 'text',
            'label' => 'Instagram Account URL',
            'description' => 'The full URL to your public Instagram profile',
            'section' => 'themeOptSection_SocialMedia',
            'settings' => 'themeOpt_SM_InstagramLink',
            'input_attrs' => array('placeholder' => 'e.g. https://www.instagram.com/myaccount')
        ));

        $wp_customize->add_setting('themeOpt_SM_YoutubeLink', array('sanitize_callback' => 'sanitize_url'));
        $wp_customize->add_control('themeOpt_SM_YoutubeLink', array(
            'type' => 'text',
            'label' => 'Youtube Account URL',
            'description' => 'The full URL to your public YouTube profile',
            'section' => 'themeOptSection_SocialMedia',
            'settings' => 'themeOpt_SM_YoutubeLink',
            'input_attrs' => array('placeholder' => 'e.g. https://www.youtube.com/myaccount')
        ));

        $wp_customize->add_setting('themeOpt_SM_TikTokLink', array('sanitize_callback' => 'sanitize_url'));
        $wp_customize->add_control('themeOpt_SM_TikTokLink', array(
            'type' => 'text',
            'label' => 'TikTok Account URL',
            'description' => 'The full URL to your public TikTok profile',
            'section' => 'themeOptSection_SocialMedia',
            'settings' => 'themeOpt_SM_TikTokLink',
            'input_attrs' => array('placeholder' => 'e.g. https://www.tiktok.com/@myaccount')
        ));

    }

    public function themeOpts_Tracking($wp_customize)
    {
        $wp_customize->add_section('themeOptSection_AnalyticsTracking', array(
            'title' => 'Analytics and Tracking Settings',
            'priority' => 50,
        ));

        $wp_customize->add_setting('themeOpt_AT_GoogleAnalytics', array('sanitize_callback' => 'sanitize_text_field'));
        $wp_customize->add_control('themeOpt_AT_GoogleAnalytics', array(
            'type' => 'text',
            'label' => 'Google Anlaytics Tracking Reference',
            'description' => 'The Google Analytics account reference for standard web tracking',
            'section' => 'themeOptSection_AnalyticsTracking',
            'settings' => 'themeOpt_AT_GoogleAnalytics',
            'input_attrs' => array('placeholder' => 'e.g. G-AB1C234D5E')
        ));
    }

}