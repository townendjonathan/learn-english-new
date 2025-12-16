<div class="search-popup">
    <div class="search-popup__surround">
        <div class="search-popup__inner">
            <form class="search-popup__form" action="/" method="GET" data-course-action="<?php echo esc_url(get_post_type_archive_link('course')); ?>" data-other-action="<?php echo esc_url(home_url('/')); ?>">
                <div class="search-popup__inner__top pg-sec-inner no-padding-top no-padding-bottom">
                    <fieldset>
                        <legend class="search-popup__inner__top__title">I'm looking for</legend>
                        <div class="search-popup__inner__top__buttons">
                            <label class="general-button white-border-button" for="search-type-courses">
                                <input type="radio" name="search-type" id="search-type-courses" value="courses" checked style="display:none;" checked>
                                Courses
                            </label>
                            <label class="general-button white-border-button" for="search-type-other">
                                <input type="radio" name="search-type" id="search-type-other" value="other" style="display:none;">
                                Something else
                            </label>
                        </div>
                    </fieldset>
                </div>
                <label class="search-title" for="search-field-focus">Search</label>
                <div class="search-popup__form_band">
                    <div class="pg-sec-inner no-padding-top no-padding-bottom">
                        <div class="search-popup__input-surround">
                            <input id="search-field-focus" type="text" name="s" class="search-popup__input" placeholder="Type here to search" autocomplete="off" required>
                        </div>
                        <?php if (isset($learning_levels) && $learning_levels) { ?>
                            <div class="search-popup__divider">
                                <select name="learning-level" class="search-popup__select">
                                    <option value="all">All courses</option>
                                    <?php foreach ($learning_levels as $level) { ?>
                                        <option value="<?php echo esc_attr($level->slug); ?>"><?php echo esc_html($level->name); ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        <?php } ?>
                        <div class="general-button with-input search-button">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="submit" value="">
                            <span>Search</span>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <button href="#" class="search-popup__close">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
</div>