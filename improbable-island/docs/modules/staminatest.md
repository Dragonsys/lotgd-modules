# Stamina Test Module

`improbable-island/modules/staminatest.php` · **Category:** Stamina · **Version:** 2008-12-29 · **Author:** Dan Hall, based on Abilities system by Nicolas Harter
**Requires:** None declared (needs staminasystem / Improbable Island core stamina library)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A developer test page for the Stamina system: install a dummy action, process it, apply buffs, run a Stamina new day or dragon kill. Not meant for a live server.

## What it does
- Adds **Stamina Testing** to the superuser grotto.
- The page offers links that: install an action called "Sexins"; uninstall it; process it for the current player; run `stamina_process_newday()`; apply two test Stamina buffs (one on the action, one on the Hunting class); debug-print the player's action; run `stamina_process_dragonkill()`; calculate buffed cost or experience.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser` – adds the test link.

## Database & files
Uses the Stamina library functions only.

## Notes
- **Security:** `"override_forced_nav"=>true` is set and the run function has no superuser check. Any logged-in player who knows the URL can run `op=newday` for a Stamina new day whenever they like, or install/uninstall actions for everyone. Do not leave this module active.
- The file `require_once`s the Stamina library at load time, so it fails without Improbable Island core.
