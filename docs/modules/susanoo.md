# Susanoo, Gyururu Memorial

`classic-lotgd/susanoo.php` · **Category:** Extraordinary Abilities · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** vampirelord 1.1 (Mike Counts, conversion by XChrisX, translated back by Oliver Brendel); circulum_uchiha 1.0 (Oliver Brendel)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Shinobi Legends add-on for Uchiha bloodline players: a risky eye transplant (the Eternal Mangekyō Sharingan) offered at the Vampire Lord, then levelled up by sparring with a trainer in the forest. The seal level unlocks the Susanoo forms in `specialtysystem_kekkei_genkai_uchiha` and gives extra daily chakra.

## Resurrection compatibility
**Not planned for conversion.** Naruto or Bleach content for a system that is not converted or not planned.

## What it does
- **Getting it**: at the Vampire Lord's offering screen, players with at least `reset_uchiha` (default 2) Uchiha bloodline levels (`circulum_uchiha` stack), at least `dk` (default 12) dragon kills and no seal yet see "Offer N hitpoints for contact to <gyururu>". The trainer explains the procedure; "Do I?" then rolls:
  - 1 in `survival` (default 12): success. Max HP is reduced by the Vampire Lord's `lifecost` setting, HP is set to 1, seal level becomes 1.
  - Otherwise the player dies and loses all gold on hand. They may try again later.
- **Levelling up**: a forest special that only appears in the village set in `locationfive`, for seal levels 1–3, with chance log(days with the seal)×10. The player can investigate:
  - 1 in 6: catches the trainer bathing, HP cut to 10%, news entry.
  - 1 in 6: catches her changing, HP cut to 15%, news entry.
  - 4 in 6: offered a sparring round. Sparring is 5 random exchanges; a positive score counts as one successful session. After `level2` (default 12) successful sessions the seal level rises by 1 and the counter resets. Sparring always uses up all remaining forest turns.
- **New day**: players with a seal gain `extrauses` (default 2) extra specialty-system chakra and their day counter rises.
- **Bio**: shows "Advanced Kekkei Genkai: <name>" (with level if above 1).

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name of the seal | Eternal Mangekyō Sharingan (永遠の万華鏡写輪眼) |
| clanname | Name of the clan in colour | Uchiha |
| reset_uchiha | Uchiha bloodline levels needed to get this | 2 |
| extrauses | Extra chakra uses granted each new day | 2 |
| dk | Dragon kills needed before it is offered at the Vampire Lord | 12 |
| survival | Survival odds: 1 out of this many survive | 12 |
| level2 | Successful sparring sessions needed per level | 12 |
| gyururu | Name of the trainer | Sensatsu no Gyururu |
| locationfive | Village where the training event appears | (location) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hasseal | Seal level (0 = none) | – |
| days | Days with the seal | 0 |
| sparring | Successful sparring sessions toward the next level | 0 |
| todaylevel2 | Level 2 uses today (reset daily, otherwise unused) | 0 |

## Hooks
- `bioinfo` – shows the seal in the player's bio.
- `vampirelord_offering` – adds the transplant offer at the Vampire Lord.
- `fightnav-specialties` – registered but the code is commented out; does nothing.
- `apply-specialties` – registered but the code is commented out (moved into `specialtysystem_kekkei_genkai_uchiha`).
- `newday` – extra chakra, day counter.
- Event hook `forest` – the training event (`modules/susanoo/chance.php`).

## Database & files
- Helpers in `modules/susanoo/`: `chance.php` (event chance), `runevent.php` (forest event), `run.php` (transplant pages).
- No tables of its own.

## Notes
- Needs the Shinobi Legends Vampire Lord (version 1.1 with the `vampirelord_offering` hook and a `lifecost` setting). The repo's `modules/vampirelord.php` is a different module (by genmac, version 1.0) without that hook, so the transplant offer never appears with it. Also needs `circulum_uchiha` and `specialtysystem`.
- The "one out of N survive" number shown to the player is random text; the real odds are 1 in `survival`.
- The `lifeordie` page never checks eligibility itself and trusts that the player got there from the offer.
- The "changing clothes" outcome clears the event but adds no navigation, unlike the bathing one (which calls `forest()`), so the player may be left without links.
- The forest event can raise the seal to level 4 (it runs while the level is below 4); the Uchiha module uses levels 1–4 for its Susanoo forms.
