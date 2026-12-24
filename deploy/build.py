#!/usr/bin/env python3
"""Construit le zip du plugin Staff pour le market Azuriom.

    python3 deploy/build.py            # zip à la version actuelle de plugin.json
    python3 deploy/build.py 1.5.0      # écrit d'abord la version dans plugin.json

Les fichiers sont à la racine de l'archive : Azuriom l'extrait directement dans
plugins/staff/. Sortie : deploy/staff-<version>.zip (ignoré par git).
"""

import json
import pathlib
import re
import sys
import zipfile

PLUGIN = pathlib.Path(__file__).resolve().parent.parent
OUT_DIR = PLUGIN / 'deploy'

# Tout ce qui fait tourner le plugin. Les sources SCSS / JS restent dans le dépôt.
INCLUDE = [
    'assets', 'database', 'resources/lang', 'resources/views', 'routes', 'src',
    'composer.json', 'plugin.json', 'README.md', 'CHANGELOG.md',
]

EXCLUDE_NAMES = {'.DS_Store', 'Thumbs.db', 'node_modules', '.git', '.gitignore', '.gitkeep'}
EXCLUDE_SUFFIXES = ('.map', '.scss', '.orig', '.rej', '~')

# Limite du market Azuriom : au-delà, l'envoi du zip est refusé.
SIZE_LIMIT = 2 * 1024 * 1024


def write_version(version: str) -> None:
    if not re.fullmatch(r'\d+\.\d+\.\d+', version):
        sys.exit(f'Version invalide : {version} (attendu : 1.2.3)')

    path = PLUGIN / 'plugin.json'
    text, count = re.subn(r'("version"\s*:\s*")[^"]+(")', rf'\g<1>{version}\g<2>', path.read_text(), count=1)

    if not count:
        sys.exit('Impossible de réécrire la version dans plugin.json')

    path.write_text(text)
    print(f'plugin.json : version → {version}')


def collect() -> list[pathlib.Path]:
    files: list[pathlib.Path] = []

    for entry in INCLUDE:
        source = PLUGIN / entry

        if not source.exists():
            sys.exit(f'Manquant : {entry}')

        candidates = [source] if source.is_file() else sorted(source.rglob('*'))
        files.extend(
            f for f in candidates
            if f.is_file()
            and not EXCLUDE_NAMES & set(f.relative_to(PLUGIN).parts)
            and not f.name.endswith(EXCLUDE_SUFFIXES)
        )

    return files


def main() -> None:
    if len(sys.argv) > 2:
        sys.exit(__doc__)

    if len(sys.argv) == 2:
        write_version(sys.argv[1])

    version = json.loads((PLUGIN / 'plugin.json').read_text())['version']

    if f'## {version}' not in (PLUGIN / 'CHANGELOG.md').read_text():
        sys.exit(f'CHANGELOG.md ne décrit pas la version {version}')

    files = collect()
    archive = OUT_DIR / f'staff-{version}.zip'

    with zipfile.ZipFile(archive, 'w', zipfile.ZIP_DEFLATED, compresslevel=9) as zf:
        for file in files:
            zf.write(file, file.relative_to(PLUGIN).as_posix())

    size = archive.stat().st_size
    print(f'{archive.relative_to(PLUGIN)} — {len(files)} fichiers, {size / 1024:.0f} Ko')

    if size > SIZE_LIMIT:
        sys.exit(f'Au-dessus de la limite du market ({SIZE_LIMIT // 1024 // 1024} Mo)')


if __name__ == '__main__':
    main()
