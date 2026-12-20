# Developers No Timeout Window

`classic-lotgd/devnotimeout.php` · **Category:** Administrative · **Version:** 0.0.3 · **Author:** MarcTheSlayer for JollyGG
**Requires:** None
**Source:** devnotimeout_v0.0.3.zip from dragonprime-reborn.ca

## Summary
Gives developers a small popup window that reloads itself shortly before the login timeout, so their session does not expire while they test.

## Resurrection compatibility
**Not planned for conversion.** The whole module is an inline-JavaScript page that reloads itself, which Resurrection refuses.

## What it does
- In the Grotto, users with the Developer flag get a "No Timeout Window" link (600x400 popup) under "Developers".
- The popup shows a seconds counter and reloads itself every `LOGINTIMEOUT` − 20 seconds (game setting, default 900 s), which keeps the session alive.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser` – adds the popup link for `SU_DEVELOPER` users.

## Database & files
None.

## Notes
- The module sets `override_forced_nav` and the run function does not check the developer flag, so any logged-in player who opens `runmodule.php?module=devnotimeout` can keep their own session from timing out. It grants nothing else.
