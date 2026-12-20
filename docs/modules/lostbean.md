# Quest - The Lost Bean

`enhanced/lostbean/lostbean.php` · **Category:** Quest · **Version:** 1.0.0 · **Author:** Eric Baugh
**Requires:** Legend of the Green Dragon Resurrection Enhanced (the banner picture needs 1.8.0 or later; older versions ignore it), and `questhall` 1.1.0

> **New for Resurrection Enhanced.** The Lost Bean is a clean-room rewrite of the quest pack's `quest_beanquest` module. I wrote it from a description of what that module does, without using its code or text. It lives in [enhanced/lostbean/](../../enhanced/lostbean/README.md), is tested and listed like a converted module, and installs only from the compatible module list.

## Summary
A short beginner quest on [Quest Hall](questhall.md): a bean farmer has lost the last bean of his seed. The player asks the pedlar in the village, finds the bean in a squirrel's hoard in the forest and returns it to the farmer, for experience, gold, a gem and quest points. Unlike the old quest, it needs only Quest Hall: no haberdasher and no Multiple Cities.

## What it does
- **The offer:** a village event, only for a player who may start the quest and only in the quest's village (any village when the `village` setting is empty). "Offer to help" starts the quest at step 1; "Walk on" changes nothing and the event can come again.
- **Step 1, the pedlar:** a "Look for the pedlar" link under "Quests" in the village. The pedlar never took the bean, but a squirrel ran off toward the forest with it. The quest moves to step 2.
- **Step 2, the hoard:** a forest event that only comes at step 2. "Take the bean" moves the quest to step 3; "Leave it" changes nothing and the event can come again. Taking the bean may get the player bitten (`bitechance`, 20 percent by default) for up to 5 percent of their maximum hit points, never below 1 hit point.
- **Step 3, the return:** a "Return the bean to the farmer" link under "Quests" in the village completes the quest, which gives the rewards. A reloaded page pays nothing.
- **Server checks:** every handler checks the step again on the server; the pedlar only at step 1, the bean only at step 2 and the return only at step 3. The steps are set by number, so a page loaded twice does no harm.
- **Step texts:** the Quest Hall shows "Find the pedlar in the village...", "Search the forest for the squirrel's hoard." and "Bring the bean back to the farmer..." through its `questhall-steptext` hook.
- **Event chances:** Resurrection takes only a plain number as an event chance, so both events are registered with 100 and the module's `collect-events` hook gives them the chance of the `startchance` and `findchance` settings, or 0 when the step or the village does not fit.

## Settings
| Setting | Description | Default |
|---|---|---|
| village | Village where the farmer and the pedlar are (empty for any village) | empty |
| startchance | Chance of the village event that offers the quest (0 to 100) | 25 |
| findchance | Chance of the forest event that finds the bean (0 to 100) | 40 |
| bitechance | Percent chance that the squirrel bites (0 to 100) | 20 |
| req_min_lev | Minimum level | 1 |
| req_max_lev | Maximum level (0 for none) | 3 |
| req_min_dk | Minimum dragon kills | 0 |
| req_max_dk | Maximum dragon kills (0 for none) | 0 |
| req_quest | Quest that must be finished first (module name) | empty |
| req_superuser | Superusers may always start it | on |
| reward_exp | Experience | 100 |
| reward_explevel | More experience for each level | 25 |
| reward_gold | Gold | 100 |
| reward_goldlevel | More gold for each level | 50 |
| reward_gems | Gems | 1 |
| reward_quest | Quest points | 3 |

## Player preferences
| Preference | Description |
|---|---|
| queststep | Step of the quest, kept by the Quest Hall (view only) |

## Hooks
Used: `village`, `questhall-steptext`, `scene`, `collect-events`, and the event hooks `village` and `forest`.

## Database & files
- No tables.
- `modules/lostbean.php` and the banner `assets/lostbean/scene.webp`.

## Replaces
- [Quest - Search for the Lost Bean](quest_beanquest.md) (`quest_beanquest`) by Lonny Luberts, a beginner quest written for the XChrisX quest pack, which needed `questbasics`, `cities` and `haberdasher`.

## Credits
The Lost Bean is a clean-room rewrite. Its idea, a beginner quest to find a man's lost bean, comes from `quest_beanquest` by Lonny Luberts. No code or text from it is used. The original module is described on its own page, [Quest - Search for the Lost Bean](quest_beanquest.md).
