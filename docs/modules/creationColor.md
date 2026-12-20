# Creation Color

`classic-lotgd/creationColor.php` · **Category:** Account · **Version:** 1.0.0 · **Author:** Stephen Kise
**Requires:** None
**Source:** lotgd-archivist/lotbd-modules (src)

## Summary
New characters pick a name colour on the character creation form, and any character whose name does not start with a colour code gets one added automatically. Uses only stock hooks and works on 1.1.x.

## What it does
- **Character creation:** adds "Choose your default color" with Blue, Green, Cyan, Red, Magenta, Yellow, White or Gray. Creation is refused ("You must choose a proper color!") if the posted value is not one of these eight codes. The choice is saved in the `color` pref.
- **Every logged-in hit:** if the player's base name does not start with a backtick, the name is changed to the stored colour + base name and a debug log entry is written. Existing characters without a pref get the default white (`` `& ``) the first time they load a page after install.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| color | Colour the player chose (view only) | `` `& `` |

## Hooks
- `everyhit-loggedin`: adds the colour to uncoloured names.
- `create-form`: colour drop-down.
- `check-create`: validates the colour.
- `process-create`: saves the colour for the new account.

## Database & files
None.

## Notes
- Because the check runs on every hit, any later name change that removes the leading colour code (an admin rename, a title module) is "repaired" with the stored colour.
- If another account-creation path does not show this module's form field, creation is blocked by the `check-create` rule.
