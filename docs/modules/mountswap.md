# The Mount Swap

`enhanced/mountswap/mountswap.php` · **Category:** Forest Specials · **Version:** 1.0.1 · **Author:** Eric Baugh
**Requires:** Legend of the Green Dragon Resurrection Enhanced 1.8.0 or later

> **New for Resurrection Enhanced.** The Mount Swap is a new module, not a conversion. It takes its idea from the old [Exhausted Traveller](extrav.md) module, a forest and travel special in which a traveller offers to swap a blanket-covered mount for the player's own, and I wrote it from that description alone, without using its code or text. It lives in [enhanced/mountswap/](../../enhanced/mountswap/README.md), is tested and listed like a converted module, and installs only from the compatible module list. Its module name is `mountswap`, because `extrav` belongs to the original.

## Summary
A weary stranger leading a mount hidden under a blanket offers to swap it for the player's own, sight unseen: a pure gamble, with no gold or gems changing hands. The mounts he may offer are the ones the staff flag swappable in the Mount Editor.

## What it does
- **Who is offered it:** only a player who has a mount, and only while at least one other mount is flagged swappable. Anybody else never has the event drawn.
- **The offer:** a forest event, and a road event on the Villages travel page. Two buttons, "Swap mounts" and "Decline". The mount under the blanket is chosen when the offer is first shown and kept until a choice is made, so a reload shows the same offer.
- **Swap:** the player gets that mount at random from the candidates and the old mount leaves with the stranger. The mount buff and name are replaced the way the stables replace them, and the game's `stable-mount` and `boughtmount` hooks run. No gold or gems change hands. The page says whether the new mount is better or worse than the old one: a mount counts as better when it costs more (gold plus 100 gold per gem).
- **Decline:** the stranger shrugs and goes on. With `reveal` on he lifts the blanket for a moment and shows the mount the player turned down.
- **Which mounts:** switched on, flagged swappable, not the player's own and, with `respectdk` on, not needing more dragon kills than the player has. Equal chances.
- **Chance:** the settings `forestchance` and `travelchance` are weights among the special events of each place (0 turns the event off). The game takes only a plain number as an event's chance, so the module's `collect-events` hook applies them on every draw, and gives 0 when no swap is possible for the player.
- **F.A.Q. page:** its own page in the game's F.A.Q., `petition.php?op=faqmodules&module=mountswap`, with three questions whose answers follow the settings.
- **Safety:** the choices are POST forms with the game's form token and a one-use action token bound to the player, the choice, the place, the player's mount and the mount held. The change itself happens in the game's player mutation, which locks the account and the mount and checks everything again. A link, a stale form or a repeated form changes nothing.

## Settings
| Setting | Description | Default |
|---|---|---|
| forestchance | How likely the stranger is among the forest's special events (0 turns him off; 100 is about as likely as most of the others) | 25 |
| travelchance | How likely the stranger is among the special events on the roads between villages (0 turns him off) | 25 |
| reveal | After a player declines the stranger lifts the blanket to show what was under it | on |
| respectdk | A swap never gives a mount that needs more dragon kills than the player has | on |

## Mount preferences
| Preference | Description |
|---|---|
| swappable | The stranger may have this mount under his blanket (off by default). Set in the Mount Editor. |

## Hooks
Used: `collect-events`, `mountfeatures`, `scene`, `faq-entries`. Event hooks: `forest` and `travel`.

## Database & files
- No tables. The flags are the game's object preferences of mounts, and the mount held for an open offer is kept in the player's `specialmisc` while the event is open.
- `modules/mountswap.php`, `modules/lib/mountswap.php` and the banner `assets/mountswap/scene.webp`.

## Replaces
- Nothing is converted. The old [Exhausted Traveller](extrav.md) (`extrav`) stays Not planned; this module is the rewrite of its idea.

## Credits
The idea comes from the Exhausted Traveller module by Chris Vorndran (`extrav`, version 0.66). No code or text from it is used.
