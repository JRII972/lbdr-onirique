<?php

defined('ABSPATH') || exit;

require_once __DIR__.'/inc/articles.php';
require_once __DIR__.'/inc/mises-a-jour.php';

function lbdr_onirique_page(string $slug): string
{
    $page = get_page_by_path($slug);
    return $page && $page->post_status === 'publish' ? get_permalink($page) : home_url('/'.$slug.'/');
}

function lbdr_onirique_crom(): string
{
    return function_exists('crom_link_base_url') ? crom_link_base_url() : '/crom';
}

add_action('after_setup_theme', static function (): void {
    add_theme_support('wp-block-styles');
    add_theme_support('responsive-embeds');
    add_theme_support('post-thumbnails');
});

add_action('init', static function (): void {
    add_post_type_support('page', 'custom-fields');
    register_post_meta('page', '_lbdr_surtitre', [
        'type' => 'string',
        'single' => true,
        'show_in_rest' => true,
        'revisions_enabled' => true,
        'sanitize_callback' => 'sanitize_text_field',
        'auth_callback' => static fn ($allowed, $key, $id, $user): bool => user_can($user, 'edit_post', $id),
    ]);
});

function lbdr_onirique_banniere_courte(): bool
{
    if (! is_page() || is_front_page() || is_page('joutes-oniriques')) {
        return false;
    }

    return in_array(get_page_template_slug(), ['', 'default', 'page-courte'], true);
}

function lbdr_onirique_navigation_superposee(): bool
{
    return is_front_page() || is_home() || is_singular('post') || lbdr_onirique_banniere_courte();
}

function lbdr_onirique_script(string $file, array $dependencies = []): void
{
    wp_enqueue_script('lbdr-onirique-'.$file, get_theme_file_uri('assets/'.$file.'.js'), $dependencies,
        (string) filemtime(get_theme_file_path('assets/'.$file.'.js')), true);
}

add_action('enqueue_block_editor_assets', static function (): void {
    $screen = get_current_screen();
    if (! $screen || ! in_array($screen->post_type, ['page', 'post'], true)) {
        return;
    }

    lbdr_onirique_script('edition', ['wp-components', 'wp-core-data', 'wp-data', 'wp-dom-ready', 'wp-editor', 'wp-element', 'wp-plugins']);
    wp_add_inline_script('lbdr-onirique-edition', 'window.lbdrEdition = '.wp_json_encode([
        'accueil' => (int) get_option('page_on_front'),
        'page' => $screen->post_type === 'page',
        'imageAccueil' => get_theme_file_uri('assets/media/accueil-horizontal.webp'),
        'imageJoutes' => get_theme_file_uri('assets/media/joutes-vertical.webp'),
        'imageJoutesMobile' => get_theme_file_uri('assets/media/joutes-horizontal.webp'),
    ]).';', 'before');
});

add_action('enqueue_block_assets', static function (): void {
    $path = get_theme_file_path('assets/theme.css');
    wp_enqueue_style('lbdr-onirique', get_theme_file_uri('assets/theme.css'), [], (string) filemtime($path));
    if (is_admin()) {
        $editor = get_theme_file_path('assets/edition.css');
        wp_enqueue_style('lbdr-onirique-edition', get_theme_file_uri('assets/edition.css'), ['lbdr-onirique'], (string) filemtime($editor));
    }
});

add_action('wp_enqueue_scripts', static function (): void {
    lbdr_onirique_script('navigation');
}, 100);

add_filter('body_class', static function (array $classes): array {
    $classes[] = 'lbdr-onirique';
    if (lbdr_onirique_navigation_superposee()) {
        $classes[] = 'lbdr-nav-superposee';
    }
    return $classes;
});

function lbdr_onirique_bas_banniere(): string
{
    $reseaux = do_blocks('<!-- wp:pattern {"slug":"lbdr-onirique/social"} /-->');
    return '<div class="lbdr-header-metas"><a class="lbdr-descendre" href="#suite-banniere" aria-label="Aller au contenu sous la bannière"><span aria-hidden="true">↓</span></a>'
        .'<div class="lbdr-suivre"><span>Suivez-nous</span>'.$reseaux.'</div></div>';
}

function lbdr_onirique_suite_banniere(): string
{
    return '<div id="suite-banniere" tabindex="-1"></div>';
}

add_filter('render_block_core/post-content', static function (string $html, array $block, WP_Block $instance): string {
    $page = get_queried_object();
    if (! is_page() || ! $page instanceof WP_Post || $page->ID !== ($instance->context['postId'] ?? null)) {
        return $html;
    }
    $classes = explode(' ', $block['attrs']['className'] ?? '');
    if (get_page_template_slug($page) === 'page-continue') {
        return $html;
    }
    if (in_array('lbdr-mise-en-page--courte', $classes, true) && lbdr_onirique_banniere_courte()) {
        $image = get_the_post_thumbnail($page, 'full', [
            'class' => 'lbdr-banniere-image', 'alt' => '', 'fetchpriority' => 'high',
        ]);
        if ($image === '') {
            $image = '<img class="lbdr-banniere-image" alt="" fetchpriority="high" width="1800" height="1009" src="'
                .esc_url(get_theme_file_uri('assets/media/accueil-horizontal.webp')).'">';
        }
        $surtitre = get_post_meta($page->ID, '_lbdr_surtitre', true);
        return '<header class="lbdr-banniere-courte">'.$image.'<div class="lbdr-banniere-texte">'
            .($surtitre !== '' ? '<p>'.esc_html($surtitre).'</p>' : '')
            .'<h1>'.esc_html(get_the_title($page)).'</h1></div>'.lbdr_onirique_bas_banniere().'</header>'.lbdr_onirique_suite_banniere().$html;
    }
    $hasHeading = preg_match('~<h1(?:\s|>)~i', $html);
    if ($hasHeading && (in_array('lbdr-mise-en-page--contenu', $classes, true)
        || str_contains($html, 'lbdr-cover-hero') || preg_match('~class="[^"]*\blbdr-hero(?=\s|")~', $html))) {
        return $html;
    }

    $reading = in_array('lbdr-mise-en-page--lecture', $classes, true);
    $image = $reading ? '' : get_the_post_thumbnail($page, 'large', [
        'class' => 'lbdr-page-heading-image',
        'alt' => '',
    ]);
    $banner = static fn (string $heading): string => '<header class="lbdr-page-heading">'.$image
        .'<div class="lbdr-page-heading-inner">'.$heading.'</div></header>';

    if ($hasHeading) {
        return preg_replace_callback('~<h1(?:\s[^>]*)?>.*?</h1>~is', static fn (array $match): string => $banner($match[0]), $html, 1) ?? $html;
    }

    return $banner('<h1>'.esc_html(get_the_title($page)).'</h1>').$html;
}, 10, 3);

/**
 * Les ouvertures restent des blocs Couverture Gutenberg. Les illustrations du
 * thème sont appliquées au rendu public, sans réécrire le contenu enregistré.
 */
add_filter('render_block_core/cover', static function (string $html, array $block): string {
    $classes = explode(' ', $block['attrs']['className'] ?? '');
    $joutes = is_page('joutes-oniriques') && in_array('lbdr-cover-hero', $classes, true);
    if (! $joutes || is_admin()) {
        return $html;
    }

    $file = 'joutes-vertical.webp';
    if (! is_file(get_theme_file_path('assets/media/'.$file))) {
        return $html;
    }

    $tags = new WP_HTML_Tag_Processor($html);
    if (! $tags->next_tag(['tag_name' => 'DIV', 'class_name' => 'wp-block-cover'])) {
        return $html;
    }
    $tags->add_class('lbdr-affiche');
    $tags->add_class('lbdr-affiche--joutes');

    // Le texte et les boutons du bloc restent dans leur ordre d'origine.
    $art = '<picture class="lbdr-affiche-image" aria-hidden="true">';
    $art .= '<source media="(max-width: 767px)" srcset="'.esc_url(get_theme_file_uri('assets/media/joutes-horizontal.webp')).'">';
    $art .= '<img alt="" fetchpriority="high" src="'.esc_url(get_theme_file_uri('assets/media/'.$file)).'"'
         .' width="900" height="1350"></picture>';

    $cover = preg_replace_callback(
        '~<div\b[^>]*>~i',
        static fn (array $match): string => $match[0].$art,
        $tags->get_updated_html(),
        1,
    ) ?? $html;
    return $cover.lbdr_onirique_bas_banniere().lbdr_onirique_suite_banniere();
}, 10, 2);

/** Données affichées en tête des Joutes, reprises du bloc événement CROM. */
function lbdr_onirique_joutes(): ?array
{
    static $event = false;
    if ($event === false) {
        $result = function_exists('crom_link_event') ? crom_link_event(['serie' => 'Joutes Oniriques']) : null;
        $event = is_array($result) ? $result : null;
    }

    return $event;
}

function lbdr_onirique_dates(array $event): string
{
    $days = array_column($event['plages'] ?? [], 'date');
    sort($days);
    $first = $days[0] ?? '';
    $last = $days[count($days) - 1] ?? '';
    $timestamp = strtotime($last.' 12:00 UTC');
    if ($timestamp !== false && $first !== $last && substr($first, 0, 7) === substr($last, 0, 7)) {
        return (int) substr($first, 8, 2).'–'.wp_date('j F Y', $timestamp);
    }

    return $event['date_label'] ?? '';
}

add_filter('render_block_core/html', static function (string $html): string {
    if (! is_page(['joutes-oniriques', 'joutes-oniriques-v2']) || ! str_contains($html, 'class="lbdr-evt-facts"')) {
        return $html;
    }

    $event = lbdr_onirique_joutes();
    if (! $event) {
        return '<p>Les informations de la prochaine édition seront annoncées ici.</p>';
    }

    $facts = ['Dates' => lbdr_onirique_dates($event), 'Lieu' => $event['lieu'] ?? ''];
    $items = '';
    foreach ($facts as $label => $value) {
        if ($value !== '') {
            $items .= '<div class="lbdr-evt-fact"><dt>'.esc_html($label).'</dt><dd>'.esc_html($value).'</dd></div>';
        }
    }
    $hours = '';
    foreach ($event['plages'] ?? [] as $slot) {
        $hours .= '<li>'.esc_html(($slot['date_label'] ?? '').' · '.($slot['debut'] ?? '').'–'.($slot['fin'] ?? '')).'</li>';
    }
    if ($hours !== '') {
        $items .= '<div class="lbdr-evt-fact"><dt>Horaires</dt><dd><ul>'.$hours.'</ul></dd></div>';
    }

    return '<dl class="lbdr-evt-facts">'.$items.'</dl>';
});

add_filter('render_block_core/paragraph', static function (string $html, array $block): string {
    if (! is_page(['joutes-oniriques', 'joutes-oniriques-v2']) || ($block['attrs']['className'] ?? '') !== 'lbdr-hero-date'
        || ! str_contains($html, '[crom_evenement_date')) {
        return $html;
    }
    $event = lbdr_onirique_joutes();
    if (! $event) {
        return $html;
    }

    return '<p class="lbdr-hero-date">'.esc_html(lbdr_onirique_dates($event)).'</p>';
}, 10, 2);

add_filter('render_block_core/button', static function (string $html): string {
    if (! is_page(['joutes-oniriques', 'joutes-oniriques-v2']) || ! str_contains($html, 'href="#prochaine-edition"')) {
        return $html;
    }
    $event = lbdr_onirique_joutes();
    if (! empty($event['lien_paiement'])) {
        $tags = new WP_HTML_Tag_Processor($html);
        if ($tags->next_tag('A')) {
            $tags->set_attribute('href', esc_url_raw($event['lien_paiement']));
            return $tags->get_updated_html();
        }
    }

    return str_replace('>Réserver ma place<', '>Voir la prochaine édition<', $html);
});

add_filter('render_block_core/navigation', static function (string $html): string {
    return preg_replace_callback('~(<button\b[^>]*wp-block-navigation__responsive-container-(open|close)[^>]*>)(Menu|Open|Close)(</button>)~i',
        static fn (array $match): string => $match[1].($match[2] === 'close' ? 'Fermer' : 'Menu').$match[4], $html) ?? $html;
});

// Donner une section à chaque rubrique des pages rédigées en titres et paragraphes.
add_filter('the_content', static function (string $content): string {
    if (!is_page() || !in_the_loop() || !is_main_query()) {
        return $content;
    }
    $blocks = parse_blocks($content);
    $groups = [];
    $current = '';
    $hasHeading = false;
    foreach ($blocks as $block) {
        $name = $block['blockName'];
        if ($name === null && trim($block['innerHTML']) === '') {
            continue;
        }
        if (!in_array($name, ['core/heading', 'core/paragraph', 'core/list'], true)) {
            return $content;
        }
        if ($name === 'core/heading' && ($block['attrs']['level'] ?? 2) === 2) {
            $hasHeading = true;
            if ($current !== '') {
                $groups[] = $current;
                $current = '';
            }
        }
        $current .= serialize_block($block);
    }
    if (!$hasHeading) {
        return $content;
    }
    $groups[] = $current;
    return implode("\n", array_map(static fn ($group) => '<!-- wp:group {"className":"lbdr-section"} --><div class="wp-block-group lbdr-section">'.$group.'</div><!-- /wp:group -->', $groups));
}, 8);
