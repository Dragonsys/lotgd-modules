# Minesweeper

`classic-lotgd/minesweeper.php` · **Category:** Games · **Version:** 1.2.8 · **Author:** Simon Welsh
**Requires:** None (needs the PEAR `HTML_AJAX` package on the server, or falls back to a remote script)
**Source:** minesweeper.tar.gz from dragonprime-reborn.ca

## Summary
A classic Minesweeper game played in the village for forest turns, with gold rewards and best-time Hall of Fame lists. The AJAX part runs outside LotGD's navigation checks and is easy to cheat; not recommended on a live server without fixes.

## What it does
- **Mine Sweeper Parlour** in the village market nav. Three boards: Beginner 9x9 with 10 mines, Intermediate 16x16 with 40 mines, Expert 30x16 with 99 mines. Each costs `ffcost`, 2 x `ffcost` or 3 x `ffcost` forest turns.
- Squares are revealed by AJAX calls to `modules/minesweeper/check-mine.php`; empty squares auto-reveal their neighbours. Mines cannot be flagged. JavaScript is required.
- **Win**: time in seconds is compared to the player's best for that board; a new best restores the turns spent (if `highturn`). Gold reward = floor(sqrt(safe squares)) x `reward` - time + best time, minimum `reward`.
- **Lose**: with `chance` percent probability the `mine` penalty applies: none, lose all gold on hand, maim (HP to 1 and lose gold), or die (lose gold, go to the shades).
- A "force quit" link (only accepted when coming from badnav.php) refunds the turns and resets the game.
- **My highscores** page and Hall of Fame lists (Beginner, Intermediate, Expert; fastest/slowest) linked from the HoF.
- Each player picks a tile size (24, 32 or 44 px) in preferences.

## Settings
| Setting | Description | Default |
|---|---|---|
| ffcost | Base forest fights to play | 1 |
| highturn | Get turns back for a new highscore | 1 |
| reward | Gold reward (multiplied by sqrt of safe squares) | 5 |
| mine | Penalty when a mine is clicked (None / Lose on-hand gold / maim / die) | (none set; 0 = None) |
| chance | Percent chance the penalty applies | 15 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| begin | Beginner highscore (seconds) | 0 |
| inter | Intermediate highscore | 0 |
| exper | Expert highscore | 0 |
| current | Currently playing (None / beginner / intermediate / advance) | (none) |
| user_grid | Tile set (24x24 / 32x32 / 44x44) | 32 |

## Hooks
- `village` – parlour link.
- `footer-hof` – the three Mine Sweeper HoF links.

## Database & files
No tables; game state is stored in the PHP session (`$session['minesweeper']`). Files: `modules/minesweeper/run/case_*.php` (pages), `func.php`, `beginner.php`/`intermediate.php`/`expert.php` (board setup), `check-mine.php` (AJAX endpoint, loaded directly by the browser), `server.php` (HTML_AJAX server), `display_table.php` (HoF table), and tile images under `modules/minesweeper/images/24|32|44/`. The `._*` files are Mac resource-fork junk and can be deleted. If `HTML/AJAX/Server.php` is not installed, the play page loads `http://lotgd.simon.geek.nz/modules/minesweeper/server.php?client=HTML_AJAX` from the author's site.

## Notes
- **Security / cheating:** `check-mine.php` is requested directly, not through `runmodule.php`, so forced navigation does not protect it and its `x`/`y` values are fully player-controlled. It only checks `x+1 > width` and `y+1 > height`, so negative or non-integer coordinates count as new safe squares and decrement the safe-square counter; requesting enough fake squares "wins" the game instantly, giving a near-zero record time, the turn refund and gold. Hitting a mine also does not end the game for requests carrying `&force`, and the win page does not check `isDead`, so a lost game can be continued to a win.
- The raw `x` value is echoed into a `<script>` block when an empty square is revealed, a reflected script-injection risk via a crafted link.
- Loading JavaScript from a third-party domain (the fallback above) lets whoever controls that domain run script in players' sessions; install HTML_AJAX locally or remove the fallback.
- The losing penalty temporarily sets the global `mine` setting to 0 and back, which can race with other players finishing at the same time.
- PHP compatibility: `split()` in `check-mine.php` (removed in PHP 7); `mktime()` with no arguments fails on PHP 8.
- The parlour note says Expert has 90 mines; the board actually has 99. The operation names are misspelled (`finsihedWon`/`finsihedLose`) consistently, so they work.
