# Gem's Eternal Mysteries

`classic-lotgd/mysterygems.php` · **Category:** Village Specials · **Version:** 2.0 · **Author:** RPGee.com
**Requires:** None
**Source:** mysterygems0.zip from dragonprime-reborn.ca

## Summary
A village gem shop (G.E.M.) where players buy cheap magic stones that give a random good, bad or terrible effect on hitpoints, gems, turns, experience, mount or favor. The shop can wander between villages.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- Adds "Gem's Eternal Mysteries" to the village market nav section. Location: fixed at `mgloc`, or (with `move`) a random valid village picked either once per system day for everyone (`runoncemove`) or per player on each new day.
- Players can buy up to `times` stones per day. Each stone is only offered if the player meets its condition and has the gold:

| Stone | Condition | Good (roll <= 70) | Bad (71-95) | Horrible (>95) |
|---|---|---|---|---|
| Turquoise | has a mount whose buff is not suspended | mount buff recharged | mount gone for 2-3 game days | mount dies (lost permanently) |
| Malachite | HP >= 80% of max | +7-17% of max HP | -24-34% of max HP | -35-75% of max HP |
| Moonstone | more than 14 gems | +1-3 gems | -3-6 gems | -10-15 gems |
| Hematite | more than 14 turns | "Hematite Health" regen buff, 20 rounds | -3-7 turns | all turns lost |
| Star Sapphire | none | +1-5% experience | -1-10% experience | -10-34% experience |
| Diamond | more than 149 favor | +10-100 favor | -100-150 favor | killed: -50-150 favor, lose `goldlost`% gold and `gemslost`% gems, sent to the Shades |

- Roll is 1-100 + floor(level/5) - `chancemod`.
- Prices are the gold settings; with `levelmultiply` they scale with level (x1 at level 1, x1.5 at levels 2-3, then +0.5 per two levels).
- While a mount is away, stables (and `garlandstable`) can be blocked (`blockstables`); the mount returns automatically when the day counter runs out.
- Optional rainbow-cycling JavaScript greeting (`fancy`).

## Settings
| Setting | Description | Default |
|---|---|---|
| times | Maximum times allowed to buy per day | 6 |
| runonceused | Reset daily buying allowance only on system game days? | 0 |
| runoncemount | Reduce days until mount returns only on system game days? | 0 |
| blockstables | Block stables when mount is lost? | 1 |
| chancemod | Increase chance of good result by this percentage (0-30; 5+ disables horrible, 30 disables all bad) | 0 |
| fancy | Use cycling rainbow text? | 1 |
| turquoisecost | Turquoise price (gold) | 20 |
| malachitecost | Malachite price | 29 |
| moonstonecost | Moonstone price | 38 |
| hematitecost | Hematite price | 47 |
| starsapphirecost | Star Sapphire price | 56 |
| diamondcost | Diamond price | 65 |
| levelmultiply | Increase cost by 50% per level above 1? | 1 |
| move | Does the shop move from village to village? | 1 |
| mgloc | Location if shop does not move | game's village name |
| runoncemove | Move only on system new days? | 0 |
| place | Location today if it moves on system new days | game's village name |
| gemslost | % of gems lost on Diamond death | 50 |
| goldlost | % of gold lost on Diamond death | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| used | Gems bought today | 0 |
| lostmount | Lost mount? | 0 |
| lostmountdays | Days until mount returns | 0 |
| mountid | ID of mount | 0 |
| userplace | Shop location (per-player mode) | game's village name |

## Hooks
- `changesetting`: follows a village rename for `mgloc`.
- `village`: adds the shop nav in the right village; blocks stables while the mount is away.
- `newday`: per-player shop move, mount return countdown, daily allowance reset.
- `newday-runonce`: global shop move, global countdown/reset via direct SQL on `module_userprefs`.

## Database & files
No tables; `newday-runonce` updates `module_userprefs` directly. Code is split into `modules/mysterygems/` (getmoduleinfo, install, dohook/, run/, func/).

## Notes
- **Stones are free:** prices (`$tc`, `$mac`, ... `$dc`) are only calculated in `case_enter.php`. Each purchase page runs in a fresh request without them, so `gold -= $dc` subtracts nothing. The gold check only gates which links appear.
- Hematite's regen uses `$ul`, which is also undefined on the purchase page, so the buff regenerates 0.
- `newday` checks `get_module_pref('runoncemount')` (a setting name) instead of the setting, so with `runoncemount` on the countdown is decremented both per player and globally.
- Turquoise availability checks `get_module_setting('lostmount')` instead of the pref (harmless, `hashorse` is 0 anyway).
- The Moonstone debuglog says "hit points" instead of gems; `echo $output` in case_turquoise is dead code.
- `case_enter.php` emits a raw `<HEAD>` block with script into the page body.
- `op` is used directly in `require_once("modules/mysterygems/run/case_$op.php")`; protected only by forced navigation.
