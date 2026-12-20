# Additional Keys

`classic-lotgd/additionalkeys.php` · **Category:** Dwellings · **Version:** 1.1 · **Author:** Sixf00t4, modified by Duena
**Requires:** dwellings 20051118
**Source:** Dwellings__dwellings0.zip from dragonprime-reborn.ca

## Summary
An add-on for the Dwellings pack that lets owners buy extra keys for their dwelling at a "Keymaker", raising its key limit.

## What it does
- On the dwelling management page, adds "Keymaker" under "Management" if the dwelling's type has `keys` enabled.
- The Keymaker states the price (`keygoldcost` gold, `keygemcost` gems, `keydonationcost` donation points, set per dwelling type) and asks "Yes". If the player can pay, the dwelling's `addkeys` count rises by 1 and the costs are deducted. Donation points are charged by raising `donationspent`.
- On every `dwellings-maxkeys` call, the dwelling's `addkeys` is added to its maximum key count.

## Settings
None.

## Player preferences
None.

Dwelling-type prefs (`prefs-dwellingtypes`):

| Preference | Description | Default |
|---|---|---|
| keys | This dwelling type sells extra keys | No |
| keygemcost | Gems per extra key | 0 |
| keygoldcost | Gold per extra key | 0 |
| keydonationcost | Donation points per extra key | 50 |

Dwelling prefs (`prefs-dwellings`):

| Preference | Description | Default |
|---|---|---|
| addkeys | Additional keys this dwelling has | 0 |

## Hooks
- `dwellings-maxkeys`: adds `addkeys` to `maxkeys`.
- `dwellings-manage`: adds the Keymaker nav.

## Database & files
Uses Dwellings object prefs only.

## Notes
- The purchase is not written to the debug log.
- It does not check that the player owns the dwelling; it relies on reaching it from the dwelling's management page.
- The `blocknav()` call in the manage hook passes a label as the link, so it does nothing.
