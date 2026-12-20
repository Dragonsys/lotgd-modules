# Forestfindmount

`classic-lotgd/elis_forestfindmount.php` · **Category:** Eliwoods Module · **Version:** 1.01 · **Author:** Eliwood (2005 by Basilius/Eliwood)
**Requires:** None
**Source:** elis_forestfindmount.zip from dragonprime-reborn.ca

## Summary
Forest special in which a player without a mount sees a young wild animal (a random entry from the mounts table) and can try to catch it with a rope. Has English and German texts, but the German path is broken and is the default until the settings are saved.

## What it does
- Forest special event (weight 75). A random mount id between the lowest and highest id in the `mounts` table is picked.
- If the player has no mount and the id exists: "Catch it" or "Forget it".
  - **Catch it**: success if `e_rand(0, catchchance) > catchchance - 2`, i.e. 2 in (catchchance + 1) (about 8% at 25). Success gives that mount and its buff; failure costs 1 forest fight.
  - **Forget it**: reloads the event with `mountid=0`, which falls into the "nothing here" branch and costs 1 forest fight.
- If the player already has a mount, or the id is a gap in the table: the player goes back to fighting and loses 1 forest fight.
- Any mount in the table can be caught, including inactive ones; mount costs and DK requirements are ignored.

## Settings
| Setting | Description | Default |
|---|---|---|
| catchchance | Chance to catch the mount (second argument to e_rand), 10–100 step 25 | none |
| sourcelang | Text language (en / de) | none (German path) |

## Player preferences
None.

## Hooks
- Event hook `forest` – the encounter (chance 75).

## Database & files
Reads the core `mounts` table; sets `accounts.hashorse`.

## Notes
- Neither setting has a default. With `sourcelang` unset the German branch is used, and its "Einfangen" link passes the mount *name* as `mountid`, so the catch looks up a non-existent id and sets `hashorse` to nothing. Save the settings (choose English) after installing.
- With `catchchance` unset the catch check compares against `"" - 2`: always succeeds on PHP 7, a TypeError on PHP 8.
- `mountid` from the URL goes into SQL unquoted-escaped (`mountid='...'`); forced navigation limits this to offered links.
- Declining costs a forest fight, which players may find surprising.
- The file `require`s `common.php` at the top level and prints debug output with `debug()`.
