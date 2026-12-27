#!/usr/bin/env python3
"""Builds compatible-modules.json and compatible-modules-2.json, the lists of modules a Resurrection Enhanced game
may install.

The list takes every module docs/README.md marks as converted and tested for Resurrection (the Conversion column is a
tick, and the module is in converted/) or as new or rewritten for it (the Conversion column is a sparkle, and the
module is in enhanced/), and not bundled with Resurrection (the Resurrection column is a cross). For each one it
records the version its file declares, the commit of this repo that was hashed, the oldest Resurrection Enhanced
version the module works with (min_game), and the SHA-256 of every PHP file the module ships, at the path the file has
in a game folder:

- converted/<m>/<m>.php is modules/<m>.php
- converted/<m>/lib/<f>.php is modules/lib/<f>.php
- converted/<m>/<m>/<...>.php is modules/<m>/<...>.php

and the same for a module in enhanced/. In the game, modules/ is the game's own modules folder.

A file is hashed with CRLF line ends read as LF, so a copy saved with either line end matches. The game installs,
activates, reinstalls or uninstalls such a module only when every listed file of one listed version is in its game
folder with that hash.

There are two lists, because a game before 2.0.0 refuses a list whose entries carry any key beyond version, commit,
min_game and files. compatible-modules.json (format 1) is read by those games and holds only those four keys.
compatible-modules-2.json (format 2) is read by game 2.0.0 and later and holds the same versions, each with one
more key, or two.

"from" says where the module comes from: "converted" or "enhanced", the folder the module lives in. For a module from
enhanced/ a version may carry "zip" too: the path of the module's download in this repo (always enhanced/<m>/<m>.zip)
and the SHA-256 of that file's bytes exactly as committed at the version's commit. The game installs an enhanced module
by downloading the zip from GitHub at that commit and checking the hash, so the bytes are read straight from git, with
no line-end changes. If the commit has no zip at that path, the version has no "zip" and the game does not offer it. A
version listed before these fields existed gets them from its own commit, so the second list is always the first with
those fields added.

A version already in the list stays, with the commit it was tested at, while its module is still on the tested list,
so a host running an earlier tested version can still install it. Modules are sorted by name and each module's
versions newest first.

    python3 scripts/build-compatible-modules.py            # rewrite both lists and sign them
    python3 scripts/build-compatible-modules.py --check    # fail if either list is out of date
    python3 scripts/build-compatible-modules.py --previous old.json   # also keep the versions in old.json

The checkout must be clean, so the commit named in each new entry is the code that was hashed. Run it on master right
after the merge that changed the modules, and commit only the two lists and their .sig files on top. Each time it
writes the lists it signs them (scripts/sign-compatible-modules.py), so it needs the signing key; without the key it
stops before writing anything.
"""
import argparse
import hashlib
import importlib.util
import json
from pathlib import Path
import re
import subprocess
import sys

ROOT = Path(__file__).resolve().parents[1]
OUTPUT = ROOT / 'compatible-modules.json'
OUTPUT_2 = ROOT / 'compatible-modules-2.json'
# The first list is format 1 and the second is format 2.
FORMATS = {OUTPUT: 1, OUTPUT_2: 2}
MIN_GAME = '1.5.0'
# Modules that need a newer game than MIN_GAME, by module name. The Quest Hall needs Resurrection Enhanced 1.8.0 (its
# scene, faq-entries and action-token features), The Lost Bean needs it through Quest Hall 1.2.0, and Cartographer, The
# Mount Swap, The Dragon Hunts, The Wishing Fountain, The Twin Rats and The Rune Stones need its scene and
# faq-entries hooks. '1.8.0-dev' lets the 1.8.0 development game install them too: by SemVer 1.8.0-dev is below
# 1.8.0, and every 1.8.0 or later release is above it.
MIN_GAME_BY_MODULE = {'questhall': '1.8.0-dev', 'lostbean': '1.8.0-dev', 'mapmaker': '1.8.0-dev', 'mountswap': '1.8.0-dev',
                       'dragonhunt': '1.8.0-dev', 'fountain': '1.8.0-dev',
                       'twinrats': '1.8.0-dev', 'runestones': '1.8.0-dev'}
ROW = re.compile(r'^\| ❌ \| [^|]* \| (✅|✨) \| \[[^\]]*\]\(modules/([A-Za-z][A-Za-z0-9_]*)\.md\)')
# The folder that holds a module's files, by the icon in the row's Conversion column.
FOLDERS = {'✅': 'converted', '✨': 'enhanced'}
VERSION = re.compile(r'''["']version["']\s*=>\s*["']([^"']+)["']''')
HEX40 = re.compile(r'\A[0-9a-f]{40}\Z')
HEX64 = re.compile(r'\A[0-9a-f]{64}\Z')


def git(*args):
    return subprocess.run(['git', '-C', str(ROOT), *args], capture_output=True, text=True, check=True).stdout


def git_bytes(*args):
    """The raw bytes git prints, or None when git fails (for example, the path is not in that commit)."""
    result = subprocess.run(['git', '-C', str(ROOT), *args], capture_output=True)
    return result.stdout if result.returncode == 0 else None


def fingerprint(path):
    return hashlib.sha256(path.read_bytes().replace(b'\r\n', b'\n')).hexdigest()


def module_files(module, folder):
    """Every PHP file the module ships, by its path in a game folder."""
    base = ROOT / folder / module
    files = {}
    for path in sorted(base.rglob('*.php')):
        relative = path.relative_to(base).as_posix()
        if relative == module + '.php' or re.fullmatch(r'lib/[^/]+\.php', relative) or relative.startswith(module + '/'):
            files['modules/' + relative] = fingerprint(path)
        else:
            raise SystemExit(f'{module}: {relative} has no place in a game folder')
    if 'modules/' + module + '.php' not in files:
        raise SystemExit(f'{module}: no {folder}/{module}/{module}.php')
    return dict(sorted(files.items()))


def version_key(version):
    return [(0, int(part), '') if part.isdigit() else (1, 0, part) for part in re.split(r'[.\-]', version)]


def read_checkout(allow_dirty):
    # Only what is hashed must match HEAD: the modules and the table that names the tested ones.
    status = git('status', '--porcelain', '--', 'converted', 'enhanced', 'docs/README.md')
    if status.strip() and not allow_dirty:
        raise SystemExit('The checkout has changes; commit or remove them first:\n' + status)
    commit = git('rev-parse', 'HEAD').strip()
    folders = {}
    for line in (ROOT / 'docs' / 'README.md').read_text(encoding='utf-8').splitlines():
        row = ROW.match(line)
        if row:
            module, folder = row.group(2), FOLDERS[row.group(1)]
            if folders.setdefault(module, folder) != folder:
                raise SystemExit(f'{module}: listed as both converted and new or rewritten in docs/README.md')
    if not folders:
        raise SystemExit('No converted or new and tested module found in docs/README.md')
    owners, modules = {}, {}
    for module in sorted(folders):
        folder = folders[module]
        files = module_files(module, folder)
        for path in files:
            if path in owners:
                raise SystemExit(f'{path} is shipped by both {owners[path]} and {module}')
            owners[path] = module
        source = (ROOT / folder / module / (module + '.php')).read_text(encoding='utf-8', errors='replace')
        versions = set(VERSION.findall(source))
        if len(versions) != 1:
            raise SystemExit(f'{module}: expected one declared version, found {sorted(versions)}')
        modules[module] = {'version': versions.pop(), 'commit': commit,
                           'min_game': MIN_GAME_BY_MODULE.get(module, MIN_GAME), 'files': files, 'from': folder}
    return commit, modules


def load(path):
    if not path.exists():
        return {}
    data = json.loads(path.read_text(encoding='utf-8'))
    # A list given with --previous may be of either format; the two lists here have their own.
    if data.get('format') != FORMATS.get(path, data.get('format')) or data.get('format') not in FORMATS.values():
        raise SystemExit(f'{path}: format {data.get("format")!r}, expected {FORMATS.get(path, "1 or 2")}')
    return data['modules']


def merge(modules, previous):
    merged = {}
    for module in sorted(modules):
        entry = modules[module]
        for old in previous.get(module, []):
            # The same version with the same files keeps the commit it was first listed at, so a rerun changes nothing.
            if old['version'] == entry['version'] and old['files'] == entry['files']:
                entry = dict(entry, commit=old['commit'], min_game=old.get('min_game', entry['min_game']))
        versions = {entry['version']: entry}
        for old in previous.get(module, []):
            if old['version'] not in versions:
                versions[old['version']] = {'version': old['version'], 'commit': old['commit'],
                                            'min_game': old.get('min_game', MIN_GAME),
                                            'files': dict(sorted(old['files'].items()))}
        merged[module] = sorted(versions.values(), key=lambda e: version_key(e['version']), reverse=True)
    return merged


def annotate(merged, modules):
    """Adds "from" to every version, and "zip" to each version of an enhanced module that has its zip at its commit."""
    result = {}
    for module, entries in merged.items():
        folder = modules[module]['from']
        result[module] = []
        for e in entries:
            entry = {k: e[k] for k in ('version', 'commit', 'min_game', 'files')}
            entry['from'] = folder
            if folder == 'enhanced':
                path = f'enhanced/{module}/{module}.zip'
                data = git_bytes('show', f'{e["commit"]}:{path}')
                if data is not None:
                    entry['zip'] = {'path': path, 'sha256': hashlib.sha256(data).hexdigest()}
            result[module].append(entry)
    return result


def validate(merged, fmt):
    """Checks every entry of a list of the given format: format 1 has four keys, format 2 adds "from" and maybe "zip"."""
    for module, entries in merged.items():
        for e in entries:
            base = ['version', 'commit', 'min_game', 'files']
            allowed = [base] if fmt == 1 else [base + ['from'], base + ['from', 'zip']]
            if list(e) not in allowed or not HEX40.match(e['commit']) \
                    or not e['files'] or not all(HEX64.match(h) for h in e['files'].values()) \
                    or (fmt == 2 and e['from'] not in FOLDERS.values()):
                raise SystemExit(f'{module} {e.get("version")}: malformed entry in format {fmt}')
            if 'zip' in e:
                zip_entry = e['zip']
                if e['from'] != 'enhanced' or list(zip_entry) != ['path', 'sha256'] \
                        or zip_entry['path'] != f'enhanced/{module}/{module}.zip' or not HEX64.match(zip_entry['sha256']):
                    raise SystemExit(f'{module} {e.get("version")}: malformed zip entry')


def render(merged, fmt):
    return json.dumps({'format': fmt, 'modules': merged}, indent=2, ensure_ascii=False) + '\n'


def signer():
    spec = importlib.util.spec_from_file_location('sign_compatible_modules', ROOT / 'scripts' / 'sign-compatible-modules.py')
    module = importlib.util.module_from_spec(spec)
    spec.loader.exec_module(module)
    return module


def main():
    parser = argparse.ArgumentParser(description=__doc__.split('\n\n')[0])
    parser.add_argument('--check', action='store_true',
                        help="fail unless each module's newest entry matches the checkout, and the second list is "
                             "the first with its extra fields")
    parser.add_argument('--previous', type=Path, help='another list in this format whose versions are kept too')
    args = parser.parse_args()
    commit, modules = read_checkout(allow_dirty=args.check)
    current = load(OUTPUT)
    if args.check:
        second = load(OUTPUT_2)
        problems = [m for m in sorted(set(modules) | set(current) | set(second))
                    if m not in modules or m not in current or m not in second
                    or {k: current[m][0][k] for k in ('version', 'files')} != {k: modules[m][k] for k in ('version', 'files')}
                    or {k: second[m][0][k] for k in ('version', 'files')} != {k: modules[m][k] for k in ('version', 'files')}]
        if problems:
            raise SystemExit(f'{OUTPUT.name} or {OUTPUT_2.name} is out of date for: ' + ', '.join(problems))
        if render(annotate(current, modules), 2) != OUTPUT_2.read_text(encoding='utf-8'):
            raise SystemExit(f'{OUTPUT_2.name} is not {OUTPUT.name} with its from and zip fields: rebuild both')
        print(f'{OUTPUT.name} and {OUTPUT_2.name} match the checkout: {len(modules)} modules')
        return
    sign = signer()
    if not sign.key_path().is_file():
        raise SystemExit(f'No signing key at {sign.key_path()} (set LOTGD_MODULES_SIGNING_KEY to its file): '
                         f'{OUTPUT.name} and {OUTPUT_2.name} not written, so they are never published unsigned')
    previous = current
    if args.previous:
        for module, entries in load(args.previous).items():
            previous.setdefault(module, [])
            previous[module] += [e for e in entries if e['version'] not in {x['version'] for x in previous[module]}]
    merged = merge(modules, previous)
    # The second list keeps every version of the first, with its source folder and zip hash.
    second = annotate(merged, modules)
    merged = {m: [{k: e[k] for k in ('version', 'commit', 'min_game', 'files')} for e in entries]
              for m, entries in merged.items()}
    validate(merged, 1)
    validate(second, 2)
    OUTPUT.write_text(render(merged, 1), encoding='utf-8', newline='\n')
    OUTPUT_2.write_text(render(second, 2), encoding='utf-8', newline='\n')
    count = sum(map(len, merged.values()))
    print(f'Wrote {OUTPUT.name} and {OUTPUT_2.name}: {len(merged)} modules, {count} versions, at {commit}')
    sign.sign()


if __name__ == '__main__':
    sys.exit(main())
