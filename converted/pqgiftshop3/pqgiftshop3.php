<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
//V2.22  Minor Spelling Changes by DaveS
function pqgiftshop3_getmoduleinfo(){
	$info = array(
		"name"=>"PQ Gift Shop 3",
		"version"=>"3.2.0",
		"author"=>"`#Lonny Luberts`0<br>Converted by Eric Baugh",
		"category"=>"PQcomp",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/pqgiftshop3/pqgiftshop3.zip",
		"settings"=>array(
			"PQ Gift Shop Module Settings,title",
			"gsloc"=>"Where does the Gift Shop appear,string|".getsetting("villagename", LOCATION_FIELDS),
			"gsowner"=>"Gift Shop Clerk Name,text|Moejo",
			"gsheshe"=>"Gift Shop Owner Sex,text|he",
			"special"=>"Shop Specialty,text|friends and foes alike",
			"If you use the word -Card- the gift show will assume it is a greeting card,note",
			"Leave a gift's name blank to leave it off its shelf. Switch a seasonal shelf off outside its season.,note",
			"Shelf 1: Gifts for Fellow Warriors,title",
			"shelf1"=>"Show this shelf in the shop,bool|1",
			"shelf1name"=>"Shelf heading,text|Gifts for Fellow Warriors",
			"gift1"=>"Gift1,text|Piece of Petrified Pony Dung",
			"gift1price"=>"Gift1 Price,int|0",
			"gift2"=>"Gift2,text|Lizard Skull",
			"gift2price"=>"Gift2 Price,int|10",
			"gift3"=>"Gift3,text|Weapon Sharpener",
			"gift3price"=>"Gift3 Price,int|20",
			"gift4"=>"Gift4,text|Nice Kill Card",
			"gift4price"=>"Gift4 Price,int|40",
			"gift5"=>"Gift5,text|Squirrel Powered Razor",
			"gift5price"=>"Gift5 Price,int|60",
			"gift6"=>"Gift6,text|Metal Skull Cap",
			"gift6price"=>"Gift6 Price,int|100",
			"gift7"=>"Gift7,text|Bottle of Worm Juice Cologne",
			"gift7price"=>"Gift7 Price,int|200",
			"gift8"=>"Gift8,text|Monogrammed Ale Grail",
			"gift8price"=>"Gift8 Price,int|500",
			"gift9"=>"Gift9,text|Tablet of Emotive Stones",
			"gift9price"=>"Gift9 Price,int|1000",
			"gift10"=>"Gift10,text|Buddha Mirror",
			"gift10price"=>"Gift10 Price,int|1500",
			"gift11"=>"Gift11,text|Dragon Crystal Ball",
			"gift11price"=>"Gift11 Price,int|2000",
			"gift12"=>"Gift12,text|Stained Glass Pentacle",
			"gift12price"=>"Gift12 Price,int|3000",
			"Shelf 2: Gifts for Your Sweetie,title",
			"shelf2"=>"Show this shelf in the shop,bool|1",
			"shelf2name"=>"Shelf heading,text|Gifts for Your Sweetie",
			"gift13"=>"Gift13,text|Four Leaf Clover",
			"gift13price"=>"Gift13 Price,int|0",
			"gift14"=>"Gift14,text|Christmas Card",
			"gift14price"=>"Gift14 Price,int|10",
			"gift15"=>"Gift15,text|Thank You Card",
			"gift15price"=>"Gift15 Price,int|20",
			"gift16"=>"Gift16,text|Birthday Card",
			"gift16price"=>"Gift16 Price,int|40",
			"gift17"=>"Gift17,text|FruitCake",
			"gift17price"=>"Gift17 Price,int|60",
			"gift18"=>"Gift18,text|Bottle of Eggnog",
			"gift18price"=>"Gift18 Price,int|100",
			"gift19"=>"Gift19,text|Box of Chocolates",
			"gift19price"=>"Gift19 Price,int|200",
			"gift20"=>"Gift20,text|Teddy Bear",
			"gift20price"=>"Gift20 Price,int|500",
			"gift21"=>"Gift21,text|Bouquet of Roses",
			"gift21price"=>"Gift21 Price,int|1000",
			"gift22"=>"Gift22,text|Snow Globe",
			"gift22price"=>"Gift22 Price,int|1500",
			"gift23"=>"Gift23,text|Gold Band",
			"gift23price"=>"Gift23 Price,int|2000",
			"gift24"=>"Gift24,text|24K Diamond Ring",
			"gift24price"=>"Gift24 Price,int|3000",
			"Shelf 3: Gag Gifts for Your Enemies,title",
			"shelf3"=>"Show this shelf in the shop,bool|1",
			"shelf3name"=>"Shelf heading,text|Gag Gifts for Your Enemies",
			"gift25"=>"Gift25,text|Lump of Coal",
			"gift25price"=>"Gift25 Price,int|0",
			"gift26"=>"Gift26,text|Sorry I am going to slay you card",
			"gift26price"=>"Gift26 Price,int|10",
			"gift27"=>"Gift27,text|Bag of Cow chips",
			"gift27price"=>"Gift27 Price,int|20",
			"gift28"=>"Gift28,text|Smelly Gym Sock",
			"gift28price"=>"Gift28 Price,int|40",
			"gift29"=>"Gift29,text|You stink Card",
			"gift29price"=>"Gift29 Price,int|60",
			"gift30"=>"Gift30,text|Gross warted frog",
			"gift30price"=>"Gift30 Price,int|100",
			"gift31"=>"Gift31,text|Stick of Deodorant",
			"gift31price"=>"Gift31 Price,int|200",
			"gift32"=>"Gift32,text|Mask to cover your face",
			"gift32price"=>"Gift32 Price,int|500",
			"gift33"=>"Gift33,text|How to battle and win manual",
			"gift33price"=>"Gift33 Price,int|1000",
			"gift34"=>"Gift34,text|Bucket of Putrid Mud",
			"gift34price"=>"Gift34 Price,int|1500",
			"gift35"=>"Gift35,text|Cartload of Horse Manure",
			"gift35price"=>"Gift35 Price,int|2000",
			"gift36"=>"Gift36,text|Coffin for you",
			"gift36price"=>"Gift36 Price,int|3000",
			"Shelf 4: Elven Treasures,title",
			"shelf4"=>"Show this shelf in the shop,bool|1",
			"shelf4name"=>"Shelf heading,text|Elven Treasures",
			"gift37"=>"Gift37,text|Elven Brooch",
			"gift37price"=>"Gift37 Price,int|0",
			"gift38"=>"Gift38,text|Magic Rope",
			"gift38price"=>"Gift38 Price,int|10",
			"gift39"=>"Gift39,text|Elven Cloak",
			"gift39price"=>"Gift39 Price,int|20",
			"gift40"=>"Gift40,text|Silverwood Bow",
			"gift40price"=>"Gift40 Price,int|40",
			"gift41"=>"Gift41,text|Gem Necklace",
			"gift41price"=>"Gift41 Price,int|60",
			"gift42"=>"Gift42,text|Star Necklace",
			"gift42price"=>"Gift42 Price,int|100",
			"gift43"=>"Gift43,text|Ring of Galadriel",
			"gift43price"=>"Gift43 Price,int|200",
			"gift44"=>"Gift44,text|Eternal Love Pendant",
			"gift44price"=>"Gift44 Price,int|500",
			"gift45"=>"Gift45,text|Elven Headdress",
			"gift45price"=>"Gift45 Price,int|1000",
			"gift46"=>"Gift46,text|Gem Bracelet",
			"gift46price"=>"Gift46 Price,int|1500",
			"gift47"=>"Gift47,text|Eternal Love Ear Rings",
			"gift47price"=>"Gift47 Price,int|2000",
			"gift48"=>"Gift48,text|Elven Love Ring",
			"gift48price"=>"Gift48 Price,int|3000",
		),
	);
	return $info;
}

function pqgiftshop3_install(){
	if (!is_module_active('pqgiftshop3')){
		output("`4Installing Gift Shop (3) Module.`n");
	}else{
		output("`4Updating Gift Shop (3) Module.`n");
	}
	module_addhook("village");
	module_addhook("scene");
	return true;
}

function pqgiftshop3_uninstall(){
	output("`4Un-Installing Gift Shop (3) Module.`n");
	return true;
}

function pqgiftshop3_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'pqgiftshop3') {
				$args['file'] = 'assets/pqgiftshop3/scene.webp';
				$args['alt'] = translate_inline("Village: PQ Gift Shop 3");
			}
			break;
		case "village":
			if ($session['user']['location'] == get_module_setting("gsloc")){
				tlschema($args['schemas']['marketnav']);
    			addnav($args['marketnav']);
    			tlschema();
				addnav(array("%s's Gift Shop",get_module_setting('gsowner')), "runmodule.php?module=pqgiftshop3");
			}
		break;
	}
	return $args;
}

function pqgiftshop3_run(){
	global $SCRIPT_NAME;
	if ($SCRIPT_NAME == "runmodule.php"){
		$module=httpget("module");
		if ($module == "pqgiftshop3"){
			$shope = "pqgiftshop3";
			include("modules/lib/pqgiftshop.php");
		}
	}
}
