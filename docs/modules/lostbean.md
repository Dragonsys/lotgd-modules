# Quest - The Lost Bean

`enhanced/lostbean/lostbean.php` · **Category:** Quest · **Version:** 1.0.2 · **Author:** Eric Baugh
**Requires:** Legend of the Green Dragon Resurrection Enhanced 1.8.0 or later, and `questhall` 1.2.0

> **New for Resurrection Enhanced.** The Lost Bean is a clean-room rewrite of the quest pack's `quest_beanquest` module. I wrote it from a description of what that module does, without using its code or text. It lives in [enhanced/lostbean/](../../enhanced/lostbean/README.md), is tested and listed like a converted module, and installs only from the compatible module list.

## Summary
A short beginner quest on [Quest Hall](questhall.md): a bean farmer has lost the last bean of his seed. The player asks the peddler in the Quest Hall, finds the bean in a squirrel's hoard in the forest and returns it to the farmer, for experience, gold, a gem and quest points. Unlike the old quest, it needs only Quest Hall: no haberdasher and no Multiple Cities.

## What it does
- **No village menu:** the quest adds no link to the village menu. It is taken and played in the Quest Hall (it needs Quest Hall 1.2.0).
- **The offer, two ways in:** the Quest Hall's quest board lists "The Lost Bean" with an Accept button, and a village event (the farmer stops the player) offers it too. Both only for a player who may start the quest and only in the quest's village (any village when the `village` setting is empty); both show the same farmer's request and thanks. "Offer to help" (event) or Accept (board) starts the quest at step 1; "Walk on" changes nothing and the event can come again.
- **Step 1, the peddler:** the Quest Hall shows the button "Look for the peddler" under the quest. The peddler never took the bean, but a squirrel ran off toward the forest with it. The quest moves to step 2 (quest log: "Learned that a squirrel took the bean").
- **Step 2, the hoard:** a forest event that only comes at step 2. "Take the bean" moves the quest to step 3 (quest log: "Found the bean"); "Leave it" changes nothing and the event can come again. Taking the bean may get the player bitten (`bitechance`, 20 percent by default) for up to 5 percent of their maximum hit points, never below 1 hit point.
- **Step 3, the return:** the Quest Hall shows the button "Return the bean to the farmer", which completes the quest and gives the rewards. A reloaded page pays nothing.
- **Server checks:** every handler checks the step again on the server; the peddler only at step 1, the bean only at step 2 and the return only at step 3. The steps are set by number, so a page loaded twice does no harm.
- **Step texts:** the Quest Hall shows "Ask the peddler about the lost bean: in the Quest Hall, use \"Look for the peddler\".", "Search the forest for the squirrel's hoard." and "Bring the bean back to the farmer: in the Quest Hall, use \"Return the bean to the farmer\"." through its `questhall-steptext` hook.
- **Event shares:** Resurrection takes only a plain number as an event chance, so both events are registered with 100 and the module's `collect-events` hook sets the real value. The `startchance` setting is the share, in percent, of the village's events that is the farmer, and `findchance` is the same for the squirrel's hoard among the forest's events. Both apply only while the quest's conditions hold. Then the hook gives the quest's event that percentage and the other events split the rest in the proportions they had, so the total never goes above 100. When the step or the village does not fit, the share is 0 and the other events share the draw as if the quest's event were not there. A share that another quest module has already fixed for its own event in the same draw is kept as it is, and only the other events share what is left (since 1.0.2). All of this happens after the game has decided that an event happens at all, so the game's own village and forest event chances still apply on top.

## Settings
| Setting | Description | Default |
|---|---|---|
| village | Village where the farmer and the peddler are (empty for any village) | empty |
| startchance | Percent of the village's events that become the farmer while the quest can be offered (0 to 100) | 25 |
| findchance | Percent of the forest's events that become the squirrel's hoard while the player is at step 2 (0 to 100) | 50 |
| bitechance | Percent chance that the squirrel bites (0 to 100) | 20 |
| req_min_lev | Minimum level | 1 |
| req_max_lev | Maximum level (0 for none) | 3 |
| req_min_dk | Minimum dragon kills | 0 |
| req_max_dk | Maximum dragon kills (0 for none) | 0 |
| req_quest | Quest that must be finished first (module name) | empty |
| req_superuser | Superusers may skip the level, dragon kill and quest limits (never the finished or waiting rule) | on |
| repeatable | The quest can be done again after it is completed; off means never offered again | off |
| repeat_days | Days after completing before it is offered again (only when repeatable; 0 is no wait) | 7 |
| reward_exp | Experience | 100 |
| reward_explevel | More experience per level | 25 |
| reward_gold | Gold | 100 |
| reward_goldlevel | More gold per level | 50 |
| reward_gems | Gems | 1 |
| reward_quest | Quest points | 3 |

## Player preferences
| Preference | Description |
|---|---|
| queststep | Step of the quest, kept by the Quest Hall (view only) |

## Hooks
Used: `questhall-offers`, `questhall-accept`, `questhall-actions`, `questhall-act`, `questhall-steptext`, `scene`, `collect-events`, and the event hooks `village` and `forest`. It no longer uses the `village` hook (a leftover is dropped when the module is installed or upgraded).

## Database & files
- No tables.
- `modules/lostbean.php` and the banner `assets/lostbean/scene.webp`.

## Replaces
- [Quest - Search for the Lost Bean](quest_beanquest.md) (`quest_beanquest`) by Lonny Luberts, a beginner quest written for the XChrisX quest pack, which needed `questbasics`, `cities` and `haberdasher`.

## Credits
The Lost Bean is a clean-room rewrite. Its idea, a beginner quest to find a man's lost bean, comes from `quest_beanquest` by Lonny Luberts. No code or text from it is used. The original module is described on its own page, [Quest - Search for the Lost Bean](quest_beanquest.md).
