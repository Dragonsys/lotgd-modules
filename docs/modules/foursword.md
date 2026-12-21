# Four Sword

`classic-lotgd/foursword.php` · **Category:** Forest Specials · **Version:** V1.0 · **Author:** Soj Services, with coding support from L and Kala
**Requires:** None (needs companions enabled)
**Source:** foursword.tar from dragonprime-reborn.ca

## Summary
Meant as a forest/travel event where the player pulls a cursed sword from a pedestal and splits into four: three coloured copies join as fighting companions. As shipped the file does not compile on PHP 7 or later (see notes).

## Resurrection compatibility
**Not planned for conversion.** It does not compile on PHP 7 or later, and it gives three full-strength companions with no daily limit.

## What it does
- Intended: random event in the forest (weight 100) and while travelling (weight 20).
- If companions are enabled (`enablecompanions`), the player gets three companions, "Blue", "Red" and "Purple" plus the player's name, each with the player's current HP, max HP and attack. They fight, do not count toward the companion limit, and "rejoin the player's soul" when they die.
- If companions are disabled, the text says the sword cannot be lifted.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).
- Event hook `travel` (chance 20).

## Database & files
None.

## Notes
- **Does not load on PHP 7+:** a `break;` outside any loop or switch (in the "cannot lift" branch) is a compile-time fatal error ("'break' not in the 'loop' or 'switch' context", confirmed with `php -l` on PHP 8). Removing that line fixes it.
- The companions' defense reads `$session['user']['defence']` (misspelt), so they always get 0 defense.
- Three full-strength copies of the player, with no daily limit, would be very strong at weight 100.
