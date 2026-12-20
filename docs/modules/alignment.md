# Alignment Core

`classic-lotgd/alignment.php` · **Category:** Stat Display · **Version:** 1.82 · **Author:** Chris Vorndran (original script by WebPixie)
**Requires:** None
**Source:** alignment.zip from dragonprime-reborn.ca

## Summary
Gives every player a numeric Good/Neutral/Evil alignment that other modules (and certain kills) raise or lower. It is shown in the stat bar and bio. Many community modules depend on it.

## What it does
- **Display:** stat bar entry (under `shead`) showing Good (≥ `goodalign`), Evil (≤ `evilalign`) or Neutral, optionally with the number. The bio shows the word only.
- **PvP kills** (if `pvp`): an evil player killing a good one becomes more evil by level/2; a good player killing an evil one becomes more good by level/2; otherwise a 50/50 shift either way by level/3.
- **Creature kills** (forest/travel): adds the creature's `al` object pref.
- **New day:** adds the mount's `al` object pref. If `reset` is on, clamps alignment to `min-num`…`max-num` and gives players still at "none" the midpoint.
- **API** for other modules in `modules/alignment/func.php`: `align($val, $user)`, `get_align($user)`, `set_align($val, $user)`. `align()` passes the change through the `align-val-adjust` hook (`modifier`).

## Settings
| Setting | Description | Default |
|---|---|---|
| evilalign | At or below this is Evil | 33 |
| goodalign | At or above this is Good | 66 |
| display-num | Show the number next to the word | Yes |
| reset | Clamp alignment to max/min at new day | No |
| max-num | Maximum alignment | 100 |
| min-num | Minimum alignment | -100 |
| shead | Stat heading it appears under | Vital Info |
| pvp | PvP affects alignment | Yes |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| alignment | Current alignment number | none |

Mount prefs (`prefs-mounts`):

| Preference | Description | Default |
|---|---|---|
| al | Alignment change from owning this mount (each new day) | 0 |

Creature prefs (`prefs-creatures`):

| Preference | Description | Default |
|---|---|---|
| al | Alignment change for slaying this creature | 0 |

## Hooks
- `biostat`: alignment word in the bio.
- `charstats`: stat bar entry.
- `newday`: mount effect and optional clamp.
- `battle-victory`: PvP and creature effects.

## Database & files
No tables. Helper `modules/alignment/func.php` (duplicated in `modules/alignment/alignment/`).

## Notes
- Provides the `align-val-adjust` hook.
- The pref default is the string "none". With `reset` off it is never initialised, so it acts as 0 on PHP 7. On PHP 8, non-numeric string comparisons and arithmetic behave differently and can show wrong results or throw errors. Turning `reset` on avoids this.
- The default thresholds (33/66) suit a 0–100 scale, but the default min/max are −100/100 and the "none" reset gives 0, which counts as Evil.
- Leftover `debug()` calls dump `$options` and `$badguy` for superusers after every forest win.
- There is a typo `"vertxtloc">"..."` (a comparison, not an array entry).
