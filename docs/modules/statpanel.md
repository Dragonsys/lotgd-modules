# Stat Panel

`enhanced/statpanel/statpanel.php` · **Category:** Stat Display · **Version:** 1.0.0 · **Author:** Eric Baugh
**Requires:** Legend of the Green Dragon Resurrection Enhanced 1.8.0 or later

> **New for Resurrection Enhanced.** Stat Panel is a clean-room rewrite of ten small stat display modules, merged into one: `displaycp`, `age`, `bankedgold`, `goldbank`, `showcharm`, `charmdisplay`, `dragonkills`, `drunkdisp`, `drnknsbar` and `extrastats`. I wrote it from a description of what those modules show, without using their code or text. It lives in [enhanced/statpanel/](../../enhanced/statpanel/README.md), is tested and listed like a converted module, and installs only from the compatible module list.

## Summary
One panel of optional extra lines for the character stats. The admin picks which lines exist and each player picks which ones to see: age, gold in the bank (on its own line or beside gold on hand), charm with an optional compliment, dragon kills, days since the last dragon kill, whether the master has been seen, favor, donation points, player fights left, weapon damage and armor strength (each on its own line or beside the item's name) and drunkenness (as a word or a bar).

## What it does
- **Twelve lines**, each with an admin setting `allow<line>` and a player preference `user_show<line>`. A line shows only when both are on. A new player starts with the dragon kills and the days since the last one.
- **Personal Info:** age in years (sixteen plus one for each day since the last dragon kill), gold in the bank, charm, favor, donation points and whether the master has been seen today.
- **Bank balance:** on its own line, or beside the gold on hand as `120 (5000)`. A debt shows in red. Beside the gold needs a living player and a balance that is not zero; otherwise the line stands on its own.
- **Charm:** the number, and with the compliment switched on a word for it: Unremarkable (under 10), Pleasant (10), Striking (30), Dazzling (50) or Breathtaking (70 and up).
- **Favor:** shown for the living once they have some. The dead already see it in the game's own panel.
- **Donation points:** the points still to spend and the total earned, `30 of 100`, only for a player who has donated.
- **Vital Info:** the drunkenness, read from the drinks module, as a word (Sober, Merry, Tipsy, Sloshed, Staggering, Under the Table) or a five-cell bar that turns from green to yellow to red. Without the drinks module there is no drunkenness line.
- **Extra Info:** dragon kills, days since the last dragon kill and the player fights left today (living players only).
- **Equipment Info:** weapon damage and armor strength, each on its own line or beside the item's name on the Weapon or Armor row, as `Rusty Sword (8)`.
- **Cost:** the lines come from the player's session, so the module makes no query of its own. The game keeps the module's settings and the player's preferences after one read.

## Settings
| Setting | Description | Default |
|---|---|---|
| allowage | Age in years | 1 |
| allowbank | Gold in the bank (on its own line or beside gold on hand) | 1 |
| allowcharm | Charm | 1 |
| allowcompliment | A word about looks beside the charm number | 1 |
| allowdk | Dragon kills | 1 |
| allowdaysdk | Days since the last dragon kill | 1 |
| allowmaster | Whether the master has been seen today | 1 |
| allowfavor | Favor with the overlord of the dead (for the living) | 1 |
| allowdonation | Donation points | 1 |
| allowpvp | Player fights left today | 1 |
| allowweapon | Weapon damage | 1 |
| allowarmor | Armor strength | 1 |
| allowdrunk | Drunkenness (needs the drinks module) | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_showage | Show my age | 0 |
| user_showbank | Show my gold in the bank | 0 |
| user_showcharm | Show my charm | 0 |
| user_showcompliment | Add a word about my looks to the charm line | 0 |
| user_showdk | Show my dragon kills | 1 |
| user_showdaysdk | Show the days since my last dragon kill | 1 |
| user_showmaster | Show whether I have seen my master today | 0 |
| user_showfavor | Show my favor while I am alive | 0 |
| user_showdonation | Show my donation points | 0 |
| user_showpvp | Show the player fights I have left today | 0 |
| user_showweapon | Show my weapon damage | 0 |
| user_showarmor | Show my armor strength | 0 |
| user_showdrunk | Show how drunk I am | 0 |
| user_bankstyle | Bank balance on its own line (0) or beside the gold on hand (1) | 0 |
| user_drunkstyle | Drunkenness as a word (0) or a bar (1) | 0 |
| user_weaponstyle | Weapon damage on its own line (0) or beside the weapon's name (1) | 0 |
| user_armorstyle | Armor strength on its own line (0) or beside the armor's name (1) | 0 |

## Hooks
Used: `charstats`.

## Database & files
- No tables.
- `modules/statpanel.php`.

## Replaces
- [Stat Display Control Panel](displaycp.md) (`displaycp`) by Chris Vorndran, optional lines for specialty, dragon kills, days since the last dragon kill, charm, gold in the bank, seen master, favor, donation points, drunkenness and player fights.
- [Age](age.md) (`age`) by Lurch.
- [Banked Gold Display](bankedgold.md) (`bankedgold`) by Kurt P. and [Displays Gold in Bank Stat](goldbank.md) (`goldbank`) by Frederic Hutow, the bank balance on its own line or beside the gold.
- [Charm Display](showcharm.md) (`showcharm`) by Joshua Ecklund and [Charm Display](charmdisplay.md) (`charmdisplay`) by Chris Vorndran, the charm number and a compliment for it.
- [DragonKill Display](dragonkills.md) (`dragonkills`) by Michael Tartre.
- [Drunk Display](drunkdisp.md) (`drunkdisp`) by Hex and [Drunkness Bar](drnknsbar.md) (`drnknsbar`) by Death Dragon, drunkenness from the drinks module.
- [Extra Stats](extrastats.md) (`extrastats`) by UnderDark, weapon damage, armor strength and drunkenness.

## Credits
Stat Panel is a clean-room rewrite. Its starting ideas, optional extra lines for the stats panel, come from the ten modules above. No code or text from them is used. The original modules are described on their own pages.
