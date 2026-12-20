# Secondaryweapon

`classic-lotgd/secondweapon.php` · **Category:** PQcomp · **Version:** 2.21 · **Author:** Lonny Luberts
**Requires:** None (optional altcurrency)
**Source:** secondweapon98.zip from dragonprime-reborn.ca

## Summary
Adds a ranged second weapon (bow, crossbow or sling) bought with gems. In fights the player can fire ammunition for extra damage based on a trainable skill; ammo is bought in shops or found in the forest.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Firing the ranged weapon is a fight action; core fights accept no module actions. Details: lib/fightnav.php:8-11 and lib/forest_combat.php:62-71 replace forest nav with fixed forms (no fightnav hook); forest_combat.php:143-144 refuse any extra GET/POST field; pvp.php:48-51 refuses skill/l; graveyard.php:5-10 refuses skill/l. Only module-owned fights could offer it. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Shops:** bow, crossbow and sling shops and a weapons trainer, each in its own configurable village (market section).
  - A weapon costs `weapcost` gems (default 10). Owners of another ranged weapon can trade it in for a third of the price; ammo carries over.
  - Ammo costs 1 gem per 2 (or alternative currency if `usealtcurrency` is on).
- **Training:** 2 turns for 10 practice shots; skill gain depends on current skill (`weaponskill`).
- **Fighting:** with ammo, the fight navigation shows "Shoot Arrow!" / "Shoot Bolt!" / "Fling Stone!". Each shot uses one ammo and applies a one-round minion buff: on a hit (always above skill 50, else skill/50 chance) about level x 3 to level x 4 damage; otherwise a miss.
- **Finding ammo:** forest event (weight 100) and travel event (weight 20): half the time one ammo for the owned weapon, otherwise a broken one.
- Character stats show the weapon and ammo count.
- **Dragon kill:** weapon and ammo are removed unless `keepweapon` / `keepammo`; skill is multiplied by `skillkeep`.

## Settings
| Setting | Description | Default |
|---|---|---|
| bowshoploc / crossbowshoploc / slingshoploc / trainloc | Shop locations | capital |
| bowshopowner / crossbowshopowner / slingshopowner / trainowner | Owner names | Warnick / Wepnick / Wagnick / Borenick |
| bowshopsex / crossbowshopsex / slingshopsex / trainsex | Owner sex (he/she) | (none) |
| weapcost | Weapon cost in gems | 10 |
| skillkeep | Share of skill kept at DK (33%, none, 25%, 50%) | (none) |
| keepammo | Keep ammo past DK | 0 |
| keepweapon | Keep weapon past DK | 0 |
| usealtcurrency | Use alternative currency (only with altcurrency) | 0 |
| bowshopcurrency, bowcost, arrowcost, and the same for crossbow/bolt and sling/stone | Alt-currency shop settings | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| weapon | Weapon name | (empty) |
| ammo | Ammunition | 0 |
| weaponskill | Skill | 1 |

## Hooks
- `village`: shop links.
- `charstats`: weapon and ammo.
- `fightnav`: shoot link.
- `apply-specialties`: fires the shot.
- `dragonkill`: removals and skill reduction.
- Event hooks `forest` (100) and `travel` (20).

## Database & files
No tables. Code in `modules/lib/secondweapon.php` (shops/training), `secondweapon_event.php`, `secondweapon_fightnav.php`, `secondweapon_nav.php`, `secondweapon_spec.php`, `secondweapon_stat.php`.

## Notes
- **PHP 8:** the hook switch has `case village:` (bare constant); the village hook throws a fatal error on PHP 8.
- The ammo limit checks `get_module_pref($ammo)` (e.g. a pref named `arrow` that does not exist), so the intended cap of 9 never applies.
- `skillkeep` and the owner-sex settings have no default; until saved, skill drops to 0 at every DK.
- Shop owner name and sex are passed in the URL for display only.
