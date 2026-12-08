# Stamina System - Core Combat

`improbable-island/lib/staminacorecombat.php` · **Category:** Stamina · **Version:** 0.2 2009-03-29 · **Author:** Dan Hall
**Requires:** None declared (needs staminasystem / Improbable Island core stamina library)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Ties forest fighting to the Stamina system: searching for monsters, fighting, running and taking damage cost Stamina, and low Stamina weakens or knocks out the player. In the Improbable Island repo this file sits in `lib/`, not `modules/`, so it is not loaded as a module unless it is moved to `modules/`. It needs the stamina functions from Improbable Island's core (`lib/stamina/stamina.php`).

## What it does
- **Forest:** hides the stock search links and replaces them with Stamina-costed ones that show the cost in percent: *Look for Trouble* (normal), *Look for an Easy Fight* (level 2+), *Look for Big Trouble* (thrill), and *Search Suicidally* (if the game's suicide settings allow it). Each charges its Stamina action and then redirects to `forest.php?op=search...`.
- **Battle:** replaces Fight and Run with module links that charge "Fighting - Standard" or "Running Away" and then continue the fight.
- **Each round:** levelling messages for the hunting actions; an "Exhaustion" buff when Amber Stamina is below 100% (attack/defence scale from 1.0 down to 0.2); and when Red Stamina is below 100%, a roll of 0–100 above the red percentage knocks the player out (hitpoints set to 0).
- **End of round:** for every 10% of max HP lost in that round, the "Taking It on the Chin" action is charged and the Stamina lost is reported.
- Installs these actions (max/min cost):
  - Hunting - Normal 25000/10000, Big Trouble 30000/10000, Easy Fights 20000/10000, Suicidal 35000/10000
  - Fighting - Standard 2000/500, Running Away 1000/200, Taking It on the Chin 2000/200

## Settings
None.

## Player preferences
None.

## Hooks
- `forest` (priority 0) – replaces the search navs.
- `battle` (priority 0) – replaces Fight/Run navs.
- `startofround` – level-up messages, exhaustion buff and knockout roll.
- `endofround` – charges fight/run actions and damage-based Stamina loss.

## Database & files
- Uses the Stamina action data stored by staminasystem.
- Includes `modules/staminasystem/lib/lib.php`, which only loads `lib/stamina/stamina.php` from Improbable Island core.

## Notes
- The **Run** link charges "Running Away" and then redirects to `forest.php?op=fight`, not `op=run`, so the player keeps fighting instead of fleeing.
- "Fighting - Standard" is charged twice per click: once in the run function before redirecting, and again in `endofround` because the redirected page has `op=fight`.
- `staminacorecombat_run()` returns an undefined `$args`.
- Not usable on stock 1.1.x without Improbable Island's stamina library.
