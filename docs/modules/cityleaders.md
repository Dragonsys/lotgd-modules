# City Leaders

`classic-lotgd/cityleaders.php` · **Category:** Cities · **Version:** 20070207 · **Author:** Sixf00t4, idea from Sneakabout
**Requires:** cityprefs 20051101
**Source:** Cities__cityleadersandfunds.zip from dragonprime-reborn.ca

## Summary
Lets the citizens of each city elect a leader through a revolt/campaign/vote cycle. The leader gets chambers to change the city hall texts and title. Several parts of the code are broken (see Notes), so test carefully before enabling.

## What it does
- **Citizenship**: uses the cities module's `homecity`. In any city hall, a player can "Apply for citizenship", which switches their home city (with a news line) and clears any campaign.
- **Village**: adds a link to the city hall under the tavern nav heading. If a leader is in office, a placard shows the leader's notice. Otherwise the village shows "The village is in revolt!", the campaign banners of candidates from that city, and the time left in the current stage.
- **City hall** (for citizens of that city):
  - Leader in office (status 1): "Ask for an election". When enough citizens ask (see `anarchy`), the city goes to status 2.
  - Taking runners (status 2, lasts `clength`, default 1 week): "Run for leader" for `goldcost` gold and `gemscost` gems (defaults 5000 and 5), then "Buy or edit banner" to write a campaign message.
  - Voting (status 3, lasts `vlength`, default 2 days): "Vote" for one candidate from the same home city.
  - Stage changes happen when someone views a village of that city after the period has ended; at the end of voting the candidate with the most votes is inaugurated, gets a system mail and a news line.
  - "Center council" chat for the city.
- **Leader chambers**: change the city hall description, placard message, title, citizen name, city hall name, toggle new citizenship applications; "The U.K." is a chat room shared by all leaders (also linked from the grotto).
- **Bio**: "Allegiance to: <home city>".

## Settings
| Setting | Description | Default |
|---|---|---|
| anarchy | Percent of citizens needed to call for an election | 51 |
| clength | Campaigning length | 1 week |
| vlength | Voting length | 2 days |
| term | Use terms (otherwise the leader must be voted out) | 0 |
| tlength | Length of a term | 1 month |
| gemscost | Gems to run for office | 5 |
| goldcost | Gold to run for office | 5000 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| voted | Voted (or called for revolt) this election | 0 |
| votes | Votes received | 0 |
| run | Running in the election | 0 |
| banner | Campaign banner | (empty) |

City preferences (`prefs-city`):

| Preference | Description | Default |
|---|---|---|
| on | Allow leaders for this city | 1 |
| newcits | Allow new citizenship applications | 1 |
| date | Start of the current stage | 2005-01-01 00:00:00 |
| cityhall | Name of the city hall | City Hall |
| leader | Account id of the city leader | 0 |
| title | Leader's title | Mayor |
| header | Placard notice | I'll get around to changing this when I figure out how. |
| cheader | City hall description | You enter the city hall, where nothing really seems to be going on at the moment. |
| votes | Votes for an election | 0 |
| citizens | What citizens are called | citizens |
| status | 1 Leader elected / 2 Taking runners / 3 Voting | 2 |

## Hooks
- `village`: placard or revolt banners, stage changes, city hall link.
- `bioinfo`: allegiance line.
- `superuser`: "The U.K." link.
- Provides hooks: `cityleaders` (city hall options, used by cityfunds), `cityleaders-leader` (chamber options).

## Database & files
Module prefs/objprefs; commentary sections `cityhall-<cityid>` and `The-UK`. Install sets `date` for city ids 1..N based on the row count of the `cityprefs` table. Uses `modules/cityprefs/lib.php`.

## Notes
- **Broken chambers:** there are two `case "change":` blocks. The first (meant for the citizenship toggle) always runs, so "Change title", "citizen appellation" and "city hall name" overwrite that field with the literal text `newcits` instead of showing a form. The "Auto deny / Allow new citizen applications" links use `sop=appl`, which has no handler.
- **Revolt math is inverted:** the check is `round(citizens / votes) >= anarchy`, so in a city with 51+ citizens the first request starts a revolt, while a smaller city can never reach one.
- Terms never expire: the status-1 timer check is inside the `else` branch that only runs when status is not 1.
- Players who asked for a revolt have `voted` set and therefore cannot vote in the following election.
- Inauguration sorts all candidates of all cities by the text `votes` value and only makes the last row overall the leader, so the winner may be missed (or come from another city), and "10" sorts below "9".
- `modulehook("cityleaders", array(status=>$status))` uses a bare constant `status`, which is a fatal error on PHP 8.
- The candidate banner is stored unescaped and put back raw inside the `<textarea>` of the banner form (only the candidate sees it).
