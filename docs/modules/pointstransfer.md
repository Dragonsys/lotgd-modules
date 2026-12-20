# Points Transfer

`classic-lotgd/pointstransfer.php` · **Category:** Lodge · **Version:** 1.1 · **Author:** Red Yates
**Requires:** None (accounts for `titlechange` purchases if active)

## Summary
Lets players give some of their donator points to another player from the Hunter's Lodge, optionally anonymously and with a note.

## What it does
Adds "Transfer Points" to the Lodge. The player must have at least `mint` points available (default 25). Available points are the lesser of unspent points and total points minus points used on `titlechange` titles (when that module doesn't deduct points itself).

The player enters an amount, a recipient name (partial, fuzzy match on character name, unlocked accounts only), an anonymous yes/no and an optional note (bold/italic/centre codes stripped). If several names match (up to 50) they pick one from a list; then they confirm. On send, the recipient's total donation points rise by the amount, the sender's total donation points fall by the amount, and the recipient gets a system mail naming the sender (or "Someone") with the note. Both accounts get a `debuglog` entry. Transfers to yourself are refused.

## Settings
| Setting | Description | Default |
|---|---|---|
| mint | Minimum transfer | 25 |

## Player preferences
Form holders, reset each time the Lodge is viewed:

| Preference | Description | Default |
|---|---|---|
| amount | Amount sending | (blank) |
| target | Recipient of points | (blank) |
| anon | Send these points anonymously | (blank) |
| note | Note to send | (blank) |

## Hooks
- `lodge` — adds the nav and clears the form prefs.

## Database & files
None. Updates `accounts.donation` directly.

## Notes
- The `send` step takes the recipient name from POST and puts it into SQL without escaping (`WHERE name='$target'`), so it is open to SQL injection and to sending to a name other than the one confirmed.
- If the posted name matches no account, the sender's points are still deducted and the UPDATE for the recipient fails (empty acctid), so the points are lost.
- Form values are written into HTML inputs without quotes or escaping, so names or notes with spaces or quotes are cut off or break the form.
