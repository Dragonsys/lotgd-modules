<?php
/*
    Multiserverchat
    - Clientfile 1.0.x

*/

if($_GET['op'] == "download")
{
  print "<pre>".highlight_string(join("",file("marketplace.php")),true)."</pre>";
}

function multi_viewcommentary($section,$return,$message="Kommentar hinzufügen?",$limit=10,$talkline="sagt")
{
  global $session,$REQUEST_URI;
  $path = get_module_setting("path");
  $host = get_module_setting("host");
  
  $comments = file($host."/serverscript.php?section=".$section);
  if(!isset($_GET['comscroll'])) $_GET['comscroll'] = 0;
  // $i = $limit * $_GET['comscroll'];
  $max = ($limit * $_GET['comscroll']) + $limit;
  $a = 1;
  $op = array();
  $infos = unserialize($comments[0]);
  while($a <= $max)
  {
    $row = unserialize($comments[$a]);
    if(!empty($row))
    {
      $row['author'] = stripslashes($row['author']);
      $comment = stripslashes(preg_replace("'[`][^".preg_quote("1234567!@#\$%&Qq")."]'","",$row['comment']));
      if(substr($comment,0,3) == "/me" || substr($comment,0,1) == ":"  || substr($comment,0,2) == "::" )
      {
        if(substr($comment,0,3) == "/me") $comment = str_replace("/me"," ",$comment);
        if(substr($comment,0,1) == ":") $comment = str_replace(":"," ",$comment);
        if(substr($comment,0,2) == "::") $comment = str_replace("::"," ",$comment);
        $op[$a] = "`&".$row['author'].HTMLENtities($comment);
      }
      else
      {
        $op[$a] = "`&".$row['author']."`3 ".$talkline."`3: \"`#".HTMLEntities($comment)."`3\" ";
      }
    }
    else break;
    $i++;
    $a++;
  }
  krsort($op);
  $b = $a;
  while($b >= 0)
  {
    // if(empty($op[$b]));
    $out.=$op[$b]."<br />";
    $b--;
  }
  $out .= "<form action='".$host."/serverscript_insert.php' method='POST' autocomplete='false'>"
         ."`@$message`n<input name='comment' size='40' maxlenght='500'>"
         ."<input type='hidden' name='section' value='$section'>"
         // ."<input type='hidden' name='author' value='".preg_replace("'[`].'","",$session['user']['name'])."'>"
         ."<input type='hidden' name='author' value='".str_replace("`","``",$session['user']['name'])."'>"
         ."<input type='hidden' name='acctid' value='".$session['user']['acctid']."'>"
         ."<input type='hidden' name='return' value='$return'>"
         ."<input type='hidden' name='serveruri' value='"."http://".$_SERVER['HTTP_HOST'].$path."'>"
         ."<input type='hidden' name='serverid' value='".get_module_setting("serverid",false)."'>"
         ."<input type='submit' class='button' value='Hinzufügen'>"
         ."`n</form>";
  addnav("",$return);

  $request =  preg_replace("'[&]?c(omscroll)?=([[:digit:]-])*'","",$REQUEST_URI);

  $rmax = $infos['count'] / $limit;
  $rmax = floor($rmax);
  /* Ganz nach hinten */
  if ($_GET['comscroll'] != $rmax)
  {
    $req = $request."&comscroll=".$rmax;
    $req = str_replace("?&","?",$req);
    if (!strpos($req,"?")) $req = str_replace("&","?",$req);
    $out .= " <a href=\"$req\">&lt;&lt;&lt; Letzte </a>";
    addnav("",$req);
  }
  /* Zurück blättern */
  if ($infos['count']>($_GET['comscroll']+1)*$limit)
  {
    $req = $request."&comscroll=".($_GET['comscroll']+1);
    $req = str_replace("?&","?",$req);
    if (!strpos($req,"?")) $req = str_replace("&","?",$req);
    $out .= "<a href=\"$req\">&lt;&lt; Vorherige</a>";
    addnav("",$req);
  }
  /* Refresh */
  $req = $request."&comscroll=".(!isset($_GET['comscroll'])?0:$_GET['comscroll']);
  $req = str_replace("?&","?",$req);
  if (!strpos($req,"?")) $req = str_replace("&","?",$req);
  $out .= "&nbsp;<a href=\"$req\">Aktualisieren</a>&nbsp;";
  addnav("",$req);
  /* Nach vorne */
  if ($_GET['comscroll']>0)
  {
    $req = $request."&comscroll=".($_GET['comscroll']-1);
    $req = str_replace("?&","?",$req);
    if (!strpos($req,"?")) $req = str_replace("&","?",$req);
    //output(" <a href=\"$req\">Next &gt;&gt;</a>",true);
    $out .= " <a href=\"$req\">Nächste &gt;&gt;</a>";
    addnav("",$req);
  }
  /* Ganz nach vorne */
  if ($_GET['comscroll']>1)
  {
    $req = $request."&comscroll=0";
    $req = str_replace("?&","?",$req);
    if (!strpos($req,"?")) $req = str_replace("&","?",$req);
    //output(" <a href=\"$req\">Next &gt;&gt;</a>",true);
    $out .= " <a href=\"$req\">Neuste &gt;&gt;&gt;</a>";
    addnav("",$req);
  }


  output_notl($out,true);
}


function marketplace_getmoduleinfo(){
	$info = array(
	    "name"=>"Market Place",
		"version"=>"beta 2",
		"author"=>"Nightborn, compiled from Eliwoods 0.9.7",
		"category"=>"General",
		"download"=>"modules/marketplace.php?op=download",
		"settings"=>array(
		  "Marketplace - Preferences,title",
		  "path"=>"Pfad von der Domäne aus|/",
		  "serverid"=>"Serverunqieid|",
		  "host"=>"Hostnamen|http://eliwood.dyndns.org/logd"
		),
		);
    return $info;
}

function marketplace_install(){
	module_addhook("village");
	return true;
}

function marketplace_uninstall()
{
  output ("Performing Uninstall on Marketplace. Thank you for using!`n`n");
  return true;
}


function marketplace_dohook($hookname, $args){
	global $session;
	switch ($hookname)
	{
	case "village":
tlschema($schemas['tavernnav']);
addnav($texts['tavernnav']);
tlschema();
		addnav("Marketplace","runmodule.php?module=marketplace");
	break;
	default:

	break;
	}
	return $args;
}

function marketplace_run()
{
	global $session,$logd_version,$serverurl,$serverurl2,$path,$REQUEST_URI;
page_header("Marktplatz von Renais");

switch($_GET['section']):
  case "":
    $_GET['section'] = "mcp";
  case "mcp":
    output("`c`b`@Renais`b`c`n");
    output("`@Der Marktplatz von Renais. Ein Treffpunkt für viele Krieger und Kriegerinnen. ");
    output("Viele hier verkehrende Personen hast du nie zuvor gesehen, geschweige den von ihnen gehört.`n");
    output("Aber trotzdem getraust du dich, mit einigen zu sprechen:`n`n");
    $msg = "Mit anderen sprechen";
    $tl = "sagt";
    break;
  case "waldrand":
    output("`c`b`@Der Waldrand`b`c`n");
    output("`@Diesmal brauchst du keine Sorge vor einem Grünen Drachen zu haben, denn die königliche Garde hält den Wald sauber. ");
    output("Aber leise zu sprechen hat doch einige Vorteile... Machs den anderen nach!`n`n");
    $msg = "Leise sprechen";
    $tl = "sagt leise";
    break;
  case "taverne":
    output("`c`b`@Die Taverne Renais'`b`c`n");
    output("`@Dunkel ist es. der qualm von brennendem Holz steigt dir in die Nase. ");
    output("Der Barkeeper, ein Zwerg fortgeschrittenen Alters, wäscht gerade einige Gläser, ein grosses Aléfass steht geöffnet hinter der Theke.`n`n");
    $msg = "Lallen";
    $tl = "lallt";
    break;
  case "garten":
    output("`c`b`@Der Garten von Renais`b`c`n");
    output("`@Kleine Glitzerfeen flattern durch die Lüfte, ein romantischer Fluss fliesst langsam durch den Garten. ");
    output("Mit kleiner Piepsestimme erinnert dich eine der Feen daran, dass du hier nur Charakterpezifisches schreiben darfst.`n`n");
    $msg = "Flüstern";
    $tl = "flüstert";
    break;
  case "spielwiese":
    output("`c`b`@Die Spielwiese`b`c`n");
    output("`@Kinder tollen herum, Eltern sitzen müde unter den schönen, grossgewachsenen Bäumen. ");
    output("Hier darfst du dich austollen - sofern du keine Regel brichst!`n`n");
    $msg = "Herumtollen";
    $tl = "grinst";
    break;
  case "erholung":
    output("`c`b`@Erholungszone`b`c`n");
    output("`@Eine Alte Frau steht in der Mitte des Grünen, schattigen Platzes und schenkt Tee aus. ");
    output("Die unterschiedlichsten Personen machen hier ihr schläfchen, hier solltest du dich also äusserst leise unterhalten!`n`n");
    $msg = "Ganz leise flüstern";
    $tl = "flüstert leise";
    break;
  case "temple":
    output("`c`b`@Der verfallene Tempel`b`c`n");
    output("`@Trümmer liegen verstreut umher, die Umrisse des Tempels sind noch gut zu erkennen. ");
    output("Seltsame Wesen lungern hier herum, schauen sich die Steine genaustens an, graben hie und dort. ");
    output("Und doch merkt niemand den Rauch, der aus dem innern der Ruinen kommt...`n`n");
    $msg = "Staunen";
    $tl = "staunt";
    break;
  endswitch;

// $prefix = $session['user']['prefs']['chatlang'];

multi_viewcommentary($_GET['section'],"runmodule.php?module=marketplace&section=".$_GET['section'],$msg,30,$tl);


addnav("Renais");
addnav("Waldrand","runmodule.php?module=marketplace&section=waldrand");
addnav("Marktplatz","runmodule.php?module=marketplace&section=mcp");
addnav("Taverne","runmodule.php?module=marketplace&section=taverne");
addnav("Garten","runmodule.php?module=marketplace&section=garten");
addnav("Spielwiese","runmodule.php?module=marketplace&section=spielwiese");
addnav("Erholungszone","runmodule.php?module=marketplace&section=erholung");
addnav("Verfallener Tempal","runmodule.php?module=marketplace&section=temple"); 	require_once("lib/villagenav.php");
	villagenav();
	page_footer();
	}
?>
