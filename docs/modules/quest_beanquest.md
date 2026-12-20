# Quest - Search for the Lost Bean

`classic-lotgd/quest_beanquest.php` · **Category:** Quest · **Version:** 1.01 · **Author:** Lonny Luberts (built with Module Builder)
**Requires:** questbasics 1.0 (XChrisX quest pack), cities 1.0, haberdasher 2.5
**Source:** quest_beanquest0.zip from dragonprime-reborn.ca

## Summary
A short beginner quest for the questbasics quest system: find a man's lost bean via Deimos the haberdasher. As written, the event weights are wrong and the quest cannot start or finish (see Notes).

## Resurrection compatibility
**Not started.** Needs the quest system (`questbasics`), which is replaced by [Quest Hall](questhall.md) (`questhall`); a conversion would switch it to Quest Hall.

## What it does
Intended flow (quest stations):
- 0 → 1: a village event where a man asks the player to find his lost bean (only if no other quest is in progress).
- 1 → 2: at the haberdasher, "Ask about the Bean."
- 2 → 3: a forest event where Deimos says he found it.
- 3 → 4: at the haberdasher, "Get the Bean."
- 4 → done: a village event where the player returns the bean; `end_quest()` gives the rewards.
- Eligibility (via questbasics `requirements_met`): 5–10 hero (quest) points, levels 1–2, DK range 0–0, optionally a prior quest; superusers allowed at any time.
- Rewards (paid by questbasics): 1000 experience + 50 per level, 1 gem, 500 gold + 75 per level, 50 quest points.

## Settings
| Setting | Description | Default |
|---|---|---|
| questloc | Where the host module is located | server village name |
| req_min_hw | Required hero points to receive the quest | 5 |
| req_max_hw | Maximum hero points to receive the quest | 10 |
| req_min_dk | Required dragon kills | 0 |
| req_max_dk | Maximum dragon kills | 0 |
| req_min_lev | Minimum level | 1 |
| req_max_lev | Maximum level | 2 |
| req_quest | Quest required before this one | (empty) |
| req_superuser | Superusers can do the quest any time | true |
| reward_exp | Reward experience | 1000 |
| reward_explevel | Additional experience per level | 50 |
| reward_gems | Reward gems | 1 |
| reward_gold | Reward gold | 500 |
| reward_goldlevel | Additional gold per level | 75 |
| reward_quest | Quest points awarded | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| queststarted | Player has accepted the quest | false |
| queststation | Current quest step | 0 |

## Hooks
- `footer-runmodule`: adds the "Ask about the Bean" / "Get the Bean" navs on the haberdasher page at stations 1 and 3.
- Event hooks `village`, `forest`, `travel` via `quest_beanquest_chance()`.

## Database & files
On install deletes and re-inserts this quest's rows in the `quests` table (created by questbasics; the name is not passed through `db_prefix`). Needs `lib/quests.php` from the questbasics pack (`classic-lotgd/lib/quests.php`).

## Notes
- **Broken event chances:** `quest_beanquest_chance()` returns 0 for `village` and `travel`, so the village start and finish events never fire. For eligible players it returns 50–100 for `forest` at every station, but the forest event only does something at station 2, so at other stations it fires as an empty event.
- The village finish event calls `page_header()`/`page_footer()` itself.
- The text says "ban man" (typo), and station −2's description begins with a stray `` `\ `` colour code.
