<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function rassengaerten_getmoduleinfo(){
    $info = array(
        "name"=>"Gardens of the Races",
        "version"=>"2.0.1",
        "author"=>"Apollon<br>Converted by Eric Baugh",
        "category"=>"gardens",
        "download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/rassengaerten/rassengaerten.zip",
        "settings"=>array(
			"The Garden of the Elves,title",
			"garten1"=>"What should the elf garden be called?,string,50|Garden of the Singing Forests",
			"garten11"=>"Where should it appear?,string,25|".getsetting("villagename", LOCATION_FIELDS),
			"The Garden of the Humans,title",
			"garten2"=>"What should the human garden be called?,string,50|City Park",
			"garten22"=>"Where should it appear?,string,25|".getsetting("villagename", LOCATION_FIELDS),
			"The Garden of the Dwarves,title",
			"garten3"=>"What should the dwarf garden be called?,string,50|Garden of the Ringing Gems",
			"garten33"=>"Where should it appear?,string,25|".getsetting("villagename", LOCATION_FIELDS),
			"The Garden of the Trolls,title",
			"garten4"=>"What should the troll garden be called?,string,50|Garden of the Deep Mud Pits",
			"garten44"=>"Where should it appear?,string,25|".getsetting("villagename", LOCATION_FIELDS),
			"The Garden of the Dark Elves,title",
			"garten5"=>"What should the dark elf garden be called?,string,50|Garden of Dark Shadows",
			"garten55"=>"Where should it appear?,string,25|".getsetting("villagename", LOCATION_FIELDS),
		),
    );
    return $info;
}

function rassengaerten_install(){
	module_addhook("gardens");
	module_addhook("changesetting");
	module_addhook("moderate");
	module_addhook("scene");
	return true;
}

function rassengaerten_uninstall(){
	return true;
}

/**
 * The five gardens, by the op of their page: the setting numbers (name, village), the race names a player must have (as the
 * game stores them: capitalised), the comment section, the people the garden is for and the prompt of its comment line.
 */
function rassengaerten_gardens(): array {
	return array(
		"elf"=>array(1, array("Elf"), "rg-elf", "elves", "Breathe with a smile"),
		"human"=>array(2, array("Human"), "rg-human", "humans", "Say with a smile"),
		"dwarf"=>array(3, array("Dwarf"), "rg-dwarf", "dwarves", "Boast with a smile"),
		"troll"=>array(4, array("Troll"), "rg-troll", "trolls", "Grunt with a smile"),
		"darkelf"=>array(5, array("DarkElf", "Dark Elf"), "rg-darkelf", "dark elves", "Murmur with a smile"),
	);
}

/** The garden's name, as set (a setting that was emptied falls back to the default text). */
function rassengaerten_name(int $n): string {
	$name = trim((string)get_module_setting("garten".$n, "rassengaerten"));
	return $name !== "" ? $name : translate_inline("Garden");
}

/** Whether the game offers a race with one of these names (a bundled race, or one an active race module offers). */
function rassengaerten_race_exists(array $races): bool {
	require_once("lib/race_onboarding.php");
	foreach ($races as $race) {
		if (resurrection_race_known($race)) return true;
	}
	return false;
}

function rassengaerten_dohook($hookname, $args){
	global $session;
	switch($hookname){
	case "scene":
		// The gardens' own pages share one banner; no other page has it.
		if (($args['script'] ?? '') === 'runmodule.php' && ($_GET['module'] ?? '') === 'rassengaerten') {
			$args['file'] = 'assets/rassengaerten/scene.webp';
			$args['alt'] = translate_inline("Gardens: Gardens of the Races");
		}
	break;
	case "gardens":
		$shown = false;
		foreach (rassengaerten_gardens() as $op=>$g) {
			if ((string)$session['user']['location'] !== (string)get_module_setting("garten".$g[0].$g[0], "rassengaerten")) continue;
			// A garden for a race the game does not have (the dark elves, without a race module for them) leads nowhere.
			if (!rassengaerten_race_exists($g[1])) continue;
			if (!$shown) {
				addnav("Gardens of the Races");
				$shown = true;
			}
			addnav(array("%s", rassengaerten_name($g[0])), "runmodule.php?module=rassengaerten&op=".$op);
		}
	break;
	case "moderate":
		foreach (rassengaerten_gardens() as $g) {
			$args[$g[2]] = rassengaerten_name($g[0]);
		}
	break;
	case 'changesetting':
		if (($args['setting'] ?? '') == 'villagename') {
			foreach (array(11, 22, 33, 44, 55) as $n) {
				if ($args['old'] == get_module_setting('garten'.$n, 'rassengaerten')) {
					set_module_setting('garten'.$n, $args['new'], 'rassengaerten');
				}
			}
		}
	break;
	}
	return $args;
}

/** The text of one garden, with its name. */
function rassengaerten_describe(string $op, string $name){
	switch ($op) {
	case "elf":
		output("`2You enter the %s with a smile and look around: forests as far as the eye can see, a sunlit clearing here and there with lush green grass, healing herbs sprouting among the flowers and blossoming shrubs.`n`n",$name);
		output("`2A little brook winds its way through the idyll and ends in a pond where the loveliest water lilies bloom and fish leap merrily, among ducks that glide peacefully along.`n`n");
		output("`2Sunlight plays in the treetops and birds sing their songs cheerfully, while butterflies race one another, playing with tiny fairies.`n`n");
		output("`2The air is clear and smells of fir needles and leaves, which makes for an uncommonly pleasant climate.`n`n");
	break;
	case "human":
		output("`2You enter the %s and walk along neatly kept paths into a garden that is well worth seeing: broad meadows where the loveliest flowers bloom, with a lone tree or a small grove here and there, and a brook flowing through the whole %s, crossed by little bridges now and then, and ending in a pond where ducks paddle their rounds.`n`n",$name,$name);
		output("`2Birds sing their happy songs and butterflies flit about, forming colorful pictures in the air that seem to be painted by the tiny fairies, who fly merrily from one picture to the next and compete to see who can trace the most beautiful figures.`n`n");
	break;
	case "dwarf":
		output("`2You enter the %s and look around with a smile: small hills and mountains riddled with little caves, grass growing everywhere and a few scattered trees, here and there even a small wood, flowers in bloom and a little brook flowing merrily along until it reaches a pond where ducks happily paddle their rounds.`n`n",$name);
		output("`2In the middle of the %s you can make out a group of gigantic gemstones around which the wind plays and sings its song, while they sparkle in the sun and make every dwarven heart beat faster.`n`n",$name);
		output("`2Little fairies flit merrily between the gems, absorbed in their games.`n`n");
	break;
	case "troll":
		output("`2You enter the %s and look around with a smile.`n`n",$name);
		output("`2This is a place that makes the heart of every true troll beat faster: a few scattered trees stand in meadows that can hardly be called meadows any more, because they are riddled with mud pits in which a wonderful brown mud glitters, inviting you to wallow in it.`n`n");
		output("`2Through it all runs a brook that keeps the mud pits supplied with fresh water so they never dry out, and at the end it empties into a pool of brown, boggy water that is more like a swamp and invites you to bathe.`n`n");
		output("`2Little fairies hover over this idyll, making sure that everything with the mud is really in order.`n`n");
	break;
	case "darkelf":
		output("`2You enter the %s and look around with a smile. This is a place that makes the heart of every true dark elf beat faster: dark, dense forests on ground that may once, long ago, have been good, fertile farmland and now lets nothing grow but moss, mushrooms, lichen and the trees.`n`n",$name);
		output("`2A brook winds through these dense forests, its water seeming just as dark as the thick undergrowth of the woods, which only now and then give way to a small clearing, though even that is completely darkened by the shadow of the trees around it.`n`n");
		output("`2Little fairies hover above the treetops and take care that even in these dark places everything is in order.`n`n");
	break;
	}
	output("`3One of the fairies fluttering about reminds you that the %s is a place for roleplaying, and that this area is limited entirely to in-character comments.`n`n",$name);
}

function rassengaerten_run(){
	global $session;
	require_once("lib/commentary.php");
	$gardens = rassengaerten_gardens();
	try {
		$op = \Resurrection\Http\Input::choice($_GET, 'op', array_keys($gardens), '');
		if ($op === '') throw new InvalidArgumentException();
	} catch (InvalidArgumentException $error) {
		resurrection_refuse_page(400, "Invalid garden.", "The Gardens", "That garden does not exist.", array("Return to the Gardens", "gardens.php"));
	}
	checkday();
	$g = $gardens[$op];
	$name = rassengaerten_name($g[0]);
	page_header("%s", $name);
	if (in_array((string)$session['user']['race'], $g[1], true)) {
		output("`c`b`2%s`b`c`n`n",$name);
		rassengaerten_describe($op, $name);
		addcommentary();
		viewcommentary($g[2], $g[4], 20, "whispers");
	} else {
		output("`2Sorry, this garden is open only to %s.", translate_inline($g[3]));
	}
	addnav("Back to the Gardens","gardens.php");
	page_footer();
}
