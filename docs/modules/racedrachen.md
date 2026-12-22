# Race - Drachen

`classic-lotgd/raceDrachen.php` · **Category:** Races · **Version:** 1.7 · **Author:** Lord Eliwood
**Requires:** None declared; cities (optional, for the home village)
**Source:** lotgd-archivist/0.9.7_anpera_archive (from Rassen.zip)

## Summary
A German-language playable race "Drachen" (dragons) with its own hidden village, Drachenberg. Drachen get a strong permanent attack and defence bonus that grows with level, but a 90% chance of dying in the mine. Although it came from the anpera 0.9.7 archive, it is a 1.x module.

## Resurrection compatibility
**Not started.** It is to be rewritten on Resurrection Enhanced's shared race helper (issue #221); the earlier conversion was removed.

## What it does
- **Race choice:** "Im Dunklen Wald von Drachenberg …" (grew up in the dark forest of Drachenberg, the city of the dragons, and learned to despise and murder elves). No dragon-kill requirement.
- **On choosing:** a German flavour text (despised by all, related to the Green Dragon, very strong but slow); with `cities` active, the home city is set to Drachenberg and new characters start there.
- **New day:** buff "Drachenfeuer": attack and defence each +(1 + floor(level/2)), also in PvP and training. It has `rounds` = -15, which the core treats as permanent (negative rounds never count down).
- **Mine:** if the mine module asks, Drachen have a `minedeathchance`% (default 90%) chance to die there.
- **Village** (with `cities`): Drachenberg gets German texts (title "Versteckte Heimat der Drachen", sundial clock, calendar line, roaring dragons as chat intro, "Stadttore" for the gate nav), its own commentary section `village-Drachen`, and a stable named "Bertold's Bestiary" with English stable texts.
- **Travel:** from the capital, a "Sichere Reisen" (safe travel) nav to Drachenberg; superusers with SU_EDIT_USERS get a direct nav.
- **Uninstall:** moves everyone in Drachenberg to the capital and makes all Drachen choose a new race.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Drachen village | Drachenberg |
| minedeathchance | Chance for Drachen to die in the mine (0–100) | 90 |

## Player preferences
None (uses `homecity` of `cities`).

## Hooks
- `chooserace`, `setrace` – race selection and home city.
- `newday` – racial buff, home city fix.
- `villagetext`, `stabletext`, `stablelocs` – village and stable texts.
- `travel` – travel navs.
- `charstats` – shows the race.
- `validlocation`, `validforestloc` – registers the village.
- `moderate` – adds the village chat to moderation.
- `changesetting` – moves players and home cities when the village is renamed.
- `raceminedeath` – mine death chance.
- `racenames` – registers "Drachen".

## Database & files
No tables. Updates `accounts.location`, `accounts.race` and the `cities` `homecity` prefs on rename/uninstall.

## Notes
- The travel hook compares the race against an undefined `$Drachen`, so the "Gefährliche Reisen" (dangerous travel) nav from other villages never appears.
- `newest-<city>` (newest resident) is only recorded when the character has exactly 10 dragon kills and age 0, probably a typo for 0; the newest-player line in the village rarely updates.
- The flavour text says Drachen are slow and lose rounds, but no penalty is implemented.
- Texts are German and stored in Latin-1, so umlauts show as broken characters on a UTF-8 server. The village has no `villagename` field type, so it shows as a plain text field.
- Old-style unescaped SQL in `changesetting` and uninstall, using admin-entered setting values only.
