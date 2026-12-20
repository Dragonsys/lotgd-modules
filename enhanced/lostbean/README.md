# Quest - The Lost Bean

`lostbean.php` · **Category:** Quest · **Version:** 1.0.0 · **Author:** Eric Baugh

**Status:** ✨ New for Resurrection Enhanced

Replaces `quest_beanquest` (by Lonny Luberts, a beginner quest written for the XChrisX quest pack). The Lost Bean is a clean-room rewrite: I wrote it from a description of what the old module does, and no code and no text is taken from it.

Download: <https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/lostbean/lostbean.zip>

## What it does
A short beginner quest on the [Quest Hall](../questhall/README.md). A worried bean farmer has lost the last bean of his seed, a big speckled one he meant to plant for next year's crop. The player finds it and brings it back.

1. **The offer (village event).** The farmer stops the player. "Offer to help" starts the quest; "Walk on" changes nothing, and the event can come again later. The event only comes to a player who may start the quest (see "Limits") and only in the quest's village.
2. **The pedlar (village).** While the quest is at step 1, the village has a "Look for the pedlar" link under "Quests". The pedlar never took the bean, but a squirrel raided the sacks by his cart and ran off toward the forest.
3. **The hoard (forest event).** Only at step 2. The player finds a squirrel's hoard in a hollow log, with the speckled bean among the acorns. "Take the bean" moves the quest on; "Leave it" changes nothing, and the event can come again. When the bean is taken, the squirrel may bite (the `bitechance` setting): up to 5 percent of the player's maximum hit points, and never the last hit point.
4. **The return (village).** At step 3 the village has "Return the bean to the farmer". The farmer is delighted and the quest is completed, which gives the rewards below. A reloaded page pays nothing again.

Every page checks the step on the server again, so a link kept from an earlier page does nothing. The Quest Hall shows the text of the current step: 1, find the pedlar in the village; 2, search the forest for the squirrel's hoard; 3, bring the bean back to the farmer.

The default rewards are 100 experience plus 25 for each level, 100 gold plus 50 for each level, 1 gem and 3 quest points. They are settings, so an administrator can change them.

## Installing on Resurrection
1. Install and activate [Quest Hall](../questhall/README.md) 1.1.0 first.
2. Copy `lostbean.php` into the game's `modules/` folder and the `assets/lostbean` folder into the game's `assets/` folder.
3. Leave the file exactly as it is. On Dragonsys/lotgd-resurrection-enhanced, `lostbean` is on the game's compatible module list once it has been tested, and the Modules page installs it only while each of its PHP files is the tested one (line ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection itself, which installs only its bundled modules, add `'lostbean'` to `resurrection_bundled_modules()` and `'lostbean' => '1.0.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
4. In the game, open the Modules page and its Not installed list, install the module, then activate it.

The banner picture is shown by the game's `scene` hook (Resurrection Enhanced 1.8.0 or later); older versions ignore it and show their usual scene.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| village | Village where the farmer and the pedlar are (empty for any village) | text | empty |
| startchance | Chance of the village event that offers the quest, in percent | 0 to 100 | 25 |
| findchance | Chance of the forest event that finds the bean, in percent | 0 to 100 | 40 |
| bitechance | Chance that the squirrel bites when the bean is taken, in percent | 0 to 100 | 20 |
| req_min_lev | Minimum level | int | 1 |
| req_max_lev | Maximum level (0 for none) | int | 3 |
| req_min_dk | Minimum dragon kills | int | 0 |
| req_max_dk | Maximum dragon kills (0 for none) | int | 0 |
| req_quest | Quest that must be finished first (module name) | text | empty |
| req_superuser | Superusers may always start it, to test it | bool | on |
| reward_exp | Experience | int | 100 |
| reward_explevel | More experience for each level | int | 25 |
| reward_gold | Gold | int | 100 |
| reward_goldlevel | More gold for each level | int | 50 |
| reward_gems | Gems | int | 1 |
| reward_quest | Quest points | int | 3 |

The two event chances work as for the game's other events: the game first decides, with its own village and forest event settings, whether a special event happens at all; then this event is chosen with the chance given here (in percent), sharing the draw with the other events at that place. An event that cannot happen for a player now, because of the step or the village, has the chance 0.

## Preferences
Kept by the module (administrators can see them on the Accounts page).

| Preference | Description |
|---|---|
| queststep | Step of the quest, kept by the Quest Hall (view only) |

## Limits
- The Quest Hall decides who may start the quest: a player on no other quest, who has not finished this one, within the level and dragon kill limits above, and who has finished the quest named in `req_quest` (if any). By default that is levels 1 to 3, with no limit on dragon kills (a limit of 0 means none). A superuser may start it at any time while `req_superuser` is on, to test it.
- A player is on one quest at a time. A player who has finished the quest cannot start it again.
- The module does nothing at a dragon kill: the game and the Quest Hall keep the player's progress.

## Credits
The Lost Bean is a clean-room rewrite. Its idea, a beginner quest to find a man's lost bean, comes from `quest_beanquest` by Lonny Luberts. No code or text from it is used.

## License
My own work, released under the Creative Commons Attribution-NonCommercial-ShareAlike 4.0 International license ([legal code](https://creativecommons.org/licenses/by-nc-sa/4.0/legalcode)), as stated in [LICENSE](../../LICENSE). If you share or change it, keep its credits, do not use it for commercial gain, and share your version under the same license. The banner picture (`assets/lostbean/scene.webp`) was generated by Dragonsys and is licensed CC BY-SA 4.0; see `assets/lostbean/LICENSE`.
