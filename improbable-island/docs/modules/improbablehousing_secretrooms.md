# Improbable Housing: Secret Rooms

`improbable-island/modules/improbablehousing_secretrooms.php` · **Category:** Housing · **Version:** 2010-07-20 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None declared (needs improbablehousing and II's commentary-command core)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A donator feature for Improbable Housing: dwelling owners spend supporter points to add a hidden room that has no nav link and is entered by typing a trigger phrase (in capitals) into the room's chat. Needs improbablehousing and the `commentarycommand` hook from Improbable Island's commentary code, which stock core lacks.

## What it does
- In any dwelling room, players with key level 100 (owner, master key, or the housing `superuser` pref) see **Donator Features > Build a Secret Room**.
- Buying costs `cost` supporter points (`donation - donationspent`, default 500) and adds a hidden room branching from the current one, with trigger phrase `SECRET` and a default "can't get in" message. The purchase is logged in `purchaselog`.
- Inside a secret room, the owner sees **Manage this room's trigger phrases**: edit, blank out or add phrases (ten new boxes per save); phrases are stored upper-cased.
- **Using it**: when a player posts an all-caps chat command in a dwelling room, the module checks hidden rooms branching from the current room (and the room it was entered from) for a matching trigger. If the player may enter (locks/keys as in improbablehousing) they are redirected into the room; otherwise the room's `lockreject` text is shown.
- Owners (key 100) still see secret rooms as navs marked "(secret)" (handled by improbablehousing).

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Cost in donator points for a Secret Room | 500 |

## Player preferences
None.

## Hooks
- `commentarycommand` – matches chat commands against trigger phrases (only when `hid` is in the URL).
- `improbablehousing_interior` – Build / Manage navs.

## Database & files
Writes to improbablehousing's room data and inserts into `purchaselog` (an II table, not created here).

## Notes
- Needs improbablehousing, II's commentary command system (raises `commentarycommand`, see also commentarycommands_flavour) and II's donation `purchaselog` table.
- The "Return" link to the room the player came from is also treated as a trigger target, but only if that room has triggers (normally only secret rooms do).
- The `lockreject` text cannot be edited even though the manage page says it can.
- Phrases are written back into `value="..."` attributes unescaped, so a phrase containing a double quote breaks the form.
- The Save button's `<input>` tag is missing its closing `>`.
