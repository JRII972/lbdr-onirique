# LBDR Onirique

Thème WordPress des Bâtisseurs de rêve. Les mises à jour sont distribuées par les releases GitHub de `JRII972/lbdr-onirique`.

## Installation et releases

Le ZIP installable joint à la release contient le thème compilé, ses polices et Plugin Update Checker. Installez ce ZIP une première fois dans Apparence → Thèmes. WordPress détectera ensuite les versions stables plus récentes.

Pour publier une version, incrémenter `Version` dans `style.css` ainsi que la version de `package.json`, commiter les changements puis construire le ZIP :

```sh
npm ci
npm run package
```

Le ZIP versionné se trouve dans `dist/`. Après avoir poussé le commit, pousser un tag correspondant (par exemple `v1.1.1`) : GitHub Actions construit, teste et publie la release avec son ZIP. Une release créée manuellement sur GitHub reçoit également le ZIP via ce workflow. Le lancement manuel du workflow teste uniquement la construction.

## Dépôt privé (facultatif)

Créez un jeton GitHub fine-grained limité aux dépôts concernés, avec la permission **Contents: Read-only**. Configurez `LBDR_GITHUB_TOKEN` dans l’environnement PHP du serveur ou définissez cette constante dans le `wp-config.php` du site WordPress. Le même jeton peut servir à CROM Link si le jeton donne accès aux deux dépôts. Le jeton reste côté serveur.
