# Race/Specialty - Reptile

`classic-lotgd/racespecialtyreptile.php` · **Category:** Race Specialities · **Version:** 1.2 · **Author:** CortalUX
**Requires:** None (`cities` optional for the village)
**Source:** Races__racespecialtyreptile.zip from dragonprime-reborn.ca

## Summary
A combined race and specialty: a Reptile race with its own city (Sslyther) and stable, plus a "Reptile Powers" specialty only Reptiles may take, split into magic, melee and ranged sub-schools. It is also written as a template for making other race/specialty pairs (see `racespecialtylion`). The in-combat specialty skills never appear because of a bug (see Notes).

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The module adds a new race and a new specialty, and the new day refuses both. It sets a new race and specialty code; `resurrection_newday_validate()` throws "Invalid bundled identity" for any race other than Human, Elf, Dwarf or Troll, and accepts only DA, MP or TS as a specialty (`lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source).

## What it does
- **Race:** offered to players with at least `dklimit` dragon kills (default 3). Reptiles get +1 forest fight every new day. Home city is the module's own village (`villagename`, default Sslyther); new characters start there.
- **Village:** with `cities` active, travel links ("Safer Travel" from the capital, "More Dangerous Travel" from elsewhere, superuser link), custom village text, clock/calendar lines, renamed navs ("The Modern Horrors", "Ale Soaked Pit", etc.), its own commentary section, and an always-available stable ("The Snake Pit", owner `stableowner`) with fully replaced stable texts. Listed as a stable location.
- **Specialty "Reptile Powers" (code `PR`):** on the specialty screen, Reptiles see "Learning your skills (Reptile Powers)". That page offers seven schools: Lizard Lore, Snake Spells, Amphibious Enchantments (magic); Lizard Blades, Snake Daggers, Amphibious Axes (melee); Lizard Bolts (ranged). Snake Darts and Amphibious Arrows are disabled. The choice is stored in `class`/`subclass`.
- Each school has 3–4 buffs costing 1–6 use points (regeneration, minion attacks scaled by level, enemy freeze with atk/def mod 0, lifetap, damage shield, ×2 attack).
- **Uses per day:** floor(skill/3), plus the core `specialtybonus` if this is the active specialty. Each specialty level gained raises `skill`; every third level gives an extra use. Dragon kills reset `skill` and `uses` to 0.
- **Weapon renaming (`wepchange`):** at new day, a Reptile with this specialty gets "Lizard/Snake/Amphibious/Reptillian" prefixed to weapon and armour names (if under 50 characters).
- **Enforcement:** if a non-Reptile has the `PR` specialty, the next village visit clears it and forces a new day to make them pick another one; `scoundrel` counts how often this happened.
- **Mine:** `minedeathchance`% (default 20) death chance.
- Renaming the village moves players and home-city prefs. Uninstall moves residents to the capital, resets the race and clears the specialty.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Reptile city | Sslyther |
| stableowner | Name of the Reptile city stable owner | Sslippery Ssid |
| minedeathchance | Chance for reptiles to die in the mine | 20 |
| dklimit | Dragon kills needed for the race | 3 |
| wepchange | Will Reptile weapons & armour be renamed? | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Reptile Powers | 0 |
| uses | Uses of Reptile Powers allowed | 0 |
| class | Main class (magic, melee, ranging) | (unset) |
| subclass | Subclass (Lizard 1, Snake 2, Amphibian 3) | 0 |
| newdayset | Hidden: forced specialty-change state | 0 |
| pagereturn | Hidden: page to return to after the forced change | (empty) |
| scoundrel | Times the user had the specialty without the race (view only) | 0 |

## Hooks
- `chooserace`, `setrace` — race option and setup.
- `newday` — extra forest fight, specialty uses, home city.
- `header-newday`, `newday-intercept` — message and redirect for the forced specialty change; weapon renaming.
- `villagetext`, `stabletext`, `stablelocs`, `travel`, `validlocation`, `moderate`, `changesetting` — city, stable and renaming.
- `charstats` — Race line.
- `raceminedeath` — mine death chance.
- `choose-specialty`, `set-specialty`, `specialtynames`, `specialtymodules`, `specialtycolor`, `incrementspecialty`, `fightnav-specialties`, `apply-specialties` — the specialty.
- `dragonkill` — resets skill and uses.

## Database & files
No tables. Updates `accounts` (location, race, specialty) and `module_userprefs` (cities homecity). `modules/racespecialtyreptile/readme.txt` only says to copy the file and activate it.

## Notes
- **Bug:** `fightnav-specialties` checks `$session['user']['race']==$spec` (race compared to "PR"), which is never true, so the specialty skills never show in combat. The whole specialty is unusable until that is changed to compare with `$race`.
- Uses `ereg()` in the weapon renaming (removed in PHP 7; fatal on modern PHP).
- Uninstall selects Reptiles to mail after it has already reset their race, so no mail is ever sent.
- A Reptile without a school chosen (`class` empty) makes `_texts()` loop over an undefined array (PHP warning).
- The set-specialty step trusts the `mc`/`sc` query values; normal navigation limits them to the offered links.
