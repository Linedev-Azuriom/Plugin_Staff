# Déploiement

```bash
cd resources && pnpm prod && cd ..   # assets à jour
python3 deploy/build.py              # zip à la version de plugin.json
python3 deploy/build.py 1.6.0        # écrit la version, puis zippe
```

Sortie : `deploy/staff-<version>.zip`, prêt à envoyer sur la
[fiche du market](https://market.azuriom.com/resources/73). Le script refuse une
version absente de `CHANGELOG.md` ou une archive de plus de 2 Mo.

Inclus : `assets/` `database/` `resources/lang/` `resources/views/` `routes/`
`src/`, `plugin.json`, `composer.json`, `README.md`, `CHANGELOG.md`.
Exclus : sources SCSS / JS, `node_modules/`, `deploy/`, fichiers git.
