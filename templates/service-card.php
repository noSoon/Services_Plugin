<a href="<?php echo esc_url(get_permalink()); ?>">
    <div class="service-card">
        <?php if ($image): ?>
            <div class="service-card-image">
                <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" loading="lazy" />
            </div>
        <?php endif; ?>
        <h3 class="service-card-title"> <?php the_title(); ?> </h3>
        <p class="service-card-description"> <?php echo esc_html($description); ?> </p>
        <?php if ($price): ?>
            <p class="service-card-price"> <?php echo esc_html(number_format($price, 2)); ?>$</p>
        <?php endif; ?>
    </div>
</a>