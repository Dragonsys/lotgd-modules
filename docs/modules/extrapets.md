# Extra Pets

`classic-lotgd/extrapets.php` · **Category:** Pets · **Version:** 1.2 · **Author:** Eth
**Requires:** petshop (Pet Shop v3.8)
**Source:** extrapets.zip from dragonprime-reborn.ca

## Summary
One-shot installer that adds 30 extra pets to Eth's Pet Shop and then uninstalls itself. It has no gameplay of its own.

## Resurrection compatibility
**Not planned for conversion.** All it does is install 30 more pets into the pet shop, which is not planned, and it has no gameplay of its own.

## What it does
- On install, if the `pets` table exists, inserts 30 pets (e.g. Gray Ferret, White Rabbit, rats, lizards, parrots, cats, dogs such as Border Collie, Mastiff, Doberman, and exotic ones like Bengal Tiger for 25,500 gold and Phoenix for 35,000 gold). Some dogs, hawks and big cats have combat stats.
- Then calls `uninstall_module("extrapets")` so it cannot add the pets twice; the pets stay in the database. The file can be deleted afterwards.
- The readme (`modules/extrapets/readme.txt`) suggests adjusting each pet's price and upkeep to suit your server (done in the Pet Shop editor).

## Settings
None.

## Player preferences
None.

## Hooks
None.

## Database & files
Inserts rows into the Pet Shop's `pets` table using positional `VALUES (...)` (20 columns), so it only works with the matching petshop table layout. Readme in `modules/extrapets/readme.txt`.

## Notes
- If installed again (for example after re-uploading the file), it adds all 30 pets a second time.
- If the `pets` table does not exist, install silently does nothing and the module stays installed.
- The file `require`s `common.php` at the top.
