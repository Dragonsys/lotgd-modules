# Wild Pets

`classic-lotgd/wildpets.php` · **Category:** Pets · **Version:** 2.1 · **Author:** Eth
**Requires:** petshop (Pet Editor v3.8)
**Source:** wildpets.zip from dragonprime-reborn.ca

## Summary
An add-on for Eth's pet shop: a forest event where the player meets a wild animal and may tame it as a free pet. Installs seven wild animals into the pet table.

## Resurrection compatibility
**Not planned for conversion.** A forest event for taming wild animals as pets. The pet shop it belongs to is not planned, so this one is left out too.

## What it does
- Forest event with chance `petchance` (default 20). A random "wild" pet (breed 2) the player's dragon kills qualify for is described in one of four scenes. Choices: **Approach Animal** or **Leave Alone**.
- Approaching when the player already has a pet: the animal runs off.
- Otherwise (roll 1–4): 1–2 it is tame; the player can keep it, name it and pick its gender (a blank name becomes "Socks"). The pet's stats are copied into the `petshop` prefs and its charm bonus is added to the player's charm; a news entry is posted. 3: it runs away. 4: it bites, -15% of current hitpoints (never below 1).
- **Install**: on first install it inserts seven pets into the `pets` table: Fox, Golden Fox, Wild Ferret, Feral Cat, Wild Dog, Wombat, White Rabbit (some need 1–4 dragon kills; the cat and dog can attack in battle).

## Settings
| Setting | Description | Default |
|---|---|---|
| petchance | Chance of finding a wild pet (0–100) | 20 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| petid | ID of the pet found | 0 |

## Hooks
- Event hook `forest`: chance `petchance`, fixed at install time.

## Database & files
- Inserts rows into the `petshop` module's `pets` table (not removed on uninstall). The INSERTs give values by position, so they fail if the table's column layout differs from Petshop v3.x.
- Readme: `modules/wildpets/readme.txt`.

## Notes
- `petchance` is copied into the event hook only at install, so changing it later has no effect until the module is reinstalled.
- `case forest:` uses a bareword constant, a fatal Error on PHP 8 (works with a notice on PHP 7).
- `wildpets_dohook()` does not return `$args` (no hooks are registered, so this is harmless).
