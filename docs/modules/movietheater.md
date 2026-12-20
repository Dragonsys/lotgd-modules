# Movie Theater

`classic-lotgd/movietheater.php` · **Category:** Village · **Version:** 0.2 · **Author:** Lee Thomas, based on Movies (v1.0) by Zachary Bridges
**Requires:** None
**Source:** movietheater.zip from dragonprime-reborn.ca

## Summary
A village movie theater with opening hours, a snack stand and three films that can each be watched once per day for a small reward. The rewards are generous for the price.

## What it does
- Opening hours follow game time (`movietheateropen` to `movietheaterclose`). While open, the village (every village, or only `movietheaterloc`) shows "<town> Movie Theater" in the tavern nav section and the description lists the three film titles; while closed the description says when it reopens.
- Tickets cost 25 gold, or 15 gold at matinee time (if `movietheatermatinee` and the game hour is before 4 pm; checked on the village page and at new day).
- Each film once per game day:
  - **Horror**: +1 gem.
  - **Action**: +1 forest fight.
  - **Comedy**: +150 gold (net +125 or +135).
- **Concession stand**: buy one of four snacks (prices 10–100 gold); the snack is only mentioned in the film text.

## Settings
| Setting | Description | Default |
|---|---|---|
| movietheaterall | A theater in every village | 1 |
| movietheaterloc | If not, where the theater appears | game village name |
| movietheateropen | Opening hour (0–23) | 11 |
| movietheaterclose | Closing hour (1–24) | 23 |
| movietheatermatinee | Matinee pricing until 4pm | 1 |
| concessionitem1 / concessionprice1 | Menu item 1 / price | Buttered Popcorn / 15 |
| concessionitem2 / concessionprice2 | Menu item 2 / price | Caramel Corn / 20 |
| concessionitem3 / concessionprice3 | Menu item 3 / price | Candy / 25 |
| concessionitem4 / concessionprice4 | Menu item 4 / price | Soda / 10 |
| actiontitle | Action movie title | Troll with a Vengeance |
| horrortitle | Horror movie title | Bath-Time in Dwarf Village |
| comedytitle | Comedy movie title | Paladin Academy VII |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| actionseen | Action movie seen today | 0 |
| horrorseen | Horror movie seen today | 0 |
| comedyseen | Comedy movie seen today | 0 |
| matinee | Currently matinee time | 0 |
| concessionbought | Snack bought (1–4) | 0 |

## Hooks
- `newday` – resets the films and snack, sets matinee.
- `changesetting` – follows a village rename.
- `village` – theater link when open.
- `village-desc` – now-showing / closed notice.

## Database & files
None.

## Notes
- Economically the films are a daily source of one cheap gem, one extra turn and about 125 gold per player, in every village by default.
- Every hook call (including every village page) re-reads and may re-save the seven title/menu settings.
- Defines a global function `formatmovietime()`, which could clash with another module.
- The film pages do not check opening hours, but they are only reachable from the lobby (forced navigation).
- The comedy "not enough gold" message names the action film.
