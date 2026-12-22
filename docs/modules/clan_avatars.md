# Clan Avatars

`classic-lotgd/clan_avatars.php` · **Category:** Clan · **Version:** 1.0 · **Author:** Chris Vorndran, modified by Oliver Brendel
**Requires:** None
**Source:** Clans__clan_avatars.zip from dragonprime-reborn.ca

## Summary
Lets clan leaders upload an image as their clan's avatar for a gem fee. A moderator validates it before it is shown at the top of the clan hall and in members' bios.

## What it does
- **Clan hall** (leaders and above, main page): "Set Clan Avatar". If the clan's waiting period (`days`) is over, the leader can upload a jpg/jpeg/gif/bmp/png of up to `uploadsize` bytes (default 50000). The file is saved immediately to `uploaddir` as `clan-<id>-<timestamp>.<ext>` and previewed; "Yes" pays `gemcost` gems (default 50) and submits it for validation, resetting the clan's wait to `days`.
- **Clan hall / clan entry**: "View Clanavatars" lists all clans that have an avatar (unvalidated ones show "Avatar not validated yet").
- **Validated avatar**: shown with the clan name at the top of the clan hall's main page, and as a raw image in the nav bar of members' bios. If `restrictsize` is on, it is scaled to fit `maxwidth` × `maxheight` (default 200 × 200).
- **Grotto** (SU_AUDIT_MODERATION): "Validate Clan Avatars" under Validations, and a count of avatars awaiting validation in the grotto header. Each pending avatar can be **Validated** (leaders get a system mail), **Notified** (send a custom message to the clan's leaders), or **Notify + Set to Default** (message plus reset to `modules/clan_avatars/default.jpg`). The page has its own "Validation Discussions" chat.
- **Install step**: create the upload folder (`uploaddir`, default `clan_avatars` in the game root) and make it writable by the web server.

## Settings
| Setting | Description | Default |
|---|---|---|
| uploaddir | Upload folder, relative to the game root, no trailing slash (must be writable) | clan_avatars |
| uploadsize | Maximum upload size in bytes | 50000 |
| restrictsize | Restrict display size | 1 |
| maxwidth | Max width in pixels (20–400) | 200 |
| maxheight | Max height in pixels (20–400) | 200 |
| gemcost | Gems the upload costs | 50 |
| days | Days before a clan can submit another avatar | 0 |

## Player preferences
None.

Clan preferences (`prefs-clans`):

| Preference | Description | Default |
|---|---|---|
| validate | Has this clan's avatar been validated | 0 |
| filename | Path of the clan's avatar | (empty) |
| days | Days left before a new avatar may be submitted (counts down) | 0 |

## Hooks
- `newday-runonce`: decrements every clan's `days`.
- `superuser`: validation link.
- `header-superuser`: pending-validation count.
- `biotop`: avatar in members' bios.
- `clanhall`: upload and view links.
- `header-clan`: avatar at the top of the clan hall.
- `clan-enter`: view link.

## Database & files
- Module objprefs of type `clans`; commentary section `ClanAvatarVal`.
- Helper files: `modules/clan_avatars/func.php` (image tag builder), `modules/clan_avatars/do_hook/header-superuser.php`, `modules/clan_avatars/run/upload.php`, `validate.php`, `viewothers.php`, `yes.php`. `modules/clan_avatars/default.jpg` is the fallback image. `modules/clan_avatars/clan_avatars/` is an identical archive copy.

## Notes
- Uploads are only checked by file name extension, not by content. The saved extension is the last four characters of the name, so a `.jpeg` file is stored without a dot or extension (e.g. `clan-1-...jpeg`), which the web server may serve with a sniffed content type. The settings note itself recommends protecting the folder; consider checking with `getimagesize()` and forcing a known extension.
- The file is stored before payment; declining or re-uploading leaves orphaned files, and old avatars are never deleted.
- `run()` does not call `check_su_access()` for the validation page, and it does not check clan rank again for uploads. It trusts the links (the grotto link and the leader-only clan hall link) and forced navigation.
- The preview/confirm links include an undefined `$cost` (empty `cost=` parameter, unused).
