# Casper RPS Game - Haunted House

`classic-lotgd/wc_casper.php` · **Category:** Winter · **Version:** 1.2 · **Author:** Robert, incorporated and edited by KainStrider
**Requires:** None declared (reached only from `wintercastle`)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A rock-paper-scissors game against Casper the ghost in the Winter Castle cellar. Purely for fun: no stakes, but wins and draws are announced in the news.

## Resurrection compatibility
**Not planned for conversion.** It is part of the seasonal Winter Castle, and I'm not offering seasonal modules on Resurrection Enhanced.

## What it does
- Reached from `wintercastle` (cellar, "The Left Room", "Speak To Casper", `op=playgame`).
- The player picks Rock, Paper or Scissors; Casper picks at random (1 in 3 each). Results are win, lose or draw. There is also a rules page.
- Wins, draws and (for Scissors only) losses add a news line.
- Gold betting code exists but is switched off (`$money = 0`, `$cost = 0` hard-coded).
- Navs return to `wintercastle&op=hbleftroom`.

## Settings
None.

## Player preferences
None.

## Hooks
- `shades` – registered, but the link it would add (to a `casper` module) is commented out, so it does nothing.

## Database & files
None.

## Notes
- No limit on games, so the news can be flooded with "locked in battle with Casper" lines.
- The `op=""` branch outputs text without `page_header()`.
- Converted from the Haunted House / graveyard version; some news lines still say "Winter Castle" with different colours.
