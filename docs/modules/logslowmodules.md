# Log Slow Modules

`classic-lotgd/logslowmodules.php` · **Category:** Images · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A tiny debugging helper from Shinobi Legends that writes a debug line when a module is reported as slow. It does nothing on a standard core.

## Resurrection compatibility
**Not planned for conversion.** Its hook only fires on the Shinobi Legends core, so it does nothing elsewhere.

## What it does
- When its hook fires, it prints a debug line: "Slow module: '<module>' took <n>s to complete on <date>", using the `modulename`, `duration` and `date` values passed in.
- The settings note says it is only triggered for a user with SU_DEBUG_OUTPUT, so only staff with debug output would see the line.

## Settings
None (the settings block only contains a title and a note).

## Player preferences
None.

## Hooks
- None. `install()` registers no hooks, and the dohook handles any hook name the same way.

## Database & files
None.

## Notes
- Because install registers no hook, the module does nothing unless a hook is attached by hand or by Shinobi Legends' core, which presumably fires a slow-module hook. Standard 1.1.x core has no such hook.
- The info array uses the key `"Settings"` (capital S), so the core does not read it as the settings list. Nothing is lost, since the list only holds a title and a note.
- Category "Images" looks like a copy-paste leftover.
