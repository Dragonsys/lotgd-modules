# lotgd-modules

A collection of 1,790 modules for Legend of the Green Dragon (LotGD) 1.x, DragonPrime Edition, with a documentation page for every module, port-effort grades and converted copies for Legend of the Green Dragon Resurrection.

The LotGD game code itself, every released version from 0.9.0 to 1.2.7 DragonPrime Edition, is archived at https://github.com/Dragonsys/lotgd-archive.

## What's in this repo

| Folder | Contents |
|---|---|
| [modules/](modules/) | The modules as published, one `<module>.php` each. Readmes, images and SQL from a module's download are in its own folder, `modules/<module>/`. |
| [docs/](docs/README.md) | One page per module: what it does, settings, player preferences, hooks, tables and files, and bugs or PHP-version problems found in the source. The index groups them by category and shows each module's Resurrection, port-effort and conversion status. |
| [converted/](converted/README.md) | 211 modules converted to run on [Legend of the Green Dragon Resurrection](https://git.dragonroost.org/Dragonsys/legend-of-the-green-dragon-resurrection) v1.1.0, each with a README listing every change from the original. |
| [improbable-island/](improbable-island/README.md) | 180 modules from the Improbable Island game, with their own docs. They are kept apart because they need Improbable Island's own core. |

## Where the modules come from

- The original DragonPrime module set.
- 1,267 community modules from dragonprime-reborn.ca.
- 236 modules from the [lotgd-archivist/1.x_modules](https://github.com/lotgd-archivist/1.x_modules) archive, mostly from the Shinobi Legends server.
- 79 modules from other [lotgd-archivist](https://github.com/lotgd-archivist) repositories: lotgd_1.x, lotbd-modules (Legend of the Blue Dragon), lotgd_avanae, smok, dragonprime_lotgd.de, logd_modules and a few single-module repos.
- 21 modules from [NB-Core/modules](https://github.com/NB-Core/modules), the module collection for the "+nb" core edition, and from the old DragonPrime downloads kept in that repo.
- 180 Improbable Island modules from [lotgd-archivist/Improbable-Island](https://github.com/lotgd-archivist/Improbable-Island), in `improbable-island/`.

Each module's doc page names where it came from.

## Before you deploy anything

These are third-party modules written for PHP 5-era servers. Apart from the copies in `converted/`, none of them has been patched.

- Read [docs/SECURITY.md](docs/SECURITY.md) first. A few files in `modules/` are unsafe just by being on a web server, and some modules let anyone run code or inject SQL. The Improbable Island modules have their own list in [improbable-island/docs/SECURITY.md](improbable-island/docs/SECURITY.md).
- Many modules stop with errors on PHP 7 or 8. Each module's page lists its PHP problems under Notes.
- Install only the modules you need, not the whole `modules/` folder.

## License

Legend of the Green Dragon is licensed under Creative Commons Attribution-NonCommercial-ShareAlike 2.0. The original modules in `modules/` and `improbable-island/` are shared on the same terms, keeping their authors' credits and any license they name. The conversions in [converted/](converted/README.md) and the documentation are released under Creative Commons Attribution-NonCommercial-ShareAlike 4.0 International. See [LICENSE](LICENSE), which also says how an author can ask for a module to be removed.
