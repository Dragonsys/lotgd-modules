# Hikaru's Literature

`classic-lotgd/hiklit.php` · **Category:** Village · **Version:** 2.22 · **Author:** Chris Vorndran
**Requires:** None
**Source:** hiklit.zip from dragonprime-reborn.ca

## Summary
A village shop where players read comics for small daily boosts (forest fights, experience, hitpoints) or, once per dragon kill each, books that give +1 attack, +1 defense or charm. Titles and descriptions are configurable.

## What it does
- Link "Hikaru's Literature" in the market section of `comicloc`, for players with at least `mindk` DKs.
- Players can read up to `litallowed` items per day (default 2).
- **Comics** (each once per day):
  - Comic 1: +1–5 forest fights.
  - Comic 2: + `exp` x current experience (default 2%).
  - Comic 3: +10–50 hitpoints (can exceed max).
- **Books** (only if nothing has been read yet today; reading one uses up the whole day's allowance; each once per dragon kill):
  - Book 1: +1 attack.
  - Book 2: +1 defense.
  - Book 3: + `charm` charm (default 5).
- Once all three books are read, the book room is closed until the next dragon kill.

## Settings
| Setting | Description | Default |
|---|---|---|
| litallowed | Items a player may read per day (1–3) | 2 |
| exp | Fraction of current experience gained from comic 2 | .02 |
| com1, comdesc1 | First comic title and description | Angelic Layer |
| com2, comdesc2 | Second comic title and description | Green Arrow |
| com3, comdesc3 | Third comic title and description | Calvin and Hobbes |
| bookonetitle, bookoneauthor, bookonedesc | First book | Harry Potter and the Goblet of Fire, JK Rowling |
| booktwotitle, booktwoauthor, booktwodesc | Second book | Lord of the Rings: The Fellowship of the Ring, JRR Tolkien |
| charm | Charm gained from the third book | 5 |
| bookthreetitle, bookthreeauthor, bookthreedesc | Third book | Kushiel's Dart, Jacqueline Carey |
| mindk | Minimum DKs before the shop appears | 0 |
| comicloc | Village where the shop appears | game's village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| readtoday | Items read today | 0 |
| atkinc | Has gained the attack bonus (this DK) | No |
| definc | Has gained the defense bonus (this DK) | No |
| charminc | Has gained the charm bonus (this DK) | No |
| readone / readtwo / readthree | Read comic 1/2/3 today | No |

## Hooks
- `village`: shop link.
- `changesetting`: follows a village rename.
- `newday`: resets daily counters.
- `dragonkilltext`: resets the book bonuses.

## Database & files
None.

## Notes
- The reading pages don't check the daily limit or whether an item was already read, and trust the links that lead to them.
- The third book's default description contains a broken non-UTF-8 character.
