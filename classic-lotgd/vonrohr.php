<?php
/*
Des is mein Haus. Modul Idee von Landfloh

Versions-History

0.1 		erster Versuchsballon
1.0		ok, ganz so schlimm musses ja nicht sein. waldkampfplus eingebaut. 
1.1		Schreibfehler entfernt ;-)))

*/
if (is_module_active('alignment')) require_once("modules/alignment.php");
require_once('lib/e_rand.php');
require_once("lib/http.php");
$from = "forest.php?";
$op = httpget('op');

function vonrohr_getmoduleinfo(){
	$info = array(
		"name"=>"vonrohr",
		"author"=>"`)Landfloh",
		"version"=>"1.0",
		"category"=>"Lenny's Modules",
		"download"=>"nur auf Anfrage",
	);
	return $info;
}

function vonrohr_install(){
	module_addeventhook("forest", "return 100;");
	return true;
}
function vonrohr_uninstall(){
	return true;
}

function vonrohr_dohook($hookname,$args){
	return $args;
}

function vonrohr_runevent($type){


	global $session;
	$loose = e_rand(1,100);
	
	
	
	output("`^Wie du so durch den Wald streifst - nichtsahnend - triffst du auf zwei idiotisch herumhüpfende Gestalten. Es handelt sich um Roman Kilchsperger und Chris vonRohr. `n`n");
	output("`^Sie entdecken dich und kommen auf dich zugehüpft. `n`n\"Dürfen wir dir unser Programm vorführen?`^\" fragen sie dich, und glotzen dich erwartungsvoll mit hoffnungsvollem Blick an.");
	output("Du hast jedoch bereits von deren Kunstfertigkeit, das Publikum einzuschläfern, gehört - denn nichts verbreitet sich so schnell wie schlechte Schlagzeile im `2Hinterzimmer Käsblatt`^ - und hast nicht die geringste Lust, dir sowas anzutun.");
	output("Jedoch ist dein Herz auch nicht aus Stein, du setzt dich hin, und wartest darauf, dass die zwei mit ihrer Darbietung beginnen.");
	output("`n`nEs kommt was du erwartet hast. Die schlechteste Darbietung aller Zeiten. Innerlich weinend ringst du dich jedoch dazu durch, alles bis ans Ende anzusehen.");
	
	addnav("Akzeptiere dein Schicksal...");
	

	
	if ($loose >= 1 && $loose <= 10) {
		$session['user']['gold']=0;
		output("`6`n`nNEIN!!! Sowas hält kein Schwein aus, findest du, und flüchtest so schnell wie du kannst in den tiefen Wald zurück. Du stolperst, rappelst dich wieder auf, und bemerkst nicht, dass du deinen Beutel mit Dukaten verloren hast.");
	}
	if ($loose >= 11 && $loose <= 20) {
		$session['user']['charm']=round($session['user']['charm']*0.75);
		output("`6`n`nErfolglosigkeit macht unattraktiv, und die Erfolglosigkeit der zweien färbt auch auf dich ab. Du verlierst an Charme.");
		
	}
	if ($loose >= 21 && $loose <= 30) {
		$session['user']['alive']=false;
		$session['user']['hitpoints']=0;
		output("`6`n`nWährend der Darbietung langweilst du dich zu tode. Du stirbst den Gähntod...");
		output("`4`n`nDu bist Tot.");
		addnav("Tägliche News","news.php");
		addnews("%s ist vor Langeweile gestorben und weilt nun unter den Toten!",$session['user']['name']);
	}
	if ($loose >= 31 && $loose <= 40) {
		$session['user']['turns']=0;
		output("`6`n`nDas Programm der zweien frustriert dich zu sehr. Du bist deprimiert, gelangweilt, angeödet, und hast deswegen keine Lust mehr, heute auch nur irgendeinen Waldkampf noch zu bestreiten.");
	}
	if ($loose >= 41 && $loose <= 50) {
		$session['user']['hitpoints']=1;
		output("`6`n`nDie Darbietung nervt dich dermassen, dass du beginnst, Vogelbeeren zu pflücken und diese zu essen. Sogar der Tod ist schöner als dieses idiotische Getue anzugucken, und du wünschst dir, dass du stirbst.");
		output("`6Jedoch reicht es nicht ganz, aber du handelst dir eine gehörige Vergiftung ein.");
		output("`6Du verlierst fast alle Lebenspunkte.");
		output("`6`n`nMit höllischen Magenschmerzen kriechst du davon....`n`n");
		
	}
	if ($loose >= 51 && $loose <= 60) {
		$session['user']['turns']=$session['user']['turns']+2;
		output("`6`n`nEin Mitbewohner des Waldes - der wütende Oger - wird Zeuge des Geschehens. Der lässt sich dieses herumgenerve aber nicht gefallen und erschlägt die beiden kurzerhand.");
		output("`6Du schaust vergnügt zu. Spass ist immer noch der beste Motivationsfaktor - du erhältst zwei Waldkämpfe.");
		
	}
	if ($loose >= 61 && $loose <= 70) {
		$session['user']['experience']*=0.8;
		output("`6`n`nTraumatisierende Erlebnisse haben stets etwas neurotisches an sich.");
		output("`6Du verlierst einige Erfahrungspunkte, da du diesen Tag - nein die ganze Woche - aus deinem Gedächtnis streichen willst.");
	}
	if ($loose >= 71 && $loose <= 80) {
		$session['user']['deathpower']=0;
		output("`6`n`nDir ist zum heulen zumute. In deiner Verzweiflung versuchst du, die zwei umzubringen. Du willst gerade mit deiner Waffe zuschlagen, als");
		output("`6`4Ramius`6 höchstpersönlich erscheint, in einer dunkelroten, beissenden Wolke. Er spricht mit donnernder Stimme:");
		output("^\$Hast du etwa das Gefühl, ich will die zwei bei mir unten? Nein, ich weiss das zu verhindern, sowas kommt mir nicht in meine Höhlen!`n Du missfällst mir aufs Äusserste, und das werd ich dir nicht vergessen, duuu...\"");
		output("`6`n`nRamius rauscht wieder ab, und du weisst... deine Gefallen bei ihm sind soeben verfallen...");
	}
	if ($loose >= 81 && $loose <= 90) {
		if (is_module_active('alignment')) align("-5");
		output("`6`n`nNein, nein, und nochmals nein. Dich packt eine Wut, und du beginnst, auf die zwei einzuprügeln.");
		output("`6Wie du dich an ihren Gesichtern völlig verausgabt hast, fühlst du dich zwar zufrieden und glücklich, jedoch deine Gesinnung leidet... ");
		output("`6Du bist `\$Böse.");
	}
	if ($loose >= 91 && $loose <= 95) {
		$session['user']['turns']-=2;
		output("`6`n`nNach kurzer Zeit ist es auch schon dabei. Die zwei gucken dich erneut erwartungsvoll an, wohl solltest du Beifall spenden.");
		output("`6`n`nFast heulend vor Verzweiflung hast du jedoch das Ende der Darbietung sehnlichst erwartet. Du springst auf, und rennst schreiend davon in den Wald zurück...");
		output("`6`nDie zwei Dorfdeppen haben dich deine Nerven und zwei Waldkämpfe gekostet.");
	}
	if ($loose >= 96 && $loose <= 100) {
		$session['user']['hitpoints']-=$session['user']['hitpoints']*0.5;
		output("`6`n`nDu raufst dir die Haare. Das ist ja kaum auszuhalten, was die zwei da umherstussen.");
		output("`6`n`nLeider gilt Haareraufen als eine der anstrengenderen Tätigkeiten, und du wirst sehr müde.");
	}	

	return $args;
}	
function vonrohr_run(){
}
?>