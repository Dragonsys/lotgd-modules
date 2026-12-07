# Exotic Drinks

`modules/drinks.php` · **Category:** Inn · **Version:** 1.1 · **Author:** John J. Collins; heavily modified by JT Traub
**Requires:** None

> **Bundled with Resurrection v1.1.0.** [Legend of the Green Dragon Resurrection](https://git.dragonroost.org/Dragonsys/legend-of-the-green-dragon-resurrection) ships its own modified copy of this module under the same version number, reworked for PHP 8.4 and its security rules. On a Resurrection server, use that copy, not this file. A fresh Resurrection install activates it by default.

## Summary
Core drinks and drunkenness system for the inn bar. Admins define drinks in an editor; each drink costs gold per level, makes the player drunker, may change HP or turns, and gives a combat buff. Drunk players slur their chat.

## What it does
- **Bar (inn "ale" screen):** shows how drunk you feel (11 levels from "quite sober" to "about to pass out") and lists every active drink with its price (`costperlevel` x your level). Other modules can hide a drink via the `drinks-check` hook. After `hardlimit` hard drinks today, hard drinks are no longer listed.
- **Buying:** if your drunkenness is above `maxdrunk`, the barkeep refuses. Otherwise you pay, drunkenness goes up by the drink's value, and:
  - HP and/or turns may change: either always (`alwayshp`/`alwaysturn`) or by a weighted chance between `hpchance` and `turnchance`. HP change is `hppercent` of max HP if set, else a random amount between `hpmin` and `hpmax` (HP never below 1). Turns change by `turnmin`-`turnmax` (never below 0).
  - A buff is applied from the drink's buff fields. All drinks share the buff id `buzz`, so a new drink replaces the previous drink's buff.
- **Drunk chat:** when drunk, commentary (except emotes starting with `:`, `::` or `/me`) gets letters doubled and `*hic*` inserted, more as drunkenness rises; above 50 the verb becomes "drunkenly says". Players can turn off slurring with the `noslur` pref. Gamemasters using `/game` are exempt.
- **Sobering:** drunkenness resets on new day, on death (graveyard), and on dragon kill. Other modules can sober players by multiplying drunkenness via the `soberup` hook. On a new day, drunkenness over 66 costs 1 turn (hangover).
- **Drinks Editor (Superuser > Module Configurations):** for SU_EDIT_USERS or players with the `canedit` pref; works even if the module is deactivated. List, add, edit, activate/deactivate, delete drinks, and edit drink object prefs that other modules define (`prefs-drinks`). Field help is shown on the edit form.
- **Default drinks** installed with the table:
  - Ale: 10 gold/level, drunkenness 33, HP +10% or +1 turn (2:1 odds), "Buzz" buff +25% attack for 10 rounds.
  - Habanero Martini (hard): 15 gold/level, drunkenness 50, HP -5 to +15 and turns -1 to +1, "Hot Hands" buff (attack x1.1, defense x0.9, damage x1.5) for 12 rounds.
  - Mule Daniels (hard): 25 gold/level, drunkenness 50, HP -10 to -1 or +1 to +3 turns (2:3 odds), "Mulekick" buff (damage x1.3, damage shield 1.3) for 15 rounds.

## Settings
| Setting | Description | Default |
|---|---|---|
| hardlimit | How many hard drinks can a user buy in a day? | 3 |
| maxdrunk | How drunk before the barkeep won't serve you? (0-100) | 66 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| drunkeness | Drunkenness (0-100) | 0 |
| harddrinks | How many hard drinks has the user bought today? | 0 |
| canedit | Has access to the drinks editor | No |
| noslur | Don't slur speech when drunk | No |

## Hooks
- `ale` — shows drunkenness and the drink list at the bar.
- `newday` — resets hard drink count and drunkenness, applies hangover.
- `superuser` — adds the Drinks Editor nav.
- `header-graveyard` — sobers the player on death.
- `commentary` — slurs drunk players' chat.
- `soberup` — reduces drunkenness by the given factor.
- `dragonkill` — resets drunkenness.
- Raises custom hooks `drinks-text` (lets other modules, e.g. other inns, change the bar texts and return link) and `drinks-check` (per drink, `allowdrink`).

## Database & files
- Table `drinks` (one row per drink with cost, effects and buff fields), created on install with three default drinks; dropped on uninstall along with all `drinks` object prefs.
- Install migrates old versions (drops `buffactivate`, converts float columns).
- Code is in `modules/drinks/`: `install.php`, `dohook.php`, `run.php` (buying), `misc_functions.php` (texts and editor), `drunkenize.php` (slurring).

## Notes
- The buy page and the editor put the `id`/`drinkid` URL values into SQL without escaping or casting. Core nav checking only allows offered links, so this is not player-exploitable as written, but it is fragile.
- The buy page does not itself re-check that the drink is active, the hard-drink limit, or `drinks-check`; it relies on the bar only offering allowed drinks.
- Bug in the `ale` hook: the "too many hard drinks" message uses `$drinktexts` (undefined) instead of `$drinktext`, and `$partner` is undefined, so the message prints empty. The hard-drink filter itself still works.
- The hangover threshold is hard-coded at 66, not tied to `maxdrunk`.
- When a drink save fails, the editor prints the SQL statement instead of the database error.
- Uses `each()` (removed in PHP 8) and `TYPE=MyISAM` (rejected by modern MySQL).
