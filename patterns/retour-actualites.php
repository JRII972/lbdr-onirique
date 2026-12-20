<?php
/**
 * Title: Retour aux actualités
 * Slug: lbdr-onirique/retour-actualites
 * Inserter: no
 */
$archive = (int) get_option('page_for_posts');
$url = $archive ? get_permalink($archive) : home_url('/');
?>
<!-- wp:buttons {"className":"lbdr-article-retour"} -->
<div class="wp-block-buttons lbdr-article-retour">
    <!-- wp:button {"className":"lbdr-btn-outline"} -->
    <div class="wp-block-button lbdr-btn-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url($url); ?>">← Toutes les actualités</a></div>
    <!-- /wp:button -->
</div>
<!-- /wp:buttons -->
