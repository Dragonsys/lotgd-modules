# Quest - Little Girl

`classic-lotgd/quest_littlegirl.php` · **Category:** Quest · **Version:** 1.0 · **Author:** XChrisX (Christian Rutsch)
**Requires:** questbasics 1.0, cities 1.0, petra 1.0 (also uses the `racehuman` module's `villagename` setting)
**Source:** questpack.zip from the Wayback Machine copy (captured 2007-02-06) of www.lotgd.de/downloads/questpack.zip

## Summary
The example quest of the XChrisX quest pack: a crying elven girl in the human village has lost her favourite toy. Petra the tattoo artist has it, but wants the buds of a rare flower from the forest first. Bringing her the flowers gets the toy, and returning it to the girl pays gold, gems, experience and quest points. It is a good small template for a quest on the [questbasics](questbasics.md) system.

## Resurrection compatibility
**Not started.** Needs `questbasics` first, which is replaced by [Quest Hall](questhall.md) (`questhall`) (a conversion would switch it to Quest Hall), and a rewrite to work with the bundled Villages module, since it relies on the Multiple Cities `cities` module and its village settings.

## What it does
Steps (quest stations; `lib/quests.php` does the bookkeeping):
- **0 → 1:** village event in the human village (the `villagename` setting of `racehuman`, default Romar; weight 50): a crying elven child runs into the player and asks for help finding her toy. It only fires when the player's quest requirements are met and no other quest is in progress. Calls `start_quest()`.
- **1 → 2:** on Petra's own pages a nav "Ask Petra about the missing toy" (added through the `footer-runmodule` hook, only while the player is at station 1). Petra says she needs the buds of the Shadow Rose, found by moonlight in the forest. Calls `advance_quest()`.
- **2 → 3:** forest event (weight 100, only at station 2): the player finds the Shadow Rose and picks the flowers.
- **3 → 4:** nav "Give the flowers to Petra" on Petra's pages (station 3): Petra hands over the toy.
- **4 → done:** village event in the human village (weight 50, at station 4): the girl's parents thank the player and `end_quest()` pays the rewards (the player's final station becomes −1).
- **Eligibility** (checked by `requirements_met()` in `lib/quests.php`): level 1–2, 0 dragon kills, 5–10 hero points (see Notes), no other quest in progress, optionally another completed quest, superusers at any time.
- **Rewards (default):** 1000 experience + 50 per level, 3 gems, 1000 gold + 75 per level, 50 quest points.
- **Install:** deletes and re-inserts this quest's rows in the `quests` table: the title at station 0, the step texts for stations 1–4 and the two ending texts (−1 completed, −2 failed) that the Questbook shows. `questbasics` has to be installed first, because it creates that table.

## Settings
| Setting | Description | Default |
|---|---|---|
| req_min_hw | Required hero points to receive the quest | 5 |
| req_max_hw | Maximum hero points to receive the quest | 10 |
| req_min_dk | Required dragon kills | 0 |
| req_max_dk | Maximum dragon kills | 0 |
| req_min_lev | Minimum level | 1 |
| req_max_lev | Maximum level | 2 |
| req_quest | Is another quest required before starting this quest? | (empty) |
| req_superuser | Superusers can do the quest at any time | true |
| reward_exp | Reward experience | 1000 |
| reward_explevel | Additional experience per level | 50 |
| reward_gems | Reward gems | 3 |
| reward_gold | Reward gold | 1000 |
| reward_goldlevel | Additional gold per level | 75 |
| reward_quest | Quest points the player receives | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| queststarted | Has the player accepted the quest? | false |
| queststation | What point in the quest the player is at (−1 done, −2 failed) | 0 |

## Hooks
- `footer-runmodule`: the two Petra navs at stations 1 and 3 (when the page being shown is the `petra` module).
- Event hooks `village` and `forest`, both through `quest_littlegirl_chance()` and `quest_littlegirl_runevent()`.

## Database & files
Deletes and re-inserts this quest's rows in the unprefixed `quests` table (created by `questbasics`). Needs `lib/quests.php` from the same pack, now at `classic-lotgd/lib/quests.php`. No files of its own.

## Notes
- **Bug (hero points):** the default needs 5–10 hero points, which `requirements_met()` reads from the `wayofthehero` module's `gamescompleted` pref. That module is not in the pack or this repo, so without it ordinary players most likely never meet the minimum; only superusers, or a quest set to 0 hero points, can start it.
- **Bug (undefined variable):** `quest_littlegirl_chance()` only sets `$encounter` when the player is at station 0 or 4 and in the human village (village) or at station 2 (forest); otherwise it returns an undefined variable. Old PHP passed that on as a notice; Resurrection stops on it.
- **Story and places:** the start and finish events happen only in the human village (named by the `racehuman` module, Romar by default), but the quest texts name Romar and Glorfindal as fixed places and call the girl elven. Petra can be in any village, and nothing links her village to the human village. `racehuman` is used for the village name but is not in the Requires list.
- **Bug (nothing calls the failure ending):** station −2 ("failed in the attempt") has a Questbook description but nothing in the module can reach it.
- **Odd page handling:** the station-4 village event calls `page_header()`, `villagenav()` and `page_footer()` from inside the event. The village page has already started by then, so this likely prints a second header (not tested).
- The events are registered with PHP code strings (`require_once(...); return quest_littlegirl_chance("village");`). Resurrection only accepts a plain number as an event chance.
- `quest_littlegirl.php` carries a header: "Copyright 2004 by Christian Rutsch ... Developed und the CCL". The pack's readme asks users to keep it intact and to send new quests to the author by email.
- PHP 8: `$session[user][location]` is an unquoted constant and stops the page with an error.
- The English reward texts come from `lib/quests.php`, which prints them in German; see [questbasics](questbasics.md).
- The pack's German folder (`classic-lotgd/questbasics/german/quest_littlegirl.php`) has the same code with German text.
