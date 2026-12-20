<?php
if ($session['user']['race'] == $race) {
			$session['user']['alive']=false;
			output("`)Als `\$Gefallener Engel`), verstoßen in das Totenreich, mußt du dort bis zum nächsten Tage verharren.`n");
			$session['user']['gravefights']=0;
			$session['user']['soulpoints']=0;
			$session['user']['deathpower']=0;
			}
?>