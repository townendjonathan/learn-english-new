import $ from 'jquery';

export function dropdown(withAttr, changeAttr) {

    $('.dropdown-link:not(.no-dropdown)').off('click');

    $('.dropdown-link:not(.no-dropdown)').on('click', function (e) {
        e.preventDefault();
        const $this = $(this);

        const $icon = $this.find('.fl-accordion-button-icon');

        if ($this.hasClass('has-open')) {
            $this.siblings('.hidden-dropdown').slideUp('open-content');
            $this.removeClass('has-open');
            setTimeout(function () {
                $this.closest('.dropdown-row').removeClass('has-open');
            }, 300);
            $this.attr('aria-expanded', false);
            $this.find('.dropdown-link_image span').text('Open');
            $icon.removeClass('fa-minus').addClass('fa-plus');
        } else {
            $this.siblings('.hidden-dropdown').slideDown('open-content');
            $this.addClass('has-open');
            $this.closest('.dropdown-row').addClass('has-open');
            $this.attr('aria-expanded', true);
            const $siblings = $this.closest('.dropdown-row').siblings('.dropdown-row');
            if ($siblings.length > 0) {
                $siblings.find('.hidden-dropdown').slideUp('open-content');
                $siblings.find('.dropdown-link').removeClass('has-open');
                $siblings.find('.fl-accordion-button-icon').removeClass('fa-minus').addClass('fa-plus');
            }
            $this.find('.dropdown-link_image span').text('Close');
            $icon.removeClass('fa-plus').addClass('fa-minus');
        }
    }); 
}