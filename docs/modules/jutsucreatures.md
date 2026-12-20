# Jutsu-using forest creatures

`classic-lotgd/jutsucreatures.php` · **Category:** Forest · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Lets specific named forest creatures use a Naruto jutsu against the player. Each supported creature has a small PHP file in `modules/jutsucreatures/` named after it; the jutsu is applied as a buff at the start of the fight.

## Resurrection compatibility
**Not planned for conversion.** Only useful on Shinobi Legends (a Naruto-themed server): each of its files gives a Naruto-character creature that character's jutsu.

## What it does
- When a forest creature is prepared, there is a 50% chance to check for a file `modules/jutsucreatures/<creaturename>.php`. If it exists and the player has at least 8 dragon kills, the creature's opening line is shown and a buff named `jutsucreatures` is applied to the player.
- Included creatures (they must exist in the creatures table with exactly these names):
  - **Ebisu the Closet Pervert** – Katon Goukyaku no Jutsu, 1 round, about 15–20 + level + up to DK damage.
  - **Hatake Kakashi** – Chidori, 1 round, 80–135 + up to DK damage.
  - **Sasuke** – Chidori, 1 round, 60–90 + up to DK damage.
  - **Hyuuga Hinata** – 8 rounds of 8 hits for 1 to √DK damage, and the player's attack and defence × 0.8.
  - **Hyuuga Neji** – 8 rounds of 8 hits for 1 to √DK damage.
  - **Hyuuga Hizashi** – Kaiten: player's attack × 0.5 and defence × 0.8 for the whole fight.
- The buff is stripped when the player wins.

## Settings
None.

## Player preferences
None.

## Hooks
- `buffbadguy` – picks and applies the jutsu buff.
- `battle-victory` – strips the buff.

## Database & files
Creature files in `modules/jutsucreatures/` (six included). Add more by creating `<exact creature name>.php` that sets `$creature['firstroundmessage']` and `$creaturebuff`.

## Notes
- The buff is only removed on victory. If the player loses or flees, a lasting buff such as Hizashi's Kaiten (`rounds` -1) stays until the next new day or victory.
- The Hizashi file also increments the `uses` pref of `specialtysystem` and clears its cache, so it needs that Shinobi Legends module.
- All creature files except `Sasuke.php` start with a UTF-8 byte-order mark, which is sent as output when the file is included and can show stray characters in the page.
- `continue` inside a `switch` acts as `break` and raises a warning on PHP 7.3+.
- The creature name is used directly in a file path; this is only a risk if untrusted people can edit creature names.
