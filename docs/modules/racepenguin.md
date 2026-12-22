# Race - Penguin based on Race - Storm Giant by Chris Vorndran

`classic-lotgd/racepenguin.php` · **Category:** Races · **Version:** 1.0 · **Author:** Qwyxzl
**Requires:** icetown 1.0 (core download); `cities` for travel/home city; `icecaravan` optional
**Source:** Races__racepenguin.zip from dragonprime-reborn.ca

## Summary
A cute Penguin race living in the `icetown` village, plus a premium "Emperor Penguin" variant bought in the Hunter's Lodge for donation points. Penguins carry a permanent "cold" aura that damages enemies each round; Emperors also get an extra forest fight and a free belly-slide to Ice Town.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. `racepenguin` is a new playable race, and Resurrection refuses to start a new day for anyone who has chosen it. The module sets `accounts.race` via `chooserace`/`setrace` to a race outside the bundled set, and `resurrection_newday_validate()` throws "Invalid bundled identity" at `lib/newday_daily.php:96-97` (Resurrection v1.1.0 source) unless the race is Human, Elf, Dwarf or Troll.

## What it does
- **Race choice (Penguin):** offered once the player has `mindk` dragon kills (default 1). +2 charm when chosen.
- **Emperor Penguin:** the Lodge shows "Waddle like an Emperor Penguin (`cost` points)" (default 100) to players with enough DKs who have not bought it. Confirming spends the points, sets race "Emperor Penguin" immediately and sets the home city. Afterwards the race page also offers Emperor Penguin (+4 charm when chosen).
- **Home city:** Ice Town if `cities` and `icetown` are active and Ice Town allows travel (or `icecaravan` is active); otherwise the capital. Brand-new characters are moved there.
- **New day:** permanent "Brrr it's cold!" buff: one area-damage "minion" hits enemies each round for 0 to floor(level/3)+3. Emperors also get +1 forest fight.
- **PvP:** attacking a Penguin/Emperor gives the attacker a cold-damage debuff (up to 3 per round); same-race fights cancel the aura; an Emperor defender gets `+1 + floor((level+1)/4)` defense. The buffs are restored after PvP wins/losses.
- **Ice Town:** for Penguins located there (when it is not the capital) the Lodge, weapons, armor, clan, PvP, forest, gardens, gypsy and bank navs are unblocked. Custom "newest resident" text.
- **Belly slide:** on the travel page an Emperor outside Ice Town gets "Slide to <Ice Town>", which moves them there without using a travel.
- **Mine:** `minedeathchance`% (default 50), with a custom escape message.
- **Lodge points list:** describes the Emperor option.
- Uninstall resets both races to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance to die in the mine | 50 |
| mindk | Dragon kills needed before Penguins are available | 1 |
| cost | Cost of Emperor Penguin in Lodge points | 100 |

## Player preferences
None declared (see Notes). Used internally:

| Preference | Description | Default |
|---|---|---|
| bought | Player purchased the Emperor Penguin option | 0 |
| chose | Player chose Emperor Penguin | 0 |

## Hooks
- `chooserace`, `setrace` — selection, charm, home city.
- `newday` — cold aura buff, Emperor extra turn.
- `lodge`, `pointsdesc` — Emperor purchase.
- `pvpadjust`, `pvpwin`, `pvploss` — PvP aura handling.
- `villagetext`, `footer-village`, `validforestloc` — Ice Town integration.
- `pre-travel` — belly slide.
- `raceminedeath`, `racenames`.
- `changesetting` — follow a rename of `icetown`'s village.

## Database & files
No tables of its own; updates `accounts`, `companions` and `module_userprefs` on rename.

## Notes
- Prefs are declared under `"pref"` instead of `"prefs"`, so they are not shown in the user editor (they still work).
- `racepenguin_can_travel()`, called on every hook, sets `icecaravan`'s global `canvisit` setting and gives the current player a free `hasticket` pref whenever `icecaravan` is active — a side effect on another module.
- The rename hook's `companions` UPDATE is missing a closing quote (and uses a `location` column), so it fails.
- The attacker debuff reads an undefined `$args`, so its max damage is always 3.
- An `adjuststats` handler exists but is not registered.
- The `emp=yes` URL flag (read on every hook) is what marks a player as choosing Emperor; it only appears on the race-page link for buyers.
- `villagetext` sets the `newest` schema to `module-icetown` on every village, not just Ice Town.
