# Easter Egg Hunt

`classic-lotgd/easteregghunt.php` · **Category:** General · **Version:** 1.0 · **Author:** CortalUX
**Requires:** eastertown 1.0, easterbank 1.0
**Source:** easteregghunt.zip from dragonprime-reborn.ca

## Summary
An unfinished letter-collecting competition: players gather lettered eggs and redeem words ("codes") at the Easter Bank for points shown in a Hall of Fame list. The bundled readme marks it UNSTABLE, and the code is broken in several core places; not recommended.

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced. It is also unfinished and marked unstable, so it would need a complete rewrite.

## What it does (as intended)
- Players get letter eggs from: training victory/defeat (letter from "trainingwin"/"trainingdefeat"), PvP wins (two "P" eggs), and 1 in 10 forest victories. PvP losses and 1 in 10 forest defeats drop all eggs of one letter.
- A random village event (chance 50) brings one of two vendors, Abigail or Markun, selling the letters in the `abigail` / `markun` settings for `abigail-gems` / `markun-gems` gems each (default 10). A player gets up to 3 vendor visits (`vchance`).
- At the Easter Bank, Whitton lists four codes and lets players redeem their login name (`pointsforname` points) or a code (`pcodeone`…`pcodefour` points) by spending the matching letters.
- Hall of Fame "Easter Egg Hunt" page ranks players by points if `hallfame` is on.
- Install: copy files to `modules/` and activate (readme in `modules/easteregghunt/easteregghunt/readme.txt`).

## Settings
| Setting | Description | Default |
|---|---|---|
| abigail | What letters does Abigail sell? | abigail |
| abigail-gems | Gems she charges for a letter | 10 |
| markun | What letters does Markun sell? | wxyzmakko |
| markun-gems | Gems he charges for a letter | 10 |
| pointsforname | Points for making login name (0 turns login redeeming off) | 100 |
| codeone | Code one | green |
| pcodeone | Points for code one | 50 |
| codetwo | Code two | dragon |
| pcodetwo | Points for code two | 60 |
| codethree | Code three | qexelcrag |
| pcodethree | Points for code three | 50 |
| codefour | Code four | easter |
| pcodefour | Points for code four | 50 |
| hallfame | Show users with most points in Hall of Fame? | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| points | Easter Egg Hunt points | 0 |
| letters | Current letters (view only; `letter|count,...`) | |
| vchance | Vendor chances left | 3 |
| chance | Seen all vendors? | 0 |
| curvendor | Current vendor (0 none, 1 Abigail) | 0 |

## Hooks
- `newday` – resets `chance`.
- `village`, `villagetext` – registered but empty.
- `easterbank-text`, `easterbank-footer` – code list and redeem navs at the Easter Bank.
- `footer-hof` – Hall of Fame link.
- `charstats` – letters and points.
- `training-victory`, `training-defeat`, `pvpwin`, `pvploss`, `battle-victory`, `battle-defeat` – give or take letters.
- Event hook `village` – vendor encounter (chance 50).

## Database & files
No tables; letters and points are module prefs. Readme in `modules/easteregghunt/easteregghunt/readme.txt`.

## Notes
- **Will not load on PHP 8:** `easteregghunt_str_split` uses `$x{$z}` curly-brace string offsets.
- Even on older PHP the helper is broken: `easteregghunt_str_split` reads an undefined `$string` and returns nothing, so `easteregghunt_filter` always returns "" and `easteregghunt_inrletter` returns no letter. `easteregghunt_getletters` also has no `return`, so the letters charstat is empty.
- Because the filtered codes are empty, `easteregghunt_lcheck` always succeeds: every "Redeem" link is offered and can be used repeatedly for points without owning any letters.
- Any redeem `type` other than `one` is treated as the login code; the "Redeem Yer Login" link points to `op=login`, which `run()` does not handle.
- The vendor letter links register the nav literally as `op=shop&l=%s`, so clicking a real letter goes to badnav.
- Hall of Fame reads an undefined `perpage` setting (0): the page loop never ends when anyone has points, and values are printed from an undefined `$names` array.
- The event-chance expression uses an undefined `$bought`, so it always returns 50.
