# Myrrdin's House

`classic-lotgd/myrrdin.php` · **Category:** Alley · **Version:** 1.1 · **Author:** Spider
**Requires:** darkalley (checked at install, no version)
**Source:** darkalley.zip from dragonprime-reborn.ca

## Summary
A shop in the Dark Alley where players buy an extra use/level of any specialty skill for gold and gems. Paying more lets them train a specialty other than their own.

## Resurrection compatibility
**Not planned for conversion.** It is one of three versions of the same shop that sells extra specialty uses, and it sits in the Dark Alley (`darkalley`), which is not planned. I'm keeping none of the three.

## What it does
- Adds "Myrrdin's House" under "Shady Houses" in the Dark Alley.
- Lists every specialty (from the `specialtynames` hook) with a "Learn about ..." link.
- Own specialty: 5000 gold and 2 gems; `increment_specialty()` is called once.
- Any other specialty: 10000 gold and 4 gems; the player's specialty is temporarily switched so the other specialty is incremented, then switched back.
- Not enough gold or gems: refused, nothing taken.
- No daily limit; players can buy as often as they can pay. Prices are hard-coded.

## Settings
None.

## Player preferences
None.

## Hooks
- `darkalley`: adds the nav link.

## Database & files
None.

## Notes
- Install fails unless the `darkalley` module is installed.
- The greeting uses an undefined `$skills` array, so the player's specialty name is printed blank.
- Uses bare `$session[user][gold]` style keys (unquoted constants); on PHP 8 this is a fatal "undefined constant" error, so the purchase pages break.
- `type` is not validated against the specialty list, so the page trusts the links that lead to it.
