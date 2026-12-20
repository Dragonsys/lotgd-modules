# Vault Guardian

`classic-lotgd/vaultguardian.php` · **Category:** Clan · **Version:** 1.2 · **Author:** Damien, modifications by CortalUX, fixed by Fieser-Kardinal
**Requires:** clanvault 1.99
**Source:** vaultguardian.zip from dragonprime-reborn.ca

## Summary
Lets players break into other clans' vaults (from the clanvault module) to steal gold and gems, and lets clan leaders hire a demon guardian from a sorcerer to protect their own vault. Also adds a paid clan-information option to the Dark Horse Tavern bartender.

## What it does
- **Clan vault page** (clanvault, `op=enter`): adds **Break into a Vault**; clan leaders also see **The Dark Sorcerer** (name from `sorcerername`, default Venom).
- **Break into a Vault**: lists all other clans with an Attack link. One attempt per player per day (`hasattacked`).
  - **Unguarded vault**: 1 in 3 chance to get in, otherwise noise scares the player off. Getting in steals a random 0-30% of the vault's gold and 0-20% of its gems; if `brSteal` is on it is actually removed from the vault and a message is posted in the victim clan's commentary.
  - **Guarded vault**: requires level 13+ and a PvP fight left (uses one). The player fights the clan's guardian (level 14, HP 50-125% of the player's max HP, attack/defence about 30 + weapon/armour level + DK-based bonus). Winning gives access to the vault as above and posts a news line. Losing costs all gold on hand and 10% experience.
- **Dark Sorcerer** (clan leaders):
  - Summon a guardian for `summonpricegold` (20,000) gold and `summonpricegems` (20) gems, paid from the leader's own pocket, and name it.
  - Upgrade the guardian's weapon or armour (levels 1-10, named by the `weapon1..10` and `armor1..10` settings). Each upgrade costs the base price x (next level): weapon 5,000 gold / 5 gems base, armour the same.
  - Cancel the deal.
  - Trying to summon or upgrade without enough gold or gems sets the player's HP to 0 ("journey to the shades").
- **Daily upkeep**: the guardian is supposed to cost `pricetokeepguardianalive` (1,000) gold per day from the vault; if unpaid it loses armour/weapon levels and finally disappears, with a news line and a clan commentary message.
- **Dark Horse Tavern**: on the bartender screen, **Ask about other Clans** lets the player search clan names and, for `infocost` (100) gold, see a clan's vault gold, gems and whether it is guarded.

## Settings
| Setting | Description | Default |
|---|---|---|
| sorcerername | Name of the sorcerer | Venom |
| summonpricegold | Gold to summon the guardian | 20000 |
| summonpricegems | Gems to summon the guardian | 20 |
| upgradeweapongold | Gold for a weapon upgrade (x next level) | 5000 |
| upgradeweapongems | Gems for a weapon upgrade (x next level) | 5 |
| upgradearmorgold | Gold for an armour upgrade (x next level) | 5000 |
| upgradearmorgems | Gems for an armour upgrade (x next level) | 5 |
| pricetokeepguardianalive | Daily payment from the clan vault | 1000 |
| infocost | Gold for clan information at the Dark Horse | 100 |
| brSteal | Breaking in actually removes the gold/gems | 1 |
| weapon1 ... weapon10 | Guardian weapon names | Venomous Spear ... Spiritual Black Dimension |
| armor1 ... armor10 | Guardian armour names | Blood Armor ... Powers of Immortals |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hasattacked | Has broken into a vault today | 0 |

Per clan (`prefs-clans`): `hasguardian` (0), `guardianname` ("Finarfin Carnes?r", with a Latin-1 accented letter that may display wrongly on UTF-8 servers), `guardianarmorlevel` (1), `guardianweaponlevel` (1).

## Hooks
- `footer-runmodule`: adds the vault navs on the clanvault page.
- `newday-runonce`: guardian upkeep.
- `newday`: resets `hasattacked`.
- `header-forest`, `footer-forest`: Dark Horse bartender clan information.

## Database & files
No own tables. Reads and writes clanvault's per-clan prefs `vaultgold` and `vaultgems`; reads `clans`; posts to `clan-<id>` commentary.

## Notes
- The daily upkeep is effectively broken: it runs in `newday-runonce`, so it only checks the clan of whichever player triggers the server's new day; it reads the price as a clan pref (`pricetokeepguardianalive`) instead of the setting, so the price is 0 and the guardian is always "paid"; and it reads the weapon level from the misspelled `guardianweaponrlevel`.
- The losing branches of the guardian fight and of the sorcerer's "deadly spell" set HP to 0 and offer a Shades link, but do not mark the player dead.
- Robbing an unguarded vault has no level or PvP-fight requirement.
- The clan name search escapes quotes with `str_replace`; because every character is separated by `%`, this is not exploitable.
- The guardian name typed by the leader is stored and shown with colour codes allowed.
