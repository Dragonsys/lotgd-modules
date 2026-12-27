# Clan Mail

`classic-lotgd/clanmail.php` · **Category:** Clan · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Lets a clan leader send one mail to every clan member for a gold fee.

## Resurrection compatibility
**Not planned for conversion.** A paid mass mail to every clan member. `clannews` and the clan hall already cover telling the clan things, so this adds little.

## What it does
- **Clan hall**: leaders (rank Leader or higher) see "Clan Mail Access".
- The start page shows the cost: `mailcostgold` × member count (applicants excluded, cached for 10 minutes), at least 10 gold. "Write a new mail" is only offered if the player has that much gold.
- The write page has subject and body fields (body limited to the core `mailsizelimit`), a live character counter, and **Preview** / **Send** buttons.
- **Send** mails every member above applicant rank (including the sender) from the leader's account and then deducts `recipients × mailcostgold` gold.

## Settings
| Setting | Description | Default |
|---|---|---|
| mailcostgold | Cost multiplier (cost = members × multiplier) | 10 |

## Player preferences
None.

## Hooks
- `clanhall` – nav for leaders.

## Database & files
Helper `modules/clanmail/case_run.php` holds the pages. Sends via core `systemmail()`.

## Notes
- Gold is not checked again when sending: the form posts back to itself, so a leader can send repeatedly and go into negative gold.
- The subject is echoed back into the form's `value='…'` attribute without escaping (self-only HTML injection in the preview).
- The member count on the start page excludes `acctid != clanid` (should be the sender's acctid), so the shown price can differ slightly from what is charged.
- The run pages do not check clan rank again; they trust the links that lead to them.
