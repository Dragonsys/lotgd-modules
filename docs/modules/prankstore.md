# Prankatorium

`classic-lotgd/prankstore.php` · **Category:** Village · **Version:** 5.04 · **Author:** DaveS, idea by Stinei
**Requires:** None
**Source:** prankstore.zip from dragonprime-reborn.ca

## Summary
A village shop that sometimes appears and sells one prank per day against another player: a mass mail, a news line, a scrolling village banner, a silly weapon or title for a day, or fake "vital info". It is a gold sink with social humour, and some of the default texts are crude.

## What it does
- **Appearance**: in the `storeloc` village only, with `chanceopen`% chance per village load (default 30) and at least `dks` dragon kills.
- **Entering**: the first visit ever plays a random door trick (water: −1 charm; shock: −10% HP or −1 charm; bellows: lose up to 250 gold, or all gold and −2 charm if under 100; doggie door: −1 gem or −2 charm). On later days the player picks how to enter (bell, knob, push, doggie door); the trick then has a 1 in 6/12/18/24 chance to fire. After a purchase the store is closed to that player until the next day.
- **Daily stock**: 18 prank slots in six groups of three. Each new game day every slot has its own `percentN` chance to be available, with one of three texts (A/B/C) picked at random. Each slot can be sold once per day (first buyer wins).
  - YoM (slots 1–3, default 3000/4000/5000 gold): system mail to every account ("X is weaker than...", "X's mother is so old that...", "X is dumber than..."). Players can opt out with the `user_prank` pref.
  - News (4–6, 15/35/55 gold): a news line about the victim.
  - Scroll (7–9, 1500/2000/2500 gold): a scrolling marquee about the victim on the `storeloc` village page for the rest of the day.
  - Weapon (10–12, 200/250/300 gold): victim's weapon name replaced until the next new day (not on someone carrying the "Chromatic Sword"; one weapon prank per victim per day).
  - Vital info (13–15, 500/650/800 gold): a fake "Vital Info" line in the victim's own character stats.
  - Title (16–18, 800/1250/1400 gold): victim's title replaced until the next new day; refused for players with a custom title.
- **Buying**: gold is taken first, then the buyer searches for a victim by name (not themselves). If the slot was taken meanwhile, or the weapon prank is not allowed, the gold is refunded. Each prank adds a "Someone just made a purchase from the Prankatorium" news line and increments the buyer's `totalpranks`.
- **New day (runonce)**: restores weapons and titles that still match the prank text, re-rolls all slots, and resets every player who has visited (pranker ≠ 0) to 19 ("may buy again").
- **Hall of Fame**: "Pranksters" ranking by pranks pulled, if `hof` is on.

## Settings
| Setting | Description | Default |
|---|---|---|
| storename | Name of the Prankatorium | Kacz's Prankatorium |
| owner | Owner's name | Kacz |
| sex | Owner's sex (0 male, 1 female) | 0 |
| storeloc | Village where it appears | server village name |
| chanceopen | Percent chance the shop appears per village view | 30 |
| dks | Minimum dragon kills to enter | 0 |
| limit | Limit pranks to once per DK | 0 |
| hof | Show Hall of Fame | 1 |
| percent1–18 | Daily chance each prank slot is available | 80, 30, 5, 95, 60, 20, 90, 20, 8, 90, 30, 15, 95, 25, 20, 85, 35, 18 |
| result1–18 | Today's text for each slot (0 none, 1–3 = A/B/C); rerolled daily | varies |
| 1prankN / 2prankN / 3prankN | The three text options for slot N (blank disables) | see source |
| cost1–18 | Gold cost per slot | 3000, 4000, 5000, 15, 35, 55, 1500, 2000, 2500, 200, 250, 300, 500, 650, 800, 800, 1250, 1400 |
| prankon1–18 | Account the slot was used on today (internal) | 0 |
| weapon10–12 | Victim's original weapon (internal) | (empty) |
| title16–18 | Victim's original title (internal) | (empty) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_prank | Block receiving the mass YoM pranks | 0 |
| totalpranks | Pranks this player has pulled | 0 |
| pranker | Today's state (0 never visited, 19 may enter, 20 inside, 1–18 prank bought today) | (empty) |

## Hooks
- `changesetting`: follows a renamed capital.
- `village`: shop nav and the scrolling prank banners.
- `footer-hof`: "Pranksters" HoF link.
- `newday-runonce`: restore weapons/titles, reroll stock, reset players.
- `dragonkill`: clears weapon/title prank records for a player who killed the dragon.
- `charstats`: fake "Vital Info" row for the victim.

## Database & files
No tables. Writes `accounts.weapon`, `accounts.title`, `accounts.name` directly; bulk-updates `module_userprefs`. Code is split into `modules/prankstore/prankstore.php` (run page), `prankstore_func.php` (door tricks) and `dohook/<hook>.php`.

## Notes
- **Bug (gold loss):** the "Leave" link on the victim-selection page (after the gold is already taken) says "You get your money back" but subtracts the cost again, so leaving charges the player twice.
- The victim search puts the POST `name` into a `LIKE` clause unescaped (a `%` is inserted after every character, which makes exploitation awkward but a quote still breaks the query).
- The title prank writes the new name and title with double-quoted SQL strings built from the victim's current name, unescaped; names containing `"` would break it.
- The YoM pranks loop over every account, including locked ones, and send one system mail each; on large servers this is slow and floods inboxes.
- "Vital info" is only visible to the victim in their own stats bar.
- The `limit` setting is never used. The HoF reads an undefined `$page`, so its page links all show page 1.
- `full_sanitize($last)` in the village hook and `frwhosend` are dead code.
