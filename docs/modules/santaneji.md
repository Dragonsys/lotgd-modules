# Santa Neji

`classic-lotgd/santaneji.php` · **Category:** Holidays|Christmas · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None declared (optionally uses alignment, stafflist, curse_seal, susanoo, sevenstar and a donation-hook Kyuubi module)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A one-time Christmas event for Shinobi Legends where "Santa Neji" lets each player pick one large present (gold, gems, turns, PvP fights, donation points and more). The rewards are very generous and several options depend on other Shinobi Legends modules; enable it only for a holiday and review the amounts first.

## Resurrection compatibility
**Not planned for conversion.** It is a Shinobi Legends Christmas event, and several of its options depend on other Shinobi Legends modules that are not converted.

## What it does
- Appears as a forest and village event with weight 100 until the player has taken a present (`seen`). The forest also gets a "Neji, give me Santa!" nav that starts the event directly (shown greyed out once taken).
- Story path: investigate the rocks (leap → knocked to 1 HP by Sakura or Gaara → wake up), or throw rocks/run (ends without a present). Santa asks whether you were good or nasty; "nasty" gives a comic beating and, if alignment is active, `align(50)`. Then you sit on his lap and choose.
- Presents (amounts are hard-coded in `santaneji_runevent`):
  - 50,000 gold
  - 35 gems
  - 100 forest fights
  - 50 PvP fights
  - 1,000 donation points
  - Kyuubi for 30 game days (fires the `donation` hook with 1,500 points, silently)
  - +3 curse seal sparring points (if the player has curse seal level 1)
  - Susanoo sparring points (if the player has a susanoo seal of level 1–3)
  - +3 Seven Star Tattoo stages, capped at complete (if the player has the tattoo and no curse seal)
- Each present ends with a Merry Christmas message signed by every staff member in the `stafflist` module.
- Choosing a present sets `seen`, so the event does not return. Leaving without a present lets it return.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seen | Has the user had this one? | 0 |
| kyuubi | Has Kyuubi from here? | 0 |
| date | Acquired when | (empty) |

## Hooks
- `forest` – the direct "give me Santa" nav.
- Event hook `forest` – chance 100 if not seen.
- Event hook `village` – chance 100 if not seen.

## Database & files
- Creates table `cinder_santa` (id, category, code, log) on install, filled with 25 placeholder `####` codes for a World of Warcraft "Cinder Kitten" giveaway. The navs offering those codes are commented out, so the `cinder` branch is unreachable.
- Uses `modules/alignment/func.php` (`align()`). The repo already had a different `modules/alignment/func.php`; this module expects the Shinobi Legends version.

## Notes
- The Susanoo present adds `$susanoo_b`, but the variable is defined as `$susannoo_b`, so it adds nothing.
- Uninstall builds a `DROP TABLE` statement but never runs it, so `cinder_santa` remains.
- Hard-coded nav for account 3783 ("Black Arabian Stallion, sold out").
- The forest-fight present's debug log records `$star_b` (3) instead of the 100 turns given.
- `santaneji_runevent` reads `get_module_setting('seen')`, a setting that does not exist (unused).
- The "give me Santa" nav (`runmodule.php?module=santaneji`) sets the special and redirects to the forest, bypassing the event chance; intended.
