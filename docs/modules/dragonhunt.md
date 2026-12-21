# The Dragon Hunts

`enhanced/dragonhunt/dragonhunt.php` · **Category:** Forest Specials · **Version:** 1.0.0 · **Author:** Eric Baugh
**Requires:** Legend of the Green Dragon Resurrection Enhanced 1.8.0 or later

> **New for Resurrection Enhanced.** The Dragon Hunts is a new module, not a conversion. It takes its idea from the old [The Dragon Attacks](dragonattack.md) module, which pushes players who linger at level 15 into fighting the Green Dragon, and I wrote it from a description of that idea alone, without using its code or text. It lives in [enhanced/dragonhunt/](../../enhanced/dragonhunt/README.md), is tested and listed like a converted module, and installs only from the compatible module list. Its module name is `dragonhunt`, because `dragonattack` belongs to the original.

## Summary
Players who stay at level 15 without facing the Green Dragon are pushed into it, with warnings first. After a grace period the dragon shows signs of itself in the village and the forest, and when the signs are over a forest or travel special event has it swoop down and carry the player to its cave, where the normal Green Dragon fight begins.

## What it does
- **Counting:** each new day at level 15 or more without having faced the dragon adds one to the player's count. The count goes back to 0 when the player's dragon fight is made or the dragon is slain, and when the player is below level 15 at a new day. Ramius's early resurrection is not a new day.
- **Warnings first:** `gracedays` quiet days (3), then `warndays` days of signs (5) that get worse each day: a vast shadow over the forest, scorched fields, rumours in the market, a burned farm, a roar that shakes the village. They show under the village's and the forest's descriptions and, when `news` is on, in the daily news. When the signs are over, a last text says the player is hunted.
- **The swoop:** while a player is hunted, `swoopchance` percent (30) of the forest's and the road's special events are the dragon's swoop; the other events share the rest. The swoop tells the player the dragon has carried him to its cave and offers one link, "Enter the cave", to the game's own Green Dragon page. The fight is the game's: it cannot be fled, and a defeat counts as facing the dragon, so the count starts again and the player is not hunted again until the grace days and the signs have passed once more.
- **Safety:** the module has no page or form of its own. The count changes inside the game's own player mutations (the new day and the dragon fight), and the dragon fight's button is the game's own form with its one-use action token and CSRF token. The swoop is checked again when it runs and is never drawn for a dead player or in a fight.
- **F.A.Q. page:** its own page in the game's F.A.Q., `petition.php?op=faqmodules&module=dragonhunt`, with five questions whose answers read the settings.

## Settings
| Setting | Description | Default |
|---|---|---|
| gracedays | New days at level 15 without facing the dragon before the first sign | 3 |
| warndays | New days the signs last before the hunt begins (0 for no signs) | 5 |
| swoopchance | Share in percent of the forest's and the road's special events that is the swoop once the signs are over (0 for never) | 30 |
| news | Daily news line for each sign and for the swoop | on |

## Player preferences
| Preference | Description |
|---|---|
| days | New days at level 15 without facing the Green Dragon (view only) |
| swoops | Times the dragon has carried the player off (view only) |

## Hooks
Used: `newday`, `buffdragon`, `dragonkill`, `village-desc`, `forest-desc`, `collect-events`, `scene`, `faq-entries`, and the special event hooks `forest` and `travel`.

## Database & files
- No table. The count and the number of swoops are player preferences.
- `modules/dragonhunt.php`, `modules/lib/dragonhunt.php` and the banner `assets/dragonhunt/scene.webp`.

## Replaces
- Nothing is converted. The old [The Dragon Attacks](dragonattack.md) (`dragonattack`) is Not planned; this module is the rewrite of its idea, and its converted copy is gone.

## Credits
The idea comes from the old module The Dragon Attacks. No code or text from it is used.
