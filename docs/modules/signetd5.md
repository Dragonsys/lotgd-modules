# Signet Maze 5: Dark Lair

`classic-lotgd/signetd5.php` · **Category:** Signet Series · **Version:** 5.22 · **Author:** DaveS
**Requires:** signetsale 5.01
**Source:** signetseries.zip from dragonprime-reborn.ca

## Summary
The final Signet Series dungeon. After collecting the four elemental signets, the player enters Mierscri's Dark Lair, solves a signet keypad puzzle, fights Black Warlocks and the Dark Lord Mierscri, and receives configurable rewards and an optional title. Works like signetd1 for movement and fights (see that doc).

## What it does
- **Entry:** **The Dark Lair** link in the tavern section of `finalmaploc`, once the Final map is bought (or for signetsale `super` users).
- Same grid-maze system as signetd1 with random monsters (up to `random`) and optional healing potions. Unlike d1-d4, defeats cost experience: `perexpr`% to random monsters, `perexpk`% to Black Warlocks, `perexpm`% to Mierscri.
- **Keypad trap:** entering a wrong answer on a door keypad means the player "typed in their bank account number": once per run they lose gold from the bank (`percentage`% of `goldinbank`, or a random `numberlow`-`numberhigh` amount) and get a mail from the bank.
- Destroying the wand gives `goldwand` gold and `gemwand` gems.
- **Mierscri:** a boss scaled by `dlhp`, `dlatt`, `dldef`. Victory gives level x `frexplvl` + DK x `frexpdk` experience, a full heal, `frgold` gold, `frgems` gems, `frcharm` charm, `frattack`/`frdefense` points, `fralign` alignment (if alignment active), an optional staff letter (`frsend`, signed `frwhosend`), an optional title by completion count (`frtitle`...`frtitle11`, if `frtitleoff`), a news line, an optional mail to every account (`frsystemmail`), and a Hall of Fame number.
- **Announcements:** the last winner's name scrolls (marquee) or is shown in `finalmaploc` for the rest of the day (`frscroll`), and optionally at new day (`frnewday`).
- Allprefs editor page for SU_EDIT_USERS.

## Settings
| Setting | Description | Default |
|---|---|---|
| random | Max random monsters (0-40) | 5 |
| randenc | Likelihood of a random encounter | 10 |
| healing | Chance of healing potions after fights | 1 |
| finalmaploc | Where the Dark Lair appears | game's village name |
| losegold | Keypad trap loses a Percentage (0) or Amount (1) of bank gold | 0 |
| percentage | Percent of bank gold lost | 5 |
| numberlow / numberhigh | Min / max bank gold lost (Amount mode) | 100 / 1000 |
| goldwand / gemwand | Gold / gems for destroying the wand | 1000 / 2 |
| perexpr / perexpk | % exp lost to a random monster / Black Warlock | 7 / 10 |
| exitsave | Return from an emergency exit (0 No, 1 Yes, 2 Require) | 0 |
| perexpm | % exp lost to Mierscri | 15 |
| dlhp / dlatt / dldef | Mierscri HP / attack / defense multipliers | 1.6 / 1.6 / 1.5 |
| frexpdk / frexplvl | Experience per DK / per level for killing Mierscri | 10 / 100 |
| frgold / frgems | Gold / gem reward | 5000 / 5 |
| frdefense / frattack / frcharm | Defense / attack / charm reward | 0 / 0 / 5 |
| fralign | Alignment improvement for completion | 5 |
| frtitleoff | Offer a title | 1 |
| frsystemmail | Mail every player about the completion | 0 |
| frsend / frwhosend | Send a staff congratulation letter / sender name | 1 / King Arthur |
| frhof / frpp | Use HoF record of completion / names per HoF page | 0 / 35 |
| frhofnumb | Number of players who completed the series (view only) | 0 |
| frnewday | Announce completion on the new day screen | 0 |
| frscroll | Village victory announcement (0 None, 1 Scrolling, 2 Stable) | 1 |
| frlastscroll | Announcement currently shown | 0 |
| frlastone | Last player to complete the series | empty |
| frtitle ... frtitle11 | Titles for the 1st to 11th+ completion | Vanquisher, GrandVanquisher, ... SignetMage |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| frhofnum | Order in which this player completed the series | none |
| allprefs | Serialized progress (complete, powersignet, darkdead, announce, transport, bankloss, per-square flags) | empty |
| maze | Map layout (view only) | empty |
| pqtemp | Current square | empty |

## Hooks
- `village`: entry link and victory announcement.
- `newday`: completion announcement if `frnewday`.
- `newday-runonce`: clears `frlastscroll`.
- `allprefs`, `allprefnavs`: allprefs editor link.

## Database & files
Prefs; reads `accounts` and `creatures`; sends system mail. Code in `modules/signet/signetd5.php` and `modules/signet/signetd5_func.php`.

## Notes
- `implode($maze, ",")` uses the old reversed argument order, which throws a TypeError on PHP 8.
- The keypad trap in Percentage mode skips the clamp and debuglog that Amount mode has (harmless, as a percentage cannot exceed the balance).
- `frsystemmail` sends a mail to every account in a loop.
- The allprefs editor (`op=superuser`) saves POSTed values with no second look at the superuser flags, so only the link being shown to editors protects it.
- Map images are loaded from `modules/signetimg/`.
