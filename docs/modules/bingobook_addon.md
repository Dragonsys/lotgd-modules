# Bingo Book Addon

`classic-lotgd/bingobook_addon.php` · **Category:** Mail · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** bingobook 1.0
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Lets players bribe the bartender for information about other players' Bingo Books: who has them listed, what was written about them and when.

## Resurrection compatibility
**Not planned for conversion.** It needs `bingobook`, which is not planned.

## What it does
- After a successful bartender bribe, adds **Ask about Bingo Book**. The bartender offers:
  - **Who has me in his bingo book?** – lists everyone who has the player in their book.
  - **Check comment** – search a player by name; if that player has you in their book, shows the comment they wrote about you.
  - **Check entrydate** – same search; shows the date you were added.
- No extra cost beyond the bribe.

## Settings
None.

## Player preferences
None.

## Hooks
- `bartenderbribe` – adds the nav.

## Database & files
- Reads the `bingobook` table through `modules/bingobook/func.php`.

## Notes
- The `bartenderbribe` hook is not fired by the stock 1.1.x inn bartender code in this workspace; it was likely a Shinobi Legends core addition, so the entry nav may never appear.
- **Security:** the player-typed search name (POST `user`) goes unescaped into a `LIKE` clause (SQL injection).
- `ac` from the URL goes unquoted into SQL; it comes from the links the page offers.
- Its helper functions are named `bingobook_showform` etc., in the `bingobook_` namespace of the other module.
