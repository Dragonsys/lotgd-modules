# Baluski

`classic-lotgd/baluski.php` · **Category:** Forest · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None (uses `ninjamerchant`)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A one-off favour for a single Shinobi Legends player: the account with login "Baluski" or account id 7 gets a forest link that summons the Ninja Merchant event up to 10 times. Not useful on other servers.

## Resurrection compatibility
**Not planned for conversion.** A favour for one Shinobi Legends player (login "Baluski" or account 7) that summons that server's Ninja Merchant.

## What it does
- In the forest, only for the account with login `Baluski` or acctid 7, adds a **Baluski's Thingies** section with "Neji, give me the merchant (N left)!".
- Clicking it increments the `used` counter, sets the player's special event to `module:ninjamerchant` and sends them back to the forest, which starts that event.
- Disappears after 10 uses.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| used | How often used | 0 |

## Hooks
- `forest` – adds the link for the hard-coded account.

## Database & files
None.

## Notes
- Hard-coded to one login and one account id; on any other server it would give that feature to whoever has acctid 7.
- Needs the `ninjamerchant` module (present in the repo) for the event to work.
