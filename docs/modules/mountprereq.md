# Mount Prerequisites and Bestiary

`classic-lotgd/mountprereq.php` · **Category:** Mounts · **Version:** 1.01 · **Author:** Iori, adapted from Mount Rarity by Red Yates, with additions by Thanatos and Aelia
**Requires:** None (optional: alignment, mountrarity, mountupgrade, speed)
**Source:** mountprereq.zip from dragonprime-reborn.ca

## Summary
Adds per-mount purchase requirements (alignment, favor, charm, donation points, race, gender, plus optional favor/point costs) and a "Bestiary" book in the stables describing each mount's stats and requirements.

## What it does
- **Requirements**: in the mount editor, each mount gets extra fields. In the stables, any active mount whose requirements the player does not meet has its "examine" link hidden, so it cannot be bought:
  - alignment below low / between low and high / above high (if the alignment module is active);
  - favor at least `favorreq` and at least `favorcost`;
  - charm at least `charmreq`;
  - available donation points at least `donationreq` and `donationcost`;
  - race equal to `racereq` (if set); gender equal to `sexreq` (unless "ignore").
- **Costs**: when a mount is bought, `favorcost` favor is taken (or given, if negative, with a "Ramius rewards" message) and `donationcost` donation points are spent.
- **Bestiary** (stables "Other" nav, if `boolview`): a contents page listing mounts (active only, if `viewactiveonly`) whose DK cost the player has reached and whose `boolshow` is on. Each entry shows costs (gold, gems, favor, points, feeding), the buff's special abilities computed from the mount buff (name, rounds, attack/defense percent, regeneration, damage shield, lifetap, minions, enemy modifiers, invulnerability, extra turns, agility from the speed module), the upgrade target and its requirements from mountupgrade, ownership requirements, rarity from mountrarity, and a free-text description. Each displayed field can be toggled by setting or overridden per mount with manual text.

## Settings
| Setting | Description | Default |
|---|---|---|
| boolview | Enable the Bestiary in the stable | 1 |
| viewactiveonly | Only show activated mounts in the bestiary | 1 |
| boolmountrarity | Show rarity if Mount Rarity is installed | 1 |
| boolmountupgrade | Show upgrade target if Mount Upgrade is installed | 1 |
| boolshowcost | Show mount cost | 1 |
| togglename | Show buff name | 1 |
| toggleround | Show buff rounds | 1 |
| toggleatkmod | Show attack bonus | 1 |
| toggledefmod | Show defense bonus | 1 |
| toggleregen | Show regeneration | 1 |
| toggledmgshld | Show damage shield | 1 |
| togglelifetap | Show lifetap | 1 |
| toggleminioncount | Show minion count | 1 |
| togglemaxbadguydamage | Show max enemy damage | 0 |
| togglebadguyatkmod | Show enemy attack modifier | 0 |
| togglebadguydefmod | Show enemy defense modifier | 0 |
| togglebadguydmgmod | Show enemy damage modifier | 0 |
| toggleinv | Show invulnerability | 0 |
| toggleffs | Show extra forest fights | 1 |
| toggleupgradeview | Allow viewing the upgraded mount | 1 |
| toggleupgradedks | Show upgrade DK requirement | 1 |
| toggleupgradelevels | Show upgrade level requirement | 1 |
| toggleupgradedays | Show upgrade day requirement | 1 |
| toggleupgradeffs | Show upgrade forest-fight requirement | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| viewed | Has ever viewed the bestiary | 0 |
| vieweddk | Viewed the bestiary this DK | 0 |

Mount preferences (`prefs-mounts`, set per mount in the mount editor):

| Preference | Description | Default |
|---|---|---|
| boolalign | Alignment condition (ignore / below low / between / above high) | 0 |
| alignlo | Low alignment | 0 |
| alignhi | High alignment | 0 |
| favorreq | Required favor | 0 |
| favorcost | Favor cost on purchase | 0 |
| charmreq | Required charm | 0 |
| donationreq | Required available donation points | 0 |
| donationcost | Donation points cost on purchase | 0 |
| racereq | Required race | (blank) |
| sexreq | Required gender (male / female / ignore) | 2 |
| boolshow | Show this mount in the bestiary | 1 |
| boolshowupgrade | Show this mount's upgrade in the bestiary | 1 |
| outputtext | Extra description text | (blank) |
| buffname, buffrounds, buffatkmod, buffdefmod, buffregen, buffdamagshield, bufflifetap, buffminioncount, buffmaxbadguydamage, buffbadguyatkmod, buffbadguydefmod, buffbadguydmgmod, buffinv, ffs, upgradedks, upgradelevels, upgradedays, upgradeffs | Manual text overriding each computed bestiary field | (blank) |

## Hooks
- `stables-nav` – hides mounts the player does not qualify for; adds the Bestiary link.
- `boughtmount` – charges favor and donation-point costs.
- `dragonkill` – resets `vieweddk`.

## Database & files
Reads the `mounts` table (cached per mount for 1 hour on the browse page) and object prefs of mountupgrade, mountrarity and speed.

## Notes
- **Fatal error:** the upgrade section calls `getmodulesetting('toggleupgradeview')`, which is not a LotGD function; viewing any mount that has a mountupgrade target crashes the page when mountupgrade is active.
- `alignhi` is read from the `alignlo` pref in the stables check, and the "between" condition lacks parentheses (`A && B || C`), so the high bound is effectively the low bound and the check can block mounts set to the other alignment modes.
- Name mismatches stop some fields from working: the damage shield toggle is read as `toggledamageshield` and its override as `buffdamageshield` (defined as `toggledmgshld`/`buffdamagshield`); the enemy damage override reads `badguydmgmod`; the upgrade-levels line prints the DK requirement.
- `mountprereq_calc()` runs `eval()` on mount buff values (admin-entered in the mount editor), the same technique the core uses for buff expressions.
- Requirements are only enforced by hiding the stables link (relies on forced navigation). The favor cost is taken on purchase even if favor has since dropped below it.
- `$mount[mountforestfights]` uses a bare constant name (error on PHP 8).
