# Spam blocker - petition.php

`classic-lotgd/petitionspam_blocker.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None

## Summary
Blocks spam bots from submitting petitions by adding hidden "honeypot" fields to the petition form.

## Resurrection compatibility
**Not planned for conversion.** All it does is add hidden honeypot fields to the petition form, which stops simple bots and nothing more. Its converted copy is gone.

## What it does
Adds two hidden inputs to the petition form (in random order): one that must be submitted with a set value, and one disabled field that real browsers do not submit. When a petition arrives without the required field/value, or with the disabled field, the petition is cancelled and the `spambottext` message is shown. Players see nothing unless their browser ignores `display:none`.

## Settings
| Setting | Description | Default |
|---|---|---|
| hidden_reqname | Name of hidden field which must be populated | random md5 |
| hidden_reqvalue | Value of hidden field which must be populated | random md5 |
| hidden_noname | Name of hidden field which must NOT be populated | random md5 |
| hidden_novalue | Value of hidden field which must NOT be populated | random md5 |
| spambottext | Text displayed to suspected spam bots | "It looks like you are a spam bot..." |

## Player preferences
None.

## Hooks
- `petitionform` — writes the hidden fields.
- `addpetition` — cancels the petition if the fields are wrong.

## Database & files
None.

## Notes
- The default values are new random hashes every time `getmoduleinfo` runs. Save the module settings once after install so the stored values stay fixed between showing the form and checking it.
- Only stops simple bots; a bot that renders the form like a browser passes.
