<?php

    get_header();

?>
<div class="service-all-content">
    <div class="service-main-container">
        <div class="service-main-left">
            <h1><?php the_title(); ?></h1>
            <div class="service-excerpt">
                <?php
                if (has_excerpt()) {
                    the_excerpt();
                } else {
                    echo wp_trim_words(get_the_content(), 60, '...');
                }
                ?>
            </div>
            <hr>
            <div class="service-price">
                <?php
                $price = get_field('price');
                if ($price) {
                    echo esc_html(number_format($price, 2)) . '$';
                }
                ?>
            </div>
        </div>
        <div class="service-main-right">
            <?php
            $image = get_field('image');
            if ($image):
            ?>
                <img class="service-image" src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" loading="lazy" />
            <?php endif; ?>
        </div>

    </div>
    <div class="service-block-content">
        <?php the_content(); ?>
    </div>
</div>
<?php

    get_footer();

?>