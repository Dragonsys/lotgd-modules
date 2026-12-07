# Modules converted for Resurrection

Each folder here holds one module from `modules/` converted to run on
[Legend of the Green Dragon Resurrection](https://git.dragonroost.org/Dragonsys/legend-of-the-green-dragon-resurrection) v1.1.0,
with a `README.md` that covers what it does, how to install it, its settings, every change made from the original, and
what does not work on Resurrection.

The originals in `modules/` are left as they were. A module's status is shown in the Conversion column of
[docs/README.md](../docs/README.md): 🚧 Converted - Not Tested means its converted copy is here but has not been tried
on a server yet.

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
- its download link is left blank, because the original's link points to the unconverted module;
- "Converted by Eric Baugh" is added to its author.

The version in a module's file must match the one added to `resurrection_bundled_module_versions()`. Each module's
README gives the right one.

## Installing one

1. Copy the module's files into the game's folders as its README says: the `.php` file (and its folder of the same
   name, if it has one) into `modules/`, and any `images/` folder into the game's `images/`.
2. Resurrection only installs modules on its bundled list. Add the module's name to `resurrection_bundled_modules()` and
   its name and version to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`. A
   Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.
