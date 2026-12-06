<?php 

//Idee und Umsetzung
//Morpheus aka Apollon
//2005 fuer logd.at(LoGD 0.9.7 +jt ext (GER) 3)
//Erst Umsetzung fuer 1.0.X BansheeElhayn, Verbesserte ueberarbeitung by Apollon
//Mail to Morpheus@magic.ms or Apollon@magic.ms or Agent.Herby@web.de

function rittersaal_getmoduleinfo() {
	$info = array(
		"name"=>"Der Rittersaal",
		"version"=>"1.2",
		"author"=>"Apollon",
		"category"=>"Burg",
		"download"=>"http://dragonprime.net/users/Apollon/",
		"requires"=>array(
		"burg"=>"1.2 by Apollon",
		),
        "settings"=>array(
			"Rittersaal Einstellungen,title",
			"wiegold"=>"Wieviel Gold findet der Spieler?,int|1000",
			"wiegems"=>"Wieviel Gems findet der Spieler?,int|5",
			"wiebes"=>"Wie oft je DK Lvl darf der Spieler den Kamin besuchen?,int|2",
		),
		"prefs"=>array(
			"Rittersaal Praeferenzen,title",	
			"kamin"=>"Wie oft war der Spieler schon am Kamin?,bool|0",
		),
	);
	return $info;
}

function rittersaal_install(){
		output("Der Rittersaal wird installiert.");
		module_addhook("burg");
		module_addhook("moderate");
		return true;
}

function rittersaal_uninstall(){
	output("Der Rittersaal wird deinstalliert.");
	return true;
}

function rittersaal_dohook($hookname, $args){
	global $session;
	switch($hookname){
		
		case ("burg"):
		addnav("Zum Rittersaal","runmodule.php?module=rittersaal");
		break;
		
		case "dragonkill":
		set_module_pref("kamin",0);
		break;


		case "moderate":
		$args['rittersaal'] = translate_inline("Rittersaal");
		$args['thronsaal'] = translate_inline("Thronsaal");
		break;

	}
	return $args;
}

function rittersaal_run() {
	global $session;
	$op=httpget('op');
	$gold=get_module_setting("wiegold");
	$gems=get_module_setting("wiegems");
	$bes=get_module_setting("wiebes");
	$kam=get_module_pref("kamin");
	require_once("lib/commentary.php"); 
	page_header("Der Rittersaal"); 
	  
	if ($op=="") { 
		output("`^`c`bDer Rittersaal`b`c`n"); 
		output("`3Du gehst eine Treppe empor in das linke Gebaeude, die recht steil nach oben fuehrt und gelangst an eine massive Eichentuer, deren Tuerrahmen mit Ornamenten verziert ist."); 
		output("`3Vorsichtig oeffnest Du die Tuer und trittst ein in einen grossen Saal. An den Waenden sind die `7Schilde `3maechtiger `4Krieger `3vergangener Zeiten und `7Waffen `3zu sehen, dazwischen immer wieder `2Wandteppiche `3aus edlen `6Stoffen`3, die Motive aus dem `\$Kampf `3gegen den `@GRueNEN DRACHEN `3zeigen.`n");
		output("`3An der hinteren Wand ist ein grosser `4Kamin`3, in dem ein `\$Feuer `3brennt und wohlige `QWaerme `3verstroemt. Tische und Stuehle stehen in U-Form zu einer grossen Tafel zusammen, an der bereits einige tapfere `4Recken `3sitzen. In der Mitte befindet sich eine offene `\$Feuerstelle `3, ueber der ein grosser `7Rost `3haengt, auf dem so manche Leckerei brutzelt.`n`n");
		output("`@Dies muessen die Reichsritter der `^Goetter `@sein `3denkst Du und verbeugst Dich ehrfuerchtig, worauf einer der `4Recken `3Dich heran winkt und Dir einen Platz an der Tafel anbietet.`n`n"); 
		addcommentary();
		viewcommentary("rittersaal","`3Hinzufuegen:`0",25,"spricht"); 
		addnav("Zum Thronsaal","runmodule.php?module=rittersaal&op=thron"); 
		addnav("Zum Kamin","runmodule.php?module=rittersaal&op=kamin");
		addnav("Zurueck in den Burghof","runmodule.php?module=burg"); 
	}
	 
	if ($op=="thron") { 
		page_header("Der Thronsaal"); 
		output("`^`c`bDer Thronsaal`b`c`n"); 
		output("`3Ehrfurchtsvoll betrittst Du einen grossen Saal, der praechtig ausgeschmueckt ist."); 
		output("An der rechten und linken Seite sind praechtige `\$Wandteppiche `3aus den edelsten Stoffen, die Motive aus dem `2Leben `3in unserer Welt zeigen sowie `4Kampfszenen`3. An der hinteren Seite kannst Du drei grosse, `6praechtige `^Throne `3erkennen, auf denen die `^Goetter `3zu sitzen pflegen.");
		output("Rechts und links dieser `6praechtigen `^Throne `3erkennst Du `7Waffen `3und `7Ruestungen`3, wie Du sie noch nie zuvor gesehen hast und die eine unheimliche Macht ausstrahlen, die Dir in Erinnerung ruft, dass Du Dich hier im `^Thronsaal der Goetter `3befindest.`n");
		output("In der Mitte des Raumes steht ein grosser, prachtvoll gekleideter `@Elf `3von muskuloeser Gestalt, der Dich naeher winkt.`n`n");
		output("`6Hoere, oh Sterblicher, dies ist der Thronsaal der Goetter. Ich bin `!Hermes`6, der Bote der Goetter.");
		output("`6\"Wenn Du den `^Goettern `6etwas mit zu teilen wuenschst, sei es ein Lob oder eine Kritik an unserer Welt, so kannst Du dies hier tun, ich werde Deine Worte aufschreiben und den `^Goettern `6zutragen.`n");
		output("`6Auch werden die`^ Goetter`6, oder einer der `^Ihren`6, hier Audienzen abhalten, die rechtzeitig bekannt gegeben werden. Dann kannst Du es `^Ihnen `6persoenlich mitteilen, so Du dies wuenschst.\"`n`n");
		addcommentary();
		viewcommentary("thronsaal","`3Hinzufuegen:`0",25,"verkuendet");
		addnav("Zurueck zum Rittersaal","runmodule.php?module=rittersaal");
	} 

	if ($op=="kamin") { 
		page_header("Der Kamin"); 
		output("`^`c`bDer Kamin`b`c`n"); 
		if ($kam<$bes) {
			output("`3 Du trittst naeher an den `4Kamin`3, der sich im hinteren Teil des Saales befindet, und beginnst ihn naeher zu betrachten."); 
			output("`3 Sein Rahmen wurde errichtet aus maechtigen, behauenen `&Granitbloecken`3, die mit Ornamenten, Schilden  und `@Drachenmotiven `3 geschmueckt sind, wobei Dir ins Auge sticht, dass 2 der Schilde, die im oberen der drei `&Granitbloecke`3 gemeisselt sind, leicht hervor zu treten scheinen."); 
 			output("`3 Je mehr Du sie betrachtest, um so komischer erscheinen sie Dir. Ob das wohl ausloesende Steine fuer etwas Besonderes sind?"); 
			output("`3 Nachdenklich blickst Du in die `4Fl`6am`4men `3des knisternden `\$Feuers`3 und ueberlegst, was Du tun sollst..."); 
			addnav("Am Feuer aufwaermen","runmodule.php?module=rittersaal&op=feuer"); 
			addnav("Rechten Schild druecken","runmodule.php?module=rittersaal&op=rechter");
			addnav("Linken Schild druecken","runmodule.php?module=rittersaal&op=linker"); 
			addnav("Beide Schilde druecken","runmodule.php?module=rittersaal&op=beide");
			addnav("Zurueck zum Rittersaal","runmodule.php?module=rittersaal"); 
		}else{ 
			output("`3 Mitlerweile ist es Dir so angenehm warm geworden, dass ein Besuch am Kamin nur dazu fuehren wuerde, dass es Dir zu heiss wird."); 
			addnav("Zurueck zum Rittersaal","runmodule.php?module=rittersaal"); 
		}
	} 
	if ($op=="feuer") { 
		page_header("Der Kamin");
		$kambes=get_module_pref('kamin','rittersaal');
		$kabe=($kambes+1);
		set_module_pref('kamin',$kabe,'rittersaal');
		output("`^`c`bDas Feuer`b`c`n"); 
		output("`3 Du froestelst ein wenig, da es in diesem alten Gemaeuer mit dicken Waenden doch recht kuehl werden kann, und gehst naeher zum Feuer, um Dich etwas auf zu waermen."); 
			switch(e_rand(1,12)){
				case 1:
				case 2:
				case 3:
				output("`3 Du trittst nah ans `\$Feuer `3und die wohlige Waerme, die es vestroemt, tut Deinem Koerper `6gut`3."); 
				$session['user']['hitpoints']*=1.1;
				addnav("Zurueck zum Rittersaal","runmodule.php?module=rittersaal");
				break;
				case 4:
				case 5:
				case 6:
				output("`3 Du trittst nah ans `\$Feuer `3um die wohlige Waerme zu spueren, doch kommst Du dem Feuer dabei etwas zu nah und `\$verbrennst`3 Dich."); 
					if ($session['user']['hitpoints']<51){
						$session['user']['hitpoints']=1;
					}else{
						$session['user']['hitpoints']-=50;
					}
			
				addnav("Zurueck zum Rittersaal","runmodule.php?module=rittersaal");
				break;
				case 7:
				case 8:
				case 9:
				output("`3 Du trittst nah ans `\$Feuer `3und die wohlige Waerme, die es vestroemt, tut Deinem Koerper sehr gut, Du fuehlst Dich phantastisch"); 
					if ($session['user']['hitpoints']<($session['user']['maxhitpoints'])){
						$session['user']['hitpoints']=($session['user']['maxhitpoints']*=1.1);
						$session['user']['turns']+=1;
					}else{
						$session['user']['hitpoints']*=1.1;
						$session['user']['turns']+=1;
					}
				addnav("Zurueck zum Rittersaal","runmodule.php?module=rittersaal");
				break;
				case 10:
				case 11:
				case 12:
				output("`3 Du trittst nah ans `\$Feuer `3um die wohlige Waerme zu spueren, doch kommst Du dem Feuer dabei viel zu nah, Deine Kleidung faengt `QFe`6u`Qer `3und noch ehe Dir jemand zu Hilfe eilen kann, `\$verbrennst`3 Du."); 
				$session['user']['alive']=false;
				$session['user']['deathpower']+=15;
				$session['user']['hitpoints']=0;
				$session['user']['gold']=0;
				$session['user']['experience']*0.97;
				addnews("`2%s `4verbrannte qualvoll.",$session['user']['name']);
				addnav("Taegliche News","news.php");
				break;
		}
	} 
	if ($op=="rechter") { 
		page_header("Der Kamin"); 
		$kambes=get_module_pref('kamin','rittersaal');
		$kabe=($kambes+1);
		set_module_pref('kamin',$kabe,'rittersaal');
		output("`^`c`bDer rechte Schild`b`c`n"); 
		output("`3 Du drueckst den rechten Schild, der so auffaellig aus dem Stein hervor steht und es tut sich etwas am Kamin...."); 
			switch(e_rand(1,13)){
				case 1:
				case 2:
				case 3:
				output("`3 Aus dem rechten Stein tritt ein Drachenkopf hervor, in dem sich ein Beutel befindet."); 
				output("`3Du nimmst ihn heraus, greifst hinein und findest `6%s Gold`3.",$gold); 
				$session['user']['gold']+=$gold;
				addnav("Zurueck zum Rittersaal","runmodule.php?module=rittersaal");
				break;
				case 4:
				case 5:
				case 6:
				output("`3 Aus dem rechten Stein tritt ein Drachenkopf hervor, in dem sich ein Beutel befindet."); 
				output("`3Du nimmst ihn heraus, greifst hinein und in einen Haufen scharfkantiger `5Scherben`3.");
					if ($session['user']['hitpoints']<51){
						$session['user']['hitpoints']=1;
					}else{
						$session['user']['hitpoints']-=50;
					}
				addnav("Zurueck zum Rittersaal","runmodule.php?module=rittersaal");
				break;
				case 7:
				case 8:
				case 9:
				output("`3 Aus dem rechten Stein tritt ein Drachenkopf hervor, in dem sich ein Beutel befindet."); 
				output("`3Du nimmst ihn heraus, greifst hinein und findest `@%s Edelsteine`3.",$gems); 
				$session['user']['gems']+=$gems;
				addnav("Zurueck zum Rittersaal","runmodule.php?module=rittersaal");
				break;
				case 10:
				case 11:
				case 12:
				output("`3Aus der Decke, genau ueber dem Kamin, oeffnet sich eine Kammer und ein langes `4Pendel `3kommt zum Vorschein, an dessen Ende sich eine Sense befindet, die auf Dich zu rast, Deinen Kopf vom Rumpf trennt und wieder in der Decke verschwindet. Du bist `\$TOT`3!"); 
				$session['user']['alive']=false;
				$session['user']['deathpower']+=15;
				$session['user']['hitpoints']=0;
				$session['user']['gold']=0;
				$session['user']['experience']*0.97;
				addnews("`2%s `4wurde bei der Schatzsuche enthauptet.",$session['user']['name']);
				addnav("Taegliche News","news.php");
				break;
				case 13:
				output("`3 Aus dem rechten Stein tritt ein Drachenkopf hervor, in dem sich eine `2Phiole `3mit einem `6Trank `3befindet."); 
				output("`3Du oeffnest sie, trinkst und"); 
					switch(e_rand(1,5)){ 
						case 1:
						output("`3verlierst `^1 permanenten Lebenspunkt`3."); 
						$session['user']['maxhitpoints']--;
						break;
						case 2:
						output("`3gewinnst `^1 permanenten Lebenspunkt`3."); 
						$session['user']['maxhitpoints']++;
						break;
						case 3:
						output("`3fuehlst Dich `6grossartig`3!"); 
						$session['user']['hitpoints']*=1.2;
						break;
						case 4:
						output("`3fuehlst Dich `4schlecht`3."); 
						$session['user']['hitpoints']*=0.8;
						break;
						case 5:
						output("`3stirbst! Du bist `4TOT"); 
						$session['user']['alive']=false;
						$session['user']['hitpoints']=0;
						$session['user']['gold']=0;
						$session['user']['experience']*0.95;
						addnews("`2%s `4starb aus Neugierde.",$session['user']['name']);
						addnav("Taegliche News","news.php");
						break;
					}
				addnav("Zurueck zum Rittersaal","runmodule.php?module=rittersaal");
				break;
		}
	} 
	if ($op=="linker") { 
		page_header("Der Kamin"); 
		$kambes=get_module_pref('kamin','rittersaal');
		$kabe=($kambes+1);
		set_module_pref('kamin',$kabe,'rittersaal');
		output("`^`c`bDer linke Schild`b`c`n"); 
		output("`3 Du drueckst den linken Schild, der so auffaellig aus dem Stein hervor steht und es tut sich etwas am Kamin...."); 
			switch(e_rand(1,13)){
				case 1:
				case 2:
				case 3:
				output("`3 Aus dem linken Stein tritt ein Drachenkopf hervor, in dem sich ein Beutel befindet."); 
				output("`3Du nimmst ihn heraus, greifst hinein und findest `6%s Gold`3.",$gold); 
				$session['user']['gold']+=$gold;
				addnav("Zurueck zum Rittersaal","runmodule.php?module=rittersaal");
				break;
				case 4:
				case 5:
				case 6:
				output("`3 Aus dem linken Stein tritt ein Drachenkopf hervor, in dem sich ein Beutel befindet."); 
				output("`3Du nimmst ihn heraus, greifst hinein und in einen Haufen scharfkantiger `5Scherben`3."); 
					if ($session['user']['hitpoints']<51){
						$session['user']['hitpoints']=1;
					}else{
						$session['user']['hitpoints']-=50;
					}
				addnav("Zurueck zum Rittersaal","runmodule.php?module=rittersaal");
				break;
				case 7:
				case 8:
				case 9:
				output("`3 Aus dem linken Stein tritt ein Drachenkopf hervor, in dem sich ein Beutel befindet."); 
				output("`3Du nimmst ihn heraus, greifst hinein und findest `@%s Gems`3.",$gems); 
				$session['user']['gems']+=$gems;
				addnav("Zurueck zum Rittersaal","runmodule.php?module=rittersaal");
				break;
				case 10:
				case 11:
				case 12:
				output("`3Aus der Decke, genau ueber dem Kamin, oeffnet sich eine Kammer und ein langes `4Pendel `3kommt zum Vorschein, an dessen Ende sich eine Sense befindet, die auf Dich zu rast, Deinen Kopf vom Rumpf trennt und wieder in der Decke verschwindet. Du bist `\$TOT`3!"); 
				$session['user']['alive']=false;
				$session['user']['deathpower']+=15;
				$session['user']['hitpoints']=0;
				$session['user']['gold']=0;
				$session['user']['experience']*0.97;
				addnews("`2%s `4wurde bei der Schatzsuche enthauptet.",$session['user']['name']);
				addnav("Taegliche News","news.php");
				break;
				case 13:
				output("`3 Aus dem linken Stein tritt ein Drachenkopf hervor, in dem sich eine `2Phiole `3mit einem `6Trank `3befindet."); 
				output("`3Du oeffnest sie, trinkst und"); 
					switch(e_rand(1,5)){ 
						case 1:
						output("`3verlierst `^1 Angriffspunkt`3!"); 
						$session['user']['attack']--;
						break;
						case 2:
						output("`3gewinnst `^1 Angriffspunkt`3!"); 
						$session['user']['attack']++;
						break;
						case 3:
						output("`3verlierst `^1 Verteidigungspunkt`3!"); 
						$session['user']['defense']--;
						break;
						case 4:
						output("`3gewinnst einen Verteidigungspunkt`3!"); 
						$session['user']['defense']++;
						break;
						case 5:
						output("`3stirbst! Du bist `4TOT"); 
						$session['user']['alive']=false;
						$session['user']['hitpoints']=0;
						$session['user']['gold']=0;
						$session['user']['experience']*0.95;
						addnews("`2%s `4starb aus Neugierde.",$session['user']['name']);
						addnav("Taegliche News","news.php");
						break;
					}
				addnav("Zurueck zum Rittersaal","runmodule.php?module=rittersaal");
				break;
		}
	} 
	if ($op=="beide") { 
		page_header("Der Kamin"); 
		$kambes=get_module_pref('kamin','rittersaal');
		$kabe=($kambes+1);
		set_module_pref('kamin',$kabe,'rittersaal');
		output("`^`c`bDie Schilde`b`c`n"); 
		output("`3 Du drueckst die beiden Schilde, die so auffaellig aus dem Stein hervor steht und es tut sich etwas am Kamin....");
			switch(e_rand(1,12)){
				case 1:
				case 2:
				case 3:
				output("`3Ein `5Nebel `3schiesst aus einem `@Drachenkopf`3, der sich in der Mitte des oberen Steins befindet und Du faellst in Ohnmacht.`3."); 
				output("`3Als Du wieder erwachst, findest Du Dich in `6Cedriks Kneipe `3wieder, all Dein Gold ist verschwunden und hast aber keine Ahnung, wie Du dahin gelangt bist....`3.");
				$session['user']['gold']=0;
				addnav("Weiter","inn.php");
				break;
				case 4:
				case 5:
				case 6:
				output("`3Ein `5Nebel `3schiesst aus einem `@Drachenkopf`3, der sich in der Mitte des oberen Steins befindet. Du faellst in Ohnmacht und als Du erwachst, findest Du Dich auf dem `%Burghof `3in einer Ecke liegend wieder.`3."); 
				output("`3Als Du Dich erhebst, merkst Du, dass Dein `6Goldbeutel `3und Dein Saeckchen mit den `@Edelsteinen `3schwerer geworden sind`3.");
				$session['user']['gold']+=$gold;
				$session['user']['gems']+=$gems;
				addnav("Weiter","runmodule.php?module=burg");
				break;
				case 7:
				case 8:
				case 9:
				if ($session['user']['location'] != getsetting("villagename", LOCATION_FIELDS) && $session['user']['location'] != get_module_setting("villagename","ghosttown") && $session['user']['location'] != get_module_setting("villagename","icetown")) {
				output("`3Ein `5Nebel `3schiesst aus einem `@Drachenkopf`3, der sich in der Mitte des oberen Steins befindet und Du faellst in Ohnmacht.`3."); 
				output("`3Als Du wieder erwachst, findest Du Dich mitten im `2Wald`3 wieder. Dein `6Gold `3ist verschwunden aber Du fuehlst Dich `^grossartig`3!");
				$session['user']['gold']=0;
					if ($session['user']['hitpoints']<($session['user']['maxhitpoints'])){
						$session['user']['hitpoints']=($session['user']['maxhitpoints']*=1.1);
						$session['user']['turns']+=1;
					}else{
						$session['user']['hitpoints']*=1.1;
						$session['user']['turns']+=1;
					}
				$session['user']['specialinc']="";
				$session['user']['specialmisc']="";
				addnav("In den Wald","forest.php");
				}else{
				output("`3Ein `5Nebel `3schiesst aus einem `@Drachenkopf`3, der sich in der Mitte des oberen Steins befindet, Du faellst in Ohnmacht und als Du erwachst, findest Du Dich auf dem `%Burghof `3in einer Ecke liegend wieder.`3."); 
				output("`3Als Du Dich erhebst, merkst Du, dass Dein `6Gold`3 verschwunden ist, aber Du fuehlst Dich `^grossartig`3!.");
				$session['user']['gold']=0;
					if ($session['user']['hitpoints']<($session['user']['maxhitpoints'])){
						$session['user']['hitpoints']=($session['user']['maxhitpoints']*=1.1);
						$session['user']['turns']+=1;
					}else{
						$session['user']['hitpoints']*=1.1;
						$session['user']['turns']+=1;
					}
				}
				addnav("Weiter","runmodule.php?module=burg");
				break;
				case 10:
				case 11:
				case 12:
				output("`3Ein `5Nebel `3schiesst aus einem `@Drachenkopf`3, der sich in der Mitte des oberen Steins befindet, der Dir den Atem nimmt und Du `4erstickst`3!");
				$session['user']['alive']=false;
				$session['user']['deathpower']+=15;
				$session['user']['hitpoints']=0;
				$session['user']['gold']=0;
				$session['user']['experience']*0.97;
				addnews("`2%s `4erstickte `2qualvoll.",$session['user']['name']);
				addnav("Taegliche News","news.php");
				break;
		}
	}

page_footer(); 

}
?>