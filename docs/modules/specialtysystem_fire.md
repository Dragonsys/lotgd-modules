# Specialty System - Fire

`classic-lotgd/specialtysystem_fire.php` · **Category:** Specialty System · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** specialtysystem 1.0 (Specialty System by Oliver Brendel)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
An add-on specialty ("Katon Ninjutsu", fire) for the Shinobi Legends specialty system. It adds a set of fire attack jutsu to the fight menu, paid for from the player's daily chakra pool.

## Resurrection compatibility
**Not planned for conversion.** This fire skill tree belongs to the Shinobi Legends specialty system, which stays unconverted.

## What it does
- Registers itself with the specialty system as **Katon Ninjutsu** (colour `` `$ ``, "Flames of destruction!"). It can be chosen as the starting specialty only by players with at least 6 dragon kills and intelligence, strength and dexterity of 12 or more.
- In combat it adds a "Katon Ninjutsu (Fire)" block to the specialty navs. Usable chakra for this specialty is the smaller of the player's remaining chakra and their skill points in Fire. Skills unlock as usable chakra rises:

| Jutsu | Cost | Effect |
|---|---|---|
| Gōkakyū no Jutsu | 1 | 1 round, area hit for 15–20 |
| Hōsenka no Jutsu | 3 | 5 rounds, level/3+1 hits of level to level+5 |
| Ryūka no Jutsu | 6 | 1 round, area hit for 15–40 + DK |
| Haisekishō | 10 | 5 rounds, 5 area hits of 10–20 + DK each |
| Karyū Endan | 15 | 1 round, area hit for 90–150 + DK |
| Karyūdan | 18 | 1 round, 3 area hits of 90–120 + DK |
| Gamayu Endan | 11 | 10 rounds, 3 area hits of 7+DK to 5+3×level+DK; only if the player's mount is id 3 (Gamabunta) |

  (DK = the player's dragon kills.)
- Using a skill adds its cost to the player's spent chakra (`uses` pref of `specialtysystem`), which resets each new day.

## Settings
None.

## Player preferences
None (chakra and skill points are stored in the `specialtysystem` module's prefs).

## Hooks
- `specialtysystem-register` – adds this specialty's record (name, colour, descriptions, DK minimum 6, stat requirements) to the registration list.

The core module also calls `specialtysystem_fire_fightnav()` (builds the skill list) and `specialtysystem_fire_apply()` (applies the buff) directly.

## Database & files
Uses the core's `specialtysystem` table; uninstall deletes this module's row from it. No files of its own.

## Notes
- Part of Oliver Brendel's Shinobi Legends specialty system; needs `specialtysystem` (and its helper folder `modules/specialtysystem/`). Installing does not register the specialty: a megauser must click **Refresh Specialty System Add-Ons** in the grotto (Mechanics) afterwards.
- The Gamayu Endan skill assumes mount id 3 is Gamabunta, as on Shinobi Legends.
- "Karyū Endan" applies buff key `fire6` and "Karyūdan" applies `fire7`, and both use the display name "Katon - Karyū Endan"; cosmetic only.
- The registration uses the key `dragonkill-active` (hyphen) while the core reads `dragonkill_active`; harmless since the value is 0.
- The cost charged comes from the `cost` value in the fight link, and the apply step does not check the available chakra again. It counts on the menu offering only affordable skills.
