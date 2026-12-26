# Quest - The Lost Bean

`lostbean.php` · **Category:** Quest · **Version:** 1.0.2 · **Author:** Eric Baugh

**Status:** ✨ New for Resurrection Enhanced

Replaces `quest_beanquest` (by Lonny Luberts, a beginner quest written for the XChrisX quest pack). The Lost Bean is a clean-room rewrite: I wrote it from a description of what the old module does, and no code and no text is taken from it.

Download: <https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/lostbean/lostbean.zip>

## What it does
A short beginner quest on the [Quest Hall](../questhall/README.md). A worried bean farmer has lost the last bean of his seed, a big speckled one he meant to plant for next year's crop. The player finds it and brings it back.

The quest is taken and played in the Quest Hall; it adds nothing to the village menu.

1. **The offer (two ways in).** The farmer's request is on the Quest Hall's quest board, under "Quests on offer", with an Accept button: "The Lost Bean: A bean farmer has lost the last bean of his seed." The same farmer can also stop the player in the village (a village event). "Offer to help" starts the quest, and "Walk on" changes nothing, so the event can come again later. Both ways in come only to a player who may start the quest (see "Limits") and only in the quest's village, and both show the same request and the same thanks.
2. **The peddler (Quest Hall).** While the quest is at step 1, the Quest Hall shows the button "Look for the peddler" under the quest. The peddler never took the bean, but a squirrel raided the sacks by his cart and ran off toward the forest. The quest log says "Learned that a squirrel took the bean".
3. **The hoard (forest event).** This happens only at step 2. The player finds a squirrel's hoard in a hollow log, with the speckled bean among the acorns. "Take the bean" moves the quest on (the quest log says "Found the bean"), and "Leave it" changes nothing, so the event can come again. When the bean is taken, the squirrel may bite (the `bitechance` setting): up to 5 percent of the player's maximum hit points, and never the last hit point.
4. **The return (Quest Hall).** At step 3 the Quest Hall shows the button "Return the bean to the farmer". The farmer is delighted and the quest is completed, which gives the rewards below. A reloaded page pays nothing again.

Every page checks the step on the server again, so a button kept from an earlier page does nothing. The Quest Hall shows the text of the current step: at step 1, ask the peddler (in the Quest Hall, use "Look for the peddler"); at step 2, search the forest for the squirrel's hoard; at step 3, bring the bean back to the farmer (in the Quest Hall, use "Return the bean to the farmer"). The buttons work only while the player is in the quest's village (the `village` setting).

The default rewards are 100 experience plus 25 per level, 100 gold plus 50 per level, 1 gem and 3 quest points. They are settings, so an administrator can change them.

## Installing on Resurrection
Needs Resurrection Enhanced 1.8.0 or later.

1. Unzip `lostbean.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `lostbean.php` in `modules/`, its banner and `LICENSE` in `assets/lostbean/` and this README in
   `docs/lostbean/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `lostbean` is on the game's compatible module list once it has been tested, and the Modules page installs it only while each of its PHP files is the tested one (line ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection itself, which installs only its bundled modules, add `'lostbean'` to `resurrection_bundled_modules()` and `'lostbean' => '1.0.2'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list. Install and activate [Quest Hall](../questhall/README.md) 1.2.0 first, then install this module and activate it.

The banner picture is shown through the game's `scene` hook.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| village | Village where the farmer and the peddler are (empty for any village) | text | empty |
| startchance | Percent of the village's events that become the farmer while the quest can be offered to the player | 0 to 100 | 25 |
| findchance | Percent of the forest's events that become the squirrel's hoard while the player is at step 2 | 0 to 100 | 50 |
| bitechance | Chance that the squirrel bites when the bean is taken, in percent | 0 to 100 | 20 |
| req_min_lev | Minimum level | int | 1 |
| req_max_lev | Maximum level (0 for none) | int | 3 |
| req_min_dk | Minimum dragon kills | int | 0 |
| req_max_dk | Maximum dragon kills (0 for none) | int | 0 |
| req_quest | Quest that must be finished first (module name) | text | empty |
| req_superuser | Superusers may skip the level, dragon kill and quest limits, to test it (never the finished or waiting rule) | bool | on |
| repeatable | The quest can be done again after it is completed. Off: it is never offered again once completed | bool | off |
| repeat_days | Real days after completing before it is offered again; used only when repeatable is on (0 is no wait) | int | 7 |
| reward_exp | Experience | int | 100 |
| reward_explevel | More experience per level | int | 25 |
| reward_gold | Gold | int | 100 |
| reward_goldlevel | More gold per level | int | 50 |
| reward_gems | Gems | int | 1 |
| reward_quest | Quest points | int | 3 |

The two percentages are a share of the events, not a weight against them. The game first decides, with its own village and forest event settings, whether a special event happens at all. If one does, then while the quest's conditions hold, the farmer (or the hoard) is that event in `startchance` (or `findchance`) percent of the cases, and the other events at that place share the rest in the proportions they had.

At 50, half of the forest's events are the hoard for a player at step 2, however many other forest events there are, though the player still has to meet a forest event first, so the game's own forest event chance applies on top. At 100 the quest's event is the only event. At 0 it never comes and the other events share the draw as if it were not there.

When the conditions do not hold (the player is on no matching step, cannot start the quest, or is in another village), the quest's event is never drawn and the other events are unchanged.

## Preferences
Kept by the module (administrators can see them on the Accounts page).

| Preference | Description |
|---|---|
| queststep | Step of the quest, kept by the Quest Hall (view only) |

## Changes in 1.0.2
- When the quest's share of the forest or village events is 0 (the usual case), the module no longer shares the chances out again from scratch, which could undo a share another quest module had already fixed for its own event in the same draw. A share fixed by another module is now left as it is, and only the other events share what is left. Nothing changes when no other module does this. Only the module file changes, so replacing it is all there is to do.

## Changes in 1.0.1
- I went through the module's wording and fixed two run-on sentences in the farmer's lines, tidied the setting descriptions and cleaned up some code comments. Nothing else changed, so there is nothing to reinstall.

## Limits
- The Quest Hall decides who may start the quest. The player must be on fewer quests than the hall's `maxquests` setting allows (1 by default), must not be on this one or have finished it (unless `repeatable` is on and `repeat_days` days have passed since), must be within the level and dragon kill limits above, and must have finished the quest named in `req_quest` (if any). By default that means levels 1 to 3, with no limit on dragon kills (a limit of 0 means none). A superuser may skip the level, dragon kill and `req_quest` limits while `req_superuser` is on, to test it, but never the finished or waiting rule.
- Once completed, the quest is not offered again unless `repeatable` is switched on. Then it is offered again after `repeat_days` real days (7 by default, 0 for no wait), restarts at step 1 and pays its rewards each time. How many quests a player may be on at once is the Quest Hall's `maxquests` setting (1 by default).
- The module does nothing at a dragon kill: the game and the Quest Hall keep the player's progress.

## Credits
The Lost Bean is a clean-room rewrite. Its idea, a beginner quest to find a man's lost bean, comes from `quest_beanquest` by Lonny Luberts. No code or text from it is used.

## License
My own work, released under the Creative Commons Attribution-NonCommercial-ShareAlike 4.0 International license ([legal code](https://creativecommons.org/licenses/by-nc-sa/4.0/legalcode)), as stated in [LICENSE](../../LICENSE). If you share or change it, keep its credits, do not use it for commercial gain, and share your version under the same license. The banner picture (`assets/lostbean/scene.webp`) was generated by Dragonsys and is licensed CC BY-SA 4.0; see `assets/lostbean/LICENSE`.
