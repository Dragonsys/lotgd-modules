# Ramius is Pleased

`classic-lotgd/ramiuspleased.php` · **Category:** Graveyard · **Version:** 1.0 · **Author:** CortalUX
**Requires:** None
**Source:** ramiuspleased.zip from dragonprime-reborn.ca

## Summary
An admin-switchable "Ramius is pleased" mode. While on, every third forest death on the server earns the next player who enters the Mausoleum a free resurrection, and (optionally) graveyard victories double the player's favour for the rest of the day.

## What it does
- Only active while the `pleased` setting is on.
- **Forest deaths:** each forest defeat by any player increments the server-wide `count`. At 3, a news item says Ramius will resurrect the next visitor.
- **Mausoleum:** when `count` is 3 or more, the next player entering the Mausoleum is redirected to a "Resurrection" page, `count` is reset to 0, a news item is posted, and "Continue" leads to `newday.php?resurrection=true`.
- **Favour doubling** (if `favor` is on and `count` < 3): after each graveyard fight win, the player's favour is doubled and `ttoday` counts how many times. On the next new day the favour is halved that many times to undo it (minimum 0).

## Settings
| Setting | Description | Default |
|---|---|---|
| pleased | Is Ramius pleased? | 0 |
| favor | Allow increase of favour? | 0 |
| count | Count so far (forest deaths) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| ttoday | Times favour was doubled today | 0 |

## Hooks
- `mausoleum` — redirects to the free resurrection.
- `footer-graveyard` — doubles favour after a graveyard victory.
- `battle-defeat` — counts forest deaths.
- `newday` — undoes the favour doubling.

## Database & files
None. `modules/ramiuspleased/readme.txt` only covers copying the file and activating it.

## Notes
- The file starts with the short open tag `<?`; on servers with `short_open_tag` off (the modern default) the code is printed instead of run.
- Favour doubling compounds: several graveyard wins in a row multiply favour by 2, 4, 8…, enough to buy resurrection and other favour items before the new-day reset. Favour spent before the reset is not undone, so it can still be exploited.
- The doubling checks `$op==0` against the global `$op`; on PHP 8 an empty string no longer equals 0, so doubling stops working there.
- `ramiuspleased_run()` calls `page_footer()` twice (the second never runs).
