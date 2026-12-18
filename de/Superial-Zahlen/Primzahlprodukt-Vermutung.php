<?php   $Glo_PathRel_back = '../';
        include $Glo_PathRel_back.'../share/php/NSOSP.php'; ?>


<?php FrQFT_f_HTML_BeginHeaderBodyContainer( 'OM:SupNum:Primzahlprodukt-Vermutung'); ?>


      <?php FrQFT_f_Div_Header( '      '); ?>


      <?php FrQFT_f_Div_WrapperBegin( '      ', 'OM:SupNum:Superiale-Transzendenz-Vermutung'); ?>

	
          <?php To_f_Paragraph_list_v1( $Sc_g_Text_replace_ary, $Sc_g_Text_replace_preg_ary, '                ', 'Sc_f_Paragraph',
                array(
                  array( 'notice', array( Display => 'hideContent', text => array(
                    // '\bold{Verbesserungen der Seite}',
                    // '• Den Ausdruck ›Erzeugungskombinatorik‹ auch im oder nach dem Beweis wieder aufgreifen.',
                    '\bold{Primzahlzwillingsvermutung}',
                    '• Können wir über den Beweis der Primzahlprodukt-Vermutung die Primzahlzwillingsvermutung beweisen?',
                    '\bold{Interessante Erkenntnisse zu Primzahlen}',
                    '• Der \jump[https://de.wikipedia.org/w/index.php?title=Stern-Brocot-Folge&oldid=224277569]{Calkin-Wilf-Baum}{Calkin-Wilf-Baum} muss etwas mit der Primzahlstruktur zu tun haben, weil alle seine Brüche teilerfremde Zähler und Nenner haben.',
                    '• Mit dem \jump[https://de.wikipedia.org/w/index.php?title=Satz_von_Wilson&oldid=229853875]{}{Satz von Wilson} können wir herausfinden, ob eine Zahl eine Primzahl ist, wenn ich es richtig verstehe, siehe Primzahl-Produkt-Definition von \lm{ \s } in meinem Ordner „4. Variante“, Dokument „Sup-Zahl (52).pdf“, S. 5.',
                    ))),

                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>

                'Abstract: Die kanonische Primexponentenidentifikation \lm{ ω \equiv_{kan} ω\overline{\#} }', subline =>
                  '')),
                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                  'Einleitung und Problemstellung', subline =>
                    '')),
                  array( 'text', array( text => array(
                    'Die Primzahlprodukt-Vermutung geht von der Beobachtung aus, dass der Ausdruck'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => ''/* 'SN.PP' */, equ_autonum_reset => true, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdot 17 \cdots  }',
                                          label_text => '', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    'in der klassischen Arithmetik zwar kein gewöhnlich auswertbares Produkt und kein natürliches Zahlenobjekt ist,'."\n".
                    'aber dennoch eine präzise strukturelle Information enthält:'."\n".
                    'Er bezeichnet das Einsammeln jeder endlichen Primzahl genau einmal.'."\n",
                      'Diese Information geht verloren, wenn man den Ausdruck lediglich als divergentes Zahlenprodukt verwirft.'."\n".
                    'Sie wird jedoch sichtbar, wenn man das Produkt nicht numerisch, sondern primexponentiell liest.'."\n".
                    'In dieser Lesart entsteht das vollständige Einheits-Primexponentenprodukt'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => ''/* 'SN.PP' */, equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  ω\overline{\#}  :=  \prodx_{ p \in \mathbb{P} }  p  }',
                                          label_text => '', label_incr => false),
                      array( display => 'on',  latex => '{  \Leftrightarrow  ω\overline{\#}  =  *( 2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdot 17 \cdots *)_{\#}  \;\; ,  }',
                                          label_text => '', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    'also das Objekt, in dem jede endliche Primzahl \lm{ p } mit Exponent \lm{ 1 } vorkommt,'."\n".
                    'innerhalb der Zermelo-Fraenkel-Mengenlehre mit Auswahlaxiom (ZFC)\footnote{\const{BiOrd_g_footnote_text_ZermeloFraenkelMengenlehre}}.'."\n",
                      'Die zentrale Frage lautet dann nicht, ob ein gewöhnliches unendliches Produkt in \lm{ \mathbb{N} } konvergiert.'."\n".
                    'Die Frage lautet vielmehr, ob das vollständige Einheits-Primexponentenprodukt aller endlichen Primzahlen'."\n".
                    'über sein lückenloses Primturm-Potenzraster kanonisch den Zahlenwert des von-Neumann-Ordinals \lm{ ω } besitzt.'."\n",
                      'Parallel dazu zeigt sich bereits an der von-Neumann-Mengendarstellung von \lm{ ω }'."\n".
                    'eine hiervon unabhängige strukturelle Besonderheit.'."\n".
                    'Für jede endliche Primzahl \lm{ p \in \mathbb{P} } gilt'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => ''/* 'SN.PP' */, equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  ω  =  \mathbb{N}  =  \dot{\bigcup}_{​ r = 0 }^{ p − 1 }  *( p \mathbb{N} + r *)  \;\; ,  }',
                                          label_text => '', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    'wobei die \lm{ p } Restklassen untereinander dieselbe Erzeugungsstruktur besitzen.'."\n".
                    'Somit weist \lm{ ω } gleichzeitig bezüglich jeder endlichen Primzahl'."\n".
                    'eine kanonische \lm{ p }-fache erzeugungshomogene Restklassenzerlegung auf.'."\n".
                    'Diese Eigenschaft beweist für sich genommen noch keine Primexponentenbewertung'."\n".
                    'von \lm{ ω }, liefert jedoch einen von der Primexponentendarstellung unabhängigen'."\n".
                    'strukturellen Hinweis auf die besondere Beziehung von \lm{ ω } zu allen endlichen Primzahlen.'."\n",
                      'Die für die kanonische Identifikation entscheidende Gleichheit lautet:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => ''/* 'SN.PP' */, equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \lpr*( ω\overline{\#} *)  =  ω  }',
                                          label_text => '', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    'Der Beweis dieser Gleichheit liefert die deduktive Grundlage der kanonischen Identifikation'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => ''/* 'SN.PP' */, equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  ω  \equiv_{kan}  ω\overline{\#}  \;\; ,  }',
                                          label_text => '', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    'während die zuvor beschriebene Restklassenstruktur'."\n".
                    'eine davon unabhängige strukturelle Kohärenz mit dieser Identifikation sichtbar macht.'."\n".
                    'Über die Identifikation erhalten wir sodann einen präzisen algebraischen Struktur-Generator im Aktual-Unendlichen.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                  'Der methodische Ansatz: Die Primturm-Kombinatorik', subline =>
                    '')),
                  array( 'text', array( text => array(
                    'Dieser Beweis baut auf dem klassischen Fundamentalsatz der Arithmetik auf.'."\n".
                    'Das System wird über drei neue, streng mengentheoretische Kernkonzepte formalisiert:'."\n".
                    ''))),

                  array( 'bulletlist', array( ListStyle => 'number', bullet_ary => array(
                        '\bold{Die Primturmzerlegung \lm{ \pt( n ) }:} \\\\'."\n".
                          'Eine bijektive Abbildung, die jede natürliche Zahl verlustfrei als reine Menge ihrer maximalen,'."\n".
                          'atomaren Primzahlpotenzen darstellt.',
                        '\bold{Das Primturm-Potenzraster \lm{ \pr( n ) }:} \\\\'."\n".
                          'Das unendliche multiplikative Erzeugungsspektrum,'."\n".
                          'das ausschließlich durch die Kombination ganzer Potenzen dieser atomaren Primzahltürme aufgespannt wird.',
                        '\bold{Das lückenlose Primturm-Potenzraster \lm{ \lpr( n ) }:} \\\\'."\n".
                          'Der ordinale Zahlenwert des ununterbrochenen, also lückenlosen, Anfangsabschnitts'."\n".
                          'des Erzeugungsspektrums von der Null aus.',
                    ))),

                  array( 'text', array( text => array(
                    'Diese drei Konzepte werden von der Definition der Mengen-Primfakultät \lm{ A\overline{\#} } begleitet,'."\n".
                    'die das Primexponentenprodukt aller in \lm{ A } enthaltenen Primzahlen bildet.'."\n".
                    'Über die Mengen-Primfakultät erhalten wir so eine Integration der Primturm-Kombinatorik'."\n".
                    'mit der ordinalen Mengendarstellung nach von Neumann.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Beweisstrategie-generative-Primzahl-Induktions-Lemma', text =>
                  'Die Beweisstrategie: Das generative Primzahl-Induktions-Lemma', subline =>
                    '')),
                  array( 'text', array( text => array(
                    'Auf jeder endlichen Primzahlstufe betrachten wir die \lm{ i }-te Primzahl \lm{ p_{i} }.'."\n".
                    'Die zugehörige Mengen-Primfakultät des direkten Nachfolgers \lm{ p_{i} + 1 }'."\n".
                    'enthält genau die bis dahin erreichten endlichen Primzahlen.'."\n".
                    'Ihr lückenloses Primturm-Potenzraster reicht exakt bis zur nächsthöheren Primzahl:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => ''/* 'SN.PP' */, equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \lpr*( (p_{i} + 1)\overline{\#} *)  =  p_{i + 1}  }',
                                          // label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-p-i-plus-Eins-aus-Vorgaenger-p-i}', label_incr => false),
                                          label_text => '', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    'Damit erzeugt jede endliche Primzahlstufe die nächste Primzahlstufe.'."\n".
                    'Durch vollständige Induktion über alle endlichen Indizes'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => ''/* 'SN.PP' */, equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  i  <  ω  }',
                                          label_text => '', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    'werden so alle endlichen Primzahlstufen erfasst.'."\n".
                    'Der Index \lm{ i } läuft dabei durch die gesamte Menge der endlichen natürlichen Zahlen; im Übergang'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => ''/* 'SN.PP' */, equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  i  \longrightarrow  ω  }',
                                          label_text => '', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    'wird daher nicht eine einzelne letzte Primzahl erreicht, sondern die Gesamtheit aller endlichen Primzahlstufen.'."\n",
                      'Das vollständige Einheits-Primexponentenprodukt aller endlichen Primzahlen ist'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => ''/* 'SN.PP' */, equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  ω\overline{\#}  =  \prodx_{p \in \mathbb{P}}  p  =  *( 2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdot 17 \cdots *)_{\#}  \;\; .  }',
                                          label_text => '', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    'Es besitzt keine abschließende endliche Primzahlstufe mehr.'."\n".
                    'Daher könnte zunächst vermutet werden, dass das lückenlose Anfangsraster über jede endliche Grenze hinaus'."\n".
                    'in den aktual unendlichen Bereich hineinwächst.'."\n",
                      'Der Beweis zeigt jedoch deduktiv eine präzise strukturelle Diskontinuität:'."\n".
                    'Einerseits gehört jede endliche natürliche Zahl zum lückenlosen Anfang,'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => ''/* 'SN.PP' */, equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  ω  \subseteq  \lpr*( ω\overline{\#} *)  }',
                                          label_text => '', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    'Andererseits zeigen das Quotienten-Koinitialitätsprinzip und der Normalform-Rasterausschluss'."\n".
                    'für additive Verschiebungen, dass unterhalb jedes aktual unendlichen Rasterelements Lückenzeugen'."\n".
                    'im umgebenden Primexponenten-Termraum auftreten.'."\n".
                    'Daher gehört kein aktual unendliches Rasterelement zum lückenlosen Anfang:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => ''/* 'SN.PP' */, equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \lpr*( ω\overline{\#} *)  \subseteq  ω  }',
                                          label_text => '', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    'Somit ergibt sich:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => ''/* 'SN.PP' */, equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \lpr*( ω\overline{\#} *)  =  ω  }',
                                          label_text => '', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    'Die kanonische Identifikation'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => ''/* 'SN.PP' */, equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  ω  \equiv_{kan}  ω\overline{\#}  }',
                                          label_text => '', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    'wird also nicht durch ein naives lückenloses Hineinwachsen in den aktual unendlichen Bereich begründet,'."\n".
                    'sondern durch den präzisen Nachweis,'."\n".
                    'dass das vollständige Einheits-Primexponentenprodukt aller endlichen Primzahlen'."\n".
                    'genau den endlichen Anfang \lm{ ω } lückenlos erzeugt und oberhalb davon notwendig Lücken auftreten.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                  'Konsequenzen und wissenschaftliche Tragweite', subline =>
                    '')),
                  array( 'text', array( text => array(
                    'Dieses Theorem schlägt eine vollkommen neue Brücke zwischen der multiplikativen Welt'."\n".
                    'der Zahlentheorie und der relationalen Welt der Mengenlehre.'."\n".
                    'Es begründet die Primzahlprodukt-Vermutung innerhalb einer ZFC-intern definierten Primexponentenstruktur,'."\n".
                    'ohne die klassische Ordinalarithmetik zu verändern.'."\n",
                      'Das etablierte System bietet ein mathematisch rigoroses Fundament, um transfinite Arithmetik'."\n".
                    'und divisatorische Strukturen weit jenseits der Grenze der endlichen Zahlen (wie für \lm{ ω + 1 }, \lm{ 2ω }, \lm{ ω^{2} } oder \lm{ ω^{ω} })'."\n".
                    'sauber zu definieren, ohne jemals im Widerspruch zur klassischen Arithmetik zu stehen.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                      
                'Ergänzende Vorbemerkung', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Wichtig zum Verständnis und zur Einordnung des folgenden Beweises im Rahmen der Superial-Zahlen:'."\n".
                    ''))),
                      
                  array( 'text', array( Shape => 'italic', text => array(
                      'Es wird \bold{innerhalb der ZFC-Mengenlehre} die kanonische Primexponentenidentifikation bewiesen:'."\n".
                      'Das Primexponentenobjekt \lm{ ω\overline{\#} } aller endlichen Primzahlen – definiert als vollständige'."\n".
                      'Primexponentenbelegung \lm{ \mathbf{1}_{\mathbb{P}} } – besitzt kanonisch den lückenlosen Zahlenwert'."\n".
                      'des gewöhnlichen von-Neumann-Ordinals\footnote{\const{BiOrd_g_footnote_text_Ordinalzahl}} \lm{ ω }.'."\n".
                      'Wir zeigen also:'."\n".
                      '\lm{ ω } besitzt innerhalb der eingeführten Primexponentenstruktur die innere Arithmetik'."\n".
                      'eines aktual unendlichen vollständigen einpotenzigen Einheits-Primexponentenprodukts.'."\n".
                      'Damit erkennen wir, dass die vollständige Induktion \lm{ ω } innerhalb der eingeführten'."\n".
                      'Primexponentenstruktur eine tiefere arithmetische Lesart besitzt,'."\n".
                      'als in ihrer bloßen von-Neumann-Darstellung sichtbar ist.'."\n".
                      ''))),
 
                  array( 'text', array( text => array(
                    'Im Nachhinein ergibt sich daraus auch eine \jump{OM:SupNum:ZFC-Modellkonstruktion}{Fundierung der Superial-Zahlen},'."\n".
                    'die innerhalb einer ZFC-intern definierbaren Struktur formuliert wird.'."\n".
                    'Es handelt sich dabei nicht um einen Zirkelschluss, denn der Beweis ist zwar'."\n".
                    'durch die Struktur der Superial-Zahlen inspiriert, setzt die Superial-Zahlen selbst'."\n".
                    'aber nicht voraus.'."\n",
                      'Der folgende Beweis ist nicht als Erweiterung der ZFC-Mengenlehre'."\n".
                    'oder als Veränderung der klassischen Ordinalarithmetik zu verstehen.'."\n".
                    'Vielmehr wird innerhalb einer in ZFC definierbaren Primexponentenstruktur'."\n".
                    'eine kanonische Strukturidentifikation freigelegt:'."\n".
                    'Die vollständige Induktion \lm{ ω } kann nicht nur als Zählstruktur der natürlichen Zahlen,'."\n".
                    'sondern zugleich als kanonischer Zahlenwert des vollständigen Einheits-Primexponentenprodukts der endlichen Primzahlen verstanden werden.'."\n".
                    'Die kanonische Identifikation'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => ''/* 'SN.PP' */, equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  ω  \equiv_{kan}  ω\overline{\#}  }',
                                          label_text => '', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    'bezeichnet daher keine willkürliche neue Rechenregel,'."\n".
                    'sondern eine Identifikation zweier in ZFC beschreibbarer Erzeugungsstrukturen:'."\n".
                    'der additiv-zählenden Struktur der natürlichen Zahlen und der multiplikativ-primexponentiellen Struktur'."\n".
                    'aller endlichen Primzahlen.'."\n".
                    'Nach Vereinbarung schreiben wir dafür abkürzend \lm{ ω = ω\overline{\#} }.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>

                'Ursprung der Vermutung', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Auf die Primzahlprodukt-Vermutung bin ich durch das Untersuchen der'."\n".
                    '\jump{OM:SupNum:Eigenschaften:StrukturVonS}{Struktur der Superial-Zahlen} gestoßen.'."\n".
                    'Den Ansatz zu dieser Vermutung finden wir im Abschnitt \italic{›\jumpname{OM:SupNum:Eigenschaften:StrukturVonS:AusgangspunktPrimzahlproduktVerm}‹},'."\n".
                    'wo wir uns schon mit der Struktur von \lm{ \s } beschäftigt haben.'."\n".
                    'Zum Verständnis legen wir ihn noch einmal dar.'."\n".
                    ''))),
                  array( 'text', array( text => array(
                    'Schauen wir uns das Zählen der'."\n".
                    '\jump{OM:SupNum:Algebraische-Grundlagen:NatuerlicheSZ}{natürlichen Superial-Zahlen} an:'."\n".
                    'Beim Zählen der natürlichen Superial-Zahlen von Null bis ausschließlich \lm{ \s }'."\n".
                    'innerhalb der ganzen Superial-Zahlen'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  a \cdot \s + z  \in  [ 0, \s [_{\mathbb{S}_{\Z}}  }'),
                    ))),
                  array( 'text', array( text => array(
                    'werden endliche'."\n".
                    '\jump{OM:SupNum:Sinnvolle-Koeffizienten-Superial-Zahlen}{sinnvolle Koeffizienten der Superial-Zahlen}'."\n".
                    '– alle \jump{OM:SupNum:Algebraische-Koeffizienten-Vermutung}{reell algebraischen Zahlen}\footnote{\const{SupNum_g_footnote_text_AlgebraischeZahl}}'."\n".
                    'von Null bis einschließlich Eins –'."\n".
                    'als Koeffizienten des Aktual-Unendlichen Summanden \lm{ a \cdot \s } mitgezählt:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  [ 0, \s [_{\mathbb{S}_{\Z}}  =  \\\ \quad *\{  r  ~\middle|~  *( \forall a \in [ 0, 1 ]_{\mathbb{A}_{\R}} *) *( \forall n \in \mathbb{N} *) *( \forall z \in \mathbb{Z} *) *( \forall z^{-} \in \mathbb{Z}^{-} *)  \\\ \qquad\qquad\quad *[  r  =  \begin{cases} n  &  \text{ falls } a = 0  \\\\  a \cdot \s + z  &  \text{ falls } 0 < a < 1  \\\\  \s + z^{-}  &  \text{ falls } a = 1  \end{cases}  *]  *\}  }'),
                    ))),
                  array( 'text', array( text => array(
                    'Die sich ergebende Menge ist entsprechend in'."\n".
                    'Formel \jumpname{OM:SupNum:Ableitungen-Integrale:Integration:Equ-Intervall-Menge-0-bis-x-superial-kleiner-ganzer-Zahlen-normiert}'."\n".
                    'aufgezählt, wenn wir dort \lm{ x = 1 } setzen.'."\n",
                      'Dabei laufen die endlichen ganzen Zahlen im endlichen Summanden \lm{ z } für jedes \lm{ a } mit \lm{ 0 < a < 1 }'."\n".
                    'immer wieder vollständig durch.'."\n".
                    'Für \lm{ a = 0 } laufen die endlichen ganzen Zahlen durch alle \lm{ n \in \mathbb{N} }.'."\n".
                    'Für \lm{ a = 1 } laufen die endlichen ganzen Zahlen durch alle negativen \lm{ z^{-} \in \mathbb{Z}^{-} }.'."\n",
                      'Wir wollen nun die \jump{OM:SupNum:Algebraische-Grundlagen:Erzeugungsanzahl}{Erzeugungsanzahl} '."\n".
                    'aller reell algebraischen Zahlen von Null bis ausschließlich Eins berechnen.'."\n".
                    'Wir wissen nach Definition der natürlichen Superial-Zahlen: die Erzeugungsanzahl'."\n".
                    'des Intervalls von Null bis ausschließlich \lm{ \s } entspricht der Anzahl der Vorgänger von \lm{ \s }:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \overline{\#} [ 0, \s [_{\mathbb{S}_{\Z}}  =  \s  }'),
                    ))),
                  array( 'text', array( text => array(
                    'Diese Zahl ist gleich der Anzahl der Zählschritte einschließlich der Null,'."\n".
                    'also alle endlichen Zählschritte zusammengefasst.'."\n".
                    'Wenn wir die rein negativen Zählschritte direkt vor erreichen von \lm{ \s } vor die Null verlegen,'."\n".
                    'dann haben wir für \lm{ a = 0 } genauso \lm{ 2 ω } Zählschritte, wie für alle \lm{ 0 < a < 1 }.'."\n".
                    'Die Zählschritte für \lm{ a = 1 } fallen so komplett weg.'."\n".
                    'Demnach haben wir für alle reell algebraischen Koeffizienten im aktual unendlichen Produkt \lm{ a \cdot \s }'."\n".
                    'mit \lm{ a \in \lbrack 0, 1 \lbrack_{\mathbb{A}_{\R}} } jeweils \lm{ 2 ω } Zählschritte.'."\n".
                    'Also müssen die Zählschritte rein in \lm{ \lbrack 0, 1 \lbrack_{\mathbb{A}_{\R}} },'."\n".
                    'ohne Berücksichtigung der endlichen Schritte, der Erzeugungsanzahl'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \overline{\#} [ 0, 1 [_{\mathbb{A}_{\R}}  =  \frac{ \overline{\#} [ 0, \s [_{\mathbb{S}_{\Z}} }{ \overline{\#} \mathbb{Z} }  =  \frac{ \s }{ 2 ω }  }',
                                          label_text => '\jumpname{OM:SupNum:Eigenschaften:StrukturVonS:Equ-Anzahl-sinnvolle-Koeffizienten-Null-bisOhne-Eins}', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    'gleich sein;'."\n".
                    'dem Verhältnis der Erzeugungsanzahl der Zählschritte der natürlichen Superial-Zahlen von Null bis ausschließlich \lm{ \s }'."\n".
                    'zur Erzeugungsanzahl der Zählschritte der endlichen ganzen Zahlen.'."\n",
                      'Diese Erzeugungsanzahl muss eine aktual unendliche positive ganze Zahl sein.'."\n".
                    'Das können wir mit Hilfe der \jump{OM:BiOrd:Einleitung:NeueEinsichten:Equ-Def-N-unendlich}{Menge \lm{ \mathbb{N}_\infty }}'."\n".
                    'zum Ausdruck bringen:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \frac{ \s }{ 2 ω }  \in  \mathbb{N}_{\infty}  }'),
                    ))),
                  array( 'text', array( text => array(
                    'Die Erzeugungsanzahl einer Menge berechnet sich aus'."\n".
                    'den Erzeugungspositionen beziehungsweise der Erzeugungskombinatorik der Menge.'."\n".
                    ''))),
                      
                  array( 'text', array( Shape => 'italic', text => array(
                      'Dabei bezeichnet \lm{ \overline{\#}I } hier ausdrücklich keine Cantor-Mächtigkeit'."\n".
                      'und kein Kardinalzahlzeichen.'."\n".
                      'Gemeint ist die Erzeugungsanzahl innerhalb der superialen Erzeugungsstruktur.'."\n".
                      'Die klassische Kardinalität reeller Intervalle bleibt davon unberührt.'."\n".
                      ''))),
 
                  array( 'text', array( text => array(
                    'Die vorgenannte Ganzzahligkeit bedingt, dass alle Primzahlen des Primexponentenprodukts'."\n".
                    'von \lm{ 2 ω } auch in \lm{ \s } vorkommen müssen, wenn sie existieren.'."\n".
                    'Und wir wissen auch, dass \lm{ \s } unendlich viel größer als \lm{ ω } ist,'."\n".
                    'denn nach unseren Erkenntnissen aus dem Kapitel \italic{›\jumpname{OM:SupNum:Eigenschaften:StrukturVonS}‹} steht'."\n".
                    '\lm{ \s } für die Erzeugungsanzahl der sinnvollen Koeffizienten der Superial-Zahlen und \lm{ ω } für'."\n".
                    'die vollständige induktive Erzeugungsanzahl der natürlichen Zahlen.'."\n",
                      'Wir vergleichen hierbei aber nicht die Mächtigkeit\footnote{\const{SupNum_g_footnote_text_Maechtigkeit}}'."\n".
                    'der Menge der sinnvollen Koeffizienten und die Mächtigkeit der natürlichen Zahlen,'."\n".
                    'wobei es diesbezüglich darum ginge, ob sich zwei Mengen bidirektional aufeinander abbilden lassen.'."\n".
                    'Sondern wir meinen hier die kombinatorische Erzeugung von Elementen der unendlich großen Menge der sinnvollen Koeffizienten'."\n".
                    'im Verhältnis zur vollständigen Induktion bei der Erzeugung der Menge der natürlichen Zahlen.'."\n",
                      'Die unendlich viel größere Erzeugungskombinatorik drücken wir mit dem Symbol \lm{ \overset{\infty}{\ggg} } aus:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \s  \;\;\;\overset{\infty}{\ggg}\;\;\;  ω  }'),
                    ))),
                  array( 'text', array( text => array(
                    'Im Folgenden können wir dies klar erkennen,'."\n".
                    'denn \lm{ \s } ist durch folgendes Primexponentenprodukt beziehungsweise Primzahl-Flächenprodukt definiert:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \s  :=  *( ω\overline{\#} *)_{\#}^{ω}  =  \displaystyle *( \prodx_{p \in \mathbb{P}}  p *)_{\#}^{ω}  =  \displaystyle \prodx_{p \in \mathbb{P}}  p^{ω}  }',
                                          label_text => '\jumpname{OM:SupNum:ZFC-Modellkonstruktion:Vortext:Equ-s-ueber-P-omega}', label_incr => false),
                      array( display => 'on',  latex => '{  \s  :=  (2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdot 17 \cdot 19 \cdot 23 \cdot \cdots )_{\#, 1} \\\ \qquad\;\;\, \cdot ( 2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdot 17 \cdot 19 \cdot 23 \cdot \cdots )_{\#, 2} \\\ \qquad\;\;\, \cdot ( 2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdot 17 \cdot 19 \cdot 23 \cdot \cdots )_{\#, 3} \\\ \qquad\;\;\, \;\;\;\; \vdots \\\ \qquad\;\;\, \cdot ( 2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdot 17 \cdot 19 \cdot 23 \cdot \cdots )_{\#, n \in \mathbb{N}} \\\ \qquad\;\;\, \;\;\;\; \vdots  }',
                                          label_text => '\jumpname{OM:SupNum:Sinnvolle-Koeffizienten-Superial-Zahlen:RationaleZahlenSinnvolleKoeffizienten:Equ-s-gleich-Primzahl-Flae-Prod}', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    '\const{SupNum_g_text_ZFCkonform}'."\n",
                      'Da, wie oben geschildert, alle Primzahlen des Primexponentenprodukts von \lm{ 2 ω } auch in \lm{ \s } vorkommen müssen,'."\n".
                    'muss \lm{ 2 ω }, und somit auch \lm{ ω }, ein Teil des Primzahl-Flächenprodukts sein.'."\n".
                    'Und dieses Teilprodukt muss einen unendlich großen Wert haben.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:omega-kann-nicht-einer-der-unendlich-grossen-Primzahltuerme', text =>
                      
                '\lm{ ω } kann nicht einer der unendlich großen Primzahltürme des Primzahl-Flächenprodukts sein', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Nun können wir als erstes überlegen, ob es sich um einen der Primzahltürme handeln könnte:'."\n".
                    'Die unendlich große Primzahl-Potenz mit der kleinsten Basis in \lm{ \s } ist \lm{ 2_{\#}^ω }.'."\n".
                    'Wenn wir berücksichtigen, dass ja oben \lm{ \s } durch \lm{ 2 ω } geteilt wird und wir den Faktor \lm{ 2 } schon mal aus'."\n".
                    'der unendlichen Potenz von \lm{ 2 } entfernen, ergibt sich immer noch \lm{ 2_{\#}^{ω-1} }, wobei \lm{ ω - 1 } als'."\n".
                    '\jump{OM:BiOrd:Home}{Biordinalzahl} definiert ist.'."\n".
                    ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Nun ist es offensichtlich, dass \lm{ 2_{\#}^{ω-1} } ungleich und sogar sehr viel größer als \lm{ ω } ist:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  2_{\#}^{ω - 1}  \neq  ω  }'),
                      array( display => 'on',  latex => '{  2_{\#}^{ω - 1}  \;\;\;\overset{\infty}{\ggg}\;\;\;  ω  }'),
                      array( display => 'on',  latex => '{  \Rightarrow  *( \forall p \in \mathbb{P} *)  *[  p_{\#}^{ω}  \;\;\;\overset{\infty}{\ggg}\;\;\;  ω  *]  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Dies gilt dann auch für alle Potenzen dieser Größenordnung endlicher Primzahlen.'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'text', array( text => array(
                    'Somit kommt keine Primzahl der Potenz \lm{ p_{\#}^ω }, also eine Spalte des Primzahl-Flächenprodukts,'."\n".
                    'als unendlich großer Primexponentenanteil von \lm{ \s }, der \lm{ ω } gleichen kann, in Frage.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Wir-vermuten-omega-ist-Produkt-aller-endlichen-Primzahlen', text =>
                      
                'Wir vermuten, \lm{ ω } ist das vollständige Einheits-Primexponentenprodukt aller endlichen Primzahlen', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Eine Möglichkeit, die noch bleibt, ist, dass \lm{ ω } dem aktual unendlichen Primexponentenprodukt aller'."\n".
                    'endlichen Primzahlen gleich ist, also einer Zeile des Primzahl-Flächenprodukts:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  ω  ?\equiv_{kan}  ω_{\forall p}  :=  (2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdot 17 \cdot 19 \cdot 23 \cdot \cdots)_{\#}  }',
                                          label_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-ist-Produkt-aller-endlichen-Primzahlen', label_text => '\name{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-ist-Produkt-aller-endlichen-Primzahlen}', label_incr => true),
                      array( display => 'on',  latex => '{  \Rightarrow  \s  :=  *( 2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdot 17 \cdot 19 \cdot 23 \cdot \cdots *)_{\#}^{ω}  \\\ \qquad\quad\;\;\;  =  *( ω_{\forall p} *)_{\#}^{ω}  ?\equiv_{kan}  ω^{ω}  }',
                                          label_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-s-Fragezeichen-ist-omega-hoch-omega', label_text => '\name{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-s-Fragezeichen-ist-omega-hoch-omega}', label_incr => true),
                    ))),
                  array( 'text', array( text => array(
                    'Stimmt unsere Vermutung, dann ist \lm{ \s } das Gleiche wie \lm{ ω } hoch \lm{ ω }.'."\n",
                      'An dieser Stelle sind wir nicht ganz sicher, ob wirklich alle endlichen Primzahlen in \lm{ ω } stecken oder'."\n".
                    'auch, welche endlich oft mehrfach vorkommen.'."\n".
                    'Auch, wenn dies der einfachste Fall scheint, haben wir keinen Hinweis, warum eine der Primzahlen nicht fehlen oder doch mehrfach sein könnte.'."\n".
                    'Außer, dass vielleicht die \lm{ 2 } an \lm{ ω } fehlen könnte, weil sie in \lm{ 2 ω } wieder separat hinzu kommt.'."\n",
                      'Die Eigenschaft von \lm{ ω } allerdings, mit gutem Recht, soweit wir wissen, in ihrer Mengendarstellung genau so viele gerade wie ungerade Zahlen zu enthalten, steht dem gegenüber.'."\n".
                    'Sie liefert einen Grund, dass \lm{ ω } durch \lm{ 2 } teilbar sein sollte.'."\n".
                    'Allgemein ist die Teilbarkeit von \lm{ ω } durch jede endliche Primzahl \lm{ p \in \mathbb{P} } die Voraussetzung'."\n".
                    'für das Homogenitätsaxiom der \jump{OM:SupNum:Algebraische-Grundlagen:Erzeugungsanzahl}{Erzeugungsanzahl}:'."\n".
                    '\lm{ \overline{\#}_{\mathrm{erz}}(p \mathbb{N}) = \tfrac{ω}{p} } ist nur dann ganzzahlig, wenn \lm{ p \mid ω }.'."\n",
                      'Wie können wir nun das Wissen schöpfen, dass alle endlichen Primzahlen genau ein Mal im Produkt vorkommen müssen?'."\n",
                      'Wir können unsere Vermutung plausibel machen, und schließlich auch beweisen, wenn wir erkennen, dass sowohl das vollständige Zählen'."\n".
                    'als auch das vollständige Einheits-Primexponentenprodukt aller endlichen Primzahlen das Raster der endlichen natürlichen Zahlen beschreiben.'."\n",
                    ''))),
                  array( 'text', array( text => array(
                    'Wir beginnen damit, zwei Möglichkeiten zu beleuchten,'."\n".
                    'die Unendlichkeit der endlichen natürlichen Zahlen zu zeigen.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>

                'Zwei Arten die Unendlichkeit der endlichen natürlichen Zahlen zu beweisen', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Der \jump{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Satz-des-Euklid}{›Satz des Euklid‹}\footnote{\const{SupNum_g_footnote_text_SatzDesEuklid}}'."\n".
                    'beweist, dass die Primzahlen in den unendlich vielen natürlichen Zahlen nicht enden, sondern es auch unendlich viele endliche Primzahlen gibt.'."\n",
                      'Wenn wir verstehen, dass der ›Satz des Euklid‹ ebenso beweist,'."\n".
                    'dass die endlichen natürlichen Zahlen nicht enden, dann können wir erkennen,'."\n".
                    'welche Bedeutung dieser Satz und das Zentrum seines Beweises für die natürlichen Zahlen hat.'."\n",
                      'Es gibt also mindestens zwei Arten die Unendlichkeit der endlichen natürlichen Zahlen zu beweisen:'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                  'Beweis durch Zählen', subline =>
                    '')),
                  array( 'text', array( text => array(
                    'Einmal können wir die Unendlichkeit der endlichen natürlichen Zahlen durch das Zählen beweisen.'."\n".
                    'Dieser Beweis gelingt mittels der vollständigen Induktion\footnote{\const{BiOrd_g_footnote_text_VollstaendigeInduktion}},'."\n".
                    'die durch das von-Neumann-Ordinal\footnote{\const{BiOrd_g_footnote_text_Ordinalzahl}} \lm{ ω } symbolisiert wird,'."\n".
                    'auf Basis des Zählatoms Eins, ausgehend von der Null.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                  'Beweis durch die Primfakultät und die Phasenverschiebung um \lm{ \pm 1 }', subline =>
                    '')),
                  array( 'text', array( text => array(
                    'Und ein weiteres Mal können wir die Unendlichkeit der endlichen natürlichen Zahlen mittels der Primfakultät\footnote{\const{SupNum_g_footnote_text_Primorial}}'."\n".
                    'und der Phasenverschiebung um \lm{ \pm 1 } beweisen.'."\n".
                    'Dieser Beweis gelingt auf Basis der Multiplikationsatome der Primzahlen und des Zählatoms Eins, ausgehend von der Eins,'."\n".
                    'wie es nachfolgend im ›Satz des Euklid‹ beschrieben ist.'."\n".
                    'Denn sein Beweis basiert auf der Primfakultät, also auf dem Primorial\footnote{\const{SupNum_g_footnote_text_Primorial}},'."\n".
                    'welche immer weiter potenziell ins Unendliche vorangetrieben wird und sich damit immer weiter'."\n".
                    'dem Produkt aller Primzahlen aus Formel \jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-ist-Produkt-aller-endlichen-Primzahlen}'."\n".
                    'nähert.'."\n",
                      'Im Produkt der Primfakultät \lm{ p\# } sind alle endlichen Primzahlen, von der Zwei bis zu einer größten \lm{ p }, enthalten.'."\n".
                    'Die größte wird dann im Beweis immer größer, bis ins Unendliche.'."\n".
                    'Ausschließlich mit diesem vollständigen Produkt funktioniert der Beweis und nicht, wenn irgendeine Primzahl'."\n".
                    'im Produkt fehlt.'."\n",
                      'Da aufgrund des ›Fundamentalsatzes der Arithmetik‹\footnote{\const{SupNum_g_footnote_text_FundamentalsatzDerArithmetik}}'."\n".
                    'alle natürlichen Zahlen größer als Eins entweder selber Primzahlen sind oder sich in Primfaktoren zerlegen lassen,'."\n".
                    'erzeugt darüber die immer größer werdende Primfakultät indirekt alle natürlichen Zahlen größer als Eins,'."\n".
                    'bis ins Unendliche, weil sie genau das Raster vorgibt, auf dem diese liegen.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                  'Hohe Plausibilität der Primzahlprodukt-Vermutung', subline =>
                    '')),
                  array( 'text', array( text => array(
                    'Es liegt demnach nahe, dass das später definierte vollständige Einheits-Primexponentenprodukt aller endlichen Primzahlen'."\n".
                    'das Teilprodukt von \lm{ \s } ist, dass später mit \lm{ ω } kanonisch identifiziert werden kann.'."\n".
                    'Es gibt so gesehen keinen Grund, warum eine der Primzahlen in dem Produkt mehrfach vorkommt'."\n".
                    'und wenn eine fehlt, funktioniert der Zusammenhang offenbar nicht mehr.'."\n".
                    'Womit wir noch keinen Beweis für die Primzahlprodukt-Vermutung haben,'."\n".
                    'sie aber eine starke Plausibilität erhält.'."\n",
                      'Genau diesen prinzipiellen Zusammenhang zeigen wir nachfolgend'."\n".
                    'und nutzen dazu die vorstehende Einsicht in modifizierter Form für den Beweis.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Satz-des-Euklid', text =>
                      
                'Zum ›Satz des Euklid‹', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Der Beweis des ›Satz des Euklid‹'."\n".
                    'zeigt, dass die Primzahlen endlicher Größe nicht enden.'."\n",
                      'Ich gebe diesen Beweis nachfolgend in Kurzform wieder.'."\n".
                    'Dabei werde ich ihn etwas modifizieren, damit er zu den von uns gesuchten Eigenschaften am besten passt und'."\n".
                    'wir ihn gut weiterverwenden können:'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                  'Beweis, dass es unendlich viele Primzahlen im Endlichen gibt', subline =>
                    '')),
                  array( 'text', array( text => array(
                    'Definition der Primzahlen im Endlichen:\footnote{Vgl. \cite{Lorenz:EuklidsElemente:1781}, Buch Ⅶ, Der 11. Satz, S. 121. \\\\ Vgl. \cite{Lorenz:EuklidsElemente:1781}, Buch Ⅸ, Der 20. Satz, S. 160. \\\\ Internet: \\\\ Vgl. \cite{wiki:Primzahl:2021}.}'."\n"))),
                      
                  array( 'text', array( Shape  => 'quote', text => array(
                        'Die Primzahlen sind innerhalb der Menge \lm{ \mathbb{N} } der natürlichen Zahlen dadurch charakterisiert, dass jede von ihnen genau zwei natürliche Zahlen als Teiler hat.'."\n"),
                        addtext => '\footnote{Internet: \\\\ \cite{wiki:Primzahl:2021}, Eigenschaften von Primzahlen.}')),
                      
                  array( 'text', array( text => array(
                    'Nach dieser Definition sind Null und Eins keine Primzahlen.'."\n",
                      'Dass es unendlich viele Primzahlen im Endlichen gibt, können wir durch die Schlussfolgerungskette des folgenden Beweises erkennen,\footnote{Vgl. \cite{Lorenz:EuklidsElemente:1781}, Buch Ⅸ, Der 20. Satz, S. 160. \\\\ Internet: \\\\ Vgl. \cite{wiki:Primzahl:2021}, Größte bekannte Primzahl.}'."\n".
                    'wenn wir die Primfakultät von \lm{ p } mit \lm{ p\# } berechnen:'."\n".
                    ''))),
                  array( 'bulletlist', array( bullet_ary => array(
                        'Bilde die Primfakultät einer bekannten Primzahl, das Produkt aller Primzahlen kleiner und einschließlich dieser Primzahl: \lm{ p\# }',
                        'Addiere Eins dazu oder ziehe Eins ab: \lm{ p\# \pm 1 }',
                        '\lm{ p\# \pm 1} ist nicht durch eine der Primzahlen in \lm{ p\# } ganzzahlig teilbar.',
                        '\lm{ p\# \pm 1} kann daher entweder nur selber eine Primzahl sein, die dann größer als \lm{ p } ist, oder ihr Primzahlprodukt enthält ausschließlich Primzahlen – mindestens zwei Stück –, die nicht in \lm{ p\# } enthalten sind und damit größer als \lm{ p } sein müssen. ',
                        'Alle Primzahlen, durch die \lm{ p\# \pm 1} teilbar ist, sind damit größer als \lm{ p }.',
                        'Es gibt also immer eine Primzahl, die größer ist als jede gegebene Primzahl \lm{ p }, womit die Menge der endlichen Primzahlen nicht endet.',
                    ))),
                  array( 'text', array( text => array(
                    'Es gibt in den endlichen natürlichen Zahlen demnach bewiesenermaßen unendlich viele Primzahlen.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                  'Besondere Rolle der Primfakultät', subline =>
                    '')),
                  array( 'text', array( text => array(
                    'Die Primfakultät spielt im ›Satz des Euklid‹ die zentrale Rolle.'."\n",
                      'Zum einen sammelt sie alle Primzahlen bis einschließlich \lm{ p } lückenlos in ihrem Produkt \lm{ p\# } ein.'."\n".
                    'Zum anderen erlaubt sie über ihre doppelte Variation um plus-minus Einen \lm{ p\# \pm 1 } Aussagen über weitere Primzahlen,'."\n".
                    'die noch nicht in ihrem Produkt enthalten sind und fungiert so quasi auch als Konstruktor:'."\n",
                      'Entweder sind \lm{ p\# - 1 } und/oder \lm{ p\# + 1 } selber schon größere Primzahlen als \lm{ p }'."\n".
                    'oder es gibt zwischen \lm{ p } und \lm{ p\# - 1 }, also in der \jump{OM:SupNum:Algebraische-Grundlagen:Formalien:Intervall-Menge}{Intervall-Menge}'."\n".
                    '\lm{ \rbrack p, p\# - 1 \lbrack_\mathbb{N} }, mindestens zwei oder vier oder gar mehr weitere Primzahlen,'."\n".
                    'die in der Primfaktorzerlegung\footnote{\const{SupNum_g_footnote_text_Primfaktorzerlegung}} von \lm{ p\# - 1 } und/oder \lm{ p\# + 1 } stecken.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                      
                'Ansatz: Das passende Verständnis zum Beweis unserer Vermutung', subline =>
                  'Eine Perspektivenfindung')),
                  array( 'text', array( text => array(
                    'Wir nutzen folgende Erkenntnis für unseren Ansatz:'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Lemma1', text =>
                  'Lemma 1: Primfaktorinterval', subline =>
                    '')),

                  array( 'text', array( Shape => 'italic', text => array(
                        '\\\\'."\n".
                        'Alle natürlichen Zahlen \lm{ n \ge 2 }, die kleiner als eine bestimmte Primzahl \lm{ p } sind, lassen sich aus einem Produkt der Primzahlen bilden,'."\n".
                        'die kleiner als \lm{ p } sind.'."\n".
                        ''))),

                  array( 'text', array( Shape => 'derivation', intent => '0em', text => array(
                        'Oder andersherum gesagt:'."\n".
                        ''))),

                  array( 'text', array( Shape => 'italic', text => array(
                        'Lässt sich eine natürliche Zahl \lm{ n \ge 2 } nicht aus einem Produkt von Primzahlen bilden, die kleiner sind als sie selber, dann ist es eine neue Primzahl.'."\n",
                          '\\\\'."\n".
                        ''))),

                  array( 'headline', array( headlineTag => 'h5', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                  'Beweis', subline =>
                    '')),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Nach dem ›Fundamentalsatz der Arithmetik‹ ist jede natürliche Zahl \lm{ n \ge 2 } entweder selber eine Primzahl oder'."\n".
                      'besteht aus einem Produkt von Primzahlen, die allesamt kleiner sein müssen als sie selber.'."\n",
                        'Damit müssen alle natürlichen Zahlen \lm{ n \ge 2 }, die kleiner als eine bestimmte Primzahl \lm{ p } sind,'."\n".
                      'entweder selber eine Primzahl kleiner \lm{ p } sein oder aus Primfaktoren bestehen, die kleiner als \lm{ p } sind.  \lm{ \qqed }'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'text', array( text => array(
                    'Nun finden wir heraus, wie wir diese Erkenntnis in Verbindung mit dem ›Satz des Euklid‹ für unseren Beweis nutzen können.'."\n".
                    'Dies tun wir, indem wir daraus sowohl die Menge der endlichen Primzahlen konstruieren als auch die der endlichen natürlichen Zahlen rekonstruieren.'."\n".
                    'Diese neue Mengenkonstruktion der endlichen Primzahlen sowie die durch sie ermöglichte Rekonstruktion der natürlichen Zahlen'."\n".
                    'und im Besonderen die sich daraus ergebenden Entsprechungen können wir für unseren Beweis ins Aktual-Unendliche fortsetzen.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>

                'Unser Einstieg über die Primfakultät', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Berechnen wir Beispielhaft das Produkt der endlichen Primzahlen von den kleinsten Primfaktoren her mit der Primfakultät \lm{ p\# },'."\n".
                    'dann wird deutlich, dass es schnell sehr viel größer wird, als die größte in ihm vorkommende Primzahl:\footnote{\const{SupNum_g_footnote_text_PrimorialWikiWerte}}'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  2\#  =  2  }'),
                      array( display => 'on',  latex => '{  3\#  =  6  }'),
                      array( display => 'on',  latex => '{  5\#  =  30  }'),
                      array( display => 'on',  latex => '{  7\#  =  210  }'),
                      array( display => 'on',  latex => '{  11\#  =  2310  }'),
                      array( display => 'on',  latex => '{  13\#  =  30030  }'),
                      array( display => 'on',  latex => '{  17\#  =  510510  }'),
                      array( display => 'on',  latex => '{  19\#  =  9699690  }'),
                      array( display => 'on',  latex => '{  23\#  =  223092870  }'),
                      array( display => 'on',  latex => '{  \vdots  }',
                                          label_text => '', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    'Im Angesicht dieser Wertzuordnung erscheint es eher undurchsichtig,'."\n".
                    'was die Primfakultät mit der Anzahl von aufeinanderfolgenden'."\n".
                    'natürlichen Zahlen in einer Menge zu tun hat.'."\n".
                    'Dies werden wir nachfolgend schrittweise erhellen.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>

                'Die Anzahl von aufeinanderfolgenden natürlichen Zahlen in einer endlichen Menge', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Die Ordinalzahlen\footnote{\const{BiOrd_g_footnote_text_Ordinalzahl}}'."\n".
                    'definieren die Anzahl der aufeinanderfolgenden natürlichen Zahlen in endlichen und unendlichen Mengen.'."\n".
                    'Sie identifizieren und symbolisieren dabei den Wert der Anzahl der Elemente bestimmter Mengen,'."\n".
                    'deren Struktur dafür fest definiert ist, mit den Mengen selbst.'."\n",
                      'Nach Formel \jumpname{OM:BiOrd:Einleitung:Vortext:Equ-n-gleich-Menge-Null-bis-n-minus-Eins} finden wir dort für die Anzahl \lm{ n } der Elemente in einer endlichen Menge aufeinanderfolgender natürlicher Zahlen:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  n  :=  *\{ 0, 1, 2, \cdots , n - 1 *\}  }',
                                          label_text => '\jumpname{OM:BiOrd:Einleitung:Vortext:Equ-n-gleich-Menge-Null-bis-n-minus-Eins}', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    'Jede natürliche Zahl \lm{ n } steht demnach für eine lückenlose Menge ihrer Vorgängerzahlen von der Null an.'."\n",
                      'Die Anzahl der Elemente einer Menge scheint hier mit dem nächst größeren Element \lm{ n } als das größte Element der Menge \lm{ n - 1 } gleichgesetzt.'."\n".
                    'Bei näherer Betrachtung müssen wir aber feststellen, dass diese Perspektive nicht weit trägt.'."\n".
                    'Denn schon bei der Null, der leeren Menge, funktioniert sie nicht, weil es kein größtes Element in der leeren Menge gibt.'."\n",
                      'Die aktual unendliche Anzahl aller Elemente der Menge \lm{ \mathbb{N} } der endlichen natürlichen Zahlen wird als die'."\n".
                    'Anzahl der Schritte der vollständigen Induktion\footnote{\const{BiOrd_g_footnote_text_VollstaendigeInduktion}} verstand'."\n".
                    'und wie folgt als \lm{ ω } definiert:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on', latex => '{  ω  :=  \mathbb{N}  =  *\{ 0, 1, 2, 3, 4, 5, \cdots *\}  }',
                                          label_text => '\jumpname{OM:BiOrd:Einleitung:Vortext:Equ-Def-omega-gleich-N}', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    'In der Menge \lm{ \mathbb{N} } ist nun keine größte Zahl mehr definiert und \lm{ ω }'."\n".
                    'ist somit auch nicht die größte Zahl in \lm{ \mathbb{N} } plus Eins.'."\n".
                    'Sogar finden wir in den Biordinalzahlen im Abschnitt \italic{›\jumpname{OM:BiOrd:Einleitung:NeueEinsichten:MehrGanzeZahlenVorOmega}‹},'."\n".
                    'dass sich noch ganze Zahlen zwischen den natürlichen Zahlen in \lm{ \mathbb{N} } und \lm{ ω } definieren lassen.'."\n",
                      'Wie können wir dies Interpretieren und aus welcher Perspektive passend betrachten?'."\n",
                    ''))),
                  array( 'text', array( text => array(
                    'Ich denke, es sollte noch eine weitere, für uns passende Art und Weise geben, Werte, die eine Anzahl natürlicher Zahlen'."\n".
                    'von der Null an beschreiben, mit einer Menge darzustellen;'."\n".
                    'mit einer Menge von Zahlen, die auf ihrer Primfaktorzerlegung,'."\n".
                    'oder allgemeiner auf ihrem Primexponentenprodukt, basieren: die Primturmmenge der Primturmzerlegung.'."\n",
                      'Diese Darstellung lässt sich daraufhin auf entsprechende Primturm-Spektren beziehungsweise Primturm-Raster des Ursprungswerts erweitern,'."\n".
                    'die sich für unseren Zweck als sehr hilfreich erweisen.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Primturmzerlegung', text =>

                'Definition: Die Primturmzerlegung', subline =>
                  'Eine auf Primzahlen basierende eineindeutige faktorielle Mengendarstellung der natürlichen Zahlen')),
                  array( 'text', array( text => array(
                    'Wie können wir die Primfaktorzerlegung jeder natürlichen Zahl eineindeutig in einer Menge darstellen?'."\n",
                      'Diese eineindeutige Darstellung ist nur durch eine Menge der Primzahltürme einer natürlichen Zahl möglich,'."\n".
                    'der \italic{Primturmmenge},'."\n".
                    'deren Berechnung wir \italic{Primturmzerlegung} nennen.'."\n".
                    'Denn eine Menge der reinen Primfaktoren des Primexponentenprodukts wäre nicht eindeutig, weil sie nicht die'."\n".
                    'Potenzen der Primzahlen berücksichtigte.'."\n",
                      'Nachfolgend definieren wir zunächst die Menge der Primzahlpotenzen des Primexponentenprodukts,'."\n".
                    'das wir für die Berechnung des Wertes beziehungsweise des Primexponentenobjekts der Primturmmenge'."\n".
                    'und der Elemente der Menge des späteren Primturm-Potenzrasters nutzen wollen.'."\n".
                    'Denn die Exponenten des Primexponentenprodukts gehen später bis ins Aktual-Unendliche.'."\n".
                    ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      '\lm{ E_{\infty} } ist eine Menge zugelassener ordinaler Exponenten mit \lm{ E_{\infty} \subset \mathbb{On} }.'."\n".
                      'Also setzen wir'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  E_{\infty}  :\subset  \mathbb{On}  }'),
                      array( display => 'on',  latex => '{  v_{p}( n )  :\in  E_{\infty}  \;\; ,  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'und damit ist \lm{ E_{\infty} } auch die Menge der existierenden \lm{ p }-adischen Primexponentenbewertungen \lm{ v_{p}( n ) }.'."\n",
                        'Hier bezeichnet \lm{ v_{p}( n ) } die Erweiterung der \lm{ p }-adischen Primexponentenbewertung.'."\n".
                      'Ihr Wertebereich ist nicht mehr nur \lm{ \mathbb{Z} }, sondern eine ordinal-arithmetisch erweiterte Wertstruktur,'."\n".
                      'in der \lm{ ω } als arithmetisierte Einheit der vollständigen Induktion auftritt.'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'text', array( text => array(
                    'Auch definieren wir den Wertebereich der Primexponentenprodukte, die wir untersuchen wollen.'."\n".
                    ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Sei \lm{ \mathbb{N}_{\infty,v_{p}} } die Teilmenge aus der \jump{OM:BiOrd:Einleitung:NeueEinsichten:Equ-Def-N-unendlich}{Menge der endlichen und aktual unendlichen natürlichen Zahlen \lm{ \mathbb{N}_\infty }}'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \mathbb{N}_{\infty,v_{p}}  :=  *\{  n \in \mathbb{N}_{\infty}  *|*  *( \forall p \in \mathbb{P} *) \\\ \qquad\qquad\qquad\qquad\qquad\;\; *[ v_{p}( n ) \; \text{existiert und} \; v_{p}( n ) \in E_{\infty} *]  *\}  \;\; ,  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'für die endliche oder aktual unendliche natürliche \lm{ p }-adische'."\n".
                      'Primexponentenbewertungen\footnote{\const{SupNum_g_footnote_text_PadischeBewertung}} existieren.'."\n".
                      'Wobei diese erweiterten Primexponentenbewertungen \lm{ v_{p}(n) } liefern,'."\n".
                      'in welcher Potenz die Primzahl \lm{ p } im Primexponentenprodukt \lm{ n } vorhanden ist.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Dabei ist \lm{ \le_{\infty,v_{p}} } die strukturelle Ordnung auf \lm{ \mathbb{N}_{\infty,v_{p}} }.'."\n".
                      'Die zugehörige geordnete bewertete Struktur sei'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \mathfrak{N}_{\infty,v_{p}}  :=  *( \mathbb{N}_{\infty,v_{p}} , \le_{\infty,v_{p}} , *( v_{p} *)_{p \in \mathbb{P}} *)  \;\; ,  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'welche die gewöhnliche Ordnung auf \lm{ \mathbb{N} } erweitert'."\n".
                      'und die aktual unendlichen Quotientenbereiche des in \lm{ \mathbb{N}_{\infty,v_{p}} } enthaltenen'."\n".
                      'vollständigen Einheits-Primexponentenprodukts aller endlichen Primzahlen \lm{ P_{ω} := (2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot \cdots)_{\#} } ordnet.'."\n",
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Die entscheidenden Ordnungseigenschaften sind:'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\bold{1. Erweiterung der endlichen Ordnung}'."\n",
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( \forall a, b \in \mathbb{N} *) *[  a \le_{\infty,v_{p}} b  \Leftrightarrow  a \le b  *]  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Damit bleibt die gewöhnliche Ordnung der endlichen natürlichen Zahlen unverändert.'."\n",
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\bold{2. Endliche Zahlen liegen unter aktual unendlichen Zahlen}'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( \forall a \in \mathbb{N} *) *( \forall x \in \mathbb{N}_{\infty,v_{p}} \setminus ω *) *[  a  \;\;\;<_{\infty,v_{p}}\;\;\;  x  *]  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Das entspricht der Definition der \jump{OM:BiOrd:Einleitung}{Biordinalzahlen}:'."\n".
                      'Aktual unendliche natürliche Zahlen liegen oberhalb jeder endlichen natürlichen Zahl.'."\n",
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\bold{3. Existenz der Quotienten und ihrer endlichen Vorgänger}'."\n",
                      'Seien'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  D_{\text{fin}}  :=  *\{  \prod_{ p \in F_{\text{fin}} } p  *|*  F_{\text{fin}} \subseteq \mathbb{P}, F_{\text{fin}} \; \text{endlich}  *\}  \;\; .  }',
                                          label_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-def-D-fin', label_text => '\name{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-def-D-fin}', label_incr => true),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Das leere Produkt mit Wert \lm{ 1 } ist erlaubt.'."\n",
                      'Zu jedem endlichen Divisor'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  d \in D_{\text{fin}}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'betrachten wir den reinen aktual unendlichen Quotienten'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \frac{ P_{ω} }{ d }  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Dieser Quotient ist ein reines Rasterelement des Primturm-Potenzrasters \lm{ \pr*( P_{ω} *) }.'."\n".
                      'Seine endlichen additiven Vorgänger'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( n \in \mathbb{N}_{>0} *) *[  \frac{ P_{ω} }{ d } - n  *]  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'leben dagegen im umgebenden geordneten Primexponenten-Termraum.'."\n".
                      'Dieser Termraum enthält neben den reinen Rasterelementen auch endliche additive Verschiebungen'."\n".
                      'solcher Rasterelemente.'."\n".
                      'Daher sind die Terme \lm{ \frac{ P_{ω} }{ d } − n } dort wohldefiniert.'."\n".
                      'Wie \bold{Unterlemma 6b} zeigen wird, gehören diese endlichen additiven Vorgänger'."\n".
                      'jedoch nicht zum reinen Primturm-Potenzraster.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Dann gilt für die Quotienten:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( \forall d \in D_{\text{fin}} *) *[  \frac{ P_{ω} }{ d }  \in  \mathbb{N}_{\infty,v_{p}}  *]  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Und für deren endliche Vorgänger:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \, *( \forall d \in D_{\text{fin}} *) *( \forall n \in \mathbb{N}_{>0} *) \\\ *[  0 \le_{\infty,v_{p}} \frac{ P_{ω} }{ d } - n  \Rightarrow  \frac{ P_{ω} }{ d } - n  \in  \mathbb{N}_{\infty,v_{p}}  *]  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Damit sichergestellt ist, dass die später verwendeten Lücken'."\n".
                      'im nachfolgend definierten Primturm-Potenzraster Elemente von \lm{ \mathbb{N}_{\infty,v_{p}} } sind.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\bold{4. Quotienten-Koinitialität}'."\n",
                      'Sei die Menge der endlichen Vorgänger der Quotienten'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \mathcal{L}\!*( P_{ω} *)  :=  *\{  \frac{ P_{ω} }{ d } - n  *|*  d \in D_{\text{fin}} , n \in \mathbb{N}_{>0} , 0 \le_{\infty,v_{p}} \frac{ P_{ω} }{ d } - n  *\}  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Für diese Vorgänger soll'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( \forall x \in \mathbb{N}_{\infty,v_{p}} \setminus ω *) *( \exists \ell \in \mathcal{L}\!*( P_{ω} *) *) *[  \ell  \;\;\;\le_{\infty,v_{p}}\;\;\;  x  *]  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'gelten.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Dies alles haben wir konkret festgelegt, damit unser späteres Lückenargument besser kontrollierbar ist.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\italic{Notationsvereinbarung:}'."\n".
                      'Auf \lm{ \mathbb{N}_{\infty,v_{p}} } bezeichnet \lm{ ≤ } im Folgenden stets'."\n".
                      'die Ordnung \lm{ \le_{\infty,v_{p}} } der Struktur \lm{ \mathfrak{N}_{\infty,v_{p}} }.'."\n".
                      'Ebenso ist jede Intervall-Menge \lm{ [a,b]_{\mathbb{N}_{\infty,v_{p}}} } bezüglich dieser Ordnung zu verstehen.'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Primturmzerlegung:X', text =>
                  'Primturmzerlegung', subline =>
                    '')),
                  array( 'text', array( text => array(
                    'Darauf aufbauend definieren wir die Primturmzerlegung.'."\n".
                    ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Sei \lm{ \pt(n) } die Menge der Primzahltürme der \lm{ n \in \mathbb{N}_{\infty,v_{p}} }'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \pt( n )  :=  \begin{cases}  *\{ 0 *\} ,  &  n = 0  \\\\  \varnothing \; ,  &  n = 1  \\\\  *\{ p^{v_{p}( n )} *|* p \in \mathbb{P} , 0 < v_{p}( n ) \in E_{\infty} *\} ,  &  n \geq 2  \end{cases}  }',
                                          label_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-def-pt-mit-vp', label_text => '\name{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-def-pt-mit-vp}', label_incr => true),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \pt( n )  :=  \begin{cases}  *\{ 0 *\} ,  &  n = 0  \\\\  \varnothing \; ,  &  n = 1  \\\\  *\{ p^{k} *|* p \in \mathbb{P} , k \in E_{\infty} , p^{k} \!\parallel\! n *\} ,  &  n \geq 2  \end{cases}  \;\; ,  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'einmal definiert über die erweiterte \lm{ p }-adische Primexponentenbewertung und einmal über die exakte Teilung,'."\n".
                      'dann ist diese Menge also die Menge der Primzahlen in der maximalen Potenz, die \lm{ n } noch ganzzahlig teilt,'."\n".
                      'oder sie enthält im Falle von Null nur die Null, also \lm{ *\{ 0 *\} }, oder ist im Falle von Eins die leere Menge \lm{ \varnothing }.'."\n",
                      'Die Null und die Eins werden hier berücksichtigt, weil wir die natürlichen Zahlen komplett abbilden wollen.'."\n".
                      'Der Parameter \lm{ n } und sein Funktionswert, seine Primturmzerlegung, entsprechen einander demnach eineindeutig,'."\n".
                      'da es zu jedem \lm{ n } genau eine jeweils andere \italic{Primturmmenge} gibt.'."\n",
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Die ersten Primturmmengen dieser Funktion sind'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \pt( 0 )  =  *\{ 0 *\}  }'),
                      array( display => 'on',  latex => '{  \pt( 1 )  =  \varnothing  }'),
                      array( display => 'on',  latex => '{  \pt( 2 )  =  *\{ 2 *\}  }'),
                      array( display => 'on',  latex => '{  \pt( 3 )  =  *\{ 3 *\}  }'),
                      array( display => 'on',  latex => '{  \pt( 4 )  =  *\{ 4 *\}  }'),
                      array( display => 'on',  latex => '{  \pt( 5 )  =  *\{ 5 *\}  }'),
                      array( display => 'on',  latex => '{  \pt( 6 )  =  *\{ 2, 3 *\}  }'),
                      array( display => 'on',  latex => '{  \pt( 7 )  =  *\{ 7 *\}  }'),
                      array( display => 'on',  latex => '{  \pt( 8 )  =  *\{ 8 *\}  }'),
                      array( display => 'on',  latex => '{  \pt( 9 )  =  *\{ 9 *\}  }'),
                      array( display => 'on',  latex => '{  \pt( 10 )  =  *\{ 2, 5 *\}  }'),
                      array( display => 'on',  latex => '{  \pt( 11 )  =  *\{ 11 *\}  }'),
                      array( display => 'on',  latex => '{  \pt( 12 )  =  *\{ 4, 3 *\}  }'),
                      array( display => 'on',  latex => '{  \vdots  }',
                                          label_text => '', label_incr => false),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'und so fort.'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'text', array( text => array(
                    'Was uns ein Gefühl für die Eineindeutigkeit beziehungsweise Bijektivität der Funktion gibt, die wir nun zeigen.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Lemma2', text =>
                  'Lemma 2: Primturmzerlegungs-Entsprechung', subline =>
                    '')),

                  array( 'text', array( Shape => 'italic', text => array(
                        '\\\\'."\n".
                        'Die Primturmmenge \lm{ \pt(n) } der Primturmzerlegung einer Zahl \lm{ n } entspricht dieser Zahl.'."\n".
                        'Das bedeutet, es gibt eine eineindeutige bijektive Abbildung\footnote{Vgl. \cite{Dedekind:WasSindUndWasSollenDieZahlen:1888}; § 3 Ähnlichkeit einer Abbildung, Unendliche Systeme (heute Mächtigkeit), Erklärung 26, S. 8-10; § 5 Das Endliche und Unendliche, Erklärung 64, S. 17-20. \\\\ Internet: \\\\ Vgl. \cite{wiki:BijektiveFunktion:2023}.}'."\n".
                        'zwischen \lm{ n } und \lm{ \pt(n) }.'."\n".
                        ''))),

                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  n  \widehat{=}  \pt(n)  }',
                                          label_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-n-entspricht-pt-n', label_text => '\name{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-n-entspricht-pt-n}', label_incr => true),
                    ))),
                  array( 'headline', array( headlineTag => 'h5', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                  'Beweis', subline =>
                    '')),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Nach dem ›Fundamentalsatz der Arithmetik‹ lässt sich jede endliche natürliche Zahl,'."\n".
                      'die größer oder gleich Zwei ist, eineindeutig in Primfaktoren zerlegen.'."\n".
                      'Diese Zerlegung entspricht eineindeutig der Primturmmenge jeder Zahl größer oder gleich Zwei.'."\n".
                      'Für aktual unendliche Parameter \lm{ n \in \mathbb{N}_{\infty,v_{p}} \setminus ω },'."\n".
                      'die Primexponentenprodukte sind, ist diese Darstellungsform per Definition gleich dem Primexponentenobjekt.'."\n".
                      'Die noch fehlenden Zahlen Null und Eins entsprechen eineindeutig noch nicht belegten, naheliegenden Mengen.'."\n".
                      'Die Null wird als Sonderfall durch \lm{ \{ 0 \} } repräsentiert.'."\n".
                      'Die Eins entspricht dem leeren Primexponentenprodukt und daher der leeren Primturmmenge \lm{ \varnothing }.'."\n",
                        'Damit ist die Funktion \lm{ \pt(n) } komplett bijektiv, also eineindeutig, und so eine Entsprechung.  \lm{ \qqed }'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'text', array( text => array(
                    'Die Primturmmenge nutzen wir, um sie zum Primturm-Spektrum beziehungsweise Primturm-Raster'."\n".
                    'der endlichen und aktual unendlichen natürlichen Zahlen zu erweitern.'."\n",
                      'Dafür macht es jedoch Sinn, zuvor eine abgewandelte Primfakultät zu definieren,'."\n".
                    'die uns ein Primexponentenprodukt der endlichen Primzahlen einer Menge berechnet.'."\n".
                    ''))),

                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:MengenPrimfakultaet', text =>

                'Definition: Die Mengen-Primfakultät', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Das später zu definierende Primturm-Potenzraster ist vom Ansatz des Beweises des ›Satz des Euklid‹'."\n".
                    'und vom ›\jump{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Lemma1}{Lemma 1: Primfaktorinterval}‹ inspiriert.'."\n".
                    'Es bietet uns dann, mit Hilfe der jetzt zu entwickelnden, abgewandelten Primfakultät,'."\n".
                    'eine neue Möglichkeit, die endlichen Primzahlen zu beschreiben.'."\n".
                    'Und mit dieser neuen Primzahlbeschreibung ergibt sich schließlich eine weitere Möglichkeit'."\n".
                    'die Menge der natürlichen Zahlen zu rekonstruieren, wie vorstehend angesprochen.'."\n".
                    'Das führt uns schließlich auch zum Beweis unserer Vermutung.'."\n",
                      'Dies alles erreichen wir über ein tieferes Verständnis, wie der Beweis des ›Satz des Euklid‹ funktioniert,'."\n".
                    'und über eine zu diesem Zweck als Primexponentenprodukt der Primzahlen einer Menge abgewandelten Primfakultät, mit der wir nun beginnen.'."\n".
                    ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Sei der \italic{Mengen-Primorial-Operator} \lm{ T\overline{\#} }, auch \italic{Mengen-Primfakultät} oder \italic{Mengen-Primexponentenprodukt} genannt,'."\n".
                      'der Operator, der alle Primzahlen in der Menge \lm{ T } in einem einpotenzigen Primexponentenprodukt multipliziert:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  T\overline{\#}  :=  \!\! \prodx_{ p \in T \cap \mathbb{P} }  \! p  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'So erhalten wir eine neue Definition der Primfakultät als Einheits-Primexponentenidentifikation, die sich auf die Elemente von Mengen bezieht.'."\n",
                        '\\\\'."\n".
                      ''))),
                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:PrimexponentenproduktNotationsvereinbarung', text =>
                  'Primexponentenprodukt – Notationsvereinbarung', subline =>
                    '')),
                  array( 'text', array( text => array(
                      'Um Primexponentenprodukte mit endlichen oder aktual unendlichen Exponenten von gewöhnlichen konvergenten Produkten,'."\n".
                      'ordinalen Produkten und kardinalen Produkten zu unterscheiden, führen wir das Symbol \lm{ \prodx } ein.'."\n".
                      ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Das Symbol'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \prodx_{ p \in A }  p^{e(p)}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'bezeichnet ein \italic{Primexponentenprodukt}. Es ist kein gewöhnliches konvergentes Produkt,'."\n".
                      'sondern ein Primexponentenbewertungsobjekt, das vollständig durch seine Primexponenten bestimmt wird.'."\n".
                      'Für eine Menge von endlichen Primzahlen \lm{ A \subseteq \mathbb{P} } und eine Exponentenbelegung \lm{ e : A \to E_{\infty} } gilt:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  v_{p} *( \prodx_{ q \in A }  q^{e(q)} *)  =  \begin{cases}  e(p)  &  p \in A  \\\\  0  &  p \notin A  \end{cases}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Fehlende Primzahlen besitzen also den Exponenten \lm{ 0 }.'."\n".
                      'Der Spezialfall'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \prodx_{ p \in \mathbb{P} }  p  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'ist das \italic{vollständige Einheits-Primexponentenprodukt} aller endlichen Primzahlen –'."\n".
                      'in expliziter Schreibweise auch \lm{ (2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots)_{\#} } –,'."\n".
                      'entsprechend der Einheits-Exponentenbelegung \lm{ \mathbf{1}_{\mathbb{P}} }, die jeder Primzahl den Exponenten \lm{ 1 } zuweist:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \mathbf{1}_{\mathbb{P}} :  \quad  \mathbb{P} \to \{ 1 \}  \;\; ,  \quad  ( p \in \mathbb{P} ) *[ \mathbf{1}_{\mathbb{P}}(p) = 1 *]  }'),
                      array( display => 'on',  latex => '{  ω\overline{\#}  :=  \prodx_{ p \in \mathbb{P} }  p  =  (2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdot \cdots)_{\#}  }',
                                          label_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-Mengen-Primfakultaet-Def-Produkt-alle-p', label_text => '\name{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-Mengen-Primfakultaet-Def-Produkt-alle-p}', label_incr => true),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Das Einheits-Primexponentenprodukt \lm{ ω\overline{\#} } ist durch seine Primturmmenge \lm{ \pt*( ω\overline{\#} *) = \{ p^{1} \mid p \in \mathbb{P} \} } vollständig bestimmt.'."\n".
                      'So git für jede endliche Primzahl \lm{ v_{p}( ω\overline{\#} ) = 1 }.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Das nackte Symbol \lm{ \prod_{ p \in \mathbb{P} }  p } darf später nur verwendet werden,'."\n".
                      'wenn ausdrücklich vereinbart wurde, dass es als Primexponentenprodukt gelesen wird.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Die Mengen-Primfakultät \lm{ ω\overline{\#} } aller endlichen Primzahlen ist ein solches vollständiges Einheits-Primexponentenprodukt –'."\n".
                      'deshalb wurde die Notation \lm{ \prodx } an dieser Stelle eingeführt.'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:MengenPrimfakultaet:X', text =>
                  'Mengen-Primfakultät', subline =>
                    '')),
                  array( 'text', array( text => array(
                    'Wie in der Theorie der Ordinalzahlen gezeigt, können endliche und unendliche Zahlen mit einer Repräsentation durch Mengen identifiziert werden.'."\n".
                    'In dieser Theorie wird diese Entsprechung als Gleichheit verstanden, wie oben beispielhaft gezeigt.'."\n".
                    'Jede Ordinalzahlen wird also als Menge verstanden, zu der wir die Mengen-Primfakultät berechnen können;'."\n".
                    'so auch alle endlichen natürlichen Zahlen, deren Mengendarstellung all ihre endlichen natürlichen Vorgänger enthalten,'."\n".
                    'deren Mengen-Primfakultät also ein Produkt der in ihrer Menge enthaltenen Primzahlen ist.'."\n".
                    ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Dann ergibt sich beispielsweise für die ersten natürlichen Zahlen, wenn wir sie demgemäß als Mengen verstehen:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  0\overline{\#}  =  1  }'),
                      array( display => 'on',  latex => '{  1\overline{\#}  =  1  }'),
                      array( display => 'on',  latex => '{  2\overline{\#}  =  1  }'),
                      array( display => 'on',  latex => '{  3\overline{\#}  =  2  =  2  }'),
                      array( display => 'on',  latex => '{  4\overline{\#}  =  2 \cdot 3  =  6  }'),
                      array( display => 'on',  latex => '{  5\overline{\#}  =  2 \cdot 3  =  6  }'),
                      array( display => 'on',  latex => '{  6\overline{\#}  =  2 \cdot 3 \cdot 5  =  30  }'),
                      array( display => 'on',  latex => '{  7\overline{\#}  =  2 \cdot 3 \cdot 5  =  30  }'),
                      array( display => 'on',  latex => '{  8\overline{\#}  =  2 \cdot 3 \cdot 5 \cdot 7  =  210  }'),
                      array( display => 'on',  latex => '{  9\overline{\#}  =  2 \cdot 3 \cdot 5 \cdot 7  =  210  }'),
                      array( display => 'on',  latex => '{  10\overline{\#}  =  2 \cdot 3 \cdot 5 \cdot 7  =  210  }'),
                      array( display => 'on',  latex => '{  11\overline{\#}  =  2 \cdot 3 \cdot 5 \cdot 7  =  210  }'),
                      array( display => 'on',  latex => '{  12\overline{\#}  =  2 \cdot 3 \cdot 5 \cdot 7 \cdot 11  =  2310  }'),
                      array( display => 'on',  latex => '{  \vdots  }',
                                          label_text => '', label_incr => false),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Die vorm Operator stehende Zahl ist niemals Teil des Produkts, da die Menge,'."\n".
                      'die eine Ordinalzahl repräsentiert, ja nicht selber in ihrer Menge enthalten ist.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Setzen wir diese Reihe für alle natürlichen Zahlen bis ins Aktual-Unendliche zu \lm{ ω } fort, so ergibt sich:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'off', latex => '{  \mathbb{N}\overline{\#}  =  \!\! \prodx_{ p \in \mathbb{N} \cap \mathbb{P} }  \! p  }'),
                      array( display => 'on',  latex => '{  ω\overline{\#}  =  \mathbb{N}\overline{\#}  =  \!\! \prodx_{ p \in \mathbb{P} }  p  }',
                                    latex_if_visible => '{  \Leftrightarrow  ω\overline{\#}  =  \mathbb{N}\overline{\#}  =  \!\! \prodx_{ p \in \mathbb{P} }  \; p  }'),
                      array( display => 'on',  latex => '{  \Rightarrow  ω_{\forall p}  =  ω\overline{\#}  \;\; ,  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'denn hier liefert uns \lm{ ω\overline{\#} } das vollständige Einheits-Primexponentenprodukt'."\n".
                      'aller endlichen Primzahlen in \lm{ \mathbb{N} }, also ein Primexponentenprodukt aller endlichen Primzahlen'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \Rightarrow  *( \forall p \in \mathbb{P} *) *[  v_{p}*( ω\overline{\#} *)  =  1  *]  }',
                                          label_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-p-Bewertung-MengenPrimfakultaet-omega-ist-1', label_text => '\name{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-p-Bewertung-MengenPrimfakultaet-omega-ist-1}', label_incr => true),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'einfacher Potenz.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Und so gesehen stellt sich unsere Vermutung nun als'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  ω  ?\equiv_{kan}  ω\overline{\#}  }',
                                          label_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-Frag-equiv-kan-MengenPrimfakultaet-omega', label_text => '\name{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-Frag-equiv-kan-MengenPrimfakultaet-omega}', label_incr => true),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'dar.'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'text', array( text => array(
                    'Doch was bedeutet das Primexponentenprodukt aller Primzahlen in Mengen,'."\n".
                    'die mit natürlichen Zahlen identifiziert werden, generell?'."\n",
                      'Was sind die Bedingungen, unter denen die fragliche kanonische Identifikation erfüllt ist?'."\n".
                    'Wie können wir sie formulieren?'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Definition-Primturm-Potenzraster', text =>

                'Definition: Das Primturm-Potenzraster', subline =>
                  'Die Erweiterung der Primturmzerlegung zu einem Primturm-Potenzraster beziehungsweise Primturm-Potenzspektrum')),
                  array( 'text', array( text => array(
                    'Im Rahmen der Mengendarstellung der Ordinalzahlen wird jede endliche natürliche Zahl  \lm{ n }, von der Null an,'."\n".
                    'durch eine Menge repräsentiert, die all ihre Vorgänger enthält, wie gesagt.'."\n".
                    'Dies stellt den Zählaspekt dieser Zahlen dar, also auch die Anzahl an Zahlen in dieser Menge, die ihrem Wert entspricht.'."\n",
                      'Deren Primturmzerlegung \lm{ \pt(n) } ist eine Menge, die den multiplikativen Aspekt einer solchen Zahl'."\n".
                    'darstellt.'."\n".
                    'Sie bezieht sich aber nicht direkt auf die Erzeugung einer Menge – ein Spektrum oder Raster – natürlicher Zahlen, die mit ihrer'."\n".
                    'Primturmzerlegung in Verbindung stehen, also die durch die in ihr enthaltenen Primzahltürme erzeugt werden.'."\n",
                      'Diese Menge möchte ich nun vorstellen und nenne sie das \italic{Primturm-Potenzraster}.'."\n",
                      'Beim Primturm-Potenzraster geht es darum zu analysieren, welche anderen natürlichen Zahlen sich mit'."\n".
                    'den in unserer natürlichen Zahl \lm{ n } vorhandenen Primzahltürmen durch Variation ihrer Potenzen darstellen lassen.'."\n".
                    'Denn es geht im Besonderen in einem zweiten Schritt darum, mit einer natürlichen Zahl ein Raster zu beschreiben, das zeigt,'."\n".
                    'wie vollständig sich die natürlichen Zahlen, von der Null an, mit der Variation der Potenzen ihrer Primzahltürme'."\n".
                    'beschreiben lassen.'."\n",
                      'Enthält eine natürliche Zahl einen Primfaktor, wie zum Beispiel die Zwei, mehrfach, dann können wir die selben Faktoren'."\n".
                    'nicht untereinander unterscheiden.'."\n".
                    'Denn all diese Zweien sind ja gleich.'."\n".
                    'Unterscheiden können wir zwischen ihnen nur, wenn wir auch die Potenz der Primzahl sehen und im Primzahlturm belassen.'."\n".
                    'Reduzieren wir also einen Primzahlturm auf seine Primzahlbasis, dann eliminieren wir einen essenziellen Teil'."\n".
                    'seiner Eigenschaften, seines Charakters.'."\n",
                      'Würden wir in dem Fall also nur die einzelnen Primfaktoren berücksichtigen und in ihrer Potenz variieren,'."\n".
                    'dann erhielten wir, aufgrund der Reduktion der Primzahlpotenzen auf ihre Primzahlbasis, Doppeldeutigkeiten,'."\n".
                    'die eine vollständige und damit differenzierte Beschreibung der möglichen Spektren oder Raster unmöglich machen.'."\n".
                    'So gesehen ist die Variation von Primzahltürmen keine Willkür, sondern zwingend, um Eineindeutigkeit zwischen'."\n".
                    'der Menge des jeweiligen Primturm-Potenzrasters und der natürlichen Zahl, die es beschreibt, zu gewährleisten.'."\n",
                      'Zur Definition der Menge des Primturm-Potenzrasters einer Zahl \lm{ n } und der Berechnung der lückenlosen Intervall-Menge'."\n".
                    'endlicher und aktual unendlicher natürlicher Zahlen an seinem Beginn, von der Null an, brauchen wir im Folgenden also die Menge'."\n".
                    'der Primturmzerlegung \lm{ \pt( n ) } dieser Zahl.'."\n".
                    ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Sei \lm{ \pr(n) } das Primturm-Potenzraster beziehungsweise die unendliche Primturm-Potenzraster-Menge,'."\n".
                      'erzeugt aus ihrem endlichen oder aktual unendlichen natürlichen Parameter \lm{ n \in \mathbb{N}_{\infty,v_{p}} },'."\n".
                      'eine Menge die alle Kombinationen der natürlichen Potenzen seiner Primzahltürme enthält,'."\n".
                      'wobei die Null und die Eins dazu genommen werden:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \pr(n)  :=  \begin{cases}  \, \varnothing \, ,  &  n = 0   \\\\ *\{ 0, 1 *\} ,  &  n = 1   \\\\ *\{ 0, 1 *\} \\\ \;\; \cup \; *\{  {\displaystyle  \prodx_{ t \in \pt(n) } t^{k_{t}}  }  *|*  *( k_{t} *)_{t \in \pt(n)} \in E_{\infty, \pt(n)}  *\} ,  &  n \ge 2  \end{cases}  }',
                                          label_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-def-pr', label_text => '\name{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-def-pr}', label_incr => true),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Die Menge des Primturm-Potenzrasters wird hier erzeugt, indem alle Elemente in \lm{ \pt(n) } in jeder möglichen endlichen und aktual unendlichen natürlichen Potenz'."\n".
                      'miteinander kombiniert werden, denn \lm{ E_{\infty, \pt(n)} } enthält ja auch die Null.'."\n".
                      'Wobei \lm{ E_{\infty, \pt(n)} } die Menge der zugelassenen Exponentenbelegungen ist.'."\n",
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Beim Übergang von \lm{ \pt(n) \rightarrow \mathbb{P} }, vom Endlichen ins Aktual-Unendliche, enthält \lm{ E_{\infty, \mathbb{P}} } mindestens:'."\n",
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\bold{1.}    endliche Support-Belegungen, damit alle endlichen natürlichen Zahlen entstehen,'."\n",
                      '\bold{2.}    die konstante Eins-Belegung, damit das vollständige Einheits-Primexponentenprodukt \lm{ ω\overline{\#} = (2 \cdot 3 \cdot 5 \cdot 7 \cdot \cdots)_{\#} } entsteht,'."\n",
                      '\bold{3.}    kofinite Eins-Belegungen, damit Terme wie \lm{ \frac{ ω\overline{\#} }{ 2 } , \frac{ ω\overline{\#} }{ 3 } , \frac{ ω\overline{\#} }{ 5 } , \frac{ ω\overline{\#} }{ 2 \cdot 3 } , \frac{ ω\overline{\#} }{ 7 } , \cdots } entstehen.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Dies legen wir konkret fest, damit das spätere Lückenargument besser kontrollierbar ist.'."\n",
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Die Menge des Primturm-Potenzrasters \lm{ \pr*( ω\overline{\#} *) } enthält dann'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \Rightarrow  \pr*( ω\overline{\#} *)  =  *\{  0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, \cdots \\\ \qquad\qquad\qquad\qquad\qquad \vdots \\\ \qquad\qquad\qquad\qquad\qquad\, 2^{0} \cdot 3^{0} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2 \cdot 3 \cdot 5^{0} \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2 \cdot 3^{0} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2^{0} \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, \color{Bittersweet}{ 2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots }\color{formcolor}{,} \\\ \qquad\qquad\qquad\qquad\qquad\, 2^{2} \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2 \cdot 3^{2} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2^{3} \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2 \cdot 3 \cdot 5^{2} \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2^{2} \cdot 3^{2} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, \vdots \\\ \qquad\qquad\qquad\qquad\qquad\, 2^{ω}, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2^{ω} \cdot 2, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2^{ω} \cdot 3, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, \vdots \;  *\}_{\#}  \;\; ,  }',
                                          label_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-pr-MengenPrimfakultaet-omega', label_text => '\name{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-pr-MengenPrimfakultaet-omega}', label_incr => true),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'um relevante Ausschnitte deutlich zu machen.'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'text', array( text => array(
                    'Das Primturm-Potenzraster ist eine eineindeutige Abbildung jeder natürlichen Zahl, wie wir nun zeigen.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Lemma3', text =>
                  'Lemma 3: Primturm-Potenzraster-Entsprechung', subline =>
                    '')),

                  array( 'text', array( Shape => 'italic', text => array(
                      '\\\\'."\n".
                      'Das Primturm-Potenzraster \lm{ \pr(n) } einer Zahl \lm{ n } entspricht dieser Zahl.'."\n".
                      'Das bedeutet, es gibt eine eineindeutige bijektive Abbildung'."\n".
                      'zwischen \lm{ n } und \lm{ \pr(n) }.'."\n".
                      ''))),

                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( \forall n \in \mathbb{N} *) *[  n  \widehat{=}  \pr( n )  *]  }',
                                          label_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-n-entspricht-pr-n', label_text => '\name{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-n-entspricht-pr-n}', label_incr => true),
                    ))),

                  array( 'headline', array( headlineTag => 'h5', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                  'Beweis', subline =>
                    '')),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Dies ist eine ebenso eineindeutige, bijektive Abbildung, wie die Primturmmenge.'."\n",
                        'Denn für die Fälle \lm{ n \ge 2 } gilt dies, weil das Primturm-Potenzraster die Primturmzerlegung als kleinste Elemente beziehungsweise kleinste Potenzen auf Basis der entsprechenden'."\n".
                      'Primzahlen enthält, also \lm{ \pt(n) \subseteq \pr(n) }.'."\n".
                      'Diese Untermenge wird dann ja nur noch um all die Produkte aller möglichen Exponentenkombinationen erweitert.'."\n".
                      'Die Einzigartigkeit der Primturmzerlegung bleibt im Primturm-Potenzraster dabei erhalten,'."\n".
                      'denn es kommen ja nur Produktkombinationen mit gleich großen oder ganzzahlig größeren Potenzen oder Null-Potenzen der enthaltenen Primzahlen hinzu,'."\n".
                      'die so niemals dazu führen können, dass die entsprechende Erweiterung einer Primturmmenge'."\n".
                      'dem Primturm-Potenzraster einer anderen Primturmmenge gleicht.'."\n".
                      'Diese Einzigartigkeit bleibt auch dann erhalten, wenn bei \lm{ n \ge 2 } generell die Elemente \lm{ \{ 0, 1 \} } hinzugefügt werden.'."\n",
                        'Und für den Sonderfall \lm{ n = 0 } wird dann die Menge \lm{ \pr*( 0 *) = \varnothing } und für den Sonderfall \lm{ n = 1 } wird \lm{ \pr*( 1 *) = \{ 0, 1 \} } gesetzt,'."\n".
                      'die beide in den Fällen \lm{ n \ge 2 } nicht auftreten und so auch einzigartig sind.'."\n",
                        'Jede natürliche Zahl beschreibt und charakterisiert also ihr eigenes Primturm-Potenzraster und umgekehrt.  \lm{ \qqed }'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Lueckenloses-Primturm-Potenzraster', text =>

                'Definition: Das lückenlose Primturm-Potenzraster', subline =>
                  'Der Lückenlose Beginn des Primturm-Potenzrasters')),
                  array( 'text', array( text => array(
                    'Das Primturm-Potenzraster nutzen wir nun, um den lückenlosen Abschnitt an seinem Beginn'."\n".
                    'zu berechnen.'."\n".
                    ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Sei \lm{ \lpr(n) } die maximale lückenlose Menge endlicher'."\n".
                      'und aktual unendlicher natürlicher Zahlen von der Null an'."\n".
                      'im Primturm-Potenzraster \lm{ \pr(n) }'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \lpr(n)  :=  *\{  x \in \mathbb{N}_{\infty,v_{p}}  *|*  [0 , x]_{\mathbb{N}_{\infty,v_{p}}} \subseteq \pr(n)  *\}  \;\; ,  }',
                                          label_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-def-lpr-n', label_text => '\name{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-def-lpr-n}', label_incr => true),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'die wir erhalten, indem wir alle endlichen und aktual unendlichen natürlichen Zahlen mit existierender \lm{ p }-adischer Primexponentenbewertung,'."\n".
                      'von Null bis einschließlich \lm{ x }, in einer \jump{OM:SupNum:Algebraische-Grundlagen:Formalien:Intervall-Menge}{Intervall-Menge} zusammenfassen,'."\n".
                      'die Teilmenge\footnote{Vgl. \cite{Cantor:BeitraegeZurBegruendungDerTransfinitenMengenlehre:1895}, § 1. Mächtigkeit oder Cardinalzahl, S. 481-512, hier 481. \\\\ Internet: \\\\ Vgl. \cite{wiki:Teilmenge:2023}.}'."\n".
                      'des oder gleich dem Primturm-Potenzrasters sind.'."\n",
                        '\\\\'."\n".
                      ''))),
                      
                  array( 'fade-in-area', array( Display => 'hideContent', jumpName => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Beispiele-Primturmzerlegung-PrimturmPotenzraster+lueckenloses',
                Title => 'Beispiele zur Primturmzerlegung, zum Primturm-Potenzraster und zum lückenlosen Primturm-Potenzraster …',
                TitleVis => 'Beispiele zur Primturmzerlegung, zum Primturm-Potenzraster und zum lückenlosen Primturm-Potenzraster:', ParagraphList => array(
                  array( 'text', array( text => array(
                    'Nachdem wir nun die Formalien definiert haben, möchte ich die Zusammenhänge an Zahlenbeispielen'."\n".
                    'verdeutlichen und erlebbar machen.'."\n".
                    ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Für die Zahl \lm{ 0 } haben wir:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \pt( 0 )  =  *\{ 0 *\}  }'),
                      array( display => 'on',  latex => '{  \pr( 0 )  =  \pr( 0 )  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \pr( 0 )  =  \varnothing  }'),
                      array( display => 'on',  latex => '{  \lpr( 0 )  =  0  =  \varnothing  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Für die Zahl \lm{ 1 } haben wir:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \pt( 1 )  =  \varnothing  }'),
                      array( display => 'on',  latex => '{  \pr( 1 )  =  \pr( 1 )  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \pr( 1 )  =  *\{ 0, 1 *\}  }'),
                      array( display => 'on',  latex => '{  \lpr( 1 )  =  2  =  *\{ 0, 1 *\}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Für die Zahl \lm{ 2 } haben wir:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \pt( 2 )  =  *\{ 2 *\}  }'),
                      array( display => 'on',  latex => '{  \pr( 2 )  =  \pr( 2 )  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \pr( 2 )  =  *\{ 0, 1, 2, 2^{2}, 2^{3}, 2^{4}, 2^{5}, \cdots *\}  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \pr( 2 )  =  *\{ 0, 1, 2, 4, 8, 16, 32, \cdots *\}  }'),
                      array( display => 'on',  latex => '{  \lpr( 2 )  =  3  =  *\{ 0, 1, 2 *\}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Für die Zahl \lm{ 4 } haben wir:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \pt( 4 )  =  *\{ 4 *\}  }'),
                      array( display => 'on',  latex => '{  \pr( 4 )  =  \pr( 2^{2} )  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \pr( 4 )  =  *\{ 0, 1, *( 2^{2} *)^{1}, *( 2^{2} *)^{2}, *( 2^{2} *)^{3}, \cdots *\}  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \pr( 4 )  =  *\{ 0, 1, 4, 16, 64, \cdots *\}  }'),
                      array( display => 'on',  latex => '{  \lpr( 4 )  =  2  =  *\{ 0, 1 *\}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Für die Zahl \lm{ 6 = 5\overline{\#} = 4\overline{\#} } haben wir:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \pt( 6 )  =  *\{ 2, 3 *\}  }'),
                      array( display => 'on',  latex => '{  \pr( 6 )  =  \pr( 2 \cdot 3 )  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \pr( 6 )  =  *\{ 0, 1, 2, 3, 4, 6, 8, 9, 12, 16, 18, \cdots *\}  }'),
                      array( display => 'on',  latex => '{  \lpr( 6 )  =  5  =  *\{ 0, 1, 2, 3, 4 *\}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Für die Zahl \lm{ 9 } haben wir:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \pt( 9 )  =  *\{ 9 *\}  }'),
                      array( display => 'on',  latex => '{  \pr( 9 )  =  \pr( 3^{2} )  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \pr( 9 )  =  *\{ 0, 1, *( 3^{2} *)^{1}, *( 3^{2} *)^{2}, *( 3^{2} *)^{3}, \cdots *\}  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \pr( 9 )  =  *\{ 0, 1, 9, 81, 729, \cdots *\}  }'),
                      array( display => 'on',  latex => '{  \lpr( 9 )  =  2  =  *\{ 0, 1 *\}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Für die Zahl \lm{ 10 } haben wir:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \pt( 10 )  =  *\{ 2, 5 *\}  }'),
                      array( display => 'on',  latex => '{  \pr( 10 )  =  \pr( 2 \cdot 5 )  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \pr( 10 )  =  *\{ 0, 1, 2, 2^{2}, 5, 2^{3}, 2 \cdot 5, 2^{4}, 2^{2} \cdot 5, \\\ \qquad\qquad\qquad\qquad\qquad\qquad 5^{2}, 2^{5}, 2^{3} \cdot 5, 2 \cdot 5^{2}, 2^{6}, \cdots *\}  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \pr( 10 )  =  *\{ 0, 1, 2, 4, 5, 8, 10, 16, 20, \\\ \qquad\qquad\qquad\qquad\qquad\qquad 25, 32, 40, 50, 64, \cdots *\}  }'),
                      array( display => 'on',  latex => '{  \lpr( 10 )  =  3  =  *\{ 0, 1, 2 *\}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Für die Zahl \lm{ 18 } haben wir:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \pt( 18 )  =  *\{ 2, 9 *\}  }'),
                      array( display => 'on',  latex => '{  \pr( 18 )  =  \pr( 2, 3^{2} )  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \pr( 18 )  =  *\{ 0, 1, 2, 2^{2}, 2^{3}, *( 3^{2} *)^{1}, 2^{4}, 2 \cdot *( 3^{2} *)^{1}, 2^{5}, \\\ \qquad\qquad\qquad\qquad\qquad 2^{2} \cdot *( 3^{2} *)^{1}, 2^{6}, 2^{3} \cdot *( 3^{2} *)^{1}, *( 3^{2} *)^{2}, \cdots *\}  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \pr( 18 )  =  *\{ 0, 1, 2, 4, 8, 9, 16, 18, 32, \\\ \qquad\qquad\qquad\qquad\qquad\qquad 36, 64, 72, 81, \cdots *\}  }'),
                      array( display => 'on',  latex => '{  \lpr( 18 )  =  3  =  *\{ 0, 1, 2 *\}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Für die Zahl \lm{ 20 } haben wir:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \pt( 20 )  =  *\{ 4, 5 *\}  }'),
                      array( display => 'on',  latex => '{  \pr( 20 )  =  \pr( 2^{2} \cdot 5 )  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \pr( 20 )  =  *\{ 0, 1, 4, 5, 4^{2}, 4 \cdot 5, 5^{2}, 4^{3}, \cdots *\}  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \pr( 20 )  =  *\{ 0, 1, 4, 5, 16, 20, 25, 64, \cdots *\}  }'),
                      array( display => 'on',  latex => '{  \lpr( 20 )  =  2  =  *\{ 0, 1 *\}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Für die Zahl \lm{ 30 = 7\overline{\#} = 6\overline{\#} } haben wir:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \pt( 30 )  =  *\{ 2, 3, 5 *\}  }'),
                      array( display => 'on',  latex => '{  \pr( 30 )  =  \pr( 2 \cdot 3 \cdot 5 )  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \pr( 30 )  =  *\{ 0, 1, 2, 3, 2^{2}, 5, 2 \cdot 3, 2^{3}, 3^{2}, 2 \cdot 5, \\\ \qquad\qquad\qquad\qquad\qquad 2^{2} \cdot 3, 3 \cdot 5, 2^{4}, 2 \cdot 3^{2}, 2^{2} \cdot 5, \cdots *\}  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \pr( 30 )  =  *\{ 0, 1, 2, 3, 4, 5, 6, 8, 9, 10, \\\ \qquad\qquad\qquad\qquad\qquad 12, 15, 16, 18, 20, \cdots *\}  }'),
                      array( display => 'on',  latex => '{  \lpr( 30 )  =  7  =  *\{ 0, 1, 2, 3, 4, 5, 6 *\}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Für die Zahl \lm{ 210 = 11\overline{\#} = 10\overline{\#} = 9\overline{\#} = 8\overline{\#} } haben wir:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \pt( 210 )  =  *\{ 2, 3, 5, 7 *\}  }'),
                      array( display => 'on',  latex => '{  \pr( 210 )  =  \pr( 2 \cdot 3 \cdot 5 \cdot 7 )  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \pr( 210 )  =  *\{ 0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, \\\ \qquad\qquad\qquad\qquad\qquad\qquad 12, 14, 15, 16, 18, 20, \cdots *\}  }'),
                      array( display => 'on',  latex => '{  \lpr( 210 )  =  11  =  *\{ 0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10 *\}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Wenn die Primzahlprodukt-Vermutung stimmt, dann gilt \lm{ ω ?\equiv_{kan} ω\overline{\#} }.'."\n",
                        'Für die Zahl \lm{ ω\overline{\#} } (Einheits-Primexponentenprodukt) haben wir:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \pt*( ω\overline{\#} *)  =  *\{ 2, 3, 5, 7, 11, 13 \cdots *\}  }'),
                      array( display => 'on',  latex => '{  \pr*( ω\overline{\#} *)  =  \pr( (2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots)_{\#} )  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \pr*( ω\overline{\#} *)  =  *\{  0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, \cdots \\\ \qquad\qquad\qquad\qquad\qquad \vdots \\\ \qquad\qquad\qquad\qquad\qquad\, 2^{0} \cdot 3^{0} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2 \cdot 3 \cdot 5^{0} \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2 \cdot 3^{0} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2^{0} \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, \color{Bittersweet}{ 2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots }\color{formcolor}{,} \\\ \qquad\qquad\qquad\qquad\qquad\, 2^{2} \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2 \cdot 3^{2} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2^{3} \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2 \cdot 3 \cdot 5^{2} \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2^{2} \cdot 3^{2} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, \vdots \\\ \qquad\qquad\qquad\qquad\qquad\, 2^{ω}, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2^{ω} \cdot 2, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2^{ω} \cdot 3, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, \vdots \;  *\}_{\#}  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-pr-MengenPrimfakultaet-omega}', label_incr => false),
                      array( display => 'on',  latex => '{  \lpr\!*( ω\overline{\#} *)  ?=  *\{ 0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, \cdots *\} \\\ \qquad\qquad\qquad\qquad\qquad\qquad  =  \mathbb{N}  =  ω  }'),
                    ))),

                  array( 'text', array( text => array(
                    'So können wir vielleicht schon ein wenig erkennen, wohin die Reise geht.'."\n".
                    ''))),

                    ))),

                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Lueckenloses-Primturm-Potenzraster-einer-natuerlichen-Zahl', text =>

                'Das lückenlose Primturm-Potenzraster einer beliebigen natürlichen Zahl', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Im Besonderen ist ein jedes derartiges Primturm-Potenzraster \lm{ \pr\!*( n *) }'."\n".
                    'eine Beschreibung der kleinsten fehlenden einpotenzigen Primzahl'."\n".
                    'in der Primturmmenge \lm{ \pt( n ) }.'."\n".
                    'Diese fehlende Primzahl berechnen wir dann durch \lm{ \lpr\!*( n *) } in Form ihrer Mengendarstellung.'."\n",
                      'Haben wir eine Potenz Null oder größer als Eins einer bestimmten Primzahl \lm{ p_{i} },'."\n".
                    'wie \lm{ p_{i}^{k} } mit \lm{ k = 0 } oder \lm{ k > 1 },'."\n".
                    'dann ist das Primturm-Potenzraster niemals lückenlos an der Position der einpotenzigen Primzahl \lm{ p_{i} }.'."\n",
                      'Sehen können wir das an den Beispielen für \lm{ \pr\!*( 4 *) }, \lm{ \pr\!*( 9 *) } und \lm{ \pr\!*( 18 *) }'."\n".
                    'unter \italic{›\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Beispiele-Primturmzerlegung-PrimturmPotenzraster+lueckenloses}‹}:'."\n".
                    ''))),

                  array( 'bulletlist', array( bullet_ary => array(
                        'Denn die Menge \lm{ \pr\!*( 4 *) = \pr\!*( 2^{2} *) } hat die erste Lücke bei der \lm{ 2 }, also ergibt sich: \lm{ \lpr\!*( 4 *) = 2 }.',
                        'Die Menge \lm{ \pr\!*( 9 *) = \pr\!*( 3^{2} *) } hat auch die erste Lücke bei der \lm{ 2 }, also ergibt sich: \lm{ \lpr\!*( 9 *) = 2 }.',
                        'Hingegen hat die Menge \lm{ \pr\!*( 18 *) = \pr\!*( 2 \cdot 9 *) = \pr\!*( 2 \cdot 3^{2} *) } die erste Lücke erst bei der \lm{ 3 },'."\n".
                          'weil die \lm{ 2 } im Produkt steckt, aber nicht die \lm{ 3 } als Primzahlturm,'."\n".
                          'sondern der einzige Primzahlturm mit \lm{ 3^{k} } ist \lm{ 3^{2} = 9 }.'."\n".
                          'Also ergibt sich: \lm{ \lpr\!*( 18 *) = 3 }.',
                    ))),
                      
                  array( 'text', array( text => array(
                    'Es ist also immer die kleinste Primzahl, mit Potenz Eins, die in den Primzahltürmen fehlt,'."\n".
                    'die als Ergebnis kommt.'."\n".
                    'Wir sehen daran, dass die Primzahlen erster Potenz bezüglich der multiplikativen Erzeugung'."\n".
                    'der natürlichen Zahlen eine besondere Rolle einnehmen.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>

                'Analyse des ›Satzes des Euklid‹ in Bezug auf die Mengen-Primfakultät', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'In den obigen endlichen Beispielen zur Mengen-Primfakultät handelt es sich ja um Mengen \lm{ T = n \in \mathbb{N} },'."\n".
                    'deren Elemente endliche natürliche Zahlen sind, von der Null bis zu einer endlichen größten \lm{ n - 1 }.'."\n",
                      'Aus einer neuen Perspektive auf den ›Satz des Euklid‹ stellen wir fest, dass die Mengen-Primfakultät \lm{ n\overline{\#} } uns ein Produkt'."\n".
                    'aller Primzahlen liefert, das die Primfaktoren der Primfaktorzerlegungen aller Elemente \lm{ x } der Menge \lm{ n } enthält.'."\n".
                    'Das haben wir mit dem Beweis von ›\jump{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Lemma1}{Lemma 1: Primfaktorinterval}‹ gezeigt.'."\n",
                    ''))),
                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                  'Nebenerkenntnis: Für den ›Satz des Euklid‹ spielt die Potenz der Primzahlen keine Rolle, wenn sie größer gleich Eins ist', subline =>
                    '')),
                  array( 'text', array( text => array(
                    'Eine aufschlussreiche Nebenerkenntnis des ›Satzes des Euklid‹, die auf den ersten Blick kaum auffällt, ist,'."\n".
                    'dass es in der Primfakultät seines Beweises egal ist, in welcher Potenz eine Primzahl vorliegt, solange diese größer gleich Eins ist.'."\n",
                      'Addieren wir Eins oder ziehen Eins ab, ist das Ergebnis nicht durch alle enthaltenen Primzahlen teilbar,'."\n".
                    'auch, wenn die Potenz der Primzahl größer als Eins ist.'."\n".
                    'Es kann nämlich beim Unteilbar-Machen von Produkten in Bezug auf ihre Faktoren wie \lm{ p = 5 \Rightarrow p\# = 2 \cdot 3 \cdot 5 } durch \lm{ p\# \pm 1 } oder \lm{ \Rightarrow p\# \cdot 2 = 2^2 \cdot 3 \cdot 5 } durch \lm{ p\# \cdot 2 \pm 1 } nicht zwischen den gleichen Primzahlen im Produkt unterschieden werden.'."\n".
                    'Beide Summen in den Beispielen sind nicht durch \lm{ 2 } teilbar.'."\n",
                      'Einzig dann funktioniert der Beweis des ›Satzes des Euklid‹ nicht, wenn eine Primzahl im Produkt fehlt.'."\n".
                    'Das bedeutet, die minimale Potenz von Eins jeder Primzahl reicht aus, um die Endlosigkeit'."\n".
                    'der Primzahlen zu beweisen.'."\n".
                    'Diese Erkenntnis ist für das Verständnis unseres Beweises der Primzahlprodukt-Vermutung wichtig und macht im Verbund plausibel,'."\n".
                    'warum sie stimmt.'."\n",
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>

                'Für das lückenlose Primturm-Potenzraster hat die Mengen-Primfakultät als Parameter eine besondere Bedeutung', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Da das Primturm-Potenzraster ein Zahlenraster aufgrund der Primzahltürme seines Parameters liefert,'."\n".
                    'ergibt die Mengen-Primfakultät einer Zahl \lm{ n } als sein Parameter, also  \lm{ \pr\!*( n\overline{\#} *) }, ein besonderes Raster.'."\n".
                    'Denn sein Zahlenraster basiert dann auf allen Primzahlen (Primzahltürmen der Potenz Eins), die kleiner als \lm{ n } sind.'."\n".
                    'Damit ist es nach ›\jump{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Lemma1}{Lemma 1: Primfaktorinterval}‹ lückenlos'."\n".
                    'bis zur nächsten Primzahl \lm{ p \ge n }.'."\n".
                    'Sein lückenloses Interval \lm{ \lpr\!*( n\overline{\#} *) } enthält also alle Zahlen \lm{ x } mit \lm{ p > x \in \mathbb{N} }.'."\n",
                      'Wir beschreiben das so, dass das Primturm-Potenzraster der Mengen-Primfakultät'."\n".
                    'einer natürlichen Zahl immer eine erste Lücke aufweist.'."\n".
                    'Diese Lücke wird dann durch die neue Primzahl gefüllt,'."\n".
                    'indem die lückenlosen natürlichen Zahlen vor dieser ersten Lücke die Elemente der Mengendarstellung der neuen Primzahl sind.'."\n",
                      'Zusammen mit der vorhergehenden Analyse lässt sich daraus für später eine Anleitung erkennen,'."\n".
                    'wie wir aus jeder endlichen natürlichen Zahl, so auch aus jeder Primzahl,'."\n".
                    'die nächst größere Primzahl mittels Algebra und Mengenlehre berechnen können.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                      
                'Eine Primzahl gleicht ihrem lückenlosen Primturm-Potenzraster und entspricht ihrer Mengen-Primfakultät', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Wie wir an den obigen endlichen Beispielen erkennen können und wie gerade erklärt,'."\n".
                    'enthält das lückenlose Primturm-Potenzraster der Mengen-Primfakultät einer Primzahl'."\n".
                    'als größte Zahl die letzte natürliche Zahl,'."\n".
                    'bevor in Bezug auf das Zählen diese Primzahl als neue Zahl zur Menge,'."\n".
                    'und damit zu diesem Produkt, hinzukommt.'."\n",
                      'Das lückenlose Primturm-Potenzraster \lm{ \lpr*( p_{i}\overline{\#} *) }'."\n".
                    'der Mengen-Primfakultät \lm{ p_{i}\overline{\#} } der Mengendarstellung'."\n".
                    'einer bestimmten Primzahl \lm{ p_{i} }'."\n".
                    'ist also die größte Menge mit natürlichen Zahlen \lm{ 0 \leq x < p_{i} },'."\n".
                    'die durch das Primturm-Potenzraster bestehend aus allen kleineren Primzahlen \lm{ p_{< i} < p_{i} }'."\n".
                    'in dieser Menge lückenlos dargestellt wird.'."\n".
                    'Dieses spezielle lückenlose Primturm-Potenzraster,'."\n".
                    'das die Mengendarstellung einer Primzahl liefert,'."\n".
                    'entspricht folglich auch eben der Mengen-Primfakultät aus der es entsteht.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                  'Lemma 4: Primzahl–Mengen-Primfakultäts-Entsprechung', subline =>
                    '')),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Sei \lm{ p_{i} \in \mathbb{P} } eine endliche Primzahl und'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  p_{i}\overline{\#}  =  \prodx_{ \substack{q \in \mathbb{P} \\\ q < p_{i}} }  ​q  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'ihre Mengen-Primfakultät.'."\n".
                      'Dann ist \lm{ p_{i} } genau die erste natürliche Zahl, die nicht im Primturm-Potenzraster'."\n".
                      'von \lm{ p_{i}\overline{\#} } enthalten ist.'."\n".
                      'Daher gilt:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( \forall p_{i} \in \mathbb{P} *) *[  \lpr*( p_{i}\overline{\#} *)  =  p_{i}  \widehat{=}  p_{i}\overline{\#}  *]  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-p-i-entspricht-MengenPrimfakultaet-p-i}', label_incr => false),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Das Zeichen \lm{ \widehat{=} } bezeichnet dabei die eineindeutige strukturelle Entsprechung'."\n".
                      'zwischen der Mengendarstellung \lm{ p_{i} }'."\n".
                      'und ihrer Mengen-Primfakultät \lm{ p_{i}\overline{\#} },'."\n".
                      'nicht ihre arithmetische Gleichheit.'."\n",
                        '\\\\'."\n".
                      ''))),
                  array( 'headline', array( headlineTag => 'h5', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                  'Beweis', subline =>
                    '')),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Zunächst zeigen wir, dass jede natürliche Zahl unterhalb von \lm{ p_{i} }'."\n".
                      'im Primturm-Potenzraster von \lm{ p_{i}\overline{\#} } enthalten ist.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Sei dazu'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( x \in \mathbb{N} *) *[  0 \le x < p_{i}  *]  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Für \lm{ x = 0 } und \lm{ x = 1 } folgt die Zugehörigkeit'."\n".
                      'unmittelbar aus der Definition des Primturm-Potenzrasters.'."\n".
                      'Für \lm{ x \ge 2 } besitzt \lm{ x } nach dem Fundamentalsatz der Arithmetik'."\n".
                      'eine eindeutige Primfaktorzerlegung'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  x  =  \prodx_{ j = 1 }^{ r }  ​q_{j}^{e_{j}}  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Da jeder Primfaktor \lm{ q_{j} } von \lm{ x } höchstens \lm{ x } sein kann, gilt'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  q_{j}  \le  x  <  p_{i}  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Somit gehört jeder Primfaktor von \lm{ x } zu den in'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  p_{i}\overline{\#}  =  \prodx_{ \substack{q \in \mathbb{P} \\\ q < p_{i}} }  ​q  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'enthaltenen Primzahlen.'."\n".
                      'Das Primturm-Potenzraster erlaubt alle endlichen nichtnegativen Potenzen'."\n".
                      'dieser Primzahlen und damit auch genau die Primfaktorzerlegung von \lm{ x }.'."\n".
                      'Folglich gilt:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  x  \in  \pr*( p_{i}\overline{\#} *)  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Damit ist gezeigt:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  [0, p_{i} - 1]_{\mathbb{N}}  \subseteq  \pr*( p_{i}\overline{\#} *)  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Nun betrachten wir \lm{ p_{i} } selbst.'."\n".
                      'Da \lm{ p_{i} } prim ist, lautet seine einzige Primfaktorzerlegung'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  p_{i}  =  p_{i}^{1}  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Die Primzahl \lm{ p_{i} } ist jedoch nicht in \lm{ p_{i}\overline{\#} } enthalten,'."\n".
                      'denn dessen Primexponentenprodukt enthält definitionsgemäß nur die Primzahlen'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  q_{i}  <  p_{i}  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Daher kann \lm{ p_{i} } nicht durch eine Kombination der im Primturm-Potenzraster'."\n".
                      'vorhandenen Primzahltürme erzeugt werden:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  p_{i}  \notin  \pr*( p_{i}\overline{\#} *)  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Somit ist \lm{ p_{i} } genau die erste Lücke des Primturm-Potenzrasters.'."\n".
                      'Nach Definition des lückenlosen Primturm-Potenzrasters folgt daher:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \lpr*( p_{i}\overline{\#} *)  =  [0, p_{i} - 1]_{\mathbb{N}}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'In der von-Neumann-Mengendarstellung gilt für endliche natürliche Zahlen:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  p_{i}  =  [0, p_{i} - 1]_{\mathbb{N}}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Also erhalten wir:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \lpr*( p_{i}\overline{\#} *)  =  p_{i}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Damit ist zugleich die Eineindeutigkeit der Entsprechung gezeigt.'."\n".
                      'Denn würden zwei Primzahlen \lm{ p_{i}, p_{j} } dieselbe Mengen-Primfakultät besitzen, also'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \lpr*( p_{i}\overline{\#} *)  =  p_{i}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Damit ist zugleich die Eineindeutigkeit der Entsprechung gezeigt.'."\n".
                      'Denn würden zwei Primzahlen \lm{ p_{i}, p_{j} } dieselbe Mengen-Primfakultät besitzen,'."\n".
                      'also'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  p_{i}\overline{\#}  =  p_{j}\overline{\#}  \;\; ,  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'dann ergäbe die Anwendung von \lm{ \lpr }:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  p_{i}  =  \lpr*( p_{i}\overline{\#} *)  =  \lpr*( p_{j}\overline{\#} *)  =  p_{j}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Die Zuordnung'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  p_{i}  \longrightarrow  p_{i}\overline{\#}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'ist daher eineindeutig, und \lm{ \lpr } liefert auf diesen Mengen-Primfakultäten'."\n".
                      'die eindeutige Rückzuordnung zur entsprechenden Primzahl.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Damit gilt:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( \forall p_{i} \in \mathbb{P} *) *[  \lpr*( p_{i}\overline{\#} *)  =  p_{i}  \widehat{=}  p_{i}\overline{\#}  *]  }',
                                          label_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-p-i-entspricht-MengenPrimfakultaet-p-i', label_text => '\name{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-p-i-entspricht-MengenPrimfakultaet-p-i}', label_incr => true),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Was zu beweisen war.  \lm{ \qqed }'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'text', array( text => array(
                    'Die Mengen-Primfakultät \lm{ p_i\overline{\#} } ist allerdings eine natürliche Zahl,'."\n".
                    'die, wie oben schon gesagt,'."\n".
                    'bei zunehmender Größe von \lm{ p_{i} } rasant wächst und weit außerhalb der Menge'."\n".
                    'an natürlichen Zahlen liegt, dessen lückenlosem Primturm-Potenzraster sie strukturell entspricht.'."\n".
                    'Quasi wie ein Marionettenspieler im Puppentheater, der aus den höheren Gefilden'."\n".
                    'das Spiel in den niederen Ebenen auf der Bühne dirigiert.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Berechnung-naechsten-Primzahl', text =>
                      
                'Definition: Berechnung der nächsten Primzahl', subline =>
                  'Per Algebra und Mengenlehre von einer Primzahl zur nächsten')),
                  array( 'text', array( text => array(
                    'Nun sehen wir, wie wir aus jeder gegebenen Primzahl die nachfolgende berechnen können.'."\n".
                    ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Die Mengen-Primfakultät \lm{ x\overline{\#} } einer natürlichen Zahl \lm{ x } liefert'."\n".
                      'als Parameter des lückenlosen Primturm-Potenzrasters \lm{ \lpr\!*( x\overline{\#} *) }'."\n".
                      'die nächste Primzahl oder sich selbst, wenn sie selber schon eine Primzahl ist:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( \forall x \in \mathbb{N} *) *( p_{i - 1}, p_{i} \in \mathbb{P} *) *( p_{i - 1} < x \leq p_{i} *) \\\ \qquad\qquad\qquad\quad\;\;\, *[  p_{i}  =  \lpr\!*( x\overline{\#} *)  *]  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Denn die erste Lücke befindet sich gleich bei \lm{ p_{i} } selber, der natürlichen Zahl,'."\n".
                      'die die nächst größere als die größte in der Menge ist.'."\n".
                      'Damit ist die Lückenlosigkeit des lückenlosen Primturm-Potenzrasters'."\n".
                      'wirklich ganz genau auf die Menge \lm{ p_{i} = \lbrack 0, p_{i} - 1 \rbrack_\mathbb{N} } begrenzt'."\n".
                      'und definiert diese Zahlenmenge exakt, wie oben gesagt.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Für den Fall, dass \lm{ x = p_{i - 1} + 1 }, also der direkte Nachfolger der Primzahl \lm{ p_{i - 1} } ist, folgt:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( \forall p_{i - 1}, p_{i} \in \mathbb{P} *) *[  p_{i}  =  \lpr\!*( *( p_{i - 1} + 1 *)\overline{\#} *)  *]  }',
                                          label_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-p-i-aus-Vorgaenger-p-i-minus-1', label_text => '\name{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-p-i-aus-Vorgaenger-p-i-minus-1}', label_incr => true),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Für den Fall, dass \lm{ x } schon die nächste Primzahl'."\n".
                      'oder gleich der vorhergehenden ist, folgt'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( \forall p_{i} \in \mathbb{P} *) *[  p_{i}  =  \lpr\!*( p_{i}\overline{\#} *)  *]  \;\; ,  }',
                                          label_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-p-i-ist-lpr-MengenPrimfakultaet-p-i', label_text => '\name{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-p-i-ist-lpr-MengenPrimfakultaet-p-i}', label_incr => true),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'wie wir oben schon gesehen haben.'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'text', array( text => array(
                    'Wir können jetzt jede neue Primzahl aus den uns bekannten vorangegangenen Primzahlen erzeugen,'."\n".
                    'ausgehend von der \lm{ 2 }; oder sogar von der \lm{ 1 } aus, wenn gewollt.'."\n".
                    'Also erzeugen wir die auf eine bekannte Primzahl folgende Primzahl durch Hochzählen um Einen,'."\n".
                    'so, dass wir unsere bekannte Primzahl dadurch mit in die Mengen-Primfakultät bekommen.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:4-Lemma-Generatives-Primzahl-Induktions-Lemma', text =>
                  'Lemma 5: Generatives Primzahl-Induktions-Lemma', subline =>
                    '')),

                  array( 'text', array( Shape => 'italic', text => array(
                      '\\\\'."\n".
                      'Sei \lm{ *( p_{i} *)_{i \in ω} } die aufsteigende Folge der endlichen Primzahlen.'."\n".
                      'Dann gilt für jeden endlichen Primzahlschritt:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  p_{i + 1}  =  \lpr\!*( *( p_{i} + 1 *)\overline{\#} *)  }',
                                          label_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-p-i-plus-Eins-aus-Vorgaenger-p-i', label_text => '\name{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-p-i-plus-Eins-aus-Vorgaenger-p-i}', label_incr => true),
                    ))),
                  array( 'text', array( Shape => 'italic', text => array(
                      'Das lückenlose Primturm-Potenzraster der Mengen-Primfakultät des direkten Nachfolgers von \lm{ p_{i} }'."\n".
                      'endet also genau an der nächsten Primzahl \lm{ p_{i + 1} }.'."\n",
                      '\\\\'."\n".
                      ''))),

                  array( 'headline', array( headlineTag => 'h5', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                  'Beweis', subline =>
                    '')),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Denn \lm{ (p_{i} + 1)\overline{\#} } enthält genau die Primzahlen bis einschließlich \lm{ p_{i} }.'."\n".
                      'Sein Primturm-Potenzraster erzeugt daher alle natürlichen Zahlen, deren Primfaktoren bereits unter diesen Primzahlen liegen.'."\n".
                      'Die erste Zahl, die nicht mehr erzeugt werden kann, ist genau die nächste Primzahl \lm{ p_{i + 1}​ }.'."\n".
                      'Also ist das lückenlose Anfangsstück genau bis unmittelbar vor \lm{ p_{i + 1} } vollständig,'."\n".
                      'und sein lückenloser Wert ist \lm{ p_{i + 1} }.  \lm{ \qqed }'."\n",
                        '\\\\'."\n".
                    ''))),

                  array( 'text', array( text => array(
                    'Damit ist die Erzeugung der endlichen Primzahlstufen nicht nur anschaulich beschrieben,'."\n".
                    'sondern deduktiv durch einen Nachfolgerschritt bestimmt.'."\n".
                    ''))),
                      
                  array( 'fade-in-area', array( Display => 'hideContent', jumpName => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:4-Lemma-Generatives-Primzahl-Induktions-Lemma:X',
                Title => 'Beispiele zum Generativen Primzahl-Induktions-Lemma …',
                TitleVis => 'Beispiele zum Generativen Primzahl-Induktions-Lemma:', ParagraphList => array(

                  array( 'text', array( text => array(
                    'Mit der folgenden Auflistung möchte ich den Zusammenhang zwischen den Parametern'."\n".
                    'und deren Ergebniswerten veranschaulichen.'."\n".
                    ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Hier die Liste des generativen Primzahl-Induktions-Lemmas:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \lpr\!*( (0 + 1)\overline{\#} *)  =  1  =  p_{0}  }'),
                      array( display => 'on',  latex => '{  \lpr\!*( (1 + 1)\overline{\#} *)  =  2  =  p_{1}  }'),
                      array( display => 'on',  latex => '{  \lpr\!*( (2 + 1)\overline{\#} *)  =  3  =  p_{2}  }'),
                      array( display => 'on',  latex => '{  \lpr\!*( (3 + 1)\overline{\#} *)  =  5  =  p_{3}  }'),
                      array( display => 'on',  latex => '{  \lpr\!*( (5 + 1)\overline{\#} *)  =  7  =  p_{4}  }'),
                      array( display => 'on',  latex => '{  \lpr\!*( (7 + 1)\overline{\#} *)  =  11  =  p_{5}  }'),
                      array( display => 'on',  latex => '{  \lpr\!*( (11 + 1)\overline{\#} *)  =  13  =  p_{6}  }'),
                      array( display => 'on',  latex => '{  \vdots  }',
                                          label_text => '', label_incr => false),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'In Bezug auf die natürlichen Zahlen ergibt sich eine Treppenfunktion,'."\n".
                      'die der Riemannschen Vermutung\footnote{\const{SupNum_g_footnote_text_RiemannscheVermutung}}'."\n".
                      'mehr als nur ähnelt:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \lpr\!*( (0 + 1)\overline{\#} *)  =  1  =  p_{0}  }'),
                      array( display => 'on',  latex => '{  \lpr\!*( (1 + 1)\overline{\#} *)  =  2  =  p_{1}  }'),
                      array( display => 'on',  latex => '{  \lpr\!*( (2 + 1)\overline{\#} *)  =  3  =  p_{2}  }'),
                      array( display => 'on',  latex => '{  \lpr\!*( (3 + 1)\overline{\#} *)  =  5  =  p_{3}  }'),
                      array( display => 'on',  latex => '{  \lpr\!*( (4 + 1)\overline{\#} *)  =  5  =  p_{3}  }'),
                      array( display => 'on',  latex => '{  \lpr\!*( (5 + 1)\overline{\#} *)  =  7  =  p_{4}  }'),
                      array( display => 'on',  latex => '{  \lpr\!*( (6 + 1)\overline{\#} *)  =  7  =  p_{4}  }'),
                      array( display => 'on',  latex => '{  \lpr\!*( (7 + 1)\overline{\#} *)  =  11  =  p_{5}  }'),
                      array( display => 'on',  latex => '{  \lpr\!*( (8 + 1)\overline{\#} *)  =  11  =  p_{5}  }'),
                      array( display => 'on',  latex => '{  \lpr\!*( (9 + 1)\overline{\#} *)  =  11  =  p_{5}  }'),
                      array( display => 'on',  latex => '{  \lpr\!*( (10 + 1)\overline{\#} *)  =  11  =  p_{5}  }'),
                      array( display => 'on',  latex => '{  \lpr\!*( (11 + 1)\overline{\#} *)  =  13  =  p_{6}  }'),
                      array( display => 'on',  latex => '{  \lpr\!*( (12 + 1)\overline{\#} *)  =  13  =  p_{6}  }'),
                      array( display => 'on',  latex => '{  \vdots  }',
                                          label_text => '', label_incr => false),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Sie zählt allerdings die Primzahlen schon beim auftauchen einer neuen Primzahl'."\n".
                      'gleich zur nächsten weiter.'."\n",
                        '\\\\'."\n".
                      ''))),

                    ))),

                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Zaehlende-Konstruktion-Primzahlen', text =>
                      
                'Die zählende Konstruktion der Primzahlen', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Die Menge der endlichen Primzahlen \lm{ \mathbb{P} } können wir nun durch vollständige Induktion\footnote{\const{BiOrd_g_footnote_text_VollstaendigeInduktion}} erzeugen.'."\n".
                    ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Wir konstruieren und definieren also die Menge aller endlichen Primzahlen'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \mathbb{P}  :=  \bigcap *\{  M \subseteq \mathbb{N}  *|*  2 \in M \land \forall x \in M \!\!: \lpr\!*( *( x + 1 *)\overline{\#} *) \in M  *\}  }',
                                          label_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-Definition-der-Menge-P-durch-p-Zaehlen', label_text => '\name{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-Definition-der-Menge-P-durch-p-Zaehlen}', label_incr => true),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \mathbb{P}  =  \operatorname{Cl}_{ x \mapsto \lpr*( *( x + 1 *)\overline{\#} *) }\!*(2*)  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'auf Basis der jeweiligen Vorgänger-Primzahlen, die mit der bekannten Menge der Primzahlen \lm{ \mathbb{P} } identisch ist;'."\n".
                      'in der äquivalenten Gleichung über den Closure-Operator oder Abschlussoperator als induktiver Abschluss beschrieben.'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'text', array( text => array(
                    'Dieses Vorgehen können wir als natürliche, vollständige Definition der endlichen Primzahlen verstehen.'."\n",
                      'Dies ist in dieser Anordnung nur mit der Mengen-Primfakultät möglich, die uns,'."\n".
                    'mit Hilfe des lückenlosen Primturm-Potenzrasters,'."\n".
                    'die Menge der natürlichen Zahlen über die Menge der Primzahlen konstruiert.'."\n".
                    'Wobei an der Mengen-Primfakultät entscheidend ist, dass sie uns die Primfaktoren vom Beginn an lückenlos'."\n".
                    'in der ersten Potenz liefert.'."\n",
                      'Dadurch wird immer die nächste Primzahl berechnet, die dann wieder mit all ihren'."\n".
                    'vorangegangenen Primzahlen, die darauf folgende berechnet.'."\n".
                    ''))),
                      
                  array( 'fade-in-area', array( Display => 'hideContent', jumpName => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X',
                Title => 'Beispiele zum Zählen der natürlichen Zahlen in Primzahlen …',
                TitleVis => 'Beispiele zum Zählen der natürlichen Zahlen in Primzahlen:', ParagraphList => array(

                  array( 'text', array( text => array(
                    'Nachfolgend beispielhaft die Berechnung der ersten Primzahlen der Menge \lm{ \mathbb{P} }.'."\n",
                      'Die jeweiligen Primturm-Potenzraster Mengen finden wir in den'."\n".
                    '\jump{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Beispiele-Primturmzerlegung-PrimturmPotenzraster+lueckenloses}{entsprechenden Beispielen} oben.'."\n".
                    ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Sei der Beginn der Primzahlen \lm{ \mathbb{P} } in den natürlichen Zahlen'."\n".
                      // 'Sei der Beginn der Primzahlen \lm{ \mathbb{P}_{0} }, mit der Null, in den natürlichen Zahlen'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      // array( display => 'on',  latex => '{  p_{-1}  =  \varnothing  =  \boxed{  0  }  }'),
                      array( display => 'on',  latex => '{  p_{1}  =  \boxed{  2  }  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'und sei die jeweils nächste Primzahl nach Formel \jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-Definition-der-Menge-P-durch-p-Zaehlen} gegeben,'."\n".
                      'dann lautet der Beginn der nachfolgenden Primzahlen, sich in angeordneter Reihenfolge ergebend,'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      // array( display => 'on',  latex => '{  p_{-1}  =  \varnothing  =  \boxed{  0  }  }'),
                      /* array( display => 'on',  latex => '{  p_{0}  =  \lpr\!*( *( p_{-1} + 1 *)\overline{\#} *)  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{0}  =  \lpr\!*( 1\overline{\#} *)  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{0}  =  \lpr( 1 )  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{0}  =  *\{ 0 *\}  =  \boxed{  1  }  }'),
                      array( display => 'on',  latex => '{  p_{1}  =  \lpr\!*( *( p_{0} + 1 *)\overline{\#} *)  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{1}  =  \lpr\!*( 2\overline{\#} *)  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{1}  =  \lpr( 1 )  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{1}  =  *\{ 0, 1 *\}  =  \boxed{  2  }  }'), */
                      array( display => 'on',  latex => '{  p_{2}  =  \lpr\!*( *( p_{1} + 1 *)\overline{\#} *)  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{2}  =  \lpr\!*( 3\overline{\#} *)  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{2}  =  \lpr\!*( *\{ 0, 1, 2 *\}\overline{\#} *)  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{2}  =  \lpr( 2 )  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{2}  =  *\{ 0, 1, 2 *\}  =  \boxed{  3  }  }'),
                      array( display => 'on',  latex => '{  p_{3}  =  \lpr\!*( *( p_{2} + 1 *)\overline{\#} *)  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{3}  =  \lpr\!*( 4\overline{\#} *)  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{3}  =  \lpr\!*( *\{ 0, 1, 2, 3 *\}\overline{\#} *)  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{3}  =  \lpr( 2 \cdot 3 )  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{3}  =  \lpr( 6 )  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{3}  =  *\{ 0, 1, 2, 3, 4 *\}  =  \boxed{  5  }  }'),
                      array( display => 'on',  latex => '{  p_{4}  =  \lpr\!*( *( p_{3} + 1 *)\overline{\#} *)  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{4}  =  \lpr\!*( 6\overline{\#} *)  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{4}  =  \lpr\!*( *\{ 0, 1, 2, 3, 4, 5 *\}\overline{\#} *)  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{4}  =  \lpr( 2 \cdot 3 \cdot 5 )  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{4}  =  \lpr( 30 )  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{4}  =  *\{ 0, 1, 2, 3, 4, 5, 6 *\}  =  \boxed{  7  }  }'),
                      array( display => 'on',  latex => '{  p_{5}  =  \lpr\!*( *( p_{4} + 1 *)\overline{\#} *)  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{5}  =  \lpr\!*( 8\overline{\#} *)  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{5}  =  \lpr\!*( *\{ 0, 1, 2, 3, 4, 5, 6, 7 *\}\overline{\#} *)  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{5}  =  \lpr( 2 \cdot 3 \cdot 5 \cdot 7 )  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{5}  =  \lpr( 210 )  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{5}  =  *\{ 0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10 *\}  =  \boxed{  11  }  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'bis ins Unendliche.'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'text', array( text => array(
                    'Und so können wir dann alle endlichen Primzahlen fortwährend berechnen.'."\n".
                    ''))),

                    ))),

                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Natuerliche-Zahlen-ueber-Zaehlen-der-Primzahlen-rekonstruieren', text =>

                'Die natürlichen Zahlen über das Zählen der Primzahlen rekonstruieren', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Vereinigen wir die Mengen, die allen oben induktiv gezählten Primzahlen entsprechen, erhalten wir'."\n".
                    'alle natürlichen Zahlen.'."\n".
                    ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Es existiere also die Menge'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  ω  =  \mathbb{N}  =  \bigcup_{ p \in \mathbb{P} } \lpr\!*( p\overline{\#} *)  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  ω  =  \mathbb{N}  =  \bigcup_{ p \in \mathbb{P} } p  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'aller endlichen natürlichen Zahlen, die aus allen Primzahlen rekonstruiert'."\n".
                      'und wegen Formel \jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-p-i-ist-lpr-MengenPrimfakultaet-p-i}'."\n".
                      'auch direkt mit Primzahlen definiert werden kann.'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'text', array( text => array(
                    'Über die Erzeugung der Menge aller Primzahlen erzeugen wir auch die Menge aller natürlichen Zahlen.'."\n".
                    'Dies kommt unserer Vermutung schon sehr nahe.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                      
                'Der Beweis der Primzahlprodukt-Vermutung', subline =>
                  'Wenn das Zählen der natürlichen Zahlen in Primzahlen ins Unendliche zu \lm{ ω } übergeht')),

                  array( 'notice', array( Display => 'hideContent', text => array(
                    // '• Den Ausdruck ›Erzeugungskombinatorik‹ auch im oder nach dem Beweis wieder aufgreifen:',
                    // '– Dieser steht im Zusammenhang mit der Beschreibung der endlichen und aktual unendlichen natürlichen Zahlen durch das Primturm-Potenzraster.',
                    ))),

                  array( 'text', array( text => array(
                    'Das besondere Verhalten des Primturm-Potenzrasters im Zusammenhang mit der Mengen-Primfakultät einer Primzahl als Parameter,'."\n".
                    'wie eben dargelegt, können wir jetzt durch den Übergang ins Unendliche zu \lm{ ω }'."\n".
                    'für den Beweis nutzen, weil wir auf diese Weise, wie oben erklärt, auch alle natürlichen Zahlen rekonstruieren:'."\n",
                      'Da \lm{ ω } die Menge der natürlichen Zahlen \lm{ \mathbb{N} } repräsentiert,'."\n".
                    'enthält es natürlich auch alle endlichen Primzahlen.'."\n".
                    'Das zur vollständigen Induktion gehörende Einheits-Primexponentenobjekt \lm{ ω\overline{\#} } ist also'."\n".
                    'das vollständige Einheits-Primexponentenprodukt aller endlichen Primzahlen, wie schon gesagt.'."\n",
                      'Nachfolgend zeigen wir zunächst, dass das lückenlose Primturm-Potenzraster'."\n".
                    'dieses Einheits-Primexponentenobjekts tatsächlich den lückenlosen Anfang \lm{ ω } besitzt.'."\n".
                    'Aus diesem Ergebnis leiten wir anschließend die kanonische Begründung des Identifikationssatzes her.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h5', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                  'Abgrenzung zur extensionalen Gleichheit', subline =>
                    '')),
                  array( 'text', array( text => array(
                    'Der folgende Beweis behauptet nicht, dass das nackte von-Neumann-Ordinal \lm{ ω } in ZFC bereits von sich aus'."\n".
                    'eine Primfaktorzerlegung oder eine Primturmmenge besitzt.'."\n".
                    'Definiert wird vielmehr ein ZFC-internes Einheits-Primexponentenobjekt'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  ω\overline{\#}  :=  \prodx_{ p \in \mathbb{P} }  p  \;\; .  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-Mengen-Primfakultaet-Def-Produkt-alle-p}', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    'Für dieses Objekt wird gezeigt, dass sein lückenloser Zahlenwert genau \lm{ ω } ist:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \lpr*( ω\overline{\#} *)  =  ω  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-ist-lueckenlose-MengenPrimfakultaet-omega}', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    'Die spätere Schreibweise'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  ω  \equiv_{kan}  ω\overline{\#}  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-equiv-kan-MengenPrimfakultaet-omega}', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    'bezeichnet daher eine kanonische Identifikation innerhalb der eingeführten Primexponentenstruktur,'."\n".
                    'nicht eine rohe extensionale Gleichheit des von-Neumann-Ordinals mit einem gewöhnlichen unendlichen Produkt.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Satz-1-Grenzuebergangsprinzip-der-Mengen-Primfakultaet', text =>
                  'Satz 1: Grenzübergang und Lückenabstieg der Mengen-Primfakultät', subline =>
                    '')),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Wenn eine Folge der Primturm-Potenzraster endlicher Mengen-Primfakultäten'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \pr*( p_{i}\overline{\#} *)  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'für jede endliche Primzahl \lm{ p_{i} } das lückenlose Anfangssegment'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \lpr*( p_{i}\overline{\#} *)  =  *\{ 0, 1, 2, 3, 4, 5, 6, \cdots p_{i} - 1 *\}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'erzeugt und die \lm{ p_{i} } gegen die vollständige Primzahlerzeugung übergehen, dann erzeugt der Grenzparameter'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  ω\overline{\#}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'das vollständige lückenlose Anfangssegment'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \mathbb{N}  =  ω  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Also:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \lpr*( ω\overline{\#} *)  =  ω  \;\; .  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-ist-lueckenlose-MengenPrimfakultaet-omega}', label_incr => false),
                    ))),

                  array( 'headline', array( headlineTag => 'h5', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                  'Beweis', subline =>
                    '')),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Sei'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  P_{ω}  :=  \prodx_{ p \in \mathbb{P} }  p  \\\  \quad\;  =  (2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdot \cdots)_{\#}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'das vollständige Einheits-Primexponentenprodukt aller endlichen Primzahlen.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Da jede endliche Primzahl \lm{ p \in \mathbb{P} } genau einfach vorkommt, gilt'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( \forall p \in \mathbb{P} *) *[  v_{p}*( P_{ω} *)  =  1  *]  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Damit ist die Primturmmenge von \lm{ P_{ω} } nach Formel \jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-def-pt-mit-vp}'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \pt*( P_{ω} *)  =  *\{  p^{v_{p}*( P_{ω} *)}  *|*  p \in \mathbb{P} , 0 < v_{p}*( P_{ω} *)  *\}  \\\ \qquad\;\;\;  =  *\{  p^{1}  *|*  p \in \mathbb{P}  *\}  =  \mathbb{P}  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Also besteht \lm{ \pt*( P_{ω} *) } genau aus allen endlichen Primzahlen:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \pt*( P_{ω} *)  =  *\{ 2, 3, 5, 7, 11, 13, \cdots *\}  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Das zugehörige Primturm-Potenzraster ist nach Formel \jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-def-pr} daher'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \pr*( P_{ω} *)  =  \{ 0, 1 \} \; \cup \; *\{  {\displaystyle  \prodx_{ t \in \pt*( P_{ω} *) } \! t^{k_{t}}  }  *|*  *( k_{t} *)_{t \in \pt*( P_{ω} *)} \in E_{\infty, \pt*( P_{ω} *)}  *\}  \\\ \qquad\;\;\;\,  =  \{ 0, 1 \} \; \cup \; *\{  {\displaystyle  \; \prodx_{ p \in \mathbb{P} } p^{k_{p}}  }  *|*  *( k_{p} *)_{p \in \mathbb{P}} \in E_{\infty, \mathbb{P}}  *\}  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \pr*( ω\overline{\#} *)  =  *\{  0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, \cdots \\\ \qquad\qquad\qquad\qquad\qquad \vdots \\\ \qquad\qquad\qquad\qquad\qquad\, 2^{0} \cdot 3^{0} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2 \cdot 3 \cdot 5^{0} \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2 \cdot 3^{0} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2^{0} \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, \color{Bittersweet}{ 2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots }\color{formcolor}{,} \\\ \qquad\qquad\qquad\qquad\qquad\, 2^{2} \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2 \cdot 3^{2} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2^{3} \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2 \cdot 3 \cdot 5^{2} \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2^{2} \cdot 3^{2} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, \vdots \\\ \qquad\qquad\qquad\qquad\qquad\, 2^{ω}, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2^{ω} \cdot 2, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2^{ω} \cdot 3, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, \vdots \;  *\}_{\#}  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-pr-MengenPrimfakultaet-omega}', label_incr => false),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'wobei \lm{ E_{\infty, \mathbb{P}} \subset \mathbb{On} } die zugelassene Menge ordinaler Exponenten bezeichnet,'."\n".
                      'die bei der Definition des Primturm-Potenzrasters in Formel \jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-def-pr}'."\n".
                      'nachfolgend festgelegt wurde, um das Lückenargument besser kontrollierbar zu machen.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\anchor{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:1-Endliche-natuerliche-Zahlen-im-Raster}{}\bold{1. Alle endlichen natürlichen Zahlen liegen im Raster}'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Sei'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  n  \in  \mathbb{N}  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Falls \lm{ n = 0 } oder \lm{ n = 1 }, gilt unmittelbar'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  n  \in  \pr*( P_{ω} *)  \;\; ,  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'da \lm{ 0, 1 \in \pr*( P_{ω} *) }.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                    'Sei nun \lm{ n \ge 2 }.'."\n".
                    'Dann besitzt \lm{ n } nach der eindeutigen Primfaktorzerlegung eine Darstellung'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  n  =  p_{1}^{a_{1}} \cdot p_{2}^{a_{2}} \cdot \cdots \cdot p_{m}^{a_{m}}  \;\; ,  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'wobei'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  p_{1}, p_{2}, \cdots , p_{m}  \in  \mathbb{P}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'endliche Primzahlen sind und'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  a_{1}, a_{2}, \cdots , a_{m}  \in  \mathbb{N}_{>0}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'endliche Exponenten.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Da'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \pt*( P_{ω} *)  =  \mathbb{P}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'gilt, kommen alle Primzahlen \lm{ p_{i} } als Primzahltürme im Raster von \lm{ P_{ω} } vor.'."\n".
                      'Da außerdem alle endlichen Exponenten in \lm{ E_{\infty,\pt( P_{ω} )} } enthalten sind, kann \lm{ n } als Element von \lm{ \pr*( P_{ω} *) } erzeugt werden.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Also gilt'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( \forall n \in ω *) *[  n  \in  \pr*( P_{ω} *)  *]  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Damit folgt'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  ω  \subseteq  \pr*( P_{ω} *)  \;\; .  }',
                                          label_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-Teilmenge-gleich-pr-p-omega', label_text => '\name{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-Teilmenge-gleich-pr-p-omega}', label_incr => true),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Der gesamte endliche Anfang liegt also lückenlos im Primturm-Potenzraster von \lm{ P_{ω} }.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\bold{2. Definition des lückenlosen Anfangs}'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Wir verwenden nun die Definition des lückenlosen Anfangs'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \lpr(n)  :=  *\{  x \in \mathbb{N}_{\infty,v_{p}}  *|*  [0 , x]_{\mathbb{N}_{\infty,v_{p}}} \subseteq \pr(n)  *\}  \;\; ,  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-def-lpr-n}', label_incr => false),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'wobei laut Definition der \jump{OM:SupNum:Algebraische-Grundlagen:Formalien:Intervall-Menge}{Intervall-Menge}'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  [0 , x]_{\mathbb{N}_{\infty,v_{p}}}  =  *\{  y \in \mathbb{N}_{\infty,v_{p}}  *|*  0 \le y \le x  *\}  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Damit ist \lm{ \lpr( n ) } der größte lückenlose Anfangsabschnitt des Primturm-Potenzrasters \lm{ \pr(n) }'."\n".
                      'bezüglich der Ordnung von \lm{ \mathbb{N}_{\infty,v_{p}} }.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Aus'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  ω  \subseteq  \pr*( P_{ω} *)  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-Teilmenge-gleich-pr-p-omega}', label_incr => false),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'folgt unmittelbar, dass jeder endliche Anfangsabschnitt lückenlos in \lm{ \pr*( P_{ω} *) } enthalten ist.'."\n".
                      'Für jedes'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  m  \in  ω  =  \mathbb{N}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'gilt also'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  [0 , m]_{\mathbb{N}_{\infty,v_{p}}}  \subseteq  \pr*( P_{ω} *)  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Daher gilt'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  ω  \subseteq  \lpr*( P_{ω} *)  \;\; .  }',
                                          label_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-Teilmenge-lpr-P-omega', label_text => '\name{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-Teilmenge-lpr-P-omega}', label_incr => true),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\anchor{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:3-Aktual-unendlichen-Bereich-Luecken}{}\bold{3. Oberhalb des endlichen Anfangs, also im aktual unendlichen Bereich, treten notwendig Lücken auf}'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Es bleibt zu zeigen, dass kein aktual unendliches Rasterelement zu \lm{ \lpr*( P_{ω} *) } gehört.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\bold{Lemma 6: Lückenabstiegsprinzip – Lückenabstieg im aktual unendlichen Bereich​}'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Dieses Lemma ist als Strukturlemma der hier eingeführten Primexponentenordnung zu verstehen.'."\n".
                      'Es folgt aus der Definition des lückenlosen Anfangssegments, der Ordnung des Primturm-Potenzrasters'."\n".
                      'und der Unterscheidung zwischen endlichem Anfang und aktual unendlichem Bereich.'."\n".
                      'Es behauptet nicht, dass die reine von-Neumann-Ordinalordnung'."\n".
                      'ohne diese zusätzliche Primexponentenstruktur bereits eine solche Rasterordnung enthält.'."\n".
                      ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Sei'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  x  \in  \pr*( P_{ω} *) \setminus ω  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'ein beliebiges aktual unendliches Rasterelement.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Seien'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  D_{\text{fin}}  :=  *\{  \prod_{ p \in F_{\text{fin}} } p  *|*  F_{\text{fin}} \subseteq \mathbb{P}, F_{\text{fin}} \; \text{endlich}  *\}  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-def-D-fin}', label_incr => false),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'endliche einpotenzige Primzahlprodukte, das leere Produkt mit Wert \lm{ 1 } ist erlaubt.'."\n",
                      'Wie oben eingeführt, leben die Terme'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( d \in D_{\text{fin}} *) *( n \in \mathbb{N}_{>0} *) *[  \frac{ P_{ω} }{ d } - n  \in  \mathbb{N}_{\infty,v_{p}}  *]  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'im umgebenden geordneten Primexponenten-Termraum, während \lm{ \pr*( P_{ω} *) }'."\n".
                      'nur die reinen Primexponentenproduktformen enthält.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Dann gilt das \italic{Lückenabstiegsprinzip}, das sich formal schreiben lässt als:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \, *( \forall x \in \pr*( P_{ω} *) \setminus ω *) *( \exists d \in D_{\text{fin}} *) *( \exists n \in \mathbb{N}_{>0} *) \\\ *[  0 \le \frac{ P_{ω} }{ d } - n \le x  \land  \frac{ P_{ω} }{ d } - n \notin \pr*( P_{ω} *)  *]  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-Lueckenabstiegsprinzip}', label_incr => false),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\bold{Beweis Lemma 6: Lückenabstiegsprinzip}'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Der Beweis des Lückenabstiegsprinzips basiert auf zwei Schritten:'."\n".
                      'Zuerst nutzen wir die ordinale Struktur des Raumes, um jedes aktual unendliche Rasterelement'."\n".
                      'über Quotienten einzugrenzen (\bold{Unterlemma 6a}).'."\n".
                      'Danach zeigen wir normalformtheoretisch im Primexponenten-Termraum,'."\n".
                      'dass jede endliche additive Verschiebung eines solchen Quotienten zwingend'."\n".
                      'aus dem erzeugten Raster fällt (\bold{Unterlemma 6b}).'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\italic{\bold{Unterlemma 6a: Quotientenabstieg – Quotienten-Koinitialität}}'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Nach der Definition der Ordnung \lm{ ≤_{\infty,v_{p}} } ist die Menge'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \mathcal{L}\!*( P_{ω} *)  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'koinitial im aktual unendlichen Bereich von \lm{ \mathbb{N}_{\infty,v_{p}} }.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Wegen \lm{ \pr*( P_{ω} *) \subseteq \mathbb{N}_{\infty,v_{p}} } heißt das:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \boxed{\;\;  \; *( \forall x \in \pr*( P_{ω} *) \setminus ω *) *( \exists d \in D_{\text{fin}} *) *( \exists n \in \mathbb{N}_{>0} *) \;\; \\\ \;\; *[  0 \le \frac{ P_{ω} }{ d } - n \le x  *]  \;\;}  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'In Worten:'."\n".
                      'Unterhalb jedes aktual unendlichen Rasterelements \lm{ x } liegt ein Vorgänger in endlichem Abstand'."\n".
                      'zu einem Quotienten aus dem Zähler mit Wert des Einheits-Primexponentenprodukts \lm{ P_{ω} }'."\n".
                      'geteilt durch einen Nenner eines endlichen einpotenzigen Primzahlprodukts.  \lm{ \qqed }'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\italic{\bold{Unterlemma 6b: Normalform-Rasterausschluss additiver Verschiebungen}}'."\n".
                      ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Für jeden endlichen Divisor \lm{ d \in D_{\text{fin}} } und jede endliche additive Verschiebung'."\n".
                      '\lm{ n \in \mathbb{N}_{>0} } gilt:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \frac{ P_{ω} }{ d } - n  \notin  \pr*( P_{ω} *)  }'),
                    ))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\italic{\bold{Begründung Unterlemma 6b}}'."\n".
                      ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Der Quotient'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \frac{ P_{ω} }{ d }  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'ist ein reines Rasterelement des Primturm-Potenzrasters \lm{ \pr*( P_{ω} *) }.'."\n".
                      'Er besitzt eine reine Primexponentenproduktform, also eine Monom-Normalform.'."\n".
                      'Der Term'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \frac{ P_{ω} }{ d } - n  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'lebt dagegen im umgebenden geordneten Primexponenten-Termraum.'."\n".
                      'Er ist keine reine Primexponentenproduktform, sondern eine additive Verschiebung'."\n".
                      'eines reinen aktual unendlichen Rasterelements:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \frac{ P_{ω} }{ d } - n  =  1 \cdot *( \frac{ P_{ω} }{ d } *) - n \cdot 1  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Damit besitzt dieser Ausdruck eine zweigliedrige Normalform mit'."\n".
                      'einem führenden aktual unendlichen Term und einem endlichen Korrekturterm.'."\n".
                      'Solche additiven Verschiebungen gehören gemäß der Definition'."\n".
                      'des reinen Primturm-Potenzrasters nicht zu \lm{ \pr*( P_{ω} *) },'."\n".
                      'denn dessen Elemente sind ausschließlich reine Primexponentenproduktformen'."\n".
                      'ohne additive Korrekturterme.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Folglich gilt:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \boxed{\;\;  \; *( \forall d \in D_{\text{fin}} *) *( \forall n \in \mathbb{N}_{>0} *) \;\; \\\\ \;\; *[  \frac{ P_{ω} }{ d } \in \pr*( P_{ω} *)  \land  \frac{ P_{ω} }{ d } - n \notin \pr*( P_{ω} *)  *]  \;\;}  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Damit ist gezeigt, dass jeder endliche additive Vorgänger eines solchen Quotienten eine Lücke des Primturm-Potenzrasters bildet.  \lm{ \qqed }'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\italic{\bold{Fortsetzung des Beweises des Lemmas 5}}'."\n".
                      ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Wir führen nun Unterlemma 6a und Unterlemma 6b zusammen.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Sei \lm{ x \in \pr*( P_{ω} *) \setminus ω } ein aktual unendliches Rasterelement.'."\n".
                      'Nach \bold{Unterlemma 6a} wird \lm{ x } im lückenlosen Anfangsvergleich durch Quotienten der Form'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( d \in D_{\text{fin}} *) *[  \frac{ P_{ω} }{ d }  *]  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'ordnungstheoretisch eingegrenzt.'."\n".
                      'Insbesondere existiert unterhalb von \lm{ x } ein endlicher additiver Vorgänger eines solchen Quotienten,'."\n".
                      'also ein Term der Form'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( d \in D_{\text{fin}} *) *( n \in \mathbb{N}_{>0} *) *[  \frac{ P_{ω} }{ d } - n  *]  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Nach \bold{Unterlemma 6b} gehört dieser Term nicht zum reinen Primturm-Potenzraster:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \frac{ P_{ω} }{ d } - n  \notin  \pr*( P_{ω} *)  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Damit liegt unterhalb von \lm{ x }, aber oberhalb des endlichen Anfangs,'."\n".
                      'ein Element des umgebenden geordneten Primexponenten-Termraums, das nicht zum Raster gehört.'."\n".
                      'Also ist das Anfangssegment bis \lm{ x } nicht lückenlos im Raster enthalten:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  [0, x]_{\mathbb{N}_{\infty,v_{p}}}  \not\subseteq  \pr*( P_{ω} *)  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Folglich kann x nicht zum lückenlosen Anfang des Primturm-Potenzrasters gehören.'."\n".
                      'Da \lm{ x \in \pr*( P_{ω} *) \setminus ω } beliebig war, gilt:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \lpr*( P_{ω} *)  \subseteq  ω  }',
                                          label_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-lpr-P-omega-Teilmenge-omega', label_text => '\name{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-lpr-P-omega-Teilmenge-omega}', label_incr => true),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'So gilt dann schließlich auch:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \boxed{\;\;  \; *( \forall x \in \pr*( P_{ω} *) \setminus ω *) *( \exists d \in D_{\text{fin}} *) *( \exists n \in \mathbb{N}_{>0} *) \;\; \\\ \;\; *[  0 \le \frac{ P_{ω} }{ d } - n \le x  \land  \frac{ P_{ω} }{ d } - n \notin \pr*( P_{ω} *)  *]  \;\;}  }',
                                          label_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-Lueckenabstiegsprinzip', label_text => '\name{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-Lueckenabstiegsprinzip}', label_incr => true),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Damit ist das gesamte \bold{Lemma 6} und damit das Lückenabstiegsprinzip bewiesen.  \lm{ \qqed }'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\anchor{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:4-Ergebnis}{}\bold{4. Ergebnis}'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Aus dem bewiesenen Lückenabstiegsprinzip folgt, dass ein aktual unendliches Primexponentenprodukt'."\n".
                      'wie \lm{ P_{ω} } zwar als reines Rasterelement des Primturm-Potenzrasters existiert,'."\n".
                      'aber nicht in den lückenlosen Anfangsbereich dieses Rasters eingebettet werden kann.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Der Grund liegt in den additiven Vorgängern solcher aktual unendlichen Rasterelemente.'."\n".
                      'Für jeden endlichen Divisor \lm{ d \in D_{\text{fin}} } ist der Quotient'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \frac{ P_{ω} }{ d }  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'ein reines Rasterelement des Primturm-Potenzrasters \lm{ \pr*( P_{ω} *) }.'."\n".
                      'Seine endlichen additiven Vorgänger'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( n \in \mathbb{N}_{>0} *) *[  \frac{ P_{ω} }{ d } -n  *]  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'leben dagegen im umgebenden geordneten Primexponenten-Termraum.'."\n".
                      'Nach \bold{Unterlemma 6b} besitzen sie keine reine Primexponentenproduktform,'."\n".
                      'sondern eine zweigliedrige Normalform:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \frac{ P_{ω} }{ d } - n  =  1 \cdot *( \frac{ P_{ω} }{ d } *) - n \cdot 1  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Sie haben also einen führenden aktual unendlichen Term und einen endlichen Korrekturterm.'."\n".
                      'Damit gehören sie nicht zum reinen Primturm-Potenzraster:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \frac{ P_{ω} }{ d } - n  \notin  \pr*( P_{ω} *)  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Unterhalb jedes solchen aktual unendlichen Quotienten liegt daher'."\n".
                      'eine \lm{ ω }-lange Kette endlicher additiver Verschiebungen,'."\n".
                      'die im umgebenden Primexponenten-Termraum existieren, aber aus dem reinen Raster herausfallen.'."\n".
                      'Diese Terme bilden Lückenzeugen.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Nach \bold{Unterlemma 6a} wird jedes aktual unendliche Rasterelement'."\n".
                      'im lückenlosen Anfangsvergleich durch solche Quotienten'."\n".
                      'und ihre endlichen additiven Vorgänger erfasst.'."\n".
                      'Daher liegt unterhalb jedes aktual unendlichen Rasterelements ein Lückenzeuge.'."\n".
                      'Folglich kann kein aktual unendliches Rasterelement zum lückenlosen Anfang'."\n".
                      'des Primturm-Potenzrasters gehören.'."\n",
                      'Damit gilt:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \lpr*( P_{ω} *)  \subseteq  ω  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-lpr-P-omega-Teilmenge-omega}', label_incr => false),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Andererseits wurde zuvor aus dem \jump{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Beweisstrategie-generative-Primzahl-Induktions-Lemma}{generativen Primzahl-Induktions-Lemma}'."\n".
                      'über die vollständige Induktion aller endlichen Primzahlstufen gezeigt,'."\n".
                      'dass jede endliche natürliche Zahl durch das einpotenzige Primturm-Potenzraster'."\n".
                      'der aufsteigenden Mengen-Primfakultäten erfasst wird:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  ω  \subseteq  \lpr*( P_{ω} *)  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-Teilmenge-lpr-P-omega}', label_incr => false),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Aus beiden deduktiv bewiesenen Inklusionen folgt:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \lpr*( P_{ω} *)  =  ω  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Da nach Formel \jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-Mengen-Primfakultaet-Def-Produkt-alle-p}'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  P_{ω}  =  ω\overline{\#}  =  \prodx_{ p \in \mathbb{P} }  p  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'das vollständige Einheits-Primexponentenprodukt aller endlichen Primzahlen ist, erhalten wir:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \boxed{\;\;  \lpr*( ω\overline{\#} *)  =  ω  \;\;}  }',
                                          label_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-ist-lueckenlose-MengenPrimfakultaet-omega', label_text => '\name{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-ist-lueckenlose-MengenPrimfakultaet-omega}', label_incr => true),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Das vollständige Einheits-Primexponentenprodukt aller endlichen Primzahlen erzeugt'."\n".
                      'also genau den endlichen Anfang lückenlos.'."\n".
                      'Oberhalb von \lm{ ω }, also im aktual unendlichen Bereich, treten notwendig Lücken auf.'."\n".
                      'Daher ist der kanonische lückenlose Zahlenwert von \lm{ ω\overline{\#} } genau \lm{ ω }.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Was wir zeigen wollten.  \lm{ \qqed }'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                  'Herleitung und Motivation der Identifikation von \lm{ ω } und \lm{ ω\overline{\#} }', subline =>
                    '')),
                  array( 'text', array( text => array(
                    'Wir betrachten nun die zuvor ermittelten endlichen Entsprechungen im Hinblick auf'."\n".
                    'ihren Übergang zum aktual unendlichen von-Neumann-Ordinal \lm{ ω }.'."\n".
                    'Soweit die folgenden Übergänge noch mit einer fraglichen Entsprechung notiert werden,'."\n".
                    'sind sie zunächst als motivierende strukturelle Fortsetzungen zu verstehen'."\n".
                    'und noch nicht als bewiesene kanonische Identifikation.'."\n".
                    'Im weiteren Verlauf tritt mit der erzeugungshomogenen Restklassenzerlegung von \lm{ ω }'."\n".
                    'zudem eine neue strukturelle Eigenschaft hinzu,'."\n".
                    'die diesen Übergang unabhängig von der Primexponentendarstellung zusätzlich beleuchtet.'."\n".
                    ''))),
                  array( 'text', array( text => array(
                    'Für jede endliche natürliche Zahl \lm{ n } ist ihre Primturmstruktur durch ihre eindeutige Primfaktorzerlegung bestimmt.'."\n".
                    'Es liegt daher nahe im aktual unendlichen Übergang nach einer entsprechenden Primturmstruktur von \lm{ ω } zu fragen.'."\n".
                    'Streng genommen besitzt das nackte von-Neumann-Ordinal \lm{ ω } vor dem Beweis noch keine Primturmmenge.'."\n".
                    'Die Schreibweisen \lm{ \pt(ω) } und \lm{ \pr(ω) } sind hier daher als motivierende Übergangsschreibweisen zu verstehen.'."\n".
                    'Diese fraglichen Entsprechungen sind, wie gesagt, noch nicht die kanonische Identifikation selbst.'."\n".
                    'Sie zeigen lediglich, welche Struktur der Beweis anschließend rechtfertigen muss.'."\n",
                      'Als erstes sehen wir eine \jump{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Lemma2}{Entsprechung jeder endlichen natürlichen Zahl und ihrer Primturmzerlegung},'."\n".
                    'die wir sogleich als zu \lm{ ω } und seiner Primturm-Darstellung des zu ihm gehörenden Primexponentenobjekts übergehend notieren:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( \forall n \in \mathbb{N} *) *[  n  \widehat{=}  \pt(n)  *]  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-n-entspricht-pt-n}', label_incr => false),
                      array( display => 'on',  latex => '{  *( n \rightarrow ω *) *[  ω  ?\widehat{=}  \pt(ω)  *]  }'),
                    ))),
                  array( 'text', array( text => array(
                    'Naiv vermuten wir also im Übergang eine Primturm-Darstellung von \lm{ ω } mit zu ihr gehörendem Primexponentenprodukt,'."\n".
                    'ohne schon zu wissen wie diese aussieht, oder, dass \lm{ ω } vielleicht gar selber eine aktual unendliche Primzahl ist.'."\n",
                      'Dann haben wir die'."\n".
                    '\jump{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Lemma3}{Entsprechung einer jeden endlichen natürlichen Zahl und ihrem Primturm-Potenzraster},'."\n".
                    'die wir auch als zu \lm{ ω } übergehend notieren:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( \forall n \in \mathbb{N} *) *[  n  \widehat{=}  \pr( n )  *]  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-n-entspricht-pr-n}', label_incr => false),
                      array( display => 'on',  latex => '{  *( n \rightarrow ω *) *[  ω  ?\widehat{=}  \pr( ω )  *]  }'),
                    ))),
                  array( 'text', array( text => array(
                    'Zusätzlich haben wir die Gleichheit einer jeden endlichen Primzahl mit ihrem lückenlosen Primturm-Potenzraster,'."\n".
                    'die wir nun ebenso als zu \lm{ ω } übergehend notieren:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( \forall p_{i} \in \mathbb{P} *) *[  p_{i}  =  \lpr\!*( p_{i}\overline{\#} *)  *]  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-p-i-ist-lpr-MengenPrimfakultaet-p-i}', label_incr => false),
                      array( display => 'on',  latex => '{  *( p_{i} \rightarrow ω *) *[  ω  =  \lpr\!*( ω\overline{\#} *)  *]  }'),
                    ))),
                  array( 'text', array( text => array(
                    'Diesen Übergang haben wir ja gerade zuvor mit Formel \jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-ist-lueckenlose-MengenPrimfakultaet-omega} bewiesen.'."\n",
                      'Weiter ist es uns gelungen, die genau nachfolgende endliche Primzahl aus den Primzahlen vor ihr zu errechnen'."\n".
                    'und damit auf anderem Wege die Menge aller endlichen natürlichen Zahlen zu rekonstruieren:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( \forall p_{i - 1}, p_{i} \in \mathbb{P} *) *[  p_{i}  =  \lpr\!*( *( p_{i - 1} + 1 *)\overline{\#} *)  *]  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-p-i-aus-Vorgaenger-p-i-minus-1}', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    'Die entstehenden Primzahlen \lm{ p_{i} } enthalten in ihrer von-Neumann-Mengendarstellung'."\n".
                    'jeweils alle früheren Primzahlen \lm{ p_{j} } mit \lm{ j < i }.'."\n".
                    'Beim Größerwerden von \lm{ i } werden so nach und nach alle endlichen Primzahlen erfasst.'."\n".
                    'Im Übergang über alle endlichen Indizes führt dies zu der Menge aller endlichen natürlichen Zahlen,'."\n".
                    'die alle endlichen Primzahlen enthält, nämlich zu ω selbst'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( i \rightarrow  ω *) *[  \sup_{ i < ω }  p_{i}  =  ω  *]  \;\; ,  }'),
                    ))),
                  array( 'text', array( text => array(
                    'was ebenso für eine Rekonstruktion der Menge der endlichen natürlichen Zahlen'."\n".
                    'durch die in ihnen enthaltenen Primzahlen steht.'."\n",
                      'Dann wissen wir noch, dass jede endliche Primzahl ihrer Mengen-Primfakultät entspricht,'."\n".
                    'was wir auch als zu \lm{ ω } übergehend notieren:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( \forall p_{i} \in \mathbb{P} *) *[  \lpr*( p_{i}\overline{\#} *)  =  p_{i}  \widehat{=}  p_{i}\overline{\#}  *]  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-p-i-entspricht-MengenPrimfakultaet-p-i}', label_incr => false),
                      array( display => 'on',  latex => '{  *( p_{i} \rightarrow ω *) *[  \lpr*( ω\overline{\#} *)  =  ω  ?\widehat{=}  ω\overline{\#}  *]  }'),
                    ))),
                  array( 'text', array( text => array(
                    'Wobei die Gleichheit und die Entsprechung im Endlichen nur für Primzahlen gegeben ist,'."\n".
                    'nicht aber für alle natürlichen Nicht-Primzahlen, die größer gleich \lm{ 2 } sind:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( \forall n \in \mathbb{N}_{\ge 2} \setminus \mathbb{P} *) *[  \lpr\!*( n\overline{\#} *)  \neq  n  \;\;\;\mathrel{\rlap{\mkern-1mu\lower-.3ex\hbox{$\left.\vphantom{\widehat{=}}\middle/\right.$}}\widehat{=}}\;\;\;  n\overline{\#}  *]  }'),
                    ))),
                  array( 'text', array( text => array(
                    'Der letzte gezeigte Übergang, mit seiner Gleichheit und Entsprechung, gilt also ausschließlich von endlichen Primzahlen zu \lm{ ω }.'."\n".
                    'Wir erkennen, wie eng jede Primzahl sowie auch \lm{ ω } über ihre Mengen-Primfakultät'."\n".
                    'mit dem lückenlosen Primturm-Potenzraster verknüpft ist.'."\n",
                      'Insgesamt erkennen wir auch, wie eng \lm{ ω } mit beidem, der vollständigen Induktion endlicher Primzahlen'."\n".
                    'und der vollständigen Induktion natürlicher Zahlen, verknüpft ist.'."\n".
                    'Es wird sichtbar, dass die Erzeugung jeder endlichen Primzahl auf der Mengen-Primfakultät'."\n".
                    'der in ihrer Mengendarstellung enthaltenen Vorgänger-Primzahlen basiert.'."\n".
                    'In diesem Sinne basiert auch die Erzeugung von \lm{ ω } auf der Mengen-Primfakultät'."\n".
                    'seiner endlichen Vorgänger-Primzahlen, also auf dem vollständigen Einheits-Primexponentenprodukt'."\n".
                    'aller endlichen Primzahlen.'."\n",
                      'Das von-Neumann-Ordinal \lm{ ω } stellt klassisch die Anzahl aller endlichen natürlichen Zahlen dar.'."\n".
                    'Wir sehen, dass seine Erzeugung auf einem Primexponentenprodukt beruht, dass jede endliche Primzahl'."\n".
                    'in einfacher Potenz beinhaltet.'."\n".
                    'Auch nur eine fehlende Primzahl oder nur eine Primzahl in höherer Potenz als der ersten würden dazu führen,'."\n".
                    'dass ihr lückenloses Primturm-Potenzraster im Endlichen eine Lücke bekäme.'."\n",
                      'Bezüglich des vorstehenden Übergangs könnten wir auf die Idee kommen,'."\n".
                    'dass nicht nur alle \lm{ p_{i} } Primzahlen sind, sondern auch \lm{ ω } eine Primzahl wäre,'."\n".
                    'wenn dann auch eine aktual unendlich große.'."\n",
                      'So ist die Frage zu klären: entspricht \lm{ ω } selber einer Primzahl,'."\n".
                    'wie die vorstehende Gleichheit mit Entsprechung suggerieren kann, oder entspricht sie'."\n".
                    'dem Einheits-Primexponentenprodukt aller endlichen Primzahlen?'."\n",
                      'Ich möchte an dieser Stelle darauf hinweisen, dass sich beim Übergang ins Aktual-Unendliche'."\n".
                    'ein grundlegender Wandel vollzieht:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \lpr*( p_{i}\overline{\#} *) = p_{i}  \longrightarrow  \lpr*( ω\overline{\#} *) = ω  }'),
                    ))),
                  array( 'text', array( text => array(
                    'Denn vor dem Übergang gilt:'."\n".
                    'das endliche lückenlose Primturm-Potenzraster gleicht der Mengendarstellung einer Primzahl.'."\n".
                    'Nach dem Übergang gilt:'."\n".
                    'das aktual unendliche lückenlose Primturm-Potenzraster gleicht'."\n".
                    'der Menge aller natürlichen Zahlen und damit der Mengendarstellung des von-Neumann-Ordinals.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h5', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                  'Neue strukturelle Qualität beim Übergang zu \lm{ ω }', subline =>
                    '')),
                  array( 'text', array( text => array(
                    'Beim Übergang von den Mengendarstellungen der endlichen Primzahlen'."\n".
                    'zum von-Neumann-Ordinal \lm{ ω } tritt eine weitere strukturelle Eigenschaft auf,'."\n".
                    'die bei keiner endlichen Primzahl für eine echte Restklassenteilung vorhanden ist.'."\n".
                    ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Sei zunächst \lm{ p_{i} \in \mathbb{P} } eine endliche Primzahl in ihrer von-Neumann-Mengendarstellung'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  p_{i}  =  *\{ 0, 1, \cdots , p_{i} ​− 1 *\}  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Für eine endliche Zahl'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  2  \le  m  <  p_{i}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'lässt sich diese Menge zwar nach Restklassen modulo \lm{ m } zerlegen:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  p_{i}  =  \dot{\bigcup}_{​ r = 0 }^{ m − 1 }  ​R_{r}^{(m)}( p_{i} )  \;\; ,  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'wobei'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  R_{r}^{(m)}( p_{i} )  :=  *\{  n < p_{i}  *|*  n  \equiv  r \;\; (\operatorname{mod} m)  *\}  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Nach dem Divisionsalgorithmus existieren eindeutig bestimmte Zahlen \lm{ q, t \in \mathbb{N} } mit'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( 0 \le t < m *) *[  p_{i}  =  q m + t  *]  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Da \lm{ p_{i} } prim und'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  2  \le  m  <  p_{i}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'ist, kann \lm{ m } kein Teiler von \lm{ p_{i} } sein.'."\n".
                      'Daher gilt'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  0  <  t  <  m  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Die Restklassen werden somit durch den endlichen Rand \lm{ p_{i} }'."\n".
                      'nicht gleichmäßig abgeschlossen:'."\n".
                      'Genau \lm{ t } Restklassen enthalten \lm{ q + 1 } Elemente, während die übrigen'."\n".
                      '\lm{ m - t } Restklassen \lm{ q } Elemente enthalten.'."\n",
                        'Die zunächst gleichartige Erzeugung'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  r, \; r + m, \; r + 2 m, \; r + 3 m, \; \cdots  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'wird bei der endlichen Mengendarstellung von \lm{ p_{i} } also je nach Restklasse'."\n".
                      'an unterschiedlichen Stellen abgebrochen.'."\n".
                      'Damit entsteht für kein'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  2  \le  m  <  p_{i}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'eine Zerlegung der endlichen Primzahl \lm{ p_{i} } in \lm{ m }'."\n".
                      'untereinander gleichartig vollständig erzeugte Restklassen.'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'text', array( text => array(
                    'Beim Übergang zum aktual unendlichen von-Neumann-Ordinal \lm{ ω } entfällt dieser endliche Rand.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h5', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                  'Lemma 7: Erzeugungshomogene Restklassenzerlegung von \lm{ ω }', subline =>
                    '')),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Für jedes endliche'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  m \in \mathbb{N},  \;\; m \ge 2,  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'besitzt das von-Neumann-Ordinal'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on', latex => '{  ω  :=  \mathbb{N}  =  *\{ 0, 1, 2, 3, 4, 5, \cdots *\}  }',
                                          label_text => '\jumpname{OM:BiOrd:Einleitung:Vortext:Equ-Def-omega-gleich-N}', label_incr => false),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'eine kanonische Restklassenzerlegung'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \mathbb{N}  =  \dot{\bigcup}_{​ r = 0 }^{ m − 1 }  ​R_{r}^{(m)}  \;\; ,  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'wobei'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  R_{r}^{(m)}  =  *\{ r, \; r + m, \; r + 2 m, \; r + 3 m, \; \cdots *\}  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Alle \lm{ m } Restklassen besitzen untereinander dieselbe Erzeugungsstruktur:'."\n".
                      'Sie beginnen bei unterschiedlichen Restwerten'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  r  \in  *\{ 0, 1, 2, 3, \cdots , m - 1 *\}  \;\; ,  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'werden danach aber ohne endlichen Abbruch durch dasselbe Erzeugungsgesetz'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  x  \longrightarrow  x + m  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'fortgesetzt.'."\n",
                      'Damit zerfällt \lm{ ω } für jedes endliche \lm{ m \ge 2 } in \lm{ m }'."\n".
                      'paarweise disjunkte\footnote{\const{SupNum_g_footnote_text_Disjunkt}}'."\n".
                      'und untereinander erzeugungshomogene Restklassen.'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'headline', array( headlineTag => 'h6', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                  'Beweis', subline =>
                    '')),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Nach dem Divisionsalgorithmus existieren für jedes'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  n  \in  \mathbb{N}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'eindeutig bestimmte Zahlen'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  q  \in  \mathbb{N}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'und'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  r  \in  *\{ 0, 1, 2, 3, 4, \cdots , m − 1 *\}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'mit'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  n  =  m q + r  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Jede natürliche Zahl gehört daher genau einer Restklasse'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  R_{r}^{(m)}  =  m \mathbb{N} + r  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'an.'."\n".
                      'Somit gilt die disjunkte Zerlegung'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \mathbb{N}  =  \dot{\bigcup}_{​ r = 0 }^{ m − 1 }  ​R_{r}^{(m)}  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Jede Restklasse besitzt die Form'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  R_{r}^{(m)}  =  *\{ r, \; r + m, \; r + 2 m, \; r + 3 m, \; \cdots *\}  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Seien nun'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  r, s  \in  *\{ 0, 1, 2, 3, 4, \cdots , m − 1 *\}  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Dann ordnet die Abbildung'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \varphi_{r,s} : \; R_{r}^{(m)}  \longrightarrow  R_{s}^{(m)}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'mit'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( k \in \mathbb{N} *) *[  \varphi_{r,s}( r + k m )  =  s + k m  *]  \;\; ,  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'dem \lm{ k }-ten erzeugten Element von \lm{ R_{r}^{(m)} }'."\n".
                      'genau das \lm{ k }-te erzeugte Element von \lm{ R_{s}^{(m)} } zu.'."\n",
                      'Die Abbildung ist bijektiv und ordnungserhaltend.'."\n".
                      'Zugleich erhält sie das Erzeugungsgesetz, denn für jede Erzeugungsstufe \lm{ k } gilt'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  (r + (k + 1) m) − (r + k m)  =  m  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'und ebenso'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  (s + (k + 1) m) − (s + k m)  =  m  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Die Restklassen unterscheiden sich somit nur durch ihren Anfangswert,'."\n".
                      'nicht durch die Struktur ihrer fortlaufenden Erzeugung.'."\n",
                      'Im Gegensatz zum endlichen Fall existiert kein oberer Rand,'."\n".
                      'der eine Restklasse früher abbrechen ließe als eine andere.'."\n".
                      'Alle \lm{ m } Restklassen werden nach demselben Erzeugungsgesetz'."\n".
                      'vollständig fortgesetzt.'."\n",
                      'Damit besitzen die Restklassen von \lm{ ω }'."\n".
                      'untereinander dieselbe Erzeugungsstruktur,'."\n".
                      'und'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \mathbb{N}  =  \dot{\bigcup}_{​ r = 0 }^{ m − 1 }  ​R_{r}^{(m)}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'ist für jedes endliche \lm{ m \ge 2 } eine'."\n".
                      'erzeugungshomogene Restklassenzerlegung von \lm{ ω }.'."\n",
                      'Was zu beweisen war.  \lm{ \qqed }'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'headline', array( headlineTag => 'h5', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                  'Bedeutung der erzeugungshomogenen Restklassenzerlegung', subline =>
                    '')),
                  array( 'text', array( text => array(
                    'Damit zeigt sich beim Übergang'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  p_{i}  \longrightarrow  ω  }'),
                    ))),
                  array( 'text', array( text => array(
                    'eine neue strukturelle Qualität.'."\n",
                      'Bei einer endlichen Primzahl \lm{ p_{i} } können die Restklassen einer echten Zerlegung'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  2  \le  m  <  p_{i}  }'),
                    ))),
                  array( 'text', array( text => array(
                    'zwar nach demselben arithmetischen Schema begonnen werden, sie werden jedoch'."\n".
                    'durch den endlichen Rand von \lm{ p_{i} } unterschiedlich abgeschnitten.'."\n".
                    'Eine Zerlegung in vollständig gleichartig erzeugte Teile ist daher nicht möglich.'."\n",
                      'Bei \lm{ ω } entfällt dieser endliche Rand.'."\n".
                    'Für jedes endliche'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  m  \ge  2  }'),
                    ))),
                  array( 'text', array( text => array(
                    'entstehen genau \lm{ m } paarweise disjunkte Restklassen,'."\n".
                    'die untereinander nach demselben Erzeugungsgesetz'."\n".
                    'und ohne unterschiedlichen Abbruch fortgesetzt werden.'."\n",
                      'In diesem strukturellen Sinn zerfällt \lm{ ω } für jedes endliche \lm{ m \ge 2 }'."\n".
                    'in \lm{ m } gleichartig erzeugte Teile:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  ω  =  \mathbb{N}  =  \dot{\bigcup}_{​ r = 0 }^{ m − 1 }  ​R_{r}^{(m)}  }'),
                    ))),
                  array( 'text', array( text => array(
                    'Mit „gleichartig“ ist hier zunächst ausschließlich gemeint,'."\n".
                    'dass die Restklassen untereinander dieselbe Erzeugungsstruktur besitzen.'."\n".
                    'Eine quantitative Bewertung der dadurch entstehenden Teile wird erst später eingeführt.'."\n",
                      'Für jede endliche Primzahl \lm{ p \in \mathbb{P} } gilt insbesondere:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  ω  =  \mathbb{N}  =  \dot{\bigcup}_{​ r = 0 }^{ p − 1 }  *( p \mathbb{N} + r *)  }'),
                    ))),
                  array( 'text', array( text => array(
                    'Das von-Neumann-Ordinal \lm{ ω } besitzt somit gleichzeitig'."\n".
                    'für jede endliche Primzahl \lm{ p } eine kanonische \lm{ p }-fache'."\n".
                    'erzeugungshomogene Restklassenzerlegung.'."\n",
                      'Diese Aussage ist an dieser Stelle noch keine Primexponentenbewertung von \lm{ ω }.'."\n".
                    'Sie zeigt zunächst ausschließlich eine Eigenschaft seiner von-Neumann-Mengendarstellung:'."\n".
                    'Anders als jede endliche Primzahl lässt sich \lm{ ω }'."\n".
                    'für jede endliche Primzahl in untereinander gleichartig erzeugte Restklassen zerlegen.'."\n",
                      'Damit tritt beim Übergang zum Aktual-Unendlichen erstmals'."\n".
                    'eine erzeugungshomogene Zerlegungsstruktur auf,'."\n".
                    'die gleichzeitig mit allen endlichen Primzahlen verknüpft ist.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h5', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                  'Übergang zur aktual unendlichen Entsprechung', subline =>
                    '')),
                  array( 'text', array( text => array(
                    'Für jede endliche Primzahl \lm{ p_{i} } wurde bereits gezeigt:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \lpr*( p_{i}\overline{\#} *)  =  p_{i}  \widehat{=}  p_{i}\overline{\#}  \;\; .  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-p-i-entspricht-MengenPrimfakultaet-p-i}', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    'Die Mengen-Primfakultät \lm{ p_{i}\overline{\#} } bestimmt also'."\n".
                    'über den lückenlosen Anfang ihres Primturm-Potenzrasters eindeutig die zugehörige endliche Primzahl \lm{ p_{i} }.'."\n",
                      'Beim Übergang'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  p_{i}  \rightarrow  ω  }'),
                    ))),
                  array( 'text', array( text => array(
                    'tritt nun zusätzlich die eben bewiesene neue Restklassenstruktur auf:'."\n".
                    'Das von-Neumann-Ordinal \lm{ ω } lässt sich für jede endliche Primzahl \(p\)'."\n".
                    'in \(p\) untereinander erzeugungshomogene Restklassen zerlegen:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  ω  =  \mathbb{N}  =  \dot{\bigcup}_{​ r = 0 }^{ p − 1 }  *( p \mathbb{N} + r *)  \;\; .  }'),
                    ))),
                  array( 'text', array( text => array(
                    'Damit besitzt \lm{ ω } eine erzeugungshomogene Zerlegungsstruktur,'."\n".
                    'die nicht mehr an eine einzelne endliche Primzahl gebunden ist,'."\n".
                    'sondern gleichzeitig mit allen endlichen Primzahlen verknüpft ist.'."\n",
                      'Dies legt nahe, die endliche Entsprechung'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  p_{i}  \widehat{=}  p_{i}\overline{\#}  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-p-i-entspricht-MengenPrimfakultaet-p-i}', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    'im Übergang zum Aktual-Unendlichen auf das vollständige Einheits-Primexponentenprodukt'."\n".
                    'aller endlichen Primzahlen zu erweitern:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  ω\overline{\#}  =  \prodx_{ p \in \mathbb{P} }  p  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-Mengen-Primfakultaet-Def-Produkt-alle-p}', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    'Die entscheidende Frage lautet damit:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \lpr*( ω\overline{\#} *)  =  ω  ?\widehat{=}  ω\overline{\#}  }'),
                    ))),
                  array( 'text', array( text => array(
                    'Oder, als Grenzübergang der endlichen Entsprechungen geschrieben:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( p_{i} \rightarrow ω *) *[  \lpr*( ω\overline{\#} *)  =  ω  ?\widehat{=}  ω\overline{\#}  *]  }'),
                    ))),
                  array( 'text', array( text => array(
                    'Die erzeugungshomogene Restklassenzerlegung von \lm{ ω } beweist'."\n".
                    'diese Identifikation für sich genommen noch nicht.'."\n".
                    'Sie zeigt jedoch unabhängig von der Primexponentenstruktur,'."\n".
                    'dass \lm{ ω } eine mit allen endlichen Primzahlen zugleich verknüpfte erzeugungshomogene Zerlegungsstruktur besitzt.'."\n".
                    'Zusammen mit der endlichen \lm{ \lpr }-Entsprechung liefert dies die strukturelle Motivation'."\n".
                    'für die folgende Beweisfrage:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \lpr*( \prodx_{ p \in \mathbb{P} }  p *)  =  ω  ?\equiv_{kan}  ω\overline{\#}  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-Frag-equiv-kan-MengenPrimfakultaet-omega}', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    'Auf Grundlage der bereits bewiesenen \lm{ \lpr }-Gleichheit'."\n".
                    'wird diese fragliche Entsprechung im Folgenden als kanonische Identifikation begründet.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Satz-2-Theorem-innere-kanonische-ZFC-Strukturidentifikation', text =>
                  'Satz 2: Theorem der inneren kanonischen ZFC-Strukturidentifikation', subline =>
                    '')),
                  array( 'text', array( text => array(
                    'Aus der engen mathematischen Verknüpfung zwischen der Mengen-Primfakultät, dem lückenlosen Anfangsstück des Primturm-Potenzrasters'."\n".
                    'und der vollständigen Induktion ergibt sich innerhalb der eingeführten ZFC-internen Primexponentenstruktur'."\n".
                    'keine bloß zufällige Setzung, sondern eine kanonisch begründete Identifikation.'."\n",
                      'Wenn das lückenlose Erzeugungsspektrum des aktual unendlichen Einheits-Primexponentenprodukts'."\n".
                    '\lm{ ω\overline{\#} } in seiner Ordnung, seinem lückenlosen Anfang'."\n".
                    'und seiner erzeugten Trägermenge exakt dem von-Neumann-Ordinal \lm{ ω } entspricht,'."\n".
                    'so ist die Identifikation von \lm{ ω } mit \lm{ ω\overline{\#} } innerhalb'."\n".
                    'dieser in ZFC definierten Struktur nicht willkürlich, sondern durch den lückenlosen Zahlenwert'."\n".
                    'des Einheits-Primexponentenprodukts kanonisch begründet.'."\n".
                    ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      '\bold{1.} \\\\'."\n".
                      'Das vollständige Einheits-Primexponentenprodukt enthält per Definition jede endliche Primzahl genau einmal:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  ω\overline{\#}  :=  \prodx_{ p \in \mathbb{P} }  p  =  (2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdot \cdots)_{\#}  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-Mengen-Primfakultaet-Def-Produkt-alle-p}', label_incr => false),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Seine vollständige Einheits-Primturmmenge ist'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \pt*( ω\overline{\#} *)  =  *\{  p^{1}  *|*  p \in \mathbb{P}  *\}  =  \mathbb{P}  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Damit trägt \lm{ ω\overline{\#} } jede endliche Primzahl genau einmal'."\n".
                      'in seiner erweiterten Primexponentenbewertung.'."\n".
                      'Für jede endliche Primzahl gilt also:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( \forall p \in \mathbb{P} *) *[  v_{p}*( ω\overline{\#} *)  =  1  *]  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-p-Bewertung-MengenPrimfakultaet-omega-ist-1}', label_incr => false),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\bold{2.} \\\\'."\n".
                      'Aus dem zuvor deduktiv bewiesenen Ergebnis von'."\n".
                      '\jump{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Satz-1-Grenzuebergangsprinzip-der-Mengen-Primfakultaet}{Satz 1}'."\n".
                      'folgt unmittelbar:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \lpr*( ω\overline{\#} *)  =  ω  =  *\{ 0, 1, 2, 3, 4, 5, \cdots *\}  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-ist-lueckenlose-MengenPrimfakultaet-omega}', label_incr => false),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Dies bedeutet:'."\n".
                      'Das vollständige Einheits-Primexponentenprodukt aller endlichen'."\n".
                      'Primzahlen erzeugt in seinem Primturm-Potenzraster genau'."\n".
                      'den endlichen Anfang \lm{ ω } lückenlos.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Die eine Inklusionsrichtung ergibt sich aus dem \jump{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Beweisstrategie-generative-Primzahl-Induktions-Lemma}{generativen Primzahl-Induktions-Lemma}:'."\n".
                      'Über die vollständige Induktion aller endlichen Primzahlstufen wird jede endliche natürliche Zahl'."\n".
                      'vom einpotenzigen Primturm-Potenzraster der aufsteigenden Mengen-Primfakultäten erfasst.'."\n".
                      'Daher gehören \jump{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:1-Endliche-natuerliche-Zahlen-im-Raster}{alle endlichen natürlichen Zahlen in \lm{ ω } zum lückenlosen Primturm-Potenzraster}.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Die andere Inklusionsrichtung ergibt sich aus dem Lückenabstiegsprinzip:'."\n".
                      'Oberhalb von \lm{ ω }, also im aktual unendlichen Bereich'."\n".
                      'des umgebenden Primexponenten-Termraums, treten notwendig Lücken auf.'."\n".
                      'Unterhalb jedes aktual unendlichen Rasterelements liegen additive Normalform-Lückenzeugen,'."\n".
                      'die zwar im umgebenden Termraum existieren, aber nicht zum reinen Primturm-Potenzraster gehören.'."\n".
                      'Deshalb kann kein aktual unendliches Rasterelement Teil des lückenlosen Anfangs sein.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Somit besitzt \lm{ ω\overline{\#}} genau den kanonischen lückenlosen Zahlenwert'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  ω  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Das lückenlose Anfangsraster wächst also nicht naiv in den aktual unendlichen Bereich hinein.'."\n".
                      'Es erfasst vielmehr alle endlichen natürlichen Zahlen vollständig'."\n".
                      'und endet als lückenloser Anfang exakt bei \lm{ ω }.'."\n".
                      'Gerade dadurch wird die kanonische Identifikation vorbereitet.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\bold{3.} \\\\'."\n".
                      'Unabhängig von der Primexponentendarstellung wurde zuvor'."\n".
                      'eine weitere strukturelle Eigenschaft des von-Neumann-Ordinals \lm{ ω } bewiesen.'."\n".
                      'Für jede endliche Primzahl \lm{ p \in \mathbb{P} } besitzt \lm{ ω = \mathbb{N} }'."\n".
                      'die kanonische erzeugungshomogene Restklassenzerlegung'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  ω  =  \mathbb{N}  =  \dot{\bigcup}_{​ r = 0 }^{ p − 1 }  *( p \mathbb{N} + r *)  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Die dabei entstehenden \lm{ p } Restklassen besitzen untereinander'."\n".
                      'dieselbe Erzeugungsstruktur:'."\n".
                      'Sie werden jeweils ohne endlichen Abbruch mit derselben Schrittweite \lm{ p } fortgesetzt.'."\n",
                      'Für keine endliche Primzahl \lm{ p_{i} \in \mathbb{P} } ist'."\n".
                      'eine entsprechende erzeugungshomogene Restklassenzerlegung unter einer echten Zerlegung'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  2  \le  m  <  p_{i}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'möglich.'."\n".
                      'Wegen der Primzahligkeit von \lm{ p_{i} } gilt nämlich'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  m  \nmid  p_{i}  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Schreibt man'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  p_{i}  =  q m + t  \;\; ,  \qquad  0  <  t  <  m  \;\; ,  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'so besitzen genau \lm{ t } Restklassen \lm{ q + 1 } Elemente'."\n".
                      'und die übrigen \lm{ m - t } Restklassen \lm{ q } Elemente.'."\n".
                      'Sie werden daher durch den endlichen Rand von \lm{ p_{i} } ungleichmäßig abgeschlossen'."\n".
                      'und bilden keine untereinander gleichartig vollständig erzeugten Teile.'."\n",
                      'Beim Übergang zu \lm{ ω } entfällt dieser endliche Rand vollständig.'."\n".
                      'Insbesondere gilt dies für den für die Primzahlprodukt-Vermutung entscheidenden Spezialfall'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  m  =  p  \in  \mathbb{P}  \;\; .  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Die erzeugungshomogene Restklassenzerlegung beweist für sich genommen'."\n".
                      'noch keine Primexponentenbewertung von \lm{ ω }.'."\n".
                      'Sie zeigt jedoch unabhängig vom Primexponentenprodukt,'."\n".
                      'dass beim Übergang zu \lm{ ω } eine Zerlegungsstruktur auftritt,'."\n".
                      'die gleichzeitig mit jeder endlichen Primzahl verknüpft ist.'."\n",
                      'Diese Eigenschaft steht damit strukturell in Übereinstimmung'."\n".
                      'mit dem Ergebnis der vorhergehenden Punkte:'."\n".
                      'Das vollständige Einheits-Primexponentenprodukt'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  ω\overline{\#}  =  \prodx_{ p \in \mathbb{P} }  p  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-Mengen-Primfakultaet-Def-Produkt-alle-p}', label_incr => false),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'trägt ebenfalls jede endliche Primzahl genau einmal.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\bold{4.} \\\\'."\n".
                      'Damit treffen nun drei strukturelle Eigenschaften zusammen:'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\italic{Erstens} trägt \lm{ ω\overline{\#} } die vollständige Einheits-Primexponentenstruktur'."\n".
                      'aller endlichen Primzahlen.'."\n",
                      '\italic{Zweitens} besitzt sein Primturm-Potenzraster den kanonischen lückenlosen Zahlenwert \lm{ ω }.'."\n",
                      '\italic{Drittens} besitzt \lm{ ω } unabhängig davon für jede endliche Primzahl'."\n".
                      'eine erzeugungshomogene Restklassenzerlegung.'."\n".
                      'Diese von der Primexponentendarstellung unabhängige Eigenschaft'."\n".
                      'ist mit der folgenden kanonischen Identifikation strukturell kohärent.'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Da der lückenlose Anfang des generierten Primturm-Potenzrasters'."\n".
                      'des vollständigen Einheits-Primexponentenprodukts aller endlichen Primzahlen'."\n".
                      'nach dem bereits bewiesenen \lm{ \lpr }-Ergebnis exakt dieselbe ordinale Rolle,'."\n".
                      'dieselbe Ordnung und dieselbe lückenlos erzeugte Trägermenge besitzt wie \lm{ ω } selbst,'."\n".
                      'werden das vollständige Einheits-Primexponentenprodukt \lm{ ω\overline{\#} }'."\n".
                      'und sein kanonischer lückenloser Zahlenwert \lm{ ω }'."\n".
                      'innerhalb dieser Struktur kanonisch identifiziert:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \boxed{\;\;  ω  \equiv_{kan}  ω\overline{\#}  \;\;}  }',
                                          label_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-equiv-kan-MengenPrimfakultaet-omega', label_text => '\name{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-equiv-kan-MengenPrimfakultaet-omega}', label_incr => true),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'So gilt dann auch:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \boxed{\;\;  ω  \equiv_{kan}  \prodx_{p \in \mathbb{P}}  p  \;\;}  }',
                                          label_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-equiv-kan-Produkt-alle-p', label_text => '\name{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-equiv-kan-Produkt-alle-p}', label_incr => true),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Damit ist die kanonische Einheits-Primexponentenidentifikation, also unsere Primzahlprodukt-Vermutung, bewiesen.  \lm{ \qqed }'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:KanonischeIdentifikation', text =>
                  'Kanonische Identifikation und vereinbarte Kurzschreibweise', subline =>
                    '')),

                  array( 'text', array( text => array(
                    'Das Einheits-Primexponentenobjekt \lm{ ω\overline{\#} } trägt die vollständige Einheits-Primexponentenstruktur aller endlichen Primzahlen'."\n".
                    'und besitzt zugleich den kanonischen lückenlosen Zahlenwert \lm{ ω }.'."\n".
                    'Diese Aussage bedeutet nicht, dass \lm{ ω } als von-Neumann-Ordinal extensional dieselbe Menge ist wie \lm{ ω\overline{\#} }.'."\n".
                    'Vielmehr bedeutet sie: \lm{ ω } ist der kanonische lückenlose Zahlenwert des Einheits-Primexponentenobjekts \lm{ ω\overline{\#} }.'."\n",
                      'Nach dieser kanonischen Identifikation vereinbaren wir die abgekürzte Schreibweise:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  ω  =  ω\overline{\#}  =  \prodx_{p \in \mathbb{P}}  p  }',
                                          label_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-ist-allPrimzahlen', label_text => '\name{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-ist-allPrimzahlen}', label_incr => true),
                    ))),
                  array( 'text', array( text => array(
                    'Diese Gleichheit ist keine extensionale Gleichheit des von-Neumann-Ordinals \lm{ ω } mit einem konvergenten'."\n".
                    'unendlichen Produkt, sondern die vereinbarte Kurzschreibweise für die kanonische Einheits-Primexponentenidentifikation.'."\n".
                    'Ausgeschrieben lautet diese Vereinbarung:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  ω  =  (2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdot 17 \cdot 19 \cdot 23 \cdot \cdots)_{\#}  }',
                                          label_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-ist-allPrimfakultaet-omega', label_text => '\name{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-ist-allPrimfakultaet-omega}', label_incr => true),
                    ))),

                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:InterpretationUndSchlussfolgerungen', text =>

                'Interpretation und Schlussfolgerungen', subline =>
                  '')),

                  array( 'text', array( text => array(
                    'Die kanonische Einheits-Primexponentenidentifikation \lm{ ω \equiv_{kan} ω\overline{\#} } markiert einen tiefen Paradigmenwechsel'."\n".
                    'in der Betrachtung transfiniter Objekte.'."\n".
                    'Sie zeigt, dass das vollständige Einheits-Primexponentenprodukt aller endlichen Primzahlen kein unbestimmtes Unendliches darstellt,'."\n".
                    'sondern kanonisch die ordinale Struktur von \lm{ ω } selbst trägt.'."\n",
                      'Während die klassische Mengenlehre (ZFC) mathematische Objekte primär über ihre additive Nachfolger-Beziehung'."\n".
                    '(vollständige Induktion) anordnet, beweist das hier hergeleitete Grenzübergangsprinzip,'."\n".
                    'dass dieselbe ordinale Struktur im Unendlichen auch primexponentiell'."\n".
                    'über die Struktur des Fundamentalsatzes der Arithmetik dargestellt werden kann.'."\n".
                    'Der lückenlose Beginn des Primturm-Potenzrasters \lm{ \lpr*( ω\overline{\#} *) } lässt keine Lücken im endlichen Bereich zu'."\n".
                    'und füllt die Menge \lm{ \mathbb{N} } vollständig aus.'."\n".
                    ''))),
                  array( 'text', array( text => array(
                    '\bold{Daraus ergeben sich zwei wesentliche Erkenntnisse:}'."\n".
                    ''))),
                  array( 'text', array( text => array(
                    '\bold{1. Kanonische Strukturidentifikation:} \\\\'."\n".
                    'Die kanonische Identifikation \lm{ ω \equiv_{kan} ω\overline{\#} } ist keine willkürliche Setzung,'."\n".
                    'sondern eine Konsequenz der ZFC-intern eingeführten Primexponentenstruktur:'."\n".
                    'Das Primexponentenobjekt \lm{ ω\overline{\#} } erzeugt über sein lückenloses Primturm-Potenzraster'."\n".
                    'exakt die vollständige Menge \lm{ \mathbb{N} = ω }.'."\n".
                    ''))),
                  array( 'text', array( text => array(
                    '\bold{2. Fundierung der Divisibilität:} \\\\'."\n".
                    'Da \lm{ ω } über die kanonische Identifikation mit \lm{ ω\overline{\#} } die Einheits-Primexponentenstruktur'."\n".
                    'aller endlichen Primzahlen trägt, ist die Aussage, dass jede endliche Primzahl \lm{ p \in \mathbb{P} } \lm{ ω } teilt,'."\n".
                    'innerhalb der eingeführten Primexponentenstruktur keine bloße Definition mehr,'."\n".
                    'sondern eine strukturelle Konsequenz der kanonischen Identifikation.'."\n".
                    ''))),
                  array( 'text', array( text => array(
                    'Diese Erkenntnisse sind von entscheidender Bedeutung für die \jump{OM:SupNum:ZFC-Modellkonstruktion}{Fundierung der Theorie der Superial-Zahlen},'."\n".
                    'die dadurch als ZFC-intern definierbare Modellkonstruktion an die klassische Mengenlehre anschließt.'."\n",
                      'Der Beweis liefert uns auch einen neuen und tiefen Einblick in die Struktur der endlichen Primzahlen'."\n".
                    'und offenbart ebenso tiefere und für manchen sicherlich auch überraschende Einblicke in die Mengenlehre.'."\n".
                    ''))),
                      
                  array( 'jumplist', array(
                      array(  jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:InterpretationBeweis'),
                    )),
                )
          ); ?>
		    	<br>
          <?php To_f_headline_add_hides_end_line(); ?>


          <!--  • Interpretation des Beweises  -->
          <?php To_f_Chapter_v1( $Sc_g_Text_replace_ary, $Sc_g_Text_replace_preg_ary, '          ', 'hideContent',
            'OM:SupNum:Primzahlprodukt-Vermutung:InterpretationBeweis',
              'Das Verständnis des Übergangs von jeder Primzahl ins Unendliche zu \lm{ ω } und \lm{ \s }', 'Sc_f_Paragraph',
                array(
                  array( 'jumplist', array(
                      array(  jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung', type => 'back'),
                    )),
                      
                  array( 'notice', array( Display => 'hideContent', text => array(
                    // '\bold{Parität}',
                    // '• Nicht nur gleiche Mächtigkeit von geraden und ungeraden Zahlen, sondern hier sogar gleiche kombinatorische Anzahl von geraden und ungeraden Zahlen.\footnote{\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:ParitaetMathematik:2021}.}',
                    // '\bold{Logisches}',
                    // '• \lm{ ω } ist dann durch jede endliche Primzahl und durch deren Produkte mit jeweiliger Potenz von Eins ganzzahlig teilbar.',
                    ))),
                      
                  array( 'text', array( text => array(
                    'In den Primzahlen gibt es ein Muster, dass auch im Zusammenhang mit \jump{OM:SupNum:Eigenschaften:NeueRechenregelnImUnendlichen:Pythagoreische-Tripel}{pythagoreischen Tripeln}\footnote{\const{SupNum_g_footnote_text_PythagoreischesTripel}} eine wichtige Rolle spielt.'."\n",
                      'Zum einen gibt es primitive pythagoreische Tripel.'."\n".
                    'Bei ihnen haben die drei natürlichen Zahlen des Tripels – alle größer als Null – keine gemeinsamen Teiler und'."\n".
                    'sind daher die kleinsten Zahlen dieses Verhältnisses.'."\n",
                      'Zum anderen gibt es die nicht-primitiven pythagoreischen Tripel.'."\n".
                    'Diese sind natürliche Vielfache – zweifache oder größer – der primitiven pythagoreischen Tripel.'."\n".
                    'Und damit sind sie eben in ihren Werten größer als das dazugehörige primitive und so auf das primitive durch „Kürzen“ zu reduzieren.'."\n",
                      'Bei den Primzahlen verhält es sich nun ganz ähnlich.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:InterpretationBeweis:X', text =>
                      
                'Die Entdeckung einer Primzahl – als multiplikative Einheit', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Über den Prozess, den wir oben zur \jump{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Berechnung-naechsten-Primzahl}{Berechnung der nächsten Primzahl}'."\n".
                    'gefunden haben, entdecken wir quasi die erste und dann immer wieder die nächste Primzahl; im Grunde ein unendlicher Prozess der ewig läuft,'."\n".
                    'bis wir am Ende alle endlichen Primzahlen gefunden haben.'."\n",
                      'Haben wir eine Primzahl entdeckt, so ergibt sich das gleiche Muster, wie bei den nicht-primitiven pythagoreischen Tripeln.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:InterpretationBeweis:X', text =>
                      
                'Das Vielfache einer Primzahl und deren Übergang zu den aktual unendlichen Einheiten \lm{ ω } und \lm{ \s }', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Anschließend wiederholt sich jede einzelne Primzahl \lm{ p }, als neu erkannte multiplikative Einheit, in ihren natürlichen Vielfachen'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.Prim', equ_autonum_reset => true, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( \forall p \in \mathbb{P} *) *( \forall n \in \mathbb{N} *)  *[  m  =  p \cdot n  *]  \;\; ,  }'),
                    ))),
                  array( 'text', array( text => array(
                    'bis sie in \lm{ p \cdot ω } oder \lm{ p \cdot \s } übergeht.'."\n".
                    'Nur sind diese beiden aktual unendlichen Produkte keine Einheiten, weshalb wir es anders betrachten müssen und genauer sagen sollten,'."\n".
                    'bis sie in die aktual unendlichen Einheiten'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.Prim', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( \forall p \in \mathbb{P} *)  *[  ω  =  p \cdot \frac{ ω }{ p }  *]  }'),
                    ))),
                  array( 'text', array( text => array(
                    'oder'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.Prim', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( \forall p \in \mathbb{P} *)  *[  \s  =  p \cdot \frac{ \s }{ p }  *]  }'),
                    ))),
                  array( 'text', array( text => array(
                    'übergehen.'."\n".
                    'Es handelt sich also um einen Übergang von den multiplikativen Einheiten, die eine jede endliche Primzahl \lm{ p } darstellt,'."\n".
                    'zu der aktual unendlichen Zähleinheit \lm{ ω } oder der aktual unendlichen Zähleinheit \lm{ \s }.'."\n",
                      'Wir sehen, dass die natürlichen Vielfachen der Primzahlen in Bezug auf diese Übergänge eine wichtige und besondere Rolle spielen.'."\n".
                    'Diese Information steckt in den eigentlich kürzbaren vorstehenden Formeln und ist nur erkennbar, wenn wir das Muster, durch das Unterlassen des Kürzens, sichtbar halten.'."\n",
                      'Wenn jede endliche multiplikative Einheit oder Primzahl \lm{ p } durch ihre natürliche Vervielfachung den Übergang zu \lm{ ω } glatt absolvieren können soll, dann muss demnach auch'."\n",
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.Prim', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( \forall p \in \mathbb{P} *)  *[  \frac{ ω }{ p }  \in  \mathbb{N}_{\infty}  *]  }',
                                          label_name => 'OM:SupNum:Primzahlprodukt-Vermutung:InterpretationBeweis:Equ-omega-ist-allPrimzahlen-teilbar', label_text => '\name{OM:SupNum:Primzahlprodukt-Vermutung:InterpretationBeweis:Equ-omega-ist-allPrimzahlen-teilbar}', label_incr => true),
                    ))),
                  array( 'text', array( text => array(
                    'gelten und damit der Bruch immer ganzzahlig sein, wie wir es oben ja mit Formel \jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-ist-allPrimzahlen} bewiesen haben.'."\n".
                    'Die \jump{OM:BiOrd:Einleitung:NeueEinsichten:Equ-Def-N-unendlich}{Menge \lm{ \mathbb{N}_\infty }} steht hier für die Menge aller endlichen und aktual unendlichen positiven ganzen Zahlen, einschließlich der Null.'."\n",
                      'So gesehen ist \lm{ ω } die kleinste aktual unendliche Einheit des Zählens über die endlichen natürlichen vielfachen der endlichen Primzahlen.'."\n".
                    'Wobei aber die Zieleinheit \lm{ ω } selber keine Primzahl sein kann, weil sie ja deshalb durch alle endlichen Primzahlen ganzzahlig teilbar sein muss.'."\n".
                    'Oder anders ausgedrückt:'."\n".
                    ''))),

                  array( 'text', array( Shape => 'italic', text => array(
                        'Alle endlichen Primzahlen sind ganzzahlig zu \lm{ ω } skalierbar.'."\n".
                        ''))),

                  array( 'text', array( text => array(
                    'Denn die endlichen Primzahlen streben beim Zählen zur Einheit \lm{ ω } hin, wie der Beweises deutlich macht; zu einem Punkt, an dem sie sich alle in einem Produkt vereinen.'."\n".
                    'Damit erhält die vollständige Induktion \lm{ ω } ein tieferes, ein arithmetisches Verständnis und erscheint so in neuem Licht.'."\n",
                      'Wenn wir hingegen nicht nur das Zählen über Primzahlen, sondern auch alle seine Schritte, glatt ins Unendliche skalieren wollen und damit jede natürliche Zahl \lm{ n } den Übergang ins Aktual-Unendliche glatt absolvieren soll,'."\n".
                    'dann geht dies nur hin zur superialen Einheit \lm{ \s = ω^{ω} }.'."\n".
                    'Denn dann muss'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.Prim', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( \forall n \in \mathbb{N} *)  *[  \s  =  n \cdot \frac{ \s }{ n }  *]  }'),
                      array( display => 'on',  latex => '{  \Rightarrow  \frac{ \s }{ n }  \in  \mathbb{S}_{\N}  \subset  \mathbb{N}_{\infty}  }'),
                    ))),
                  array( 'text', array( text => array(
                    'gelten und damit dieser Bruch ganzzahlig sein, wie bekannt.'."\n",
                      'Dahinter steht der Gedanke der Normierung.'."\n".
                    'Wir wollen auf einem festen, unendlich feinen Raster der Weite \lm{ \s^{-1} } schreiten, das alle endlichen Teilungsmöglichkeiten bietet.'."\n".
                    'Jede natürliche Zahl \lm{ n } beschreibt dabei eine Teilung im Endlichen, nämlich \lm{ n } Schritte.'."\n".
                    'Um auf dem feinen Raster zu landen, muss jeder dieser \lm{ n } Schritte aus \lm{ \frac{ \s }{ n } } feinen Schritten bestehen.'."\n".
                    'Der Bruch \lm{ \frac{ \s }{ n } } ist also der ergänzende Gegenpart, der aus \lm{ n } ganzen Schritten die feine Norm einhält.'."\n".
                    'Beispiel Teilung durch sechs: Für \lm{ n = 6 = 2 \cdot 3 } besteht jeder der sechs Schritte aus \lm{ \frac{ \s }{ 6 } } feinen Schritten,'."\n".
                    'und sechs davon ergeben zusammen \lm{ \s } feine Schritte, also die Einheit Eins.'."\n".
                    'Wegen \lm{ n \cdot \frac{ \s }{ n } = \s } bleibt dieser Gegenpart in gekürzter Form allerdings verborgen, genau wie oben beim Muster der Vielfachen der Primzahlen.'."\n".
                    'Er wird sichtbar, wenn wir das Kürzen unterlassen.'."\n",
                      'So gelangen wir von einer variablen ganzzahligen \lm{ n }-Norm im Endlichen zu einer festen \lm{ \s }-Norm, oder \lm{ \s^{-1} }-Norm, als Einheit im Finiten wie im Infinitesimalen.'."\n".
                    'Wie wir weiter unten sehen, bekommen wir auf diese Weise die Normierung des infinitesimalen Rasters auch für die rationalen Zahlen, für Radikale, also Wurzeln aus Brüchen, für Radikalformen und schließlich sogar für alle reell algebraischen Zahlen gewissermaßen geschenkt.'."\n".
                    'Die Beweise dazu stehen auf der Seite \jump{OM:SupNum:Sinnvolle-Koeffizienten-Superial-Zahlen}{Die sinnvollen Koeffizienten der Superial-Zahlen}: für die \jump{OM:SupNum:Sinnvolle-Koeffizienten-Superial-Zahlen:RationaleZahlenSinnvolleKoeffizienten}{rationalen Zahlen}, für die \jump{OM:SupNum:Sinnvolle-Koeffizienten-Superial-Zahlen:RadikaleSinnvolleKoeffizienten}{Radikale}, für die \jump{OM:SupNum:Sinnvolle-Koeffizienten-Superial-Zahlen:Vortext:Alle-Radikalformen-sinnvolle-Koeffizienten-SZ}{Radikalformen} und für \jump{OM:SupNum:Sinnvolle-Koeffizienten-Superial-Zahlen:Vortext:superiale-Koeffizienten-genau-nur-reell-algebraische-Zahlen}{alle reell algebraischen Zahlen}.'."\n".
                    'Siehe dazu auch den Vortrag \jump['.$Glo_PathRel_back.'../de/Superial-Zahlen/Vortraege/Vortrag-DieSuperialZahlenEinfuehrung-2-WieLangIstDerMomentInZenonsPfeilflug.html]{}{›Wie lang ist der Moment in Zenons Pfeilflug?‹}, in dem diese Teilungen am Rennen von Achilles und der Schildkröte entwickelt werden.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:InterpretationBeweis:Verwandtschaft-Primzahlen-pythagoreische-Tripel', text =>
                      
                'Verwandtschaft der Primzahlen und der pythagoreischen Tripel', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Was für die Strecke und die Gerade die Primzahlen sind, dass sind in dieser Hinsicht für'."\n".
                    '\jump{OM:SupNum:Arithmetische-Struktur-Geometrie:OntologieDerGeometrie:Rein-endliche-Koordinaten-der-unendlich-vielen-Punkte-der-endlichen-Geometrie}{die Kreiskoordinaten und die Kreisradien die primitiven pythagoreischen Tripel}.'."\n",
                      'Sollen die Primzahlen auf ihrem ganzzahligen Raster immer größer werden und glatt ins Aktual-Unendliche übergehen, dann können wir sie mit natürlichen Zahlen skalieren.'."\n".
                    'Bei den Tripeln geht die Skalierung dann effektiv über die Hypotenusen, die den Kreisradius bestimmen:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.Prim', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  r, x, y  \in  \mathbb{N}^{+}  }'),
                      array( display => 'on',  latex => '{  r^{2}  =  x^{2} + y^{2}  }'),
                      array( display => 'on',  latex => '{  \Rightarrow  r  =  *| \sqrt{ x^{2} + y^{2} } \,|*  }'),
                    ))),
                  array( 'text', array( text => array(
                    'Hier kommen, ähnlich wie bei den Primzahlen, nur bestimmte Tripel aus ganzen Zahlen in Frage, mit der größten Zahl als Radius, wie:'."\n",
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.Prim', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '\begin{array}{|c|c|c|}'."\n".
                                                        '\hline'."\n".
                                                        'r & x & y \\\ '."\n".
                                                        '\hline'."\n".
                                                        '5 & 4 & 3 \\\ '."\n".
                                                        '13 & 12 & 5 \\\ '."\n".
                                                        '17 & 15 & 8 \\\ '."\n".
                                                        '\vdots & \vdots & \vdots \\\ '."\n".
                                                        '\hline'."\n".
                                                        '\end{array}'),
                    ))),
                  array( 'text', array( text => array(
                    'Das Raster wird bei der Skalierung sodann immer feiner, im Verhältnis zur Größe:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.Prim', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  n  \in  \mathbb{N}^{+}  }'),
                      array( display => 'on',  latex => '{  r \cdot n  =  *| \sqrt{ *( x \cdot n *)^{2} + *( y \cdot n *)^{2} } \,|*  }'),
                    ))),
                  array( 'text', array( text => array(
                    'In Zahlen beispielsweise:'."\n",
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.Prim', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '\begin{array}{|c|c|c|c|}'."\n".
                                                        '\hline'."\n".
                                                        'n & r & x & y \\\ '."\n".
                                                        '\hline'."\n".
                                                        '1 & 5 & 4 & 3 \\\ '."\n".
                                                        '2 & 10 & 8 & 6 \\\ '."\n".
                                                        '3 & 15 & 12 & 9 \\\ '."\n".
                                                        '\vdots & \vdots & \vdots & \vdots \\\ '."\n".
                                                        '\hline'."\n".
                                                        '1 & 13 & 12 & 5 \\\ '."\n".
                                                        '2 & 26 & 24 & 10 \\\ '."\n".
                                                        '3 & 39 & 36 & 15 \\\ '."\n".
                                                        '\vdots & \vdots & \vdots & \vdots \\\ '."\n".
                                                        '\hline'."\n".
                                                        '1 & 17 & 15 & 8 \\\ '."\n".
                                                        '2 & 34 & 30 & 16 \\\ '."\n".
                                                        '3 & 51 & 45 & 24 \\\ '."\n".
                                                        '\vdots & \vdots & \vdots & \vdots \\\ '."\n".
                                                        '\hline'."\n".
                                                        '\end{array}'),
                    ))),
                  array( 'text', array( text => array(
                    'Wenn wir den Radius oder die Koordinaten über einen ganzzahligen Faktor zu einer aktual unendlichen Einheit machen wollen, dann geht das nicht in jedem Fall ganzzahlig über \lm{ ω }, dann in Formeln als'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.Prim', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  r \cdot \frac{ ω }{ r }  =  *| \sqrt{ *( x \cdot \frac{ ω }{ r } *)^{2} + *( y \cdot \frac{ ω }{ r } *)^{2} } \,|*  }'),
                      array( display => 'on',  latex => '{  r \cdot \frac{ ω }{ x }  =  *| \sqrt{ *( x \cdot \frac{ ω }{ x } *)^{2} + *( y \cdot \frac{ ω }{ x } *)^{2} } \,|*  \;\; ,  }'),
                    ))),
                  array( 'text', array( text => array(
                    'denn \lm{ \frac{ ω }{ r } } oder \lm{ \frac{ ω }{ x } } sind nicht unbedingt ganzzahlig, weil im Allgemeinen weder \lm{ r ?= \rad(r) } noch \lm{ x ?= \rad(x) } sind,'."\n".
                    'also ein Produkt von Primzahlen einfacher Potenz, das \lm{ ω } ganzzahlig teilt.'."\n",
                      'Das bekommen wir nur über \lm{ \s = ω^{ω} } hin'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.Prim', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  r \cdot \frac{ \s }{ r }  =  *| \sqrt{ *( x \cdot \frac{ \s }{ r } *)^{2} + *( y \cdot \frac{ \s }{ r } *)^{2} } \,|*  }'),
                      array( display => 'on',  latex => '{  r \cdot \frac{ \s }{ x }  =  *| \sqrt{ *( x \cdot \frac{ \s }{ x } *)^{2} + *( y \cdot \frac{ \s }{ x } *)^{2} } \,|*  \;\; ,  }'),
                    ))),
                  array( 'text', array( text => array(
                    'denn \lm{ \s } ist im Produkt mit jeder rationalen Zahl und sogar mit jeder reell algebraischen Zahl eine aktual unendlich große ganze Zahl:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.Prim', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \frac{ \s }{ a }  \in  \mathbb{S}_{\N}  \subset  \mathbb{N}_{\infty}  }'),
                      array( display => 'on',  latex => '{  *( \forall a \in \mathbb{A}_{\R} *)  *[  \s  =  a \cdot \frac{ \s }{ a }  *]  }'),
                    ))),
                  array( 'text', array( text => array(
                    'Denn bei \lm{ \s } wird das aktual unendliche Raster im Verhältnis zur Größe dann so fein, dass alle reell algebraischen Zahlen auf dem Raster liegen.'."\n".
                    'So erhalten wir beispielsweise auch für \lm{ r = *| \sqrt{2} \,|*, x = y = 1 } diesbezüglich eine Lösung:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.Prim', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \frac{ \s }{ *| \sqrt{2} \,|* }  \in  \mathbb{S}_{\N}  \subset  \mathbb{N}_{\infty}  }'),
                      array( display => 'on',  latex => '{  *| \sqrt{2} \,|* \cdot \frac{ \s }{ *| \sqrt{2} \,|* }  =  *| \sqrt{ *( 1 \cdot \frac{ \s }{ *| \sqrt{2} \,|* } *)^{2} + *( 1 \cdot \frac{ \s }{ *| \sqrt{2} \,|* } *)^{2} } \,|*  }'),
                      array( display => 'on',  latex => '{  \s  =  *| \sqrt{2} \,|* \cdot \frac{ \s }{ *| \sqrt{2} \,|* }  }'),
                    ))),
                  array( 'text', array( text => array(
                    'Also können wir auch alle reell algebraischen Zahlen, quasi als geometrisch arithmetische Einheiten, ganzzahlig zu \lm{ \s } skalieren.'."\n".
                    'Die pythagoreischen Tripel sind also das für die arithmetische Geometrie, was die Primzahlen für die Elemente der Menge aller natürlichen Zahlen sind.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:InterpretationBeweis:X', text =>
                      
                'Primzahl-Potenztürme', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Bei den Vielfachen der Primzahlen \lm{ p \cdot n } geht in \lm{ n } das Spiel des Zählens im Grunde wieder von vorne los.'."\n".
                    'Auch sind in \lm{ n } nun alle Primzahlen gefragt, und nicht nur die bis \lm{ p }.'."\n",
                      'Begrenzen wir uns bis \lm{ p }, so gelangen wir bald zu \lm{ p \cdot p = p^{2} }, wo wir nach deren Erreichen dann mit \lm{ p^{2} \cdot n } fortfahren müssen.'."\n".
                    'Auf diese Weise gelangen wir zum Potenzturm der Primzahl \lm{ p^{k} }, der bis ins Aktual-Unendliche fortgesetzt dann \lm{ p_{\#}^{ω} } liefert,'."\n".
                    'also zu jedem der Potenztürme in \lm{ \s }.'."\n".
                    ''))),

                  array( 'jumplist', array(
                      array(  jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:WeitereDiskussionBeweis'),
                    )),
              )
          ); ?>


          <!--  • Weitere Diskussion des Beweises  -->
          <?php To_f_Chapter_v1( $Sc_g_Text_replace_ary, $Sc_g_Text_replace_preg_ary, '          ', 'hideContent',
            'OM:SupNum:Primzahlprodukt-Vermutung:WeitereDiskussionBeweis',
              'Das Verständnis des Übergangs der Mengen-Primfakultät und des Primturm-Potenzrasters ins Unendliche zu \lm{ ω }', 'Sc_f_Paragraph',
                array(
                  array( 'jumplist', array(
                      array(  jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:InterpretationBeweis', type => 'back'),
                    )),
                      
                  array( 'notice', array( Display => 'hideContent', text => array(
                    '\bold{Parität}',
                    '• Nicht nur gleiche Mächtigkeit von geraden und ungeraden Zahlen, sondern hier sogar gleiche kombinatorische Anzahl von geraden und ungeraden Zahlen.\footnote{Vgl. \cite{Lorenz:EuklidsElemente:1781}, Buch Ⅶ, Def. 6 (gerade Zahl), S. 112. \\\\ Vgl. \cite{Lorenz:EuklidsElemente:1781}, Buch Ⅶ, Def. 7 (ungerade Zahl), S. 112. \\\\ Internet: \\\\ Vgl. \cite{wiki:ParitaetMathematik:2021}.}',
                    '\bold{Logisches}',
                    '• \lm{ ω } ist dann durch jede endliche Primzahl und durch deren Produkte mit jeweiliger Potenz von Eins ganzzahlig teilbar.',
                    ))),
                      
                  array( 'text', array( text => array(
                    'Wir stellen fest, dass es uns über die Erzeugung jeder endlichen Primzahl gelungen ist,'."\n".
                    'die natürlichen Zahlen durch eine vollständige Induktion zu konstruieren.'."\n".
                    'Dazu wird per Mengen-Primfakultät ein Einheits-Primexponentenprodukt erzeugt, das sich von Schritt zu Schritt immer weiter'."\n".
                    'zum Primexponentenprodukt aller endlichen Primzahlen vervollständigt.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:WeitereDiskussionBeweis:X', text =>
                      
                'Jeder Primzahl-Schritt teilt \lm{ ω }', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Jeder dieser Schritte, also jede erzeugte Primzahl, ist nach dem Beweis, und wie wir im Kapitel zuvor sahen, Teiler des vollständigen'."\n".
                    'aktual unendlichen Ergebnisses \lm{ ω }.'."\n".
                    ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Jeder der Primzahl-Schritte \lm{ p = \lpr\!*( p\overline{\#} *) }'."\n".
                      'teilt die Anzahl aller natürlichen Zahlen \lm{ ω = \# ω = ω\overline{\#} } ganzzahlig'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.D', equ_autonum_reset => true, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \Rightarrow  *( \forall p \in \mathbb{P} *) *[  \frac{ ω }{ p }  \in  \mathbb{N}_\infty  *]  \;\;,  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:InterpretationBeweis:Equ-omega-ist-allPrimzahlen-teilbar}', label_incr => false),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'wie wir mit Formel \jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-ist-allPrimzahlen} bewiesen haben.'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'text', array( text => array(
                    'Als wenn diese Zählschritte beim Übergang ins Unendliche zu \lm{ ω } ein Produkt aus all diesen Schritten bilden.'."\n".
                    'Und in der Tat benötigen wir ja auch zur Konstruktion dieser Schritte aller endlichen Primzahlen das Produkt aller kleineren Primzahlen'."\n".
                    'vor der gerade zu berechnenden Primzahl.'."\n".
                    'So können wir es so verstehen, dass dem Ergebnis beim Übergang zu \lm{ ω } dann logischerweise'."\n".
                    'das vollständige Einheits-Primexponentenprodukt aller endlichen Primzahlen zugrunde liegt.'."\n",
                      '\lm{ ω } ist nun keine Primzahl mehr, weil ihr alle endlichen Primzahlen zugrunde liegen,'."\n".
                    'die nicht enden.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:WeitereDiskussionBeweis:X', text =>
                      
                'Jedoch ist jeder Primzahl-Schritt kein Teiler eines anderen Primzahl-Schritts', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Aber jeder dieser Konstruktionsschritte ist nicht Teiler auch nur einer der anderen Schritte,'."\n".
                    'weil sie ja alle Primzahlen sind.'."\n".
                    ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Es existiert keine endliche Primzahl, die Teiler einer von ihr verschiedenen, anderen ist:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.D', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \Rightarrow  *( \nexists p_{0}, p_{1} \in \mathbb{P} *) *( p_{0} \neq p_{1} *) *[  \frac{ p_{0} }{ p_{1} } \in \mathbb{N}  \lor  \frac{ p_{1} }{ p_{0} } \in \mathbb{N}  *]  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Wie bei Primzahlen per Definition selbstverständlich.'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'text', array( text => array(
                    'Der Übergang ist also wirklich etwas besonderes, von Schritten, die alle keine Teiler voneinander sind,'."\n".
                    'zum Ergebnis bei \lm{ ω }, das alle Schritte in einem Produkt zusammenfasst.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:WeitereDiskussionBeweis:X', text =>
                      
                'Erklärung und Verständnis des Gesamtspektrums der natürlichen Zahlen durch ihr Primzahl-Spektrum', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Zunächst können wir sagen, was alle natürlichen Zahlen miteinander verbindet:'."\n".
                    'Alle natürlichen Zahlen liegen auf dem Zählraster, sind also durch die Eins ganzzahlig teilbar.'."\n".
                    'Poetischer ausgedrückt schwingen alle natürlichen Zahlen mit der Eins oder im Spektrum oder Raster der Eins.'."\n",
                      'Wenn wir auf die natürlichen Zahlen durch die Brille ihrer Primzahlen gucken, dann ist nach Raimund Welschs'."\n".
                    'Hinweis jede \lm{ 2 }-te Zahl ganzzahlig durch \lm{ 2 } teilbar und'."\n".
                    'jede \lm{ 3 }-te Zahl ganzzahlig durch \lm{ 3 }, jede \lm{ 5 }-te durch \lm{ 5 } und'."\n".
                    'schließlich jede \lm{ p }-te Zahl ganzzahlig durch \lm{ p }, für alle endlichen Primzahlen.'."\n",
                      'Bei den Konstruktionsschritten zur Erzeugung jeder endlichen Primzahl erhalten wir eine Sammlung'."\n".
                    'der Primfaktoren der endlichen natürlichen Zahlen, die uns also über das einschrittige Zählen hinaus sagen,'."\n".
                    'auf welchen größeren und gröberen Spektren oder Rastern bestimmte Gruppen natürlicher Zahlen auch noch liegen'."\n".
                    'oder in welchen Spektren oder Rastern sie auch noch schwingen.'."\n".
                    'Bei der Beschreibung des gesamten Einser-Spektrums oder -Rasters ist eine höhere Potenz einer Primzahl allerdings irrelevant,'."\n".
                    'weil jede Primzahl die kleinste Weite ihres Spektrums oder Rasters beschreibt, auf der auch ihre höheren Potenzen liegen.'."\n".
                    'Demnach gehören beispielsweise die \lm{ 4 = 2^2 } oder die \lm{ 8 = 2^3 } zum selben Raster, wie die \lm{ 2 = 2^1 }.'."\n".
                    'Höhere Potenzen tragen also nichts feineres bei.'."\n",
                      'Die \lm{ 3 = 3^1 } hingegen spannt ein anderes Raster auf und die beiden und alle weiteren Primturm-Potenzraster überschneiden sich im Inneren nicht'."\n".
                    'und beschreiben kombiniert die natürlichen Zahlen ab der \lm{ 2 }.'."\n".
                    'Die Menge oder Zahl \lm{ ω } beschreibt alle natürlichen Zahlen und damit das Zählraster.'."\n",
                      'Nur ein vollständiges Einheits-Primexponentenprodukt aller endlichen Primzahlen \lm{ ω } beschreibt darum das Zählraster arithmetisch so, dass alle natürlichen Zahlen der Menge \lm{ ω } erfasst werden.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                  'Nähere Betrachtung der Spektren oder Raster', subline =>
                    '')),
                  array( 'text', array( text => array(
                    'Warum handelt es sich denn bei \lm{ 2 = 2^1 }, \lm{ 4 = 2^2 } oder \lm{ 8 = 2^3 } und für'."\n".
                    'alle weiteren Potenzen von Zwei, oder allgemeiner bei \lm{ p_i^k }, mit \lm{ p_i \in \mathbb{P} } und \lm{ k \geq 1 }, um das gleiche Raster?'."\n".
                    'Das ist nicht gleich offensichtlich, finde ich.'."\n",
                      'Dies können wir am Distributivgesetz erkennen, denn \lm{ p_i^k + 1 } ist nicht ganzzahlig'."\n".
                    'durch \lm{ p_i } teilbar, egal welche Potenz \lm{ k \geq 1 } wir haben;'."\n".
                    'also egal, wie häufig \lm{ p_i } in einem Produkt steckt.'."\n",
                      'Kombinieren wir dann aber zwei unterschiedliche Primzahlen in einem Produkt, wie beispielsweise'."\n".
                    'in \lm{ 6 = 2 \cdot 3 }, dann ist \lm{ 7 = 6 + 1 = *( 2 \cdot 3 *) + 1 } durch beide'."\n".
                    'Primzahlen nicht ganzzahlig teilbar.'."\n".
                    'Wir erhalten also eine erweiterte Qualität bezüglich unterschiedlicher Primfaktoren einer natürlichen Zahl.'."\n",
                      'In Bezug auf die Vervielfachung der selben Primzahl durch ihre steigende Potenz in einem'."\n".
                    'Produkt, wie in \lm{ 6 = 2^{2} \cdot 3 = 4 \cdot 3 = 12 } bei \lm{ 13 = 12 + 1 = *( 2^{2} \cdot 3 *) + 1 },'."\n".
                    'bleibt die Qualität dieser Teilungsaussage zu oben unverändert.'."\n".
                    'Denn weder \lm{ 2 }, noch \lm{ 4 }, noch \lm{ 3 } teilen die \lm{ 13 }.'."\n".
                    'Damit sind alle solchen Aussagen völlig unabhängig von der Potenz aller Primzahlen im Produkt.'."\n",
                      'Auch das lässt uns tiefer verstehen, warum die Menge aller endlichen natürlichen Zahlen \lm{ ω = \mathbb{N} } mit einem Produkt'."\n".
                    'aller endlichen Primzahlen einfacher Potenz beschrieben wird.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:WeitereDiskussionBeweis:X', text =>
                      
                'Das Verlassen des Rasters einer Menge von aufeinanderfolgenden natürlichen Zahlen', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Durch das addieren oder auch das Subtrahieren der Eins auf oder von einem Primzahlprodukt verlassen'."\n".
                    'wir das Raster, auf dem das Produkt liegt oder schwingt.'."\n".
                    'Und ein Produkt von Primzahlen schwingt mit allen Frequenzen seiner unterschiedlichen Primzahlen.'."\n".
                    'Daher können wir mit der Methode des Verlassens des Rasters aller bisherigen Primzahlen im'."\n".
                    '\jump{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Satz-des-Euklid}{›Satz des Euklid‹}'."\n".
                    'die Existenz immer weiterer und größerer Primzahlen beweisen.'."\n",
                      'Und unsere schrittweise Konstruktion der Primzahlen in Definition \jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-Definition-der-Menge-P-durch-p-Zaehlen}'."\n".
                    'funktioniert nach dem selben Prinzip.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:WeitereDiskussionBeweis:X', text =>
                      
                'Immer mehr Primzahlen machen das Raster in Bezug auf die folgenden natürlichen Zahlen immer feiner', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Der ›Satz des Euklid‹ macht deutlich, dass die neu hinzukommenden, immer größeren Primzahlen'."\n".
                    'immer wieder und wieder außerhalb des bisherigen Rasters der kleineren Zahlen liegen.'."\n".
                    'Dadurch wird das Raster durch immer mehr größere Primzahlen immer feiner im Verhältnis zur erreichten Größe.'."\n",
                      'Und deshalb kommen dann auch immer seltener neue Primzahlen hinzu, ohne, dass die Reihe der Primzahlen enden würde.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:WeitereDiskussionBeweis:X', text =>
                      
                'Sichtbarmachung der Produktstruktur von \lm{ ω } im Kontext ihres Primturm-Potenzrasters', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Wie wir an Formel \jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-pr-MengenPrimfakultaet-omega}'."\n".
                    'erkennen können, wird die Produktstruktur von \lm{ ω } schon vor dem Beweis im Primturm-Potenzraster'."\n".
                    '\lm{ \pr\!*( ω\overline{\#} *) } der Mengen-Primfakultät von \lm{ ω } sichtbar.'."\n",
                      'Die Struktur des Produkts aller endlichen Primzahlen taucht nach der ersten Lücke des Rasters auf,'."\n".
                    'nachdem alle endlichen natürlichen Zahlen lückenlos durch sind.'."\n".
                    'Hier enthält dieses Produkt die Primzahl \lm{ 2 } allerdings dann schon doppelt.'."\n".
                    'Wenn wir hier nun unser bewiesenes Wissen einsetzen, können wir die Verbindung erkennen.'."\n".
                    ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Aufgrund unseres Beweises und seines Ergebnisses aus Formel \jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-omega-equiv-kan-MengenPrimfakultaet-omega} folgt:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.D', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \Rightarrow  \pr\!*( ω *)  =  \pr\!*( ω\overline{\#} *)  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Daher stellt sich die Formel \jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-pr-MengenPrimfakultaet-omega}'."\n".
                      'nun folgendermaßen dar:'."\n".
                      '\\\\ \color{*Bearb}{(Die nachfolgenden Formeln auf die neue Formel \jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-pr-MengenPrimfakultaet-omega} anpassen.)}'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.D', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \Rightarrow  \pr*( ω\overline{\#} *)  =  *\{  0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, \cdots \\\ \qquad\qquad\qquad\qquad\qquad \vdots \\\ \qquad\qquad\qquad\qquad\qquad\, 2^{0} \cdot 3^{0} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2 \cdot 3 \cdot 5^{0} \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2 \cdot 3^{0} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2^{0} \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, \color{Bittersweet}{ 2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots }\color{formcolor}{,} \\\ \qquad\qquad\qquad\qquad\qquad\, 2^{2} \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2 \cdot 3^{2} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2^{3} \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2 \cdot 3 \cdot 5^{2} \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2^{2} \cdot 3^{2} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, \vdots \\\ \qquad\qquad\qquad\qquad\qquad\, 2^{ω}, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2^{ω} \cdot 2, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, 2^{ω} \cdot 3, \\\ \qquad\qquad\qquad\qquad\quad\;\;\;\, \vdots \;  *\}_{\#}  }',
                                          label_text => '\jumpname{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Equ-pr-MengenPrimfakultaet-omega}', label_incr => false),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \pr\!*( ω *)  =  *\{ 0, 1, 2, 3, 2^{2}, 5, 2 \cdot 3, 7, 2^{3}, 3^{2}, 2 \cdot 5, \cdots \\\ \qquad\qquad\qquad\qquad\;\;\; \vdots \\\ \qquad\qquad\qquad\qquad\quad 2^{0} \cdot 3^{0} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\;\;\; 2 \cdot 3 \cdot 5^{0} \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\;\;\; 2 \cdot 3^{0} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\;\;\; 2^{0} \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\;\;\; \color{Bittersweet}{ 2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots }\color{formcolor}{,} \\\ \qquad\qquad\qquad\qquad\;\;\; 2^{2} \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\;\;\; 2 \cdot 3^{2} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\;\;\; 2^{3} \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\;\;\; 2 \cdot 3 \cdot 5^{2} \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\;\;\; 2^{2} \cdot 3^{2} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\;\;\; \vdots \; *\}_{\#}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Aufgrund unseres Beweises können wir nun das Raster auch wie folgt schreiben:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.D', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \Leftrightarrow  \pr\!*( ω *)  =  ω \\\ \qquad\qquad\qquad\quad\;\;\; \cup \\\ \qquad\qquad\qquad\;\;\, *\{ \; \vdots \\\ \qquad\qquad\qquad\qquad\quad 2^{0} \cdot 3^{0} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\;\;\; 2 \cdot 3 \cdot 5^{0} \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\;\;\; 2 \cdot 3^{0} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\;\;\; 2^{0} \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\;\;\; \color{Bittersweet}{ 2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots }\color{formcolor}{,} \\\ \qquad\qquad\qquad\qquad\;\;\; 2^{2} \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\;\;\; 2 \cdot 3^{2} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\;\;\; 2^{3} \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\;\;\; 2 \cdot 3 \cdot 5^{2} \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\;\;\; 2^{2} \cdot 3^{2} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\;\;\; \vdots \; *\}_{\#}  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \pr\!*( ω *)  =  *( 2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots *)_{\#} \\\ \qquad\qquad\qquad\quad\;\;\; \cup \\\ \qquad\qquad\qquad\;\;\, *\{ \; \vdots \\\ \qquad\qquad\qquad\qquad\quad 2^{0} \cdot 3^{0} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\;\;\; 2 \cdot 3 \cdot 5^{0} \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\;\;\; 2 \cdot 3^{0} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\;\;\; 2^{0} \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\;\;\; \color{Bittersweet}{ 2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots }\color{formcolor}{,} \\\ \qquad\qquad\qquad\qquad\;\;\; 2^{2} \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\;\;\; 2 \cdot 3^{2} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\;\;\; 2^{3} \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\;\;\; 2 \cdot 3 \cdot 5^{2} \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\;\;\; 2^{2} \cdot 3^{2} \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdots, \\\ \qquad\qquad\qquad\qquad\;\;\; \vdots \; *\}_{\#}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Auf diese Weise erhalten wir ein interessantes Muster.'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'text', array( text => array(
                    'Das Muster zeigt die Verbindung aller Zeilen miteinander.'."\n".
                    'Sie stehen so gesehen in einer Systematik zueinander,'."\n".
                    'in der sich die Potenzen der Primzahlen von Eins zu höheren variieren.'."\n",
                      'Das Gleiche gilt auch für die Entstehung der ersten Zeile selber:'."\n".
                    'Sie kommt durch die Variation der Potenzen aller endlichen Primzahlen zustande, die, größtenteils als Produkte,'."\n".
                    'alle endlichen natürlichen Zahlen ergeben, bis auf die Null.'."\n".
                    ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Eine weitere Schreibweise ist:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.D', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \Leftrightarrow  \pr\!*( ω *)  =  ω \\\ \qquad\qquad\qquad\quad\;\;\; \cup \\\ \qquad\qquad\qquad\;\;\, *\{ \; \vdots \\\ \qquad\qquad\qquad\quad\; ω \,/\, ( 2 \cdot 3 ), \\\ \qquad\qquad\qquad\quad\; ω \,/\, 5, \\\ \qquad\qquad\qquad\quad\; ω \,/\, 3, \\\ \qquad\qquad\qquad\quad\; ω \,/\, 2, \\\ \qquad\qquad\qquad\quad\; ω, \\\ \qquad\qquad\qquad\quad\; 2 ω, \\\ \qquad\qquad\qquad\quad\; 3 ω, \\\ \qquad\qquad\qquad\quad\; 2^{2} ω, \\\ \qquad\qquad\qquad\quad\; 5 ω, \\\ \qquad\qquad\qquad\quad\; 2 \cdot 3 \cdot ω, \\\ \qquad\qquad\qquad\quad\; \vdots \; *\}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Erweitert sieht diese so aus:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.D', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \Leftrightarrow  \pr\!*( ω *)  =  ω \\\ \qquad\qquad\qquad\quad\;\;\; \cup \\\ \qquad\qquad\qquad\;\;\, *\{ \; \cdots, ω \,/\, ( 2 \cdot 3 ), ω \,/\, 5, ω \,/\, 3, ω \,/\, 2, \\\ \qquad\qquad\qquad\quad\; ω, 2 ω, 3 ω, 4 ω, 5 ω, 6 ω, \cdots \\\ \qquad\qquad\qquad\quad\; ω^{2}, 2 ω^{2}, 3 ω^{2}, 4 ω^{2}, 5 ω^{2}, 6 ω^{2}, \cdots \\\ \qquad\qquad\qquad\quad\; \vdots \; \\\ \qquad\qquad\qquad\quad\;\, ω^{ω - 1}, 2 ω^{ω - 1}, 3 ω^{ω - 1}, 4 ω^{ω - 1}, 5 ω^{ω - 1}, 6 ω^{ω - 1}, \cdots \\\ \qquad\qquad\qquad\quad\; ω^{ω}, 2 ω^{ω}, 3 ω^{ω}, 4 ω^{ω}, 5 ω^{ω}, 6 ω^{ω}, \cdots \\\ \qquad\qquad\qquad\quad\; ω^{ω + 1}, 2 ω^{ω + 1}, 3 ω^{ω + 1}, 4 ω^{ω + 1}, 5 ω^{ω + 1}, 6 ω^{ω + 1}, \cdots \\\ \qquad\qquad\qquad\quad\; \vdots \; \\\ \qquad\qquad\qquad\quad\;\, ω^{2 ω - 1}, 2 ω^{2 ω - 1}, 3 ω^{2 ω - 1}, 4 ω^{2 ω - 1}, 5 ω^{2 ω - 1}, 6 ω^{2 ω - 1}, \cdots \\\ \qquad\qquad\qquad\quad\; ω^{2 ω}, 2 ω^{2 ω}, 3 ω^{2 ω}, 4 ω^{2 ω}, 5 ω^{2 ω}, 6 ω^{2 ω}, \cdots \\\ \qquad\qquad\qquad\quad\; ω^{2 ω + 1}, 2 ω^{2 ω + 1}, 3 ω^{2 ω + 1}, 4 ω^{2 ω + 1}, 5 ω^{2 ω + 1}, 6 ω^{2 ω + 1}, \cdots \\\ \qquad\qquad\qquad\quad\; \vdots \; *\}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Dies erscheint mir als Menge aller endlichen Ordinalzahlen und danach aller ordinalen Limeszahlen\footnote{\const{BiOrd_g_footnote_text_OrdinalzahlLimeszahlen}}.'."\n".
                      '\color{*Bearb}{(Nicht ganz sicher ist für mich, ob die Potenzen mit Differenzen wirklich dazu gehören. Gehören sie dazu, dann wären es nicht nur die ordinalen Limeszahlen, sondern wohl Zahlen die aus den Biordinalzahlen als Potenzen entspringen. !!! Nach der jetzigen Definition gehören diese Potenzen nicht dazu !!!)}'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Teile davon können wir nun wegen unseres Beweises durch Formel \jumpname{OM:SupNum:ZFC-Modellkonstruktion:Vortext:Equ-s-ist-omega-hoch-omega}'."\n".
                      'auch mit \lm{ \s } ausdrücken:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.D', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \Leftrightarrow  \pr\!*( ω *)  =  ω \\\ \qquad\qquad\qquad\quad\;\;\; \cup \\\ \qquad\qquad\qquad\;\;\, *\{ \; \cdots, ω \,/\, ( 2 \cdot 3 ), ω \,/\, 5, ω \,/\, 3, ω \,/\, 2, \\\ \qquad\qquad\qquad\quad\; ω, 2 ω, 3 ω, 4 ω, 5 ω, 6 ω, \cdots \\\ \qquad\qquad\qquad\quad\; ω^{2}, 2 ω^{2}, 3 ω^{2}, 4 ω^{2}, 5 ω^{2}, 6 ω^{2}, \cdots \\\ \qquad\qquad\qquad\quad\; \vdots \; \\\ \qquad\qquad\qquad\quad\;\, ω^{ω - 1}, 2 ω^{ω - 1}, 3 ω^{ω - 1}, 4 ω^{ω - 1}, 5 ω^{ω - 1}, 6 ω^{ω - 1}, \cdots \\\ \qquad\qquad\qquad\quad\; s, 2 s, 3 s, 4 s, 5 s, 6 s, \cdots \\\ \qquad\qquad\qquad\quad\; ω^{ω + 1}, 2 ω^{ω + 1}, 3 ω^{ω + 1}, 4 ω^{ω + 1}, 5 ω^{ω + 1}, 6 ω^{ω + 1}, \cdots \\\ \qquad\qquad\qquad\quad\; \vdots \; \\\ \qquad\qquad\qquad\quad\;\, ω^{2 ω - 1}, 2 ω^{2 ω - 1}, 3 ω^{2 ω - 1}, 4 ω^{2 ω - 1}, 5 ω^{2 ω - 1}, 6 ω^{2 ω - 1}, \cdots \\\ \qquad\qquad\qquad\quad\; \s^{2}, 2 \s^{2}, 3 \s^{2}, 4 \s^{2}, 5 \s^{2}, 6 \s^{2}, \cdots \\\ \qquad\qquad\qquad\quad\; ω^{2 ω + 1}, 2 ω^{2 ω + 1}, 3 ω^{2 ω + 1}, 4 ω^{2 ω + 1}, 5 ω^{2 ω + 1}, 6 ω^{2 ω + 1}, \cdots \\\ \qquad\qquad\qquad\quad\; \vdots \; *\}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Das ist abermals ein bemerkenswertes Muster.'."\n".
                      '\color{*Bearb}{(Es ist möglich auch die Zeilen mit Differenzen und Summen in den Potenzen mit \lm{ \s } auszudrücken. !!! Nach der jetzigen Definition gehören diese Potenzen nicht dazu !!!)}'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'text', array( text => array(
                    'Auf die lückenlosen endlichen natürlichen Zahlen folgen die von Lücken umgebenen'."\n".
                    'aktual unendlichen ordinalen Limeszahlen.'."\n".
                    'Denn in der Theorie der Biordinalzahlen können von all den aktual unendlichen ordinalen Limeszahlen'."\n".
                    'endliche natürliche Zahlen abgezogen und aufaddiert werden, die nicht in dieser Menge vorhanden sind'."\n".
                    'und daher in den Lücken liegen.'."\n",
                      'Diese Erkenntnis mit der obigen Darstellung durch \lm{ \s } führt uns dann wieder zurück zu'."\n".
                    'den Superial-Zahlen und bringt sie erneut mit den Ordinalzahlen in Verbindung.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:WeitereDiskussionBeweis:X', text =>
                      
                'Die Größenordnung von \lm{ ω } und \lm{ ω\overline{\#} }', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Nach dem Beweis wissen wir nun, dass \lm{ ω = ω\overline{\#} }.'."\n",
                      'Aber für alle größeren endlichen Primzahlen \lm{ p } war doch die Mengen-Primfakultät \lm{ p\overline{\#} } immer viel größer als \lm{ p = \lpr\!*( p\overline{\#} *) }.'."\n".
                    'Wie kann dann nach dem Übergang ins Unendliche \lm{ ω = ω\overline{\#} } sein?'."\n",
                      'Im Endlichen ist die Anzahl der Elemente einer Menge natürlicher Zahlen, geordnet und von der Null an,'."\n".
                    'immer Eins größer als das letzte Element in der Menge.'."\n".
                    'Bei einer unendlich großen Anzahl an Elementen einer solchen Menge, wie \lm{ ω },'."\n".
                    'ist dies nicht mehr der Fall.'."\n".
                    'Denn \lm{ ω - n }, wenn \lm{ n \in \mathbb{N} }, wie in den Biordinalzahlen dargestellt,'."\n".
                    'kann keine endliche Zahl sein.'."\n",
                      'Denn es gibt \jump{OM:BiOrd:Einleitung:NeueEinsichten:MehrGanzeZahlenVorOmega}{viel mehr ganze Zahlen von Null bis \lm{ ω }, als der Wert von \lm{ ω }}'."\n".
                    'ausdrückt.'."\n".
                    'Dadurch können beide Werte im Unendlichen bei \lm{ ω } dann zusammen fallen.'."\n".
                    'Der unendlich große Wert von \lm{ ω\overline{\#} } enthält aber nur das Produkt der endlichen Primzahlen'."\n".
                    'und nicht das Produkt auch unendlich großer Primzahlen in den ganzen Zahlen bis \lm{ ω },'."\n".
                    'die es auch noch gibt.'."\n",
                      'Der unendlich große Wert von \lm{ ω\overline{\#} } beschreibt also das lückenlose Primturm-Potenzraster,'."\n".
                    'das auch die Menge \lm{ \lpr\!*( ω\overline{\#} *) = ω } darstellt.'."\n".
                    'Und der Wert von \lm{ ω\overline{\#} } hat nun auch die gleiche Größenordnung, wie der von \lm{ ω }.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:WeitereDiskussionBeweis:X', text =>
                      
                'Die Größenordnung und Struktur von \lm{ \s } und \lm{ \s^{-1} }', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Der Beweis unserer Primzahlprodukt-Vermutung, und damit unserer Logo Formel \jumpname{OM:SupNum:ZFC-Modellkonstruktion:Vortext:Equ-s-ist-omega-hoch-omega},'."\n".
                    'offenbart einen tiefen Zusammenhang zwischen \lm{ \s } und \lm{ ω }.'."\n".
                    'Auch der Kehrwert von \lm{ \s } lässt sich so einfach mit \lm{ ω }'."\n".
                    'ausdrücken:'."\n".
                    ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Wenn nach Beweis'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.D', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \s  =  ω^{ω}  }',
                                          label_text => '\jumpname{OM:SupNum:ZFC-Modellkonstruktion:Vortext:Equ-s-ist-omega-hoch-omega}', label_incr => false),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'ist, dann ist die Körnung der von uns definierten \jump{OM:SupNum:Ableitungen-Integrale}{Ableitung}'."\n".
                      'mittels \lm{ \s }'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.D', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \Leftrightarrow  \frac{ 1 }{ \s }  =  \frac{ 1 }{ ω^{ω} }  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \s^{-1}  =  ω^{-ω}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'und so natürlich auch die des \jump{OM:SupNum:Ableitungen-Integrale}{Integrals}.'."\n".
                      'Also können wir jedes \lm{ \s^x } als'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.D', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \Rightarrow  \s^{x}  =  *( ω^{ω} *)^{x}  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \s^{x}  =  ω^{ω \cdot x}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'durch \lm{ ω } ausdrücken.'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'text', array( text => array(
                    'Unsere superiale Basis \lm{ \s } und ihre Potenzen stehen'."\n".
                    'interessanter Weise so mit der aktualen Unendlichkeit der'."\n".
                    'vollständigen Induktion der natürlichen Zahlen in direkter Verbindung.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:WeitereDiskussionBeweis:X', text =>
                      
                'Experimentelle Notizen dazu', subline =>
                  '')),
                  array( 'text', array( text => array(
                    '\color{*Bearb}{(In Arbeit …)}'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.D', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \s  :=  ω^{ω}  }',
                                          label_text => '\jumpname{OM:SupNum:ZFC-Modellkonstruktion:Vortext:Equ-s-ist-omega-hoch-omega}', label_incr => false),
                      array( display => 'on',  latex => '{  \Leftrightarrow  ω^{ω}  =  ω \cdot ω^{ω - 1}  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  ω^{ω}  =  (2^{ω} \cdot 3^{ω} \cdot 5^{ω} \cdot 7^{ω} \cdot 11^{ω} \cdot 13^{ω} \cdot \cdots)_{\#}  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  ω^{ω}  =  (2^{ (2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdot \cdots)_{\#} } \cdot 3^{ω} \cdot 5^{ω} \cdot 7^{ω} \cdot 11^{ω} \cdot 13^{ω} \cdot \cdots)_{\#}  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  ω^{ω}  =  *( *( *( *( *( *( 2^{ 2 } *)^{ 3 } *)^{ 5 } *)^{ 7 } *)^{ 11 } *)^{ 13 } *)_{\#}^{ \cdots } \\\ \qquad\qquad\qquad\qquad \cdot ( 3^{ω} \cdot 5^{ω} \cdot 7^{ω} \cdot 11^{ω} \cdot 13^{ω} \cdot \cdots )_{\#}  }'),
                      array( display => 'on',  latex => '{  z  =  \prodx_{ p \in \mathbb{P} }  p^{ *( \prodx_{ p \in \mathbb{P} }  p^{ *( \prodx_{ p \in \mathbb{P} }  p^{ \cdots } *) } *) }  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  z  =  ω^{ ω^{ ω^{ \cdots } } }  =  ω^{ *( ω^{ *( ω^{ \cdots } *) } *) }  }'),
                    ))),
                  array( 'text', array( text => array(
                    '\color{*Bearb}{(In Arbeit …)}'."\n".
                    ''))),
                      
                  array( 'jumplist', array(
                      array(  jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:GedankenZuKonsequenzenDesBeweises'),
                    )),
              )
          ); ?>


          <!--  • Gedanken zu Konsequenzen des Beweises  -->
          <?php To_f_Chapter_v1( $Sc_g_Text_replace_ary, $Sc_g_Text_replace_preg_ary, '          ', 'hideContent',
            'OM:SupNum:Primzahlprodukt-Vermutung:GedankenZuKonsequenzenDesBeweises',
              'Das Verständnis des Übergangs der Mengen-Primfakultät und des Primturm-Potenzrasters ins Unendliche zu \lm{ ω }', 'Sc_f_Paragraph',
                array(
                  array( 'jumplist', array(
                      array(  jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:WeitereDiskussionBeweis', type => 'back'),
                    )),
                      
                  array( 'notice', array( Display => 'hideContent', text => array(
                    // '\bold{Parität}',
                    // '• Nicht nur gleiche Mächtigkeit von geraden und ungeraden Zahlen, sondern hier sogar gleiche kombinatorische Anzahl von geraden und ungeraden Zahlen.\footnote{\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:ParitaetMathematik:2021}.}',
                    ))),
                      
                  array( 'text', array( text => array(
                    '\color{*Bearb}{(In Arbeit …)}'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:GedankenZuKonsequenzenDesBeweises:X', text =>
                      
                'Gedankenexperiment', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Wir wissen nun:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.GK', equ_autonum_reset => true, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \frac{ ω }{ 2 }  =  ungerade  }'),
                      array( display => 'on',  latex => '{  \frac{ ω }{ 2 } \pm 1  =  gerade  }'),
                    ))),
                  array( 'text', array( text => array(
                    'Die beiden Zahlen \lm{ \frac{ ω }{ 2 } \pm 1 } sind durch keine endliche ungerade Primzahl teilbar.'."\n".
                    'Also, wenn sie aus endlichen Primfaktoren bestehen, dann nur aus geraden wobei nur die Zwei in Frage kommt.'."\n".
                    'So muss dann eine der beiden eine Potenz von Zwei sein:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.GK', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \frac{ ω }{ 2 } - 1  ?=  2^{x}  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \frac{ ω }{ 2 } + 1  =  2^{x} + 2  }'),
                      array( display => 'on',  latex => '{  \Rightarrow  \forall \mathbb{N} < x < ω  }'),
                      array( display => 'on',  latex => '{  \Rightarrow  *( \nexists y \in X *)  *[  \frac{ ω }{ 2 } + 1  ?=  2^{y}  *]  }'),
                    ))),
                  array( 'text', array( text => array(
                    'Oder:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.GK', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \frac{ ω }{ 2 } + 1  ?=  2^{x}  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \frac{ ω }{ 2 } - 1  =  2^{x} - 2  }'),
                      array( display => 'on',  latex => '{  \Rightarrow  \forall \mathbb{N} < x < ω  }'),
                      array( display => 'on',  latex => '{  \Rightarrow  *( \nexists y \in X *)  *[  \frac{ ω }{ 2 } - 1  ?=  2^{y}  *]  }'),
                    ))),
                  array( 'text', array( text => array(
                    '\color{*Bearb}{(In Arbeit …)}'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.GK', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \frac{ ω }{ 2 } - 1  ?=  2^{x}  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \frac{ ω }{ 2 } + 1  =  2^{x} + 2  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \frac{ ω }{ 2 } + 1  =  (2^{x - 1} + 1) \cdot 2  }'),
                      array( display => 'on',  latex => '{  \Rightarrow  \frac{ ω }{ 2 } + 1  \neq  2^{y}  }'),
                      array( display => 'on',  latex => '{  (2^{x - 1} + 1) \cdot 2  =  2^{y}  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  (2^{x - 1} + 1)  =  2^{y - 1}  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  y - 1  =  log_{2} (2^{x - 1} + 1)  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  y  =  log_{2} (2^{x - 1} + 1) + 1  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  y  =  log_{2} ((2^{x - 1} + 1) \cdot 2)  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  y  =  log_{2} (2^{x - 1} + 1) + log_{2} 2 }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  y  =  log_{2} (2^{x - 1} + 1) + 1 }'),
                    ))),
                  array( 'text', array( text => array(
                    '\color{*Bearb}{(In Arbeit …)}'."\n".
                    ''))),

                  array( 'jumplist', array(
                      array(  jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:ExperimentelleGedankenZuAnderenBeweiswegen'),
                    )),
              )
          ); ?>


          <!--  • Experimentelle Gedanken zu anderen Beweiswegen  -->
          <?php To_f_Chapter_v1( $Sc_g_Text_replace_ary, $Sc_g_Text_replace_preg_ary, '          ', 'hideContent',
            'OM:SupNum:Primzahlprodukt-Vermutung:ExperimentelleGedankenZuAnderenBeweiswegen',
              'Das Verständnis des Übergangs der Mengen-Primfakultät und des Primturm-Potenzrasters ins Unendliche zu \lm{ ω }', 'Sc_f_Paragraph',
                array(
                  array( 'jumplist', array(
                      array(  jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:GedankenZuKonsequenzenDesBeweises', type => 'back'),
                    )),
                      
                  array( 'notice', array( Display => 'hideContent', text => array(
                    // '\bold{Parität}',
                    // '• Nicht nur gleiche Mächtigkeit von geraden und ungeraden Zahlen, sondern hier sogar gleiche kombinatorische Anzahl von geraden und ungeraden Zahlen.\footnote{\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:ParitaetMathematik:2021}.}',
                    // '\bold{Logisches}',
                    // '• \lm{ ω } ist dann durch jede endliche Primzahl und durch deren Produkte mit jeweiliger Potenz von Eins ganzzahlig teilbar.',
                    ))),
                      
                  array( 'text', array( text => array(
                    '\color{*Bearb}{(In Arbeit …)}'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:ExperimentelleGedankenZuAnderenBeweiswegen:X', text =>
                      
                'Die Größenordnung des Produkts aller endlichen Primzahlen', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Berechnen wir Schritt für Schritt das vollständige Einheits-Primexponentenprodukt aller endlichen Primzahlen von den kleinsten Primfaktoren her mit der Primfakultät\footnote{\const{SupNum_g_footnote_text_Primorial}} \lm{ p\# }, dann wird es sehr schnell'."\n".
                    'viel größer, als die größte in ihm vorkommende Primzahl:\footnote{\const{SupNum_g_footnote_text_PrimorialWikiWerte}}'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.EG', equ_autonum_reset => true, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  2\#  =  2  }'),
                      array( display => 'on',  latex => '{  3\#  =  6  }'),
                      array( display => 'on',  latex => '{  5\#  =  30  }'),
                      array( display => 'on',  latex => '{  7\#  =  210  }'),
                      array( display => 'on',  latex => '{  11\#  =  2310  }'),
                      array( display => 'on',  latex => '{  13\#  =  30030  }'),
                      array( display => 'on',  latex => '{  17\#  =  510510  }'),
                      array( display => 'on',  latex => '{  19\#  =  9699690  }'),
                      array( display => 'on',  latex => '{  23\#  =  223092870  }'),
                    ))),
                  array( 'text', array( text => array(
                    'So wäre es ein sehr großes Rätsel, wie dieses Produkt irgendwann nicht weiter wächst, so, dass'."\n".
                    'die natürlichen Zahlen es wieder einhohlen und letztendlich gleich groß sein können.'."\n".
                    'Ich würde aus meiner heutigen Sicht sagen, dass dies ein oder sogar das wesentliche Geheimnis der'."\n".
                    'Primzahlen ist.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:ExperimentelleGedankenZuAnderenBeweiswegen:X', text =>
                  'Unter welcher Bedingung könnte denn dies überhaupt der Fall sein?', subline =>
                    '')),
                  array( 'text', array( text => array(
                    'Aus meiner Sicht könnte dies nur dann der Fall sein, wenn die Anzahl der Primzahlen'."\n".
                    'unter den extrem großen natürlichen Zahlen minimal wird. \color{*Bearb}{(Ist ›minimal‹ die korrekte Formulierung? Und ist diese Annahme notwendig?)}'."\n".
                    'Und mit Hilfe des \jump{OM:SupNum:Primzahlprodukt-Vermutung:Vortext:Satz-des-Euklid}{›Satz des Euklid‹},'."\n".
                    'eines Beweises, dass es unendlich viele Primzahlen gibt, können wir erkennen, was das bedeuten sollte.'."\n".
                    'Eine Minimierung des Anteils an Primzahlen heißt, die Lücken würden zwischen den Primzahlen im Schnitt maximal werden.'."\n".
                    'Der ›Satz des Euklid‹ legt in diesem Fall nahe, dass es unter den extrem großen natürlichen Zahlen im wesentlichen nur noch Primzahlzwillinge gibt,'."\n".
                    'nämlich die \lm{ p\# \pm 1 } aus dem Satz.'."\n",
                      'Dadurch wäre dies eng mit der Primzahlzwillingsvermutung\color{*Bearb}{(Verweis)} gekoppelt.'."\n",
                      'Wir können plausibel machen, wie wir noch zeigen, dass unter der Annahme, es gäbe im extrem Großen im wesentlichen nur noch Primzahlzwillinge,'."\n".
                    'und, dass dann ein solches Primzahlzwillingspaar die nächsten Primzahlen erzeugt, ohne, dass dazwischen noch welche wären,'."\n".
                    'eine so große Lücke zwischen den Primzahlzwillingen und den nächsten Primzahlzwillingen entsteht, dass das Zählen der natürlichen'."\n".
                    'Zahlen aufholen kann.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:ExperimentelleGedankenZuAnderenBeweiswegen:X', text =>
                  'Was bedeutet es genau, wenn die Dichte der Primzahlen minimal wird?', subline =>
                    '')),
                  array( 'text', array( text => array(
                    'Die Erzeugung neuer Primzahlen im ›Satz des Euklid‹ läuft wie gesagt über die Primfakultät mit \lm{ p\# \pm 1 }.'."\n".
                    'Das ist das Spiel, was nie endet.'."\n".
                    'Nach dem Satz gibt es dann nämlich nur zwei Möglichkeiten, die beide größere Primzahlen als \lm{ p } zur Folge haben.'."\n".
                    ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Entweder \lm{ p\# \pm 1 } ist bereits eine Primzahl'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.EG', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  p\# \pm 1  \in  \mathbb{P}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'oder diese Zahl ist ein Produkt von Primzahlen, die dann natürlich alle kleiner als sie sind, aber auch alle größer als \lm{ p }'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.EG', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( \forall p_{\mathrm{fak}} \in \operatorname{prim}(p\# \pm 1) *)  *[  p  <  p_{\mathrm{fak}}  <  p\# \pm 1  *]  }'),
                      array( display => 'on',  latex => '{  \# \operatorname{prim}(p\# \pm 1)  \geq  2  \;\; ,  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'wobei \lm{ \operatorname{prim}(n) } für die Menge aller Primfaktoren in \lm{ n } steht und die Zahl mindestens zwei Primfaktoren enthalten muss.'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'text', array( text => array(
                    'Demnach ist entweder \lm{ p\# - 1 } eine Primzahl oder sie besteht mindesten aus zwei Primzahlen, die kleiner sind als sie selber.'."\n".
                    'Gleiches gilt parallel für \lm{ p\# + 1 }, wobei sich beider Primfaktoren kaum überschneiden dürften.'."\n".
                    'Also führt dieser bewiesene Satz zur Erkenntnis, dass es zwischen \lm{ p } und \lm{ p\# + 2 } immer wenigsten zwei oder sogar mehr neue Primzahlen geben muss.'."\n",
                      'Nun ist es offensichtlich, dass die Dichte an Primzahlen am geringsten ist, wenn sowohl \lm{ p\# - 1 } als auch \lm{ p\# + 1 } prim wären.'."\n".
                    'Denn in diesem Fall haben wir zum einen nur zwei erzwungene neue Primzahlen zwischen \lm{ p } und \lm{ p\# + 2 },'."\n".
                    'was auch dazu führt, das weniger noch größere neue Primzahlen über die nächsten \lm{ p\# \pm 1 } erzwungen werden.'."\n".
                    'Und zum anderen sind die neuen Primzahlen \lm{ p\# \pm 1 } die größten möglichen, also machen die größte Lücke,'."\n".
                    'was auch in Richtung der minimalen Dichte wirkt.'."\n",
                      'Einzig wissen wir noch nicht, ob es trotzdem auch noch andere Primzahlen zwischen \lm{ p } und \lm{ p\# + 2 } gibt,'."\n".
                    'die nicht durch den Satz erzwungen werden.'."\n".
                    'Nur, wenn wir zeigen könnten, dass die Annahme, es gäbe zum Potenzial-Unendlichen hin tendenziell nur noch Primzahlen der Form'."\n".
                    '\lm{ p\# \pm 1 }, also nur noch diese Primzahlzwillinge, und dass sie gleichbedeutend mit der Primzahlproduktvermutung wäre,'."\n".
                    'dann hätten wir bewiesen, dass auch die Primzahlzwillingsvermutung stimmen muss.'."\n".
                    ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Nehmen wir an, ab einer bestimmten extrem großen Zahl würde es nur noch Primzahlen als Primzahlzwillinge der Form \lm{ p\# \pm 1 } geben:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.EG', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  *( \exists n ?\in \mathbb{N} *) *( \forall p \in \mathbb{P} > n *)  *[  p\# \pm 1  \in  \mathbb{P}  *]  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Ist dies mit unserem oben geführten Beweis, dass \lm{ ω = ω\overline{\#} }, gleichbedeutend?'."\n",
                      'Die vorstehende Aussage bedeutet ja, die Anzahl an endlichen natürlichen Zahlen wird im Unendlichen mit dem vollständige Einheits-Primexponentenprodukt aller endlichen Primzahlen identifiziert.'."\n".
                      'Das können wir mit folgender Aussage annähern:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.EG', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \frac{ p\# }{ n }  \approx  1  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Wenn wir gerade an einem solchen Primzahlzwilling vorbei kommen und im Produkt alle vorherigen Primzahlen bis \lm{ p_{i} }'."\n".
                      'und den ersten Primzahlzwilling \lm{ p_{i + 1} = p_{i}\# - 1 } eingesammelt haben'."\n".
                      '– der zweite Primzahlzwilling \lm{ p_{i + 2} = p_{i}\# + 1 } ist noch nicht im Produkt –,'."\n".
                      'dann können wir schon das Zentrum \lm{ p_{i + 3}\# } des nächsten Primzahlzwillingpaars konstruieren:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.EG', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  p_{i + 3}\#  =  p_{i}\# \cdot p_{i + 1}  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{i + 3}\#  =  p_{i}\# \cdot *( p_{i}\# - 1 *)  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{i + 3}\#  =  *( p_{i}\# *)^{2} - p_{i}\#  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Demnach kommt nach unserer Annahme eine riesige Lücke von der noch nicht eingesammelten Primzahl \lm{ p_{i + 2} } bis zur ersten Primzahl des nächsten Primzahlzwillings \lm{ p_{i + 3}\# - 1 }:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.EG', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  p_{i + 3}\# - 1  =  *( *( p_{i}\# *)^{2} - p_{i}\# *) - 1  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Wie groß ist diese Lücke im Verhältnis der Zentren beider Primzahlzwillinge:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.EG', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \frac{ p_{i + 3}\# }{ p_{i}\# }  =  \frac{ *( p_{i}\# *)^{2} - p_{i}\# }{ p_{i}\# }  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \frac{ p_{i + 3}\# }{ p_{i}\# }  =  p_{i}\# - 1  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \frac{ p_{i + 3}\# }{ p_{i}\# }  =  p_{i + 1}  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Das bedeutet nach \color{*Bearb}{Formel X}, wenn wir beim Zentrum \lm{ n = p_{i}\# } durchlaufen, dann springt durch das Einsammeln von \lm{ p_{i + 1} = p_{i}\# - 1 }'."\n".
                      'das Zentrum der Endgrenze der kommenden Lücke auf \lm{ p_{i + 3}\# }.'."\n".
                      'Dass wir dabei noch an \lm{ p_{i + 2} = p_{i}\# + 1 } vorbeikommen, ändert diese Lücke ja nur minimal.'."\n",
                      'In dem Moment wo wir \lm{ n = p_{i}\# } passieren, also direkt vor dem Sprung durch das einsammeln von \lm{ p_{i + 1} = p_{i}\# - 1 },'."\n".
                      'also bis genau \lm{ n = p_{i}\# - 2 }, sind wir dann im Verhältnis gesunken auf:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.EG', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \frac{ p_{i}\# }{ p_{i}\# - 2 }  \approx  1  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Das sieht schon mal gut aus.'."\n",
                      'Im nächsten Zählschritt \lm{ n = p_{i}\# - 1 } kommt nun \lm{ p_{i + 1} = p_{i}\# - 1 } ins Produkt dazu, der Sprung erfolgt und'."\n".
                      'wir wissen nach unserer Annahme, dass nun, außer \lm{ p_{i + 2} = p_{i}\# + 1 }, keine Primzahlen bis zum Ende der Lücke mehr kommen.'."\n",
                        '\color{*Bearb}{(In Arbeit …)}'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.EG', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \frac{ p_{i + 3}\# }{ n }  \approx  1  }'),
                      array( display => 'on',  latex => '{  p_{i + 1} \cdot p_{i + 2}  =  *( p_{i}\# - 1 *) \cdot *( p_{i}\# + 1 *)  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{i + 1} \cdot p_{i + 2}  =  *( p_{i}\# *)^{2} - 1  }'),
                      array( display => 'on',  latex => '{  p_{i}\# \cdot p_{i + 1} \cdot p_{i + 2}  =  p_{i}\# \cdot *( p_{i}\# - 1 *) \cdot *( p_{i}\# + 1 *)  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{i}\# \cdot p_{i + 1} \cdot p_{i + 2}  =  p_{i}\# \cdot *( *( p_{i}\# *)^{2} - 1 *)  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{i}\# \cdot p_{i + 1} \cdot p_{i + 2}  =  *( p_{i}\# *)^{3} - p_{i}\#  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\color{*Bearb}{(In Arbeit …)} Kommen wir vielleicht mit \lm{ p\overline{\#} } weiter???'."\n".
                      ''))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\color{*Bearb}{(In Arbeit …)}'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.EG', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  p_{i + 2}\#  =  p_{i}\# \cdot p_{i + 1} \cdot p_{i + 2}  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{i + 2}\#  =  p_{i}\# \cdot *( p_{i}\# - 1 *) \cdot *( p_{i}\# + 1 *)  }'),
                      array( display => 'off', latex => '{  \Leftrightarrow  p_{i + 2}\#  =  *( *( p_{i}\# *)^{2} - p_{i}\# *) \cdot *( p_{i}\# + 1 *)  }'),
                      array( display => 'off', latex => '{  \Leftrightarrow  p_{i + 2}\#  =  *( p_{i}\# *)^{2} \cdot p_{i}\# - p_{i}\# \cdot p_{i}\# + *( p_{i}\# *)^{2} - p_{i}\#  }'),
                      array( display => 'off', latex => '{  \Leftrightarrow  p_{i + 2}\#  =  *( p_{i}\# *)^{3} - *( p_{i}\# *)^{2} + *( p_{i}\# *)^{2} - p_{i}\#  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{i + 2}\#  =  *( p_{i}\# *)^{3} - p_{i}\#  \;\; ,  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\color{*Bearb}{(In Arbeit …)}'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'text', array( text => array(
                    '\color{*Bearb}{(In Arbeit …)}'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                      
                'Szenario, in dem hypothetisch als nächstgrößere und übernächstgrößere Primzahlen nur Primzahlzwillinge existieren', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Ein besonderes Szenario, das wir recht gut analysieren können, ist, wenn'."\n".
                    '\lm{ p\# - 1 } und \lm{ p\# + 1 } beide die nächsten Primzahlen nach \lm{ p } sind und'."\n".
                    'auch nach ihnen wiederum \lm{ (p\# + 1)\# - 1 } und \lm{ (p\# + 1)\# + 1 } wieder die nächsten'."\n".
                    'Primzahlen sind.'."\n".
                    'Es gibt also zwischen ihnen allen keine Primzahlen mehr,'."\n".
                    'sondern Primzahlen sind hypothetisch nur noch die Primzahlzwillinge:'."\n".
                    ''))),

                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\\\\'."\n".
                      'Aus der letzen uns bekannten extrem großen Primzahl \lm{ p_i } ergeben sich die beiden nächsten Primzahlen:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.EG', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  p_{i}\# \pm 1  \in  \mathbb{P}  }'),
                      array( display => 'on',  latex => '{  p_{i + 1}  :=  p_{i}\# - 1  }'),
                      array( display => 'on',  latex => '{  p_{i + 2}  :=  p_{i}\# + 1  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Dann gibt es also zwischen unserer letzen extrem großen Primzahl \lm{ p_{i} }'."\n".
                      'und den beiden nächsten keine Primzahl mehr:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.EG', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \Rightarrow  *( \nexists n \in \; ] p_{i}, p_{i + 1} [_\mathbb{N} *)  *[  n  \in  \mathbb{P}  *]  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  *( \nexists n \in \; ] p_{i}, p_{i}\# - 1 [_\mathbb{N} *)  *[  n  \in  \mathbb{P}  *]  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Dann ist die nächste Primfakultät \lm{ p_{i + 1}\# } die Zahl zwischen dem nächsten Primzahlzwilling:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.EG', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  p_{i + 1}\# \pm 1  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{i}\# \cdot p_{i + 1} \pm 1  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{i}\# \cdot *( p_{i}\# - 1 *) \pm 1  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  *( *( p_{i}\# *)^{2} - p_{i}\# *) \pm 1  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      'Nun müssen wir untersuchen, ob der Sprung groß genug ist, damit das Zählen die Primfakultät einholen kann.'."\n".
                      'Das können wir mit dem Verhältnis zum Zählen herausfinden:'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.EG', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \Rightarrow  \frac{ *( p_{i}\# *)^{2} - p_{i}\# }{ n }  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\color{*Bearb}{(In Arbeit …)}'."\n".
                      ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.EG', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \Rightarrow  p_{i + 1}\# \pm 1  \in  \mathbb{P}  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  (p_{i}\# - 1)\# \pm 1  \in  \mathbb{P}  }'),
                      array( display => 'on',  latex => '{  ( ( p\# - 1 ) \cdot ( p\# + 1 ) )\# \pm 1  \in  \mathbb{P}  }'),
                      array( display => 'on',  latex => '{  ( ( p\# - 1 ) \cdot ( p\# + 1 ) )\# \pm 1  \in  \mathbb{P}  }'),
                      array( display => 'on',  latex => '{  *( \forall n \in \; ] p\# + 1, ( ( p\# - 1 ) \cdot ( p\# + 1 ) )\# - 1 [_\mathbb{N} *)  *[  n  \notin  \mathbb{P}  *]  }'),
                    ))),
                  array( 'text', array( Shape  => 'derivation', intent => '0em', text => array(
                      '\color{*Bearb}{(In Arbeit …)}'."\n",
                        '\\\\'."\n".
                      ''))),

                  array( 'text', array( text => array(
                    '\color{*Bearb}{(In Arbeit …)}'."\n".
                    ''))),
                      
                  array( 'fade-in-area', array( Display => 'hideContent', jumpName => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X',
                Title => 'Alte Notizen zum obigen Ansatz …',
                TitleVis => 'Alte Notizen zum obigen Ansatz:', ParagraphList => array(

                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                  'Primzahlen im Endlichen', subline =>
                    '')),
                  array( 'text', array( text => array(
                    'Definition der Primzahlen im Endlichen:\footnote{Vgl. \cite{Lorenz:EuklidsElemente:1781}, Buch Ⅶ, Der 11. Satz, S. 121. \\\\ Vgl. \cite{Lorenz:EuklidsElemente:1781}, Buch Ⅸ, Der 20. Satz, S. 160. \\\\ Internet: \\\\ Vgl. \cite{wiki:Primzahl:2021}.}'."\n"))),

                  array( 'text', array( Shape  => 'quote', text => array(
                        'Die Primzahlen sind innerhalb der Menge \lm{ \mathbb{N} } der natürlichen Zahlen dadurch charakterisiert, dass jede von ihnen genau zwei natürliche Zahlen als Teiler hat.'."\n"),
                        addtext => '\footnote{Internet: \\\\ \cite{wiki:Primzahl:2021}, Eigenschaften von Primzahlen.}')),

                  array( 'text', array( text => array(
                    'Nach dieser Definition ist die Eins keine Primzahl.'."\n",
                      'Dass es unendlich viele Primzahlen im Endlichen gibt, können wir durch die Schlussfolgerungskette des folgenden Beweises erkennen:\footnote{Vgl. \cite{Lorenz:EuklidsElemente:1781}, Buch Ⅸ, Der 20. Satz, S. 160. \\\\ Internet: \\\\ Vgl. \cite{wiki:Primzahl:2021}, Größte bekannte Primzahl.}'."\n".
                    ''))),
                  array( 'bulletlist', array( bullet_ary => array(
                        'Bilde die Primfakultät\footnote{\const{SupNum_g_footnote_text_Primorial}} einer Primzahl, das Produkt aller Primzahlen kleiner und einschließlich dieser Primzahl: \lm{ p\# }',
                        'Addiere Eins dazu oder ziehe Eins ab: \lm{ p\# \pm 1 }',
                        '\lm{ p\# \pm 1 } ist nicht durch eine der Primzahlen in \lm{ p\# } ganzzahlig teilbar.',
                        '\lm{ p\# \pm 1 } kann daher entweder nur selber eine Primzahl sein, die dann größer als \lm{ p } ist, oder ihr Primzahlprodukt enthält ausschließlich Primzahlen – mindestens zwei Stück – die nicht in \lm{ p\# } enthalten sind und damit größer als \lm{ p } sein müssen. ',
                        'Alle Primzahlen, durch die \lm{ p\# \pm 1 } teilbar ist, sind damit größer als \lm{ p }.',
                        'Es gibt also immer eine Primzahl, die größer ist als jede gegebene Primzahl \lm{ p }, womit die Menge der endlichen Primzahlen nicht endet.',
                    ))),
                  array( 'text', array( text => array(
                    'Es gibt im Endlichen demnach bewiesenermaßen unendlich viele Primzahlen.'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h4', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                  'Mit Primzahlen ins Unendliche', subline =>
                    '')),
                  array( 'text', array( text => array(
                    'Der vorstehend geführte Beweis zeigt, dass die Primfakultät eine besondere Rolle im Zusammenhang mit Primzahlen und dem Unendlichen spielt.'."\n",
                      '\color{*Bearb}{(In Arbeit …)}'."\n",
                      'Beim Beweis der Primzahlprodukt-Vermutung und der unendlich großen Primzahl-Zwillinge ist die Frage, ob die tendenzielle Lücke'."\n".
                    'zwischen einer gegebenen Primzahl \lm{ p } und \lm{ p\# - 1 } eine Frage des Gitters ist oder eine Frage der prinzipiellen Möglichkeit aufgrund'."\n".
                    'der Lage und Größe der Lücke.'."\n",
                      'Angenommen es ist eine Frage der prinzipiellen Möglichkeit aufgrund der Lage und Größe der Lücke.'."\n",
                      'Angenommen die Primzahlen zwischen der gegebenen Primzahl \lm{ p } und \lm{ p\# - 1 } verschwinden allmählich gegen Unendlich:'."\n".
                    'Dann blieben zunehmend die Primzahl-Zwillinge \lm{ p\# \pm 1 } als nächstgrößere Primzahlen direkt nach \lm{ p } übrig.'."\n".
                    'Die Möglichkeit, dass …'."\n",
                      '\color{*Bearb}{(In Arbeit …)}'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.EG', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \sqrt{ p_{x}\# ± 1}   \leq  p_{x}  }'),
                      array( display => 'on',  latex => '{  p_{x}\#  =  p_{x-1}\# \cdot p_{x}  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \sqrt{ p_{x}\# }  =  \sqrt{ p_{x-1}\# } \cdot \sqrt{ p_{x} }  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  p_{x+1}\#  =  p_{x}\# \cdot p_{x+1}  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \sqrt{ p_{x+1}\# }  =  \sqrt{ p_{x}\# \cdot p_{x+1} }  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \sqrt{ p_{x+1}\# }  =  \sqrt{ p_{x}\# } \cdot \sqrt{ p_{x+1} }  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \frac{ \sqrt{ p_{x+1}\# } }{ \sqrt{ p_{x+1} } }  =  \sqrt{ p_{x}\# }  }'),
                      array( display => 'on',  latex => '{  \Rightarrow  \frac{ \sqrt{ p_{x+1}\# } }{ \sqrt{ p_{x+1} } }  =  \sqrt{ p_{x-1}\# } \cdot \sqrt{ p_{x} }  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \frac{ \sqrt{ p_{x+1}\# } }{ \sqrt{ p_{x+1} } \cdot \sqrt{ p_{x-1}\# } }  =   \sqrt{ p_{x} }  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \frac{ \sqrt{ p_{x} } \cdot \sqrt{ p_{x+1} } }{ \sqrt{ p_{x+1} } }  =   \sqrt{ p_{x} }  }'),
                    ))),
                  array( 'text', array( text => array(
                    '… könnte verschwinden!?'."\n".
                    'Wenn diese Möglichkeit verschwindet, dann müssen beide \lm{ p\# \pm 1 } selber Primzahlen sein.'."\n",
                      '\color{*Bearb}{(In Arbeit …)}'."\n".
                    ''))),
                  array( 'bulletlist', array( bullet_ary => array(
                        'Nähern sich die Lücken in den Primzahlen \lm{ \Delta = ( p\# - 1) - p }?',
                        'Dann sind tendenziell alle \lm{ p\# \pm 1 } Primzahlen.',
                        '\color{*Bearb}{(In Arbeit …)}',
                    ))),
                  array( 'text', array( text => array(
                    '\color{*Bearb}{(In Arbeit …)}'."\n".
                    ''))),
                  array( 'bulletlist', array( bullet_ary => array(
                        '\lm{ \Delta p_{i}\# = p_{i + 1}\# - p_{i}\#}',
                        'Annahme \lm{ \Delta p_{i}\# < \Delta p_{i + 1}\#}',
                        '\color{*Bearb}{(In Arbeit …)}',
                    ))),
                  array( 'text', array( text => array(
                    '\color{*Bearb}{(In Arbeit …)}'."\n".
                    ''))),
                  array( 'bulletlist', array( bullet_ary => array(
                        '2 ⋅ 3 ⋅ 5  =  30',
                        '30 / 2  =  15',
                        '\color{*Bearb}{(In Arbeit …)}',
                    ))),
                  array( 'text', array( text => array(
                    '\color{*Bearb}{(In Arbeit …)}'."\n".
                    ''))),
                    ))),

                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                      
                'Freie Gedanken', subline =>
                  '')),
                  array( 'text', array( text => array(
                    '\color{*Bearb}{(In Arbeit …)}'."\n",
                      'Die Argumentation könnte grob und sicher noch streitbarer Weise so laufen:'."\n".
                    ''))),
                  array( 'bulletlist', array( bullet_ary => array(
                        'Jede zweite natürliche Zahl ist durch die Primzahl Zwei teilbar, daher sollte die Anzahl der natürlichen Zahlen \lm{ ω } ebenso durch Zwei teilbar sein.',
                        'Das gleiche Argument kann für jede weitere endliche Primzahl herangezogen werden.',
                        'Jede vierte natürliche Zahl ist natürlich ebenfalls durch die zweite Potenz von Zwei teilbar, aber, wenn auch die Anzahl der natürlichen Zahlen \lm{ ω } durch die Vier ganzzahlig teilbar wäre, dann sollte dies auch für jede andere endliche Primzahl endlicher Potenz gelten. Das kann aber aufgrund der Betrachtung der Struktur der Superial-Zahlen, siehe \jumpname{OM:SupNum:Eigenschaften:StrukturVonS}‹, nicht sein, denn dann wäre quasi \lm{ \s = ω }.',
                        'Wenn \lm{ \s = ω } wäre, dann würde es genau so viele rationale Zahlen, wie natürliche Zahlen geben, was zwar für die Mächtigkeit stimmt, aber in meinen Augen nicht für deren Anzahl.',
                        'Denn die Kombinatorik zur Erzeugung der rationalen Zahlen aus Brüchen zeigt, dass es deutlich mehr rationale Zahlen von ihrer Anzahl her geben muss, als natürliche Zahlen, denn im Calkin-Wilf-Baum enthält schon der letzte Strang alle natürlichen Zahlen und der erste Strang all deren Kehrwerte. \\\\ Die direkte Kombinatorik von Zähler und Nenner wäre jeweils \lm{ ω } und ergäbe sich zu \lm{ ω^2 }, wenn nicht gekürzt werden könnte.',
                        'Anders, als bei der Mächtigkeit, wird bei der von mir gemeinten Anzahl der Zahlen ihre kombinatorische Erzeugung mit der vollständigen Induktion der natürlichen Zahlen ins Verhältnis gesetzt.',
                        'Und die Definition von \lm{ \s } über das Primzahl-Flächenprodukt beruht eben auch auf einem Verhältnis zur Eins.',
                        '\color{*Bearb}{(In Arbeit …)}',
                    ))),
                  array( 'text', array( text => array(
                    '\color{*Bearb}{(In Arbeit …)}'."\n".
                    ''))),
                  array( 'headline', array( headlineTag => 'h3', jump_name => 'OM:SupNum:Primzahlprodukt-Vermutung:Vortext:X', text =>
                      
                'Argumentation über die Primzahltürme der Definition von \lm{ \s }', subline =>
                  '')),
                  array( 'text', array( text => array(
                    'Betrachten wir das aktuell verwendete Produkt zur Definition von \lm{ \s }:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.EG', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \Leftrightarrow  \s  =  \displaystyle *( \prodx_{ p \in \mathbb{P} }  p *)_{\#}^{ω}  }',
                                               label_text => '\jumpname{OM:SupNum:ZFC-Modellkonstruktion:Vortext:Equ-s-ueber-P-omega}', label_incr => false),
                    ))),
                  array( 'text', array( text => array(
                    '\const{SupNum_g_text_ZFCkonform}'."\n",
                      'Analysieren wir naiv die maximale Häufigkeit der einzelnen Primzahlen in der Primfaktorzerlegung'."\n".
                    'der natürlichen Zahlen kommen wir schnell auf den Gedanken, dass wir nicht die volle höhe \lm{ ω }'."\n".
                    'jedes einzelnen Primzahlturms benötigen, um \lm{ \s } mit den Eigenschaften auszustatten'."\n".
                    'die für uns interessant sind, nämlich mit jedem rationalen Koeffizienten eine ganze Zahl zu bleiben.'."\n",
                      'Beginnend mit der kleinsten Primzahl \lm{ 2 } stellen wir fest, dass nur jede zweite natürliche Zahl'."\n".
                    'durch \lm{ 2 } teilbar ist und dann erst wieder jede vierte durch \lm{ 4 } und jede achte durch \lm{ 8 } und so fort.'."\n",
                      'Da wir mit der Potenz einer jeden Primzahl keine größere Zahl als \lm{ ω } erreichen müssen,'."\n".
                    'reicht folgende Potenz einer jeden Primzahl:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.EG', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  p^{x}  =  ω  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  x  =  \log_{p} ω  }'),
                    ))),
                  array( 'text', array( text => array(
                    'Folgendes Primzahlprodukt für \lm{ \s } würde also hinreichen:'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.EG', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \s  ?:=  \prodx_{ p \in \mathbb{P} }  p^{ \log_{p} ω }  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \s  ?=  \prodx_{ p \in \mathbb{P} } ω  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \s  ?=  \prodx_{ \# \mathbb{P} } ω  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \s  ?=  ω^{ \# \mathbb{P} }  }'),
                    ))),
                  array( 'text', array( text => array(
                    'Das verwundert nach ein bisschen Überlegung nicht weiter, denn wir haben es erzwungen.'."\n".
                    'Aber es scheint uns nicht weiter zu bringen, denn es zerstört die transparenz unserer Primfaktoren-Definition von \lm{ \s }!'."\n",
                      '\color{*Bearb}{(In Arbeit …)}'."\n".
                    ''))),
                  array( 'equations',
                    array( equ_text_std => 'SN.PP.EG', equ_autonum_reset => false, latex_tech => 'MathJax', equ_list => array(
                      array( display => 'on',  latex => '{  \Leftrightarrow  \s  ?=  \prodx_{ p \in \mathbb{P} } ω_{p}  }'),
                      array( display => 'on',  latex => '{  \Leftrightarrow  \s  ?=  ω_{2} \cdot ω_{3} \cdot ω_{5} \cdot ω_{7} \cdot ω_{11} \cdot ω_{13} \cdot \cdots  }'),
                      array( display => 'on',  latex => '{  ω  ?\equiv_{kan}  (2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdot \cdots)_{\#}  }'),
                      array( display => 'on',  latex => '{  \Rightarrow  \s  ?=  (2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdot 17 \cdot 19 \cdot 23 \cdot \cdots )_{\#, 2} \\\ \qquad\qquad\quad\; \cdot ( 2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdot 17 \cdot 19 \cdot 23 \cdot \cdots )_{\#, 3} \\\ \qquad\qquad\quad\; \cdot ( 2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdot 17 \cdot 19 \cdot 23 \cdot \cdots )_{\#, 5} \\\ \qquad\qquad\quad\; \;\;\;\; \vdots \\\ \qquad\qquad\quad\; \cdot ( 2 \cdot 3 \cdot 5 \cdot 7 \cdot 11 \cdot 13 \cdot 17 \cdot 19 \cdot 23 \cdot \cdots )_{\#, p \in \mathbb{P}} \\\ \qquad\qquad\quad\; \;\;\;\; \vdots  }'),
                    ))),
                  array( 'text', array( text => array(
                    '\color{*Bearb}{(In Arbeit …)}'."\n".
                    ''))),

                  array( 'jumplist', array(
                      array(  jump_name => 'OM:SupNum:ZFC-Modellkonstruktion'),
                    )),
              )
          ); ?>


			<?php FrQFT_f_Div_WrapperEnd( '      '); ?>

	
<?php FrQFT_f_HTML_EndDivsNavExtrFootContainerBody(); ?>
