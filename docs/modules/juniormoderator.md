# Junior Moderator

`classic-lotgd/juniormoderator.php` · **Category:** Administrative · **Version:** 0.1 · **Author:** dying
**Requires:** None
**Source:** lotgd-archivist/lotgd_1.x (1.0.6+classic+jt+ext/modules)

## Summary
Lets staff give selected players a "delete stick" for public chat areas without full superuser access. Each deletion is kept for review, and staff can validate it (move it to the moderated comments log) or restore the comment. Derived from the deputy moderator module.

## Resurrection compatibility
**Not planned for conversion.** It is derived from the deputy moderator module, which is not planned either, so I'm leaving both out.

## What it does
- To make someone a junior moderator, set their `isjrmod` pref in the user editor.
- **Junior moderators** get "Jr. Moderator Duties > Moderate Public Areas" in the village and in the Shades (the nav is unblocked so it works even where navs are blocked). The page lists every commentary location from `commentarylocs()`, each with the last `numcomments` comments (oldest first), a Delete button per comment, and a talk form with a 500-post limit so they can speak there without post limits.
- **Deleting** stores the full comment and author info in the `toreview` setting, then deletes the comment and clears that section's cache.
- **Superusers:** with SU_AUDIT_MODERATION, the grotto gets "Actions > Review Jr. Moderator Actions". The page (which itself checks SU_EDIT_COMMENTS) lists deleted comments with who deleted them and when, and buttons:
  - **Validate** – inserts the comment into `moderatedcomments` with the reviewing staff member as moderator.
  - **Restore** – reinserts the comment into `commentary` with its original id and date.
  Reviewed entries are pruned after five days.
- Adds "Helper Private Chat" (`helperarea`) to the moderation area list.

## Settings
| Setting | Description | Default |
|---|---|---|
| numcomments | Number of recent comments shown per area (0–500) | 20 |
| toreview | Deleted comments not reviewed yet (view only, serialized) | (empty) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| isjrmod | Is this player a junior moderator? | No |

## Hooks
- `village`, `shades` – moderation nav for junior moderators.
- `superuser` – review nav for SU_AUDIT_MODERATION.
- `moderate` – adds the `helperarea` section name.

## Database & files
Uses `commentary`, `moderatedcomments`, `accounts`, `clans`. The review queue is a serialized array in the module setting `toreview`.

## Notes
- The source comments say junior moderators only handle public areas (not `clan-`, `pet-`, `special-`), but that filter is commented out; the list now comes from `commentarylocs()`, i.e. the core locations plus every section other modules add through the `moderate` hook (including this module's own "Helper Private Chat"). The grotto is only listed for staff with superuser flags.
- The delete form's `commentid` (POST) goes into SQL unescaped, and any comment id is accepted, not only those shown. Only junior moderators reach that form, but it is an SQL injection on PHP 5.4+.
- The delete and validate/restore actions run before the permission checks; access depends on who is shown the links.
- The review nav is shown for SU_AUDIT_MODERATION but the page requires SU_EDIT_COMMENTS.
- `toreview` keeps full comments in one module setting; a large backlog can exceed the column size and the queue is then lost when it no longer unserializes.
- `juniormoderator_deputized()` checks a pref `area` that this module does not have (left over from deputymoderator).
