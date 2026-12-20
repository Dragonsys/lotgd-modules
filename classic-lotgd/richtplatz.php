<?php

//Idee und Umsetzung
//Morpheus aka Apollon & Lilith
//2005 für logd.at(LoGD 0.9.7 +jt ext (GER) 3)
//Umsetzung für 1.0.X Apollon
//Mail to Morpheus@magic.ms or Apollon@magic.ms 

function richtplatz_getmoduleinfo() {
	$info = array(
		"name"=>"Der Richtplatz",
		"version"=>"1.0",
		"author"=>"Apollon und <a href='http://www.dailyzone.selfhost.de/lotgd' target=_new>BansheeElhayn</a>",
		"category"=>"Stadttor",
		"download"=>"http://dragonprime.net/users/Apollon/stadttor-pack.zip",
		"requires"=>array(
		"stadttor"=>"1.7 by Apollon und BansheeElhayn"
		),
	);
	return $info;
}

function richtplatz_install(){
		if (!is_module_active("richtplatz")) output("Der Richtplatz wird installiert.");
		module_addhook("stadttor");
		module_addhook("stadttor_beschreibung");
		return true;
}

function richtplatz_uninstall(){
	output("Der Richtplatz wird deinstalliert.");
	return true;
}

function richtplatz_dohook($hookname, $args){
	global $session;
	switch($hookname){
		
		case ("stadttor"):
		addnav("Der Richtplatz");
		addnav("Zum Richtplatz","runmodule.php?module=richtplatz");
		break;
		
		case ("stadttor_beschreibung"):
		output("`3Neben dem Lager liegt ein kleiner Hügel, auf dem sich der Richtplatz von `^%s `3befindet. `n",$session['user']['location']);
		break;
		
	}
	return $args;
}

function richtplatz_run() {
	global $session;
	$op = httpget('op');
	require_once("lib/commentary.php");
	page_header("Der Richtplatz");
	
	if ($op=="") {
		output("`3Du betrittst einen großen Platz, der direkt neben dem Lager vor dem Tor von %s ist und auf einem Hügel liegt, in dessen Mitte ein `qhölzernes Gestell `3mit einem `4Galgen `3steht, direkt daneben ein zweites mit einem `4Richtklotz`3.",$session['user']['location'],$session['user']['location']);
		output("`3Ein Stück weiter, nicht sehr weit davon, steht ein kleines `7Haus`3, in dem der `4Scharfrichter `4wohnt`3, der hier, bei entsprechendem Anlaß, seinem grausigen Gewerbe nachgeht. Direkt neben dem `7Haus`3, den `7Hügel `3herab, ist eine `QAbfallhalde`3, wo die Sachen derer, die ihm zum Opfer wurden, landen.`n"); 
		modulehook("richtplatz_beschreibung");
		output("`3Auf dem Platz selbst ist, im Moment, nicht viel los. Hier und da stehen ein paar `^Leute `3und unterhalten sich, ein `^Hund `3streunt über den Platz und ein paar `^Kinder `3spielen nahe der gar grausigen Stätte.`n`n");
		addcommentary(); 
		viewcommentary("richtplatz","Sprechen",15,"spricht"); 
		addnav("Der Richtplatz"); 
		addnav("P?Platz untersuchen","runmodule.php?module=richtplatz&op=platz");     
		addnav("H?Halde untersuchen","runmodule.php?module=richtplatz&op=halde"); 
		modulehook("richtplatz");    
		addnav("Wege"); 
		if ($session['user']['location'] != getsetting("villagename", LOCATION_FIELDS) && $session['user']['location'] != get_module_setting("villagename","ghosttown") && $session['user']['location'] != get_module_setting("villagename","icetown")) addnav("I?In den Wald","forest.php");         
		addnav("Z?Zurück zum Stadttor","runmodule.php?module=stadttor");
	}
	
	if ($op=="platz") {
		output("`3Du schlenderst über den Platz und blickst Dich um: Da, wo sich sonst Massen drängen um das grausame Schauspiel zu verfolgen, herrscht nun, bis auf wenige Menschen, gähnende Leere."); 
		output("`3 Du blickst genau um Dich und "); 
			switch(e_rand(1,6)){ 
				case 1: 
				output("`3entdeckst ein `qPlakat`3, auf dem für das `qTheater `3in `6Eythgim `3geworben wird, vielleicht solltest Du es mal besuchen!?"); 
				break; 
				case 2: 
				output("`3übersiehst dabei eine Kuhle im Boden, die mit `qMatsch `3gefüllt ist und in die Du trittst, wobei Du Dir den Fuß böse verstauchst."); 
				$session['user']['hitpoints']*=0.95;
				break; 
				case 3: 
				if ($session['user']['gold']>=10){ 
					output("`3siehst einen `%alten Mann`3, der um seinen Lebensunterhalt bettelt."); 
					output("`3Weil er Dir sehr leid tut, gibst Du ihm etwas `6Gold `3und er bedankt sich überschwenglich bei Dir.");
					output("`3Du fühlst Dich richtig gut und bekommst einen Charmepunkt."); 
					$session['user']['gold']-=10;
					$session['user']['charm']++;
				}else{
					output("`3siehst einen `%alten Mann`3, der um seinen Lebensunterhalt bettelt."); 
					output("`3Weil er Dir sehr leid tut, kündigst Du an, ihm etwas `6Gold `3zu geben und greifst zu Deinem Beutel, der jedoch so `\$leer `3ist, dass Du ihm nichts geben kannst.");
					output("`3Sichtlich enttäuscht geht `%der Alte `3wieder von dannen und Du wirst `\$knallrot`3, weil es Dir so peinlich ist."); 
					output("`3Aus `\$lauter Scham `3verlierst Du einen Charmepunkt."); 
					$session['user']['charm']--;
				}
				break; 
				case 4: 
				if ($session['user']['turns']>=1){ 
					output("`3siehst auch `2nicht das Geringste`3, was von Interesse sein könnte, doch vertödelst Du die Zeit für einen Waldkampf."); 
					$session['user']['turns']-=1;
				}else{
					output("`3siehst auch `2nicht das Geringste`3, was von Interesse sein könnte, doch stolperst Du fast über die eigenen Füße und verletzt Dich dabei.");
					$session['user']['hitpoints']*=0.98;
				}
				break;
				case 5:
				output("`3siehst ein merkwürdiges `^Glitzern `3am Fuße der Treppe zu einem der `qGestelle."); 
				output("`3Als Du nachsiehst, entdeckst Du"); 
					switch(e_rand(1,4)){ 
						case 1:
						output("`@3 Edelsteine`3."); 
						$session['user']['gems']+=3;
						break;
						case 2:
						output("`3eine wertlose Scherbe."); 
						break;
						case 3:
						output("`3einen `6Beutel Gold`3."); 
						$session['user']['gold']+=250;
						break;
						case 4:
						output("`3eine wertlose Scherbe."); 
						break;
					}
				break; 
				case 6:
				output("`3findest ein `qPergament`3, auf dem für die `4Schenke `6'Zur Königskrone' `3geworben wird und ihren `4exzellenten Wein`3...");  
				break;
				}
		addnav("Wege"); 
		if ($session['user']['location'] != getsetting("villagename", LOCATION_FIELDS) && $session['user']['location'] != get_module_setting("villagename","ghosttown") && $session['user']['location'] != get_module_setting("villagename","icetown")) addnav("I?In den Wald","forest.php"); 
		addnav("Z?Zurück zum Platz","runmodule.php?module=richtplatz");        
		addnav("S?Zurück zum Stadttor","runmodule.php?module=stadttor");
	}
	
	if($op=="halde") {
		output("`3Du gehst über den Platz und näherst Dich der `QAbfallhalde`3, auf der die restlichen Habseligkeiten der Deliquenten, die dem Scharfrichter einheim fielen, ebenfalls ihrem Ende fristen."); 
		output("`3Vorsichtig steigst Du den `1Hang `3herab, den Blick immer suchend zu Boden und "); 
		if ( $session['user']['turns']>0 ) { 
			$session['user']['turns'] -=1; 
				switch(e_rand(1,15)){ 
					case 1: 
                			output("`3findest einen `5hässlichen Stock `3und noch bevor Du es richtig begreifst, dass es der des alten Mannes aus dem Wald ist, hast Du ihn schon berührt, verlierst einen Charmpunkt und der Stock zerfällt zu Staub.");
					$session['user']['charm']--;
					break;
					case 2: 
                			output("`3findest einen alten `qTrench Coat`3, der schon fast verrottet ist und in dem Du noch den gestickten Namen `2Columbo' `3erkennen kannst.");
					break;
					case 3:
                			output("`3findest eine `qPhiole `3mit einem Trank.");
					output("`3Du öffnest sie, trinkst und"); 
						switch(e_rand(1,7)){ 
							case 1:
							output("`3verlierst `^1 permanenten Lebenspunkt`3."); 
							$session['user']['maxhitpoints']--;
							break;
							case 2:
							output("`3gewinnst `^1 permanenten Lebenspunkt`3."); 
							$session['user']['maxhitpoints']++;
							break;
							case 3:
							output("`3fühlst Dich `6großartig`3!"); 
							$session['user']['hitpoints']*=1.2;
							break;
							case 4:
							output("`3fühlst Dich `4schlecht`3."); 
							$session['user']['hitpoints']*=0.8;
							break;
							case 5:
							output("`3fühlst Dich `^hervorragend `3und `^stark`3!"); 
							$session['user']['hitpoints']*=1.2;
							$session['user']['turns']+=3;
							break;
							case 6:
							output("`3fühlst Dich absolut `4mies`3!"); 
							$session['user']['hitpoints']*=0.8;
							$session['user']['turns']-=3;
							break;
							case 7:
							output("`3stirbst! Du bist `4TOT"); 
							$session['user']['alive']=false;
							$session['user']['hitpoints']=0;
							$session['user']['gold']=0;
							$session['user']['experience']*0.95;
							addnews($session['user']['name']." starb aus Gier und wird nun zu Dünger.");
							addnav("Tägliche News","news.php");
							break;
						}
					break;
					case 4: 
                			output("`3findest einen Edelstein.");
					$session['user']['gems']++;
					case 5:                     
                			output("`3findest das abgenagte `&Skelett `3einer `^Katze`3, die noch ein Halsband trägt, auf dem `6'LUCKY' `3steht."); 
					break; 
					case 6:
                			output("`3findest einen alten `4Strumpf`3 der erbärmlich `4stinkt `3und in den der Name `\$Bundy `3eingenäht ist.");
					break;
					case 7: 
                			output("`3findest einen `%hübschen Stock`3, erkennst in ihm den des alten Mannes im Wald, nimmst ihn und bekommst einen Charmepunkt, worauf hin der Stock zu Staub zerfällt.");
					$session['user']['charm']++;
					break;
					case 8: 
					output("`3findest einen alten `7Helm`3."); 
                			output("`3Als Du ihn herum drehst, um zu sehen, ob er noch tragbar ist, springt eine `^Ratte `3heraus und beißt Dich.");
					$session['user']['hitpoints']*=0.98;
					break; 
					case 9: 
					output("`3findest `^1 Golstück.");
					$session['user']['gold']+=1;
					break;
					case 10: 
                			output("`3findest einen zerbrochenen `qKrug`3, der laut Auschrift einmal einem `2Richter Adam `3gehörte.");
					break;
					case 11: 
                			output("`3findest eine alte `qSteinschleuder`3, wie Du sie als Kind mal hattest, auf dem Griff ist klein eineritzt der Name `^Bart `3zu lesen.");
					break;
					case 12: 
					output("`3 einen Stappel `qBretter`3, die Du einpackst und an `qAeki `3verkaufst, der Dir dafür noch `6100 Gold `3gibt."); 
					$session['user']['gold']+= 100; 
					break; 
					case 13:
					output("`3 einen Sack voller `@Edelsteine`3, der im Boden fest steckt."); 
					output("`3 Als Du ihn heraus ziehen willst, stolperst Du und stürzt rückwärts die `QHalde `3herab, an deren Fuße Du in einen `qBaumstumpf`3, der wie ein `qPfahl `3aus dem Boden ragt, stürtzt und stirbst.`n"); 
					output("`3Du bist `4TOT"); 
					$session['user']['alive']=false;
					$session['user']['hitpoints']=0;
					$session['user']['gold']=0;
					$session['user']['experience']*0.95;
					addnews("`2%s `4starb aus Gier und wird nun zu Dünger.",$session['user']['name']);
					addnav("Tägliche News","news.php");
					break;
					case 14: 
                	output("`3findest einen Stapel alte `qPergamente`3, die völlig verschmutzt und zerissen sind, nur auf dem Titell kannst Du noch die Aufschrift `^%s `3lesen.",translate_inline($session['user']['sex']?"Playgirl":"Playboy"));
					break;
					case 15: 
					output("`3findest ein kleines Säckchen mit `@3 Edelsteinen`3."); 
					output("`3Als Du es aufhebst, gleitest Du aus und fällst rücklinks die Halde herab, wobei Du Dich schwer verletzt."); 
					$session['user']['gems']+=3; 
					$session['user']['hitpoints']=1;
					break; 
				} 
		}else { 
			output("`3Du gehst über den Platz und näherst Dich der `QAbfallhalde`3, auf der die restlichen Habseligkeiten der Deliquenten, die dem Scharfrichter einheim fielen, ebenfalls ihrem Ende fristen.");
			output("`3Als Du an den Abgrund trittst, schlägt Dir ein derartiger `4Gestank `3entgegen, dass Dir übel wird und Du beschließt, lieber doch nicht zu suchen.");         
			$session['user']['hitpoints']*=0.99; 
		} 
		addnav("Wege"); 
    	addnav("Z?Zurück zum Platz","runmodule.php?module=richtplatz"); 
		addnav("S?Zurück zum Stadttor","runmodule.php?module=stadttor");
	} 

page_footer();

}
?>