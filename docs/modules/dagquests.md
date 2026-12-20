# Dags Quests

`classic-lotgd/dagquests.php` · **Category:** Quest · **Version:** 1.1 · **Author:** Sneakabout
**Requires:** None (uses the `dagnav` hook provided by the `dag` module)

## Summary
Framework module for Dag Durnick's quest line. It adds an "Ask About Special Bounties" option at Dag's table and tracks a reputation score with Dag. It does nothing by itself; quests come from modules such as `dagbandits`, `dagmanticore` and `dagminotaur`.

## What it does
- At Dag Durnick's table in the inn (from the `dag` module), adds "Ask About Special Bounties" under "Bounties".
- Choosing it raises the custom hook `dagquests` with `questoffer=0`. Each quest module can pay out a pending reward or offer its quest and set `questoffer=1` so later modules stay quiet. If nothing is offered, Dag points you to the forest.
- Keeps two reputation counters that quest modules change through `dagquests_alterrep($amount)` (per-DK rep) and `dagquests_alterpermrep($amount)` (permanent rep).
- Per-DK reputation (`dkrep`) is reset to 0 at each dragon kill.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| dkrep | How much the player has done for Dag this DK | 0 |
| permrep | A more permanent measure of reputation | 0 |

## Hooks
- `dagnav` — adds the "Ask About Special Bounties" nav at Dag's table.
- `dragonkilltext` — resets `dkrep` to 0.
- Raises the custom hook `dagquests` (args: `questoffer`).

## Database & files
None.

## Notes
- Without the `dag` module active, the `dagnav` hook is never fired, so the quest entry point does not appear.
- Both rep functions turn an amount of 0 into 1. Large blocks of scaling maths in both are commented out.
- `dagquests_alterpermrep` is not called by any module in this repo, so `permrep` is never changed.
- The prefs array has no `,title` header row.
