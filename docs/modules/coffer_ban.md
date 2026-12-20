# Dwellings Coffer Ban

`classic-lotgd/coffer_ban.php` · **Category:** Dwellings · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** None (an add-on for the Dwellings module)
**Source:** coffer_ban.zip from dragonprime-reborn.ca

## Summary
Lets a dwelling owner stop specific key holders from using the dwelling's coffers, with a mailed reason.

## What it does
- **Dwelling management** (if the dwelling type allows it, `allow-ban`): "Coffer Ban" lists every other key holder of the dwelling with Ban or Remove links.
- **Ban**: the owner types a reason, which is mailed to the player ("<owner> has issued a coffer ban!"), and the player is added to the dwelling's ban list.
- **Remove**: takes the player off the list (no mail).
- Inside the dwelling, a banned player's "coffers" nav is blocked.
- When a dwelling is sold, its ban list is cleared.

## Settings
None.

## Player preferences
None. Object prefs:

| Preference | Description | Default |
|---|---|---|
| banlist (prefs-dwellings) | Serialized list of banned account ids | empty |
| allow-ban (prefs-dwellingtypes) | Does this dwelling type allow coffer banning? | 1 |

## Hooks
- `dwellings-sold`: clears the ban list.
- `dwellings-inside`: blocks the coffers nav for banned players.
- `dwellings-manage`: adds the "Coffer Ban" nav.

## Database & files
Reads `dwellingkeys` and `accounts`; stores the list as a dwellings objpref.

## Notes
- Only the nav is blocked; the Dwellings coffers page itself is not checked, so it relies on forced navigation.
- `run` does not check that the user owns the dwelling; it relies on the management nav.
- Leftover `debug($banlist)` prints the list for superusers with debug output.
