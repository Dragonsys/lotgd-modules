# Avatars

`classic-lotgd/avatars.php` · **Category:** General · **Version:** 2.6 · **Author:** CortalUX, based upon code by Lonnyl and Anpera
**Requires:** None
**Source:** avatars.zip from dragonprime-reborn.ca

## Summary
Lets players show an avatar picture in their bio, either by entering an image URL in preferences or by uploading a GIF/JPG/PNG to the server, with optional admin approval. **It has serious security holes (see Notes) and should not be enabled on a public server as-is.**

## Resurrection compatibility
**Works on Resurrection v1.1.0, with one part lost.** Avatar by remote image URL is blocked; uploaded avatars still work. The host can lift that block by turning the page security policy off (the `csp_mode` setting), but the policy is on by default. Details: Pref takes an external image URL; `img-src 'self'` at `src/Http/SecurityHeaders.php:19`. Upload-to-server option (after security fixes) is unaffected. (Core file paths are in the Resurrection v1.1.0 source.)

## What it does
- **Preferences**: players enter an avatar URL (`user_avatar`) and can choose whether to see avatars in bios. Popup navs "Upload Avatar (gif/jpg/png)" when `uploads` is on (PNG only if `pngType`). Uploads may cost `cost` gold; files are saved as `<ptda>/<acctid>.<type>` and the URL is set automatically, replacing the player's previous upload.
- **Approval**: if `picApprove` is on, new avatars must be approved; until then the bio shows "This image has not been approved" and the player gets a mail. Players with `alApprove`, or superusers when `suApprove` is on, skip approval.
- **Bios**: show the approved avatar, limited to `maxwidth` × `maxheight` either by a scrolling CSS box or by reading the image size (`resize`). URLs not ending in an image extension are cleared and the player is mailed.
- **Avatar Tools** (grotto nav for `SU_EDIT_USERS`, opens a popup): search players by name, ban/unban them from avatars, delete their uploaded file, list all or unapproved avatars and approve them.
- **FAQ**: an "Avatars" entry in the FAQ table of contents.
- **Install** (from `modules/avatars/avatars/readme.txt`): create an `avatars` folder in the LotGD root, make it writable (chmod 777) and set `ptd` / `ptda` in the module settings. Deactivate the older `uploadavatars` module.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxwidth | Max. width of avatars (pixels) | 200 |
| maxheight | Max. height of avatars (pixels) | 200 |
| resize | Resizing method (CSS/HTML, PHP GD2, turned off) | CSS/HTML |
| uploads | Are avatar uploads enabled? | Yes |
| nonuploaded | Can avatars be set that have not been uploaded? | Yes |
| suApprove | Can superusers set avatars without approval? | No |
| picApprove | Do avatars have to be approved? | No |
| maxSize | Maximum upload file size (1k–90k) | (none set) |
| pngType | Can PNGs be uploaded? | Yes |
| cost | Gold cost to upload (0 = free) | 0 |
| ptd | URL for LotGD | http://www.yoursite.com/lotgd |
| ptda | Path to avatars dir | avatars |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_showavatar | Display avatars in bios? | Yes |
| user_avatar | URL of your avatar | (empty) |
| sysmail | Had the "not approved" mail? | No |
| hasUploaded | Previously uploaded file name (view only) | 0 |
| avatarURL | URL of last known approved avatar | (empty) |
| approved | Is this user's avatar approved? (hidden) | 0 |
| banUser | Banned from having an avatar? | No |
| alApprove | Can set avatars without approval? | No |

## Hooks
- `footer-prefs`: upload navs, approval bookkeeping.
- `superuser`: Avatar Tools nav.
- `bioinfo`: shows the avatar.
- `faq-toc`: FAQ entry.
- `delete_character`: removes the player's row from `avatars`.

## Database & files
- Creates table `avatars` (`userid` only, a list of players with avatars); dropped on uninstall.
- Writes uploaded images into the `ptda` folder and `unlink()`s old ones.
- Readme: `modules/avatars/avatars/readme.txt`.

## Notes
- **Critical – no access control on admin tools:** the module sets `override_forced_nav`, and `op=admin` never checks superuser flags. Any logged-in player can open `runmodule.php?module=avatars&op=admin&ty=…&user=N` to approve, reject, delete (unlink the file of), ban or unban any player's avatar.
- **Critical – arbitrary file upload:** the upload handler uses `op` from the URL as the file extension and only checks that the browser-supplied MIME type equals `image/<op>`. A player can request `op=php` and send a file with MIME type `image/php`, which is saved as `avatars/<acctid>.php` inside the web root, giving remote code execution if PHP runs there.
- **SQL injection:** the admin name search builds a `LIKE` from POST `name` unescaped (reachable by any player because of the missing access check). The search form's field is actually called `whom`, so the normal search always matches everyone.
- Admin mails go to an undefined `$user`; `avatars_resizeshow()` uses `$session` without `global`, so the bio "Del" link never appears.
- Install uses `CREATE TABLE … TYPE = MYISAM`, which modern MySQL rejects (`ENGINE=`), so the table is not created.
- `maxSize` has no default, so uploads of any size fail the size check until it is set.
- The module file `require_once`s `common.php` at load time.
