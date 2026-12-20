# Secret Order of Masons

`classic-lotgd/masons.php` · **Category:** Village · **Version:** 5.25 · **Author:** DaveS
**Requires:** quarry (The Quarry by DaveS)
**Source:** masons.zip from dragonprime-reborn.ca

## Summary
An invitation-only secret society. Players are invited through The Quarry. Members pay dues and get daily benefits (turns, gold, gems, stats, gear) that unlock with dragon kills, and they can send anonymous gifts to other players. It comes with role-play rules (keep it secret, don't abuse benefits) and superuser tools to warn or dismiss members.

## What it does
- **Invitation:** the `quarry` module offers membership at random (how often depends on `recruiting` and the `auto*` settings) and sets the player's `offermember` flag. Invited players, members, and superusers with `SU_EDIT_USERS` see "Masons Order" in the tavern section of the village nav in the city set by `masonsloc`.
- **Joining:** Narmyan explains the order. Accepting gives a painful tattoo: the player's hitpoints drop to 1, all turns and **all gold on hand** are lost, and for `healnumber`+0–5 days (default 12–17) each new day leaves them at 1 HP. Then the rules are shown and the player becomes the "newest member". Declining clears the invitation. Previously banned players are turned away.
- **The Lounge:** a private commentary area (section `masons`), plus Narmyan's office (rules, benefits explanation, member list, quit), donations with a Top Donors list, and dues.
- **Dues:** `dues` gold (default 5000) every `duetime` new days (default 30), paid in parts. Benefits are hidden until the dues for the current cycle are paid.
- **Personal benefits** (each counts as one benefit use), unlocked at the DK in its setting (by total DKs or DKs since joining, per `dkstart`): Chair (+turns), Wealth (400–600 gold), Health (+20–30 HP), Sparkle (gems), Occult (+30–40 favor), Charisma (charm), Travel (`cities` travels), Pure Health (a `potions` potion, max 5), Good & Evil (±3 `alignment`), Afterlife (torments), Dexterity / Strength (+1 defense / attack, once per DK), Exercise (XP, once per day), Artistry (specialty +1, once per DK), New Weapon / New Armor (replaces current gear with attack/defense 6–8, or rarely the "Madrikon" sword / "Black Armor" at 20). The new gear can be worse than what the player had.
- **Gifts:** at `masongivemason` DKs (default 32) members can search for another Mason and send one anonymous gift (1 turn, 400 gold, 20 HP, 1 gem, 25 favor, 1 charm, 2 travels, a potion, 3 torments, +1 defense or +1 attack). At `masongivenonmason` (default 57) they can gift any player. Gifts arrive by system mail. Success depends on `masonchance` / `nonmasonchance`. With `extraben` on, a gift costs 2 benefits (to a Mason) or 3 (to anyone).
- **Benefit limit:** the daily allowance is 1 benefit, rising to 2 and 3 at the gift DK thresholds when `extraben` is on. Going over it can get the player dismissed, with chances `mildexcede` / `moderateexcede` / `severeexcede` (35/65/95%). Benefits reset on each new day or only on the system new day (`resetnd`).
- **Dismissal and bans:** members are dismissed for benefit abuse, for not visiting for `kickedout` days (default 10), or by a superuser. Each dismissal (other than for inactivity) counts toward `dismisstime`. Reaching it bans the player for `dkban` DKs, or permanently if `dkban` is 0.
- **Superuser tools:** superusers get a one-time choice to turn on "Superuser Access", which lets them watch the lounge without being on the member list. From the lounge, "Superuser Warnings" lets them search members and send a warning or dismissal letter (for "sharing secrets" or a general violation). An Allprefs Editor page (`op=superuser`) edits a player's Mason data. It is linked through the separate `allprefseditor` module.
- Install: needs `quarry` installed. The readme (`modules/masons/readme.txt`) says to uninstall versions before 5.0 and do a clean install. `alignment`, `potions` and `cities` are optional.

## Settings
| Setting | Description | Default |
|---|---|---|
| masonsloc | City where the Order is located | capital |
| healnumber | Days for a tattoo to heal (plus 0–5 random) | 12 |
| dues | Gold dues per cycle | 5000 |
| duetime | New days per dues cycle | 30 |
| dismisstime | Dismissals that cause a ban (0 = no ban) | 3 |
| dkban | DKs a ban lasts (0 = permanent) | 3 |
| kickedout | Days without visiting before dismissal | 10 |
| madrikonatk / madrikongold | Madrikon sword attack / value | 20 / 20000 |
| blackarmordef / blackarmorgold | Black Armor defense / value | 20 / 20000 |
| perpage | Rows per page in member and donor lists | 25 |
| disciplinename / disciplineid | Last player picked for discipline (internal) | none / 0 |
| newestmember / newestid / masonnum | Newest member name, id, and running member number | Nobody / 0 / 0 |
| recruiting | Quarry recruiting: off, by number of Masons, by blocks quarried | 1 |
| autozero / autoone / autotwo | Thresholds for very common / common / rare recruiting | 10 / 25 / 100 |
| dkstart | Unlock benefits by total DKs or DKs since joining | 0 (total) |
| resetnd | Reset benefits on any new day or system new day | 1 (system) |
| extraben | Extra benefits at gift levels, gifts cost 2/3 | 1 |
| mildexcede / moderateexcede / severeexcede | % chance of dismissal for exceeding the limit | 35 / 65 / 95 |
| mbstarts | DK at which benefits start | 0 |
| mturns, mgold, mhps, mgems, mfavor, mcharm, mtrav, mhealpot, malign, mtorment, mimpdef, mimpatk, mexp, mspecialty, mnweapon, mnarmor | DK at which each personal benefit unlocks (-1 disables) | 0, 2, 4, … 30 (steps of 2) |
| masongivemason | DKs needed to gift other Masons | 32 |
| mgturns … mgimpdef | DK each gift to Masons unlocks (-1 disables) | 32–55 |
| masongivenonmason | DKs needed to gift anyone | 57 |
| gturns … gimpdef | DK each gift to anyone unlocks (-1 disables) | 57–86 |
| turns | Turns from Chair (range options) | 2 (0–2) |
| goldmin / goldmax / goldnone | Gold benefit range and % chance of none | 400 / 600 / 0 |
| hpmin / hpmax / hpnone | HP benefit range and % chance of none | 20 / 30 / 0 |
| gems | Gems benefit (range options) | 2 (0–2) |
| occultmin / occultmax / occultnone | Favor benefit range and % chance of none | 30 / 40 / 0 |
| charm / travel / torment | Charm, travel, torment benefit (range options) | 2 (0–2) |
| potionnone, alignnone, defensenone, attacknone, expnone, specnone | % chance each benefit fails | 0 |
| masonchance / nonmasonchance | % chance a gift fails | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| supermember | Superuser access granted | 0 |
| masonnumber | Member number (0 = not a member) | 0 |
| allprefs | Serialized data: offer/member flags, dues paid/time, dismiss count, ban, benefits used, visit counter, tattoo days, donations, once-per-DK flags, last gift target | (empty) |

## Hooks
- `village` – "Masons Order" link for invited players, members and superusers in `masonsloc`.
- `bioinfo` – shows the "SoM" tattoo line in a member's bio.
- `newday` – inactivity dismissal, dues cycle countdown, tattoo pain (HP set to 1), benefit reset if `resetnd`=0.
- `newday-runonce` – resets benefits for every account if `resetnd`=1.
- `dragonkill` – counts DKs since joining and since a ban, lifts the ban when served, clears once-per-DK flags.
- `changesetting` – follows village renames.
- `allprefs` / `allprefnavs` – links into the Allprefs Editor.
- Fires its own hooks: `masons-enter`, `masons-tattoo`, `masons-dismiss`, `masons-dismissal`, `masons-dismissalnotice`.

## Database & files
- No own tables. Uses `module_userprefs` (member searches/lists) and updates `accounts` directly for gifts.
- Helpers in `modules/masons/`: `masons.php` (run), `dohook/<hook>.php`, and `masons_*.php` for each page. `masons_getmoduleinfo.php` is an old v5.0 copy and is not loaded. `readme.txt` is install material.

## Notes
- **SQL injection:** the gift search pages (`op=givemason&subop=search`, `op=givenonmason&subop=search`) put the POSTed `name` into `name LIKE '...'` without escaping. Any member who has reached the gift DK level can inject SQL. The superuser discipline search has the same flaw.
- `newday-runonce` (with the default `resetnd`=1) and the Top Donors list both loop over **every account** and load each player's prefs. This gets slow on large servers.
- `masons_payoffdues()` checks `$golddues` before setting it, so "Pay More Dues" is never shown on that page.
- `masons_masonbenefit1()` can run both the severe and the moderate checks on the same request, so the player can get two dismissal rolls.
- The gift target list only appears if a `specnone` roll passes, otherwise the player is told "don't know anyone named that". The wrong setting is used there.
- Small display bugs: Occult prints both the "nothing" and the "gain" text when the gain is 0; Exercise shows the DK bonus rather than the XP actually added; the Afterlife debuglog uses an undefined variable.
- Uninstall removes nothing, so prefs stay in the database.
