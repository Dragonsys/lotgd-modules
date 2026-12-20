<?php

//Idee und Umsetzung
//Morpheus aka Apollon & Lilith
//2005 fuer logd.at(LoGD 0.9.7 +jt ext (GER) 3)
//Erst Umsetzung fuer 1.0.X BansheeElhayn, Umsetzung als Standalone und Verbesserung by Apollon
//Mail to Morpheus@magic.ms or Apollon@magic.ms

function burg_getmoduleinfo() {
	$info = array(
		"name"=>"Die Burg",
		"version"=>"1.2",
		"author"=>"Apollon",
		"category"=>"Burg",
		"download"=>"http://dragonprime.net/users/Apollon/",
		"settings"=>array(
			"Burg Settings,title",
			"burgloc"=>"Wo erscheint die Burg?,location|".getsetting("villagename", LOCATION_FIELDS),
			"bube"=>"Welcher Text soll in der Stadtbeschreibung stehen,text|`n`6Hoch ueber der Stadt liegt die Burg, von wo aus die Herrscher das Geschehen der Stadt leiten.`n`0",
			"buna"=>"Wie heisst die Burg,text|Drakenstein",
		),
	);
	return $info;
}

function burg_install(){
		output("Die Burg wird installiert.");
		module_addhook("village");
		module_addhook("village-desc");
		module_addhook("moderate");
		return true;
}

function burg_uninstall(){
	output("Die Burg wird deinstalliert.");
	return true;
}

function burg_dohook($hookname, $args){
	global $session;
	switch($hookname){
	case "village":
		$display = true;
		if ($session['user']['location'] == get_module_setting("burgloc")){
			addnav($args['fightnav']);
			addnav("Zur Burg", "runmodule.php?module=burg");
		}
		break;

		case ("village-desc"):
		if ($session['user']['location'] == get_module_setting("burgloc")){
			$loc = get_module_setting("burgloc");
			$bb = get_module_setting("bube");
			output("%s",$bb);
		}

		case "moderate":
		$args['burg'] = translate_inline("Burg");
		break;
		
	}
	return $args;
}

function burg_run() {
	global $session;
	$bulo = get_module_setting("burgloc");
	$bn = get_module_setting("buna");
	$op = httpget('op');
	$what = httpget('what');
	require_once("lib/commentary.php");
	require_once("common.php");
	page_header("Burg %s",$bn);
	
	if ($op == "") {
		output("`3`nHoch ueber `6%s`3, auf einem maechtigen Berg, liegt Burg `6%s`3, der Sitz der Goetter des Reiches.`n",$bulo,$bn);
		output("`3Ein maechtiges Tor, das von 2 grossen, grimmig drein blickenden `4Trollkriegern `3bewacht wird, fuehrt in den Hof, der mit Pflastersteinen verkleidet ist.");
		output("`3Die hohen Mauern der Burg scheinen unueberwindlich zu sein und der Turm weit in den Himmel zu reichen, von dort muss man einen wundervollen Blick haben.`n");
		modulehook("burg_beschreibung");
		output("`n`3Neben dem Burgfried liegen, rechts und links, jeweils 2 Gebaeude, in denen verschiedene Institutionen untergebracht sind und in denen die Goetter wohnen. Auf dem Hof stehen einige Krieger und Buerger, die sich unterhalten:`n`n");
		addcommentary();
		viewcommentary("burg","`3Hinzufuegen:`0",25,"sagt");
		addnav("Die Burg");
		addnav("Auf den Turm","runmodule.php?module=burg&op=turm");
		addnav("In die Burgschenke","runmodule.php?module=burg&op=schenk");
		modulehook("burg");
		addnav("Vor dem Burgtor");
		villagenav();
	}
	
	if ($op=="turm") {
		output("`3`nDu betrittst den Turm und gehst die Treppen hinauf, was sich als sehr anstrengend erweist. ");
		output("`3Du kommst an einem Fenster vorbei und der Blick nach draussen zeigt Dir, das Du schon in enormer Hoehe bist, wie muss der Blick erst von ganz oben sein.");
		switch(e_rand(1,12)) {
			
			case 1:
			case 2:
			case 3:
			case 4:
			case 5:
			case 6:
			case 7:
			case 8:
			case 9:
			output("`n`n`3 Schliesslich erreichst Du die Plattform und geniesst die wundervolle Aussicht, weit ueber das Dorf und den Wald.");
			output("`3 Du bleibst noch einen Moment stehen und begibst Dich dann zurueck in den Burghof.");
			addnav("Zurueck");
			addnav("Zurueck zum Burghof","runmodule.php?module=burg");
			break;
			
			case 10:
			case 11:
			output("`n`n`3 Schliesslich erreichst Du die Plattform und geniesst die wundervolle Aussicht, weit ueber das Dorf und den Wald, man kann sogar den Brunnen genau erkennen und die Blumen im Garten.`n`n");
			output("`^Das Ganze ist so inspirierend, dass Du an Charme gewinnst.");
			$session['user']['charm']+=1;
			addnav("Zurueck");
			addnav("Zurueck zum Burghof","runmodule.php?module=burg");
			break;
			
			case 12:
			output("`n`n`3 Fast bist Du oben, da trittst Du auf einen lockeren Stein und verlierst das Gleichgewicht.");
			output("`3 Im letzten Moment kannst Du Dich noch an einem kleinen Balken festhalten, bemerkst aber zu spaet, dass dieser nur lose vor einem Fenster sitzt und stuertzt den Bergfried hinab.`n`n`4Du bist tot.");
			$session['user']['alive']=false;
			$session['user']['deathpower']+=15;
			$session['user']['hitpoints']=0;
			$session['user']['gold']=0;
			$session['user']['experience']*=0.97;
			addnews("`2%s `4fiel sehr tief, schlug hart auf und brach sich das Genick.",$session['user']['name']);
			addnav("Taegliche News","news.php");
			break;
			}
	}
	
	if($op=="schenk") {
		page_header("Die Burgschenke");
		if($what=="") {
			output("`3`nAls Du die Burgschenke, einen grossen, geraeumigen Gewoelbekeller mit Tischen und Baenken, betrittst, steigt Dir der Geruch von guten Speisen direkt in die Nase und kitzelt Deinen Gaumen. Auf der Tafel, die hinter dem Wirt an der Theke haengt, kannst Du folgendes lesen:`n`n");
			output("`7`c- - -  SPEISEN  - - -`c`n");
			output("`6Maisbrei:`n`3Leckerer Brei aus frischem Mais, dazu frisches Obst aus dem eigenen Burggarten.`n`n");
			output("`qRebhuhn:`n`3Heute im Wald gejagt, gut durchgebraten, dazu frische Knoedel, auch aus eigenen Zutaten.`n`n");
			output("`2Wildschwein:`n`3Wurde vorhin erst geliefert, ganz frisch und gut durchgebraten, dazu frisches Brot aus der Burgbaeckerei.`n`n`n");
			output("`7`c- - -  GETRAENKE  - - -`c`n");
			output("`#Frisches Quellwasser:`n`3Direkt aus der burgeigenen Quelle, schoen kuehl und erfrischend.`n`n");
			output("`5Traubensaft:`n`3Aus der letzten Ernte der burgeigenen Weinberge.`n`n");
			output("`&Frische Milch:`n`3Direkt aus den burgeigenen Staellen.`n`n");
			$maiscost=$session['user']['level']*11;
			$rebhuhncost=$session['user']['level']*25;
			$schweincost=$session['user']['level']*35;
			$wassercost=$session['user']['level']*8;
			$saftcost=$session['user']['level']*10;
			$milchcost=$session['user']['level']*12;
			addnav("Zurueck");
			addnav("Zurueck zur Burg","runmodule.php?module=burg");
			addnav("Speisen");
			addnav("`6Maisbrei `^($maiscost Gold)","runmodule.php?module=burg&op=schenk&what=mais");
			addnav("`qRebhuhn `^($rebhuhncost Gold)","runmodule.php?module=burg&op=schenk&what=braten");
			addnav("`4Wildschwein `^($schweincost Gold)","runmodule.php?module=burg&op=schenk&what=wild");
			addnav("Getraenke");
			addnav("`#Quellwasser `^($wassercost Gold)","runmodule.php?module=burg&op=schenk&what=wasser");
			addnav("`5Traubensaft `^($saftcost Gold)","runmodule.php?module=burg&op=schenk&what=saft");
			addnav("`&Milch `^($milchcost Gold)","runmodule.php?module=burg&op=schenk&what=milch");
		}
		
		if($what=="mais") {
			if ($session['user']['gold'] >= ($session['user']['level']*11) && $session['user']['turns']>0) {
				switch(e_rand(1,3)) { 
					
					case 1:
					output("`n`3Du isst den `6Maisbrei mit dem Obst `3voll Genuss und bis zum letzten Happen.");
					output("`3Du fuehlst dich satt und zufrieden, jetzt koenntest glatt noch ein Monster erschlagen.`n`n"); 
					$session['user']['turns']+=1;
					$session['user']['gold']-=($session['user']['level']*11);
					break;
					
					case 2:
					output("`n`3Du isst den `6Maisbrei mit dem Obst `3voll Genuss und bis zum letzten Happen.");
					output("`3Du fuehlst dich satt und so voll, dass Du die Zeit fuer 1 Waldkampf verlierst.`n`n"); 
					$session['user']['turns']-=1; 
					$session['user']['gold']-=($session['user']['level']*11);
					break;
					
					case 3:
					output("`n`3Du isst den `6Maisbrei mit dem Obst `3voll Genuss.");
					output("`3Das war wirklich lecker!`n`n");
					$session['user']['gold']-=($session['user']['level']*11);
					break;
				}
		    } else if ($session['user']['turns']<=0) {
					output("`n`3 Der Wirt schaut Dich an und sagt: `#\"So kurz vor dem Schlafen solltest Du aber nichts mehr essen, das gibt nur Alptraeume, komm morgen noch mal wieder.\"");
			} else {
					output("`n`3Der Wirt sieht Dich nur fragend an und schuettelt dann mit dem Kopf: `#\"Das kannst Du Dir wohl nicht leisten, mein Freund.\"");
			}
		addnav("Zurueck");
		addnav("Zurueck","runmodule.php?module=burg&op=schenk");
		}
		
		if ($what=="braten") {
			if ($session['user']['gold'] >= ($session['user']['level']*25) && $session['user']['turns']>0) {
				switch(e_rand(1,4)) { 
				
				case 1:
				case 2:
				output("`n`3Du isst das `qRebhuhn und die Knoedel `3mit Genuss und bis zum letzten Happen.");
				output("`3DU fuehlst dich satt und zufrieden, Deine Wunden beginnen zu heilen und Du koenntest glatt noch ein Monster erschlagen.`n`n"); 
				$session['user']['turns']+=1;
				$session['user']['gold']-=($session['user']['level']*25);
				$session['user']['hitpoints'] +=(2.5*($session['user']['level']));
				if ($session['user']['hitpoints'] > $session['user']['maxhitpoints']) $session['user']['hitpoints'] = $session['user']['maxhitpoints'];
				break;
				
				case 3:
				case 4:
				output("`n`3Du isst das `qRebhuhn und die Knoedel `3mit Genuss und bis zum letzten Happen.");
				output("`3DU fuehlst dich satt und so voll, dass Du die Zeit fuer 1 Waldkampf verlierst, aber Deine Wunden beginnen zu heilen.`n`n");
				$session['user']['turns']-=1; 
				$session['user']['gold']-=($session['user']['level']*25);
				$session['user']['hitpoints'] += (2.5*$session['user']['level']);
				if ($session['user']['hitpoints'] > $session['user']['maxhitpoints']) $session['user']['hitpoints'] = $session['user']['maxhitpoints'];
				break;
				
				}
			} else if ($session['user']['turns']<=0) {
				output("`n`3 Der Wirt schaut Dich an: \"`#So kurz vor dem Schlafen solltest Du aber nichts mehr essen, das gibt nur Alptraeume, komm morgen noch mal wieder.\"");
			} else {
				output("`n`3Der Wirt sieht Dich nur fragend an und schuettelt dann mit dem Kopf: `#\"Das kannst Du Dir wohl nicht leisten, mein Freund.\"");
			}
		addnav("Zurueck");
		addnav("Zurueck","runmodule.php?module=burg&op=schenk");
		}
		
		if($what=="wild") {
			if ($session['user']['gold'] >= ($session['user']['level']*25) && $session['user']['turns']>0) {
				switch(e_rand(1,4)) { 
					
					case 1:
					output("`n`3Du isst das `2Wildschwein mit Brot `3voll Genuss und bis zum letzten Happen.");
					output("`3Du fuehlst dich satt und super gut, jetzt koenntest Du glatt noch ein Monster erschlagen.`n`n"); 
					$session['user']['turns']+=1;
					$session['user']['gold']-=($session['user']['level']*35);
					$session['user']['hitpoints'] = ($session['user']['maxhitpoints']*1.02);
					break;
					
					case 2:
					case 3:
					case 4:
					output("`n`3Du isst das `2Wildschwein mit Brot `3mit Genuss und bis zum letzten Happen.");
					output("`3Du fuehlst dich satt und so voll, dass Du die Zeit fuer 1 Waldkampf verlierst, aber Deine Wunden sind verheilt und Du fuehlst Dich super!`n`n");
					$session['user']['turns']-=1; 
					$session['user']['gold']-=($session['user']['level']*35);
					$session['user']['hitpoints'] = ($session['user']['maxhitpoints']*=1.01);
					break;
					
					}
			} else if ($session['user']['turns']<=0) {
				output("`n`3 Der Wirt schaut Dich an: \"`#So kurz vor dem Schlafen solltest Du aber nichts mehr essen, das gibt nur Alptraeume, komm morgen noch mal wieder.\"");
			} else {
				output("`n`3Der Wirt sieht Dich nur fragend an und schuettelt dann mit dem Kopf: `#\"Das kannst Du Dir wohl nicht leisten, mein Freund.\"");
			}
		addnav("Zurueck");
		addnav("Zurueck","runmodule.php?module=burg&op=schenk");
		}
		
		if($what=="wasser") {
			if ($session['user']['gold'] >= ($session['user']['level']*8) && $session['user']['turns']>0) {
				switch(e_rand(1,10)) { 
					
					case 1:
					case 2:
					case 3:
					case 4:
					case 5:
					case 6:
					case 7:
					case 8:
					output("`n`3Aaaaah, das `#Wasser `3war wirklich lecker und erfrischend!");
					$session['user']['gold']-=($session['user']['level']*8);
					break;
					
					case 9:
					case 10:
					output("`n`3Aaaaah, das `#Wasser `3war wirklich lecker und erfrischend!");
					output("`3Du fuehlst Dich erholt und spuerst, wie sich Deine Wunden schliessen."); 
					$session['user']['gold']-=($session['user']['level']*8);
					$session['user']['hitpoints'] += (2.5*$session['user']['level']);
					if ($session['user']['hitpoints'] > $session['user']['maxhitpoints']) $session['user']['hitpoints'] = $session['user']['maxhitpoints'];
					break;
				}
			} else if ($session['user']['turns']<=0) {
				output("`n`3 Der Wirt schaut Dich an: \"`#So kurz vor dem Schlafen solltest Du aber nichts mehr so Kaltes trinken, das gibt nur Alptraeume, komm morgen noch mal wieder.\"");
			} else {
				output("`n`3Der Wirt sieht Dich nur fragend an und schuettelt dann mit dem Kopf: `#\"Das kannst Du Dir wohl nicht leisten, mein Freund.\"");
			}
		addnav("Zurueck");
		addnav("Zurueck","runmodule.php?module=burg&op=schenk");
		}
		
		if($what=="saft") {
			if ($session['user']['gold'] >= ($session['user']['level']*10) && $session['user']['turns']>0) {
				switch(e_rand(1,10)) { 
					
					case 1:
					case 2:
					case 3:
					case 4:
					case 5:
					case 6:
					case 7:
					case 8:
					output("`n`3Aaaaah, der `5Traubensaft `3war wirklich lecker und erfrischend!");
					$session['user']['gold']-=($session['user']['level']*10);
					break;
					
					case 9:
					case 10:
					output("`n`3Aaaaah, der `5Traubensaft `3war wirklich lecker und erfrischend!");
					output("`3Deine Wunden schliessen sich und Du fuehlst Dich super!"); 
					$session['user']['gold']-=($session['user']['level']*10);
					$session['user']['hitpoints'] = ($session['user']['maxhitpoints']*=1.01);
					break;
				
				}
			} else if ($session['user']['turns']<=0) {
				output("`n`3 Der Wirt schaut Dich an: \"`#So kurz vor dem Schlafen solltest Du aber nichts mehr so Kaltes trinken, das gibt nur Alptraeume, komm morgen noch mal wieder.\"");
			} else {
				output("`n`3Der Wirt sieht Dich nur fragend an und schuettelt dann mit dem Kopf: `#\"Das kannst Du Dir wohl nicht leisten, mein Freund.\"");
			}
		addnav("Zurueck");
		addnav("Zurueck","runmodule.php?module=burg&op=schenk");
		}
		
		if($what=="milch") {
			if ($session['user']['gold'] >= ($session['user']['level']*12) && $session['user']['turns']>0){
				switch(e_rand(1,10)){ 
					case 1:
					case 2:
					case 3:
					case 4:
					case 5:
					case 6:
					case 7:
					case 8:
					output("`n`3Aaaaah, die `&Milch `3war wirklich lecker und erfrischend!");
					$session['user']['gold']-=($session['user']['level']*12);
					break;
					case 9:
					case 10:
					output("`n`3Aaaaah, die `&Milch `3war wirklich lecker und erfrischend!");
					output("`3Du fuehlst Dich super und etwas nuechterner!"); 
					$session['user']['gold']-=($session['user']['level']*12);
					$session['user']['drunkeness']-=5;
					break;
				}
			} else if ($session['user']['turns']<=0) {
				output("`n`3 Der Wirt schaut Dich an: \"`#So kurz vor dem Schlafen solltest Du aber nichts mehr so Kaltes trinken, das gibt nur Alptraeume, komm morgen noch mal wieder.\"");
			} else {
				output("`n`3Der Wirt sieht Dich nur fragend an und schuettelt dann mit dem Kopf: `#\"Das kannst Du Dir wohl nicht leisten, mein Freund.\"");
			}
		addnav("Zurueck");
		addnav("Zurueck","runmodule.php?module=burg&op=schenk");
		}
		page_footer();
	}
	page_footer();
}

?>