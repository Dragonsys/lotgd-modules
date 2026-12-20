# Name Armor or Weapon

`classic-lotgd/nameaw.php` · **Category:** Lodge · **Version:** 1.2 · **Author:** Lord Wolfen (J F Leigh)
**Requires:** None
**Source:** nameaw0.zip from dragonprime-reborn.ca

## Summary
A Hunter's Lodge option ("Wolf Den") that lets players give their current weapon or armor a custom name for donation points.

## What it does
- Adds "Rename Stuff" to the Lodge. The page offers "Rename Armor" and "Rename Weapon", each costing `armcost` points.
- Choosing one deducts the points immediately and shows a text box; submitting sets `weapon` or `armor` name to whatever was typed. The name lasts until the item is replaced (the page says until the next dragon kill).
- Adds a line to the Lodge points description.

## Settings
| Setting | Description | Default |
|---|---|---|
| armcost | Points to name weapon or armor | 25 |

## Player preferences
None.

## Hooks
- `lodge`: nav link.
- `pointsdesc`: points description line.
- (A `referral` case exists in dohook but the hook is never registered.)

## Database & files
None.

## Notes
- Points are subtracted from `donation` (total points ever earned) rather than added to `donationspent`, and the affordability check uses `donation` alone, so players who have already spent points can still buy, and their earned total shrinks.
- Points are taken before the name is entered; leaving the form loses them.
- The typed name is not length-limited, trimmed or checked for color codes or emptiness. It is also put directly into an `output()` format string, so a `%` in the name can break the confirmation message.
- The "Return" link after renaming armor points to `nameaw.php`, which does not exist.
