# UNO

`classic-lotgd/uno.php` · **Category:** Games · **Version:** 1.4.4 · **Author:** Simon Welsh, loosely based on the unobot in #uno and wordpython by Oliver Brendel
**Requires:** playergames 1.0
**Source:** uno.tar.gz from dragonprime-reborn.ca

## Summary
A multiplayer UNO card game played turn by turn through the playergames parlour. Players take turns by clicking their cards; the game ends when someone empties their hand.

## Resurrection compatibility
**Not planned for conversion.** A card game for the `playergames` parlor, which is not planned either.

## What it does
- Registers itself as a game in the playergames parlour, with an entry fee of `fee` gold (default 50), and adds a "How to play" popup link.
- Playergames handles creating games, inviting players and notifying whose turn it is; this module draws the table.
- On the player's turn they see the top card and their hand (7 cards dealt on first view). Clicking a card plays it if it matches the colour or face of the top card.
  - **S** skips the next player, **R** reverses the order, **DT** makes the next player draw 2, **W** and **WD4** let the player pick a colour (WD4 also makes the next player draw 4).
  - With `allowbuild` on, draw cards stack: the next player must play another draw card or draw the total.
- **Draw** takes one card; if it can be played the player may play it, otherwise **Pass**.
- **End UNO** ends the game. The first player with an empty hand is recorded as the winner.
- The FAQ (`op=faq`) explains the rules in a popup.

## Settings
| Setting | Description | Default |
|---|---|---|
| fee | Fee for this game | 50 |
| maxplayers | How many players are allowed (2-10) | 10 |
| minplayers | How many players are necessary (2-10) | 3 |
| gamename | Name of the game in the parlour | UNO |
| allowbuild | Allow draw twos/fours to build up | 1 |

## Player preferences
None.

## Hooks
- `parlorgames`: registers UNO in the playergames list and adds the "How to play" link.

## Database & files
- Game state is stored by playergames (`playergames` table) via its `getdata`/`setdata` functions; this module also updates `players` and `nextturn` there directly.
- Helper files: `modules/uno/run.php` (main game screen), `modules/uno/run_play.php` (playing a card), `modules/uno/func.php` (deck, drawing, rules), `modules/uno/faq.php` (rules popup). `modules/uno/uno.tar_x/` holds an identical extracted copy of those four files.

## Notes
- Sets `override_forced_nav`, but `uno_run` calls `do_forced_nav()` itself for every op except `faq`, so normal nav checking still applies.
- `uno_reverse_players` calls `count()` on a string; on PHP 8 this throws a TypeError, so playing an R card breaks the game there.
- `uno_canplay` checks for a lowercase `w`, but plain wild cards are stored as uppercase `W`, so plain wilds can only be played on a matching colour or face, unlike the FAQ says.
- With `allowbuild` off, a DT card makes the next player draw 4 instead of 2.
- `uno_deal_cards` deals from a copy of the deck, so dealt cards are not removed from the shared deck.
- `uno_draw($id=false, $number, ...)` puts an optional parameter before required ones (deprecated in PHP 8), and `array_shift(explode(...))` raises a notice.
