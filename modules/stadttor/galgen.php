<?php

		page_header("Der Galgen");
			output("<big><big>`c`4- - - Der Galgen - - -`c</big></big>`n`n",true);
			output("`3Du näherst Dich dem Galgen auf dem Richtplatz.`n`nNeugierig trittst Du näher und siehst zu Deinem Schrecken als neustes Opfer `^%s `3daran baumeln.",$gspieler);
			output("`3Erschrocken springst Du einen Schritt zurück");
			if ($besuchgalgen<3) {
			  if ($align<$balign) {
				output("`3, doch zu spät! Deine `4 bösen %s `3haben sich bereits herumgesprochen.",$aktiv);
				output("`3Keuchend siehst Du den Henker heraneilen und");
				$zuffi=e_rand(1,10);
				switch ($zuffi) {
					
					case 1:
					case 2:
					case 3:
						output("`3gibst schnell Fersengeld.`n`n`2Knapp war's, aber Du hast es geschafft. Du bist dem Henker gerade noch einmal entkommen.");
					break;
					
					case 4:
					case 5:
						output("`3gibst schnell Fersengeld.`n`n`2Du tauchst dem verdutzten Henker zwischen den Beinen durch und greifst dabei noch");
						output("`2nach dessen Geldbörse an seinem Gürtel.");
						output("`2Es gelingt Dir auf diese Art sogar, zusätzlich zu Deiner Flucht, `^%s `2Goldstücke zu entwenden.",e_rand(30,70)*$session['user']['level']);
						output("`2Natürlich ist der Henker darüber nicht wirklich froh und wird sich Dein Gesicht in Zukunft wohl gut merken.");
						set_module_pref("henkerbestohlen",1);
						if ($alignja) {
							output("`2Deine Gesinnung hat sich dadurch natürlich auch nicht wirklich verbessert, eher wohl noch verschlechtert");
							align(-3);
						}
					break;
					
					case 6:
					case 7:
						output("`3gibst schnell Fersengeld.`n`n`2Die Axt des Henkers schwirrt durch die Luft und trifft Dich noch im Rücken."); 
						output("Schwer verletzt gelingt Dir dennoch die Flucht. Das war knapp!");
						$session['user']['hitpoints']*=0.1;
					break;
					
					case 8:
					case 9:
						if ($henkerkampf==0) {
							output("stellst fest, dass Du keine Zeit mehr zur Flucht hast.`n`n`2Jetzt gibt es nur noch eines .... kämpfe um Dein Leben!!");
							addnav("Auf in den Kampf");
							addnav("Kämpfen","runmodule.php?module=henkerstube&op=fighting");
						} 
						else {
							output("`3gibst schnell Fersengeld.`n`n`2Die Axt des Henkers schwirrt durch die Luft und trifft Dich noch im Rücken."); 
							output("Schwer verletzt gelingt Dir dennoch die Flucht. Das war knapp!");
							$session['user']['hitpoints']*=0.1;
						}
					break;
					
					case 10:
						output("hast keine Zeit mehr zur Flucht.`n`n`2Die Axt des Henkers schwirrt durch die Luft und trifft Dich noch im Rücken.");
						output("Die Wunde ist so tief, dass Du nach wenigen Schritten, die Du noch zu flüchten versuchst, schwer getroffen");
						output("zu Boden sinkst. Der Henker holt Dich ein und trägt Dich zum Galgen. Noch keine 5 Minuten später baumelst Du neben");
						output("all den anderen armen Seeln. Deine Seele macht einen Ausflug in die Unterwelt.`n`n`4Du verlierst 5% Deiner Erfahrung");
						set_module_setting("gspieler",$session['user']['name']);
						$session['user']['experience']*=0.95;	
						output("und all Dein Gold.`n");
						if ($bounty>0) {
							output("`4Dein einziger Vorteil liegt wohl darin, dass der Henker auch Dein Kopfgeld kassiert und Du Dich nunmehr weniger vor");
							output("`4Deinen Mitspielern zu fürchten brauchst.`n");
							addnews("`2%s `4wurde vom Henker am Galgen aufgeknüpft.`nDie `^%s Goldstücke Kopfgeld `4hat dieser natürlich auch kassiert.",$session['user']['name'],$bounty);
							$kopfgeldloeschen = "UPDATE ". db_prefix("bounty") ." SET status=1 WHERE target=".$session['user']['acctid'];
							db_query($kopfgeldloeschen);
						}
						if ($alignja){
							output("`4Außerdem wird dadurch Dein Ruf etwas geläutert und Du steigst in Deiner Gesinnung wieder ein wenig.`n");
							align(+2);
						}
						if ($henkerbestohlen) {
							set_module_pref("henkerbestohlen",0);
							output("`4Dafür, dass Du den Henker damals bestohlen hattest, hat er sich nun wahrlich gerächt!");
						}
						$session['user']['alive']=false;
						$session['user']['hitpoints']=0;
						$session['user']['gold']=0;
						addnav("Neuigkeiten");
						addnav("Tägliche News","news.php");
						page_footer();
					break;
				}
			}
			  if ($align>=$balign && $align<$galign) {
				output("`3und erschauderst bei dem Gedanken daran, auch einmal so enden zu können. Aber Deine `^%s `3haben sich herumgesprochen.",$aktiv);
				output("`3Da Du weder besonders gut noch böse warst, ist diese Wahrscheinlichkeit eher gering. Neben dem Galgen steht der Henker");
				output("`3und schärft seine Axt. Daneben liegen bereits neue, frisch geknüpfte Stricke, die nur darauf warten einem Opfer um den");
				output("`3Hals gelegt zu werden.`n`nNeugierig gehst Du näher und");
				$zuffi=e_rand(1,10);
				switch ($zuffi) {
					
					case 1:
					case 2:
					case 3:
						output("`3schaust dem Henker bei seiner Arbeit zu. Doch dieser beachtet Dich nicht sonderlich, sondern arbeitet ruhig weiter.`n`n");
						output("`2Nach einiger Zeit wird es Dir aber zu langweilig und Du gehst zurück zum Richtplatz.");
					break;
					
					case 4:
					case 5:
						output("`3schaust dem Henker bei seiner Arbeit zu. Dieser schaut nach einer Weile auf und starrt Dir ins Gesicht.`n`n`2Bei dem");
						output("`2Anblick seiner Augen erschrickst Du Dich dermaßen, dass Du schreiend davonrennst. Dabei wirst Du von ein paar Burgfräuleins");
						output("`2beobachtet und erntest schallendes Gelächter. Du schämst Dich in Grund und Boden und versteckst Dich hinter einem");
						output("`2großen Faß `6Maisbrei`2, das zufällig neben dem Galgen steht.`n`n");
						if ($alignja) {
							output("`4Deine übertriebene Angst läßt Dich in Deinem Ansehen ein wenig sinken.");
							align(-1);
						} else {
							output("`4Durch Deine übertriebene Angst und das spöttische Gelächter der Burgfräuleins büßt Du einen Charmepunkt ein.");
							$session['user']['charm']--;
						}
					break;
					
					case 6:
					case 7:
						output("`3schaust dem Henker bei seiner Arbeit zu.`n`n`2Dann bittet er Dich plötzlich darum, mit seiner Arbeit fortzufahren, da er");
						output("`2ein dringendes Bedürfnis verspüre und gleich noch eine Hinrichtung habe. Du stimmst zu und übernimmst das Schärfen der");
						output("`2Axt für ihn.`n`n`4Nach einigen Minuten kommt er zurück und betrachtet Dein Werk.`n`n");
						$zuffi=e_rand(1,3);
						switch ($zuffi1) {
							
							case 1:
							case 2:
								$lohn=e_rand(10,40)*$session['user']['level'];
								output("`4Offenbar ist er zufrieden mit Deiner Arbeit und gibt Dir dafür `6%s Goldstücke `4als Lohn für Deine Mühe.",$lohn);
								$session['user']['gold']+=$lohn;
							break;
							
							case 3:
								output("`4Nach kurzer Betrachtung der Schneide beschwert er sich über Deine Unfähigkeit und jagt Dich fort.");
							break;
						}
					break;
					
					case 8:
					case 9:
						output("`3schaust dem Henker bei seiner Arbeit zu.`n`n`2Dann bittet er Dich plötzlich darum, mit seiner Arbeit fortzufahren, da er");
						output("`2ein dringendes Bedürfnis verspüre und gleich noch eine Hinrichtung habe. Du stimmst zu und übernimmst das Schärfen der");
						output("`2Axt für ihn.`n`n`4Stunden später ist er noch immer nicht zurück. Plötzlich bringt der Scheriff der Stadt einen Verurteilten");
						output("`4zum Galgenbaum und verkündet dem Volk dessen Hinrichtung. Da Du dem Henker versprochen hast, sein Werk während seiner");
						output("`4Abwesenheit zu übernehmen, musst Du wohl oder übel auch die Hinrichtung durchführen.`nDu streifst Dir also die Maske über, die");
						output("`4neben Dir liegt, und begibst Dich auf das Schafott. Mit einem leichten Magendrücken nimmst Du mit der Axt Maß und ...");
						$zuffi=e_rand(1,3);
						switch ($zuffi1) {
							
							case 1:
							case 2:
								output("`4läßt die Axt niedersausen. Das Werk ist vollbracht und die Menge jubelt Dir zu. Als Du dann, schweißgebadet die Kapuze");
								output("`4abstreifst, geht ein Raunen durch die Schaulustigen. Der Scheriff ist vollkommen verblüfft und, nachdem er sich");
								output("`4kurz gesammelt hat, kommt er auf Dich zu. Er schüttelt Dir die Hand und gratuliert Dir zu Deinem Einsatz.");
								$lohn=e_rand(30,70)*$session['user']['level'];
								output("`4Der Lohn des Scharfrichters wird nun Dir zuteil. Er überreicht Dir `^%s Goldstücke `4als Entlohnung.`n`n");
								$session['user']['gold']+=$lohn;
							break;	
							
							case 3:
								output("`4läßt die Axt dann sinken. Ein Raunen geht durch die Menge und der Scheriff entrüstet sich lautstark über Dich.");
								output("`4Plötzlich springt ein Mann aus dem Publikum auf das Schafott und reißt dem Verurteilten die Augenbinde ab.");
								output("`4Nun geht ein Aufschrei durch die Menge. Der Scheriff selbst fällt fast in Ohnmacht als er - ohne die Augenbinde - den");
								output("`4geknebelt und gefesselten Bürgermeister erkennt. Irgendwie war es dem Verbrecher gelungen zu entkommen und den");
								output("`4Bürgermeister an seine Stelle zu bringen. Sofort werden natürlich alle Fesseln gelöst und der Bürgermeister");
								output("`4und der Scheriff sind überglücklich, dass Du die Axt nicht hast niedersausen lassen.`n`n");
								output("`2Aus Dankbarkeit über seine unerwartete Rettung in letzter Sekunde überlässt Dir der Bürgermeister");
								output("`55 seiner Edelsteine.`n`n");
								$session['user']['gems']+=5;
								if ($alignja) {
									output("`2Die Rettung des Bürgermeisters läßt Dich im allgemeinen Ansehen stark steigen.");
									align(+5);
								} else {
									output("`2Die Rettung des Bürgermeisters bringt Dich ein Stück weiter in die Herzen der Frauen des Landes.");
									output("`2Du erhältst `55 Charmepunkte`2.");
									$session['user']['charm']+=5;
								}
								addnews("`2%s `3rettete heute den Bürgermeister von `^%s `3vor dem Tod durch die Axt.",$session['user']['name'],$session['user']['location']);
							break;
						}
					break;
						
					case 10:
						output("`3schaust dem Henker bei seiner Arbeit zu.`n`n`2Dann bittet er Dich plötzlich darum, mit seiner Arbeit fortzufahren, da er");
						output("`2ein dringendes Bedürfnis verspüre und gleich noch eine Hinrichtung habe. Du stimmst zu und übernimmst das Schärfen der");
						output("`2Axt für ihn.`n`n`4Plötzlich rutschst Du vom Schleifstein ab und rammst Dir dabei die Axt - mit der Schneide zu Dir -");
						output("`4in die Brust. Noch ehe der Henker, der gerade wiederkommt, Dir helfen kann, bist Du an Deiner schweren Verletzung gestorben.");
						addnews("`2%s `4hat sich heute beim Schärfen einer Axt verletzt und ist daran gestorben.",$session['user']['name']);
						$session['user']['alive']=false;
						$session['user']['hitpoints']=0;
						$session['user']['gold']=0;
						addnav("Neuigkeiten");
						addnav("Tägliche News","news.php");
						page_footer();
					break;
				}
			}
			  if ($align>=$galign) {
				output("`3. Du schüttelst nur den Kopf und überlegst, weshalb man so schrecklich enden kann. Deine `2guten %s `3 machen es Dir schwer, dies",$aktiv);
				output("`3zu verstehen. Du willst der Sache weiter auf den Grund gehen und besteigst das Schafott, um Dir die armen Teufel dort näher zu");
				output("`3betrachten. Schließlich gehst Du zum einem der baumelnden Körper und liest auf dem Schild auf seiner Brust:`n`n`c`6Verurteilt zum Tode");
				output("`6durch den Strang auf Anordnung des höchsten Gerichtes des Landes für`n");
				$schrift=e_rand(1,15);
				$info1="`1Banshee`!Elhayn";
				$info2="`1Apollon's Segen";
				$info3="`qApollon";
				switch ($schrift) {
					
					 case 1: output("das Beleidigen seiner Majestät \"%s\".`3",$info1); break;
	 				 case 2: output("den Diebstahl von Edelsteinen aus dem Haus des Bürgermeisters.`3"); break;
					 case 3: output("die Belästigung von Rittern im Rittersaal während des Festmahles.`3"); break;
					 case 4: output("die Vergewaltigung von Prinzessin \"`QArlonara\".`3"); break;
					 case 5: output("das Entzünden eines Waldfeuers mit Todesfolge für 1000 Waldtiere.`3"); break;
				 	 case 6: output("das Brauen von Starkbier außerhalb \"`!Cedrik's `^Brauerei\".`3"); break;
					 case 7: output("den Versuch einer billigen Kopie von \"%s\".`3",$info2); break;
					 case 8: output("das Verändern von \"%s's `6und %s's `4Modulen\".`3",$info1,$info3); break;
					 case 9: output("die Beschwerde über das Essen in der Burgschenke.`3"); break;
					case 10: output("ständiges, nerviges Fragen nach Adminrechten auf dem Server.`3"); break;
					case 11: output("die 17182zigste Petition ohne Sinn und ohne Ziel.`3"); break;
					case 12: output("das Lachen über den Coder dieses Moduls, weil die SQL-Datenabfrage zum x-ten Mal nicht funktionierte."); break;
					case 13: output("eigentlich gar nichts. Reine Willkür der Admins."); break;
					case 14: output("das Zerstören der Trainingsgeräte in \"`5Tynan's Trainingslager\".`3"); break;
					case 15: output("seine Dummheit, einen Admincharakter im PVP anzugreifen.`3"); break;
				
				}
				output("`c`n`n`3Du entschließt Dich, den armen Tropf abzuschneiden und ihm ein ordentliches Begräbnis zu spendieren");
				$zuffi=e_rand(1,10);
					switch ($zuffi) {
						
						case 1:
						case 2:
						case 3:
							output("`3.`n`n`2 Nachdem Du den Strick mit Deiner Waffe durchtrennt hast, nimmst Du den Leichnam über die Schulter und gehst");
							output("`2zum nahegelegenen Friedhof. Dort schaufelst Du ihm ein Grab und setzt die Leiche würdig bei.`n`n");
							output("`2Anschießend sprichst Du noch ein stilles Gebet und gehst wieder zum Richtplatz zurück.`n");
							$ramius=e_rand(1,3);
								switch ($ramius) {
									
									case 1:
									case 2:
										output("`4Als `\$Ramius `4von Deiner Tat erfährt, ist sie nicht sonderlich begeistert. Sie ärgert sich maßlos über Deine");
										output("`4Unverfrorenheit diese Seele in der Erde zu bestatten, statt sie ihr zu überlassen.");
										output("`4Aus Wut straft sie Dich um 15 Gefallen!`n");
										$session['user']['deathpower']-=15;
										if ($session['user']['deathpower']<0) $session['user']['deathpower']=0;
										if ($alignja) {
											output("`2Deine gute Tat kommt dafür jedoch beim Volk gut an. Du steigst in seinem Ansehen.");
											align(+2);
										} 
										else {
											output("`2Die Damen der Stadt sind von Deinem Handeln begeistert. Du gewinnst `52 Charmepunkte`2.");
											$session['user']['charm']+=2;
										}
									break;
									
									case 3:
										output("`4Als die Bürger der Stadt erfahren, welch noble Tat Du begangen hast, jubeln sie Dir zu.");
										output("`4Sie tragen Dich auf Händen und feiern Dich wie einen Helden, der den `@grünen Drachen `4besiegt hat.`n");
										if ($alignja) {
											output("`2Deine gute Tat kommt beim Volke so gut an, dass Du erheblich in seinem Ansehen steigst.");
											align(+5);
										}
										else {
											output("`2Die Damen der Stadt sind von Deinem Handeln begeistert. Du gewinnst `53 Charmepunkte`2.");
											$session['user']['charm']+=3;
										}
									break;
								}
						break;								
						
						case 4:
						case 5:
							output("`3und nimmst Deine Waffe zum Durchtrennen des Strickes. Doch dieser erweist sich als haltbarer, als Du dachtest.`n");
							output("`2Plötzlich rutschtst Du ab und schneidest Dir tief ins Gesicht.`n");
							output("`4Abgesehen von Deinen Verletzungen hast Du dummerweise auch `52 Charmepunkte `4eingebüßt.");
							$session['user']['charm']-=2;
							if ($session['user']['charm']<0) $session['user']['charm']=0;
							$session['user']['hitpoints']*=0.3;
						break;
						
						case 6:
						case 7:
							output("`3.`n`n`2 Nachdem Du den Strick mit Deiner Waffe durchtrennt hast, nimmst Du den Leichnam über die Schulter und gehst");
							output("`2zum nahegelegenen Friedhof. Dort schaufelst Du ihm ein Grab und setzt die Leiche würdig bei.`n`n");
							output("`4Als Du Dich dann Deinem stillen Gebet für den armen Kerl zuwenden willst, siehst Du plötzlich eine Prozession von");
							output("`4Bürgern aus den Burgtoren herannahen, die sich allesamt anschließend um das Grab versammeln. Gemeinsam mit dem Pastor,");
							output("`4dem Scheriff und dem Bürgermeister der Stadt hältst Du ein feierliches Begräbniszeremoniell ab. In Mitten des Gebetes");
							output("`4tritt dann plötzlich eine alte Frau schluchtzend aus der Menge hervor, kniet am Grab nieder und weint bitterlich.");
							output("`4Wie es sich herausstellt, ist die alte Frau die Mutter des Toten. Da dieser keine weitere Familie hatte und sowohl");
							output("`4sie selbst als auch er selbst recht wohlhabend waren, überläßt sie Dir großzügig den Inhalt seines Bankkontos.`n");
							$bankkonto=$session['user']['level']*1000;
							$session['user']['goldinbank']+=$bankkonto;
							output("`2Der Betrag von `^%s Goldstücken `2wurde von der Bank bereits auf Dein Konto umgebucht!",$bankkonto);
							addnews("`2%s `3hat heute für seine noble Tat `^%s Goldstücke `3geerbt.",$session['user']['name'],$bankkonto);
						break;
						
						case 8:
						case 9:
							output("`3.`n`n`2 Nachdem Du den Strick mit Deiner Waffe durchtrennt hast, nimmst Du den Leichnam über die Schulter und gehst");
							output("`2zum nahegelegenen Friedhof. Doch auf Deinem Wege dorthin kommen plötzlich Schwärme von Geiern, die über das tote");
							output("`2Fleisch herfallen.`n`n`4Natürlich gelingt es den wenigsten Schnäbeln nur das tote Fleisch zu treffen, so dass");
							output("`4auch Dein Körper nicht \"ungeschnäbelt\" bleibt. Du lässt die Leiche fallen, die sodann von den Aasgeiern in Fetzen");
							$zuffi1=e_rand(1,3);
							switch ($zuffi1) {
								
								case 1:
								case 2:
									output("`4gerissen wird. Glücklicherweise wurdest Du nur verletzt und nicht auch noch zum Futter der Tiere!");
									$session['user']['hitpoints']*=0.3;
								break;
								
								case 3:
									output("`4gerissen wird. Doch leider haben sie sich auch an lebendiges Fleisch gewöhnt und zerhacken auch Dich in kleine Stücke.`n");
									output("`n`4Du bist TOT! Du verlierst Dein Gold und 10 Prozent Deiner Erfahrung. Deine Seele wandert in die Unterwelt.");
									addnews("`2%s `4wurde heute von Aasgeiern bei lebendigem Leibe gefressen.",$session['user']['name']);
									$session['user']['alive']=false;
									$session['user']['hitpoints']=0;
									$session['user']['gold']=0;
									addnav("Neuigkeiten");
									addnav("Tägliche News","news.php");
									page_footer();
								break;
							}
						break;
						
						case 10:							
							output("`3.`n`n`2 Nachdem Du den Strick mit Deiner Waffe durchtrennt hast, nimmst Du den Leichnam über die Schulter und gehst");
							output("`2zum nahegelegenen Friedhof. Dort schaufelst Du ihm ein Grab und setzt die Leiche würdig bei.`n`n");
							output("`2Plötzlich erscheint ein `6Engel `2aus den Wolken des Himmels und ein `6gleißendes Licht `2fällt auf Dich herab.");
							output("`1\"Seht her mein Sohn, Ihr habt wohl getan, mit Eurem Handeln. Die Götter sind Euch günstig gestimmt. Euch soll");
							output("`1heute die göttliche Kraft zu Teil werden, die selten ein Sterblicher erfahren darf.\" `2Mit diesen Worten verschwindet");
							output("`2der Engel wieder in den Wolken und das Licht erlischt.`n`n");
							if($session['user']['level']<15 || $hatengel==false) {
								if ($session['user']['experience']>$benoetigt) $benoetigt=$session['user']['experience'];
								output("`4Du fühlst Dich `6enorm beflügelt`4 und gewinnst `6EINEN LEVEL`4!!!`n`n");
								$session['user']['level']+=1;
								$session['user']['experience']=$benoetigt;
								$session['user']['attack']+=1;
								$session['user']['defense']+=1;
								require_once("lib/increment_specialty.php");
								increment_specialty("`Q");
								addnews("`5%s `!erschien heute ein Engel und beförderte %s zu `4Level %s.",$session['user']['name'],translate_inline($session['user']['sex']?"sie":"ihn"),$session['user']['level']);
							}
							else {
								output("`4Du fühlst Dich `6enorm beflügelt`4 und um Deine Ausrüstung herum gleißt das Licht weiter!!!`n`n");
								output("`6Deine Rüstung und Deine Waffe haben einen enormen Stärkeschub erhalten");
								$session['user']['attack']+=5;
								$session['user']['defense']+=5;
							}
						break;
					}
			}
		
			set_module_pref("besuchgalgen",get_module_pref("besuchgalgen")+1);
		}
			if ($besuchgalgen>=3) output("`3.`n`n`6Du hast für heute genug von den Schreckensbildern und kehrst zum Richtplatz zurück.");
			addnav("Zurück");
			addnav("`4Zurück zum Richtplatz`0","runmodule.php?module=richtplatz");
		page_footer;
		
?>