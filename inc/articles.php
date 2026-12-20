<?php

defined('ABSPATH') || exit;

/** Paramètres de recherche des listes d’articles, indépendants des routes des archives WordPress. */
add_filter('query_vars', static function (array $vars): array {
    return array_merge($vars, ['actu_recherche', 'actu_categorie', 'actu_etiquette', 'actu_annee', 'actu_tri']);
});

function lbdr_onirique_critere_article(WP_Query $query, string $nom): string
{
    $valeur = $query->get($nom, '');

    return is_scalar($valeur) ? sanitize_text_field((string) $valeur) : '';
}

function lbdr_onirique_tris_articles(): array
{
    return [
        'recent' => ['Les plus récents', 'date', 'DESC'],
        'ancien' => ['Les plus anciens', 'date', 'ASC'],
        'titre-asc' => ['Titre (A à Z)', 'title', 'ASC'],
        'titre-desc' => ['Titre (Z à A)', 'title', 'DESC'],
    ];
}

/** La liste et ses pages suivantes reposent sur la requête principale de WordPress. */
add_action('pre_get_posts', static function (WP_Query $query): void {
    if (is_admin() || ! $query->is_main_query() || $query->is_feed()
        || ! ($query->is_home() || $query->is_category() || $query->is_tag() || $query->is_date() || $query->is_author()
            || $query->is_search())) {
        return;
    }

    if (! $query->is_search()) {
        $query->set('post_type', 'post');
        $query->set('ignore_sticky_posts', true);
    }
    $recherche = lbdr_onirique_critere_article($query, 'actu_recherche');
    if ($recherche !== '') {
        $query->set('s', $recherche);
    }
    foreach (['actu_categorie' => 'cat', 'actu_etiquette' => 'tag_id', 'actu_annee' => 'year'] as $champ => $variable) {
        $valeur = lbdr_onirique_critere_article($query, $champ);
        if (ctype_digit($valeur) && (int) $valeur > 0) {
            $query->set($variable, (int) $valeur);
            if ($query->is_search()) {
                $query->set('post_type', 'post');
            }
        }
    }
    $tri = lbdr_onirique_critere_article($query, 'actu_tri');
    if ($tri === 'pertinence' && $query->is_search()) {
        $query->set('orderby', 'relevance');
    } elseif ($tri !== '' || ! $query->is_search()) {
        [, $orderby, $order] = lbdr_onirique_tris_articles()[$tri] ?? lbdr_onirique_tris_articles()['recent'];
        $query->set('orderby', [$orderby => $order, 'ID' => $order]);
    }
});

/** Formulaire commun à la page Actualités et aux archives d’articles. */
add_shortcode('lbdr_filtres_articles', static function (): string {
    global $wp_query, $wpdb;

    $page = (int) get_option('page_for_posts');
    $url = $page ? get_permalink($page) : home_url('/');
    $rechercheSite = is_search();
    $recherche = $rechercheSite ? get_search_query(false) : lbdr_onirique_critere_article($wp_query, 'actu_recherche');
    $categorie = (int) lbdr_onirique_critere_article($wp_query, 'actu_categorie') ?: (is_category() ? get_queried_object_id() : 0);
    $etiquette = (int) lbdr_onirique_critere_article($wp_query, 'actu_etiquette') ?: (is_tag() ? get_queried_object_id() : 0);
    $annee = (int) lbdr_onirique_critere_article($wp_query, 'actu_annee') ?: (int) get_query_var('year');
    $tri = lbdr_onirique_critere_article($wp_query, 'actu_tri') ?: ($rechercheSite ? 'pertinence' : 'recent');
    $categories = get_categories(['hide_empty' => true]);
    $etiquettes = get_tags(['hide_empty' => true]);
    $annees = $wpdb->get_col("SELECT DISTINCT YEAR(post_date) FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status = 'publish' ORDER BY 1 DESC");
    $criteres = [
        ['actu_categorie', 'Catégorie', 'Toutes les catégories', $categorie, wp_list_pluck($categories, 'name', 'term_id')],
    ];
    if (! empty($etiquettes) && ! is_wp_error($etiquettes)) {
        $criteres[] = ['actu_etiquette', 'Étiquette', 'Toutes les étiquettes', $etiquette, wp_list_pluck($etiquettes, 'name', 'term_id')];
    }
    if ($annees !== []) {
        $criteres[] = ['actu_annee', 'Année', 'Toutes les années', $annee, array_combine($annees, $annees)];
    }
    $tris = lbdr_onirique_tris_articles();
    if ($rechercheSite) {
        $tris = ['pertinence' => ['Pertinence']] + $tris;
    }
    $nombre = (int) $wp_query->found_posts;
    $permalienSimple = ! $rechercheSite && $page && ! get_option('permalink_structure');
    $action = $rechercheSite || $permalienSimple ? home_url('/') : $url;
    $reinitialiser = $rechercheSite ? get_search_link($recherche) : $url;

    ob_start();
    ?>
    <form class="lbdr-filtres-articles" method="get" action="<?php echo esc_url($action); ?>" aria-label="Rechercher et filtrer les articles">
        <?php if ($permalienSimple) : ?><input type="hidden" name="page_id" value="<?php echo esc_attr((string) $page); ?>"><?php endif; ?>
        <label class="lbdr-filtre-recherche"><?php echo $rechercheSite ? 'Rechercher sur le site' : 'Rechercher un article'; ?>
            <input class="input" type="search" name="<?php echo $rechercheSite ? 's' : 'actu_recherche'; ?>" value="<?php echo esc_attr($recherche); ?>" placeholder="Mot-clé…">
        </label>
        <?php foreach ($criteres as [$nom, $libelle, $tous, $selection, $options]) : ?>
            <label><?php echo esc_html($libelle); ?>
                <select class="select" name="<?php echo esc_attr($nom); ?>">
                    <option value=""><?php echo esc_html($tous); ?></option>
                    <?php foreach ($options as $valeur => $texte) : ?>
                        <option value="<?php echo esc_attr((string) $valeur); ?>" <?php selected($selection, $valeur); ?>><?php echo esc_html((string) $texte); ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        <?php endforeach; ?>
        <label>Trier par
            <select class="select" name="actu_tri">
                <?php foreach ($tris as $valeur => [$libelle]) : ?>
                    <option value="<?php echo esc_attr($valeur); ?>" <?php selected($tri, $valeur); ?>><?php echo esc_html($libelle); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <div class="lbdr-filtres-actions">
            <button type="submit" class="btn btn-primary">Appliquer</button>
            <a class="btn btn-outline" href="<?php echo esc_url($reinitialiser); ?>">Réinitialiser</a>
        </div>
    </form>
    <p class="lbdr-filtres-resultats"><?php echo esc_html(number_format_i18n($nombre).' '.($rechercheSite ? ($nombre === 1 ? 'résultat' : 'résultats') : ($nombre === 1 ? 'article' : 'articles'))); ?></p>
    <?php

    return (string) ob_get_clean();
});

// Un shortcode inclus dans un pattern de modèle est rendu après les shortcodes du modèle.
add_filter('render_block_core/shortcode', static function (string $html, array $block): string {
    if (trim($block['innerHTML'] ?? '') === '[lbdr_filtres_articles]') {
        return do_shortcode('[lbdr_filtres_articles]');
    }

    return $html;
}, 10, 2);
