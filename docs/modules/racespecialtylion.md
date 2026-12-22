# Race/Specialty - Lion

`classic-lotgd/racespecialtylion.php` · **Category:** Race Specialities · **Version:** 1.2 · **Author:** Peter Corcoran
**Requires:** None (`cities` optional for the village)
**Source:** Races__racespecialtylion.zip from dragonprime-reborn.ca

## Summary
A re-skin of CortalUX's `racespecialtyreptile` template as a Lion race with its own city (Raor) and a "Lion Powers" specialty. The conversion is incomplete: the race name is capitalised inconsistently, so Lion players can never pick the specialty, and much of the text still describes reptiles.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. It adds a new race and a new specialty, and the new day refuses both. The module sets a new race and specialty code, and `resurrection_newday_validate()` throws "Invalid bundled identity" for any race other than Human, Elf, Dwarf or Troll (`lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source). The specialty has to be DA, MP or TS, which the same lines enforce.

## What it does
Identical in structure to `racespecialtyreptile` (see that doc), with these values:
- **Race "Lion"**, offered at `dklimit` dragon kills (default 3); +1 forest fight per new day; own village `villagename` (default Raor) with travel links, commentary section and a stable run by `stableowner` (default Noil Repeek).
- **Specialty "Lion Powers" (code `LN`)** with schools Lion Lore, Lion Spells, Lion Enchantments (magic), Lion Claws, Lion Daggers, Lion Axes (melee), Lion Bolts (ranged). The buff list mirrors the reptile one with fur/roar/purr flavour text (Chameleon Fur, Lion Veils, Roar of Pain, Purring, Shadow Lion, etc.).
- Uses per day floor(skill/3) + specialty bonus; reset on dragon kill; weapon renaming with `wepchange`; forced specialty change for non-Lions holding `LN`.
- **Mine:** `minedeathchance`% (default 20).

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Lion city | Raor |
| stableowner | Name of the Lion city stable owner | Noil Repeek |
| minedeathchance | Chance for lions to die in the mine | 20 |
| dklimit | Dragon kills needed for the race | 3 |
| wepchange | Will Lion weapons & armour be renamed? | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Lion Powers | 0 |
| uses | Uses of Lion Powers allowed | 0 |
| class | Main class (magic, melee, ranging) | (unset) |
| subclass | Subclass (Cub 1, Lion 2, Alpha Lion 3) | 0 |
| newdayset | Hidden: forced specialty-change state | 0 |
| pagereturn | Hidden: page to return to after the forced change | (empty) |
| scoundrel | Times the user had the specialty without the race (view only) | 0 |

## Hooks
Same as `racespecialtyreptile`: `chooserace`, `setrace`, `villagetext`, `stabletext`, `travel`, `charstats`, `validlocation`, `moderate`, `changesetting`, `raceminedeath`, `stablelocs`, `choose-specialty`, `set-specialty`, `fightnav-specialties`, `apply-specialties`, `newday`, `header-newday`, `incrementspecialty`, `specialtynames`, `specialtymodules`, `specialtycolor`, `dragonkill`, `newday-intercept`.

## Database & files
No tables. Updates `accounts` (location, race, specialty) and `module_userprefs` (cities homecity).

## Notes
- **Race name mismatch:** players are set to race `Lion`, but `choose-specialty`, the buff list (`_texts`) and uninstall test for `lion` (lowercase). Lions never get the specialty option, and uninstall does not reset Lion players' race.
- Inherits the reptile bugs: `fightnav-specialties` compares race to the specialty code (never true), `ereg()` (removed in PHP 7), uninstall mail never sent.
- Village text, stable name ("The Snake Pit") and stable dialogue are still the reptile ones, and weapon renaming uses the reptile names (Lizard/Snake/Amphibious/Reptillian).
- Installing it alongside `racespecialtyreptile` gives two cities with the same description.
