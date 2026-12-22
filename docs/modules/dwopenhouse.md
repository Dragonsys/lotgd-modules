# Dwelling Open House Policy

`classic-lotgd/dwopenhouse.php` · **Category:** Dwellings · **Version:** 0.0.4 · **Author:** MarcTheSlayer, idea from Contessa
**Requires:** dwellings 1.0
**Source:** Dwellings__dwopenhouse_v0.0.4.zip from dragonprime-reborn.ca

## Summary
Lets a dwelling owner buy (with donation points) an "open house" policy so that anyone can walk in without a key. Coffers, key return and sleeping stay restricted to the owner and key holders, and the owner can mute non-key-holders in the chat.

## What it does
- **Buying the policy**: costs `cost` donation points (default 200) at the Hunter's Lodge ("Open House Policy" under Use Points, listing the player's eligible dwellings) or from a link in Dwelling Management. Only allowed where the city pref `allowopen` and the type pref `canopen` are on. If `cost` is 0, every dwelling can be opened for free.
- **Owner controls**: "Open House Policy" in Management toggles Open (anyone can enter) and Mute (non-key-holders cannot post in the dwelling chat, default on).
- **Visitors**: the hamlet lists all open dwellings in the current village with an "Open" link, and the registry shows "Open House" next to them. Inside, visitors without a key do not get Coffers, Turn in Key, Log Out or Management, and their location is reset to the village.
- **Hamlet**: a "Dwellings Open Policy" page explains the rules and shows which locations allow dwellings/open houses and which types can be opened; megausers get links to edit those prefs.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Donation points to buy the policy (0 = free for all) | 200 |
| show | Show open dwellings even when the policy is no longer allowed | Yes |

## Player preferences
None. Object prefs:

| Preference | Description | Default |
|---|---|---|
| allowopen (city) | Allow open dwellings in this location | Yes |
| canopen (dwelling type) | Can this type be opened | Yes |
| paid (dwelling) | Has this dwelling paid for the policy | – |
| open (dwelling) | Is it currently open | – |
| mute (dwelling) | Mute non-key-holders in chat | Yes |

## Hooks
- `dwellings` (priority 85) – list of open dwellings and policy info link.
- `dwellings-inside` – restricts visitor navs.
- `dwellings-list-interact` – "Open House" link in the registry.
- `dwellings-manage`, `dwellings-management` – policy controls and status.
- `insertcomment` – mutes non-key-holders.
- `lodge`, `lodge_incentives`, `pointsdesc` – Lodge purchase entries.

## Database & files
Uses `module_objprefs`, `dwellings`, `dwellingkeys`, `cityprefs`.

## Notes
- When `cost` is 1, the code uses an undefined `$point` array, so the "point" label is empty.
- The policy page reads a `dwellings` city pref `allow` that the Dwellings core does not define, so "Build Here" may always show No.
- The purchase confirmation doesn't check that the player owns the dwelling. It trusts that players only get there through the game's navigation.
