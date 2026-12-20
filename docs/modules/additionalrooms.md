# Dwelling additionalrooms

`classic-lotgd/additionalrooms.php` · **Category:** Dwellings · **Version:** 20060210 · **Author:** Christian Rutsch
**Requires:** dwellings 20060105, inventory 2.0
**Source:** additionalrooms.zip from dragonprime-reborn.ca

## Summary
Adds an "Interior Designer" shop where dwelling owners buy extra rooms (inventory items of class "Rooms"). Each room becomes a separate chat area inside the dwelling. It needs the Dwellings and Inventory modules. The purchase form trusts a client-side price.

## What it does
- **Village nav** "Interior Designer" (market section) in `location`.
- **Buy Something:** lists items of class "Rooms" through the inventory shop nav. Picking one shows its price and an "OK!" form; the player then chooses which of their dwellings (status 1) to attach it to, limited by the type's `maxrooms`.
- Paying deducts the gold and gems, raises the dwelling's `currentrooms`, and adds the room item to the player's inventory linked to the dwelling.
- **Inside a dwelling:** each room is listed under "Rooms" as "Enter <room>". The room page shows the item description and a commentary area (`rooms-<invid>`).
- **Dwelling management:** "Manage rooms" lets the owner tear down rooms, which removes the item and lowers `currentrooms`.
- **Install** adds two sample rooms: Small kitchen (5000 gold, 10 gems) and Sleeping Room (25000 gold, 50 gems).

## Settings
| Setting | Description | Default |
|---|---|---|
| location | Where the shop is | (none set) |

## Player preferences
None.

Dwelling-type prefs (`prefs-dwellingtypes`):

| Preference | Description | Default |
|---|---|---|
| maxrooms | Rooms that can be added to this dwelling type | 1 |

Dwelling prefs (`prefs-dwellings`):

| Preference | Description | Default |
|---|---|---|
| currentrooms | Rooms attached to this dwelling | 0 |

## Hooks
- `dwellings-manage`: "Manage rooms" nav.
- `dwellings-inside`: room links.
- `village`: shop nav.

## Database & files
Uses the inventory module's `item` and `inventory` tables and the `dwellings` table. Uses `lib/itemhandler.php` (inventory) and `modules/dwellings/func.php`.

## Notes
- **Security:** the price is sent as hidden POST fields (`gold`, `gems`) in the "OK!" form, copied into the next link, and charged as given. A player can edit them to 0, or to negative numbers to gain gold and gems, and get any room free.
- If `add_item` fails, the player has already been charged and `currentrooms` already raised.
- The "To which of your dwellings…" message is printed inside the dwelling loop: once per dwelling, and not at all if the player owns none.
- The `description` field ("Forces dwelling owners to maintain their dwellings") was copied from another module and is wrong.
- `location` has no default value. Set it, or the shop never appears.
