# Black Knight

`classic-lotgd/blackknight.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** Kendear and LonnyL, converted to new version by Sephiroth
**Requires:** None
**Source:** blackknight.zip from dragonprime-reborn.ca

## Summary
A specialty ("Black Knight", code `BK`) with four necromantic combat skills, plus a broken "Necromancer Hall" shop that cannot be reached. Two of the four skills do no damage because of a search-and-replace error, and the install step changes other players' specialties. Not recommended without fixes.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (BK); a player who picks it can no longer get a new day. Details: Adds specialty code `BK` (choose-specialty/set-specialty; install also moves specialty '1' to 'BK'). `lib/newday_daily.php:96-97` `resurrection_newday_validate()` throws "Invalid bundled identity" unless specialty is DA/MP/TS, so the new day (and Ramius resurrection, `lib/ramius_resurrection.php:56`) refuses every BK player. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing**: at new day, players without a specialty can pick "Killing a lot of woodland creatures (Black Knight)".
- **Uses**: each new day uses = skill / 3, plus the game's `specialtybonus` if this is the player's specialty. Every 3 skill levels gives an extra use. Skill and uses reset at dragon kill.
- **Skills in battle**:
  - Skeleton Crew (1 use): undead minions for 5 rounds.
  - Voodoo (2 uses): pin a doll for damage.
  - Curse Spirit (3 uses): enemy deals half damage for 5 rounds.
  - Wither Soul (5 uses): enemy attack and defence set to 0 for 5 rounds.
  - Using a skill without enough uses applies a harmless "bad joke" buff.
- **Install migration**: copies old `accounts.blackknight` and `bkrkartuses` columns into prefs, drops those columns, and sets `specialty='BK'` for every account whose specialty is `'1'`.

## Settings
| Setting | Description | Default |
|---|---|---|
| lifecost | Max HP taken to buy attack, defence or gold (Necromancer Hall) | 0 |
| gemgain | Gems gained (Necromancer Hall) | 0 |
| goldgain | Gold gained (Necromancer Hall) | 0 |

All three are declared as `bool` though they hold numbers, and are only used by the unreachable hall.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Black Knight | 0 |
| uses | Uses allowed today | 0 |

## Hooks
- `choose-specialty`, `set-specialty`, `specialtycolor`, `specialtynames`, `specialtymodules`: standard specialty registration.
- `fightnav-specialties`: skill navs in fights.
- `apply-specialties`: applies the skill buffs.
- `incrementspecialty`: +1 skill, extra use every 3 levels.
- `newday`: sets daily uses.
- `dragonkill`: resets skill and uses.

## Database & files
No tables. Install may drop columns from `accounts` (see above).

## Notes
- **Broken skills:** the buff keys were mangled (`maxbadguybkmage`, `minbadguybkmage`, `{bkmage}` instead of `...damage`), so Skeleton Crew and Voodoo do no damage. Voodoo also has no `rounds`.
- **Install side effect:** `UPDATE accounts SET specialty='BK' WHERE specialty='1'` moves any player whose specialty is `'1'` (an old numeric 0.9.7 specialty) to Black Knight.
- `specialtymodules` maps `BK` to `specialtyblackknight`, which is not this module's name; the migration writes prefs under that wrong name too.
- **Dead code:** `blackknight_run()` (Necromancer Hall: trade max HP for stats, buy curses on other players) is never linked, lacks `global $session`, calls `httpget($op)` with an undefined variable, and uses functions that do not exist in this core (`get_special_var`, `set_special_var`, `output_not1`) and links to `eythgim.php`. Its curse code puts raw `$_GET['name']` into SQL. It cannot run as written.
- Many bare-constant array keys in the run function (fatal on PHP 8 if it were reached).
