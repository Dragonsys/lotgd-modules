# Specialty - Castellan

`classic-lotgd/castellan.php` · **Category:** Specialties · **Version:** 1.01 · **Author:** Kalazaar
**Requires:** None
**Source:** castellan0.zip from dragonprime-reborn.ca

## Summary
A high-level specialty ("Summon Mythical Creatures") available only after `mindk` dragon kills (default 100). Its skills are very strong and, because of a bug, never use up any points.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty ("CA", Summon Mythical Creatures); new day refuses any specialty but DA/MP/TS. Details: castellan.php:69 sets `$spec = "CA"` and offers it via choose-specialty / newday.php?setspecialty=CA. Core: lib/newday_daily.php:96-97 `resurrection_newday_validate()` throws "Invalid bundled identity" unless specialty is DA/MP/TS; lib/specialty_onboarding.php:14 maps only the three bundled specialty modules. A player who picks it can no longer get a new day. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- On new day, players with at least `mindk` dragon kills and no specialty can choose Castellan.
- Skill levels: each specialty increment adds a skill level; every 3 levels gives an extra daily use. Daily uses = skill ÷ 3, plus the server's specialty bonus for Castellan players.
- Combat skills (shown when the player has enough uses):
  - Summon Cerberus (1): 50 rounds, enemy attack and defence × 0.4.
  - Sphinx Summoning (2): 75 rounds, level-many minions doing up to level × 8 + 25 damage.
  - Hydra Attack (3): 90 rounds, enemy attack and defence × 0.2.
  - Thalos Protection (5): 35 rounds, level ÷ 3 minions doing up to level × 50 + 1 damage.
- On dragon kill, skill and uses are reset to 0.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | Minimum dragon kills for the specialty | 100 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Castellan | 0 |
| uses | Uses allowed today | 0 |

## Hooks
- `choose-specialty`, `set-specialty`: specialty selection and intro text.
- `fightnav-specialties`, `apply-specialties`: combat skill navs and buffs.
- `newday`: daily uses.
- `incrementspecialty`: skill level gain.
- `specialtynames`, `specialtymodules`, `specialtycolor`: register the specialty (code `CA`).
- `dragonkill`: resets skill and uses.

## Database & files
On install it migrates old `summon`/`summonuses` columns from `accounts` into prefs and drops them, and converts every account with `specialty='2'` to `CA`.

## Notes
- **Balance bug:** `apply-specialties` never subtracts the cost from `uses`, so a player with enough points can cast every skill every round, all day.
- The install step changes all accounts with old specialty code `2` to Castellan; check that no other specialty uses that code on your server before installing.
- Uninstall resets accounts with specialty `MP` instead of `CA`, so Castellan players are left with an orphaned specialty.
- Starts with the short open tag `<?`; on servers with `short_open_tag` off the file is not parsed as PHP.
