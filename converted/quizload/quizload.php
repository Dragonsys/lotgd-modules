<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
Module Name: quizload.php
Category: Village
Worktitle: Quiz Loader
Version: 3.0
Author: DaveS
Date:  February 6, 2006
Based on a concept by DaveS and Kestrel Charm

Description: 
A versatile program to give players a chance to participate in quizzes.
Allows for configurations by Staff to change/update/reset quizzes.  Can use as a base to load
other quiz modules.

*/
function quizload_getmoduleinfo() {
	$info = array(
		"name"=>"Quiz Loader",
		"author"=>"DaveS<br>Converted by Eric Baugh",
		"version"=>"4.1.0",
		"category"=>"Village",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/quizload/quizload.zip",
		"vertxtloc"=>"",
		"settings"=>array(
			"Quiz Load,title",
			"quizloadloc"=>"Where does the Guide Office appear?,string,50|".getsetting("villagename", LOCATION_FIELDS),
			"introperson1"=>"Who is person 1 to operate the office?,text|Phair",
			"sexintro1"=>"What is the sex of person 1?,enum,0,Female,1,Male|1",
			"introperson2"=>"Who is person 2 to operate the office?,text|Lan",
			"quizbookbio"=>"Show list of completed quizzes in Quiz Book under Bio?,bool|1",
			"Quiz Settings,title",
			"gemaward"=>"Gems Awarded,int|1",
			"goldaward"=>"Gold Awarded,int|250",
			"quizname"=>"What is the name of the Quiz?,text|Sequences & Series Quiz",
			"announce1"=>"First line of your description of this quiz,text|Look for patterns to solve this quiz",
			"announce2"=>"Second line of your description of this quiz,text|Some take work and others take thought.",
			"announce3"=>"Third line of your description of this quiz,text|If at first you fail, try again and again",
			"announce4"=>"Fourth line of your description of this quiz,text|Reflect on the sequences you have been taught.",
			"riddlenum"=>"How many riddles will be in this quiz?,range,1,8,1|8",
			"titleyes"=>"Would you like to offer a title for completing this quiz?,bool|1",
			"titleto"=>"What title would you like to use? (no spaces),text|Mathemagician",
			"limitwin"=>"If you wish to limit to a certain number of winners; how many?,int|-1",
			"Set to -1 if you do not want a limit to the number of winners,note",
			"currentwin"=>"How many winners are there so far?,int|0",
			"limitlong"=>"If you wish to autoclose the quiz; how many game days until it closes?,int|-1",
			"Set to -1 if you do not want the quiz to autoclose,note",
			"currentlong"=>"How many days has this quiz been open so far?,int|0",
			"quizhold"=>"Close the quiz?,bool|0",
			"resetquiz"=>"Reload the quiz at the next day?,bool|0",
			"This will reset and open everything at next newday so use it only if you are ready with a new quiz,note",
			"quiznamea"=>"What is the name of the Backup Quiz?,text|Creatures of the Kingdom",
			"announce1a"=>"First line of your description of the backup quiz,text|Danger lurks around every cave",
			"announce2a"=>"Second line of your description of the backup quiz,text|With knowledge and learning you can be brave",
			"announce3a"=>"Third line of your description of the backup quiz,text|And face the great creatures that live in our land",
			"announce4a"=>"Fourth line of your description of the backup quiz,text|If you're stuck do some research to give you a hand.",
			"riddlenuma"=>"How many riddles will be in the Backup quiz?,range,1,8,1|8",
			"titleyesa"=>"Would you like to offer a title for completing the Backup quiz?,bool|1",
			"titletoa"=>"What title would you like to use for the backup quiz? (no spaces),text|Invoker",			
			"Question 1,title",
			"Leave extra lines blank if there is no additional text,note",
			"riddle1a"=>"What is the first line of riddle 1?,text|What comes next in the series:",
			"riddle1b"=>"What is the second line of riddle 1?,text|1,1,2,3,5,8,13...",
			"riddle1c"=>"What is the third line of riddle 1?,text|",
			"riddle1d"=>"What is the fourth line of riddle 1?,text|",
			"riddle1e"=>"What is the fifth line of riddle 1?,text|",
			"answer1"=>"What is the correct answer?,text|21",
			"wrong1a"=>"What is wrong answer 1?,text|22",
			"wrong1b"=>"What is wrong answer 2?,text|18",
			"wrong1c"=>"What is wrong answer 3?,text|14",
			"wrong1d"=>"What is wrong answer 4?,text|28",
			"wrong1e"=>"What is wrong answer 5?,text|8",
			"wrong1f"=>"What is wrong answer 6?,text|29",
			"wrong1g"=>"What is wrong answer 7?,text|9",
			"wrong1h"=>"What is wrong answer 8?,text|15",
			"wrong1i"=>"What is wrong answer 9?,text|16",
			"May have any number of wrong answers,note",
			"reminder1"=>"Where is the answer to this question from?,text|Add previous 2 numbers",
			"quizzer1"=>"Person asking question 1,text|Dr. Fibonacci",
			"sexofq1"=>"What is the sex of Person 1?,enum,0,Female,1,Male|1",
			"Use the next set to prepare the next quiz,note",
			"riddle1aa"=>"Backup first line of riddle 1?,text|What metal should you carry",
			"riddle1bb"=>"Backup second line of riddle 1?,text|If you're seeing a full moon...",
			"riddle1cc"=>"Backup third line of riddle 1?,text|And you're attack by something scary",
			"riddle1dd"=>"Backup fourth line of riddle 1?,text|If you don't want to be dead soon?",
			"riddle1ee"=>"Backup fifth line of riddle 1?,text|",
			"answer11"=>"Backup correct answer?,text|Silver",
			"wrong1aa"=>"Backup wrong answer 1?,text|Gold",
			"wrong1bb"=>"Backup wrong answer 2?,text|Copper",
			"wrong1cc"=>"Backup wrong answer 3?,text|Platinum",
			"wrong1dd"=>"Backup wrong answer 4?,text|Bronze",
			"wrong1ee"=>"Backup wrong answer 5?,text|Mercury",
			"wrong1ff"=>"Backup wrong answer 6?,text|Steel",
			"wrong1gg"=>"Backup wrong answer 7?,text|Aluminum",
			"wrong1hh"=>"Backup wrong answer 8?,text|Tin",
			"wrong1ii"=>"Backup wrong answer 9?,text|Electrum",
			"reminder1a"=>"Where is the answer to this question from?,text|Kill a Werewolf",
			"quizzer11"=>"Backup Person asking question 1,text|Dr. Jeckyll",
			"sexofq11"=>"What is the sex of Backup Person 1?,enum,0,Female,1,Male|0",
			"Question 2,title",
			"Leave extra lines blank if there is no additional text,note",
			"riddle2a"=>"What is the first line of riddle 2?,text|What comes next in the series:",
			"riddle2b"=>"What is the second line of riddle 2?,text|S, S, F, F, T, T, O...",
			"riddle2c"=>"What is the third line of riddle 2?,text|",
			"riddle2d"=>"What is the fourth line of riddle 2?,text|",
			"riddle2e"=>"What is the fifth line of riddle 2?,text|",
			"answer2"=>"What is the correct answer?,text|Z",
			"wrong2a"=>"What is wrong answer 1?,text|H",
			"wrong2b"=>"What is wrong answer 2?,text|T",
			"wrong2c"=>"What is wrong answer 3?,text|O",
			"wrong2d"=>"What is wrong answer 4?,text|S",
			"wrong2e"=>"What is wrong answer 5?,text|F",
			"wrong2f"=>"What is wrong answer 6?,text|E",
			"wrong2g"=>"What is wrong answer 7?,text|N",
			"wrong2h"=>"What is wrong answer 8?,text|A",
			"wrong2i"=>"What is wrong answer 9?,text|B",
			"May have any number of wrong answers,note",
			"reminder2"=>"Where is the answer to this question from?,text|First letter of first 7 numbers backwards to zero",
			"quizzer2"=>"Person asking question 2,text|The Count",
			"Use the next set to prepare the next quiz,note",
			"riddle2aa"=>"Backup first line of riddle 2?,text|Wandering through the swamps at night",
			"riddle2bb"=>"Backup second line of riddle 2?,text|You notice a shimmering floating blue light.",
			"riddle2cc"=>"Backup third line of riddle 2?,text|You run, you hide, yet you live by your flight.",
			"riddle2dd"=>"Backup fourth line of riddle 2?,text|What creature just gave you such a chilling fright?",
			"riddle2ee"=>"Backup fifth line of riddle 2?,text|",
			"answer21"=>"Backup correct answer?,text|Will o' the Wisp",
			"wrong2aa"=>"Backup wrong answer 1?,text|Dryad",
			"wrong2bb"=>"Backup wrong answer 2?,text|Night Hag",
			"wrong2cc"=>"Backup wrong answer 3?,text|Hippogriff",
			"wrong2dd"=>"Backup wrong answer 4?,text|Doppleganger",
			"wrong2ee"=>"Backup wrong answer 5?,text|Couatl",
			"wrong2ff"=>"Backup wrong answer 6?,text|Mindflayer",
			"wrong2gg"=>"Backup wrong answer 7?,text|Fire Elemental",
			"wrong2hh"=>"Backup wrong answer 8?,text|Troglodyte",
			"wrong2ii"=>"Backup wrong answer 9?,text|Lammasu",
			"quizzer21"=>"Backup Person asking question 2,text|Grimmoire",
			"reminder2a"=>"Where is the answer to this question from?,text|Classic Dungeons and Dragons",
			"Question 3,title",
			"Leave extra lines blank if there is no additional text,note",
			"riddle3a"=>"What is the first line of riddle 3?,text|What comes next in the series:",
			"riddle3b"=>"What is the second line of riddle 3?,text|T, W, T, F, S, S...",
			"riddle3c"=>"What is the third line of riddle 3?,text|",
			"riddle3d"=>"What is the fourth line of riddle 3?,text|",
			"riddle3e"=>"What is the fifth line of riddle 3?,text|",
			"answer3"=>"What is the correct answer?,text|M",
			"wrong3a"=>"What is wrong answer 1?,text|T",
			"wrong3b"=>"What is wrong answer 2?,text|W",
			"wrong3c"=>"What is wrong answer 3?,text|F",
			"wrong3d"=>"What is wrong answer 4?,text|S",
			"wrong3e"=>"What is wrong answer 5?,text|A",
			"wrong3f"=>"What is wrong answer 6?,text|E",
			"wrong3g"=>"What is wrong answer 7?,text|I",
			"wrong3h"=>"What is wrong answer 8?,text|O",
			"wrong3i"=>"What is wrong answer 9?,text|U",
			"May have any number of wrong answers,note",
			"reminder3"=>"Where is the answer to this question from?,text|Days of the Week",
			"quizzer3"=>"Person asking question 3,text|Thor",
			"Use the next set to prepare the next quiz,note",
			"riddle3aa"=>"Backup first line of riddle 3?,text|A flash of lightning",
			"riddle3bb"=>"Backup second line of riddle 3?,text|From a dragon colored this...",
			"riddle3cc"=>"Backup third line of riddle 3?,text|Makes the strongest weak",
			"riddle3dd"=>"Backup fourth line of riddle 3?,text|And the most accurate miss.",
			"riddle3ee"=>"Backup fifth line of riddle 3?,text|",
			"answer31"=>"Backup correct answer?,text|Blue",
			"wrong3aa"=>"Backup wrong answer 1?,text|Black",
			"wrong3bb"=>"Backup wrong answer 2?,text|Red",
			"wrong3cc"=>"Backup wrong answer 3?,text|Brass",
			"wrong3dd"=>"Backup wrong answer 4?,text|Bronze",
			"wrong3ee"=>"Backup wrong answer 5?,text|Red",
			"wrong3ff"=>"Backup wrong answer 6?,text|Platinum",
			"wrong3gg"=>"Backup wrong answer 7?,text|Silver",
			"wrong3hh"=>"Backup wrong answer 8?,text|White",
			"wrong3ii"=>"Backup wrong answer 9?,text|Pink",
			"reminder3a"=>"Where is the answer to this question from?,text|Classic Dungeons and Dragons",
			"quizzer31"=>"Backup Person asking question 3,text|Tiamat",
			"Question 4,title",
			"Leave extra lines blank if there is no additional text,note",
			"riddle4a"=>"What is the first line of riddle 4?,text|What comes next in the series:",
			"riddle4b"=>"What is the second line of riddle 4?,text|1, 2, 6, 24, 120...",
			"riddle4c"=>"What is the third line of riddle 4?,text|",
			"riddle4d"=>"What is the fourth line of riddle 4?,text|",
			"riddle4e"=>"What is the fifth line of riddle 4?,text|",
			"answer4"=>"What is the correct answer?,text|720",
			"wrong4a"=>"What is wrong answer 1?,text|480",
			"wrong4b"=>"What is wrong answer 2?,text|0",
			"wrong4c"=>"What is wrong answer 3?,text|440",
			"wrong4d"=>"What is wrong answer 4?,text|1054",
			"wrong4e"=>"What is wrong answer 5?,text|900",
			"wrong4f"=>"What is wrong answer 6?,text|240",
			"wrong4g"=>"What is wrong answer 7?,text|144",
			"wrong4h"=>"What is wrong answer 8?,text|345",
			"wrong4i"=>"What is wrong answer 9?,text|660",
			"reminder4"=>"Where is the answer to this question from?,text|Factorial sequence",
			"May have any number of wrong answers,note",
			"quizzer4"=>"Person asking question 4,text|Jennings",
			"Use the next set to prepare the next quiz,note",
			"riddle4aa"=>"Backup first line of riddle 4?,text|Creature of evil",
			"riddle4bb"=>"Backup second line of riddle 4?,text|Head of Man",
			"riddle4cc"=>"Backup third line of riddle 4?,text|Wings of a Bat",
			"riddle4dd"=>"Backup fourth line of riddle 4?,text|Body of a Lion.",
			"riddle4ee"=>"Backup fifth line of riddle 4?,text|What do you face?",
			"answer41"=>"Backup correct answer?,text|Manticore",
			"wrong4aa"=>"Backup wrong answer 1?,text|Locathah",
			"wrong4bb"=>"Backup wrong answer 2?,text|Medusa",
			"wrong4cc"=>"Backup wrong answer 3?,text|Minotaur",
			"wrong4dd"=>"Backup wrong answer 4?,text|Merman",
			"wrong4ee"=>"Backup wrong answer 5?,text|Djinni",
			"wrong4ff"=>"Backup wrong answer 6?,text|Displacer Beast",
			"wrong4gg"=>"Backup wrong answer 7?,text|Catoblepas",
			"wrong4hh"=>"Backup wrong answer 8?,text|Spectre",
			"wrong4ii"=>"Backup wrong answer 9?,text|Titanothere",
			"reminder4a"=>"Where is the answer to this question from?,text|Classic Dungeons and Dragons",
			"quizzer41"=>"Backup Person asking question 4,text|Ixitxachitl",
			"Question 5,title",
			"Leave extra lines blank if there is no additional text,note",
			"riddle5a"=>"What is the first line of riddle 5?,text|What comes next in the series:",
			"riddle5b"=>"What is the second line of riddle 5?,text|3,1,4,1,5,9...",
			"riddle5c"=>"What is the third line of riddle 5?,text|",
			"riddle5d"=>"What is the fourth line of riddle 5?,text|",
			"riddle5e"=>"What is the fifth line of riddle 5?,text|",
			"answer5"=>"What is the correct answer?,text|2",
			"wrong5a"=>"What is wrong answer 1?,text|1",
			"wrong5b"=>"What is wrong answer 2?,text|3",
			"wrong5c"=>"What is wrong answer 3?,text|4",
			"wrong5d"=>"What is wrong answer 4?,text|5",
			"wrong5e"=>"What is wrong answer 5?,text|6",
			"wrong5f"=>"What is wrong answer 6?,text|7",
			"wrong5g"=>"What is wrong answer 7?,text|8",
			"wrong5h"=>"What is wrong answer 8?,text|9",
			"wrong5i"=>"What is wrong answer 9?,text|0",
			"reminder5"=>"Where is the answer to this question from?,text|Pi",
			"May have any number of wrong answers,note",
			"quizzer5"=>"Person asking question 5,text|Archimedes",
			"Use the next set to prepare the next quiz,note",
			"riddle5aa"=>"Backup first line of riddle 5?,text|Dinosaurs roam and the wise fill with fear",
			"riddle5bb"=>"Backup second line of riddle 5?,text|This one has a bill and snaps it at you.",
			"riddle5cc"=>"Backup third line of riddle 5?,text|A lashing tail if you get too near...",
			"riddle5dd"=>"Backup fourth line of riddle 5?,text|Tell me its name before you are through!",
			"riddle5ee"=>"Backup fifth line of riddle 5?,text|",
			"answer51"=>"Backup correct answer?,text|Anatosaurus",
			"wrong5aa"=>"Backup wrong answer 1?,text|Apatosaurus",
			"wrong5bb"=>"Backup wrong answer 2?,text|Ceratasaurus",
			"wrong5cc"=>"Backup wrong answer 3?,text|Gorgosaurus",
			"wrong5dd"=>"Backup wrong answer 4?,text|Iguanadon",
			"wrong5ee"=>"Backup wrong answer 5?,text|Elasmosaurus",
			"wrong5ff"=>"Backup wrong answer 6?,text|Dinichtys",
			"wrong5gg"=>"Backup wrong answer 7?,text|Paleoscincus",
			"wrong5hh"=>"Backup wrong answer 8?,text|Monoclonius",
			"wrong5ii"=>"Backup wrong answer 9?,text|Pteranodon",
			"reminder5a"=>"Where is the answer to this question from?,text|Dinosaur literature",
			"quizzer51"=>"Backup Person asking question 5,text|Mr. Hammond",
			"Question 6,title",
			"Leave extra lines blank if there is no additional text,note",
			"riddle6a"=>"What is the first line of riddle 6?,text|What comes next in the series:",
			"riddle6b"=>"What is the second line of riddle 6?,text|A, T, G, C, L, V, L, S, S...",
			"riddle6c"=>"What is the third line of riddle 6?,text|",
			"riddle6d"=>"What is the fourth line of riddle 6?,text|",
			"riddle6e"=>"What is the fifth line of riddle 6?,text|",
			"answer6"=>"What is the correct answer?,text|C",
			"wrong6a"=>"What is wrong answer 1?,text|A",
			"wrong6b"=>"What is wrong answer 2?,text|T",
			"wrong6c"=>"What is wrong answer 3?,text|G",
			"wrong6d"=>"What is wrong answer 4?,text|D",
			"wrong6e"=>"What is wrong answer 5?,text|L",
			"wrong6f"=>"What is wrong answer 6?,text|V",
			"wrong6g"=>"What is wrong answer 7?,text|S",
			"wrong6h"=>"What is wrong answer 8?,text|R",
			"wrong6i"=>"What is wrong answer 9?,text|M",
			"May have any number of wrong answers,note",
			"reminder6"=>"Where is the answer to this question from?,text|Signs of the Zodiac",
			"quizzer6"=>"Person asking question 6,text|Dr. Von Strunckel",
			"Use the next set to prepare the next quiz,note",
			"riddle6aa"=>"Backup first line of riddle 6?,text|Beware of Juiblex,",
			"riddle6bb"=>"Backup second line of riddle 6?,text|Orcus can harm.",
			"riddle6cc"=>"Backup third line of riddle 6?,text|Dispater is dangerous,",
			"riddle6dd"=>"Backup fourth line of riddle 6?,text|Asmodeus will charm.",
			"riddle6ee"=>"Backup fifth line of riddle 6?,text|What creatures do you face?",
			"answer61"=>"Backup correct answer?,text|Devils",
			"wrong6aa"=>"Backup wrong answer 1?,text|Dragons",
			"wrong6bb"=>"Backup wrong answer 2?,text|Undead",
			"wrong6cc"=>"Backup wrong answer 3?,text|Clerics",
			"wrong6dd"=>"Backup wrong answer 4?,text|worms",
			"wrong6ee"=>"Backup wrong answer 5?,text|Titans",
			"wrong6ff"=>"Backup wrong answer 6?,text|Angels",
			"wrong6gg"=>"Backup wrong answer 7?,text|Golems",
			"wrong6hh"=>"Backup wrong answer 8?,text|Mermen",
			"wrong6ii"=>"Backup wrong answer 9?,text|Harpies",
			"reminder6a"=>"Where is the answer to this question from?,text|Classic Dungeons and Dragons",
			"quizzer61"=>"Backup Person asking question 6,text|MacNeil",
			"Question 7,title",
			"Leave extra lines blank if there is no additional text,note",
			"riddle7a"=>"What is the first line of riddle 7?,text|What comes next in the series:",
			"riddle7b"=>"What is the second line of riddle 7?,text|67, 71, 73, 79, 83...",
			"riddle7c"=>"What is the third line of riddle 7?,text|",
			"riddle7d"=>"What is the fourth line of riddle 7?,text|",
			"riddle7e"=>"What is the fifth line of riddle 7?,text|",
			"answer7"=>"What is the correct answer?,text|89",
			"wrong7a"=>"What is wrong answer 1?,text|87",
			"wrong7b"=>"What is wrong answer 2?,text|85",
			"wrong7c"=>"What is wrong answer 3?,text|91",
			"wrong7d"=>"What is wrong answer 4?,text|93",
			"wrong7e"=>"What is wrong answer 5?,text|95",
			"wrong7f"=>"What is wrong answer 6?,text|97",
			"wrong7g"=>"What is wrong answer 7?,text|99",
			"wrong7h"=>"What is wrong answer 8?,text|101",
			"wrong7i"=>"What is wrong answer 9?,text|103",
			"May have any number of wrong answers,note",
			"reminder7"=>"Where is the answer to this question from?,text|Prime numbers",
			"quizzer7"=>"Person asking question 7,text|Cray",
			"Use the next set to prepare the next quiz,note",
			"riddle7aa"=>"Backup first line of riddle 7?,text|It will turn you to stone",
			"riddle7bb"=>"Backup second line of riddle 7?,text|If you glance over its way.",
			"riddle7cc"=>"Backup third line of riddle 7?,text|This feathered gazer",
			"riddle7dd"=>"Backup fourth line of riddle 7?,text|Can make an end of your day.",
			"riddle7ee"=>"Backup fifth line of riddle 7?,text|",
			"answer71"=>"Backup correct answer?,text|Cockatrice",
			"wrong7aa"=>"Backup wrong answer 1?,text|Medusa",
			"wrong7bb"=>"Backup wrong answer 2?,text|Basilisk",
			"wrong7cc"=>"Backup wrong answer 3?,text|Pyrolisk",
			"wrong7dd"=>"Backup wrong answer 4?,text|Asphynx",
			"wrong7ee"=>"Backup wrong answer 5?,text|Catoblepas",
			"wrong7ff"=>"Backup wrong answer 6?,text|Couatl",
			"wrong7gg"=>"Backup wrong answer 7?,text|Spectre",
			"wrong7hh"=>"Backup wrong answer 8?,text|Mimic",
			"wrong7ii"=>"Backup wrong answer 9?,text|Leucrotta",
			"reminder7a"=>"Where is the answer to this question from?,text|Classic Dungeons and Dragons",
			"quizzer71"=>"Backup Person asking question 7,text|Perseus",
			"Question 8,title",
			"Leave extra lines blank if there is no additional text,note",
			"riddle8a"=>"What is the first line of riddle 8?,text|What comes next in the series:",
			"riddle8b"=>"What is the second line of riddle 8?,text|1, 4, 27, 256...",
			"riddle8c"=>"What is the third line of riddle 8?,text|",
			"riddle8d"=>"What is the fourth line of riddle 8?,text|",
			"riddle8e"=>"What is the fifth line of riddle 8?,text|",
			"answer8"=>"What is the correct answer?,text|3125",
			"wrong8a"=>"What is wrong answer 1?,text|1024",
			"wrong8b"=>"What is wrong answer 2?,text|512",
			"wrong8c"=>"What is wrong answer 3?,text|625",
			"wrong8d"=>"What is wrong answer 4?,text|7725",
			"wrong8e"=>"What is wrong answer 5?,text|10,555",
			"wrong8f"=>"What is wrong answer 6?,text|4481",
			"wrong8g"=>"What is wrong answer 7?,text|1",
			"wrong8h"=>"What is wrong answer 8?,text|88",
			"wrong8i"=>"What is wrong answer 9?,text|257",
			"May have any number of wrong answers,note",
			"reminder8"=>"Where is the answer to this question from?,text|Number to the power of itself",
			"quizzer8"=>"Person asking question 8,text|Chole",
			"Use the next set to prepare the next quiz,note",
			"riddle8aa"=>"Backup first line of riddle 8?,text|To the sea you must go",
			"riddle8bb"=>"Backup second line of riddle 8?,text|If you wish to speak to this race",
			"riddle8cc"=>"Backup third line of riddle 8?,text|For they live in the water",
			"riddle8dd"=>"Backup fourth line of riddle 8?,text|Take a deep breath to meet face to face.",
			"riddle8ee"=>"Backup fifth line of riddle 8?,text|",
			"answer81"=>"Backup correct answer?,text|Locathah",
			"wrong8aa"=>"Backup wrong answer 1?,text|Halfling",
			"wrong8bb"=>"Backup wrong answer 2?,text|Bugbear",
			"wrong8cc"=>"Backup wrong answer 3?,text|Ki-rin",
			"wrong8dd"=>"Backup wrong answer 4?,text|Xorn",
			"wrong8ee"=>"Backup wrong answer 5?,text|Neo-Otyugh",
			"wrong8ff"=>"Backup wrong answer 6?,text|Lammasu",
			"wrong8gg"=>"Backup wrong answer 7?,text|Homonculous",
			"wrong8hh"=>"Backup wrong answer 8?,text|Gnoll",
			"wrong8ii"=>"Backup wrong answer 9?,text|Ettin",
			"reminder8a"=>"Where is the answer to this question from?,text|Classic Dungeons and Dragons",
			"quizzer81"=>"Backup Person asking question 8,text|Icthion",
		),
		"prefs"=>array(
			"Quiz Load Preferences,title",
			"mainintro"=>"Has the player heard the Main opening Spiel?,bool|0",
			"current"=>"What riddle is the player currently solving?,int|0",
			"solved1"=>"Solved Riddle 1?,bool|0",
			"solved2"=>"Solved Riddle 2?,bool|0",
			"solved3"=>"Solved Riddle 3?,bool|0",
			"solved4"=>"Solved Riddle 4?,bool|0",
			"solved5"=>"Solved Riddle 5?,bool|0",
			"solved6"=>"Solved Riddle 6?,bool|0",
			"solved7"=>"Solved Riddle 7?,bool|0",
			"solved8"=>"Solved Riddle 8?,bool|0",
			"solvedquiz"=>"Has the player solved all riddles in this quiz?,bool|0",
			"triedtoday"=>"Tried Today?,bool|0",
			"titlepending"=>"Has the player won the quiz and not yet answered the title offer?,bool|0",
			"Quiz History,title",
			"quiztotal"=>"How many quizzes has this player solved?,int|0",
			"quizsolv1"=>"1st Quiz solved:,text|0",
			"quizsolv2"=>"2nd Quiz solved:,text|0",
			"quizsolv3"=>"3rd Quiz solved:,text|0",
			"quizsolv4"=>"4th Quiz solved:,text|0",
			"quizsolv5"=>"5th Quiz solved:,text|0",
			"quizsolv6"=>"6th Quiz solved:,text|0",
			"quizsolv7"=>"7th Quiz solved:,text|0",
			"quizsolv8"=>"8th Quiz solved:,text|0",
			"quizsolv9"=>"9th Quiz solved:,text|0",
			"quizsolv10"=>"10th Quiz solved:,text|0",
			"quizsolv11"=>"11th Quiz solved:,text|0",
			"quizsolv12"=>"12th Quiz solved:,text|0",
			"quizsolv13"=>"13th Quiz solved:,text|0",
			"quizsolv14"=>"14th Quiz solved:,text|0",
			"quizsolv15"=>"15th Quiz solved:,text|0",
			"quizsolv16"=>"16th Quiz solved:,text|0",
			"quizsolv17"=>"17th Quiz solved:,text|0",
			"quizsolv18"=>"18th Quiz solved:,text|0",
			"quizsolv19"=>"19th Quiz solved:,text|0",
			"quizsolv20"=>"20th Quiz solved:,text|0",
		),
	);
	return $info;
}

function quizload_install() {
	module_addhook("village");
	module_addhook("newday");
	module_addhook("newday-runonce");
	module_addhook("changesetting");
	module_addhook("bioinfo");
	// The key that orders the answers of a riddle. Only the server knows it, so a page does not give the right one away.
	if ((string)get_module_setting("secret", "quizload") === "") set_module_setting("secret", bin2hex(random_bytes(16)), "quizload");
	module_addhook("scene");
	return true;
}
function quizload_uninstall() {
	return true;
}

/** The prefs a quiz reset clears for every player. */
function quizload_resetprefs(): array {
	return array("solvedquiz", "triedtoday", "titlepending", "solved1", "solved2", "solved3", "solved4", "solved5", "solved6", "solved7", "solved8");
}

function quizload_dohook($hookname,$args) {
	global $session;
	switch($hookname) {
		case "scene":
			// Not on its 'quizbook' page: it happens in another place and keeps that place's scene.
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'quizload' && ($_GET['op'] ?? '') !== 'quizbook') {
				$args['file'] = 'assets/quizload/scene.webp';
				$args['alt'] = translate_inline("Village: Quiz Loader");
			}
			break;
		case "changesetting":
			if (($args['setting'] ?? '') == "villagename") {
				if (($args['old'] ?? '') == get_module_setting("quizloadloc", "quizload")) set_module_setting("quizloadloc", $args['new'] ?? '', "quizload");
			}
		break;
		case "village":
			if ($session['user']['location'] == get_module_setting("quizloadloc", "quizload") && get_module_setting("quizhold", "quizload")==0){
				tlschema($args["schemas"]["marketnav"] ?? 'village');
				addnav($args["marketnav"] ?? 'Market Street');
				tlschema();
				addnav("Quiz HQ","runmodule.php?module=quizload&op=quizload");
			}
		break;
		case "bioinfo":
			// 1.1.2 read $session[user][acctid] and $args[acctid] as bare words, which stops the page on PHP 8.
			$acctid = (int)($args['acctid'] ?? 0);
			if ($acctid > 0 && get_module_setting("quizbookbio", "quizload")==1 && (int)get_module_pref("quiztotal","quizload",$acctid)>=1) {
				addnav("Quiz Book","runmodule.php?module=quizload&op=quizbook&user=".$acctid);
			}
		break;
		case "newday-runonce":
			set_module_setting("currentlong", (int)get_module_setting("currentlong", "quizload") + 1, "quizload");
			if (get_module_setting("resetquiz", "quizload")==1){
				$names = quizload_resetprefs();
				db_query("UPDATE ".db_prefix("module_userprefs")." SET value=0 WHERE value<>'0' AND modulename=? AND setting IN (".implode(",", array_fill(0, count($names), "?")).")",
					true, array_merge(array("quizload"), $names));
				set_module_setting("resetquiz",0,"quizload");
				set_module_setting("quizhold",0,"quizload");
				set_module_setting("currentlong",0,"quizload");
				set_module_setting("currentwin",0,"quizload");
			}
		break;
		case "newday":
			set_module_pref("triedtoday",0,"quizload");
		break;
	}
	return $args;
}

/** The key behind the order of the answers (made at install; made here if it has gone). */
function quizload_secret(): string {
	$secret = (string)get_module_setting("secret", "quizload");
	if ($secret === "") {
		$secret = bin2hex(random_bytes(16));
		set_module_setting("secret", $secret, "quizload");
	}
	return $secret;
}

/** Whether the main quiz is open to this player: not won, not closed, not out of winners or days. */
function quizload_open(): bool {
	$limitwin = (int)get_module_setting("limitwin", "quizload");
	$currentwin = (int)get_module_setting("currentwin", "quizload");
	$limitlong = (int)get_module_setting("limitlong", "quizload");
	$currentlong = (int)get_module_setting("currentlong", "quizload");
	return !(int)get_module_pref("solvedquiz", "quizload") && ($limitwin > $currentwin || $limitwin == -1)
		&& ($limitlong > $currentlong || $limitlong == -1) && !(int)get_module_setting("quizhold", "quizload");
}

/** The riddle's answers: the right one first, then every wrong one that has text. */
function quizload_answers(int $riddle): array {
	$answers = array((string)get_module_setting("answer".$riddle, "quizload"));
	foreach (array("a", "b", "c", "d", "e", "f", "g", "h", "i") as $letter) {
		$wrong = (string)get_module_setting("wrong".$riddle.$letter, "quizload");
		if (trim($wrong) !== "") $answers[] = $wrong;
	}
	return $answers;
}

/**
 * The order the riddle's answers are shown in: a shuffle of 0..count-1 (0 is the right answer) fixed by the player, the
 * riddle, the page's random number and the server's key. 1.1.2 sent every right answer to the same address, so any
 * player could read which button was right from its link.
 */
function quizload_order(int $acctid, int $riddle, string $nonce, int $count): array {
	$order = range(0, $count - 1);
	$stream = "";
	for ($i = 0; strlen($stream) < 4 * $count; $i++) $stream .= hash_hmac("sha256", $acctid."|".$riddle."|".$nonce."|".$i, quizload_secret(), true);
	$at = 0;
	for ($i = $count - 1; $i > 0; $i--) {
		$j = unpack("N", substr($stream, $at, 4))[1] % ($i + 1);
		$at += 4;
		$tmp = $order[$i]; $order[$i] = $order[$j]; $order[$j] = $tmp;
	}
	return $order;
}

function quizload_solved(int $riddlenum): int {
	$n = 0;
	for ($i = 1; $i <= min(8, $riddlenum); $i++) if ((int)get_module_pref("solved".$i, "quizload")) $n++;
	return $n;
}

function quizload_context(string $what): string {
	global $session;
	return (string)$session['user']['acctid'].":".$what;
}

/** The rewards of a solved quiz, given inside the player's mutation. Returns [gems, gold] given. */
function quizload_reward(): array {
	global $session;
	$gems = max(0, (int)get_module_setting("gemaward", "quizload"));
	$gold = max(0, (int)get_module_setting("goldaward", "quizload"));
	$quizname = (string)get_module_setting("quizname", "quizload");
	if ($gems > 0 && $gold > 0) debuglog("gained $gems gems and $gold gold by completing the Quiz.");
	elseif ($gold > 0) debuglog("gained $gold gold by completing the Quiz.");
	elseif ($gems > 0) debuglog("gained $gems gems by completing the Quiz.");
	else debuglog("completed The Quiz but no award was offered.");
	set_module_pref("solvedquiz", 1, "quizload");
	set_module_setting("currentwin", (int)get_module_setting("currentwin", "quizload") + 1, "quizload");
	$total = (int)get_module_pref("quiztotal", "quizload") + 1;
	set_module_pref("quiztotal", $total, "quizload");
	set_module_pref("quizsolv".((($total - 1) % 20) + 1), $quizname, "quizload");
	set_module_pref("titlepending", (int)get_module_setting("titleyes", "quizload") == 1 ? 1 : 0, "quizload");
	addnews("%s `7has solved the `@%s `7and won a prize!!!", $session['user']['name'], $quizname);
	if ($gems > 0) $session['user']['gems'] = (int)$session['user']['gems'] + $gems;
	if ($gold > 0) $session['user']['gold'] = (int)$session['user']['gold'] + $gold;
	return array($gems, $gold);
}

/** Locks the module's rows the quiz changes, and drops what was cached of them. */
function quizload_lock(): void {
	global $session;
	$uid = (int)$session['user']['acctid'];
	db_query("SELECT setting FROM ".db_prefix("module_userprefs")." WHERE userid=? AND modulename=? FOR UPDATE", true, array($uid, "quizload"));
	db_query("SELECT setting FROM ".db_prefix("module_settings")." WHERE modulename=? FOR UPDATE", true, array("quizload"));
	unset($GLOBALS['module_prefs'][$uid]['quizload'], $GLOBALS['module_settings']['quizload']);
}

function quizload_run(){
	global $session;
	require_once("lib/http.php");
	require_once("lib/villagenav.php");
	require_once("lib/titles.php");
	require_once("lib/names.php");
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$op = (string)httpget('op');
	$acctid = (int)$session['user']['acctid'];
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$hq = "runmodule.php?module=quizload&op=quizload";
	// 1.1.2 did all of this on GET links. The answers and the title choice are POSTs with a one-use token.
	if (in_array($op, array("answer", "titleyes", "titleno"), true) && !$post) $op = "quizload";
	if ($op === "" || !preg_match('/\A(quizload|quizgo|quizbook|pleaseread|answer|titleyes|titleno|riddle[1-8])\z/', $op)) $op = "quizload";

	$result = null;
	if ($op == "answer") {
		$refusal = "You did not give an answer. Nothing was changed.";
		// The daily try restarts at the new day: a form from before the rollover is not honoured after it.
		if (resurrection_day_rolled_over()) {
			resurrection_require_post();
			resurrection_refuse_page(409, $refusal, "Quiz Headquarters", $refusal, array("Return to Quiz HQ", $hq));
		}
		$riddle = (int)($_POST['r'] ?? 0);
		$nonce = (string)($_POST['nonce'] ?? '');
		if ($riddle < 1 || $riddle > 8 || preg_match('/\A[0-9a-f]{16}\z/', $nonce) !== 1) {
			resurrection_require_post();
			resurrection_refuse_page(400, $refusal, "Quiz Headquarters", $refusal, array("Return to Quiz HQ", $hq));
		}
		resurrection_consume_action("quizload-answer", quizload_context("answer:".$riddle.":".$nonce));
		$pick = (int)($_POST['pick'] ?? 0);
		try {
			$result = resurrection_player_mutation(function () use ($acctid, $riddle, $nonce, $pick) {
				global $session;
				quizload_lock();
				// The checks the quiz pages made, made again now: the quiz is open, the riddle is one of its riddles and not
				// solved, and the player has not tried today.
				$riddlenum = max(1, min(8, (int)get_module_setting("riddlenum", "quizload")));
				if (!quizload_open() || $riddle > $riddlenum) throw new DomainException('Closed.');
				if ((int)get_module_pref("solved".$riddle, "quizload")) throw new DomainException('Solved.');
				if ((int)get_module_pref("triedtoday", "quizload")) throw new DomainException('Tried.');
				$answers = quizload_answers($riddle);
				if ($pick < 1 || $pick > count($answers)) throw new DomainException('No such answer.');
				$right = (quizload_order($acctid, $riddle, $nonce, count($answers))[$pick - 1] === 0);
				set_module_pref("triedtoday", 1, "quizload");
				// The opening speech is heard by now.
				set_module_pref("mainintro", 1, "quizload");
				if (!$right) return array("wrong");
				set_module_pref("solved".$riddle, 1, "quizload");
				if (quizload_solved($riddlenum) >= $riddlenum) return array("quiz", quizload_reward());
				return array("right");
			});
		} catch (DomainException $error) {
			resurrection_refuse_page(409, $refusal, "Quiz Headquarters", $refusal, array("Return to Quiz HQ", $hq));
		}
	} elseif ($op == "titleyes" || $op == "titleno") {
		$refusal = "You did not answer the title offer. Nothing was changed.";
		resurrection_consume_action("quizload-".$op, quizload_context($op));
		$titleto = (string)get_module_setting("titleto", "quizload");
		try {
			$result = resurrection_player_mutation(function () use ($op, $titleto) {
				global $session;
				quizload_lock();
				if (!(int)get_module_pref("titlepending", "quizload")) throw new DomainException('Nothing pending.');
				set_module_pref("titlepending", 0, "quizload");
				if ($op == "titleno") return array("kept");
				$newname = change_player_title($titleto);
				if (!resurrection_name_fits($newname, $titleto)) return array("toolong");
				$session['user']['title'] = $titleto;
				$session['user']['name'] = $newname;
				return array("titled");
			});
		} catch (DomainException $error) {
			resurrection_refuse_page(409, $refusal, "Quiz Headquarters", $refusal, array("Return to Quiz HQ", $hq));
		}
	} else {
		// The quiz's front step begins a new day when one is due, so the answer form is never one the rollover refuses.
		resurrection_checkday_on_rollover();
	}

	page_header("Quiz Headquarters");
	$quizname = (string)get_module_setting("quizname", "quizload");
	$quizzer1 = (string)get_module_setting("quizzer1", "quizload");
	$riddlenum = max(1, min(8, (int)get_module_setting("riddlenum", "quizload")));
	$titleto = (string)get_module_setting("titleto", "quizload");
	villagenav();
	if ($op != "quizload") addnav("Return to Quiz HQ", $hq);

	if ($op == "quizbook") {
		$userid = (int)httpget('user');
		output("`b`c`n`^Total Number of Completed Quizzes:`n");
		$quiztotal = 0;
		if (get_module_setting("quizbookbio", "quizload") == 1 && $userid > 0) $quiztotal = (int)get_module_pref("quiztotal", "quizload", $userid);
		output("`#%s`n", $quiztotal);
		output("`n`@List of");
		if ($quiztotal > 20) {
			output("Top 20");
			$quiztotal = 20;
		}
		output("Completed Quizzes:`b`c");
		for ($i = 1; $i <= $quiztotal; $i++) {
			output("`b`c`%-%s-`b`c", (string)get_module_pref("quizsolv".$i, "quizload", $userid));
		}
		addnav("Return whence you came", "bio.php?char=".$userid);
	} elseif ($result !== null && $op == "answer") {
		if ($result[0] == "wrong") {
			output("`c`b`^Wrong Answer!`#`c`b`n");
			$jokes = array(
				"Good heavens, did you really think that was the answer?!? No more ale for you!",
				"What? You're kidding right? Maybe you should try again, next time with your eyes open.",
				"Come on now! An imp could do better than that! Really, they have!",
				"I'm sure that was just a silly accident right? That wasn't really your guess, was it?",
				"Don't worry, lots of people make mistakes...  usually not that bad though... but hey, now you're the best at something!",
				"It's obvious that you aren't giving this your best shot.",
				"Bummer...that answer sucketh. Don't you know anything?",
				"Hello? Are we awake? That is so wrong!  Why not try laying off those funny mushrooms!",
				"Apparently someone hasn't had their daily supply of chocolate.  That answer was so very wrong!");
			output_notl("%s", translate_inline($jokes[e_rand(1, 9) - 1]));
			output("`n`nTry again tomorrow!");
		} elseif ($result[0] == "right") {
			output("`c`b`^Right Answer!`c`b`n");
			output("`#Congratulations! You did it, you've answered that riddle correctly!`n`n");
			output("See you tomorrow for another riddle!");
		} else {
			list($gems, $gold) = $result[1];
			output("`c`b`^%s Solved!`c`b`n`n", $quizname);
			output("Excellent! You have answered all the riddles for this quiz correctly.`n`n");
			output("`@%s`7 smiles at you. `#'Congratulations!", $quizzer1);
			output("You've solved the %s.'`n`n", $quizname);
			quizload_award_text($gems, $gold, $quizzer1, $quizname);
			output("`n`n`c`b`^Congratulations!`c`b`n`n");
			if ((int)get_module_pref("titlepending", "quizload")) quizload_title_offer();
		}
	} elseif ($result !== null) {
		output("`c`b`^Riddle Quiz Solved!`c`b`n`n");
		if ($result[0] == "titled") output("`@%s`7 presents you with your new title. `#'Enjoy it!'", $quizzer1);
		elseif ($result[0] == "toolong") output("`@%s`7 frowns at the scroll. `#'The title %s will not fit beside your name, I am afraid.'", $quizzer1, $titleto);
		else output("`7You decide to keep your old title and `@%s`7 nods.", $quizzer1);
	} elseif ($op == "quizload") {
		$introp1 = (string)get_module_setting("introperson1", "quizload");
		$sexofi1 = (get_module_setting("sexintro1", "quizload") == 0) ? "she" : "he";
		$introp2 = (string)get_module_setting("introperson2", "quizload");
		output("`c`b`^Quiz Headquarters`b`c`n");
		if (get_module_pref("mainintro", "quizload") == 1) {
			output("`@%s `7reminds you of the `^General Quiz`7 rules:`n`n",$introp1);
			quizload_rules();
			output("`%%s`7 appears next to `@%s`7  and looks at you with anticipation.",$introp2,$introp1);
		}else{
			output("`7You enter a small office and see `@%s`7 and `%%s`7 engrossed in a very intense thumb wrestling match.",$introp1,$introp2);
			output("You give a subtle cough trying to get their attention.");
			output("`@%s`7, being distracted, is quickly pinned by `%%s`7.",$introp1,$introp2);
			output("With a grumble, %s looks up at you, then back at `%%s`7.`n`n",$sexofi1,$introp2);
			output("You hear `@%s`7 mumble `#'%s, isn't it your turn?'`n`n",$introp1,$introp2);
			output("`%%s`7 laughs and pushes `@%s`7  to the door to greet you, whispering `#'You know it's your turn. I did it last time!'`n`n",$introp2,$introp1);
			output("`@%s`7 stands up, walks to stand before you, and pulls out a very formal looking scroll.`n`n",$introp1);
			output("`#'Welcome to the Guides of the Realm Quiz Office.");
			output("Our goal is to offer a variety of different quizzes for you to	enjoy.'`n`n");
			output("'Please feel free to come back periodically to see if new quizzes are available.");
			output("Quiz topics can range from topics related to the kingdom to history-based to math problems.'`n`n");
			output("`7Here are the rules:`n");
			quizload_rules();
			output("`%%s`7 appears next to `@%s`7  and looks at you with anticipation.",$introp2,$introp1);
		}
		output("`#'Which Quiz would you like to play?'`n`n");
		if ((int)get_module_pref("titlepending", "quizload")) quizload_title_offer();
		addnav("Available Quizzes");
		if (quizload_open()) addnav(array("%s`0",$quizname),"runmodule.php?module=quizload&op=quizgo");
		modulehook("quiznav-quizload");
		addnav("If No Quizzes Available Please Read");
		addnav("Notice","runmodule.php?module=quizload&op=pleaseread");
	} elseif ($op == "pleaseread") {
		output("`c`b`^Quiz Headquarters`b`c`n");
		output("`@Just a reminder:  `^If there are no quizzes available, please return frequently to check for new ones!");
	} elseif (!quizload_open()) {
		output("`c`b`^Quiz Headquarters`b`c`n");
		output("`#'I'm sorry, but that quiz is not open to you right now.'");
	} elseif ($op == "quizgo") {
		$limitwin = (int)get_module_setting("limitwin", "quizload");
		$currentwin = (int)get_module_setting("currentwin", "quizload");
		$limitlong = (int)get_module_setting("limitlong", "quizload");
		$currentlong = (int)get_module_setting("currentlong", "quizload");
		output("`c`b`^Quiz Headquarters`b`c`n");
		output("`#`c%s`c",get_module_setting("announce1", "quizload"));
		output("`c%s`c",get_module_setting("announce2", "quizload"));
		output("`c%s`c",get_module_setting("announce3", "quizload"));
		output("`c%s`c`0`n",get_module_setting("announce4", "quizload"));
		if ($limitwin>-1 || $limitlong>-1)output("`c`b`^Additional Rules:`b`c`n");
		if ($limitwin>-1) output("`c`7This quiz will be limited to `\$%s winners`7.`c",$limitwin);
		if ($currentwin==0) output("`c`7Nobody has completed this quiz yet.`c`n");
		if ($currentwin==1) output("`c`7Only `@one person`7 has successfully completed this quiz so far.`c`n");
		if ($currentwin>1) output("`c`@%s players`7 have successfully completed the quiz.`c`n",$currentwin);
		if ($limitlong>-1) output("`cThis quiz will be open for `\$%s days`7.`c",$limitlong);
		if ($currentlong==0) output("`c`7The quiz just started `@today`7.`c`n");
		// 1.1.2 tested a misspelled variable here, so this line never showed.
		if ($currentlong==1) output("`c`7The quiz just started `@yesterday`7.`c`n");
		if ($currentlong>1) output("`c`@%s days`7 have passed since the start of this quiz.`c`n",$currentlong);
		if (get_module_pref("triedtoday", "quizload")==1) {
			output("`^`c`bRiddle Attempted Today Already!`c`b`n");
			output("`#'I'm so sorry, but you're only allowed to attempt one riddle a day.");
			output("I'll see you tomorrow, okay?'`n`n");
			output("`7You hustle away, trying not to let the door hit you on your way out.");
		}else{
			if ($riddlenum==1) output("`7`cThere is only `@One Riddle`7 in this quiz.`c`n`n");
			if ($riddlenum>1) output("`7`cThere are `@%s riddles`7 in this quiz.`c`n`n",$riddlenum);
			output("`c`b`^Your Progress So Far`b`n`n");
			addnav("Riddles");
			if (quizload_solved($riddlenum)==0) output("You haven't solved any riddles yet!");
			for ($i = 1; $i <= $riddlenum; $i++) {
				if (!(int)get_module_pref("solved".$i, "quizload")) addnav($i."?Riddle ".$i,"runmodule.php?module=quizload&op=riddle".$i);
				else output("You've solved Riddle #%s`n`n", $i);
			}
			output("`c");
		}
	} else {
		// A riddle: its text, and one form whose buttons are the answers.
		$riddle = (int)substr($op, 6);
		if ($riddle > $riddlenum || (int)get_module_pref("solved".$riddle, "quizload") || (int)get_module_pref("triedtoday", "quizload")) {
			output("`c`b`^Quiz Headquarters`b`c`n");
			output("`#'I'm so sorry, but you can't answer that riddle now.  You're only allowed to attempt one riddle a day.'");
		} else {
			output("`c`b`^Riddle #%s`b`c`n", $riddle);
			output("`@%s `7asks you the following riddle:`n`n", get_module_setting("quizzer".$riddle, "quizload"));
			foreach (array("a", "b", "c", "d", "e") as $k => $letter) {
				$line = (string)get_module_setting("riddle".$riddle.$letter, "quizload");
				if ($line === "") continue;
				output_notl(($k == 0 ? "`Q" : "")."%s`n", $line);
			}
			$answers = quizload_answers($riddle);
			$nonce = bin2hex(random_bytes(8));
			$order = quizload_order($acctid, $riddle, $nonce, count($answers));
			output("`n");
			rawoutput(resurrection_content_form("runmodule.php?module=quizload&op=answer", "quizload-answer", quizload_context("answer:".$riddle.":".$nonce))
				. "<input type='hidden' name='r' value='".$riddle."'><input type='hidden' name='nonce' value='".$nonce."'>");
			foreach ($order as $position => $index) {
				rawoutput("<p><button name='pick' value='".($position + 1)."' class='".resurrection_button_class()."'>"
					. htmlspecialchars(full_sanitize($answers[$index]), ENT_QUOTES, 'UTF-8') . "</button></p>");
			}
			rawoutput("</form>");
		}
	}
	page_footer();
}

/** The numbered rules of the Quiz HQ (the same list is read out on the first visit and on later ones). */
function quizload_rules(): void {
	output("`@1. Each quiz may have between 1 and 8 questions.`n");
	output("2. Once you've answered all the questions for the quiz you receive an award.`n");
	output("3. There is no cost for playing and there is no penalty for wrong answers.  Have fun!`n");
	output("4. Quizzes may end without notice.  Try to complete your quiz as quickly as possible!`n");
	output("5. Some quizzes have additional rules or restrictions.`n");
	output("6. You may only answer one riddle in each quiz per day.`n");
	output("7. If you don't see any quizzes available, please come back frequently to see if any new ones become available.`n`n");
}

/** What the quiz paid (the text 1.1.2 printed in quizload_correct()). */
function quizload_award_text(int $gems, int $gold, string $quizzer1, string $quizname): void {
	output("`7With a happy smirk you accept your reward from `@%s`7 and count your bounty.`n`n",$quizzer1);
	if ($gems>0 && $gold>0){
		output("You gain");
		if ($gems==1) output("`%one gem");
		else output("`%%s gems",$gems);
		if ($gold==1) output("`7and `^one stinky little gold piece");
		else output("`7and `^%s gold",$gold);
		output("`7for completing the `#%s`7.",$quizname);
	}
	if ($gems<=0 && $gold>0){
		output("You gain");
		if ($gold==1) output("`^one stinky little gold piece");
		else output("`^%s gold",$gold);
		output("`7for completing the `#%s`7.",$quizname);
	}
	if ($gems>0 && $gold<=0){
		output("You gain");
		if ($gems==1) output("`%one gem");
		else output("`%%s gems",$gems);
		output("`7for completing the `#%s`7.",$quizname);
	}
	if ($gems<=0 && $gold<=0){
		output("Hey wait! The bag is empty.  It appears that the Quiz Coffers are a bit low on funds.  Perhaps the next quiz will offer a better award.");
	}
}

/** The offer of the quiz's title, as two buttons (1.1.2 made it two links, and lost the whole award if the player left instead). */
function quizload_title_offer(): void {
	$titleto = (string)get_module_setting("titleto", "quizload");
	output("Your other award is the option of changing your title to '%s'.  Would you like that?`n`n",$titleto);
	rawoutput("<p>".resurrection_content_form("runmodule.php?module=quizload&op=titleyes", "quizload-titleyes", quizload_context("titleyes"))
		. "<button class='".resurrection_button_class(true)."'>"
		. htmlspecialchars(full_sanitize(sprintf_translate("Yes, Make Me %s", $titleto)), ENT_QUOTES, 'UTF-8') . "</button></form></p>");
	rawoutput("<p>".resurrection_content_form("runmodule.php?module=quizload&op=titleno", "quizload-titleno", quizload_context("titleno"))
		. "<button class='".resurrection_button_class(false)."'>"
		. htmlspecialchars(translate_inline("No, Leave My Title Alone"), ENT_QUOTES, 'UTF-8') . "</button></form></p>");
}
