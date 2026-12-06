<?php
if ($_GET['op']=="download"){ // this offers the module on every server for download
	$dl=join("",file("witchhut.php"));
	echo $dl;
}else{

require_once("lib/commentary.php");

function witchhut_getmoduleinfo(){
	$info = array(
		"name"=>"Witch Hut",
		"author"=>"Anpera<br>conversion by Christian Rutsch",
		"version"=>"1.0",
		"category"=>"Forest",
		"download"=>"modules/witchhut.php?op=download",
		"prefs"=>array(
			"Witchhut User Preferences,title",
			"seenwitch"=>"How often seen the witch,int|0"
		),
		"settings"=>array(
			"Witchhut Settings,title",
			"wkcost"=>"How much gold per level for a fight?, int|300",
			"spcost"=>"How much gold per level for a special?, int|150",
			"potion"=>"How many gems per level for a random potion?, int|2",
			"witchvisits"=>"How often will the witch let you in?, int|3",
		),
	);
	return $info;
}

function witchhut_install(){
	debug("Adding Hooks");
	module_addhook("forest");
	module_addhook("newday");
}

function witchhut_uninstall(){
	output("Uninstalling this module.`n");
	return true;
}

function witchhut_dohook($hookname, $args){
	global $session;
	if ($hookname=="forest" && ($session[user][turns] <= 1 || $session[user][superuser])){
		addnav("Hexenhaus","runmodule.php?module=witchhut");
	} elseif ($hookname == "newday"){
		set_module_pref("seenwitch",0);
	}
	return $args;
}

function witchhut_run(){
	global $session;

	page_header("Das Hexenhaus");

	$wkcost=$session[user][level] * get_module_setting("wkcost", "witchhut");
	$spcost=$session[user][level] * get_module_setting("spcost", "witchhut");
	$potion=get_module_setting("potion", "witchhut");


	$op = httpget("op");

	if ($op == "wkkauf"){
		if ($session[user][gold] < $wkcost){
			output("`!\"`%Du hast gar nicht so viel Gold! `bRAUS HIER!`b`!\" Mit diesen Worten trifft Dich ein magischer Schlag mit voller Wucht und wirft Dich aus der H¸tte.`nDu hast ein paar Lebenspunkte verloren.`n`n");
			$session[user][hitpoints] = round($session[user][hitpoints] * 0.9);
		} else {
			$session[user][gold] -= $wkcost;
			$session[user][turns]++;
			output("`!Du gibst der Hexe`^ %s `!Gold. Blitzschnell greift sie mit der einen Hand die Kelle im Kessel und mit der anderen Deinen Unterkiefer. ", $wkcost);
			output(" Mit einem hohen Kichern flˆst sie Dir drei Portionen dieser braunen Br¸he ein. Obwohl du gerade noch unf‰hig warst, Dich aus dem Griff der Hexe zu befreien, f¸hlst du ");
			output("Dich plˆtzlich wieder stark und bereit, einen weiteren Gegner im Dschungel zu bek‰mpfen.`nDu blickst Dich noch einmal zu der immer noch kichernden Hexe um, ");
			output("aber die beugt sich schon wieder ¸ber ihren Punsch, ohne Dir weitere Beachtung zu schenken. So gehst du zur¸ck in den Dschungel.`n`n");
		}
		addnav("Zur¸ck in den Dschungel", "forest.php");
	} else if ($op == "spkauf"){
		if ($session[user][gold] < $spcost){
			output("`!\"`%Du hast gar nicht so viel Gold! `bRAUS HIER!`b`!\" Mit diesen Worten trifft Dich ein magischer Schlag mit voller Wucht und wirft Dich aus der H¸tte.`nDu hast ein paar Lebenspunkte verloren.`n`n");
			$session[user][hitpoints] = round($session[user][hitpoints] * 0.9);
		} else {
			$session[user][gold] -= $spcost;
			output("`!Du bezahlst die Hexe und sie spricht einen Zauber auf Dich, der zugegebenermaﬂen mehr wie ein Fluch klingt. Dann verl‰sst das Hexenhaus und wie versprochen triffst du auf...`n`n");
			if (module_events("forest", 100, "forest.php?") != 0) {
				if (!checknavs()) {
					// If we're showing the forest, make sure to reset the special
					// and the specialmisc
					$session['user']['specialinc'] = "";
					$session['user']['specialmisc'] = "";
					$dontdisplayforestmessage=true;
					$op = "";
					httpset("op", "");
				} else {
					page_footer();
				}
			}
		}
		addnav("Zur¸ck in den Dschungel", "forest.php");
	} else if ($op == "verwirren"){
		output("`!Die Hexe nimmt deinen Schein und holt eine Puppe aus einer Truhe in der Ecke, die genauso aussieht wie Dein Meister. Sie sticht der Puppe eine krumme, rostige Nadel ");
		output("in den Kopf und sagt: \"`%Gehe ruhig zu Deinem Meister. Du hast heute eine zweite Chance, ihn zu schlagen. Es muﬂ aber bald geschehen und bereite dich gut vor!`!\"`nDu weiﬂt nicht, ");
		output("ob jetzt tats‰chlich der Meister oder Du selbst verwirrt sein soll. Auf jeden Fall aber hast Du wieder den Mut, Deinen Meister heute doch noch einmal herauszufordern.`n`n");
		$session[user][gems]--;
		$session[user][seenmaster] = 0;
		addnav("Zur¸ck in den Dschungel", "forest.php");

	} else if ($op == "potion"){
		if ($session['user']['gems']>=$potion) {
			output("`!Die Hexe nimmt Deine Scheine und einen kleinen Becher mit einer stinkenden Br¸he. ");
			switch(e_rand(1,3)){
				case 1:
					output("Du erkennst in der Suppe einen warzigen Krˆtenschenkel schwimmen. ");
					break;
				case 2:
					output("In der Br¸he schwimmen die Augen einer Ratte - zumindest glaubst Du, soetwas gesehen zu haben. ");
					break;
				case 3:
					output("Aus dem Becher h‰ngt der haarig-ledrige Fl¸gel einer toten Fledermaus. ");
					break;
			}
			output("Bei dem Gedanken daran, dieses Gesˆff zu trinken, dreht sich Dir der Magen um, aber schlieﬂlich hast du ja daf¸r bezahlt, also nimmst du einen kr‰ftigen Schluck und... ");
			switch(e_rand(1, 100)){
				case   1:
					output("Du f¸hlst Dich `^EXTREM GESUND!`n`n");
					output("`%Du erh‰lst 5 permanente Lebenspunkte!");
					$session['user']['hitpoints'] +=5;
					$session['user']['maxhitpoints'] +=5;
					break;
				case   2:
				case   3:
				case   4:
				case   5:
					output("Du f¸hlst Dich `^GESUND!`n`n");
					$rand = e_rand(2,3);
					output("`%Du erh‰lst %s permanente Lebenspunkte!", $rand);
					$session['user']['hitpoints'] +=$rand;
					$session['user']['maxhitpoints'] +=$rand;
					break;
				case   6:
				case   7:
				case   8:
				case   9:
				case  10:
					output("Du f¸hlst, wie sich Dein Geist komplett vernebelt.");
					set_module_pref("drunkeness", 150, "drinks");
					break;
				case  11:
				case  12:
				case  13:
				case  14:
					output("Du f¸hlst Dich `^lebendig`!.");
					output("`n`n`%Du erh‰lst einen Dschungelkampf.");
					$session['user']['turns']++;
					break;
				case  15:
				case  16:
				case  17:
				case  18:
					output("Du f¸hlst, wie Deine Haut ein seltsames Leuchten annimmt.");
					apply_buff('witch_potion',
						array(
						"name"=>"`%Hexenzauber`0",
						"rounds"=>20,
						"dmgshield"=>1,
						"wearoff"=>"`%Das Leuchten deiner Haut l‰sst nach.`0",
						"effectmsg"=>"`%Der Gegner wird von dem plˆtzlichen Aufblitzen deiner Haut geblendet und erleidet `^{damage}`% Schadenspunkte!`0",
						"schema"=>"module-witchhut",
						)
					);
					break;
				case  19:
				case  20:
				case  21:
				case  22:
					output("Du f¸hlst, wie Deine Haut plˆtzlich wie Feuer zu brennen scheint.");
					apply_buff('witch_potion',
						array(
						"name"=>"`THexenzauber`0",
						"rounds"=>5,
						"mingoodguydamage"=>3*$session['user']['level'],
						"maxgoodguydamage"=>6*$session['user']['level'],
						"wearoff"=>"`TDas Leuchten Deiner Haut l‰sst nach.`0",
						"effectmsg"=>"`TVom dem brennenden Schmerz Deiner Haut gestˆrt, verlierst du `^{damage}`% Lebenspunkte!`0",
						"schema"=>"module-witchhut",
						)
					);
					break;
				case  23:
				case  24:
				case  25:
				case  26:
					output("Du f¸hlst Dich `^quicklebendig`!.");
					output("`n`n`%Du erh‰lst zwei Dschungelk‰mpfe.");
					$session['user']['turns']++;
					$session['user']['turns']++;
					break;
				case  27:
				case  28:
				case  29:
				case  30:
				case  31:
				case  32:
				case  33:
				case  34:
				case  35:
				case  36:
					require_once("lib/buffs.php");
					global $playermount;
					require_once("lib/mountname.php");
					list($name, $lcname) = getmountname();
					if ($session['user']['hashorse']>0) {
						$buff = unserialize($playermount['mountbuff']);
						if ($buff['schema'] == "") $buff['schema']="mounts";
						apply_buff('mount',$buff);
						output("du merkst, `^nichts.");
						output("`%`n`nEs sieht aber so aus, als ob sich Dein Gef‰hrte ziemlich erholt hat. ");
						output("Komisches Zeug, was die Hexe hier braut.");
					} else {
						output("Du f¸hlst Dich gesund.");
						$session['user']['hitpoints'] = $session['user']['maxhitpoints']*1.25;
					}
					break;
				case  37:
				case  38:
				case  39:
				case  40:
				case  41:
				case  42:
				case  43:
				case  44:
				case  45:
				case  46:
				case  47:
				case  48:
				case  49:
				case  50:
				case  51:
				case  52:
				case  53:
				case  54:
				case  55:
				case  56:
				case  57:
				case  58:
				case  59:
				case  60:
				case  61:
				case  62:
				case  63:
				case  64:
				case  65:
				case  66:
				case  67:
				case  68:
				case  69:
				case  70:
				case  71:
				case  72:
				case  73:
				case  74:
				case  75:
				case  76:
				case  77:
				case  78:
				case  79:
				case  80:
				case  81:
				case  82:
				case  83:
				case  84:
				case  85:
				case  86:
				case  87:
				case  88:
				case  89:
				case  90:
				case  91:
				case  92:
				case  93:
				case  94:
				case  95:
				case  96:
				case  97:
				case  98:
				case  99:
				case 100:
					output("Du musst Dich schrecklich ¸bergeben. ");
					output("Leider ¸ber Deine schˆne %s. ", $session['user']['armor']);
					$rand = e_rand(2,3);
					if ($session['user']['charm'] > $rand) {
						output("`n`n`^Du verlierst %s Charmepunkte.", $rand);
						$session['user']['charm'] -= $rand;
					} else if ($session['user']['charm'] == 0) {
						output("`n`n`^Du bist schon so h‰ﬂlich, dass das auch nichts mehr macht.");
					} else {
						$rand = $session['user']['charm'];
						output("`n`n`^Du verlierst %s Charmepunkte.", $rand);
						$session['user']['charm'] -= $rand;
					}
					if ($session['user']['charm'] < 0) $session['user']['charm'] = 0;
					break;
			}
			addnav("Zur¸ck in den Dschungel", "forest.php");
			$session['user']['gems']-=$potion;
		} else {
			output("`!W‰hrend die Hexe zum Kessel geht, willst du schon mal die Scheine aus Deiner Tasche holen, als du feststellst, dass Du gar nicht so viele Scheine dabei hast. ");
			output("Du gehst lieber schnell, bevor die Hexe von dem Kessel zur¸ckkommt und etwas merkt.");
			addnav("Zur¸ck in den Dschungel", "forest.php");
		}

	} else if ($op == "drachen"){
		output("`!Du nimmst 3 Deiner schwer verdienten Scheine und streckst sie der Hexe auf der flachen Hand entgegen. Die Hexe nimmt Deine Hand und dr¸ckt so fest zu, daﬂ Dir schwindelig wird.");
		output("\"`%Hiermit erh‰ltst Du die Mˆglichkeit, den Drachen erneut aufzusp¸ren. Doch diesmal mache es richtig!`!\" Sie l‰ﬂt Deine Hand los und die Scheine sind verschwunden.`n");
		output("Du kannst Deinen letzten Dschungelkampf jetzt dem Kampf gegen den Drachen widmen...`n`n");
		$session[user][gems] -= 3;
		$session[user][seendragon] = 0;
		addnav("Zur¸ck in den Dschungel", "forest.php");

	} else if ($op == "liebe"){
		output("`!Die Hexe nimmt Deinen Schein und holt eine Puppe aus einer Truhe in der Ecke, die genauso aussieht wie ".($session[user][sex]?"Seth":"Violet").". Sie wirft die Puppe in ihren Kessel, r¸hrt ein paar mal um und sagt: ");
		output("\"`%Was erwartest Du jetzt von mir? Geh einfach zu Deinem Schatz und flirte. Du brauchst dazu keinen weiteren Rat einer alten Frau.`!\"`n`n");
		$session[user][gems]--;
		set_module_pref("seenlover", 0, "lovers");
		addnav("Zur¸ck in den Dschungel", "forest.php");

	} else if ($op == "blase"){
		output("`!Die Hexe nimmt Deinen Schein und l‰dt Dich auf ein Ale ein. Und noch eines. Und noch eines. Nach einer Weile sp¸rst du Druck auf der Blase und denkst, obwohl du schon ziemlich angetrunken bist, daﬂ Dich die ");
		output("olle Hexe reingelegt hat und hier gar keine Magie am Werk war... *hic* ...`n`n");
		set_module_pref("drunkeness", get_module_pref("drunkeness", "drinks") + 30, "drinks");
		$session[user][gems]--;
		set_module_pref("usedouthouse", 0, "outhouse");
		addnav("Zur¸ck in den Dschungel", "forest.php");
	} else if ($op == "barde"){
		output("`!\"`%Soso, der Barde will nicht mehr f¸r Dich singen. H‰ttest du ihm diesen Schein gegeben statt mir, h‰tte er sicher gesungen. Weiﬂt du was? Ich werde ihm diesen Schein vor die F¸ﬂe zaubern und ihn ");
		output(" wissen lassen, daﬂ er von dir ist. So wie ich ihn kenne, steckt er ihn sich in die lˆchrige Hosentasche und verliert ihn in der Kneipe wieder ... aber was solls.`!\" Damit legt die Hexe ");
		output("den Schein auf den Tisch und sch¸ttet etwas von ihrem Punsch dar¸ber. \"`%Schon gut, du kannst gehen.`!\" sagt sie noch zu Dir und w‰hrend du Dich ");
		output("Richtung Dschungel umdrehst, siehst du den Schein verschwinden... `n`n");
		$session[user][gems]--;
		$session[user][seenbard]=0;
		addnav("Zur¸ck in den Dschungel", "forest.php");

	} else if ($op == "lotto"){
		output("`!\"`%Nach schnellem Reichtum steht dir der Sinn? Weshalb verpulverst du dann Deine Scheine auf diese Weise? ");
		output("Nunja, Dein alter Lottoschein ist ung¸ltig, du kannst Dein Gl¸ck nochmal versuchen. Aber jammer mir nicht die Ohren voll, wenn es nicht klappt. Den Schein geb ich nicht wieder her!`!\"");
		output(" Die Hexe wendet sich von Dir ab, ohne ein weiteres Wort zu sagen. `n");
		output("Richtung Dschungel umdrehst, siehst du den Schein verschwinden... `n`n");
		$session[user][gems]--;
		set_module_pref("pick", "", "lottery");
		addnav("Zur¸ck in den Dschungel", "forest.php");
	}else{
		output("`!Du betrittst das alte Hexenhaus im Dschungel. ‹ber dem Kaminfeuer h‰ngt ein groﬂer Kessel, in dem eine seltsame braune Fl¸ssigkeit vor sich hin blubbert. Eine typische Hexe, lang und d¸nn mit langer Hakennase und einem spitzen schwarzen Hut kommt Dir grinsend entgegen. ");
		if (get_module_pref("seenwitch") < get_module_setting("witchvisits")){
			output("`n\"`%Na, mein".($session[user][sex]?"e Kleine":" Kleiner")."? Hast du Dich verlaufen? Oder kann ich sonst etwas f¸r Dich tun? Du siehst erschˆpft aus! ");
			output("Wenn du mir`^ %s `%von Deinem Gold gibst, lasse ich Dich von meinem Aufputschpunsch kosten und du kˆnntest noch ein paar Monster mehr erschlagen. ", $wkcost);
			output(" Auﬂerdem kann ich Dir f¸r `^%s`% Scheine einen Schluck von meinem ganz besonderen Zaubertrank geben.", $potion);
			if ($session['user']['turns'] > 0) output("Und f¸r nur `^%s`% Goldst¸cke sorge ich daf¸r, dass Du etwas ganz besonderes erlebst.", $spcost);
			addnav("Dschungelkampf kaufen","runmodule.php?module=witchhut&op=wkkauf");
			if ($session['user']['turns'] > 0) addnav("Besonderes Ereignis kaufen", "runmodule.php?module=witchhut&op=spkauf");
			addnav("Geheimnisvollen Trank kaufen", "runmodule.php?module=witchhut&op=potion");
			addnav("Zur¸ck in den Dschungel", "forest.php");
			addnav("Sonstige Hexereien");
			if ($session[user][seenmaster] && $session[user][gems] && $session[user][turns]>0)
				addnav("Meister verwirren (1 Schein)","runmodule.php?module=witchhut&op=verwirren");
			if ($session[user][seendragon] && $session[user][gems]>2 && $session[user][turns]>0 && $session[user][level]>=15)
				addnav("Neue Drachensuche (3 Scheine)","runmodule.php?module=witchhut&op=drachen");
			if (is_module_active("lovers"))
				if (get_module_pref("seenlover", "lovers") && $session[user][gems])
					addnav("Nochmal flirten (1 Schein)","runmodule.php?module=witchhut&op=liebe");
			if (is_module_active("outhouse"))
				if (get_module_pref("usedouthouse", "outhouse") && $session[user][gems])
					addnav("Druck auf die Blase (1 Schein)","runmodule.php?module=witchhut&op=blase");
			if ($session[user][seenbard] && $session[user][gems])
				addnav("Bardenhals befeuchten (1 Schein)","runmodule.php?module=witchhut&op=barde");
			if (is_module_active("lottery"))
				if (get_module_pref("tickets", "lottery") && $session[user][gems])
					addnav("Nochmal Lotto (1 Schein)","runmodule.php?module=witchhut&op=lotto");
			output("`!\"");
			set_module_pref("seenwitch", get_module_pref("seenwitch", "witchhut") + 1, "witchhut");
		}else{
			output("`n\"`%Hey mein".($session[user][sex]?"e Kleine":" Kleiner").", Du gehst mir auf die Nerven! Hast du mich heute nicht schon oft genug gestˆrt? Mach, daﬂ du fort kommst und wage es nicht, heute nochmal zu kommen.`!\" ");
			output(" Das war deutlich genug f¸r Dich. Du sprintest weg.");
			addnav("Zur¸ck in den Dschungel", "forest.php");
		}
	}
	page_footer();
}
}

?>