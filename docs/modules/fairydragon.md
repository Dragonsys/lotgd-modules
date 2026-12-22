# Fairy Dragon

`classic-lotgd/fairydragon.php` · **Category:** Pets · **Version:** 1.3 · **Author:** Eth
**Requires:** None
**Source:** fairydragon.zip from dragonprime-reborn.ca

## Summary
A rare forest find: a tiny "fairy dragon" companion that the player names. It fights alongside them in forest and dragon fights, earns experience, learns three combat spells, brings small gifts, and dies of old age after a set number of days unless it gains enough experience to become immortal. A limited number exist on the server at once.

## Resurrection compatibility
**Works on Resurrection v1.1.0, with one part lost.** The pet itself works, but its three combat spells cannot be used in core fights. The spells are offered through `fightnav-specialties` and `apply-specialties` with a `?fd=` link. The core does not fire `fightnav-specialties` on `forest.php` (`lib/fightnav.php:52-57`) and refuses the extra GET keys (`forest.php:27-30`, `lib/forest_combat.php:96`, `pvp.php:51`, `train.php:5`), all in the Resurrection v1.1.0 source.

## What it does
- **Finding**: forest event with chance `fairychance` (default 10) for players without one. If the server's pool is used up nothing happens; players below `fairydk` DKs only glimpse it. Otherwise "Take Fairy Dragon" → random sex → name it (up to `fdnamemax` characters; blank = `defaultname`). News: "… discovered a Fairy Dragon".
- **Combat** (forest and dragon fights): if `fdauto`, an automatic attack buff deals `mindamage`–`maxdamage` per round. Each forest/dragon victory gives the pet `fdexp` + player level experience.
- **Spells** (fight menu "Fairy Dragon Powers", using daily magic points):
  - Scintillating Bolt (1 point, needs `fdexp1` pet exp): `sp1min`–`sp1max` damage.
  - Magical Healing (2 points, `fdexp2`): one-round regen of level × 10.
  - Lightning Storm (5 points, `fdexp3`): `sp3num` bolts of `sp3min`–`sp3max`.
  - Immortal pets have all spells regardless of experience.
- **New day**: age +1 (immortal pets stay at 0). When age reaches the lifespan (`fdlifespan`, default 15 days) the pet dies: forest fights halved, news entry, slot freed. At `fdimmortalexp` pet experience (default 10,000) it becomes immortal. From half its lifespan (or if immortal), 1 in 3 days it casts an aura (defence ×1.15 for the day) if `fdbonus`. Magic points reset to `fdusesmax` + 1 per `fdexpgain` pet exp, capped at `fdusescap`.
- **Village**: random flavour lines; once a day it may bring something in its jaws (link): 1 gem, a dead mouse, or 1 gold.
- **Gardens/graveyard**: flavour text (one gardens line posts a news item about eating a fairy).
- **Dragon kill**: if `canlose`, 1 in 3 chance it flies off; otherwise it stays but keeps only 25% of its experience.
- Stats panel shows name, age, gender, magic points and experience; bios show "Pet: Fairy Dragon".

## Settings
| Setting | Description | Default |
|---|---|---|
| defaultname | Default name for the fairy dragon | Pip |
| fairychance | Raw chance of finding a fairy dragon (0–100) | 10 |
| fairydk | DKs needed to possess one | 0 |
| maxfd | How many fairy dragons are available | 10 |
| totalfd | How many are in play at the moment | 0 |
| fdlifespan | Initial lifespan in game days | 15 |
| fdnamemax | Maximum characters for name | 12 |
| canlose | Chance to lose fairy dragon on DK? | 0 |
| fdauto | Can the fairy dragon attack automatically? | 1 |
| fdexp | Pet experience per battle | 50 |
| fdexpgain | Gain a use point per how many pet exp | 1000 |
| mindamage / maxdamage | Auto-attack damage | 5 / 8 |
| fdusesmax | Base magic uses per day | 5 |
| fdusescap | Max magic uses per day | 15 |
| fdbonus | Can cast protective aura on player? | 1 |
| fdexp1 | Pet exp to gain Scintillating Bolt | 500 |
| sp1min / sp1max | Bolt damage | 5 / 8 |
| fdexp2 | Pet exp to gain Magical Healing | 1000 |
| fdexp3 | Pet exp to gain Lightning Storm | 2000 |
| sp3num | Number of lightning bolts | 4 |
| sp3min / sp3max | Damage per bolt | 7 / 18 |
| fdimmortalexp | Pet exp needed to become immortal | 10000 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| foundfairydragon | Found one yet? | 0 |
| fairyname | Its name | Pip |
| fairydragonage | Pet's age | 0 |
| fairydragonexp | Pet's experience | 0 |
| fairydragonlifespan | Lifespan in game days | 15 |
| fdsex | Sex (Male/Female) | |
| broughtgift | Brought you a gift today? | 0 |
| fdperm | Is it immortal? | 0 |
| fduses | Magic uses per day | 5 |
| fdgift | Seen immortal message yet? | 0 |

## Hooks
- `village`, `gardens`, `graveyard-desc` – flavour and daily gift link.
- `forest` – registered (no forest-nav handling in code).
- `newday` – ageing, death, immortality, aura, magic points.
- `charstats`, `biostat` – display.
- `dragonkill` – possible loss / experience cut.
- `battle`, `battle-victory`, `battle-defeat` – auto-attack buff and pet experience.
- `fightnav-specialties`, `apply-specialties` – spell menu and effects.
- Event hook `forest` – finding it (chance `fairychance` if not owned).

## Database & files
No tables. Readme in `modules/fairydragon/readme.txt` (just "drop into modules and activate").

## Notes
- `switch ($type) { case forest: …` uses a bare word (undefined constant): a warning on PHP 7, a fatal error on PHP 8, so the find event breaks on PHP 8.
- The `apply-specialties` hook runs for every specialty skill use. When the player uses a non-dragon skill, `fd` is empty and the code still does `fduses - ""`; on PHP 8 that arithmetic on an empty string throws a TypeError.
- Taking a dragon both decrements `maxfd` and increments `totalfd` (and release does the reverse), while availability is `totalfd < maxfd`; so only about half of `maxfd` can be in play.
- The pet name length limit is only the HTML `maxlength`; the server stores whatever is POSTed (colour codes allowed).
- `$message` is used before it is set in the immortality message check (harmless notice).
