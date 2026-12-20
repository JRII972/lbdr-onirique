<?php
/**
 * Title: Liste des articles
 * Slug: lbdr-onirique/liste-articles
 * Inserter: no
 */
?>
    <!-- wp:group {"className":"lbdr-blog-archives","layout":{"type":"default"}} -->
    <div class="wp-block-group lbdr-blog-archives">
        <!-- wp:shortcode -->[lbdr_filtres_articles]<!-- /wp:shortcode -->
        <!-- wp:query {"query":{"inherit":true}} -->
        <div class="wp-block-query">
            <!-- wp:post-template {"className":"lbdr-blog-grille"} -->
                <!-- wp:group {"tagName":"article","className":"lbdr-blog-carte","layout":{"type":"default"}} -->
                <article class="wp-block-group lbdr-blog-carte">
                    <!-- wp:post-featured-image {"sizeSlug":"medium_large","isLink":true} /-->
                    <!-- wp:group {"className":"lbdr-blog-carte-texte","layout":{"type":"default"}} -->
                    <div class="wp-block-group lbdr-blog-carte-texte">
                        <!-- wp:post-date {"format":"d/m/Y"} /-->
                        <!-- wp:post-title {"level":2,"isLink":true} /-->
                        <!-- wp:post-excerpt /-->
                    </div>
                    <!-- /wp:group -->
                </article>
                <!-- /wp:group -->
            <!-- /wp:post-template -->
            <!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"center"}} -->
                <!-- wp:query-pagination-previous {"label":"Précédent"} /-->
                <!-- wp:query-pagination-numbers /-->
                <!-- wp:query-pagination-next {"label":"Suivant"} /-->
            <!-- /wp:query-pagination -->
            <!-- wp:query-no-results -->
                <!-- wp:paragraph -->
                <p>Aucun article ne correspond à votre recherche.</p>
                <!-- /wp:paragraph -->
            <!-- /wp:query-no-results -->
        </div>
        <!-- /wp:query -->
    </div>
    <!-- /wp:group -->
