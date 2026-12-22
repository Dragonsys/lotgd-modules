# Clan Options

`classic-lotgd/clanoptions.php` · **Category:** Clan · **Version:** 1.5 · **Author:** CortalUX
**Requires:** None
**Source:** Clans__clanoptions.zip from dragonprime-reborn.ca

## Summary
Gives clan leaders a small options page (minimum dragon kills, auto-accept of applicants, officer access) and a private "High Fountain" chat room for leaders and officers. Other clan modules (e.g. Clan Moderation) hang their admin links off its options page.

## What it does
- **Clan hall nav** (`clan.php` with no op or `op=enter`): leaders get "Clan Fountain" and "Clan Options"; officers get "Clan Fountain", and "Clan Options" only if the leader has allowed officers.
- **High Fountain**: a commentary area (`clanoptions-fount-<clanid>`, 25 lines, "talks") with a clan poster and a clock showing time to the next game day. Anyone with the link can "Change the Poster" (255 characters max), which records them as the poster's author.
- **Clan Options page**:
  - Set a minimum dragon-kill limit for the clan.
  - Leaders can toggle whether officers may use this page.
  - Toggle Auto Accept: applicants to this clan are promoted to member automatically the next time they load a clan page, and get a system mail.
  - Provides the hooks `clanoptions-admin-savetext`, `clanoptions-admin-form` and `clanoptions-admin-text` for add-ons.
- **Minimum DK enforcement**: whenever a clan member (other than the leader) views a clan page and has fewer dragon kills than the limit, they are removed from the clan, sent a "Kicked Out" mail, and their pending "Clan App" mail is deleted.
- **Clan list / apply pages**: shows each clan's minimum DK limit and whether the player meets it.
- Registers each clan's fountain with the core comment moderation page.

## Settings
None.

## Player preferences
None. Per-clan values (`prefs-clans`, stored as clan objprefs):

| Preference | Description | Default |
|---|---|---|
| officersUse | Can officers set stuff up? | 0 |
| autoAc | Will users be automatically added? | 0 |
| minDKs | Minimum dragon kills | 0 |
| fountPoster | Fountain poster text | ..It is too smudged to make out... |
| authID | Account id of the poster's author | 0 |

## Hooks
- `moderate`: adds every clan's fountain section to the moderation list.
- `newday`: registered but not handled.
- `footer-clan`: DK enforcement, auto-accept, DK limit text on list/apply pages, and the fountain/options navs.

## Database & files
No tables; uses module objprefs on `clans`, reads `clans`, deletes from `mail`. Commentary sections `clanoptions-fount-<clanid>`. A readme is in `modules/clanoptions/clanoptions/`.

## Notes
- The kick-out test `clanrank != CLAN_LEADER || clanrank != CLAN_OFFICER && officersUse==1` is true for everyone except leaders, so officers are removed too if under the DK limit, regardless of `officersUse`.
- "Toggle Auto Accept" computes the new value from `officersUse` instead of `autoAc`, so it does not reliably flip the setting; the auto-accept status line also prints the wrong variable.
- On the apply page the "you pass it" / "you don't pass it" messages are reversed (`$dks >= dragonkills` is reported as passing).
- The fountain always shows the poster author as "Anonymous" (`$authID` vs `$authid` typo); after changing the poster, `$author` is undefined.
- The run function does not check clan rank again; it trusts that the nav links are only offered to leaders and officers.
