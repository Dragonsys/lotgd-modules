# The Arcadian District

`classic-lotgd/arcadiadist.php` · **Category:** Streets · **Version:** 3.0 · **Author:** Sigg, based on Dhampir Kampf's Arcadia Village
**Requires:** streetsplus (Streets Plus)
**Source:** arcadiadist.zip from dragonprime-reborn.ca

## Summary
An add-on for the Streets Plus module that turns its fifth street into a private chat area for veteran players (many dragon kills) or players an admin lets in.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting this Streets Plus add-on.

## What it does
- When a player visits Streets Plus's fifth street (named by streetsplus's `f5name` setting):
  - if they are not banned and have at least `adks` dragon kills (default 31) or the `allowed` pref, they see a welcome text, any content added through the `arcadia` hook, and a commentary area (`arcadia`, 25 lines);
  - otherwise they see only an old sign with the street's name.
- It tells streetsplus to hide its own chat/description/links on that street via streetsplus prefs.
- Adds the `arcadia` commentary section to the moderation list.

## Settings
| Setting | Description | Default |
|---|---|---|
| adks | Dragon kills required to visit the Arcadian District | 31 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| banned | Is this user banned from Arcadia? | No |
| allowed | Is this user allowed to visit Arcadia? | No |

## Hooks
- `f5street` (from streetsplus): shows the district.
- `moderate`: adds the Arcadia commentary section.
- `village`: registered but not handled.

Provides the `arcadia` hook for other modules.

## Database & files
No tables. Commentary section `arcadia`.

## Notes
- The file starts with the short tag `<?`; on servers with `short_open_tag` off it will not run. It also `require_once`s `common.php` and other core libs at load time, which is unnecessary.
- Shares the `arcadia` commentary section name with the separate Arcadia module.
