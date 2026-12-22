# Loveshack

`classic-lotgd/loveshack.php` · **Category:** Gardens · **Version:** 1.1 · **Author:** CortalUX, rewrite by Oliver Brendel
**Requires:** None (uses drinks and friendlist if present)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A flirting bar reached from the Gardens, where players can send each other drinks, roses, kisses or slaps by system mail, and chat at the bar. This is a cut-down version of CortalUX's marriage-module Loveshack, and much of its flirt-point logic is commented out.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one. It only plugs into a marriage module, and the marriage modules are not planned either.

## What it does
- **Gardens nav** ("Funny Noises" section): "The Loveshack" link, in every village when `lall` is on (default), otherwise "<village> Loveshack" only in `loveloc`.
- **Inside** (`op=loveshack`):
  - **Talk to <bartender>**: shows how many interactions the player has used today out of `maxDayFlirt`, and lists players stored in the `flirtsreceived` pref with quick links (drink, roses, kiss, slap, plus any `loveshack-items` shortcuts).
  - **The Bar**: drinks menu (via the `ale` hook) and a commentary area (section `loveshack`).
  - **Buy someone a Drink / Roses, Kiss someone, Slap someone**: a name search form, then pick a target. Drinks cost `prdrink` gold (25) and roses `prroses` gold (40). Kisses and slaps are free. Each action counts toward `maxDayFlirt` (default 10). The target gets a system mail ("A Drink from …", "A SLAP!!!", etc.).
  - If the friendlist module says the target has ignored the player, the action is refused.
- Other modules can add flirt items and texts via the `loveshack-items` hook.
- The code is meant to add two Loveshack-only drinks, "Love Brew" and "Heart Mist", when the drinks module is installed (see Notes). Drinks get two object prefs: served in the Loveshack, and Loveshack-only.
- New day: resets the daily flirt count and the "in shack" flag.

## Settings
| Setting | Description | Default |
|---|---|---|
| loveDrinksAdd | Status of Loveshack drinks (hidden) | 0 |
| lall | Show the Love Shack in all villages? | Yes |
| loveloc | If no, where does the Love Shack appear? | capital |
| bartendername | Name of the bartender | Jatti |
| genderbartender | Gender of the bartender (Male/Female) | Male |
| sg | Same-gender flirts allowed? | Yes |
| maxDayFlirt | Maximum flirts per day (1–100) | 10 |
| podrink | Flirt points for buying someone a drink | 2 |
| prdrink | Cost of buying someone a drink | 25 |
| poroses | Flirt points for buying someone roses | 10 |
| prroses | Cost of buying someone roses | 40 |
| poslap | Flirt points lost for slapping someone | 5 |
| pokiss | Flirt points for kissing someone | 12 |
| chancefail | Chance for someone's flirt to fail (0–100) | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| inShack | Is this user in the Loveshack? (view only) | 0 |
| flirtsfaith | Amount of times been unfaithful | 0 |

Undeclared prefs used: `flirtsToday`, `flirtsreceived`.

**prefs-drinks** (per drink):
| Preference | Description | Default |
|---|---|---|
| drinkLove | Is this drink served in the Loveshack? | Yes |
| loveOnly | Is this drink Loveshack only? (enum, 1 = No, 0 = Yes) | No |

## Hooks
- `gardens`: adds the Loveshack nav and clears `inShack`.
- `drinks-text`: renames the bar, barkeep and return link while the player is in the Loveshack.
- `drinks-check`: allows or hides drinks depending on whether the player is in the Loveshack.
- `moderate`: meant to add the `loveshack` section to moderation, but only when an undefined setting `flirttype` is 1.
- `newday`: resets `flirtsToday` and `inShack`.

## Database & files
- Is meant to insert two rows into the `drinks` table on install (positional `INSERT … VALUES`, so it depends on the exact drinks table layout) and deletes them on uninstall.
- Helper files in `modules/loveshack/`: `loveshack.php` (the shack page), `flirtform.php`, `flirtlist.php`, `lovedrinks.php`, `loveshack_func.php`, and `dohook/<hookname>.php` for each hook.
- Commentary section `loveshack`.

## Notes
- **Security:** the name search in `flirtform.php` puts the POSTed `whom` into SQL unescaped (`login LIKE '%$whom%'`), so it is SQL-injectable.
- Flirt points are never actually recorded: every `loveshack_modifyflirtpoints` call is commented out, and nothing in this module writes `flirtsreceived`, so the Talk list stays empty unless another module fills it.
- The fail roll reads setting `fail`, but the setting is named `chancefail`, so flirts never fail. The charm-loss helper reads an undefined `flirtCharis`, and the "too charming / not charming enough" checks read undefined `charmlevel*` settings, so they are inactive too.
- `run()` loads `modules/loveshack/general.php` for an empty op (also for `chapel`/`oldchurch`), and that file is not included. Only `op=loveshack` works, which is what the Gardens link uses.
- The drink installer stores its object prefs under module `marriage` instead of `loveshack`, and looks the second drink up as "Heart Misy" (typo), so the Loveshack-only flag is not set correctly. Install only calls the drink installer when the undefined local `$SCRIPT_NAME` equals "modules.php", so in practice the drinks are never added.
- `flirtlist.php` uses `each()`, which was removed in PHP 8.
