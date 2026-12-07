# Violet and Seth Lovers

`modules/lovers.php` · **Category:** Inn · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None

> **Bundled with Resurrection v1.1.0.** [Legend of the Green Dragon Resurrection](https://git.dragonroost.org/Dragonsys/legend-of-the-green-dragon-resurrection) ships its own modified copy of this module under the same version number, reworked for PHP 8.4 and its security rules. On a Resurrection server, use that copy, not this file. A fresh Resurrection install activates it by default.

## Summary
The core inn romance system: male players flirt with Violet (the barmaid), female players with Seth (the bard), gaining or losing charm and eventually marrying them. Also lets players chat with the same-sex NPC for a charm rating. Core gameplay; usually left enabled.

## What it does
At the inn under "Things to do": "Flirt with <partner>" and "Chat with Seth" (men) / "Gossip with Violet" (women). Partner names come from `get_partner()` / game settings.

**Flirting (once per day, `seenlover`):** seven escalating options. Each succeeds if a roll from your charm up to a threshold reaches the threshold, so success is guaranteed once charm is at or above it:

| Option (Violet / Seth) | Threshold | On success | On failure |
|---|---|---|---|
| Wink / Wink | 2 | +1 charm if under 4 | — |
| Kiss her hand / Flutter eyelashes | 4 | +1 if under 7 | — |
| Peck on the lips / Drop hanky | 7 | +1 if under 11 | — |
| Sit on your lap / Buy you a drink | 11 | +1 if under 14 | −1 if 1–9 |
| Grab backside / Kiss him soundly | 14 | +1 if under 18 | −1 if 1–12 |
| Carry upstairs / Seduce | 18 | +1 if under 25, −2 forest fights, news item | −1 if above 0 |
| Marry | charm ≥ 22 | married, "Lover's Protection" buff, news item | lose all forest fights for the day |

**Married to the NPC:** visiting once a day gives a 3-in-4 chance of +1 charm and the "Lover's Protection" buff (60 rounds, defense ×1.2), or 1-in-4 of a grumpy refusal and −1 charm. Every new day a married player loses 1 to max(1, round(0.85 × √DKs)) charm; at 0 charm or below the NPC leaves them (news item, charm reset to 0, marriage ended).

**Chat:** the same-sex friend rates your looks from charm ±1 (bands from ≤0 to 19+); "Discuss Sports" / "Gossip" are flavour only.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seenlover | Visited lover today | No |

## Hooks
- `newday` — resets `seenlover`; married charm decay and possible break-up.
- `inn` — flirt and chat links.

## Database & files
Subfolder `modules/lovers/`:
- `lovers_violet.php` — flirting/married logic for male players.
- `lovers_seth.php` — flirting/married logic for female players.
- `lovers_chat_seth.php` — male players chatting with Seth.
- `lovers_chat_violet.php` — female players chatting with Violet.

Install migrates an old `seenlover` column from `accounts` into module prefs and drops the column.

## Notes
- Marriage to the NPC is stored as `marriedto = INT_MAX` (newday checks the literal 4294967295).
- All seven flirt options are offered at once, so a player can try any of them directly; failures still cost charm or turns.
- In both chat files, charm of −4 or lower falls through to the `default` branch and gets the top compliment ("most handsome/beautiful ever").
- `lovers_install()` calls `unset($session['user']['seenlover'])` without `global $session`, so it does nothing.
