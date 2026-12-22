# Blood Donations

`classic-lotgd/blooddonations.php` · **Category:** Village · **Version:** 1.0.0 · **Author:** MarcTheSlayer
**Requires:** None
**Source:** blooddonations_v1.0.0.zip from dragonprime-reborn.ca

## Summary
A village blood bank: non-vampires donate blood once a day for a defence buff; players of the Vampire race drink donated blood for an attack buff. Includes Hall of Fame lists.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

**Works on Resurrection v1.1.0, with one part lost.** Vampire "drink blood" side cannot be used: a Vampire race cannot exist. Details: Drink Blood requires race `Vampire`; `lib/newday_daily.php:96-97` refuses any race but Human/Elf/Dwarf/Troll. Blood donation for the defence buff and HoF lists still work. (Core file paths are in the Resurrection v1.1.0 source.)

## What it does
- **Village nav** (market section): the bank name (default "Ye Blood Bank") in `bankloc`. Shows the pints in stock.
- **Give Blood** (non-vampires, once per day): lose 10% of current HP, +1 pint in the bank, "Selfless Giving" buff (defence ×1.2, 20 rounds; +10 rounds if the buff is already active).
- **Drink Blood** (race "Vampire", once per day, needs stock): +10% HP, −1 pint, "Blood Boost" buff (attack ×1.2, 20 rounds; +10 if already active).
- **Hall of Fame** ("Warrior Rankings"): Blood Donators and Blood Drinkers lists.
- When the bank has fewer than 10 pints, a news line at each server new day says it is running short.
- Follows village renames.

## Settings
| Setting | Description | Default |
|---|---|---|
| bankname | Name of the blood bank | Ye Blood Bank |
| bankloc | Village of the blood bank | game's main village name |
| pintstotal | Pints in the bank | 0 |
| perpage | HoF names per page | 25 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| gavetoday | Given blood today | |
| gavetotal | Total pints donated | |
| dranktoday | Drank blood today | |
| dranktotal | Total pints drunk | |

## Hooks
- `changesetting`: follows village renames.
- `newday`: clears daily flags.
- `newday-runonce`: low-stock news.
- `village`: nav.
- `footer-hof`: HoF navs.

## Database & files
Reads `module_userprefs` and `accounts` for the HoF.

## Notes
- `dranktotal` is never incremented, so the Blood Drinkers list is always empty.
- HoF page links drop the `sop` parameter (always show donators) and the loop is bounded by the rows on the current page, so paging does not work.
- The race check is the literal string `Vampire`.
