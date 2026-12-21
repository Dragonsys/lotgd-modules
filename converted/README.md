# Modules converted for Resurrection Enhanced

Each folder here holds one module from `classic-lotgd/` converted to run on
[Legend of the Green Dragon Resurrection Enhanced](https://github.com/Dragonsys/lotgd-resurrection-enhanced),
with a `README.md` that covers what it does, how to install it, its settings, every change made from the original, and
what does not work on Resurrection.

The originals in `classic-lotgd/` are left as they were. A module's status is shown in the Conversion column of
[docs/README.md](../docs/README.md): 🚧 Converted - Not Tested means its converted copy is here but has not been tried
on a server yet.

## Which game the conversions are for

The conversions are made and tested for Resurrection Enhanced, which is built on Legend of the Green Dragon
Resurrection v1.1.0. They are not updates of the modules for newer versions of LotGD: not for 1.1.2 DragonPrime
Edition or later releases, NB-Core's +nb edition, or other modernised LotGD cores. They do not run on those games:

- every converted PHP file starts with Resurrection's entry guard, which stops the file unless the game defines
  `RESURRECTION_ENTRY`, so on any other core the module never loads;
- some of them call Resurrection's own helpers (its POST forms, action tokens and refusal pages), which other cores
  do not have.

On another LotGD version, start from the original in `classic-lotgd/`; its page in [docs/](../docs/README.md) lists the bugs
and PHP problems found in it. Plain Resurrection v1.1.0 installs only its bundled modules, so a converted module runs
there only after the extra step under [Installing one](#installing-one).

## License

The converted modules are released under the Creative Commons Attribution-NonCommercial-ShareAlike 4.0 International
license ([legal code](https://creativecommons.org/licenses/by-nc-sa/4.0/legalcode)). Legend of the Green Dragon and the
original modules are under version 2.0 of the same license (configstartingeq under 2.5), whose ShareAlike terms allow
an adaptation to use a later version.
Each one keeps its original authors' credits, and its README lists every change made from the original. If you share
or change one, keep those credits, do not use it for commercial gain, and share your version under the same license.
Authors who want a module removed can ask; see [LICENSE](../LICENSE).

## What a conversion changes

Resurrection's rules for modules are in its `docs/MODULE-AUTHOR-GUIDE.md`. In short, a converted module:

- starts every PHP file with Resurrection's entry guard, so the file does nothing when requested directly;
- runs without any PHP 8.4 warning, notice or deprecation, because Resurrection treats every one as a fatal error;
- prints no inline script or style and loads nothing from other sites (Resurrection's Content Security Policy);
- binds every value in its SQL as a parameter;
- uses only setting types, hooks and event chances that Resurrection supports.

Every converted module also gets these changes to its module info:

- its major version goes up by one and the rest resets to 0 (1.1 becomes 2.0, 0.0.5 becomes 1.0.0). A version that
  was a date, such as 20070420, becomes 2.0;
- its download link is left blank while it is being converted, because the original's link points to the unconverted
  module. Once the conversion has passed its test, the version's last part goes up by one (2.0 becomes 2.0.1) and the
  link is set to the module's zip in the public GitHub copy of this repository,
  `https://github.com/Dragonsys/lotgd-modules/raw/master/converted/<module>/<module>.zip`. That zip holds everything
  in `converted/<module>/`, laid out like the game's folder (see [Installing one](#installing-one)), and is rebuilt
  whenever the module changes;
- "Converted by Eric Baugh" is added to its author.

The version in a module's file is the version a server checks: Dragonsys/lotgd-resurrection-enhanced's compatible
module list records it, and on Resurrection itself it must match the one added to
`resurrection_bundled_module_versions()`. Each module's README gives the right one.

## The compatible module list

[Dragonsys/lotgd-resurrection-enhanced](https://github.com/Dragonsys/lotgd-resurrection-enhanced), a modified
Resurrection, ships a list of the modules here that are converted and tested (✅ in the Conversion column of
[docs/README.md](../docs/README.md)): each one's tested version and the SHA-256 of every PHP file it ships. Its Modules
page installs a module only while every one of those files is exactly the tested one (line ends aside), and it checks
them before the module is loaded. Its `scripts/build-compatible-modules.py` makes the list from a clean checkout of
this repository.

So when a tested module's PHP changes here, or a module is newly marked tested, the list there must be made again from
the new commit; until then a server on the enhanced version refuses the changed module, or does not offer the new one.
A change to a README, an image or another file that is not PHP does not affect the list.

## Installing one

1. Unzip the module's zip into the game's folder (the folder that holds `modules/` and `assets/`). The zip is laid out
   like the game's folder, so nothing needs sorting: `<module>.php` goes into `modules/`, any `lib/` files into
   `modules/lib/`, the module's own folder (if it has one) into `modules/<module>/`, and any `assets/` and `images/`
   folders into the game's `assets/` and `images/`. The module's README goes into `docs/<module>/README.md`, so it
   never replaces the game's own README. Leave the files exactly as they are.
2. On Dragonsys/lotgd-resurrection-enhanced there is nothing else to add: a tested module whose files match is on its
   compatible module list, and an edited file is listed under Not installed with the reason, and never loaded. On
   Resurrection itself, which installs only its bundled modules, add the module's name to
   `resurrection_bundled_modules()` and its name and version to `resurrection_bundled_module_versions()` in
   `lib/installer/bundled_modules.php`. That skips the check, and a Resurrection update replaces that file, so add
   them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.
