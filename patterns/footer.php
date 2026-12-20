<?php
/**
 * Title: Pied de page des Bâtisseurs de rêve
 * Slug: lbdr-onirique/footer
 * Inserter: no
 */
?>
<!-- wp:group {"className":"lbdr-footer","layout":{"type":"default"}} -->
<div class="wp-block-group lbdr-footer">
    <!-- wp:group {"className":"lbdr-footer-inner","layout":{"type":"default"}} -->
    <div class="wp-block-group lbdr-footer-inner">
        <!-- wp:group {"layout":{"type":"default"}} -->
        <div class="wp-block-group">
            <!-- wp:site-logo {"width":64} /-->
            <!-- wp:site-title {"level":0} /-->
            <!-- wp:paragraph -->
            <p>Jeu de rôle et jeux de société à Orléans.</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->
        <!-- wp:navigation {"ariaLabel":"Liens de pied de page","overlayMenu":"never","className":"lbdr-footer-nav","layout":{"type":"flex","orientation":"vertical"}} -->
        <?php foreach ([
            'Contact' => 'contact',
            'Horaires et lieux' => 'horaires-et-lieux',
            'Règlement intérieur' => 'reglement-interieur',
            'Mentions légales' => 'mentions-legales',
            'Données personnelles' => 'gestion-donnee-personnel',
        ] as $label => $slug) : ?>
            <!-- wp:navigation-link <?php echo wp_json_encode(['label' => $label, 'url' => lbdr_onirique_page($slug)], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?> /-->
        <?php endforeach; ?>
        <!-- /wp:navigation -->
        <!-- wp:pattern {"slug":"lbdr-onirique/social"} /-->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->
