<?php
// Vérifie les dépendances réellement installées et la sélection des assets de release.
define('ABSPATH', __DIR__);
function wp_parse_url($url, $component = -1) { return parse_url($url, $component); }
function add_filter($name, $callback, $priority = 10, $args = 1) {}
function is_wp_error($value) { return false; }
function verifier($condition, $message) { if (! $condition) { throw new RuntimeException($message); } }
$root = $argv[1];
require $root.'/plugin-update-checker/plugin-update-checker.php';
verifier(class_exists('Parsedown'), 'Parsedown absent du ZIP');
verifier(class_exists('PucReadmeParser'), 'PucReadmeParser absent du ZIP');

class ReleaseFixtureApi extends \YahnisElsts\PluginUpdateChecker\v5p6\Vcs\GitHubApi
{
    public array $assets = [];
    public bool $prerelease = false;
    protected function api($url, $queryParams = [])
    {
        return (object) [
            'tag_name' => 'v1.1.1', 'zipball_url' => 'https://example.org/source.zip',
            'created_at' => '2026-12-20T00:00:00Z', 'body' => '**Correctif**',
            'assets' => $this->assets, 'draft' => false, 'prerelease' => $this->prerelease,
        ];
    }
}
$api = new ReleaseFixtureApi('https://github.com/JRII972/lbdr-onirique/');
$api->enableReleaseAssets('/^lbdr-onirique-\d+\.\d+\.\d+\.zip$/', $api::REQUIRE_RELEASE_ASSETS);
$api->assets = [(object) [
    'name' => 'lbdr-onirique-1.1.1.zip', 'download_count' => 0,
    'browser_download_url' => 'https://github.com/JRII972/lbdr-onirique/releases/download/v1.1.1/lbdr-onirique-1.1.1.zip',
    'url' => 'https://api.github.com/repos/JRII972/lbdr-onirique/releases/assets/123',
]];
$release = $api->getLatestRelease();
verifier($release->version === '1.1.1', 'Version de release incorrecte');
verifier($release->downloadUrl === $api->assets[0]->browser_download_url, 'ZIP installable non sélectionné');
verifier(str_contains($release->changelog, '<strong>Correctif</strong>'), 'Notes de release non converties');
$api->setAuthentication('fixture-token');
verifier($api->getLatestRelease()->downloadUrl === $api->assets[0]->url, 'Asset privé non sélectionné');
$headers = $api->setUpdateDownloadHeaders(['headers' => []], $api->assets[0]->url)['headers'];
verifier($headers['Accept'] === 'application/octet-stream' && isset($headers['Authorization']), 'Téléchargement privé non authentifié');
$api->prerelease = true;
verifier($api->getLatestRelease() === null, 'Prérelease proposée');
$api->prerelease = false;
$api->assets = [];
verifier($api->getLatestRelease() === null, 'Archive source proposée sans ZIP installable');
echo "Mises à jour du thème : dépendances, release stable, ZIP public et privé : OK\n";
