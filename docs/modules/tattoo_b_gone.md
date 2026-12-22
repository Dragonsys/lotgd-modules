# Tattoo Removal

`classic-lotgd/tattoo_b_gone.php` · **Category:** Forest · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** petra 1.31 (Shannon Brown, part of the core package)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Lets players pay gems at the healer to have one of their Petra tattoos removed, at the cost of some charm and a healing period before the next removal. This copy is the Shinobi Legends version (the healer is "Sakura").

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one. It builds on the tattoos from Petra's parlour, and Petra is not planned either.

## What it does
- At the healer's hut (via the `potion` hook), players who have at least one tattoo and no healing scar see "Tattoo Removal" under Special Services.
- The removal page lists each tattoo as "Remove <tattoo> Tattoo". Removing costs `gem-cost` gems (default 5) and `charm-cost` charm (default 3). Without enough gems Sakura hits the player with a bat (no other effect).
- After a removal the tattoo is deleted from Petra's list, the tattoo count drops by 1, and the player must wait `time` days (default 10; 0 disables the wait) before removing another. The counter goes down by one each new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| gem-cost | Gems to remove a tattoo | 5 |
| charm-cost | Charm points lost when removing a tattoo | 3 |
| time | Days the scar takes to heal (0 = no wait) | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| days | Days left until the scar heals | 0 |

## Hooks
- `potion` – adds the Tattoo Removal link at the healer.
- `newday` – counts the scar timer down.

## Database & files
Reads and writes Petra's `tatname` and `tatnumber` prefs. No files.

## Notes
- The repo already has a different `modules/petra.php` (version 1.31); this module expects the Shinobi Legends `petra.php`. In the repo's Petra, `tatname` maps tattoo keys to their worth (a number or "hidden" for set parts), so with it the removal text shows that value instead of the tattoo name, and `tatnumber` is reduced by 1 regardless of the tattoo's actual worth.
- Charm can go below 0.
- The tattoo key comes from the link (`tat`), so forced navigation limits it to offered tattoos; the remove step re-checks gems but not the scar timer.
- Category says "Forest" although it lives at the healer.
