# Job Center

`classic-lotgd/jobcenter.php` · **Category:** Village · **Version:** 1.0 · **Author:** Eth
**Requires:** None
**Source:** jobcenter.zip from dragonprime-reborn.ca

## Summary
A village job board run by "Harold": players take a job to kill a specific forest monster or find an item in the forest, then return for a gold reward. Jobs expire at the next new day.

## What it does
- The job center (name from `name`) appears in the fight section of the village set by `loc`, for players with at least `dkreq` dragon kills.
- With no job, the player chooses:
  - **Slay a Monster** – a random forest creature of the player's level (one third of the time possibly ±1 level) is chosen. Killing that exact creature (by creature ID) in battle completes the job; being killed by it cancels the job. Reward: rand(`mingoldmon`, `maxgoldmon`) × level.
  - **Find an Item** – a random joke item. While the job is active a forest event with `chance`% weight "finds" it. Reward: rand(`mingolditem`, `maxgolditem`) × level.
- With an unfinished job: see what is sought, or quit. With a finished job: visiting pays the gold and increases `jobsdone`.
- "Top Employees" shows the top 10 by jobs done.
- New day: any active job is cancelled with a dispatch message. On dragon kill a message says the job is forgotten.
- Calls a `jobcenter` module hook on the main page so other modules can add to it.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name of job center | Ye Olde Job Center |
| dkreq | DKs required to access | 0 |
| loc | Where the Job Center appears | game's village name |
| chance | Chance of finding item in forest (0–100) | 50 |
| mingoldmon | Minimum gold for monster job | 50 |
| maxgoldmon | Maximum gold for monster job | 200 |
| mingolditem | Minimum gold for item job | 50 |
| maxgolditem | Maximum gold for item job | 100 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| havequest | Have a job? | 0 |
| questtype | Type of job (0 None, 1 Monster, 2 Item) | (none) |
| questdone | Finished job? | 0 |
| itemname | Name of item being sought | (empty) |
| monsterid | ID of monster | 0 |
| monstername | Name of monster | (empty) |
| monsterpart | Part of monster | (empty) |
| monsterlevel | Level of monster for job | 0 |
| goldreward | Gold reward | 0 |
| jobsdone | Jobs done | 0 |

## Hooks
- `village` – nav to the job center.
- `battle-victory` / `battle-defeat` – completes or cancels a monster job.
- `newday` – cancels active jobs.
- `dragonkill` – message only.
- `changesetting` – follows a village rename.
- Event hook `forest` – item find, only while an item job is active.

## Database & files
Reads `creatures` (forest creatures) and `module_userprefs`/`accounts` for the top-ten list.

## Notes
- **Bug/exploit:** the new-day cancel clears `havequest` but not `questdone`. A player who finished a job but did not collect before the new day will be paid immediately on taking the next job, without doing it.
- `case forest:` uses a bare constant, which is a fatal error on PHP 8 (works with a notice on PHP 7).
- At level 1 a "-1 level" roll, or at level 15 a "+1" roll, may find no creature, giving a job with an empty monster that cannot be completed.
- The forest item event does not check `questdone`, so it can fire again after the item is found (harmless).
- The intro text hard-codes "Bluespring's".
