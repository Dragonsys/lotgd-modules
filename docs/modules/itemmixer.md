# Item Mixer

`classic-lotgd/itemmixer.php` · **Category:** Items · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A crafting workshop: players who own recipe items and the listed ingredients can forge a new item for gold. Built on the Shinobi Legends inventory module; recipes and ingredients must be set up by the admin in the database.

## What it does
- Adds "<owner>'s Workshop" to the market nav of the Kirigakure village.
- **Main page:** lists the recipe items the player carries (inventory class "Recipes").
- **Review your recipes:** pick a recipe to see its description and ingredient list.
- **Check what you can forge:** lists recipes for which the player has all ingredients. Each costs `round(recipe DKs × modificator) + 99` gold; recipes whose item requires more dragon kills than the player has are shown but not offered.
- **Forge:** takes the gold, removes the ingredients and adds the item whose id is stored in the recipe item's `customvalue`. The recipe itself is kept and can be reused.

## Settings
| Setting | Description | Default |
|---|---|---|
| owner | Name of the owner (female) | `` `jT`&emari `` |
| modificator | Cost multiplier: recipe DKs × X + 99 = cost (0.5–200) | 100.0 |

## Player preferences
None.

## Hooks
- `village-Kirigakure` (priority 50) – adds the workshop link (the dohook switches on a misspelled variable, so it always runs the default branch).

## Database & files
- Creates table `itemmixer_components` (recipeid, itemid, quantity): which items and how many each recipe needs. Dropped on uninstall. There is no admin editor; fill it with SQL.
- Uses `item`/inventory tables through `modules/inventory/lib/itemhandler.php` (Shinobi Legends inventory helper).

## Notes
- Needs the `inventory` module (not declared in "requires") and recipe items in class "Recipes" whose `customvalue` is the result item id.
- The ingredient query uses the table name `itemmixer_components` without `db_prefix()`, so it fails on servers with a table prefix.
- The forge step doesn't check ingredients, gold or DKs again; the nav from the check page is the only guard.
- The recipe viewer accepts any recipe id from the form, so a player can view the ingredients of recipes they do not own (information only).
- The `cost` value in the forge link is ignored (cost is recomputed).
