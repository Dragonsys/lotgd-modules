# Serialised Editor

`classic-lotgd/serialisededitor.php` · **Category:** Serialised Editor · **Version:** 20090510 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com, rewritten by MarcTheSlayer
**Requires:** None
**Source:** serialisededitor_v20090510.zip from dragonprime-reborn.ca

## Summary
A superuser tool for viewing and editing serialized arrays stored in other modules' player prefs, for modules that have no editor of their own. Useful in principle, but the "put back" step is broken, so edits cannot be written back to the player as shipped.

## Resurrection compatibility
**Not started.** Would need a complete rewrite: its write-back is broken.

## What it does
- Superusers with Edit Users get **Editors > Edit Serialised Arrays** in the grotto.
- **Find Array To Edit**: search players by name (fuzzy LIKE), pick a player and a module, and see each of that player's prefs for the module whose value unserializes to an array. **Edit This Array** copies it into the editor's working storage (module settings `array` and `data`).
- **Array Editor**: shows the working array one branch at a time as a form of key/value boxes. Rename a key, change a value, blank a key name to delete it, type `ARRAY` as a value to create a sub-array, and follow "Click to Edit" links into sub-arrays. A coloured tree view of the whole branch is shown below.
- **View Array Source**: edit the raw serialized string directly.
- **Put Array Back**: meant to write the working array back into `module_userprefs` for the stored module/setting/user.
- On first install a sample array is loaded into the editor.

## Settings
| Setting | Description | Default |
|---|---|---|
| array | The array being edited (view only) | sample array |
| data | ModuleName\|Setting\|UserID (view only) | empty |

## Player preferences
None.

## Hooks
- `superuser`: adds the editor link for users with SU_EDIT_USERS.

## Database & files
Reads `accounts`, `modules`; reads and updates `module_userprefs`.

## Notes
- **Bug:** the "Put Back > Continue" link points to `op=find&subop=push&subop2=return`, but the write-back code is in the `subop=pop` branch. The push branch then finds no POST data and shows an error, so edited arrays are never saved back.
- **Bug:** a typo `stipslashes()` causes a fatal error when a new key with a value is added; `$message` vs `$messages` means the "saved" confirmation never shows.
- The run function never checks superuser flags itself; it counts on only superusers being offered the link.
- POSTed module name, user id and array data go into SQL unescaped (admin-only, but breaks on quotes). The edited array is stored with `stripslashes`, which can corrupt serialized strings containing backslashes.
- Defines a global function `display_array()` with no module prefix, which could collide with another module.
