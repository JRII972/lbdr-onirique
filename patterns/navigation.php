<?php
/**
 * Title: En-tête des Bâtisseurs de rêve
 * Slug: lbdr-onirique/navigation
 * Inserter: no
 */

$links = [
    'Découvrir' => [
        'Jeu de rôle' => 'decouvrir-le-jeu-de-role',
        'Jeux de société' => 'jeux-de-societe',
        'Univers et types de jeux' => 'univers-et-jeux',
        'Première partie sur CROM' => 'decouvrir-le-crom',
    ],
    'Événements' => [
        'Tous les événements' => 'evenements',
        'Joutes Oniriques' => 'joutes-oniriques',
        'Week-end FSV' => 'week-end-fsv',
    ],
    'L’association' => [
        'Devenir membre' => 'devenir-membre-proposition',
        'Horaires et lieux' => 'horaires-et-lieux',
        'Notre histoire' => 'notre-histoire',
        'Contact' => 'contact',
    ],
];
$vdr = [];
if (post_type_exists('vdr_recit') && taxonomy_exists('vdr_categorie')) {
    $vdr['Toutes les VDR'] = get_post_type_archive_link('vdr_recit');
    foreach (['Histoires de table' => 'histoires-de-table', 'Personnages disparus' => 'personnages-disparus'] as $label => $slug) {
        $url = get_term_link($slug, 'vdr_categorie');
        if (! is_wp_error($url)) {
            $vdr[$label] = $url;
        }
    }
}
?>
<!-- wp:group {"className":"lbdr-nav","layout":{"type":"default"}} -->
<div class="wp-block-group lbdr-nav">
    <!-- wp:group {"className":"lbdr-nav-inner","layout":{"type":"default"}} -->
    <div class="wp-block-group lbdr-nav-inner">
        <!-- wp:group {"className":"lbdr-nav-brand","layout":{"type":"default"}} -->
        <div class="wp-block-group lbdr-nav-brand">
            <!-- wp:site-logo {"width":52} /-->
            <!-- wp:site-title {"level":0} /-->
        </div>
        <!-- /wp:group -->
        <!-- wp:group {"className":"lbdr-nav-row","layout":{"type":"default"}} -->
        <div class="wp-block-group lbdr-nav-row">
        <!-- wp:navigation {"ariaLabel":"Navigation principale","className":"lbdr-primary-nav","overlayMenu":"mobile","overlayBackgroundColor":"nuit","overlayTextColor":"ivoire","hasIcon":false,"openSubmenusOnClick":true,"layout":{"type":"flex","justifyContent":"center"}} -->
        <?php foreach ($links as $section => $children) : ?>
            <!-- wp:navigation-submenu <?php echo wp_json_encode(['label' => $section], JSON_UNESCAPED_UNICODE); ?> -->
            <?php foreach ($children as $label => $slug) : ?>
                <!-- wp:navigation-link <?php echo wp_json_encode(['label' => $label, 'url' => lbdr_onirique_page($slug)], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?> /-->
            <?php endforeach; ?>
            <!-- /wp:navigation-submenu -->
        <?php endforeach; ?>
        <?php if ($vdr) : ?>
            <!-- wp:navigation-submenu {"label":"VDR"} -->
            <?php foreach ($vdr as $label => $url) : ?>
                <!-- wp:navigation-link <?php echo wp_json_encode(['label' => $label, 'url' => $url], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?> /-->
            <?php endforeach; ?>
            <!-- /wp:navigation-submenu -->
        <?php endif; ?>
        <!-- wp:navigation-link <?php echo wp_json_encode(['label' => 'Shop', 'url' => 'https://www.helloasso.com/associations/les-batisseurs-de-reves'], JSON_UNESCAPED_SLASHES); ?> /-->
        <!-- wp:navigation-link <?php echo wp_json_encode(['label' => 'CROM', 'url' => lbdr_onirique_crom()], JSON_UNESCAPED_SLASHES); ?> /-->
        <!-- /wp:navigation -->
        <!-- wp:search {"label":"Rechercher sur le site","showLabel":false,"placeholder":"Rechercher…","buttonText":"Rechercher","buttonPosition":"button-inside","buttonUseIcon":true,"className":"lbdr-nav-search"} /-->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->
