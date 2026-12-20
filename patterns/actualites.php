<?php
/**
 * Title: Nos actualités
 * Slug: lbdr-onirique/actualites
 * Categories: featured
 */

$archive = (int) get_option('page_for_posts');
$links = [
    ['joutes-oniriques', 'Les Joutes Oniriques', 'joutes-horizontal.webp'],
    ['week-end-fsv', 'Le week-end FSV', 'accueil-horizontal.webp'],
    ['evenements', 'Nos événements', ''],
];
?>
<!-- wp:group {"tagName":"section","className":"lbdr-section lbdr-news","layout":{"type":"default"}} -->
<section class="wp-block-group lbdr-section lbdr-news">
    <!-- wp:paragraph {"className":"lbdr-eyebrow"} -->
    <p class="lbdr-eyebrow">À la une</p>
    <!-- /wp:paragraph -->
    <!-- wp:heading -->
    <h2 class="wp-block-heading">Nos actus</h2>
    <!-- /wp:heading -->
    <!-- wp:query {"query":{"perPage":3,"postType":"post","order":"desc","orderBy":"date","sticky":"","inherit":false}} -->
    <div class="wp-block-query">
        <!-- wp:post-template {"className":"lbdr-news-grid"} -->
            <!-- wp:group {"tagName":"article","className":"lbdr-news-card","layout":{"type":"default"}} -->
            <article class="wp-block-group lbdr-news-card">
                <!-- wp:post-featured-image {"sizeSlug":"large"} /-->
                <!-- wp:post-title {"level":3,"isLink":true} /-->
            </article>
            <!-- /wp:group -->
        <!-- /wp:post-template -->
        <!-- wp:query-no-results -->
            <!-- wp:group {"className":"lbdr-news-grid","layout":{"type":"default"}} -->
            <div class="wp-block-group lbdr-news-grid">
            <?php foreach ($links as [$slug, $label, $image]) : ?>
                <!-- wp:group {"tagName":"article","className":"lbdr-news-card","layout":{"type":"default"}} -->
                <article class="wp-block-group lbdr-news-card">
                    <?php if ($image !== '') : ?>
                    <!-- wp:image -->
                    <figure class="wp-block-image"><img src="<?php echo esc_url(get_theme_file_uri('assets/media/'.$image)); ?>" alt=""/></figure>
                    <!-- /wp:image -->
                    <?php endif; ?>
                    <!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><a href="<?php echo esc_url(lbdr_onirique_page($slug)); ?>"><?php echo esc_html($label); ?></a></h3>
                    <!-- /wp:heading -->
                </article>
                <!-- /wp:group -->
            <?php endforeach; ?>
            </div>
            <!-- /wp:group -->
        <!-- /wp:query-no-results -->
    </div>
    <!-- /wp:query -->
    <!-- wp:buttons -->
    <div class="wp-block-buttons">
        <!-- wp:button {"className":"is-style-outline"} -->
        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url($archive ? get_permalink($archive) : lbdr_onirique_page('actualites')); ?>">Voir toutes les actus</a></div>
        <!-- /wp:button -->
    </div>
    <!-- /wp:buttons -->
</section>
<!-- /wp:group -->
