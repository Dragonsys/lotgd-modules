# Shacks as dwellings

`classic-lotgd/dwshacks.php` · **Category:** Dwellings · **Version:** 20060120 · **Author:** Sixf00t4
**Requires:** dwellings 20060105
**Source:** Dwellings__dwellings0.zip from dragonprime-reborn.ca

## Summary
Adds shacks, the cheapest dwelling type, to the Dwellings system. By default shacks are public: anyone can walk in from the registry.

## What it does
- On install, registers `dwshacks` in `dwellingtypes` and stores its type id.
- In hamlets where the city pref `showdwshacks` is on, adds a description and, if limits allow and the player has `dkreq` (default 1) DKs, an "Establish a Shack" link. Default cost 2500 gold, 3 gems and 10 turns.
- When `maxkeys` is the magic value 123456789 (the default), shacks are public: the registry shows a "Tresspass" link for each occupied shack, and Key Management is hidden from the owner.
- Adds a "Shacks" filter to the Dwellings Registry.

## Settings
| Setting | Description | Default |
|---|---|---|
| dwname | Display name | shack |
| dwnameplural | Plural display name | shacks |
| globallimit | How many allowed globally (0 = unlimited) | 0 |
| goldcost | Cost in gold | 2500 |
| gemcost | Cost in gems | 3 |
| turncost | Turns to build | 10 |
| maxkeys | Max keys per shack (123456789 = public entry) | 123456789 |
| ownersleep | Enable sleeping for owner | No |
| othersleep | Enable sleeping for others | No |
| maxsleep | Max sleepers | 1 |
| dkreq | DKs before this type is visible | 1 |
| typeid | Type number in the db (view only) | 0 |
| enablecof | Enable coffers | Yes |
| maxgold | Max gold stored (0 disables) | 50 |
| maxgems | Max gems stored (0 disables) | 0 |
| goldxfer | Gold limit per coffer transaction (per level) | 25 |
| gemsxfer | Gem limit per coffer transaction | 2 |

## Player preferences
None. City prefs (`prefs-city`):

| Preference | Description | Default |
|---|---|---|
| showdwshacks | Allow shacks here | Yes |
| loclimitdwshacks | Total shacks allowed here (0 = unlimited) | 0 |
| userloclimitdwshacks | Shacks per person here (0 = unlimited) | 1 |

## Hooks
- `dwellings` – hamlet text and "Establish" link.
- `dwellings-manage` – hides Key Management for public shacks.
- `dwellings-list-type` – registry filter link.
- `dwellings-list-interact` – "Tresspass" link on public shacks.

## Database & files
Inserts/deletes its row in `dwellingtypes`.

## Notes
- In a public shack anyone who trespasses also sees the coffers link (if coffers are enabled), so they can withdraw from the coffers within the daily and per-transaction limits.
- Two settings keys are the empty string `""` (both notes), so only the second note is shown.
