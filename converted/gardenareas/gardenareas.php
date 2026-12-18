<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
Nach einer Idee von Todesengel Tatiascha
Umgesetzt von Sir Arvex; © 2005
Erstmalig auf Anagromataf.de erschienen
Bugs und Fehler an arvex@anagromataf.de
*/

function gardenareas_getmoduleinfo(){
	$info = array(
		"name"=>"Garden Areas",
		"author"=>"`)Arvex`0<br>Converted by Eric Baugh",
		"version"=>"2.1.0",
		"category"=>"Gardens",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gardenareas/gardenareas.zip",
	);
	return $info;
}

function gardenareas_install(){
	module_addhook("gardens");
	module_addhook("moderate");
	module_addhook("scene");
	return true;
}

function gardenareas_uninstall(){
	return true;
}

/** The four areas: op and comment section => page title. */
function gardenareas_areas(): array {
	return array(
		"see"=>"The Enchanted Lake",
		"kast"=>"Chestnut Tree of Dreams",
		"stein"=>"Rock Garden of Wishes",
		"spring"=>"Fountain of Souls",
	);
}

function gardenareas_dohook($hookname,$args){
	require_once("lib/http.php");
	switch($hookname){
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'gardenareas') {
				$args['file'] = 'assets/gardenareas/scene.webp';
				$args['alt'] = translate_inline("Gardens: Garden Areas");
			}
			break;
		case "gardens":
		// Formerly modules/arvex/gartenareale/gardenareas_gardens.php
		addnav("Wander");
		foreach (gardenareas_areas() as $op=>$title) {
			addnav($title,"runmodule.php?module=gardenareas&op=".$op);
		}
		break;
		case "moderate":
		// One entry per comment section (the original named a section no comment is ever posted in).
		foreach (gardenareas_areas() as $section=>$title) {
			$args[$section] = translate_inline($title);
		}
		break;
		}
	return $args;
}

function gardenareas_run(){
	require_once("lib/commentary.php");
	try {
		$op = \Resurrection\Http\Input::choice($_GET, 'op', array_keys(gardenareas_areas()), '');
		if ($op === '') throw new InvalidArgumentException();
	} catch (InvalidArgumentException $error) {
		resurrection_refuse_page(400, "Invalid garden area.", "The Gardens", "That part of the gardens does not exist.", array("Return to the Gardens", "gardens.php"));
	}
	checkday();
	if($op=="see"){
		gardenareas_see();
		}
	if($op=="kast"){
		gardenareas_kast();
		}
	if($op=="stein"){
		gardenareas_stein();
		}
	if($op=="spring"){
		gardenareas_spring();
		}
	page_footer();
}

// Formerly modules/arvex/gartenareale/gardenareas_see.php
function gardenareas_see(){
	page_header("The Enchanted Lake");
		output("`c`b`#The Enchanted Lake`b`c`n`n");
		output("You wander on along the winding paths and come to a small lake.");
		output("Sunlight glitters on the little waves that lap softly at the small sandy beach in front of you.");
		output("Shady willows line its shore, and the sun casts picturesque shadows through their leaves.");
		output("A deep calm comes over you as you take in the beauty all around you.`n`n");
		output("`3One of the fairies buzzing about reminds you that the lake is a place for roleplaying, and that this area is limited entirely to in-character comments.`n`n");
		addcommentary();
		viewcommentary("see","Whisper here",20,"whispers");
		addnav("Wander");
		addnav("Return to the Gardens","gardens.php");
}

// Formerly modules/arvex/gartenareale/gardenareas_kast.php
function gardenareas_kast(){
	page_header("Chestnut Tree of Dreams");
		output("`c`b`@Chestnut Tree of Dreams`b`c`n`n");
		output("One of the paths leads you to a great chestnut tree, centuries old, whose dense foliage gives shade even at the height of summer.");
		output("The wind rustles softly in the branches above your head, and countless flowers bloom at your feet.");
		output("A bench has been built around the mighty trunk, inviting you to linger and dream in this picturesque spot.`n`n");
		output("`2One of the fairies buzzing about reminds you that the chestnut tree is a place for roleplaying, and that this area is limited entirely to in-character comments.`n`n");
		addcommentary();
		viewcommentary("kast","Whisper here",20,"whispers");
		addnav("Wander");
		addnav("Return to the Gardens","gardens.php");
}

// Formerly modules/arvex/gartenareale/gardenareas_stein.php
function gardenareas_stein(){
	page_header("Rock Garden of Wishes");
		output("`c`b`^Rock Garden of Wishes`b`c`n`n");
		output("A small stretch of woodland brings you into the rock garden.");
		output("On a low rise, many pools large and small have been carved out of granite boulders, and the water splashes gently down from one to the next.");
		output("Rare flowers grow between the rocks, and at the very top of the rise stands a small pavilion that shelters you from wind and weather.");
		output("The peaceful mood here makes you forget all your worries.`n`n");
		output("`6One of the fairies buzzing about reminds you that the rock garden is a place for roleplaying, and that this area is limited entirely to in-character comments.`n`n");
		addcommentary();
		viewcommentary("stein","Whisper here",20,"whispers");
		addnav("Wander");
		addnav("Return to the Gardens","gardens.php");
}

// Formerly modules/arvex/gartenareale/gardenareas_spring.php
function gardenareas_spring(){
	page_header("Fountain of Souls");
		output("`c`b`%Fountain of Souls`b`c`n`n");
		output("In the middle of a wide meadow overgrown with wildflowers stands a fountain of snow-white marble.");
		output("Stone benches are set in a circle around the fountain.");
		output("In this lonely place you can let your soul drift and forget the cares of everyday life.`n`n");
		output("`5One of the fairies buzzing about reminds you that the fountain is a place for roleplaying, and that this area is limited entirely to in-character comments.`n`n");
		addcommentary();
		viewcommentary("spring","Whisper here",20,"whispers");
		addnav("Wander");
		addnav("Return to the Gardens","gardens.php");
}
