# Grog House

`classic-lotgd/groghouse.php` · **Category:** Village · **Version:** 1.0 · **Author:** Text by John M: Code by Shannon Brown
**Requires:** drinks 1.1
**Source:** groghouse.zip from dragonprime-reborn.ca

## Summary
A pirate-themed tavern in one village that sells two drinks which heal a little, give a short attack buff and raise drunkenness (tracked by the core `drinks` module).

## Resurrection compatibility
**Not planned for conversion.** A pirate-text copy of `holidayhotel`, which has the same two-drink bar with every name as a setting.

## What it does
- Link "The Grog House" in the tavern section of the village set by `groghouseloc`.
- One-eyed Jake refuses to serve players whose drunkenness (drinks module pref) is above the drinks module's `maxdrunk`.
- **Grog** (`price`, default 5 gold): hitpoints x1.07, buff "Up Spirits!" (10 rounds, attack x1.04), drunkenness +30.
- **Jake's Home Brewed Rum** (`cprice`, default 10 gold): hitpoints x1.15, buff "Yo Ho Ho" (10 rounds, attack x1.15), drunkenness +50.
- Not enough gold: Jake frowns and sends you away.
- The HP multiplier works on current HP and can push it above max HP.

## Settings
| Setting | Description | Default |
|---|---|---|
| price | Cost per grog pint | 5 |
| cprice | Cost per rum bottle | 10 |
| groghouseloc | Village where the Grog House appears | game's village name |

## Player preferences
None (reads and writes the `drunkeness` pref of the `drinks` module).

## Hooks
- `village`: adds the link in the configured village.
- `changesetting`: follows a rename of the village.

## Database & files
None.

## Notes
- The drunkenness limit is only checked before the drink links are shown, so a player just under the limit can end up to 50 points over it.
- `$city` is read from a non-existent setting and never used.
