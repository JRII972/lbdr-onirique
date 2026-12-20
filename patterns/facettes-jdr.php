<?php
/**
 * Title: Les facettes du jeu de rôle
 * Slug: lbdr-onirique/facettes-jdr
 * Categories: featured
 */

$facettes = [
    ['⚄', 'S’initier', 'Comprendre le jeu de rôle et découvrir à quoi ressemble une première séance.', lbdr_onirique_page('decouvrir-le-jeu-de-role').'#premiere-seance', 'ivoire'],
    ['◈', 'Explorer les univers', 'Fantasy, science-fiction, enquête : trouve une ambiance qui te donne envie de jouer.', lbdr_onirique_page('univers-et-jeux'), 'brume'],
    ['⚄', 'One-shot ou campagne', 'Une aventure en une soirée ou une histoire qui se poursuit de séance en séance.', lbdr_onirique_page('decouvrir-le-jeu-de-role').'#formats-de-partie', 'cuivre'],
    ['✎', 'Mener une partie', 'Découvrir les bonnes pratiques et proposer une partie à ta table.', lbdr_onirique_page('decouvrir-le-crom').'#mener-une-partie', 'sauge'],
];
?>
<!-- wp:group {"tagName":"section","className":"lbdr-section lbdr-facettes","layout":{"type":"default"}} -->
<section class="wp-block-group lbdr-section lbdr-facettes">
    <!-- wp:group {"className":"lbdr-facettes-intro","layout":{"type":"default"}} -->
    <div class="wp-block-group lbdr-facettes-intro">
        <!-- wp:paragraph {"className":"lbdr-eyebrow"} -->
        <p class="lbdr-eyebrow">Découvrir le jeu de rôle</p>
        <!-- /wp:paragraph -->
        <!-- wp:heading -->
        <h2 class="wp-block-heading">Le jeu de rôle sous toutes ses facettes</h2>
        <!-- /wp:heading -->
        <!-- wp:paragraph -->
        <p>Autour d’une table, on invente des histoires ensemble. Il y a plusieurs façons de prendre part à l’aventure.</p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->
    <!-- wp:group {"className":"lbdr-facettes-grille","layout":{"type":"default"}} -->
    <div class="wp-block-group lbdr-facettes-grille">
        <?php foreach ($facettes as [$icon, $title, $description, $url, $tone]) : ?>
            <!-- wp:group {"className":"lbdr-facette lbdr-facette--<?php echo esc_attr($tone); ?>","layout":{"type":"default"}} -->
            <div class="wp-block-group lbdr-facette lbdr-facette--<?php echo esc_attr($tone); ?>">
                <!-- wp:html -->
                <span class="lbdr-facette-signe" aria-hidden="true"><?php echo esc_html($icon); ?></span>
                <!-- /wp:html -->
                <!-- wp:heading {"level":3} -->
                <h3 class="wp-block-heading"><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($title); ?></a></h3>
                <!-- /wp:heading -->
                <!-- wp:paragraph -->
                <p><?php echo esc_html($description); ?></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        <?php endforeach; ?>
    </div>
    <!-- /wp:group -->
</section>
<!-- /wp:group -->
