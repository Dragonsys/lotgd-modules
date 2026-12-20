# Seaendithas Smithe

`classic-lotgd/SeaendithasSmithe.php` · **Category:** Village · **Version:** 1.1 · **Author:** Jeremy Darling
**Requires:** None
**Source:** SeaendithasSmithe.zip from dragonprime-reborn.ca

## Summary
Monsters drop metal nuggets that a village smith is supposed to turn into an improved weapon or armor. The crafting code does not work and contains a gold exploit; do not enable it as is.

## Resurrection compatibility
**Not started.** Would need a complete rewrite: its crafting does not work and it has a gold exploit.

## What it does
- **Drops:** after every won battle, a roll against the drop chances may give a normal, silver, gold, attack or defense nugget (defaults 15/15/10/5/5, 50% nothing).
- **Smith** ("Market Street > Seaendithas the Smithe" in every village): shows the nuggets owned and offers weapon and armour order forms with dropdowns for how many nuggets to use, plus gold (default 10000) and gems (default 10) fields.
- **Order** (intended): with at least 1 normal nugget and more than 10000 gold, a chance (10 + silver + gold nuggets + extra gold/1000 + gems/20) of an "Exceptional" item; the weapon/armor is renamed "Seaendithas ..." and attack/defense recalculated.

## Settings
| Setting | Description | Default |
|---|---|---|
| normalnuggetchance | Chance of a normal nugget | 15 |
| silvernuggetchance | Chance of a silver nugget | 15 |
| goldnuggetchance | Chance of a gold nugget | 10 |
| attacknuggetchance | Chance of an attack nugget | 5 |
| defensenuggetchance | Chance of a defense nugget | 5 |
| nonuggetchance | Chance of no nugget | 50 |
| maxattack | Maximum attack from crafting | 30 |
| maxdefense | Maximum defense from crafting | 30 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| nuggets | Normal nuggets | |
| silvernuggets | Silver nuggets | |
| goldnuggets | Gold nuggets | |
| attacknuggets | Attack nuggets | |
| defensenuggets | Defense nuggets | |

## Hooks
- `battle-victory`: nugget drops.
- `village`: smith link.

## Database & files
None.

## Notes
- **Security:** all order values come from POST and are not checked against what the player owns. If the order fails (gold field 10000 or less) and the POSTed `nuggets` is above 0, the player is charged half the POSTed gold; a negative gold value (e.g. `nuggets=1&gold=-1000000`) adds 500,000 gold.
- The success branch uses `$session` without `global`, so nothing is changed, charged or consumed; only the message is shown.
- The armour form posts to `op=weapon`; the code uses `armour`/`defence` fields that do not exist in core (`armor`, `defense`).
- `maxattack`/`maxdefense` are read as prefs instead of settings. The `validatesettings` check is never registered as a hook.
- The drop thresholds label silver and normal nuggets in swapped order; the `silvernuggets` pref is labelled "Normal Nuggets".
