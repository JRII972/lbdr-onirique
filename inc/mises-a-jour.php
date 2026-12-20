<?php

defined('ABSPATH') || exit;

$librairie = dirname(__DIR__).'/plugin-update-checker/plugin-update-checker.php';
if (! is_readable($librairie)) {
    add_action('admin_notices', static function (): void {
        if (current_user_can('update_themes')) {
            echo '<div class="notice notice-warning"><p>LBDR Onirique : installez le ZIP de la release GitHub pour recevoir les mises à jour du thème.</p></div>';
        }
    });
    return;
}

require_once $librairie;

$lbdr_onirique_update_checker = \YahnisElsts\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker(
    'https://github.com/JRII972/lbdr-onirique/',
    dirname(__DIR__).'/functions.php',
    'lbdr-onirique'
);
$lbdr_onirique_update_checker->setBranch('main');
$token = defined('LBDR_GITHUB_TOKEN') ? LBDR_GITHUB_TOKEN : getenv('LBDR_GITHUB_TOKEN');
if (is_string($token) && $token !== '') {
    $lbdr_onirique_update_checker->setAuthentication($token);
}
$lbdr_onirique_update_checker->getVcsApi()->enableReleaseAssets(
    '/^lbdr-onirique-\d+\.\d+\.\d+\.zip$/',
    \YahnisElsts\PluginUpdateChecker\v5p6\Vcs\Api::REQUIRE_RELEASE_ASSETS
);
add_filter($lbdr_onirique_update_checker->getUniqueName('vcs_update_detection_strategies'), static function (array $strategies): array {
    return array_intersect_key($strategies, ['latest_release' => true]);
});
add_filter($lbdr_onirique_update_checker->getUniqueName('request_update_result'), static function ($update) {
    if (! isset($update->version, $update->download_url) || ! preg_match('/^\d+\.\d+\.\d+$/D', $update->version)) {
        return null;
    }
    $public = 'https://github.com/JRII972/lbdr-onirique/releases/download/v'.$update->version.'/lbdr-onirique-'.$update->version.'.zip';
    $prive = preg_match('~^https://api\.github\.com/repos/JRII972/lbdr-onirique/releases/assets/\d+$~D', $update->download_url);

    return $update->download_url === $public || $prive ? $update : null;
});
