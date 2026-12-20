# Additional Bioinfos

`classic-lotgd/additionalbioinfos.php` · **Category:** General · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** additionalbioinfos0.zip from dragonprime-reborn.ca

## Summary
Lets players add extra free text and simple physical details (age, height, eye and hair colour) to their bio, set from their preferences page.

## What it does
- Players fill in the prefs on their Preferences page and switch on `user_showbioinfo`.
- In the bio: age (if > 0), height in cm (if > 80), eye colour and hair colour (when `physicalstats` is on), and the extra text as "Bio:" (when `additional` is on). Colour codes are allowed.
- The Preferences page shows the character limit and which parts the admin has enabled. Text over `charlimit` is cut to the limit, with a message.

## Settings
| Setting | Description | Default |
|---|---|---|
| charlimit | Max characters of extra text | 400 |
| physicalstats | Allow physical stats | Yes |
| additional | Allow additional text | Yes |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_showbioinfo | Show this info in the bio | 0 |
| user_additionalbioinfo | Additional bio text (textarea) | (empty) |
| user_age | Age, 0–120 (0 = not set) | 0 |
| user_height | Height in cm, 80–215 (80 = not set) | 120 |
| user_eyecolour | Eye colour (colour codes allowed) | (empty) |
| user_haircolour | Hair colour (colour codes allowed) | (empty) |

## Hooks
- `bioinfo` (priority 75): shows the info.
- `footer-prefs` (priority 75): length notice and truncation.

## Database & files
None.

## Notes
- The default height of 120 is above the "not set" value of 80, so every player who turns the display on shows "Height: 120 cm" until they change it.
