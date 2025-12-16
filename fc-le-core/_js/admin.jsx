// /* eslint-disable no-undef */
import $ from 'jquery';

$(function(){
    
    const $ = jQuery;

    themeMediaUploader();
    themeSortable();
    themePostAutocomplete();
    labelInnerBlockAppenders();

});

function themeMediaUploader() {
    const $media_wrappers = $('.fc-theme-media-wrapper');
    if ($media_wrappers.length > 0) {
        var mediaUploader;
        $media_wrappers.each(function() {
            const $wrapper = $(this);
            
            const $upload = $('.fc-theme-media-upload', $wrapper);
            const $remove = $('.fc-theme-media-remove', $wrapper);
            const $input = $('input[type="hidden"]', $wrapper);
            const $output = $('.fc-theme-media-output', $wrapper);

            $upload.off('click');
            $upload.on('click', function(e) {
                e.preventDefault();
                if (!mediaUploader) {
                    mediaUploader = wp.media({
                        title: 'Choose an Image',
                        button: { text: 'Choose Image' },
                        multiple: false
                    });
                    mediaUploader.on('select', function() {
                        var attachment = mediaUploader.state().get('selection').first().toJSON();
                        $input.val(attachment.id);
                        $output.html('<img src="' + attachment.sizes.full.url + '"/>');
                    });
                }
                mediaUploader.open();
            });

            $remove.off('click');
            $remove.on('click', function(e) {
                e.preventDefault();
                $input.val('');
                $output.html('');
            });
        });
    }
}

function themeSortable() {
    const $ = jQuery;
    
    const $sortables = $('.fc-theme-sortable');
    if ($sortables.length > 0) {
        $sortables.each(function() {
            const $sortable = $(this);
            $sortable.sortable({

            });
            $sortable.disableSelection();
        });
    }
}

function themePostAutocomplete() {
    const $ = jQuery;

    const $postAutos = $('.fc-theme-post-autocomplete');
    if($postAutos.length > 0) {
        $postAutos.each(function() {
            const $input = $(this);
            const postTypes = $input.attr('data-post-types') ? $input.attr('data-post-types').toString().split('|') : ['page'];
            
            $input.autocomplete({
                source: function(request, response) {
                    
                    $.ajax({
                        url: window.fcTheme.ajaxURL,
                        method: 'POST',
                        dataType: 'json',
                        data: {
                            action: 'fc_theme_post_autocomplete',
                            nonce: window.fcTheme.nonce,
                            term: request.term,
                            post_types: postTypes
                        },
                        success: function(data) {
                            response(data);
                        }
                    });
                },
                minLength: 2,
                select: function(event, ui) {
                    $input.val(ui.item.value);
                    $input.siblings('input[name="themeTaxMeta_LandingPageID"]').val(ui.item.id);
                    return false;
                }
            });
        });
    }
    
}

function labelInnerBlockAppenders() {
    // Only run where the block editor exists and wp.data is available
    if (typeof wp === 'undefined' || !wp.data || !wp.data.select) {
        return;
    }

    const selectEditor = wp.data.select('core/block-editor');
    const selectBlocks = wp.data.select('core/blocks');

    let rafScheduled = false;
    const scheduleUpdate = () => {
        if (rafScheduled) return;
        rafScheduled = true;
        window.requestAnimationFrame(() => {
            rafScheduled = false;
            updateLabels();
        });
    };

    const updateLabels = () => {
        if (!selectEditor || !selectBlocks) {
            return;
        }
        const buttons = document.querySelectorAll('.block-editor-block-list__layout .block-list-appender button');
        buttons.forEach((button) => {
            const parentBlock = button.closest('.block-editor-block-list__block');
            if (!parentBlock) {
                return;
            }

            const clientId = parentBlock.getAttribute('data-block');
            const block = clientId ? selectEditor.getBlock(clientId) : null;
            const blockTypeName = block ? block.name : parentBlock.getAttribute('data-type');
            const blockType = blockTypeName ? selectBlocks.getBlockType(blockTypeName) : null;
            const blockTitle = blockType && blockType.title ? blockType.title : (blockTypeName || 'block');

            const label = `Add block to ${blockTitle}`;
            button.setAttribute('data-fc-appender-label', label);
            button.setAttribute('aria-label', label);
        });
    };

    // Initial run
    updateLabels();

    // Watch for DOM changes to keep labels in sync when inserters are added/removed
    const observer = new MutationObserver(scheduleUpdate);
    observer.observe(document.body, { childList: true, subtree: true });
}
