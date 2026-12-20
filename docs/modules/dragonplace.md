# Dragon Place

`classic-lotgd/dragonplace.php` · **Category:** Forest · **Version:** 1.32 · **Author:** CortalUX
**Requires:** cities 1.0

## Summary
Makes the Green Dragon live in a different forest each day (per player), so level 15 players have to find the right village's forest. Optional extras: small rewards in empty caves, a search limit, an easier second cave for low-DK players, and paid scrying at the gypsy.

## Resurrection compatibility
**Not planned for conversion.** Only matters with Cities (`cities`), which is not planned because the Villages module replaces it.

## What it does
- **Forest:** hides the core "Seek out the Green Dragon" nav and adds its own for players at level 15 or above, as long as they have searches left (`maxsearch`, 0 = unlimited). If the dragon has no location yet (still the capital), one is chosen.
- **Approaching the cave:** same cave description as the core, with "Enter the cave" or "Run away like a baby" (to the inn). If `sdrag` is on, this counts as seeing the dragon and uses one search.
- **Entering:** if the player is in the forest of the dragon's village (`dragonloc` or `dragonloc2`), they are sent to the real dragon fight. Otherwise the cave is empty; roll 1-4 for an optional effect: `gold` gold, `gems` gems, lose `hp` hit points (minimum 1 left), or nothing. With unlimited searches each effect can only happen once per DK; with a search limit they can repeat. The player then returns to that forest (or village nav if it isn't a forest location).
- **Location choice:** a random village from the `validforestloc` hook. If `dkmin` is set and the player has fewer DKs than it, a second, different cave location is also chosen.
- **New day** (level 15 only): searches reset; the dragon moves with `chance` percent probability (not on resurrection unless `mvres`). The `reset` pref forces a move.
- **Dragon kill:** clears reward flags and searches and picks a new location.
- **Gypsy (scrying):** if `scrygems` > 0 and the player is level 15+, the gypsy tent offers "Search" at the dragon's eye for that many gems. It shows one random village (never the same one twice in a row) and says whether the dragon is there.

## Settings
| Setting | Description | Default |
|---|---|---|
| chance | Chance of dragon moving to a new cave on new day (0 = only moves once slain) | 100 |
| mvres | Can the dragon move on a resurrection new day? | No |
| dkmin | At what DK does the dragon become rarer? (0 for always rare) | 0 |
| sdrag | Does finding an empty cave count for seeing the dragon? | No |
| idrag | Does running to the inn count as seeing the dragon? | Yes |
| maxsearch | Max dragon searches per day (0-10, 0 = unlimited) | 1 |
| gold | Gold a player can find in an empty cave | 0 |
| gems | Gems a player can find in an empty cave | 0 |
| hp | Hitpoints a player can lose in an empty cave | 0 |
| scrygems | Cost in gems to scry for the dragon (0 disables) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| dragonloc | Where is the Dragon currently? | capital village name |
| dragonloc2 | (for lower DKs) Where else is the Dragon currently? | capital village name |
| gold | Has the player found gold in a cave already? | No |
| gems | Has the player found gems in a cave already? | No |
| hp | Has the player lost hitpoints in a cave already? | No |
| search | How many times has the user searched today? | 0 |
| reset | Force a reset of the dragon locations | Yes |

An undeclared pref `lastscry` stores the last village scried.

## Hooks
- `forest` — replaces the dragon nav.
- `newday` — resets searches and maybe moves the dragon.
- `dragonkill` — resets flags and picks a new location.
- `gypsy` — adds the scrying option.
- Calls `validforestloc` to get the list of forest villages.

## Database & files
None.

## Notes
- The `footer-inn` case (which makes fleeing to the inn count as a search when `idrag` is on) is never registered in install, so `idrag` has no effect.
- Scrying loops forever if only one valid forest location exists and it was the last one scried.
- With the default `maxsearch` 1 and `sdrag` off, searches are never counted here, so the limit does not bite unless `sdrag` is turned on.
- The `scry` case calls `page_header` twice and has no `break` (it relies on `page_footer` ending the request).
