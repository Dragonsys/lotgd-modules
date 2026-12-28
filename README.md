# lotgd-modules

A collection of 1,794 modules for Legend of the Green Dragon (LotGD) 1.x, DragonPrime Edition, with a documentation page for every module, port-effort grades, converted copies and new modules for [Legend of the Green Dragon Resurrection Enhanced](https://github.com/Dragonsys/lotgd-resurrection-enhanced).

The converted copies are made and tested for Resurrection Enhanced only. They are not updates for newer versions of LotGD, such as 1.1.2 DragonPrime Edition or later, NB-Core's +nb edition or other modernised LotGD cores, and they do not run on them: see [converted/README.md](converted/README.md#which-game-the-conversions-are-for).

The LotGD game code itself, every released version from 0.9.0 to 1.2.7 DragonPrime Edition, is archived at https://github.com/Dragonsys/lotgd-archive.

This repository lives on GitHub at https://github.com/Dragonsys/lotgd-modules, where its issues and pull requests are. The copy on git.dragonroost.org is a read-only mirror of it.

## What's in this repo

| Folder | Contents |
|---|---|
| [classic-lotgd/](classic-lotgd/) | ⚠️ **Unsafe: do not install these on a production site.** They are the original modules as published, unpatched, for PHP 5-era servers: some are unsafe just by being on a web server, and some let anyone run code or inject SQL (see [Before you deploy anything](#before-you-deploy-anything)). Use the tested copies in `converted/` instead. One `<module>.php` each; readmes, images and SQL from a module's download are in its own folder, `classic-lotgd/<module>/`. |
| [docs/](docs/README.md) | One page per module: what it does, settings, player preferences, hooks, tables and files, and bugs or PHP-version problems found in the source. The index groups them by category and shows each module's Resurrection, port-effort and conversion status. |
| [converted/](converted/README.md) | 252 modules converted for [Legend of the Green Dragon Resurrection Enhanced](https://github.com/Dragonsys/lotgd-resurrection-enhanced), each with a README listing every change from the original. |
| [enhanced/](enhanced/README.md) | New modules and clean-room rewrites written only for Resurrection Enhanced, each with its own README and download zip. The first was Quest Hall, a rewrite of `questbasics`. The folder's own README lists the rest. |
| [improbable-island/](improbable-island/README.md) | 180 modules from the Improbable Island game, with their own docs. They are kept apart because they need Improbable Island's own core. |

## Compatible module list

[compatible-modules.json](compatible-modules.json) lists every converted module (and every module in `enhanced/`) that
has been tested and is not bundled with Resurrection, for [Legend of the Green Dragon Resurrection Enhanced](https://github.com/Dragonsys/lotgd-resurrection-enhanced).
The game installs a module from `converted/` or `enhanced/` only when its files match one of the versions listed here, so an edited
copy is never loaded. A game release carries a copy of the list.

There are two lists. Games before 2.0.0 read `compatible-modules.json`; games from 2.0.0 on read
[compatible-modules-2.json](compatible-modules-2.json), which names the same versions and also says which folder each
module comes from and, for a module in `enhanced/`, the SHA-256 of its download zip. For those modules it also holds the
module's name, author, category and a short description, taken from the module itself, so a game can show them before the
module is installed. The examples below show the first.

```json
{
  "format": 1,
  "modules": {
    "<module>": [
      {
        "version": "2.0.1",
        "commit": "<the commit of this repo that was hashed>",
        "min_game": "1.5.0",
        "files": {
          "modules/<module>.php": "<SHA-256 of the file>"
        }
      }
    ]
  }
}
```

- Each module lists its tested versions, newest first. An earlier tested version stays listed while the module is
  still marked tested, so a game running it can still install it.
- `min_game` is the oldest Resurrection Enhanced version the entry works with.
- `files` holds every PHP file the module ships, by its path in the game folder (`modules/<module>.php`,
  `modules/lib/<file>.php`, `modules/<module>/...`), each hashed with CRLF line ends read as LF.

[scripts/build-compatible-modules.py](scripts/build-compatible-modules.py) builds the list from the tested modules in
the [docs/](docs/README.md) table, reading each module from `converted/` (✅ in the Conversion column) or `enhanced/` (✨). It is run on a clean master right after each merge that marks modules tested, and
the lists are committed on their own on top; `--check` says whether they are up to date.

Both lists are signed. Each time the build writes them, [scripts/sign-compatible-modules.py](scripts/sign-compatible-modules.py)
writes `compatible-modules.json.sig` and `compatible-modules-2.json.sig` beside them: a detached Ed25519 signature over
`Dragonsys/lotgd-modules ` and the list's file name and a line feed, followed by the list's exact bytes, in base64. A
Resurrection Enhanced game that turns on the compatible list update downloads the list it reads and its `.sig` from `master` and uses the
list only when the signature verifies against the public key it ships, `DoBES9JqGFXLzCeWy717wZ7RvxsMXtD/zhgr/qccupY=`.
The secret key is kept outside this repository (`~/.lotgd-modules-signing/compatible-list.secret`, or the file
`LOTGD_MODULES_SIGNING_KEY` names); without it the build stops before writing the list. Signing and verifying use PHP's
sodium extension. Commit the `.sig` files with the lists; the checks fail when one does not verify
(`python3 scripts/sign-compatible-modules.py --verify`).

## Where the modules come from

- The original DragonPrime module set.
- 1,267 community modules from dragonprime-reborn.ca.
- 236 modules from the [lotgd-archivist/1.x_modules](https://github.com/lotgd-archivist/1.x_modules) archive, mostly from the Shinobi Legends server.
- 79 modules from other [lotgd-archivist](https://github.com/lotgd-archivist) repositories: lotgd_1.x, lotbd-modules (Legend of the Blue Dragon), lotgd_avanae, smok, dragonprime_lotgd.de, logd_modules and a few single-module repos.
- 21 modules from [NB-Core/modules](https://github.com/NB-Core/modules), the module collection for the "+nb" core edition, and from the old DragonPrime downloads kept in that repo.
- 180 Improbable Island modules from [lotgd-archivist/Improbable-Island](https://github.com/lotgd-archivist/Improbable-Island), in `improbable-island/`.

Each module's doc page names where it came from.

## Checks

Every pull request and every push to master runs two GitHub Actions workflows on our own work only: the converted
modules in `converted/`, the new modules in `enhanced/`, the tools in `scripts/` and the docs that count them. The original modules in `classic-lotgd/` and
`improbable-island/` are kept as they were published, for an old PHP, and are never checked.

- [Checks](.github/workflows/check.yml):
  - a PHP lint of every converted and enhanced file on PHP 8.4 and 8.5, the versions Resurrection Enhanced supports;
  - [scripts/check-converted.py](scripts/check-converted.py), which checks the conversion rules a machine can check
    (the entry guard, no closing `?>`, no removed PHP functions or inline scripts and styles), the docs counts and
    `compatible-modules.json`.
- [SonarQube Cloud](.github/workflows/sonarqube.yml) scans `converted/`, `enhanced/` and `scripts/` (settings in
  [.github/sonar-project.properties](.github/sonar-project.properties)).

## Before you deploy anything

These are third-party modules written for PHP 5-era servers. Apart from the copies in `converted/`, none of them has been patched.

- Read [docs/SECURITY.md](docs/SECURITY.md) first. A few files in `classic-lotgd/` are unsafe just by being on a web server, and some modules let anyone run code or inject SQL. The Improbable Island modules have their own list in [improbable-island/docs/SECURITY.md](improbable-island/docs/SECURITY.md).
- Many modules stop with errors on PHP 7 or 8. Each module's page lists its PHP problems under Notes.
- Install only the modules you need, not the whole `classic-lotgd/` folder.

## Contributing

Want to add or update a module? Read [CONTRIBUTING.md](CONTRIBUTING.md) first: each folder has its own rules, and a module for `converted/` or `enhanced/` must say what it was tested with.

## License

Legend of the Green Dragon is licensed under Creative Commons Attribution-NonCommercial-ShareAlike 2.0. The original modules in `classic-lotgd/` and `improbable-island/` are shared on the same terms, keeping their authors' credits and any license they name. The conversions in [converted/](converted/README.md), the new modules in [enhanced/](enhanced/README.md) and the documentation are released under Creative Commons Attribution-NonCommercial-ShareAlike 4.0 International. See [LICENSE](LICENSE), which also says how an author can ask for a module to be removed.
