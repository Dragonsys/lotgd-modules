# NPC Chat

`classic-lotgd/npcchat.php` · **Category:** General · **Version:** 0.31 · **Author:** Danny Moules (Rushyo)
**Requires:** None (optional: academy for squires, petshop for pets)
**Source:** lotgd-archivist/1.x_modules (rushyo_modules)

## Summary
Adds chat commands that let players speak or emote as their squire (Dycedarg's Academy), their pet (Pet Shop), or any named NPC. Generic NPC speech is off by default.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving these chat commands unconverted.

## What it does
Commands typed into any commentary box:
- `/sq <text>`: the squire emotes, as "<squire name> <text>". Needs academy, `enablesq` on.
- `/sqsay <text>`: the squire speaks, as "<squire name> says, "<text>"". Needs academy, `enablesqsay` on. Dead squires can only talk if `deadspeak` is on.
- `/pet <text>`: the pet emotes. Needs petshop, `enablepet` on, and the player must own a pet.
- `/npc [Name] <text>`: emote as any NPC name. Needs `enablenpc`, off by default.
- `/npcsay [Name] <text>`: speak as any NPC name. Needs `enablenpcsay`, off by default.

Each kind can be prefixed with an admin-set token (for example "[NPC]"). Players can pick a 2-character colour code per kind in their preferences. The comment is stored as a coded string (`;;NPC;;Name;;text;;colour;;acctid;;`) and rewritten for display. Staff with SU_EDIT_COMMENTS keep the Del link and, for `/npc` and `/npcsay`, see the real author's name in brackets. If the required module is inactive, the lines are hidden.

## Settings
| Setting | Description | Default |
|---|---|---|
| enablenpc | Allow use of generic NPC emotes (/npc)? | No |
| enablenpcsay | Allow use of generic NPC chat (/npcsay)? | No |
| npctoken | Text to prefix to a generic NPC's name | (empty) |
| enablesq | Allow squires to emote (/sq)? | Yes |
| enablesqsay | Allow squires to speak (/sqsay)? | Yes |
| deadspeak | Allow dead squires to speak/emote? | Yes |
| squiretoken | Text to prefix to a squire's name | (empty) |
| enablepet | Allow pets to emote (/pet)? | Yes |
| pettoken | Text to prefix to a pet's name | (empty) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_npcsaycolour | Colour code for generic NPC commentary | (empty) |
| user_npcemcolour | Colour code for generic NPC emotes | (empty) |
| user_squiresaycolour | Colour code for squire commentary | (empty) |
| user_squireemcolour | Colour code for squire emotes | (empty) |
| user_petemcolour | Colour code for pet emotes | (empty) |

## Hooks
- `commentary`: converts the commands into the coded storage format.
- `viewcommentary`: renders the coded lines.

## Database & files
- Install runs `ALTER <commentary> MODIFY comment varchar(255)`, which is missing the `TABLE` keyword, so it fails and does nothing.
- **Uninstall deletes every commentary row containing `;;SQ;;`, `;;SQSAY;;`, `;;PET;;`, `;;NPC;;` or `;;NPCSAY;;`**, which removes all NPC chat history.

## Notes
- With `/npc` and `/npcsay` enabled, any player can post as any name (staff, other players). Only SU_EDIT_COMMENTS staff see who really wrote it.
- The coded format is only stripped of `;;` when a command is used. A player can type the raw `;;NPC;;Name;;text;;;;<acctid>;;` string directly, which renders as an NPC line and shows staff a different account as its author.
- The command check is a plain `strpos` for "/sq", "/pet" or "/npc" anywhere in the line, so the regex can also match mid-sentence (for example inside a URL).
