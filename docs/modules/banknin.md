# Bank Ninja

`classic-lotgd/banknin.php` · **Category:** Forest · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Adds a forest nav to deposit all gold on hand into the bank for a percentage fee, a limited number of times per day.

## Resurrection compatibility
**Not planned for conversion.** It deposits gold from the forest for a fee, which skips the walk to the bank that makes carrying gold a risk. The converted copy is removed.

## What it does
- In the forest, under **Banking**, shows "Deposit N gold (Fee F gold, U uses left)", where N is gold on hand minus the fee (`fee` %, default 5, rounded down) and U is `uses` (default 99) minus today's uses.
- Clicking it adds N to the bank, sets gold on hand to 0, logs it, and counts one use. The forest page then shows "`name` takes your N gold pieces…".
- With no gold or no uses left the nav is shown greyed out.
- New day resets the use counter.

## Settings
| Setting | Description | Default |
|---|---|---|
| uses | How often it can be used per day | 99 |
| name | Name of the ninja | Berta |
| fee | Fee in percent | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| used | How often used today | (empty) |

## Hooks
- `forest` – shows the deposit nav and processes `forest.php?bankop=banknindeposit`.
- `newday` – resets `used`.

## Database & files
None.

## Notes
- The deposit is processed inside the forest hook based on the URL and never checks the uses left again; it counts on the navigation.
- `banknin_run()` is leftover dead code copied from another module (undefined `$days`, `$cost`, typo `$depost`, a "healing discount" text and a link to the lodge). Nothing links to it.
- The greyed "No service left" label is missing its closing parenthesis.
