# Additional Payment Methods

`classic-lotgd/addpayment.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Rolland
**Requires:** None
**Source:** Module Packs__modules_all.zip from dragonprime-reborn.ca

## Summary
Adds a Lodge page telling players how to donate by post (cheque or cash) to an address the admin enters.

## Resurrection compatibility
**Not planned for conversion.** Its text was written for one other server.

## What it does
- Adds "Additional Payment Methods" under "Other Info" in the Hunter's Lodge.
- The page shows the configured name and address and asks donors to include their username. Points are then credited by hand by the admin.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name | (empty) |
| street | Street and house number | (empty) |
| town | Town/City | (empty) |
| state | State/County | (empty) |
| code | Postal/Zip code | (empty) |
| country | Country | (empty) |

## Player preferences
None.

## Hooks
- `footer-lodge`: adds the nav.

## Database & files
None.

## Notes
- The module sets `allowanonymous`, so anyone with the URL can view the postal address, including logged-out visitors.
