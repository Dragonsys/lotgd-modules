# Gypsy Addon - Poison Healing

`classic-lotgd/antidote.php` · **Category:** Gypsy · **Version:** 1.0 · **Author:** Seekey - Name Settings Idea by Iori
**Requires:** None (needs some other module that applies the poison buff)
**Source:** antidote.zip from dragonprime-reborn.ca

## Summary
Lets the Gypsy sell an antidote that removes a named "poison" buff and fully heals the player. Only useful if another module applies a buff with that name.

## What it does
- At the Gypsy's tent, a "Healing > Get a Antidote" nav appears when the player has a buff named `buffname` (default `poisonbuff`).
- The gypsy asks `costgems` gems (default 3) and `costgold` gold (default 300). If the player can afford both, "Agreed" removes the buff and restores hitpoints to maximum.

## Settings
| Setting | Description | Default |
|---|---|---|
| costgems | Gems for healing the poison | 3 |
| costgold | Gold for healing the poison | 300 |
| buffname | Name of the bad buff | poisonbuff |

## Player preferences
None.

## Hooks
- `gypsy`: antidote nav when the buff is present.

## Database & files
None.

## Notes
- The module file does `require_once("common.php")` and `lib/http.php` at load time, which is unnecessary inside the game.
- The "agree" step does not check the price again; it counts on the navigation that leads to it.
- Download field reads "Auf Anfrage" (German: "on request").
