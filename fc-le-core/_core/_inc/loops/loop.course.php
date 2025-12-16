<li class="courses-block__listings__list-item" data-course-id="<?php echo esc_attr($course->ID); ?>">
    <h4 class='courses-block__listings__title'><a href="<?php echo esc_url(get_permalink($course->ID)); ?>" title="View <?php echo esc_attr($course->post_title); ?> course details"><?php echo esc_html($course->post_title); ?></a></h4>
    <?php if(isset($course->themeMeta_All_Excerpt) && $course->themeMeta_All_Excerpt) { ?>
    <p><?php echo esc_html($course->themeMeta_All_Excerpt); ?></p>
    <?php } ?>
    <?php if(isset($course->course_starts_string) && $course->course_starts_string) { ?>
    <span class='course-start-date'><i class='fas fa-clock'></i>Starts in <?php echo esc_html($course->course_starts_string); ?></span>
    <?php } ?>
    <?php if(isset($course->departments_string) && $course->departments_string) { ?>
    <span class='course-department'><?php echo esc_html($course->departments_string); ?></span>
    <?php } ?>
</li>