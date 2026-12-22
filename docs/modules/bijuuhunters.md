# Bijuu Hunters

`classic-lotgd/bijuuhunters.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** ShinobiIceSlayer
**Requires:** None declared (uses the core-module `dag` bounty table and Shinobi Legends' `erosennin`)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Naruto-themed forest event where the Akatsuki pair Kakuzu and Hidan hunt players who have a tailed-beast (Bijuu) mount or a large bounty. Losing as a Bijuu holder seals the mount's power for several days.

## Resurrection compatibility
**Not planned for conversion.** Naruto or Bleach content for a system that is not converted or not planned.

## What it does
- Forest event, chance 100. While the player's Bijuu is sealed it only shows a harmless "old men playing chess" scene.
- The pair argue; the player can **State your opinion**, **Attack them** or **Run**.
  - Players whose mount is flagged as a Bijuu, or whose open bounties total at least `minbounty` (default 500), are forced into the fight whatever they pick.
  - Others can slip away.
- **Fight:** Kakuzu has 1.5× the player's max HP, attack and defence (more above level 9, less below level 4). Hidan has effectively infinite HP (INT_MAX, hidden) and falls apart when Kakuzu dies.
- **Win:** experience + min(DKs × 1000, 10% of current experience), news line.
- **Lose with a Bijuu:** the mount buff is removed and the mount is sealed for `seallength` days (default 10); the player survives with 1 HP.
- **Lose with a bounty:** all open bounties on the player are marked collected with no winner; news line.
- **Lose otherwise:** news line.
- While sealed, each new day removes the mount buff and the mount's extra forest fights, and counts down; feeding the mount in the stables is blocked. Selling the mount clears the seal.
- **Ero-Sennin:** through Shinobi Legends' `erosennin` module (`erosennin_favours` hook), players with more than `erofavours` favours (default 10) can pay that many to remove the seal.
- Admins mark mounts as Bijuu in the mount editor.

## Settings
| Setting | Description | Default |
|---|---|---|
| minbounty | Minimum bounty for the hunters to attack | 500 |
| seallength | Days the Bijuu is sealed | 10 |
| erofavours | Ero-Sennin favours needed to remove the seal | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| sealeddays | Days left on the Bijuu seal | 0 |

Mount preferences (`prefs-mounts`):

| Preference | Description | Default |
|---|---|---|
| bijuu | Is this mount a Bijuu | 0 |

## Hooks
- Event hook `forest` – chance 100.
- `mountfeatures` – shows the Bijuu flag in mount features.
- `soldmount` – clears the seal.
- `footer-stables` – blocks feeding while sealed.
- `newday` – applies and counts down the seal.
- `erosennin_favours` – offers seal removal at Ero-Sennin.

## Database & files
- Reads and updates the `bounty` table from the `dag` (Dag Durnick) module.

## Notes
- The `erosennin_favours` hook and the `erosennin` pref `favour` come from the Shinobi Legends `erosennin` module; the repo's `modules/erosennin.php` does not fire that hook, so seal removal is unavailable with it.
- Non-Bijuu defeats leave the player at 0 HP without setting `alive` to false, then link to the shades (which redirects living players to the village).
- Bounties collected on defeat are paid to nobody (winner 0).
- The bounty value from the database and `$favour` from the URL go into SQL/prefs unescaped; they come from the game itself and the links it offers.
