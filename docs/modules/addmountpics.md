# Add Mountpics

`classic-lotgd/addmountpics.php` · **Category:** Pictures · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None (uses the `addimages` module if active)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Shows a picture of the mount being examined (or the player's own mount) in the stables. The bundled pictures are the Shinobi Legends summons and tailed beasts.

## Resurrection compatibility
**Not planned for conversion.** Only useful on Shinobi Legends (a Naruto-themed server): the mount pictures it ships are that server's Naruto summons and tailed beasts.

## What it does
- In the stables, on any page with an `op` (e.g. examining or buying a mount), it takes the mount id from the URL, or the player's current mount if none, looks up the mount name and shows `modules/addmountpics/<mountname>.png` (or `.gif`) at 150 px.
- Only shown when the `addimages` module is active and the player's `addimages` preference `user_addimages` is on. The module's own preference is commented out.

## Settings
None.

## Player preferences
None (uses `addimages`' `user_addimages`).

## Hooks
- `stables-nav` – prints the mount picture.

## Database & files
- Reads the core `mounts` table (cached per mount for an hour as `mountdata-<id>`).
- Images in `modules/addmountpics/`: Akamaru, Gamabunta, Kurama, Manda, Shukaku and others as JPG, PNG and GIF.

## Notes
- **Bug:** the second file check tests `.png` again instead of `.jpg`, so JPG images are never shown. Most of the bundled pictures are JPG only (e.g. Akamaru, Enma, Gamabunta, Pakkun), so they never appear; only the PNG and GIF ones do.
- The `id` from the URL goes into SQL quoted but not escaped; the page counts on the stables navigation only offering valid links.
- The `<img>` tag uses a non-existent `length` attribute (should be `width`).
