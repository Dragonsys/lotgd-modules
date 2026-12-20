# Abigail the Street Hawker

`classic-lotgd/abigail.php` · **Category:** Village Specials · **Version:** 1.1 · **Author:** Shannon Brown, changes by Christian Rutsch
**Requires:** lovers 1.0

## Summary
A random village/gardens encounter with an elf peddler who sells a gift for the player's partner. Next morning the partner either loves it (charm up) or hates it (charm down).

## What it does
- Abigail appears as a random event in the village and in the gardens (event weight 50 each) unless the player has already bought from her today.
- She offers a random gift picked by the player's sex (e.g. cufflinks, belt, hat, boots for female players; earrings, slippers, necklace, bracelet for male players). Other modules can extend the list via the `abigail-gifts` hook.
- Choices:
  - **Purchase this gift** – costs `cost` gems (default 2). If the player is married to a real player (not the NPC lover), that player gets a system mail about the gift. A roll of 1–100 against `charmchance` (default 80) decides whether the partner liked it.
  - **Don't buy anything** – nothing happens.
  - **Shout at Abigail** – she leaves and will not appear again for 10 game days.
  - Not enough gems – the player is told so and walks away.
- On the next new day after a purchase, a note from the partner arrives: +2 charm if liked, otherwise -2 charm (not below 0).

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Number of gems the gift costs | 2 |
| charmchance | Percent chance the partner likes the gift (5–100) | 80 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bought | Purchased a gift today (also blocks the event) | 0 |
| trinket | Last gift offered | boots |
| liked | Whether the partner liked the gift | 0 |
| angry | Days Abigail stays away after being shouted at | 0 |

## Hooks
- `newday` – delivers the partner's verdict, applies charm change, counts down `angry`, resets `bought`.
- Event hook `village` – random encounter, chance 50 unless already bought today.
- Event hook `gardens` – same as village.

## Database & files
None.

## Notes
- Provides the `abigail-gifts` hook for other modules to add gift names.
- On an "angry" day the newday code only decrements the counter and skips the verdict; since a purchase cannot happen while angry this has no practical effect.
- "Disliked" is stored as `liked = -1`; the newday check only tests `== 1`, so the result is correct.
