# Modules converted for Resurrection

Each folder here holds one module from `modules/` converted to run on
[Legend of the Green Dragon Resurrection](https://git.dragonroost.org/Dragonsys/legend-of-the-green-dragon-resurrection) v1.1.0,
with a `README.md` that covers what it does, how to install it, its settings, every change made from the original, and
what does not work on Resurrection.

The originals in `modules/` are left as they were. A module's status is shown in the Conversion column of
[docs/README.md](../docs/README.md): 🚧 Converted - Not Tested means its converted copy is here but has not been tried
on a server yet.

## What a conversion changes

Resurrection's rules for modules are in its `docs/MODULE-AUTHOR-GUIDE.md`. In short, a converted module:

- starts every PHP file with Resurrection's entry guard, so the file does nothing when requested directly;
- runs without any PHP 8.4 warning, notice or deprecation, because Resurrection treats every one as a fatal error;
- prints no inline script or style and loads nothing from other sites (Resurrection's Content Security Policy);
- binds every value in its SQL as a parameter;
- uses only setting types, hooks and event chances that Resurrection supports.

## Installing one

1. Copy the module's `.php` file (and its folder of the same name, if it has one) into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add the module's name to `resurrection_bundled_modules()` and
   its name and version to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`. A
   Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.
