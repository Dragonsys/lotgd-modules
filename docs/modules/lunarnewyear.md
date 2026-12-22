# Meet the Kirin (Lunar New Year) (fixed dates till 2043, when I retire)

`classic-lotgd/lunarnewyear.php` · **Category:** Holidays|Lunar New Year · **Version:** 1.01 · **Author:** Oliver Brendel
**Requires:** None
**Source:** NB-Core/modules (holidays)

## Summary
A Lunar New Year module: during the festival players get a "Lucky Red Envelope" of gold every new day and can meet the legendary Kirin once in the forest for a random reward. It uses a +nb/NB-Core class (`Lotgd\Battle`) and will not run unchanged on a DragonPrime 1.1.x core.

## Resurrection compatibility
**Not planned for conversion.** Lunar New Year is a seasonal festival, and I decided against holiday modules on Resurrection Enhanced.

## What it does
- **Festival dates:** Lunar New Year dates for 2024–2043 are hard-coded; the festival runs from `pre_days` before (default 5) to `post_days` after (default 14) each date.
- **New day during the festival:** a "Lunar New Year!" banner and a red envelope of gold: random 1–25 x max(100, level x ln(dragon kills)), so in practice 100–2,500 gold per new day for nearly everyone.
- **Forest event** (chance 100 during the festival, once per festival per player):
  - Something reflects in the sunlight: "Lie down for a bit and then investigate" or "Leave".
  - Investigate: a large scale on the ground: "Pick it up" or "Leave".
  - Pick it up: the Kirin attacks (player's level, attack + dragon kills/2, player's defense, max HP + dragon kills to 9x dragon kills). Each round "Kirin Flames" hit the player (one minion per player level, 1 to a small max damage each). The player cannot flee.
  - Win: one random reward: 1,000 gold, 2–4 gems, or (if the inventory module is active) a "Health Elixir 2–4", "Talisman of Defense", "Talisman of Attack" or "Specialty Elixir" item; without inventory those four give nothing. News line.
  - Lose: no death; HP set to 1, all gold lost, news line, link back to the village.
  - Win or lose, the event is marked done until the festival is over.
- Shows `modules/lunarnewyear/Nian.jpg` during the fight if that file exists.
- Developers (SU_DEVELOPER) get an "Escape to Village" link in the fight.

## Settings
| Setting | Description | Default |
|---|---|---|
| pre_days | Days before the Lunar New Year date the festival starts | 5 |
| post_days | Days after the date the festival lasts | 14 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hadevent | Has the user had this event | 0 |

## Hooks
- `newday`: red envelope gold during the festival; resets `hadevent` outside it.
- Event hook `forest`: chance 100 during the festival if `hadevent` is 0, else 0.

## Database & files
- No tables. Optional image `modules/lunarnewyear/Nian.jpg` (not in the repo).
- Uses `modules/inventory/lib/itemhandler.php` for item rewards.
- The `dagkirin` quest module calls `lunarnewyear_islunarnewyear()`.

## Notes
- `pre_days`/`post_days` are copied into the event-chance code at install time; after changing them, reinstall the module (the source comment says so), otherwise the forest event uses the old values while the new-day gold uses the new ones.
- After 2043 the festival never starts.
- The flames' max damage is written `log(dk+e)^2 + log(level)`; `^` is XOR in PHP, not a power, so the damage is lower than intended.
- `ln(dragon kills)` is -INF at 0 dragon kills; `max(100, ...)` hides it.
- The developer escape op is named `hilfeichbineinadminholtmichhierraus` (German for "help, I'm an admin, get me out of here").
- `$number` is rolled but unused for the Specialty Elixir reward.
