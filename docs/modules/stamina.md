# EGW Stamina System

`classic-lotgd/stamina.php` · **Category:** EGW Systems · **Version:** 1.1 · **Author:** Gary Hartzell
**Requires:** None
**Source:** lotgd-archivist/logd_modules (from stamina1.1.zip)

## Summary
EarthGoneWrong's stamina system, meant to replace forest turns with a stamina pool that fights use up, plus daily fullness and intoxication counters for food and drink modules. Marked beta, and several parts do not work as written.

## Resurrection compatibility
**Not planned for conversion.** An unfinished (beta) system to replace forest turns. Its forest check does not stop the fight, and every battle gets a drunkenness debuff until an admin sets a value. It runs without the EGW `afterlife` module and without an add-on that fires an `autolevel` hook, but then the resurrection penalty and the level-up bonus never happen. Neither is in this repo, and our own `autolevel` module fires no such hook.

## What it does
- **New day**: stamina is set to `base_stamina` + the player's `bonus_stamina` (default 100). Fullness and intoxication reset to 0. If the `afterlife` module flagged the player as just resurrected, stamina and hit points are cut by afterlife's `stamina_loss` / `hp_loss` percentages instead.
- **Fights**: each won fight costs `fight_stamina` (default 5) and lowers intoxication by 1.
- **Intoxication**: at the start of each battle, if intoxication is at or above `max_intoxication`, the "Drunken Stooper" buff (0.7× attack, 0.8× defence, 10 rounds) is applied.
- **Level up** (`autolevel` hook): adds `level_stamina` (default 10) to the permanent bonus stamina.
- **Dragon kill**: removes 28 from bonus stamina.
- **Character stats**: "Stamina current/total" under Character Info. Stamina is kept between 0 and the total on every hit.
- **Forest search** with 0 stamina: prints "You are too tired. Get some food or some sleep." with a village link.
- Fullness and `max_fullness` are only stored here; food/drink modules are expected to use them.

## Settings
| Setting | Description | Default |
|---|---|---|
| base_stamina | Base stamina | 100 |
| fight_stamina | Stamina used per fight | 5 |
| level_stamina | Stamina gained per level | 10 |
| max_fullness | Maximum fullness points | (none) |
| max_intoxication | Maximum intoxication points | (none) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bonus_stamina | Bonus stamina | 0 |
| stamina | Current remaining stamina | (none) |
| fullness | Fullness | 0 |
| intoxication | Intoxication | 0 |

## Hooks
- `newday` – refills stamina, resets fullness/intoxication, resurrection penalty.
- `autolevel` – bonus stamina per level.
- `battle-victory` – stamina cost, lowers intoxication.
- `battle` – drunk debuff.
- `charstats` – stamina display.
- `dragonkill` – reduces bonus stamina.
- `everyhit` – clamps stamina.
- `forestsearch` – tired message.

## Database & files
None.

## Notes
- `autolevel` is not a stock 1.1.x hook (it comes from an autolevel add-on), so the level bonus only works with that installed.
- `max_intoxication` has no default (0), so `intoxication >= 0` is always true and every battle gets the "Drunken Stooper" debuff until an admin sets the value.
- On level-up it adds `get_module_setting("bonus_stamina")` (not a setting, so 0) to current stamina; only the max grows.
- The dragon-kill penalty of 28 was not scaled when v1.1 raised stamina 5×, so bonus stamina keeps growing across dragon kills (14 levels × 10 = 140 gained vs 28 lost).
- The forest-search check does not stop the search: it calls `page_header()` a second time and `villagenav()` without including `lib/villagenav.php`, and forest.php then continues to the fight. Stamina is only charged on victories.
- Ties into the EGW `afterlife` module, which is not in this repo.
