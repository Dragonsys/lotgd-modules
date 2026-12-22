# PdV - Tätowierer

`classic-lotgd/pdvtaet.php` · **Category:** Der Platz der Voelker · **Version:** 1.0 · **Author:** Oliver Wellinghoff
**Requires:** wettkampf (Platz der Voelker)
**Source:** fertigkeiten.zip from dragonprime-reborn.ca

## Summary
German festival stall run by the troll Phral: players buy free-text tattoos on 35 body locations, which then show in their bio. Purely cosmetic apart from the healing penalty. Text is German only.

## Resurrection compatibility
**Not planned for conversion.** I have no plans to convert the tattoo stall.

## What it does
- Appears on the Platz der Voelker during a festival when `appear` is on (see Notes).
- Shows a table of 35 body parts (forehead, temples, ... feet) with the current motif and a Tattoo or Remove link.
- **Tattoo**: 15 gems. The player types a motif (max 50 characters, color codes allowed), confirms it, and the tattoo is placed. Hitpoints drop to 1 and a healing period of 5-15 days starts; during healing each new day reduces hitpoints by 15% and the stall cannot be used.
- **Removal**: 7 gems and permanently 5 max hitpoints (requires at least 15 max HP).
- **Bio**: lists all tattoos ("Tätowierungen") or "Keine".
- The page warns that tattoos follow the same rules as character names and that staff may wipe all of a player's tattoos for violations.

## Settings
| Setting | Description | Default |
|---|---|---|
| chance | Chance (%) the stall appears during a festival | 100 |
| appear | Stall is present now | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| heilung | Days of healing left (view only) | 0 |
| koerper | Tattoos (serialized array; "1" = not yet initialised) | 1 |

## Hooks
- `pdvstände`: registers the stall.
- `newday`: counts down healing, HP x0.85 while healing.
- `biostat`: lists tattoos in the bio.

## Database & files
No tables. Code in `modules/pdvtaet/`.

## Notes
- The module registers no `newday-runonce` hook, so the `chance` setting is never used; the stall only appears when `appear` is set manually.
- `taetowieren` and `entfernen` use `$_GET[subop]`, `$_GET[aktion]`, `$_POST[motiv]` (bare words, fatal on PHP 8).
- The motif length limit is only the HTML `maxlength`; the motif is then carried in the URL of the confirm link.
- The bio lookup uses the `char` URL value as a login name; on servers where bio links use the account id, no tattoos are found.
- Hook-file include uses the Latin-1 hook name `pdvstände`; see pdvapfelschuss for the file-name encoding problem.
