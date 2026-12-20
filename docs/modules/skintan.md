# Skinning and Tanning

`classic-lotgd/skintan.php` · **Category:** Village · **Version:** 2.1.0 · **Author:** Rowne-Wuff Mastaile
**Requires:** None
**Source:** skintan.zip from dragonprime-reborn.ca

## Summary
A hunting side-job: players buy a skinning knife at a tanner's tent, skin forest monsters after winning fights, level up their skinning skill and sell the hides for gold. Includes a "Hunters" Hall of Fame and an optional title. The code has several bugs, including bare-word constants that are fatal on PHP 8.

## What it does
- **Tent:** "<owner>'s Tanning" in the market section of `skintanloc`.
  - **Buy a Skinning Knife** for `knifecost` x player level gold (default 200 x level).
  - **Sell your Hides**: pays `payhowmuch` x skinning level² per skin (default 35 x level²).
  - **Turn in your Blade**: gives up skinning (sets `givenup`, removes the knife).
- **Skinning:** after any forest victory, players with a knife get **Skin your Prey**. Success chance is 1 in (`skinchance` x skinning level) (default 1 in 2 at level 1). Success gives a skin and level/2 skinning points; failure gives level/4 points, or nothing on a critical failure.
- **Levelling:** after `levelpoints` x level points (default 15 x level) the player may **Level up** (higher pay per skin, lower success chance; carried skins are converted at 8:1) or **Stagnate**.
- A title (`title`, default GrandHunter) is meant to be awarded at skinning level `titlevel` if `allowtit` is on.
- **Stats:** carried skins shown under Equipment Info. **HoF:** "Hunters" ranks players by skinning level (`toplist` limits rows; 0 = all).
- **Dragon kill:** resets points and skins and is meant to halve the skinning level.

## Settings
| Setting | Description | Default |
|---|---|---|
| skintanloc | Where the tent appears | game's village name |
| payhowmuch | Pay per skin (x skinning level squared) | 35 |
| knifecost | Knife cost (x player level) | 200 |
| skinchance | Success roll base (x skinning level) | 2 |
| levelpoints | Points needed to level (x level) | 15 |
| skinowner | Owner's name (malformed setting line, no default) | none |
| sex | Owner's gender | male |
| race | Owner's race | Wolf |
| eyes | Owner's eye colour | amber |
| usehof | Use Hall of Fame | 1 |
| toplist | Rows in the Hunters HoF (0 = all) | 0 |
| allowtit | Allow title changes | 1 |
| title | Title for GrandHunter | GrandHunter |
| titlevel | Skin level for the title | 30 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skinpoints | Skinning experience | 0 |
| skinlevel | Skinning level | 1 |
| skininv | Skins carried | 0 |
| knifeowned | Has knife | 0 |
| givenup | Has given up the hunt | 0 |

## Hooks
- `village`: tent link.
- `changesetting`: follows a village rename.
- `dragonkill`: resets skinning progress.
- `battle-victory`: "Skin your Prey" nav after forest fights.
- `charstats`: skins carried.
- `footer-hof`: Hunters HoF link.

## Database & files
Reads `module_userprefs` and `accounts` for the HoF.

## Notes
- **PHP 8:** pronouns are assigned as bare words (`$it = he;`, `$its = his;`, `points`, `point`) and one test uses `skininv == 0` without `$`. These are undefined constants, which are fatal errors on PHP 8 (warnings before), so the tent page breaks.
- **Bug:** the dragonkill hook sets `skinlevel` to `$skinlvl / 2` with `$skinlvl` undefined, so the level becomes 0, not half. At level 0 the pay is 0 and the success/level formulas degenerate.
- **Bug:** the title check uses the undefined `$skinlevel`, so the GrandHunter title is never awarded.
- The owner's gender is read with `get_module_pref("sex")` instead of the setting, so the owner is always "she". The `skinowner`, `sex`, `race`, `eyes`, `title` setting lines are malformed (`int|male`, no comma for skinowner).
- Players who gave up still get the full tent menu and can simply buy another knife.
- Level-up converts skins with `skininv / 8`, which can store a fractional skin count.
