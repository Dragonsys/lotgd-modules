# Kampfspezialisierung - Grundkampfarten

`classic-lotgd/fightspec_base.php` · **Category:** Kampfspezialisierung · **Version:** 0.6 · **Author:** Eliwood
**Requires:** elis_fightspec Beta
**Source:** fightspec.zip from dragonprime-reborn.ca

## Summary
German add-on for Eliwood's fighting-specialisation system (elis_fightspec) that provides the two basic fighting styles, sword fighting (Schwertkampf) and axe fighting (Axtkampf). Purely a choice plus flavour text; it has no combat effect itself.

## Resurrection compatibility
**Not planned for conversion.** Its two styles, sword and axe fighting, are only a choice and some flavour text, and the framework they hang on, `elis_fightspec`, is German-only and not planned.

## What it does
- When elis_fightspec asks a player to pick a fighting style on a new day (no style chosen yet, e.g. after a dragon kill), this module adds the choices "Schwertkampf" and "Axtkampf" (each can be turned off in settings) as links and navs.
- After choosing, a short German description of the style is shown.
- The chosen style is stored in the `fightspec` pref of elis_fightspec.

## Settings
| Setting | Description | Default |
|---|---|---|
| schwert | Sword fighting can be chosen | 1 (yes) |
| axt | Axe fighting can be chosen | 1 (yes) |

## Player preferences
None.

## Hooks
- `chosefightspec`: adds the selection links (hook from elis_fightspec).
- `setfightspec`: prints the description of the chosen style.
- `dragonkill`: sets `fightspec` to "Unbekannt" (see notes).

## Database & files
None.

## Notes
- The `dragonkill` hook writes `fightspec` as a pref of this module (which has no such pref) instead of elis_fightspec's; it has no effect. elis_fightspec resets its own pref on dragon kill, so the reset still happens.
- `$resline` is used in the links but never defined in the hook function, so it is always empty.
- The sword check compares against `translate_inline("Schwertkampf")`, the axe check against the literal "Axtkampf"; with a translation active the two behave differently.
