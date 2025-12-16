<?php

    define('WP_USE_THEMES', false);
    define('FOLDER_ROOT', $_SERVER['DOCUMENT_ROOT']);

    require(FOLDER_ROOT.'/wp-load.php');

    // Create a second database connection
    $live_db = new wpdb('root', 'root', 'uoc_live', 'localhost');

    // (Optional) set charset and collation to match WordPress defaults
    $live_db->set_charset($live_db->dbh, $wpdb->charset, $wpdb->collate);
    $live_db->prefix = 'chi_';

    
    // $results = $live_db->get_results("
    //     SELECT * FROM {$live_db->prefix}posts WHERE post_type = 'post' LIMIT 10
    // ");

    $migration_process = isset($_GET['process']) ? sanitize_key($_GET['process']) : false;

    switch($migration_process)
    {
        case 'attachments':
            include_once('migrate.attachments.php');
            break;
        case 'modules':
            include_once('migrate.modules.php');
            break;
        case 'campuses':
            include_once('migrate.campuses.php');
            break;
        case 'taxonomies':
            include_once('migrate.taxonomies.php');
            break;
        case 'course-records':
            include_once('migrate.course-records.php');
            break;
        case 'course-meta':
            include_once('migrate.course-meta.php');
            break;
        case 'course-content':
            include_once('migrate.course-content.php');
            break;
        case 'people':
            include_once('migrate.people.php');
            break;
        case 'people-content':
            include_once('migrate.people-content.php');
            break;
        case 'people-meta':
            include_once('migrate.people-meta.php');
            break;
        case 'accommodation':
            include_once('migrate.accommodation.php');
            break;
        case 'accommodation-content':
            include_once('migrate.accommodation-content.php');
            break;
        case 'accommodation-meta':
            include_once('migrate.accommodation-meta.php');
            break;
        case 'subjects':
            include_once('migrate.subjects.php');
            break;
        case 'documents':
            include_once('migrate.documents.php');
            break;
        case 'documents-meta':
            include_once('migrate.documents-meta.php');
            break;
        case 'blog':
            include_once('migrate.blog.php');
            break;
        case 'blog-meta':
            include_once('migrate.blog-meta.php');
            break;
        case 'blog-content':
            include_once('migrate.blog-content.php');
            break;
        case 'news':
            include_once('migrate.news.php');
            break;
        case 'news-meta':
            include_once('migrate.news-meta.php');
            break;
        case 'news-content':
            include_once('migrate.news-content.php');
            break;
        case 'events':
            include_once('migrate.events.php');
            break;
        default:
            echo "No migration process specified.";
            break;
    }

    exit;