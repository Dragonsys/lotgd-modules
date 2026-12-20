<?php

function newdaypopup_getmoduleinfo(){
	$info = array(
	"name"=>"New Day Pop-Up",
	"version"=>"1.5",
	"download"=>"http://www.lotgd.com.ar/releases/newdaypopup.zip",
	"author"=>"MaZice",
	"category"=>"General",
	"description"=>"Displays a PopUp showing admin settable link on every new day. Can choose between direct link or basic popup showing written text.",
	"override_forced_nav"=>true,
	"settings"=>array(
	  "New Day Pop-Up Settings,title",
		"tol"=>"Use your own link or show a Text in MotD style?,enum,1,Show Text,2,Use Link",
		"link"=>"Link to show on pop-up,text",
    "text"=>"Text to display if Link setting is off,textarea",
    "title"=>"Pop-up's title:,text",
    "showimg"=>"Show image?,bool|0",
    "img"=>"Filename of optional image shown. Must be in <root lotgd installation>/images/notices/,text",
    "tob"=>"Show image at top or bottom of pop-up?,enum,1,Top,2,Bottom",
    "dknd"=>"Show Pop-up at Dragonkill Newday?,bool|0",
    "resnd"=>"Show Pop-up at Resurrection Newday??,bool|0",
	  ),
  );
  return $info;
}

function newdaypopup_install(){
	module_addhook("newday");

	return true;
}

function newdaypopup_uninstall() {
	return true;
}

function newdaypopup_dohook($hookname,$args) {
	global $session;
	addnav("runmodule.php?module=newdaypopup");
	$link = get_module_setting("link");
	$tol = get_module_setting('tol');
	$dknd = get_module_setting('dknd');
	$resnd = get_module_setting('resnd');
	if ($args['resurrection'] != 'true' || $resnd == 1) { $resok = 1; } else { $resok = 0; }
	if ($session['user']['slaydragon'] != 1 || $dknd == 1) { $dkok = 1; } else { $dkok = 0; }

	switch($hookname){
		case "newday":
      if ($tol == 2) {
        if ($resok == 1 && $dkok == 1) {
          rawoutput('<script type="text/javascript">' . popup($link,"720x560") . '</script>');
        } 
      } else {
        if ($resok == 1 && $dkok == 1) {
          rawoutput('<script type="text/javascript">' . popup('runmodule.php?module=newdaypopup',"620x460") . '</script>');
        } 
      }
      break;
  } 
return $args;
}

function newdaypopup_run() {
	$text = get_module_setting("text");
	$title = get_module_setting("title");
	$img = get_module_setting("img");
	$tob = get_module_setting("tob");
	$image = "<IMG SRC=\"images/notices/".$img."\"><BR>\n";
	page_header("$title");
	popup_header("$title");
	if (get_module_setting("showimg") && $tob == 1) { 
    rawoutput("$image");
    output("$text",true);
  } else {
    output("$text",true);
    rawoutput("$image"); 
  }
  popup_footer();	
}

?>