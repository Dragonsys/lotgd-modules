# Maiko's Pan

`improbable-island/modules/maikopan.php` · **Category:** Quests · **Version:** 2010-12-17 · **Author:** Dan Hall
**Requires:** None declared (needs watcher_quests, pub_kittania, meatschool)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A short story quest in Kittania about Maiko's stolen frying pan. It is pure narrative: a few pages of text, ending with a congratulatory system mail and a free new day. It depends on Improbable Island's Watcher quest line, the Kittania pub and Maiko's cookery school (meatschool), so it only makes sense on Improbable Island.

## What it does
- **Trigger**: in the village of Kittania, once the player has reached watcher_quests `plotpoint3a` and has not started this quest, the village text mentions a commotion and a nav "Maiko's Cookery Academy" replaces the normal meatschool nav.
- **Step 1**: Maiko is furious that her pan is missing; sets `plotpoint1`. While the quest is open the normal cookery school nav stays blocked.
- **Step 2**: the next time the player enters the Kittania pub (`pub_kittania` hook) they are redirected into the story: they spot Akira with grease on his hands.
- **Steps 3–7**: story pages at Sheila's Shack, Squat Hole and the road home.
- **Step 8**: the player gets a system mail (sender account id 3517 hard-coded) with tongue-in-cheek "audience feedback", `plotpoint2` is set and the player is redirected to `newday.php`, receiving a new game day.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| plotpoint1 | Player triggered the first plot point and was sent on the mission | 0 |
| plotpoint2 | Player completed this quest | 0 |

## Hooks
- `village` – quest trigger in Kittania and blocking the meatschool nav.
- `pub_kittania` – redirect into step 2 (raised by the pub_kittania module).

## Database & files
None.

## Notes
- Needs watcher_quests (`plotpoint3a` pref), pub_kittania (hook) and meatschool (nav it blocks). Town name Kittania is hard-coded.
- The reward is a full extra new day (redirect to `newday.php`), which is generous for a pure text quest.
- The system mail sender id 3517 is specific to the original Improbable Island database.
- The village hook calls `addnav($args['fightnav'])` without first setting its translation schema.
