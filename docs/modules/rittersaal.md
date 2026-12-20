# Der Rittersaal

`classic-lotgd/rittersaal.php` · **Category:** Burg · **Version:** 1.2 · **Author:** Apollon
**Requires:** burg 1.2
**Source:** Burgpack.zip from dragonprime-reborn.ca

## Summary
German-language add-on for the Burg (castle) pack: a knights' hall with chat, a throne room chat for messages to the admins, and a fireplace with risky random rewards. One outcome permanently raises max hitpoints by 10%.

## Resurrection compatibility
**Not converted yet.** A German add-on written for `burg`, which is not planned (`castle` is its English version). There is no English version of this module, so converting it means translating it into English and moving it from `burg` to `castle`, once `castle` is converted.

## What it does
- The castle courtyard gets "Zum Rittersaal". The hall has a commentary area (`rittersaal`) and links to the throne room and the fireplace.
- **Thronsaal:** a second commentary area (`thronsaal`) where players leave praise or criticism for the gods (admins).
- **Kamin (fireplace):** usable `wiebes` times (default 2) in total; each action counts as one visit. Four actions:
  - **Warm up:** 3 in 12 each: hitpoints x 1.1; lose 50 hitpoints (min 1); feel great (see Notes) +1 turn; burn to death (+15 favor, 0 gold).
  - **Press right shield** (1 in 13 each roughly): `wiegold` gold (default 1000), `wiegems` gems (default 5), -50 hitpoints, beheaded (death), or a potion (+/-1 max hitpoint, hitpoints x 1.2 or x 0.8, or death).
  - **Press left shield:** same, but the potion gives +/-1 attack or defense, or death.
  - **Press both:** wake in the inn with no gold; wake in the courtyard with `wiegold` gold and `wiegems` gems; wake in the forest (or courtyard) with no gold but healed and +1 turn; or suffocate (death).
- Deaths set gold to 0 and add a news line.
- Both commentary sections are added to the moderation list.

## Settings
| Setting | Description | Default |
|---|---|---|
| wiegold | Gold the player finds | 1000 |
| wiegems | Gems the player finds | 5 |
| wiebes | Fireplace visits allowed per DK | 2 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| kamin | Fireplace visits so far | 0 |

## Hooks
- `burg`: link from the castle.
- `moderate`: adds the two commentary sections.

## Database & files
No tables. Commentary sections `rittersaal` and `thronsaal`.

## Notes
- Text is German only.
- **Bug:** the "feel great" results use `hitpoints = (maxhitpoints *= 1.1)`, which permanently raises max hitpoints by 10% each time.
- A `dragonkill` case exists in the hook switch but the hook is never registered, so `kamin` never resets: each player gets `wiebes` fireplace visits for the life of the character, not per DK.
- `experience*0.97` on death is a statement without assignment (no experience loss).
