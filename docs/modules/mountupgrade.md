# Mount Upgrade

`classic-lotgd/mountupgrade.php` · **Category:** Mounts · **Version:** 1.2 · **Author:** Red Yates
**Requires:** None (cooperates with `prizemount`)

## Summary
Lets a mount turn into another mount (or disappear) once the player has met configured requirements: dragon kills, levels, game days and forest fights while owning it.

## What it does
For each mount the admin can set a target mount (`upgradeto`) or "upgrade to nothing" (`lose`), plus required DKs, levels, days and forest fights. While the player owns that mount, progress is counted:
- **Days:** +1 each new day.
- **DKs:** +1 on each dragon kill; levels also +1 on dragon kill.
- **Levels:** +1 for each training (master) victory.
- **Forest fights:** +1 for each forest or travel battle, won or lost.

At the start of the next new day after all requirements are met, the mount is swapped (or removed, along with its buff), progress resets, the mount's `upgradetext` is shown and the new mount's buff is applied. Buying or selling a mount resets progress.

`prizemount` support: when the player receives a prize mount, progress on their own mount is saved; when the prize mount is taken away, saved progress is restored.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| upgrade | Mount is ready to upgrade | 0 |
| upgradetext | Text to output when upgrading | (blank) |
| metdks | Dragon kills earned towards upgrade | 0 |
| metlevels | Levels earned towards upgrade | 0 |
| metdays | Days earned towards upgrade | 0 |
| metffs | Forest fights earned towards upgrade | 0 |
| prizemount | Id of mount for saved stats | 0 |
| savedks / savelevels / savedays / saveffs | Progress saved while a prize mount is held | 0 |

**prefs-mounts** (per mount):

| Preference | Description | Default |
|---|---|---|
| upgradeto | Mount to which this one upgrades (dropdown of mounts) | (none) |
| lose | Upgrade to nothing (overrides upgradeto) | 0 |
| upgradetext | Text to output when upgrading | Your mount has been upgraded! |
| reqdks | Required DKs | 0 |
| reqlevels | Required levels | 0 |
| reqdays | Required days | 0 |
| reqffs | Required forest fights | 0 |

## Hooks
- `pre-newday` — performs the upgrade when requirements are met.
- `newday` — shows the upgrade text, applies the new buff, counts a day.
- `dragonkill` — counts DKs and levels.
- `battle-victory` — counts forest/travel fights and training wins (once per request).
- `battle-defeat` — counts forest/travel fights (once per request).
- `showformextensions` — registers the `mount` form field type (a mount dropdown).
- `boughtmount`, `soldmount` — reset progress.
- `gainprizemount`, `loseprizemount` — save/restore progress around a prize mount.

## Database & files
None. Reads the `mounts` table.

## Notes
- Bug: the upgrade check compares forest fights to the DK requirement (`$metffs >= $reqdks`) instead of `reqffs`, so the forest-fight requirement is effectively ignored (and DK count is required of forest fights).
- In `gainprizemount` it reads `mountid` as a *pref* of `prizemount`, but `prizemount` stores it as a *setting*, so that lookup is always empty. The `$prizemounts` chain built at the top of `dohook` is never used.
- `static $runonce` is declared twice in the same function (shared between victory and defeat); PHP 8.3+ rejects duplicate static declarations.
- A mount upgrading to itself or in a loop is not guarded against.
