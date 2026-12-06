<?php
if ($session['user']['clanrank'] >= CLAN_MEMBER){
				addnav("Abteilungen");
				addnav("Vorschlagzimmer", "runmodule.php?module=clanabteilungen&op=vorschlag");
				addnav("Gewölbekeller", "runmodule.php?module=clanabteilungen&op=gewoelbe");
			}
?>