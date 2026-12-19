<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
//Formula for exp level: cubed route of exp (example: cubed route of 125 is 5)
//formula for exp gain: required level times 2 (example: if requred level is 5, then 10 exp is awarded)
function gpwoodcutting_getmoduleinfo(){
$info = array(
"name"=>"GP Profession Module -- Woodcutting",
"version"=>"1.0.1",
"author"=>"Derek<br>Converted by Eric Baugh",
"category"=>"Profession",
"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gpwoodcutting/gpwoodcutting.zip",
"settings"=>array(

"General,title",
"useturns"=>"Should the player's profession use separate turns rather than deduct forest fights'?,bool|1",
"numberdaily"=>"How many times a day (in game time) can a user gather raw materials?,int|10",
"enterlevel"=>"Min level needed to enter the place where you gather raw materials?,int|2",
"maxlevel"=>"Max level allowed to enter the place where you gather raw materials?,int|14",
"maxmessage"=>"Not allowed max level message,text|Don't you think it's time to kill the dragon?",
"queryinvillage"=>"Does the place where the player can gather items appear in the village? (if not then it will appear in the forest),bool|0",
"queryallvillage"=>"If yes then does the place where the player can gather items appear in every village?,bool|1",
"queryloc"=>"If no then where does the place where the player can gather items appear?,string,25|".getsetting("villagename", LOCATION_FIELDS),
"guildallvillage"=>"Does the place where the player can produce items appear in every village?,bool|1",
"guildloc"=>"If no then where does the place where the player can produce items appear?,string,25|".getsetting("villagename", LOCATION_FIELDS),
"hoflist"=>"How many players should be shown in the HoF?,int|25",
"dklevel"=>"Does the player's profession level reset after a DK?,bool|0",
"needed"=>"Should the player see what items are needed if he/she cannot make an item?,bool|1",

"Basic Profession Settings,title",
"skillname"=>"What kind of skill is this?(ex. Mining and Smithing),text|Woodcutting and Fletching",
"gathername"=>"What is the name of the place where you gather raw materials?(ex. The Query),text|The Lumberyard",
"metalname"=>"What is the player going to gather?(ex. Ores),text|Tree Trunks",
"barname"=>"What is the player going to refine?(ex. Bars),text|Logs",
"guildname"=>"What is the name of the place in the village where the player can produce items?(ex. Mining and Smithing Guild),text|Woodcutting and Fletching Guild",
"minename"=>"What is the process of gatering raw materials called? (ex. Mine),text|Chop",
"raw2bar"=>"What is the process of refining the raw materials called? (ex. Smelt),text|Saw",
"bar2item"=>"What is the process of create the finished item called? (ex. Smith),text|Fletch",
"namelvl"=>"At what level should the player be able to name his/her items? (use 0 for never),int|80",


"Shop Settings,title",
"armor1stock"=>"How many of the First Armor Item does the shop have?,int|0",
"armor2stock"=>"How many of the Seccond Armor Item does the shop have?,int|0",
"armor3stock"=>"How many of the Third Armor Item does the shop have?,int|0",
"armor4stock"=>"How many of the Fourth Armor Item does the shop have?,int|0",
"armor5stock"=>"How many of the Fith Armor Item does the shop have?,int|0",
"armor6stock"=>"How many of the Sixth Armor Item does the shop have?,int|0",
"armor7stock"=>"How many of the Seventh Armor Item does the shop have?,int|0",
"armor8stock"=>"How many of the Eighth Armor Item does the shop have?,int|0",
"armor9stock"=>"How many of the Nineth Armor Item does the shop have?,int|0",
"armor10stock"=>"How many of the Tenth Armor Item does the shop have?,int|0",
"armor11stock"=>"How many of the Eleventh Armor Item does the shop have?,int|0",
"armor12stock"=>"How many of the Twelth Armor Item does the shop have?,int|0",
"armor13stock"=>"How many of the Thirteenth Armor Item does the shop have?,int|0",
"armor14stock"=>"How many of the Fourteenth Armor Item does the shop have?,int|0",
"armor15stock"=>"How many of the Fifteenth Armor Item does the shop have?,int|0",
"weapon1stock"=>"How many of the First Weapon Item does the shop have?,int|0",
"weapon2stock"=>"How many of the Seccond Weapon Item does the shop have?,int|0",
"weapon3stock"=>"How many of the Third Weapon Item does the shop have?,int|0",
"weapon4stock"=>"How many of the Fourth Weapon Item does the shop have?,int|0",
"weapon5stock"=>"How many of the Fith Weapon Item does the shop have?,int|0",
"weapon6stock"=>"How many of the Sixth Weapon Item does the shop have?,int|0",
"weapon7stock"=>"How many of the Seventh Weapon Item does the shop have?,int|0",
"weapon8stock"=>"How many of the Eighth Weapon Item does the shop have?,int|0",
"weapon9stock"=>"How many of the Nineth Weapon Item does the shop have?,int|0",
"weapon10stock"=>"How many of the Tenth Weapon Item does the shop have?,int|0",
"weapon11stock"=>"How many of the Eleventh Weapon Item does the shop have?,int|0",
"weapon12stock"=>"How many of the Twelth Weapon Item does the shop have?,int|0",
"weapon13stock"=>"How many of the Thirteenth Weapon Item does the shop have?,int|0",
"weapon14stock"=>"How many of the Fourteenth Weapon Item does the shop have?,int|0",
"weapon15stock"=>"How many of the Fifteenth Weapon Item does the shop have?,int|0",

"Gaterable Materials,title",
"Leave a name blank to hide an item,note",
"At least one gatherable substance should have a level requirement of 1,note",
"metal1"=>"Name of the first raw material,text|Tree Trunk",
"metal1lvl"=>"What level (in this profession) should the first metal require?,int|1",
"metal2"=>"Name of the seccond raw material,text|Oak Tree Trunk",
"metal2lvl"=>"What level (in this profession) should the seccond metal require?,int|15",
"metal3"=>"Name of the third raw material,text|Willow Tree Trunk",
"metal3lvl"=>"What level (in this profession) should the third metal require?,int|30",
"metal4"=>"Name of the fourth raw material,text|Maple Tree Trunk",
"metal4lvl"=>"What level (in this profession) should the fourth metal require?,int|45",
"metal5"=>"Name of the fifth raw material,text|Yew Tree Trunk",
"metal5lvl"=>"What level (in this profession) should the fifth metal require?,int|60",
"metal6"=>"Name of the sixth raw material,text|",
"metal6lvl"=>"What level (in this profession) should the sixth metal require?,int|1",
"metal7"=>"Name of the seventh raw material,text|",
"metal7lvl"=>"What level (in this profession) should the seventh metal require?,int|1",
"metal8"=>"Name of the eighth raw material,text|",
"metal8lvl"=>"What level (in this profession) should the eighth metal require?,int|1",
"metal9"=>"Name of the ninth raw material,text|",
"metal9lvl"=>"What level (in this profession) should the ninth metal require?,int|1",
"metal10"=>"Name of the tenth raw material,text|",
"metal10lvl"=>"What level (in this profession) should the tenth metal require?,int|1",

"First Refinable Item,title",
"Leave the name blank to hide this item,note",
"bar1"=>"Name of the first refined item,text|Log",
"bar1lvl"=>"What level (in this profession) should the First refined item require?,int|1",
"bar1metal1"=>"What should the first ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|1",
"bar1ammount1"=>"How many of the first ingredient do we need?,int|1",
"bar1metal2"=>"What should the seccond ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|1",
"bar1ammount2"=>"How many of the seccond ingredient do we need?,int|0",
"bar1metal3"=>"What should the third ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|1",
"bar1ammount3"=>"How many of the third ingredient do we need?,int|0",

"Seccond Refinable Item,title",
"Leave the name blank to hide this item,note",
"bar2"=>"Name of the Seccond refined item,text|Oak Log",
"bar2lvl"=>"What level (in this profession) should the Seccond refined item require?,int|15",
"bar2metal1"=>"What should the first ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|2",
"bar2ammount1"=>"How many of the first ingredient do we need?,int|1",
"bar2metal2"=>"What should the seccond ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|1",
"bar2ammount2"=>"How many of the seccond ingredient do we need?,int|0",
"bar2metal3"=>"What should the third ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|1",
"bar2ammount3"=>"How many of the third ingredient do we need?,int|0",

"Third Refinable Item,title",
"Leave the name blank to hide this item,note",
"bar3"=>"Name of the Third refined item,text|Willow Log",
"bar3lvl"=>"What level (in this profession) should the Third refined item require?,int|30",
"bar3metal1"=>"What should the first ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|3",
"bar3ammount1"=>"How many of the first ingredient do we need?,int|1",
"bar3metal2"=>"What should the seccond ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|1",
"bar3ammount2"=>"How many of the seccond ingredient do we need?,int|0",
"bar3metal3"=>"What should the third ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|1",
"bar3ammount3"=>"How many of the third ingredient do we need?,int|0",

"Fourth Refinable Item,title",
"Leave the name blank to hide this item,note",
"bar4"=>"Name of the Fourth refined item,text|Maple Log",
"bar4lvl"=>"What level (in this profession) should the Fourth refined item require?,int|45",
"bar4metal1"=>"What should the first ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|4",
"bar4ammount1"=>"How many of the first ingredient do we need?,int|1",
"bar4metal2"=>"What should the seccond ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|1",
"bar4ammount2"=>"How many of the seccond ingredient do we need?,int|0",
"bar4metal3"=>"What should the third ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|1",
"bar4ammount3"=>"How many of the third ingredient do we need?,int|0",

"Fifth Refinable Item,title",
"Leave the name blank to hide this item,note",
"bar5"=>"Name of the Fifth refined item,text|Yew Log",
"bar5lvl"=>"What level (in this profession) should the Fifth refined item require?,int|60",
"bar5metal1"=>"What should the first ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|5",
"bar5ammount1"=>"How many of the first ingredient do we need?,int|1",
"bar5metal2"=>"What should the seccond ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|1",
"bar5ammount2"=>"How many of the seccond ingredient do we need?,int|0",
"bar5metal3"=>"What should the third ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|1",
"bar5ammount3"=>"How many of the third ingredient do we need?,int|0",

"Sixth Refinable Item,title",
"Leave the name blank to hide this item,note",
"bar6"=>"Name of the Sixth refined item,text|",
"bar6lvl"=>"What level (in this profession) should the Sixth refined item require?,int|1",
"bar6metal1"=>"What should the first ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|1",
"bar6ammount1"=>"How many of the first ingredient do we need?,int|1",
"bar6metal2"=>"What should the seccond ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|1",
"bar6ammount2"=>"How many of the seccond ingredient do we need?,int|1",
"bar6metal3"=>"What should the third ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|1",
"bar6ammount3"=>"How many of the third ingredient do we need?,int|0",

"Seventh Refinable Item,title",
"Leave the name blank to hide this item,note",
"bar7"=>"Name of the Seventh refined item,text|",
"bar7lvl"=>"What level (in this profession) should the Seventh refined item require?,int|1",
"bar7metal1"=>"What should the first ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|1",
"bar7ammount1"=>"How many of the first ingredient do we need?,int|1",
"bar7metal2"=>"What should the seccond ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|1",
"bar7ammount2"=>"How many of the seccond ingredient do we need?,int|1",
"bar7metal3"=>"What should the third ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|1",
"bar7ammount3"=>"How many of the third ingredient do we need?,int|0",

"Eighth Refinable Item,title",
"Leave the name blank to hide this item,note",
"bar8"=>"Name of the Eighth refined item,text|",
"bar8lvl"=>"What level (in this profession) should the Eighth refined item require?,int|1",
"bar8metal1"=>"What should the first ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|1",
"bar8ammount1"=>"How many of the first ingredient do we need?,int|1",
"bar8metal2"=>"What should the seccond ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|1",
"bar8ammount2"=>"How many of the seccond ingredient do we need?,int|1",
"bar8metal3"=>"What should the third ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|1",
"bar8ammount3"=>"How many of the third ingredient do we need?,int|0",

"Ninth Refinable Item,title",
"Leave the name blank to hide this item,note",
"bar9"=>"Name of the Ninth refined item,text|",
"bar9lvl"=>"What level (in this profession) should the Ninth refined item require?,int|1",
"bar9metal1"=>"What should the first ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|1",
"bar9ammount1"=>"How many of the first ingredient do we need?,int|1",
"bar9metal2"=>"What should the seccond ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|1",
"bar9ammount2"=>"How many of the seccond ingredient do we need?,int|1",
"bar9metal3"=>"What should the third ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|1",
"bar9ammount3"=>"How many of the third ingredient do we need?,int|0",

"Tenth Refinable Item,title",
"Leave the name blank to hide this item,note",
"bar10"=>"Name of the Tenth refined item,text|",
"bar10lvl"=>"What level (in this profession) should the Tenth refined item require?,int|1",
"bar10metal1"=>"What should the first ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|1",
"bar10ammount1"=>"How many of the first ingredient do we need?,int|1",
"bar10metal2"=>"What should the seccond ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|1",
"bar10ammount2"=>"How many of the seccond ingredient do we need?,int|1",
"bar10metal3"=>"What should the third ingredient be?,enum,1,Material 1,2,Material 2,3,Material 3,4,Material 4,5,Material 5,6,Material 6,7,Material 7,8,Material 8,9,Material 9,10,Material 10|1",
"bar10ammount3"=>"How many of the third ingredient do we need?,int|0",

"Createable Weapon Items (1-5),title",
"Leave a name blank to hide an item,note",
"weapon1"=>"Name of the first weapon Item (1 attack),text|Short Bow",
"weapon1lvl"=>"What level (in this profession) should the first weapon Item require?,int|1",
"weapon1bars"=>"Which type of refined item should the first weapon Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|1",
"weapon1barammount"=>"How many bars of this type does the first weapon Item need?,int|1",
"weapon1price"=>"How much should the first weapon Item cost in the shop?,int|48",
"weapon2"=>"Name of the seccond weapon Item (2 attack),text|Long Bow",
"weapon2lvl"=>"What level (in this profession) should the seccond weapon Item require?,int|5",
"weapon2bars"=>"Which type of bar should the seccond weapon Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|1",
"weapon2barammount"=>"How many bars of this type does the seccond weapon Item need?,int|2",
"weapon2price"=>"How much should the seccond weapon Item cost in the shop?,int|225",
"weapon3"=>"Name of the third weapon Item (3 attack),text|Recurve Bow",
"weapon3lvl"=>"What level (in this profession) should the third weapon Item require?,int|10",
"weapon3bars"=>"Which type of bar should the third weapon Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|1",
"weapon3barammount"=>"How many bars of this type does the third weapon Item need?,int|2",
"weapon3price"=>"How much should the third weapon Item cost in the shop?,int|585",
"weapon4"=>"Name of the fourth weapon Item (4 attack),text|Oak Short Bow",
"weapon4lvl"=>"What level (in this profession) should the fourth weapon Item require?,int|15",
"weapon4bars"=>"Which type of bar should the fourth weapon Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|2",
"weapon4barammount"=>"How many bars of this type does the fourth weapon Item need?,int|1",
"weapon4price"=>"How much should the fourth weapon Item cost in the shop?,int|990",
"weapon5"=>"Name of the fith weapon Item (5 attack),text|Oak Long Bow",
"weapon5lvl"=>"What level (in this profession) should the fith weapon Item require?,int|20",
"weapon5bars"=>"Which type of bar should the fith weapon Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|2",
"weapon5barammount"=>"How many bars of this type does the fith weapon Item need?,int|2",
"weapon5price"=>"How much should the fith weapon Item cost in the shop?,int|1575",

"Createable Weapon Items (6-10),title",
"Leave a name blank to hide an item,note",
"weapon6"=>"Name of the sixth weapon Item (6 attack),text|Oak Revurve Bow",
"weapon6lvl"=>"What level (in this profession) should the sixth weapon Item require?,int|25",
"weapon6bars"=>"Which type of bar should the sixth weapon Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|2",
"weapon6barammount"=>"How many bars of this type does the sixth weapon Item need?,int|2",
"weapon6price"=>"How much should the sixth weapon Item cost in the shop?,int|2250",
"weapon7"=>"Name of the seventh weapon Item (7 attack),text|Willow Short Bow",
"weapon7lvl"=>"What level (in this profession) should the seventh weapon Item require?,int|30",
"weapon7bars"=>"Which type of bar should the seventh weapon Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|3",
"weapon7barammount"=>"How many bars of this type does the seventh weapon Item need?,int|1",
"weapon7price"=>"How much should the seventh weapon Item cost in the shop?,int|2790",
"weapon8"=>"Name of the eighth weapon Item (8 attack),text|Willow Longbow",
"weapon8lvl"=>"What level (in this profession) should the eighth weapon Item require?,int|35",
"weapon8bars"=>"Which type of bar should the eighth weapon Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|3",
"weapon8barammount"=>"How many bars of this type does the eighth weapon Item need?,int|2",
"weapon8price"=>"How much should the eighth weapon Item cost in the shop?,int|3420",
"weapon9"=>"Name of the ninth weapon Item (9 attack),text|Willow Recurve Bow",
"weapon9lvl"=>"What level (in this profession) should the ninth weapon Item require?,int|40",
"weapon9bars"=>"Which type of bar should the ninth weapon Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|3",
"weapon9barammount"=>"How many bars of this type does the ninth weapon Item need?,int|2",
"weapon9price"=>"How much should the ninth weapon Item cost in the shop?,int|4230",
"weapon10"=>"Name of the tenth weapon Item (10 attack),text|Maple Short Bow",
"weapon10lvl"=>"What level (in this profession) should the tenth weapon Item require?,int|45",
"weapon10bars"=>"Which type of bar should the tenth weapon Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|4",
"weapon10barammount"=>"How many bars of this type does the tenth weapon Item need?,int|1",
"weapon10price"=>"How much should the tenth weapon Item cost in the shop?,int|5040",

"Createable Weapon Items (11-15),title",
"Leave a name blank to hide an item,note",
"weapon11"=>"Name of the eleventh weapon Item (11 attack),text|Maple Long Bow",
"weapon11lvl"=>"What level (in this profession) should the eleventh weapon Item require?,int|50",
"weapon11bars"=>"Which type of bar should the eleventh weapon Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|4",
"weapon11barammount"=>"How many bars of this type does the eleventh weapon Item need?,int|2",
"weapon11price"=>"How much should the eleventh weapon Item cost in the shop?,int|5850",
"weapon12"=>"Name of the twelfth weapon Item (12 attack),text|Maple Recurve Bow",
"weapon12lvl"=>"What level (in this profession) should the twelfth weapon Item require?,int|55",
"weapon12bars"=>"Which type of bar should the twelfth weapon Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|4",
"weapon12barammount"=>"How many bars of this type does the twelfth weapon Item need?,int|2",
"weapon12price"=>"How much should the twelfth weapon Item cost in the shop?,int|6840",
"weapon13"=>"Name of the thirteenth weapon Item (13 attack),text|Yew Short Bow",
"weapon13lvl"=>"What level (in this profession) should the thirteenth weapon Item require?,int|60",
"weapon13bars"=>"Which type of bar should the thirteenth weapon Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|5",
"weapon13barammount"=>"How many bars of this type does the thirteenth weapon Item need?,int|1",
"weapon13price"=>"How much should the thirteenth weapon Item cost in the shop?,int|8010",
"weapon14"=>"Name of the fourteenth weapon Item (14 attack),text|Yew Long Bow",
"weapon14lvl"=>"What level (in this profession) should the fourteenth weapon Item require?,int|65",
"weapon14bars"=>"Which type of bar should the fourteenth weapon Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|5",
"weapon14barammount"=>"How many bars of this type does the fourteenth weapon Item need?,int|2",
"weapon14price"=>"How much should the fourteenth weapon Item cost in the shop?,int|9000",
"weapon15"=>"Name of the fifteenth weapon Item (15 attack),text|Yew Recurve Bow",
"weapon15lvl"=>"What level (in this profession) should the fifteenth weapon Item require?,int|70",
"weapon15bars"=>"Which type of bar should the fifteenth weapon Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|5",
"weapon15barammount"=>"How many bars of this type does the fifteenth weapon Item need?,int|2",
"weapon15price"=>"How much should the fifteenth weapon Item cost in the shop?,int|10350",

"Createable Armor Items (1-5),title",
"Leave a name blank to hide an item,note",
"armor1"=>"Name of the first Armor Item (1 defense),text|",
"armor1lvl"=>"What level (in this profession) should the first Armor Item require?,int|1",
"armor1bars"=>"Which type of refined item should the first Armor Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|1",
"armor1barammount"=>"How many bars of this type does the first Armor Item need?,int|1",
"armor1price"=>"How much should the first Armor Item cost in the shop?,int|48",
"armor2"=>"Name of the seccond Armor Item (2 defense),text|",
"armor2lvl"=>"What level (in this profession) should the seccond Armor Item require?,int|5",
"armor2bars"=>"Which type of bar should the seccond Armor Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|1",
"armor2barammount"=>"How many bars of this type does the seccond Armor Item need?,int|2",
"armor2price"=>"How much should the seccond Armor Item cost in the shop?,int|225",
"armor3"=>"Name of the third Armor Item (3 defense),text|",
"armor3lvl"=>"What level (in this profession) should the third Armor Item require?,int|10",
"armor3bars"=>"Which type of bar should the third Armor Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|1",
"armor3barammount"=>"How many bars of this type does the third Armor Item need?,int|2",
"armor3price"=>"How much should the third Armor Item cost in the shop?,int|585",
"armor4"=>"Name of the fourth Armor Item (4 defense),text|",
"armor4lvl"=>"What level (in this profession) should the fourth Armor Item require?,int|15",
"armor4bars"=>"Which type of bar should the fourth Armor Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|1",
"armor4barammount"=>"How many bars of this type does the fourth Armor Item need?,int|1",
"armor4price"=>"How much should the fourth Armor Item cost in the shop?,int|990",
"armor5"=>"Name of the fith Armor Item (5 defense),text|",
"armor5lvl"=>"What level (in this profession) should the fith Armor Item require?,int|20",
"armor5bars"=>"Which type of bar should the fith Armor Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|1",
"armor5barammount"=>"How many bars of this type does the fith Armor Item need?,int|2",
"armor5price"=>"How much should the fith Armor Item cost in the shop?,int|1575",

"Createable Armor Items (6-10),title",
"Leave a name blank to hide an item,note",
"armor6"=>"Name of the sixth Armor Item (6 defense),text|",
"armor6lvl"=>"What level (in this profession) should the sixth Armor Item require?,int|25",
"armor6bars"=>"Which type of bar should the sixth Armor Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|1",
"armor6barammount"=>"How many bars of this type does the sixth Armor Item need?,int|2",
"armor6price"=>"How much should the sixth Armor Item cost in the shop?,int|2250",
"armor7"=>"Name of the seventh Armor Item (7 defense),text|",
"armor7lvl"=>"What level (in this profession) should the seventh Armor Item require?,int|30",
"armor7bars"=>"Which type of bar should the seventh Armor Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|1",
"armor7barammount"=>"How many bars of this type does the seventh Armor Item need?,int|1",
"armor7price"=>"How much should the seventh Armor Item cost in the shop?,int|2790",
"armor8"=>"Name of the eighth Armor Item (8 defense),text|",
"armor8lvl"=>"What level (in this profession) should the eighth Armor Item require?,int|35",
"armor8bars"=>"Which type of bar should the eighth Armor Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|1",
"armor8barammount"=>"How many bars of this type does the eighth Armor Item need?,int|2",
"armor8price"=>"How much should the eighth Armor Item cost in the shop?,int|3420",
"armor9"=>"Name of the ninth Armor Item (9 defense),text|",
"armor9lvl"=>"What level (in this profession) should the ninth Armor Item require?,int|40",
"armor9bars"=>"Which type of bar should the ninth Armor Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|1",
"armor9barammount"=>"How many bars of this type does the ninth Armor Item need?,int|2",
"armor9price"=>"How much should the ninth Armor Item cost in the shop?,int|4230",
"armor10"=>"Name of the tenth Armor Item (10 defense),text|",
"armor10lvl"=>"What level (in this profession) should the tenth Armor Item require?,int|45",
"armor10bars"=>"Which type of bar should the tenth Armor Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|1",
"armor10barammount"=>"How many bars of this type does the tenth Armor Item need?,int|1",
"armor10price"=>"How much should the tenth Armor Item cost in the shop?,int|5040",

"Createable Armor Items (11-15),title",
"Leave a name blank to hide an item,note",
"armor11"=>"Name of the eleventh Armor Item (11 defense),text|",
"armor11lvl"=>"What level (in this profession) should the eleventh Armor Item require?,int|50",
"armor11bars"=>"Which type of bar should the eleventh Armor Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|1",
"armor11barammount"=>"How many bars of this type does the eleventh Armor Item need?,int|2",
"armor11price"=>"How much should the eleventh Armor Item cost in the shop?,int|5850",
"armor12"=>"Name of the twelfth Armor Item (12 defense),text|",
"armor12lvl"=>"What level (in this profession) should the twelfth Armor Item require?,int|55",
"armor12bars"=>"Which type of bar should the twelfth Armor Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|1",
"armor12barammount"=>"How many bars of this type does the twelfth Armor Item need?,int|2",
"armor12price"=>"How much should the twelfth Armor Item cost in the shop?,int|6840",
"armor13"=>"Name of the thirteenth Armor Item (13 defense),text|",
"armor13lvl"=>"What level (in this profession) should the thirteenth Armor Item require?,int|60",
"armor13bars"=>"Which type of bar should the thirteenth Armor Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|1",
"armor13barammount"=>"How many bars of this type does the thirteenth Armor Item need?,int|1",
"armor13price"=>"How much should the thirteenth Armor Item cost in the shop?,int|8010",
"armor14"=>"Name of the fourteenth Armor Item (14 defense),text|",
"armor14lvl"=>"What level (in this profession) should the fourteenth Armor Item require?,int|65",
"armor14bars"=>"Which type of bar should the fourteenth Armor Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|1",
"armor14barammount"=>"How many bars of this type does the fourteenth Armor Item need?,int|2",
"armor14price"=>"How much should the fourteenth Armor Item cost in the shop?,int|9000",
"armor15"=>"Name of the fifteenth Armor Item (15 defense),text|",
"armor15lvl"=>"What level (in this profession) should the fifteenth Armor Item require?,int|70",
"armor15bars"=>"Which type of bar should the fifteenth Armor Item need?,enum,1,Item 1,2,Item 2,3,Item 3,4,Item 4,5,Item 5,6,Item 6,7,Item 7,8,Item 8,9,Item 9,10,Item 10|1",
"armor15barammount"=>"How many bars of this type does the fifteenth Armor Item need?,int|2",
"armor15price"=>"How much should the fifteenth Armor Item cost in the shop?,int|10350",

),
"prefs"=>array(
"GP Profession -- Woodcutting User Preferences,title",
"miningexp"=>"How much experience does this user have?,int|1",
"metal1number"=>"How many of raw material 1 does this user have?,int|0",
"metal2number"=>"How many of raw material 2 does this user have?,int|0",
"metal3number"=>"How many of raw material 3 does this user have?,int|0",
"metal4number"=>"How many of raw material 4 does this user have?,int|0",
"metal5number"=>"How many of raw material 5 does this user have?,int|0",
"metal6number"=>"How many of raw material 6 does this user have?,int|0",
"metal7number"=>"How many of raw material 7 does this user have?,int|0",
"metal8number"=>"How many of raw material 8 does this user have?,int|0",
"metal9number"=>"How many of raw material 9 does this user have?,int|0",
"metal10number"=>"How many of raw material 10 does this user have?,int|0",
"bar1number"=>"How many of refined item 1 does this user have?,int|0",
"bar2number"=>"How many of refined item 2 does this user have?,int|0",
"bar3number"=>"How many of refined item 3 does this user have?,int|0",
"bar4number"=>"How many of refined item 4 does this user have?,int|0",
"bar5number"=>"How many of refined item 5 does this user have?,int|0",
"bar6number"=>"How many of refined item 6 does this user have?,int|0",
"bar7number"=>"How many of refined item 7 does this user have?,int|0",
"bar8number"=>"How many of refined item 8 does this user have?,int|0",
"bar9number"=>"How many of refined item 9 does this user have?,int|0",
"bar10number"=>"How many of refined item 10 does this user have?,int|0",
"metalmined"=>"How many raw materials has this user gathered today?,int|0",
"user_stats"=>"Should this profession's Level and Exp be shown in the stats at the right?,bool|1",
"user_metals"=>"Should this profession's raw materials be shown in the stats at the right?,bool|1",
"user_bars"=>"Should this profession's refined items be shown in the stats at the right?,bool|1",
"pending"=>"Crafted item waiting to be worn or sold (armor or weapon and its number),viewonly",
),
);
return $info;
}
function gpwoodcutting_install(){
  module_addhook("forest");
  module_addhook("newday");
  module_addhook("village");
  module_addhook("charstats");
  module_addhook("footer-hof");
  module_addhook("dragonkill");
  module_addhook("scene");
  return true;
}

function gpwoodcutting_uninstall(){
  return true;
}

/** A setting of this module as text. */
function gpwoodcutting_s($name){
  return (string)get_module_setting($name, "gpwoodcutting");
}

/** A setting of this module as a whole number. */
function gpwoodcutting_i($name){
  return (int)get_module_setting($name, "gpwoodcutting");
}

/** A preference of the signed-in player as a whole number. */
function gpwoodcutting_p($name){
  return (int)get_module_pref($name, "gpwoodcutting");
}

/** The profession level for an amount of experience: the cube root, rounded down (level L needs L cubed). */
function gpwoodcutting_level($exp){
  $exp = (int)$exp;
  if ($exp < 1) return 0;
  $l = (int)floor($exp ** (1 / 3));
  while (($l + 1) ** 3 <= $exp) $l++;
  while ($l > 0 && $l ** 3 > $exp) $l--;
  return $l;
}

/** The experience shown in the stats: what the player has over what the next level needs. */
function gpwoodcutting_expshow($exp){
  $next = gpwoodcutting_level($exp) + 1;
  return (int)$exp . "/" . ($next * $next * $next);
}

/** Experience for making one thing: twice the level it needs. */
function gpwoodcutting_itemexp($itemlvl){
  return (int)$itemlvl * 2;
}

function gpwoodcutting_dohook($hookname,$args){
  global $session;
  $skillname = gpwoodcutting_s("skillname");
  switch($hookname){

    case "scene":
      // The profession's own pages (gathering place, guild, workshop, shop, rankings) share one banner; no other page has it.
      if (($args['script'] ?? '') === 'runmodule.php' && ($_GET['module'] ?? '') === 'gpwoodcutting') {
        $args['file'] = 'assets/gpwoodcutting/scene.webp';
        $args['alt'] = $skillname !== '' ? $skillname : translate_inline("Profession");
      }
    break;

    case "dragonkill":
      if (gpwoodcutting_i("dklevel") == 1) {
         set_module_pref("miningexp", 1, "gpwoodcutting");
      }
    break;

    case "footer-hof":
      if ($skillname !== "") {
        addnav("Warrior Rankings");
        addnav($skillname, "runmodule.php?module=gpwoodcutting&op=hof");
      }
    break;

    case "forest":
      if (gpwoodcutting_i("queryinvillage") == 0 && gpwoodcutting_s("gathername") !== "") {
        addnav("Walk To");
        addnav(gpwoodcutting_s("gathername"),"runmodule.php?module=gpwoodcutting&op=query");
      }
    break;

    case "newday":
      set_module_pref("metalmined", 0, "gpwoodcutting");
    break;

    case "village":
      if (gpwoodcutting_i("queryinvillage") == 1 && gpwoodcutting_s("gathername") !== "") {
        if ($session['user']['location'] == gpwoodcutting_s("queryloc") || gpwoodcutting_i("queryallvillage") == 1) {
          addnav($args["gatenav"] ?? "City Gates");
          addnav(gpwoodcutting_s("gathername"),"runmodule.php?module=gpwoodcutting&op=query");
        }
      }

      if (gpwoodcutting_s("guildname") !== "" && ($session['user']['location'] == gpwoodcutting_s("guildloc") || gpwoodcutting_i("guildallvillage") == 1)) {
        addnav($args["tavernnav"] ?? "Tavern Street");
        addnav(gpwoodcutting_s("guildname"),"runmodule.php?module=gpwoodcutting&op=smith");
      }
    break;

    case "charstats":
      if ($skillname === "") break;
      $exp = gpwoodcutting_p("miningexp");
      addcharstat($skillname." Stats");
      if (get_module_pref("user_stats", "gpwoodcutting") == 1) {
        addcharstat($skillname." Level", gpwoodcutting_level($exp));
        addcharstat($skillname." Exp", gpwoodcutting_expshow($exp));
        if (gpwoodcutting_i("useturns") == 1) {
          addcharstat(gpwoodcutting_s("minename")." Turns", max(0, gpwoodcutting_i("numberdaily") - gpwoodcutting_p("metalmined")));
        }
      }
      if (get_module_pref("user_metals", "gpwoodcutting") == 1) {
        for($i = 1;$i <= 10;$i++) {
          if (gpwoodcutting_p("metal".$i."number")>0) {
            addcharstat(gpwoodcutting_s("metal".$i), gpwoodcutting_p("metal".$i."number"));
          }
        }
      }
      if (get_module_pref("user_bars", "gpwoodcutting") == 1) {
        for($i = 1;$i <= 10;$i++) {
          if (gpwoodcutting_p("bar".$i."number")>0) {
            addcharstat(gpwoodcutting_s("bar".$i), gpwoodcutting_p("bar".$i."number"));
          }
        }
      }
    break;

  }
  return $args;
}

// ---------------------------------------------------------------------------------------------------------------
// The profession's pages.  Every page that only shows something is a GET.  Every step that changes anything (gather,
// refine, craft, wear, sell, buy) is a POST with the game's tokens, worked out again on the locked account.

/** The address of a page of this module. */
function gpwoodcutting_url($op, $extra = ""){
  return "runmodule.php?module=gpwoodcutting&op=" . $op . $extra;
}

/** What a step's form is bound to: the player and everything the step reads or changes. */
function gpwoodcutting_context($scope, $id){
  global $session;
  $state = array(gpwoodcutting_p("miningexp"), gpwoodcutting_p("metalmined"), (string)get_module_pref("pending", "gpwoodcutting"),
    (int)$session['user']['turns'], (int)$session['user']['armordef'], (int)$session['user']['weapondmg'],
    (int)$session['user']['armorvalue'], (int)$session['user']['weaponvalue'], (string)$session['user']['armor'], (string)$session['user']['weapon']);
  for ($i = 1; $i <= 10; $i++) { $state[] = gpwoodcutting_p("metal".$i."number"); $state[] = gpwoodcutting_p("bar".$i."number"); }
  return resurrection_service_context("gpwoodcutting-" . $scope, (string)$id, $state);
}

/** A step's button: a POST form to the step's address. $label is the translated text or a format array. */
function gpwoodcutting_button($op, $kind, $id, $label){
  $url = gpwoodcutting_url($op, "&kind=" . $kind . "&id=" . (int)$id);
  resurrection_service_form($url, "gpwoodcutting-" . $op . $kind . (int)$id, gpwoodcutting_context($op . $kind, (int)$id), $label);
  output_notl("`n");
}

/** Is this one of the kinds a step may name? */
function gpwoodcutting_kind($kind){
  return in_array($kind, array("armor", "weapon", "metal", "bar"), true);
}

/** A name taken from a form for an item: plain text (no colour codes, no angle brackets, the stat panel prints it as it is), at most 50 characters. */
function gpwoodcutting_cleanname($name){
  $name = (string)preg_replace('/[\x00-\x1f\x7f`<>]/u', '', (string)$name);
  return mb_substr(trim($name), 0, 50);
}

/** Armor or weapon i: array(name, level needed, bars type, bars needed, price), or null when it is not offered. */
function gpwoodcutting_item($kind, $i){
  if (($kind !== "armor" && $kind !== "weapon") || $i < 1 || $i > 15) return null;
  $name = gpwoodcutting_s($kind.$i);
  if ($name === "") return null;
  $bars = gpwoodcutting_i($kind.$i."bars");
  $need = gpwoodcutting_i($kind.$i."barammount");
  // A recipe that needs nothing would hand out free items to sell, so it is not offered until the admin sets an amount.
  if ($bars < 1 || $bars > 10 || $need < 1) return null;
  return array($name, gpwoodcutting_i($kind.$i."lvl"), $bars, $need, max(0, gpwoodcutting_i($kind.$i."price")));
}

/** An item the shop may sell: array(name, 0, 0, 0, price), or null. It needs a name and a valid number only (its recipe is not read). */
function gpwoodcutting_item_for_sale($kind, $i){
  if (($kind !== "armor" && $kind !== "weapon") || $i < 1 || $i > 15) return null;
  $name = gpwoodcutting_s($kind.$i);
  if ($name === "") return null;
  return array($name, 0, 0, 0, max(0, gpwoodcutting_i($kind.$i."price")));
}

/** Refined item i: array(name, level needed, array(metal => amount needed)), or null when it is not offered. */
function gpwoodcutting_bar($i){
  if ($i < 1 || $i > 10) return null;
  $name = gpwoodcutting_s("bar".$i);
  if ($name === "") return null;
  $needs = array();
  for ($k = 1; $k <= 3; $k++) {
    $metal = gpwoodcutting_i("bar".$i."metal".$k);
    $amount = gpwoodcutting_i("bar".$i."ammount".$k);
    if ($metal < 1 || $metal > 10 || $amount < 1) continue;
    $needs[$metal] = ($needs[$metal] ?? 0) + $amount;
  }
  // A recipe that needs nothing would make free bars (and experience) forever, so it is not offered.
  if ($needs === array()) return null;
  return array($name, gpwoodcutting_i("bar".$i."lvl"), $needs);
}

/** Raw material i: array(name, level needed), or null when it is not offered. */
function gpwoodcutting_metal($i){
  if ($i < 1 || $i > 10) return null;
  $name = gpwoodcutting_s("metal".$i);
  if ($name === "") return null;
  return array($name, gpwoodcutting_i("metal".$i."lvl"));
}

/** The item waiting on the bench: array(kind, number, item) or null. */
function gpwoodcutting_pending(){
  $pending = (string)get_module_pref("pending", "gpwoodcutting");
  if (!preg_match('/^(armor|weapon):(\d+)$/', $pending, $mm)) return null;
  $it = gpwoodcutting_item($mm[1], (int)$mm[2]);
  return $it === null ? null : array($mm[1], (int)$mm[2], $it);
}

/** The shop's stock of an item, read on the locked row. */
function gpwoodcutting_stock_locked($kind, $i){
  $rows = db_query("SELECT value FROM " . db_prefix("module_settings") . " WHERE modulename=? AND setting=? FOR UPDATE", true, array("gpwoodcutting", $kind.$i."stock"));
  return $rows ? (int)$rows[0]['value'] : 0;
}

/** Equip armor or weapon i by its stats (the same arithmetic as the game's own shops). */
function gpwoodcutting_equip($kind, $i, $name, $price){
  global $session;
  if ($kind === "armor") {
    $session['user']['defense'] = max(0, (int)$session['user']['defense'] - (int)$session['user']['armordef']) + $i;
    $session['user']['armordef'] = $i;
    $session['user']['armor'] = mb_substr($name, 0, 50);
    $session['user']['armorvalue'] = $price;
  } else {
    $session['user']['attack'] = max(0, (int)$session['user']['attack'] - (int)$session['user']['weapondmg']) + $i;
    $session['user']['weapondmg'] = $i;
    $session['user']['weapon'] = mb_substr($name, 0, 50);
    $session['user']['weaponvalue'] = $price;
  }
}

/** The steps that change something, each run on the locked account. Returns what to show. */
function gpwoodcutting_step($op, $kind, $id, $name){
  global $session;
  $exp = gpwoodcutting_p("miningexp");
  $level = gpwoodcutting_level($exp);
  switch ($op) {
    case "gather":
      $m = gpwoodcutting_metal($id);
      $plevel = (int)$session['user']['level'];
      if ($kind !== "metal" || $m === null || $level < $m[1] || $plevel < gpwoodcutting_i("enterlevel") || $plevel > gpwoodcutting_i("maxlevel")) throw new DomainException("Not available.");
      if (gpwoodcutting_p("metalmined") >= gpwoodcutting_i("numberdaily")) return array("tired");
      if (gpwoodcutting_i("useturns") == 0) {
        if ((int)$session['user']['turns'] < 1) return array("noturns");
        $session['user']['turns'] = (int)$session['user']['turns'] - 1;
      }
      set_module_pref("metal".$id."number", gpwoodcutting_p("metal".$id."number") + 1, "gpwoodcutting");
      set_module_pref("metalmined", gpwoodcutting_p("metalmined") + 1, "gpwoodcutting");
      set_module_pref("miningexp", $exp + gpwoodcutting_itemexp($m[1]), "gpwoodcutting");
      return array("gathered", $m[0], gpwoodcutting_p("metal".$id."number"));
    case "refine":
      $b = gpwoodcutting_bar($id);
      if ($kind !== "bar" || $b === null || $level < $b[1]) throw new DomainException("Not available.");
      foreach ($b[2] as $metal => $amount) {
        if (gpwoodcutting_p("metal".$metal."number") < $amount) return array("nomaterials", $b);
      }
      foreach ($b[2] as $metal => $amount) {
        set_module_pref("metal".$metal."number", gpwoodcutting_p("metal".$metal."number") - $amount, "gpwoodcutting");
      }
      set_module_pref("bar".$id."number", gpwoodcutting_p("bar".$id."number") + 1, "gpwoodcutting");
      set_module_pref("miningexp", $exp + gpwoodcutting_itemexp($b[1]), "gpwoodcutting");
      return array("refined", $b[0]);
    case "craft":
      $it = gpwoodcutting_item($kind, $id);
      if ($it === null || $level < $it[1]) throw new DomainException("Not available.");
      if (gpwoodcutting_pending() !== null) throw new DomainException("An item is waiting.");
      if (gpwoodcutting_p("bar".$it[2]."number") < $it[3]) return array("nobars", $it);
      set_module_pref("bar".$it[2]."number", gpwoodcutting_p("bar".$it[2]."number") - $it[3], "gpwoodcutting");
      set_module_pref("miningexp", $exp + gpwoodcutting_itemexp($it[1]), "gpwoodcutting");
      set_module_pref("pending", $kind . ":" . $id, "gpwoodcutting");
      return array("crafted", $it[0], $kind, $id);
    case "wear":
      $it = gpwoodcutting_item($kind, $id);
      if ($it === null || (string)get_module_pref("pending", "gpwoodcutting") !== $kind . ":" . $id) throw new DomainException("Nothing to wear.");
      $final = $it[0];
      $namelvl = gpwoodcutting_i("namelvl");
      if ($namelvl != 0 && $namelvl <= $level) {
        $given = gpwoodcutting_cleanname($name);
        if ($given !== "") $final = $given;
      }
      gpwoodcutting_equip($kind, $id, $final, $it[4]);
      set_module_pref("pending", "", "gpwoodcutting");
      return array("worn", $final);
    case "sell":
      $it = gpwoodcutting_item($kind, $id);
      if ($it === null || (string)get_module_pref("pending", "gpwoodcutting") !== $kind . ":" . $id) throw new DomainException("Nothing to sell.");
      $pay = (int)round($it[4] * .75);
      $session['user']['gold'] = (int)$session['user']['gold'] + $pay;
      gpwoodcutting_stock_locked($kind, $id);
      db_query("INSERT INTO " . db_prefix("module_settings") . " (modulename,setting,value) VALUES (?,?,1) ON DUPLICATE KEY UPDATE value=CAST(value AS SIGNED)+1", true, array("gpwoodcutting", $kind.$id."stock"));
      invalidatedatacache("modulesettings-gpwoodcutting");
      set_module_pref("pending", "", "gpwoodcutting");
      debuglog("sold a crafted $kind for $pay gold", false, false, "gpwoodcutting", $pay);
      return array("sold", $pay);
    case "buy":
      $it = gpwoodcutting_item_for_sale($kind, $id);
      if ($it === null) throw new DomainException("Not for sale.");
      if (gpwoodcutting_stock_locked($kind, $id) < 1) throw new DomainException("Out of stock.");
      $oldvalue = $kind === "armor" ? (int)$session['user']['armorvalue'] : (int)$session['user']['weaponvalue'];
      $refund = (int)round($oldvalue * .75);
      if ((int)$session['user']['gold'] + $refund < $it[4]) return array("nofunds");
      $session['user']['gold'] = (int)$session['user']['gold'] + $refund - $it[4];
      db_query("UPDATE " . db_prefix("module_settings") . " SET value=CAST(value AS SIGNED)-1 WHERE modulename=? AND setting=?", true, array("gpwoodcutting", $kind.$id."stock"));
      invalidatedatacache("modulesettings-gpwoodcutting");
      gpwoodcutting_equip($kind, $id, $it[0], $it[4]);
      debuglog("bought a $kind from the profession shop for {$it[4]} gold and got $refund back", false, false, "gpwoodcutting", $it[4]);
      return array("bought", $it[0], $it[4], $refund);
  }
  throw new DomainException("Unknown step.");
}

/** Where a refused step sends the player. */
function gpwoodcutting_way($op){
  switch ($op) {
    case "gather": return array("Back to the gathering place", gpwoodcutting_url("query"));
    case "refine": return array("Back", gpwoodcutting_url("smithitems", "&action=smelt"));
    case "buy": return array("Back to the shop", gpwoodcutting_url("buyitems", "&action=closer"));
  }
  return array("Back", gpwoodcutting_url("smithitems", "&action=smith"));
}

function gpwoodcutting_run(){
  global $session;
  require_once("lib/content_editor.php");
  require_once("lib/service_authority.php");
  require_once("lib/villagenav.php");
  $op = (string)httpget('op');
  $action = (string)httpget('action');
  $title = gpwoodcutting_s("skillname") !== "" ? gpwoodcutting_s("skillname") : "Profession";
  if (empty($session['loggedin']) || empty($session['user']['alive'])) {
    resurrection_refuse_page(403, "Nothing here for you.", $title, "There is nothing here for you. Nothing was changed.");
  }
  $gathername = gpwoodcutting_s("gathername");
  $metalname = gpwoodcutting_s("metalname");
  $barname = gpwoodcutting_s("barname");
  $guildname = gpwoodcutting_s("guildname");
  $raw2bar = gpwoodcutting_s("raw2bar");
  $bar2item = gpwoodcutting_s("bar2item");
  $minename = gpwoodcutting_s("minename");
  $skillname = gpwoodcutting_s("skillname");
  $level = gpwoodcutting_level(gpwoodcutting_p("miningexp"));

  // ---- A step that changes something: POST only.
  $steps = array("gather", "refine", "craft", "wear", "sell", "buy");
  if (in_array($op, $steps, true)) {
    $kind = (string)httpget('kind');
    $id = (int)httpget('id');
    $way = gpwoodcutting_way($op);
    if (!resurrection_service_posted()) {
      resurrection_refuse_page(400, "Use the button on the page.", $title, "Use the button on the page. Nothing was changed.", $way);
    }
    $name = "";
    try {
      if (!gpwoodcutting_kind($kind)) throw new InvalidArgumentException("Unknown kind.");
      $allowed = array('csrf_token', 'action_token');
      if ($op === "wear") $allowed[] = 'itemname';
      if (array_diff(array_keys($_POST), $allowed) !== array()) throw new InvalidArgumentException("Unexpected field.");
      if ($op === "wear") $name = is_string($_POST['itemname'] ?? "") ? (string)($_POST['itemname'] ?? "") : "";
      resurrection_consume_action("gpwoodcutting-" . $op . $kind . (int)$id, gpwoodcutting_context($op . $kind, $id));
      $done = resurrection_player_mutation(function () use ($op, $kind, $id, $name) {
        return gpwoodcutting_step($op, $kind, $id, $name);
      });
    } catch (InvalidArgumentException $error) {
      resurrection_refuse_page(400, "Invalid request.", $title, "That did not work. Nothing was changed.", $way);
    } catch (DomainException $error) {
      resurrection_refuse_page(409, "That is not possible now.", $title, "That is not possible now. Nothing was changed.", $way);
    } catch (Throwable $error) {
      \Resurrection\Http\FailureLog::record($error);
      resurrection_refuse_page(500, "Nothing was changed.", $title, "That did not work. Nothing was changed.", $way);
    }
    gpwoodcutting_show($done, $way);
    page_footer();
  }

  // ---- The pages that only show.
  if ($op == "query") {
    if ($session['user']['level'] > gpwoodcutting_i("maxlevel")) {
      page_header("What are you doing here?");
      output("%s", gpwoodcutting_s("maxmessage"));
      addnav("Back");
      addnav("Back to the forest","forest.php");
    } else {
      page_header("%s", $gathername);
      if ($session['user']['level'] < gpwoodcutting_i("enterlevel")) {
        output("You feel you are too inexperienced to enter %s. You should be a higher level.`n`n",$gathername);
      } else {
        output("You walk down into %s, spotting many %s to %s.`n`n",$gathername,$metalname,$minename);
        for($i = 1;$i <= 10;$i++) {
          $m = gpwoodcutting_metal($i);
          if ($m !== null && $level >= $m[1]) {
            gpwoodcutting_button("gather", "metal", $i, array("%s %s", $minename, $m[0]));
          }
        }
      }
      addnav("Back");
      addnav("Back to the forest","forest.php");
    }
  } elseif ($op == "smith") {
    page_header("%s", $guildname);
    output("You walk into what looks like a small house. As you look around, you see two passages, one leads into the basement, and the other leads into another room.`n");
    output("As you look closely at the passages, You notice that the one leading into the basement has a sign above it stateing, 'The %ser's Workshop'.",$bar2item);
    output("The other passage has a sign reading, 'The %ser's Market'. `n You figure that the basement is a place to %s your items with the %s you gather in the forest, and the other room is where you can buy and sell them.`n",$bar2item,$bar2item,$metalname);
    addnav("Actions");
    addnav(array("%s Items", $bar2item), gpwoodcutting_url("smithitems"));
    addnav("Buy Items", gpwoodcutting_url("buyitems"));
    villagenav();
  } elseif ($op == "buyitems") {
    page_header("Koga's %s Shop", $bar2item);
    if ($action == "") {
      output("As you walk in to the small room, you notice a strange, muscular man sitting at the table. As you approach, he eyes you with a scary look. You fell like you aren't wanted, but just then the man says, 'Hey, come over here.'`n");
      output("You are scared to walk over, but you don't want to upset the man. 'Umm, hello?' you ask, still fixed updon how scary this man is. However, after you ask, he says in a very nice voice, 'Hey, don't be shy. Come and check out my wares.'`n");
      addnav("Actions");
      addnav("Go closer", gpwoodcutting_url("buyitems", "&action=closer"));
      addnav("Back to the entrence", gpwoodcutting_url("smith"));
    } else {
      output("You walk over to the man, surprised at his kindness. He is sitting behind an old wooden tabel, practically from the stone age. As you get closer, you can see different items hanging on the walls.`n");
      output("'Hello!' The man says happily, 'My name is Koga. I welcome you to my shop. This is a shop that sells all the weapons and armor that players %s, but don't want to use. If you wish to %s item's too, head over to %s in the forest.`n",$bar2item,$bar2item,$gathername);
      output("He points to all of these items hung around the small room. You look around. 'Whenever you want to buy something, just tell me. Or you can leave, I won't mind. If you didn't want anything, then why should there be a problem?' he says.`n");
      output("'I can also buy your current armor for `^%s`0 or your current wepon for `^%s`0 and sell it to Pegasus Armor or MightyE's Weaponry for you.`n`n",(int)round($session['user']['armorvalue']*.75),(int)round($session['user']['weaponvalue']*.75));
      foreach (array("armor" => "def", "weapon" => "dmg") as $kind => $short) {
        for($i = 1;$i <= 15;$i++) {
          $it = gpwoodcutting_item_for_sale($kind, $i);
          if ($it !== null && gpwoodcutting_i($kind.$i."stock") > 0) {
            gpwoodcutting_button("buy", $kind, $i, array("Buy %s (%s %s) for %s gold", $it[0], $i, $short, $it[4]));
          }
        }
      }
      addnav("Actions");
      addnav("Back to the entrence", gpwoodcutting_url("smith"));
    }
  } elseif ($op == "smithitems") {
    page_header("The %s Basement", $bar2item);
    if ($action == "") {
      output("The basement is dark. Mold seems to spring up everywhere. You look around and see various tools to %s and %s items.",$bar2item,$raw2bar);
      addnav("Actions");
      addnav(array("%s %s", $raw2bar, $barname), gpwoodcutting_url("smithitems", "&action=smelt"));
      addnav(array("%s Items", $bar2item), gpwoodcutting_url("smithitems", "&action=smith"));
      addnav("Back to the entrence", gpwoodcutting_url("smith"));
    } elseif ($action == "smelt") {
      output("You get ready to %s your %s.`n`n",$raw2bar,$metalname);
      for($i = 1;$i <= 10;$i++) {
        $b = gpwoodcutting_bar($i);
        if ($b !== null && $level >= $b[1]) {
          gpwoodcutting_button("refine", "bar", $i, array("%s %s", $raw2bar, $b[0]));
        }
      }
      addnav("Back");
      addnav("Back", gpwoodcutting_url("smithitems"));
    } else {
      $held = gpwoodcutting_pending();
      if ($held !== null) {
        output("You still have a new `&%s`0 on the bench.`n`n", $held[2][0]);
        gpwoodcutting_pending_forms($held[0], $held[1], $level);
      } else {
        output("You get ready to create your own personal item.`n`n");
        foreach (array("armor" => "def", "weapon" => "dmg") as $kind => $short) {
          for ($i = 1; $i <= 15; $i++) {
            $it = gpwoodcutting_item($kind, $i);
            if ($it !== null && $level >= $it[1]) {
              gpwoodcutting_button("craft", $kind, $i, array("%s %s (%s %s)", $bar2item, $it[0], $i, $short));
            }
          }
        }
      }
      addnav("Back");
      addnav("Back", gpwoodcutting_url("smithitems"));
    }
  } elseif ($op == "hof") {
    page_header("Highest %s Level", $skillname);
    $rows = db_query("SELECT a.name AS name, p.value AS miningexp FROM " . db_prefix("module_userprefs") . " p INNER JOIN " . db_prefix("accounts") .
      " a ON a.acctid=p.userid WHERE p.modulename=? AND p.setting=? AND CAST(p.value AS UNSIGNED)>1 ORDER BY CAST(p.value AS UNSIGNED) DESC", true, array("gpwoodcutting", "miningexp"));
    $rows = array_slice($rows, 0, max(0, gpwoodcutting_i("hoflist")));
    $rank = translate_inline("Level");
    $nametext = translate_inline("Name");
    output("`n`b`c`@Highest`& %s `@Level`n`n`c`b", $skillname);
    rawoutput("<table" . resurrection_presentation('grid-fit') . "><tr class='trhead'><td>" . htmlspecialchars($nametext, ENT_QUOTES, 'UTF-8') . "</td><td>" . htmlspecialchars($rank, ENT_QUOTES, 'UTF-8') . "</td></tr>");
    foreach ($rows as $i => $row) {
      rawoutput("<tr class='" . ($row['name'] == $session['user']['name'] ? "trhilight" : ($i % 2 ? "trdark" : "trlight")) . "'><td>");
      output_notl("%s", $row['name']);
      rawoutput("</td><td>");
      output_notl("%s", gpwoodcutting_level($row['miningexp']));
      rawoutput("</td></tr>");
    }
    rawoutput("</table>");
    addnav("Back to HoF", "hof.php");
    villagenav();
  } else {
    page_header("Abyss");
    output("You are walking in the abyss. How did you get here? There was no way into this place. Are you a hacker?");
    addnav("Back");
    addnav("Back to the Village","village.php");
  }
  page_footer();
}

/** The item on the bench: its wear form (with a name box from the naming level on) and its sell form. */
function gpwoodcutting_pending_forms($kind, $id, $level){
  $namelvl = gpwoodcutting_i("namelvl");
  if ($namelvl != 0 && $namelvl <= $level) {
    $url = gpwoodcutting_url("wear", "&kind=" . $kind . "&id=" . (int)$id);
    rawoutput(resurrection_content_form($url, "gpwoodcutting-wear" . $kind . (int)$id, gpwoodcutting_context("wear" . $kind, (int)$id)));
    resurrection_label_open("gpwoodcutting-itemname");
    output("What should the item be named?");
    resurrection_label_close();
    rawoutput(" <input type='text' name='itemname' maxlength='50'" . resurrection_control_id("gpwoodcutting-itemname") . "> <button type='submit' class='" . resurrection_button_class(true) . "'>" . htmlspecialchars(translate_inline("Wear It"), ENT_QUOTES, 'UTF-8') . "</button></form>");
    output_notl("`n");
  } else {
    gpwoodcutting_button("wear", $kind, $id, translate_inline("Wear it"));
  }
  gpwoodcutting_button("sell", $kind, $id, translate_inline("Sell it"));
}

/** The page after a step. */
function gpwoodcutting_show($done, $way){
  $metalname = gpwoodcutting_s("metalname");
  $barname = gpwoodcutting_s("barname");
  $raw2bar = gpwoodcutting_s("raw2bar");
  $bar2item = gpwoodcutting_s("bar2item");
  $minename = gpwoodcutting_s("minename");
  $level = gpwoodcutting_level(gpwoodcutting_p("miningexp"));
  switch ($done[0]) {
    case "tired":
    case "gathered":
    case "noturns":
      page_header("%s", gpwoodcutting_s("gathername"));
      break;
    case "bought":
    case "nofunds":
      page_header("Koga's %s Shop", $bar2item);
      break;
    default:
      page_header("The %s Basement", $bar2item);
  }
  switch ($done[0]) {
    case "tired":
      output("You approach the %s, but you are too tired. You know you have done alot today, and need to conserve your evengy.`n",$metalname);
      output("`%You need to wait until a new day to continue`0`n");
      break;
    case "noturns":
      output("You have no forest fights left to spend on this.`n");
      break;
    case "gathered":
      output("you go and %s some %s.`n",$minename,$done[1]);
      output("`%You gained 1 %s for a total of %s`0`n",$done[1],$done[2]);
      break;
    case "refined":
      output("You %s your %s and finish a beautiful new %s",$raw2bar,$metalname,$done[1]);
      break;
    case "nomaterials":
      output("You get all ready to %s your %s, but you seem to not have enough %s! You think how stupid that was as you decide what to do next",$raw2bar,$metalname,$metalname);
      if (gpwoodcutting_i("needed") == 1) {
        $parts = array();
        foreach ($done[1][2] as $metal => $amount) $parts[] = $amount . " " . gpwoodcutting_s("metal".$metal);
        output("`n`n`\$ You need %s to make this item!", implode(", ", $parts));
      }
      break;
    case "nobars":
      output("You get all ready to %s your new %s, but, you realize you don't have the %s you need!",$bar2item,$done[1][0],$barname);
      if (gpwoodcutting_i("needed") == 1) {
        output("`n`n`\$ You need %s %ss to make this item!",$done[1][3],gpwoodcutting_s("bar".$done[1][2]));
      }
      break;
    case "crafted":
      output("You start working hard on your new item. You want this one to be perfect because you made it yourself. You end up with a beautiful new %s`n`n", $done[1]);
      gpwoodcutting_pending_forms($done[2], (int)$done[3], $level);
      break;
    case "worn":
      output("You are proud to wear your new %s, as you throw your old piece of junk into the scrap pile",$done[1]);
      break;
    case "sold":
      output("You put your item on the table marked 'Sell items here', and it magically dissapears! You look closer at the table and notice there's %s gold on it!",$done[1]);
      break;
    case "bought":
      output("You give Koga `^%s`0 gold and he hands you a brand new `&%s`0 and `^%s`0 gold for your old piece.",$done[2],$done[1],$done[3]);
      break;
    case "nofunds":
      output("You reach into your pocket for enough gold to buy the new item, but you realize you don't have enough! How embarrassing!");
      output("Koga notices you don't have enough gold and says, 'You don't have enough? That's fine, not a problem, go get some and come back, ok?' He smiles, and you wonder why he is always so happy...");
      break;
  }
  addnav("Back");
  addnav($way[0], $way[1]);
}
