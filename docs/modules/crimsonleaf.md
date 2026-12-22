# Find the crimson leaf clover!

`classic-lotgd/crimsonleaf.php` · **Category:** Gypsy · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** inventory 1.0
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A monthly PvP "capture the item" contest: one unique Crimson Leaf Clover item exists, it changes hands in PvP, and whoever holds it at the end of the month is recorded as winner. In the last week of the month the holder can be attacked even when normally protected.

## Resurrection compatibility
**Not planned for conversion.** It only matters with the Inventory system (`inventory`), which is not converted.

## What it does
- **Install**: inserts the quest item "Crimson Leaf Clover" into the inventory `item` table (unique for server and player).
- **Gypsy**: "Ask about the Crimson Leaf Clover" – the Gypsy names the current holder (or "YOU!"). If nobody holds it, the asking player receives it. Also shows time left when in the final week.
- **PvP**:
  - Winning against the holder moves the clover to the winner, and the victim gets a mail.
  - If the holder attacks someone and loses, the defender gets the clover and a mail.
- **Final week** (last 7 days of the month), on the PvP list page:
  - Holders see a warning that everyone can attack them now.
  - Other players in the same location (or if the holder's location is blank) get "Attack the Crimson Leaf Clover-holder" if the holder is dead or has more DKs than the attacker. This starts a PvP fight directly.
- **Month end**: the first PvP page view after the final week deactivates the module, records the holder as that month's winner, and mails them that a reward will follow.
- **Login page**: shows the current owner; during the final week also the time left.
- **Superuser grotto**: on the 1st of the month, megausers get "Reset Crimson Leaf Clover", which deletes the clover from all inventories.

## Settings
| Setting | Description | Default |
|---|---|---|
| winners | Winners recorded (serialized, view only) | (empty) |
| race | Are we in the hot phase (view only) | (empty) |

## Player preferences
None.

## Hooks
- `gypsy` (priority 50) – ask nav.
- `pvpwin`, `pvploss` – move the clover and send mails.
- `index` (priority 51) – owner and countdown on the login page.
- `header-pvp` – final-week attack nav, month-end wrap-up.
- `superuser` – reset nav.

## Database & files
Inserts into `item`; reads `inventory`, `item`, `accounts`. Uses `modules/inventory/lib/itemhandler.php` (copied from Shinobi Legends).

## Notes
- The final-week attack builds the PvP target itself and jumps to `pvp.php?op=fight`, bypassing core's normal target checks (online status, recent-PvP protection, level range).
- The Gypsy gives the clover to whoever asks when nobody has it, but its text implies only players with 0 DKs get it; the DK check only affects the message.
- `winners` is read as a string and immediately replaced with an empty array, so only the latest winner is ever kept.
- The module turns itself off at month end; an admin must reactivate it (and normally reset the clover) for the next month.
- The install insert uses the bare table name `item` (no `db_prefix()`), and reinstalling inserts a second item row.
- `array_shift(modulehook(...))` passes a function result by reference (notice on PHP 7+).
- The reset op does not check superuser rights again; it trusts the links that lead to it.
