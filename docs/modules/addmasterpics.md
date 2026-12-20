# Add masterpics

`classic-lotgd/addmasterpics.php` · **Category:** Pictures · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None (uses the `addimages` module if active)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Shows a picture of the training master above the training page when the player challenges or fights them. The bundled pictures are Naruto characters from the Shinobi Legends server, one per level.

## Resurrection compatibility
**Not planned for conversion.** Only useful on Shinobi Legends (a Naruto-themed server): the training-master pictures it ships are Naruto characters.

## What it does
- On the training page (`train.php`), when `op` is `challenge`, `question` or `fight`, or whenever the player is level 15, a centred image of the master is printed at the top.
- The image is chosen by player level: 1 Umino Iruka, 2 Ebisu, 3 Yuuhi Kurenai, 4 Shizune, 5 Maito Gai, 6 Gekkou Hayate, 7 Nara Shikamaru, 8 Inuzuka Hana, 9 Aburame Shibi, 10 Akimichi Choza, 11 Yamanaka Inoichi, 12 Hyuuga Hiashi, 13 Hatake Kakashi, 14 Jiraiya, anything else Hyuuga Hiashi.
- Only shown when the `addimages` module is active and the player's `addimages` preference "Display Location Images?" (`user_addimages`) is on. The module's own preference is commented out.
- The images only fit a game whose masters are those characters; for a standard game you would replace the PNGs (names are hard-coded).

## Settings
None.

## Player preferences
None (an own `user_addmasterpics` preference is commented out; the `addimages` preference is used instead).

## Hooks
- `header-train` – prints the master's picture.

## Database & files
- Images in `modules/addmasterpics/`: the 15 named PNGs used by the code, plus unused `1.jpg`–`15.jpg` and a `Thumbs.db`.

## Notes
- Depends on `addimages` (present in the repo as `modules/addimages.php`) for the on/off switch.
