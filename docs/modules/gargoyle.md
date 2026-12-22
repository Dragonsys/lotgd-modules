# Gargoyle

`classic-lotgd/gargoyle.php` · **Category:** Pets · **Version:** 1.1 · **Author:** Jonathan Newton (based on Fairy Dragon by Eth)
**Requires:** None
**Source:** Forest Pets.zip from dragonprime-reborn.ca

## Summary
A companion pet found in a forest event. The gargoyle attacks automatically in forest and dragon fights, gains experience, learns up to three castable spells, ages and eventually dies unless it earns immortality. Copy of Eth's Fairy Dragon with a gargoyle theme. Uses a bare constant (`case forest:`) that is a fatal error on PHP 8.

## Resurrection compatibility
**Works on Resurrection v1.1.0, with one part lost.** The pet's castable spells cannot be used in forest or dragon fights, but its automatic attack still works. The spells are offered through `fightnav-specialties` with `op=fight&gg=N` links and run in `apply-specialties` (`gargoyle.php:384-420`). On `forest.php` the core never fires `fightnav-specialties` (`lib/fightnav.php:51-56`), the forest GET keys are limited to `op`, `c`, `type`, `auto` and `newtarget` (`lib/forest_combat.php:96`), and the dragon GET keys to `op`, `c` and `nointro` (`lib/dragon_combat.php:145`). The specialty round only calls the player's own specialty module (`lib/specialty_combat.php:21-31`). The auto-attack buff, added through the `battle` hook (`gargoyle.php:169-200`), passes BuffState. The `lib/` paths are in the Resurrection v1.1.0 source.

## What it does
- **Finding one**: forest special event with chance `gargoylechance` (default 10), not offered to players who already own a gargoyle or a Fairy Dragon. If the server-wide pool is used up, or the player has fewer than `gargoyledk` DKs, nothing happens. Otherwise the player can **Take Gargoyle** and name it (up to `ggnamemax` characters, colour codes allowed; blank gives `defaultname`), or leave it. Gender is random. A news line is posted. A player who already owns one and reaches the event can **Ditch the gargoyle**.
- **Battle**: in forest and dragon fights the pet adds a permanent-round attack buff for `mindamage`–`maxdamage` damage per round (if `ggauto`). Flavour text for graveyard, PvP and training fights. After a forest/dragon win it gains `ggexp` + player level experience.
- **Spells** ("Gargoyle Powers" in the fight nav), costing magic uses:
  - Stimulating Stake (1 use, needs `ggexp1` = 500 exp): one hit for `sp1min`–`sp1max`.
  - Magical Healing (2 uses, needs `ggexp2` = 1000 exp): heals player level x10.
  - Sand Storm (5 uses, needs `ggexp3` = 2000 exp): `sp3num` hits of `sp3min`–`sp3max`.
  An immortal gargoyle can cast all three regardless of experience.
- **New day**: age +1 (immortal stays 0). When age reaches the lifespan (`gglifespan`, default 15 days) the pet dies, the player's turns are halved and a news line posted. At `ggimmortalexp` experience (10000) it becomes immortal. From half its lifespan (or when immortal) it has a 1-in-3 chance per day to cast a protective aura (defence x1.15, if `ggbonus`). Magic uses reset to `ggusesmax` plus 1 per `ggexpgain` experience, capped at `ggusescap`. If the Alignment module is active, the owner loses 5 alignment every day ("You become evil by living with this pet").
- **Village**: random flavour line; one in six visits the pet may bring a "gift" link once per day: gem, dead mouse, or 1 gold (1/3 each).
- **Gardens / graveyard**: random flavour lines (one gardens result posts a news line).
- **Dragon kill**: the pet keeps 25% of its experience; if `canlose` is on there is a 1-in-3 chance it flies away instead.
- Character stats show pet type, name, age, gender, magic uses and experience; bios show "Pet: Gargoyle".

## Settings
| Setting | Description | Default |
|---|---|---|
| defaultname | Default name for the Gargoyle | Spike |
| gargoylechance | Raw chance of finding a Gargoyle (0–100) | 10 |
| gargoyledk | DKs needed to possess a Gargoyle | 0 |
| maxgg | How many Gargoyles are available | 10 |
| totalgg | How many Gargoyles are in play | 0 |
| gglifespan | Initial lifespan in game days | 15 |
| ggnamemax | Maximum characters for name | 12 |
| canlose | Chance to lose Gargoyle on DK | No |
| ggauto | Gargoyle attacks automatically | Yes |
| ggexp | Experience awarded after battle | 50 |
| ggexpgain | Gain a use point per this many exp | 1000 |
| mindamage / maxdamage | Auto-attack damage range | 5 / 8 |
| ggusesmax | Base magic uses per day | 5 |
| ggusescap | Max magic uses per day | 15 |
| ggbonus | Can cast protective aura on player | Yes |
| ggexp1 | Exp to gain Stimulating Stake | 500 |
| sp1min / sp1max | Stimulating Stake damage range | 5 / 8 |
| ggexp2 | Exp to gain Magical Healing | 1000 |
| ggexp3 | Exp to gain Sandstorm | 2000 |
| sp3num | Sand particles cast | 4 |
| sp3min / sp3max | Damage per particle | 7 / 18 |
| ggimmortalexp | Experience needed to become immortal | 10000 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| foundgargoyle | Found one yet | No |
| gargoylename | Pet's name | Pip |
| gargoyleage | Pet's age | 0 |
| gargoyleexp | Pet's experience | 0 |
| gargoylelifespan | Lifespan in game days | 15 |
| ggsex | Gargoyle sex (0 male, 1 female) | (none) |
| broughtgift | Brought a gift today | No |
| ggperm | Is immortal | No |
| gguses | Magic uses per day | 5 |
| gggift | Seen immortal message yet | No |

## Hooks
- Event hook `forest`: chance from `gargoyle_test()` (0 if the player has a gargoyle or a fairydragon).
- `village`, `gardens`, `graveyard-desc`: flavour lines and the village gift link.
- `forest`: registered but unused.
- `newday`: aging, death, immortality, aura, magic uses, alignment penalty.
- `charstats`, `biostat`: pet info.
- `dragonkill`: experience loss or losing the pet.
- `battle`, `battle-victory`, `battle-defeat`: auto-attack buff and experience.
- `fightnav-specialties`, `apply-specialties`: the three spells.

## Database & files
None besides module prefs/settings.

## Notes
- **PHP 8:** `gargoyle_runevent()` uses `case forest:` (bare word). PHP 8 throws "undefined constant", so the forest event crashes; PHP 7 only warns.
- The pool bookkeeping double counts: taking a pet both lowers `maxgg` and raises `totalgg`, and the event is blocked when `totalgg >= maxgg`, so only about half of `maxgg` pets can ever be in play.
- The name length limit is only the form's `maxlength`; the server does not check length.
- `canlose` is a yes/no setting, but when on the loss chance is a fixed 1 in 3.
- In newday, `$message` is used before it is set (always treated as 0, so the immortality message always shows once).
- The gardens text has the gargoyle "devouring a gargoyle" (leftover from the fairy dragon original).
- The alignment penalty applies every day to every owner, which may surprise admins.
