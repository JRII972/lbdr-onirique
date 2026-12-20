<?php
/**
 * Title: À chacun son univers
 * Slug: lbdr-onirique/univers
 * Categories: featured
 */
$univers = [
    ['M5 4l4 1 10 12-2 2L5 7z M14 20l6-6 M18 18l4 4', 'Fantasy', 'Des terres de légende, des quêtes et des créatures surnaturelles.', 'univers-et-jeux/fantasy'],
    ['M6 6h12v12H6z M9 9h6v6H9z M9 2v4m6-4v4M9 18v4m6-4v4M2 9h4m-4 6h4m12-6h4m-4 6h4', 'Cyberpunk', 'Des rues saturées de néons où les corporations font la loi.', 'univers-et-jeux/cyberpunk'],
    ['M2 20h20 M4 19V8l4 2 3-6 1 8 6-3v10 M7 14h1m6 1h1 M18 3l-2 3', 'Post-apocalyptique', 'Survivre et reconstruire ensemble après la catastrophe.', 'univers-et-jeux/post-apocalyptique'],
    ['M5 3h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z M7 7h.3 M17 7h.3 M12 12h.3 M7 17h.3 M17 17h.3', 'Jeux de société', 'Coopérez, bluffez ou affinez votre stratégie autour du plateau.', 'jeux-de-societe'],
];
?>
<!-- wp:group {"tagName":"section","className":"lbdr-section lbdr-univers"} -->
<section class="wp-block-group lbdr-section lbdr-univers">
<!-- wp:group -->
<div class="wp-block-group">
<!-- wp:heading -->
<h2 class="wp-block-heading">À chacun son univers</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Envie de partir à l’aventure ou de sortir un jeu de la ludothèque ? Découvrez nos univers de jeu de rôle et nos jeux de société.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"lbdr-univers-grille"} -->
<div class="wp-block-group lbdr-univers-grille">
<?php foreach ($univers as [$icone, $titre, $texte, $page]) : ?>
<!-- wp:group {"className":"lbdr-univers-tuile"} -->
<div class="wp-block-group lbdr-univers-tuile">
<!-- wp:html -->
<svg width="40" height="40" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="<?php echo esc_attr($icone); ?>"/></svg>
<!-- /wp:html -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url(lbdr_onirique_page($page)); ?>"><?php echo esc_html($titre); ?></a></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php echo esc_html($texte); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
