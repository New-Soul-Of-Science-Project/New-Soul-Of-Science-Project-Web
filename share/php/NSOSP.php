<?php
  
  // #: Name:  "NSOSP.php"
  
  
  // #: Stand: 06.12.2026, 17:00h

  // #: History: (!: changed, incompatible; >: developed, compatible but is a real change; +: new, compatible; *: fixed, compatible)

  //           20261206:  >:  "video_image" (die drei eigenen Videos):  Die Vorschaubilder in "share/images/YouTube/" haben jetzt sprechende Namen statt der YouTube-Kennung.
  //           20261206:  >:  "$SupNum_g_iframe_ary_sGeomKonstrukt3D_Primturm", 'text':  Die Potenzen mit dem Exponenten ω sind als Primpotenzen mit Index "#" geschrieben.
  //           20261205:  +:  "$NPYo_g_youtube_ary_SamudraManthanTeil1" bis "...Teil4":  Vierteilige Video-Reihe für 'OM:NPYo:Anker-im-Milchocean'.
  //           20261205:  !:  "$NPYo_g_youtube_ary_TheChurningOfTheOceanOfMilkHinduMetho" (Video bei YouTube nicht mehr abrufbar) ist ersetzt durch "$NPYo_g_youtube_ary_TheStoryOfSamudraManthan".
  //           20261205:  >:  "FrQFT_f_HTML_..." (Meta-Element "author"):  Ohne E-Mail-Adresse, damit sie nicht lesbar im Quelltext steht (auch in den statischen HTML-Seiten); für Besucher setzt "nospam.js" die Adresse mit "@" zusammen.
  //           20261205:  +:  "$NPYo_g_youtube_ary_ChurningOfTheSeaOfMilkChristinePage":  Neues Video für den Abschnitt 'OM:NPYo:Anker-im-Milchocean:AngkorWat'.
  //           20261205:  +:  "$NPYo_g_youtube_ary_ChurningMilkOceanEastGallery":  Neues Video für den Abschnitt 'OM:NPYo:Anker-im-Milchocean:AngkorWat'.
  //           20261205:  +:  "$NPYo_g_youtube_ary_ChurningSeaOfMilkGalleryAngkorWat":  Neues Video des World Monuments Fund für 'OM:NPYo:Anker-im-Milchocean'.
  //           20261205:  +:  "$NPYo_g_youtube_ary_SamudraManthanTrailer":  Neues Video für 'OM:NPYo:Anker-im-Milchocean', Trailer zum Dokumentarfilm über das Umrühren des Milchozeans.
  //           20261204:  >:  "$Glo_g_Site_ary", 'author_contact':  Die E-Mail-Adresse ist jetzt "wh at nsosp.org". Das gilt auch für das Meta-Element "author" und die bisherige Adresse "info" (auch in den statischen HTML-Seiten).
  //           20261204:  +:  "FrQFT_f_HTML_..." (Seitenfuß), 'footer_copy_right':  Die Copyright-Zeile ganz unten kann je Theorie in der "*-Data.php" gesetzt werden; die Zahlensemantik nennt so Raimund Welsch (neue Konstante in "Consts.php").
  //           20261204:  !:  "$Glo_g_Site_ary":  'OM:FrQFT:Impressum' heißt jetzt 'OM:nSOSp:Impressum'; das Impressum (mit Datenschutzerklärung und Spenden) gilt für die ganze Website und liegt unter "de/New-Soul-Of-Science-Project/".
  //           20261204:  +:  "$..._g_youtube_ary_...":  Neue Einträge "video_title" (Titel des Videos bei YouTube) und, bei den eigenen Videos, "video_image" (selbst gehostetes Vorschaubild) für den Platzhalter vor dem Laden.
  //           20261204:  +:  Eigene Knöpfe:  Gemeinsames Aussehen mit Hover in "share/css/buttons.css" (Klasse "own-button").
  //           20261204:  >:  Spenden-Knöpfe (Seitenmenü und Impressum):  Eigene Knöpfe statt der Grafiken von PayPal, im Seitenmenü mit der Aufschrift "Crowdfunding"; "share/images/btn_donate_SM.gif" gelöscht.
  //           20261204:  +:  "$Glo_g_Site_ary", 'OM:FrQFT:Impressum':  Neuer Abschnitt '...:Datenschutz' (Datenschutzerklärung).
  //           20261204:  >:  "$FrQFT_g_youtube_ary_Lepton", "$FrQFT_g_youtube_ary_VakuumElapson":  Jetzt ebenfalls über "youtube-nocookie.com" (datensparsamer Modus).
  //           20261204:  >:  "FrQFT_f_HTML_..." (Google-Übersetzer):  Wird erst auf Klick von Google geladen, siehe "share/js/Translate-on-click.js" (auch in den statischen HTML-Seiten).
  //           20261203:  >:  Release v9.47.1:  "DC.Date", Stand-Angabe und "footer-version" auf den 03.12.2026, 17:00 Uhr.
  //           20261203:  +:  "$SupNum_g_iframe_ary_FlaecheStreifen":  Standbild ("print_image") für den Ausdruck und den Parameter "stillImage".
  //           20261203:  -:  "FrQFT_f_HTML_..." (Seitenkopf und Google-Übersetzer):  Google Analytics vollständig entfernt (auch in "gtag.php", "analyticstracking.php", "GoogleTranlatePatch.js" und den statischen HTML-Seiten).
  //           20261203:  >:  "font_ary" (hier und in allen "*-Data.php"):  Open Sans und Open Sans Condensed kommen jetzt aus "share/fonts/" statt von Google Fonts.
  //           20261203:  >:  "content-archive-list":  Der archive.today-Link setzt zusätzlich den Parameter "stillImage" ("?" und "&" kodiert: "%3FopenAll%26stillImage"), damit die Archivkopie Standbilder statt der Animationen zeigt.
  //           20261203:  >:  "footer-version":  Der Versionslink im Seitenfuß zeigt jetzt auf die Release-Liste mit Sprungmarke (".../releases#release-<Tag>") statt auf ".../releases/tag/<Tag>".
  //           20261202:  >:  "$FrQFT_g_figure_ary_LeptonELadung", "$FrQFT_g_figure_ary_LeptonENeutral":  Breite von 700px auf 660px (Textspalte) verringert, Höhe proportional angepasst.
  //           20261202:  >:  "$Glo_g_Site_ary", 'OM:FrQFT:Elementarteilchen':  Der Eintrag '...:Vortext:LiveAni-VakuumElapson' heißt jetzt '...:Vortext:LiveAni-Photon', die Seite zeigt statt des dunklen das helle Photon ("$FrQFT_g_iframe_ary_PhotonWQ").
  //           20261201:  >:  "$FrQFT_g_iframe_ary_VakuumElapson":  Nutzt jetzt "Light-Photon-3D.html?polarisation=0" mit dem Druckbild "Light-Photon-3D-unpolarisiert-print.png" statt "Dark-Photon-3D.html".
  //                      >:  "$Glo_g_Site_ary", 'OM:FrQFT:Elementarteilchen', 'OM:FrQFT:Quantenchromodynamik', 'OM:FrQFT:WasIstPhysik', 'OM:FrQFT:ZeitAlterungFrequenz', 'OM:VRT:Vereinheitlichung-RT-LET':  Eintrag '...:Ani-VakuumElapson' (GIF-Animation) heißt jetzt '...:LiveAni-VakuumElapson' (3D-Animation), 'LiveAni_init' im Eintrag '<init>' ergänzt.
  //                      *:  "$Glo_g_Site_ary", 'OM:FrQFT:Quantengravitation':  Verwaisten Eintrag '...:Vortext:Ani-VakuumElapson' entfernt, die Verweise zeigen jetzt auf '...:Vortext:LiveAni-VakuumElapson'.
  //                     +:  "$FrQFT_g_iframe_ary_VakuumElapsonFT":  Neue Einbindung der Animation "Light-Photon-3D" im Startzustand "?polarisation=0" (dunkles Photon) für 'OM:FrQFT:Einleitung', mit der bisher in "Einleitung_de.php" stehenden Bildunterschrift und eigenem Druckbild "Light-Photon-3D-unpolarisiert-print.png".
  //                      >:  "$Glo_g_Site_ary", 'OM:FrQFT:Einleitung':  Der Eintrag 'OM:FrQFT:Einleitung:Fundierung:Ani-VakuumElapson' (GIF-Animation) heißt jetzt 'OM:FrQFT:Einleitung:Fundierung:LiveAni-VakuumElapson' (3D-Animation "Dark-Photon-3D").
  //                      +:  "$FrQFT_g_iframe_ary_PhotonFT":  Neue Einbindung der Animation "Light-Photon-3D" mit Bildunterschrift in der Begrifflichkeit "Fundamentalteilchen" (entsprechend "$FrQFT_g_figure_ary_PhotonFT").
  //                      +:  "$Glo_g_Site_ary", 'OM:FrQFT:Einleitung':  Neuer Eintrag 'OM:FrQFT:Einleitung:Fundierung:LiveAni-Photon' (3D-Animation) und 'LiveAni_init' im Eintrag '<init>'.

  //           20261104:  +:  "$SupNum_g_iframe_ary_sGeomKonstrukt3D_Primturm":  Neue Einbindung der Animation "Zwei-Konstruktionen-von-s-3D" im dritten Modus "?konstruktion=primturm" (Die Lücken der Primzahltürme: Halbieren bis 2^ω lässt 1/3 aus, Dritteln bis 3^ω lässt 1/5 aus, selbst beider Vereinigung lässt 1/6 aus, erst das Produkt 2^ω · 3^ω trifft sie). Druckbild "Zwei-Konstruktionen-von-s-3D-Primturm-print.png" (Schritt 3, "1/6 fehlt").

  //           20261101:  +:  "$SupNum_g_footnote_text_Infinitesimalzahl", "$SupNum_g_footnote_text_DiffernetialNichtInfinitesimal":  Primärliteratur ergänzt (Leibniz 1684, Cauchy 1885 Kapitel 2, Robinson 1966 bzw. Cauchy 1823), der Platzhalter "(Primärliteratur einfügen!)" entfällt. Neue Einträge "Leibniz:NovaMethodus:1684" und "Cauchy:ResumeDesLecons:1823" in der BibTeX-Datei und in "Literatur_de.php", mit "url" (Internet-Archive-Scans, Seiten aufgerufen und Titel geprüft am 01.11.2026; bei Cauchy direkter PDF-Link, 11 MB, Aufruf per HEAD-Anfrage geprüft).

  //           20261021:  >:  "$nSOSp_g_info_wolfgangHuss" (author_image_URL, author_image_alt, author_image_height):  Neues Autorenfoto "Wolfgang_Huss-2023.jpg" (Hochformat, 180x280 statt 180x192 px) in der Seitenleiste.
  //                          >:  "$NSOSP_g_figure_ary_WolfgangHuss":  Ebenfalls das neue Foto "Wolfgang_Huss-2023.jpg" (270x420 statt 270x288 px) für die Abbildung auf der Seite "New-Soul-Of-Science-Project".
  //                          >:  Autorenfoto-"img" (3 Stellen in den Seitenleisten-/Menü-Varianten):  "height" kam bisher aus "author_image_width" (Quadrat), jetzt aus "author_image_height" - sonst wäre das Hochformat gestaucht worden.

  //           20261021:  +:  "$SupNum_g_iframe_ary_FlaecheStreifen":  Neue Einbindung der Animation "Flaeche-Streifen-3D" (Fläche unter einer Parabel entsteht aus immer mehr, immer schmaleren Streifen)
  //                          als iframe im Kapitel "Die Integration" der Superial-Zahlen, analog zu "$SupNum_g_iframe_ary_SekanteTangente" im Kapitel zur Ableitung. Das Bild für den Druck fehlt noch.

  //           20261021:  +:  "FrQFT_f_HTML_EndDivsNavExtrFootContainerBody":  Der Lizenz-Link im Fuß ("© 1986–2026 … CC BY-ND 4.0") und der Versions-Link ("v9.46.1") haben jetzt ein Tooltip ("To_f_hint_attr_html"): Lizenz mit dem ausgeschriebenen Namen der Lizenz und Hinweis aufs Impressum, Version mit dem Hinweis, dass das Release auf GitHub in neuem Fenster geöffnet wird. Beide hatten bisher keinen Hinweis.

  //           20261019:  >:  "$SupNum_g_figure_ary_SchrittweiteSchrittanzahl":  Der vorherige Versuch (10px oben/unten gleichmäßig ergänzt) verschob auch Überschrift/Untertitel nach unten, obwohl deren Abstand zum oberen Rand bereits korrekt der Referenzseite "Zwei-Konstruktionen-von-s-3D.html" entsprach ("Deren innere Abstände stimmen"). Zu klein war stattdessen nur der Abstand zwischen Untertitel und Diagrammanfang. Jetzt: Überschrift (Basislinie 44px) und Untertitel (76,6px) wieder exakt auf die ursprünglichen, von der Referenzseite abgeleiteten Positionen zurückgesetzt, stattdessen nur das Diagramm selbst (Zahlenstrahl mit allem Drum und Dran) um 20px nach unten verschoben.
  //
  //           20261019:  >:  "$SupNum_g_figure_ary_SchrittweiteSchrittanzahl":  Etwas mehr Freiraum oben/unten gewünscht - Wolfgang wollte dafür weder den Inhalt verkleinert noch links/rechts mehr Rand (ein erster Versuch mit beidem war "zuviel"). Jetzt einfach alle y-Koordinaten der SVG um 10px nach unten verschoben und die Höhe um 20px (10px oben, 10px unten) vergrößert - Breite, Inhalt und alle Schriftgrößen unverändert gegenüber dem vorherigen Stand.
  //           20261019:  >:  "$SupNum_g_figure_ary_SchrittweiteSchrittanzahl":  Die Abbildungsmaße erneut korrigiert - zwei Fehlversuche zuvor: (1) Die SVG-Geometrie auf echte 600px-Anzeigebreite herunterskaliert, die Schriftgrößen der Achsenbeschriftung/"h"/"s Schritte" dabei aber unverändert bei 20 gelassen, wodurch diese relativ zur jetzt kleineren Geometrie zu groß wirkten ("jetzt hast du die groß gemacht"). (2) Versucht, Überschrift/Untertitel per Zeichen-Schätzung auf die 600px-Breite einzupassen (19px/12px) - Wolfgang verwies stattdessen auf die tatsächlichen Maße der Animationsseite "Zwei-Konstruktionen-von-s-3D.html" ("animation.css": "h1" 24px fett, "#headline"/"h2" 18px normal, "line-height: 1.4", "margin: 10px 0 5px 0" bzw. "0 0 10px 0", "#info" "padding: 10px" aus "main.css"). Jetzt: Abbildungsbreite auf die dort übliche 660px umgestellt (statt der hier willkürlich gewählten 600px), Überschrift/Untertitel auf die dortigen echten Pixelwerte (24px fett / 18px normal) samt daraus abgeleiteten Abständen (Basislinie Überschrift bei 44px, Untertitel bei 76,6px, Diagrammbeginn bei 94px) gesetzt, und die ursprüngliche Diagramm-Geometrie (Zahlenstrahl-Design, Schriftgröße 20 bei 900 Einheiten Breite) proportional auf 660px (Faktor 660/900) herunterskaliert, statt sie unverändert zu lassen - Überschrift und Diagramm behalten so beide ihr jeweils eigenes, stimmiges Größenverhältnis.
  //
  //           20261019:  +:  "$SupNum_g_figure_ary_SchrittweiteSchrittanzahl":  Neu - Zahlenstrahl-Diagramm, ursprünglich als statisches SVG für den Vortrag "Suche nach dem sinnvoll normierten Infinitesimal der Analysis" gezeichnet, jetzt auch als Abbildung auf der normalen Theorie-Seite eingebunden (Vorschlags-Abschnitt "Warum s^-1 die Standardnormierung ist"). Erst per Rastergrafik (PNG) gezeigt und in der Bildunterschrift aufs Original-SVG verlinkt (neues "figSVG_is" in "Tools.php") - auf Nachfrage ("warum ist im Rahmen immer noch ein PNG?") vereinfacht: Das SVG wird direkt inline angezeigt ("figFileType => 'svg'"), der Klick auf Bild/Bildunterschrift öffnet es per bereits bestehendem "figBigger_is" einfach standalone - "figSVG_is" damit wieder entfernt, ungenutzter Code. Der SVG selbst eine Überschrift samt Untertitel hinzugefügt, wie bei den Animationen üblich (fett/normal, Open Sans, schwarz - wie z. B. bei "Die Konstruktion von s"); "font-family" dafür einmal am "svg"-Wurzelelement gesetzt (vererbt sich auf alle "text"-Elemente), statt es nur an der neuen Überschrift zu setzen - vorher hatten Achsenbeschriftung/"h"/"s Schritte" dadurch sichtbar eine andere (Browser-Default-Serifen-)Schrift als die Überschrift. Für Überschrift+Untertitel sowie mehr Freiraum ringsum die viewBox vergrößert - Abbildungsmaße ("width"/"height") entsprechend auf das neue Seitenverhältnis angepasst.
  //
  //           20261018:  >:  WayBack-Machine-/archive.today-Links:  Zeigen jetzt ebenfalls das neue Tooltip ("To_f_hint_attr_html") statt eines reinen "title=" - rein fürs einheitliche Erscheinungsbild, dieselbe Umstellung wie bei den Einblenden/Ausblenden-Schaltern in Tools.php; Wolfgang merkte an, dass diese beiden Links als Letztes noch nach dem alten Muster aussahen.
  //           20261018:  *:  Meta-"description"/"keywords", Druckkopf-Bild-"alt", Autorenfoto-"alt" (3 Stellen):  Schrieben bisher dynamisch gerenderten Text (kann durch "\jump{...}{...}"/"\color{...}{...}" echtes HTML enthalten) ungeschützt in ein Attribut - dieselbe Fehlerklasse, die schon bei den Link-Hinweisen und Fußnoten gefunden und behoben wurde (siehe Tools.php, 20261018-Einträge), hier nur eben in "<meta content>"/"alt" statt "title". Jetzt per "htmlspecialchars( strip_tags( ...))" (Meta/Bild-"alt" sind reiner Text, kein Markup sinnvoll) bzw. "htmlspecialchars()" (Autorenfoto, bisher komplett ungeschützt) abgesichert.
  //           20260925:  +:  "$SupNum_g_footnote_text_Disjunkt":  Primärliteratur ergänzt.
  //           20260903:  +:  "$SupNum_g_footnote_text_RiemannschesIntegral":  Neu; Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_RiemannschenVermutung":  Zu "SupNum_g_footnote_text_RiemannscheVermutung" umbenannt.
  //           20260704:  +:  "$SupNum_g_footnote_text_FundamentalsatzDerAnalysis":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_FundamentalsatzDerAnalysisT1":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_MittelwertsatzDerIntegralrechnung":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_Nichtstandardanalysis":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_PfaffscheForm":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_Teleskopsumme":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_Paritaet":  Primärliteratur ergänzt.
  //           20260703:  +:  "$SupNum_g_footnote_text_GanzAbgeschlossenAlgZahlen":  Neu; Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_KomplexeZahl":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_Taylorreihe":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_Binomialkoeffizient":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_Exponentialfunktion":  Neu; Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_QuadratischePyramidalzahl":  Neu; Primärliteratur ergänzt.
  //                      +:  "$NSOSP_g_footnote_text_AbelscheGruppe":  Primärliteratur ergänzt.
  //                      +:  "$NSOSP_g_footnote_text_ArchimedischesAxiom":  Primärliteratur ergänzt.
  //                      +:  "$NSOSP_g_footnote_text_ArchimedischGeordneterKoerper":  Primärliteratur ergänzt.
  //                      +:  "$NSOSP_g_footnote_text_RingAlgebra":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_AlgebraischeKurve":  Neu; Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_ElliptischeKurve":  Neu; Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_GrosserFermatscherSatz":  Neu; Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_HyperreelleZahl":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_TranszendenteZahlUeberabzaehlbar":  Neu; Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_TraumDerSophomores":  Neu; Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_DifferentialMathematik":  Neu; Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_Differentialrechnung":  Neu; Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_Integralrechnung":  Neu; Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_OmegaAnzahlNat":  Neu; Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_Kreisteilungspolynom":  Primärliteratur ergänzt.
  //                      +:  "$NSOSP_g_footnote_text_Arithmetik":  Primärliteratur ergänzt.
  //                      +:  "$NSOSP_g_footnote_text_GeordneterKoerper":  Primärliteratur ergänzt.
  //                      +:  "$NSOSP_g_footnote_text_KoerperAlgebra":  Primärliteratur ergänzt.
  //                      +:  "$BiOrd_g_footnote_text_GaussscheSummenformel":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_AlgebraischerZahlkoerper":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_AlgebraischeZahlDichtheit":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_RationaleZahl":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_RiemannschenVermutung":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_TranszendenteZahlEigenschaften":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_AnalytischeZahlentheorie":  Neu; Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_Orthogonalitaet":  Neu; Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_GeometrieZahlen":  Neu; Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_Paritaet":  Neu.
  //                      +:  "$SupNum_g_footnote_text_EulerscheZahl":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_Kongruenz":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_LanglandsProgramm":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_Restklasse":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_GanzAbgeschlossen":  Neu; Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_GanzesElement":  Neu; Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_Primfaktorzerlegung":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_IntegralityAndValuationRings":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_Valuationsring":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_PadischeBewertung":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_PadischeZahl":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_DurchRadikaleDarAlgZ":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_GrenzwertFunktion":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_DedekindscherSchnitt":  Primärliteratur ergänzt.
  //           20260702:  +:  "$SupNum_g_footnote_text_TranszendenteZahl":  Primärliteratur ergänzt.
  //                      +:  "$BiOrd_g_footnote_text_EchteKlasse":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_Stellenwertsystem":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_Kontinuumshypothese":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_Kontinuumshypothese_Einfache":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_Gaussklammer":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_Primpolynom":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_LexikographischeOrdnung":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_CauchyProduktformel":  Primärliteratur ergänzt.
  //                      +:  "$SupNum_g_footnote_text_HahnSeries":  Primärliteratur ergänzt.
  //                      +:  "$BiOrd_g_footnote_text_ZermeloFraenkelMengenlehre":  Primärliteratur ergänzt.

  //v01.001:  20130515:  +:  History started.
  //          20130522:  +:  "$FrQFT_g_footnote_text_Kosmoi":  New.
  //          20130609:  +:  "$FrQFT_g_footnote_text_ARTLgFormel":  New.
  //          20130628:  +:  "$Glo_PathRel_back", "FrQFT_f_HTML_BeginHeaderBodyContainer", "FrQFT_f_HTML_EndDivsNavExtrFootContainerBody", "FrQFT_f_Div_Header", "FrQFT_f_Div_WrapperBegin", "FrQFT_f_Div_WrapperEnd":  New.
  //          20130713:  !:  "Science_v01_004.php"  -->  "Science_v01_005.php"
  //          20130714:  !:  "FrQFT_f_HTML_BeginHeaderBodyContainer", "$Glo_g_Site_ary":  Only the first parameter left in "FrQFT_f_HTML_BeginHeaderBodyContainer". The other data is now in "$Glo_g_Site_ary".
  //          20130801:  !:  "FrQFT_f_Div_WrapperBegin":  "text_titel_discr_h3" is now with style 'style="line-height: 1.4em;"'.
  //          20130808:  +:  "$FrQFT_g_footnote_text_Neutrinos":  Is new.
  //          20160925:  +:  "nSOSp_f_tableOfContents_descriptionString":  Is new.
  //                     +:  "nSOSp_f_tableOfContents_elementAry":  Is new.
  //          20181017:  +:  Several favicons implemented.
  //          20190225:  +:  "rel=canonical" in metadata is new.
  //          20210417:  !:  Defined a lot of constants to be compatible with PHP 7.2 and higher.
  
  
  
  //echo "Hello, world!";
  //phpinfo();
  
  // #: Mute Errors.
  // ini_set('display_errors', 'Off');
  // error_reporting(E_ALL & ~E_WARNING);
  // error_reporting(E_ERROR | E_WARNING | E_PARSE);
  // error_reporting(E_ERROR);

  
  
  
  include $Glo_PathRel_back.'../share/php/Science.php';
  
  $nSOSp_g_addOn_Text_replace_ary = array(
    // #: hyphenations with "&shy;":
    //      – is necessary if a word is followed by a footnote as examples: "Quan­ten­feld­the­o­rie19" or "Re­la­ti­vi­täts­the­o­rie20"
    array( 'Paarungssumme', 'Paar&shy;ungs&shy;summe'),
    array( '-Quantenfeldtheorie-', 'Quan&shy;ten&shy;feld&shy;the&shy;o&shy;rie'),
    array( '-Relativitätstheorie-', 'Re&shy;la&shy;ti&shy;vi&shy;täts&shy;the&shy;o&shy;rie'),
  );

  // #: "$nSOSp_g_addOn_Text_replace_ary" must be merge to the beginning of "$To_g_Text_replace_ary", because it includes "ä" which must be replaced later in the order.
  $To_g_Text_replace_ary = array_merge( $nSOSp_g_addOn_Text_replace_ary, $To_g_Text_replace_ary);

  // #: "$nSOSp_g_addOn_Text_replace_ary" must be merge to the beginning of "$Sc_g_Text_replace_ary", because it includes "ä" which must be replaced later in the order.
  $Sc_g_Text_replace_ary = array_merge( $nSOSp_g_addOn_Text_replace_ary, $Sc_g_Text_replace_ary);


  
  $nSOSp_g_info_wolfgangHuss = array(
    author_adress => 'Wolfgang Huß \\\\'."\n".
                   'und Media Line Digital e.K. \\\\'."\n".
                   'Steinburger Straße 38 \\\\'."\n".
                   '22527 Hamburg, Germany, EU',
    author_contact => 'E-Mail: <span class="mailto" title="wh at nsosp.org">wh at nsosp.org</span> \\\\'."\n".
                   'Telefon: +49. 40. 38 03 77 37 \\\\'."\n".
                   'Mobil: +49. 173. 622 60 91',
    author_name => 'Wolfgang Huß',
    author_image_URL => 'Wolfgang_Huss-2023.jpg',
    author_image_alt => 'Wolfgang Huß ©2023 by Wolfgang Huß',
    author_image_width => '180px',
    author_image_height => '280px',
  );
                           
  include $Glo_PathRel_back.'../de/Biordinalzahlen/BiOrd-Data.php';
  include $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/FrQFT-Data.php';
  include $Glo_PathRel_back.'../de/Naturphilosophie-der-Zeit/NPT-Data.php';
  include $Glo_PathRel_back.'../de/Naturphilosophie-Yoga/NPYo-Data.php';
  include $Glo_PathRel_back.'../de/New-Soul-Of-Science-Academy/NSOSA-Data.php';
  include $Glo_PathRel_back.'../de/Operialtheorie/OT-Data.php';
  include $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/SpaLeb-Data.php';
  include $Glo_PathRel_back.'../de/Superial-Zahlen/SupNum-Data.php';
  include $Glo_PathRel_back.'../de/Zahlensemantik/ZS-Data.php';
  
  
  $Glo_g_TextAlign = 'block';
  $Glo_g_Intent = '32px';
  $Glo_g_FigAlign = 'center';
  
  
  
  $FrQFT_g_text_HinwKosBeob                    = '\italic{Die nachfolgenden Erklärungen werden aus Sicht eines \jump{*KosmBeob-Herlei}{kosmischen Beobachters} beschrieben.}';
  $FrQFT_g_text_Ereignishori                   = '\color{*Entwick}{Es handelt sich im Fall der Quanten-Fluss-Theorie nicht wirklich um einen Ereignishorizont im Sinne der Allgemeinen Relativitätstheorie. Wie genau sich die Dinge dort Verhalten, wo sich die Elapsonen stauen, ist zu untersuchen. Klar scheint, dass in dieser Theorie von außen betrachtet kein Elementarteilchen unzerstört durch den Übergangshorizont gehen kann. Dann ist dies auch aus Sicht des Elementarteilchens nicht möglich. \color{*Bearb}{(Literatur: Artikel GEO 10/2014, "Wie schwarz ist Schwarz?", S. 130–144.) (Thema auf die Diskussionsseite aufnehmen.)}}';
  $FrQFT_g_text_PoundRebkaSnider_Steigung      = '\color{*Entwick}{Dies ist mit Sicherheit richtig. Ich meine ich hatte dies vor Jahren irgendwo gelesen und daher übernommen. Leider konnte ich es bisher nicht wieder finden oder ersehen, woher ich es abgeleitet hatte. Dies ist also heraus zu finden. \color{*Bearb}{Alternativ zeigen, dass die Steigung der Formel \lm{ \frac{ g \cdot h }{ c^{2} } } aus dem Pound-Rebka-Snider-Experiment entsprechend passt. Beziehungsweise \lm{ \frac{ \Delta \nu }{ \nu_{0} } = - \frac{ \Delta \phi_{g} }{ c^{2} } } , vgl. \cite{Pound:PoundSniderExper1965}, S. B 788.}}';
  $FrQFT_g_text_SymmetrieBruchFarbpol          = 'Der kreisrunde Vakuum-Elapsonen-String ist der symmetrischste denkbare Wirkungsquanten-String.'."\n".
                                                   'Durch einen Symmetriebruch, ausgelöst durch ihre Wechselwirkung innerhalb des Strings, sind die sich eigentlich gradlinig bewegenden Wirkungsquanten auf eine Helixspiralbahn ausgelenkt.'."\n".
                                                   'Sie laufen nun auf dem tiefsten Ring des Sombrero-Potentials eines Felds, dass dem Higgs-Feld sehr ähnelt.'."\n".
                                                   'Jedes Wirkungsquant erhält so einen Spin und eine Farbpolarisation, die von der Richtung und dem Abstand seiner Auslenkung abhängt.'."\n".
                                                   'Weil die Auslenkungen aller Wirkungsquanten des Strings sich in jeder Richtung ausgleichen, trägt der String nach außen hin die neutrale Farbladung weiß.'."\n".
                                                   '\const{FrQFT_g_text_WQSWQMenge}';
  $FrQFT_g_text_VakuumElapson                  = 'Ein Wirkungsquanten-String eines unpolarisierten Photons.'."\n".
                                                   'Die Wirkungsquanten sind als rote Kugeln mit ihren abgestrahlten Impulskegeln dargestellt.'."\n".
                                                   'Ihre Impulskegel verbinden die Wirkungsquanten zu einem geschlossenen String, der so durch einen strukturellen Regelprozess stabilisiert ist.';
  $FrQFT_g_text_WQSWQMenge                     = 'In der Realität sind extrem viele, sehr kleine Wirkungsquanten im String, die sehr nahe beieinander liegen.';

  $NPYo_g_text_LebenDesHorusHermesstab_Orig    = 'Abbild des Lebens, das sehr ähnlich in altägyptischen Darstellungen zu finden ist. Hier mit Hermesstab, im näherem Bezug zum Achtsamkeitsprozess mit zwei Schlangen, wie auch im alten Ägypten. Die beiden Schlangen stellen hier das Gefühl und die Handlung, das (Wahr-)Nehmen/Empfangen und das Geben/Senden des Achtsamkeitsprozesses dar. \color{*Light}{\small{Lizenz: \jumpname{OM:nSOSp:Impressum:CopyrightLizenz:EyeOfHorus}}}';
  $NPYo_g_text_LebenDesHorusHermesstab_Phoenix = 'Abbild des Lebens, das sehr ähnlich in altägyptischen Darstellungen zu finden ist. Es entsteht unten im Ei der Metamorphose, dem aschefarbenen Dreiviertel-Mond, und entwickelt sich über den Aufstieg der Kundalini-Schlangen aus der Wurzel, dem mütterlichen Schoß, ins Licht der väterlichen Sonne, der Klugheit oder Weisheit, wo es verbrennt und wieder zur Asche wird. So gesehen stellt dieses Bild erstaunlich authentisch den Kreislauf des ›Phönix aus der Asche‹ dar. \color{*Light}{\small{Lizenz: \jumpname{OM:nSOSp:Impressum:CopyrightLizenz:EyeOfHorus}}}';

  
  // const text = 'text';
  const Shape = 'Shape';
  const addtext = 'addtext';

  $OM_g_text_MedHaftungsausschluss =
                  array( 'text', array( text => array(
                    // # Übernommen von Alexis Rada Ling, URL: https://www.soul-frequencing.com/impressum-1
                    'Mediziner, Heilpraktiker und psychologische Therapeuten sind für die Behandlungen von Krankheiten ausgebildet.'."\n".
                    'Ich gehöre nicht zu diesen Personengruppen.'."\n".
                    'Ich helfe lediglich Krankheiten vorzubeugen, unter Umständen Heilungsprozesse zu beschleunigen und insgesamt ihre Lebenssituation zu verbessern.'."\n",
                      'Ich stelle ausdrücklich fest, dass ich keine Krankheitsdiagnosen erstelle, keine Behandlungen durchführe und keine Heilversprechen in Bezug auf'."\n".
                    'irgendwelche körperlichen oder psychischen Leiden gebe.'."\n",
                      'Bei jedem Leiden rate ich, einen Arzt oder Heilpraktiker aufzusuchen.'."\n".
                    'Im Einzelfall bestehe ich drauf,'."\n".
                    'wenn ich über Leiden und Krankheiten spreche, so tue ich dies als medizinischer Laie in einem lebenspraktischen Beratungsgespräch.'."\n".
                    'Meine Methoden und Fachmethoden sind grundsätzlich Hilfen zur Selbsthilfe in Eigenverantwortung.'."\n".
                    'Eine Haftung ist im Rahmen der Gesetzgebung grundsätzlich ausgeschlossen.'."\n")));
  
  
  $FrQFT_g_text_QuantengravRechnungOhneNaeh    =
                  array( 'text', array( text => array(
                    'Ohne \jump{OM:FrQFT:Quantengravitation:Lichtverlangsamung:NaeherungGrosseAbstaend}{Näherung für große Abstände},'."\n".
                    'also bei einigen Vielfachen des Elementarteilchen-Radius, ergibt sich folgende Rechnung.'."\n".
                    'Es bleibt die Simplifizierung des Leptonen-Strings und Vakuums:'."\n")));

  $FrQFT_g_zitat_BuckminsterFuller_StartingPoint =
                  array( 'text', array( Shape  => 'quote', text => array(
                        'The vector equilibrium is the zero starting point for happenings or nonhappenings: it is the empty theater and empty circus and empty Universe ready to accommodate any act and any audience.'."\n"),
                        addtext => '~Richard Buckminster Fuller\footnote{Buckminster Fuller, Richard, \jump[http://www.rwgrayprojects.com/SynergeticsDictionary/SD.html]{}{SYNERGETICS} (2nd. Ed.) at Sec. 503.03; 11 Dec\'75. \\\\ Internet: \\\\ Cosmometry, Vector Equilibrium & Isotropic Vector Matrix. URL: \url{https://cosmometry.net/vector-equilibrium-&-isotropic-vector-matrix}.}'));
  $FrQFT_g_zitat_BuckminsterFuller_StartingPoint_TranslatedTo_German =
                  array( 'text', array( Shape  => 'quote', text => array(
                        'Das vektorielle Gleichgewicht ist der Nullpunkt für Ereignisse oder Nicht-Ereignisse: Es ist das leere Theater, der leere Zirkus und das leere Universum, das bereit ist, jede Handlung und jedes Publikum aufzunehmen.'."\n"),
                        addtext => '~Richard Buckminster Fuller\footnote{Buckminster Fuller, Richard, \jump[http://www.rwgrayprojects.com/SynergeticsDictionary/SD.html]{}{SYNERGETICS} (2nd. Ed.) at Sec. 503.03; 11 Dec\'75. \\\\ Internet: \\\\ Cosmometry, Vector Equilibrium & Isotropic Vector Matrix. URL: \url{https://cosmometry.net/vector-equilibrium-&-isotropic-vector-matrix}.} \small{\italic{Übersetzt ins Deutsche mit \jump[https://www.deepl.com/translator]{}{DeepL Übersetzer}}}'));
  
  
  $NPYo_g_angebot_IchGebeDirNaPhilYoga =
                  array( 'text', array( Shape => 'italic', text => array(
                    'Ich gebe dir \jump{OM:NPYo:Angebote-Veranstaltungen:NaPhilYogaCoaching}{NaPhil-Yoga Coaching} \\\\'."\n".
                    'kombiniert mit Intensive Yoga Unterricht (Power Yoga). \\\\'."\n".
                    '\small{\color{*TitleAdd}{Spende was du kannst oder bringe gerne selbstgemachtes Essen mit. \\\\'."\n".
                    'Bist du daran interessiert? Dann \jump{OM:nSOSp:Impressum}{melde dich} bei mir.}}'."\n")));
  
  
  $SpaLeb_g_zitat_WolfBuentig_Normopathie =
                    array( 'text', array( Shape  => 'quote', text => array(
                        'Ich nenne das Normopathie.'."\n".
                        'Das Leben nach den Normen, unter Vernachlässigung des Wissens, worum es bei mir jetzt geht.'."\n".
                        'Das kommt …, das kommt von dieser Anpassung.'."\n",
                          'Die Normale Depression kann man … kann man messen in Grad Celsius.'."\n".
                        'Die Unterdrückung der eigenen Gefühle und Emotion, und schließlich der eigenen Impulse, geschieht durch Drosselung der Atmung.'."\n".
                        'Keine Atmung, wenig Sauerstoff, wenig Feuer, wenig Lust.'."\n".
                        'Als wir ZIST aufbauten galten 18°C als eine angenehme Wohnzimmertemperatur.'."\n".
                        'Heute sind wir bei 23.'."\n".
                        'Das heißt, wir verbrauchen alle Energie, im uns Zusammenreißen, halten, irgendwie halten, uns hoch halten und so weiter, statt im Lustvollen Leben.'."\n"),
                        addtext => '\footnote{\cite{KenFM:ImGespraechMitWolfBuentig:2017}, \quote{Ich nenne das Normopathie. Das Leben nach den Normen, unter Vernachlässigung des Wissens, worum es bei mir jetzt geht. …}, ab Sek. 1:12:20. \\\\ Die ZIST gemeinnützige GmbH (Zentrum für Individual- und Sozialtherapie) finden sie unter: \url{https://www.zist.de}.}'));
  
  $SpaLeb_g_zitat_Fliessbach_ART1998_BestaetigMachprinzip =
                    array( 'text', array( Shape  => 'quote', text => array(
                        'Zusammenfassend stellen wir [im Hinblick auf die Allgemeine Relativitätstheorie] fest:'."\n",
                          'Ein Inertialsystem [– auch ausgezeichnetes Bezugssystem genannt –] ist durch ein Bezugssystem gegeben, von dem aus die Massenverteilung des'."\n".
                        'Universums [– in der Quanten-Fluss-Theorie: des Kosmos –] im Großen und im Mittel isotrop ist[, also in jede Richtung gleich].'."\n".
                        'Entscheidende Voraussetzung ist dabei die Isotropie; dies schließt insbesondere relativ zum Fixsternhimmel rotierende Bezugssysteme aus.'."\n",
                          'Unter Machprinzip wird verstanden, daß die Massen im Universum die Inertialsysteme festlegen.'."\n".
                        'Die jetzt gefundene Aussage kann als Bestätigung des Machprinzips betrachtet werden.'."\n"),
                        addtext => '\footnote{\cite{Fliessbach:ART1998}, Teil IX Dynamische Sternmodelle, Kap. 44 Isotrope zeitabhängige Metrik und Birkhoff-Theorem, Machsches Prinzip, S. 253-254, hier S. 254.}'));

  
  $NSOSP_g_footnote_text_AbelscheGruppe         = 'Vgl. \cite{Abel:UnmoeglichkeitAlgebraischerGleichungen:1826} (Wurzeln einer Gleichung bilden eine kommutative Gruppe — Ursprung des Begriffs »abelsche Gruppe«). \\\\ Internet: \\\\ Vgl. \cite{wiki:AbelscheGruppe:2022}.';
  $NSOSP_g_footnote_text_ArchimedischesAxiom    = 'Vgl. \cite{Lorenz:EuklidsElemente:1781}, Buch Ⅴ, Def. 4 (zu je zwei Größen existiert ein Vielfaches der kleineren, das die größere übertrifft). \\\\ Internet: \\\\ Vgl. \cite{wiki:ArchimedischesAxiom:2023}.';
  $NSOSP_g_footnote_text_ArchimedischGeordneterKoerper = 'Vgl. \cite{Artin:AlgebraischeKonstruktionReellerKoerper:1927} (formal reeller Körper mit archimedischer Ordnung). \\\\ Vgl. \cite{Lorenz:EuklidsElemente:1781}, Buch Ⅴ, Def. 4 (archimedisches Axiom). \\\\ Internet: \\\\ Vgl. \cite{wiki:GeordneterKoerper:2022}, Strukturaussagen. \\\\ Vgl. \cite{wiki:ArchimedischesAxiom:2023}.';
  $NSOSP_g_footnote_text_Arithmetik             = 'Vgl. \cite{Lorenz:EuklidsElemente:1781}, Buch Ⅶ–Ⅸ (Arithmetik). \\\\ Internet: \\\\ Vgl. \cite{wiki:Arithmetik:2015}.';
  $NSOSP_g_footnote_text_GeordneterKoerper      = 'Vgl. \cite{Artin:AlgebraischeKonstruktionReellerKoerper:1927}. \\\\ Internet: \\\\ Vgl. \cite{wiki:GeordneterKoerper:2022}.';
  $NSOSP_g_footnote_text_NullIstTeilVonPositiv  = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:GeordneterKoerper:2022}, Definition.';
  $NSOSP_g_footnote_text_KoerperAlgebra         = 'Vgl. \cite{Steinitz:AlgebraischeTheorieDerKoerper:1910}. \\\\ Internet: \\\\ Vgl. \cite{wiki:KoerperAlgebra:2023}.';
  $NSOSP_g_footnote_text_PeanoAxiome            = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:PeanoAxiome:2021}, Axiome, Ursprüngliche Formalisierung.';
  $NSOSP_g_footnote_text_RingAlgebra            = 'Vgl. \cite{LejeuneDirichlet:VorlesungenUeberZahlentheorie:1894}, Supplement Ⅺ (Über die Theorie der ganzen algebraischen Zahlen) — enthält den Zahlring-Begriff als Grundlage des algebraischen Rings. \\\\ Internet: \\\\ Vgl. \cite{wiki:Ring-Algebra:2023}.';

  $BiOrd_g_footnote_text_EchteKlasse            = 'Vgl. \cite{Neumann:EineAxiomatisierungDerMengenlehre:1925}. \\\\ Internet: \\\\ Vgl. \cite{wiki:KlasseMengenlehre:2024}, Echte Klassen.';
  $BiOrd_g_footnote_text_GaussscheSummenformel  = 'Vgl. \cite{Gauss:UntersuchungenUeberHoehereArithmetik:1889}. \\\\ Internet: \\\\ Vgl. \cite{wiki:GaussscheSummenformel:2023}.';
  $BiOrd_g_footnote_text_Ordinalzahl            = 'Vgl. \cite{Cantor:BeitraegeZurBegruendungDerTransfinitenMengenlehre:1895}, § 7. Geordnete Mengen und ihre Ordnungstypen. \\\\ Internet: \\\\ Vgl. \cite{wiki:Ordinalzahl:2021}.';
  $BiOrd_g_footnote_text_OrdinalzahlEchteKlasse = 'Alle Ordinalzahlen als Ganzes ist eine echte Klasse und keine(!) Menge: \\\\ \const{BiOrd_g_footnote_text_Ordinalzahl}';
  $BiOrd_g_footnote_text_OrdinalzahlLimeszahlen = 'Vgl. \cite{Cantor:BeitraegeZurBegruendungDerTransfinitenMengenlehre:1895}, § 7. Geordnete Mengen und ihre Ordnungstypen. \\\\ Internet: \\\\ Vgl. \cite{wiki:Ordinalzahl:2021}, Motivation und Definition, Limes- und Nachfolgerzahlen.';
  $BiOrd_g_footnote_text_VollstaendigeInduktion = 'Vgl. \cite{Dedekind:WasSindUndWasSollenDieZahlen:1888}, § 6. Der Satz der vollständigen Induktion, Satz 80, S. 25–27. \\\\ Internet: \\\\ Vgl. \cite{wiki:VollstaendigeInduktion:2024}, Das Axiom der vollständigen Induktion. \\\\ Vgl. \cite{wiki:Unendlichkeitsaxiom:2021}, Formulierung; Bedeutung für die Mathematik, Natürliche Zahlen.';
  $BiOrd_g_footnote_text_ZermeloFraenkelMengenlehre = 'Vgl. \cite{Zermelo:UntersuchungenUeberDieGrundlagenDerMengenlehre:1908}, §1 Grundlegende Definitionen und Axiome, S. 263–267. \\\\ Internet: \\\\ Vgl. \cite{wiki:ZermeloFraenkelMengenlehre:2026}.';

  $FrQFT_g_footnote_text_ActioUndReactio        = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:ActioUndReactio:2018}.';
  $FrQFT_g_footnote_text_AequivalPrinzTraeSchMasse = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Vgl. \cite{Giulini:GravitationEquivalencePrincipleAndQuantumMechanics2013}, S. 2-6. \\\\ Vgl. \cite{Harrison:Kosmologie:1983}, Kap. 8 Allgemeine Relativitätstheorie, S. 253-290, hier S. 253-260. \\\\ Vgl. \cite{Born:RTEinsteins1969}, Kap. VII. Die allgemeine Relativitätstheorie Einsteins, S. 266-324, hier S. 269-273. \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Giulini:EinsteinImQuantentest2013}, S. 58-61. \\\\ Internet: \\\\ Vgl. \cite{wiki:Aequivalenzprinzip2014}.';
  $FrQFT_g_footnote_text_AequivalMasseEnergie   = 'Vgl. \cite{Einstein:IstDieTraegheitSeinEnergieInhalt1905}. \\\\ Internet: \\\\ Vgl. \cite{wiki:AequivalenzVonMasseUndEnergie2013}.';
  $FrQFT_g_footnote_text_Annihilation           = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:Annihilation:2015}.';
  $FrQFT_g_footnote_text_AntimaterieProblem     = '\color{*Bearb}{(Mehr Verweise!)} \\\\ Vgl. \cite{Falkowski:HiggsOnTheMoon:2017}.';
  $FrQFT_g_footnote_text_ART                    = 'Vgl. \cite{Fliessbach:ART1998}. \\\\ Vgl. \cite{Harrison:Kosmologie:1983}, Kap. 8 Allgemeine Relativitätstheorie, S. 253-290. \\\\ Vgl. \cite{Born:RTEinsteins1969}, Kap. VII. Die allgemeine Relativitätstheorie Einsteins, S. 266-324. \\\\ Vgl. \cite{Einstein:GrundlagenART1916}. \\\\ Internet: \\\\ Vgl. \cite{wiki:ART2013}.';
  $FrQFT_g_footnote_text_ARTLgFormel            = 'Vgl. \cite{Giese:TheOrigOfGravity2011}, Kap. 2 Bending of a Beam of Light Passing a Massive Object, S. 1-4, hier Formel 2.1, S. 1. \\\\ Diese Formel kann man aus der Veränderung der Detektorwellenlänge der Schwarzschild-Lösung herleiten: \\\\ Vgl. \cite{Harrison:Kosmologie:1983}, Kap. 9 Schwarze Löcher, S. 291-323, hier S. 295, ergänzendes S. 297, 320. \hidden{, siehe Kapitel \hidden{Sec: Berechnung der Lichtgeschwindigkeit im dreidimensionalen Raum des Gravitationsfelds der Schwarzschild-Lösung}. Achtung: Die Formel 11.8 ist verkehrt, denn die Radien gehören vertauscht! Siehe Kap. 11 Rotverschiebungen. S. 362-389, hier S. 369, Formel 11.8.} \\\\ Internet: \\\\ Vgl. \cite{wiki:GravitationalRedshift:2015}, Definition.';
  $FrQFT_g_footnote_text_ARTPruef               = 'Vgl. \cite{Greene:ElegUniv2000}, Kap. 3 Von Krümmungen und Kräuselwellen, 72-107, hier S. 106. \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Boerner:DunkEnergie2008}, Alternative Gravitationstheorien, S. 43. \\\\ Vgl. \cite{Bergia:Einstein2005}, Kap. Einsteins Erbe, S. 94-103. \\\\ Vgl. \cite{Smolin:QuantRaum2004}, S. 56.';
  $FrQFT_g_footnote_text_ARTUnvollstaendig      = 'Vgl. \cite{Eichhorn:DieZaehmungDesUnendlichen:2019}, S. 14. \\\\ Vgl. \cite{Smolin:ZukunftPhysik2009}, Kap. 1 Die fünf großen Probleme der theoretischen Physik, S. 31-48, hier S. 33.';
  $FrQFT_g_footnote_text_ARTVarZeit             = 'Vgl. \cite{Kiefer:DoesTimeExistInQuantumGravity2009}, S. 2.\hidden{Er hat dazu auch ein Buch: C. Kiefer, Quantum Gravity, second edition (Oxford University Press, Oxford, 2007).} \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Kiefer:WegZurQG2012}, S. 37.';
  $FrQFT_g_footnote_text_Aeskulapstab           = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:Aeskulapstab:2019}.';
  $FrQFT_g_footnote_text_BasTModDeBroglieFreq   = 'Vgl. \cite{Giese:TheStructureOfMatter:2004}, 1 Introduction, S. 1.';
  $FrQFT_g_footnote_text_BasisteilchenMGravityLKFormel = 'Vgl. \cite{Giese:TheOrigOfGravity2011}, Appendix C Variation in the Speed of Light, Speed Reduction in Detail, S. 20-22, hier Formel C.8, S. 22. Die erste Variable rechts neben dem Gleichheitszeichen \lm{ w_{0} } ist dort mit \lm{ r } benannt. Diese Benennung ist fehlerhaft, weil es eine weitere Variable \lm{ r } unter dem Bruch gibt, die von der ersten unabhängig ist. Beide müssen also unterschieden werden, weil die erste neben dem Gleichheitszeichen eine generelle geometrische Ausdehnung von Strukturen meint, während die zweite den Abstand vom Zentrum einer Zentralmasse bedeutet. Folgerichtig habe ich dann die Variable \lm{ r_{red} } bei Giese in \lm{ d_{red} } umbenannt, weil diese die Reduktion der Ausdehnung einer generellen Struktur meint. Die Konstante \lm{ c } habe ich wegen der Eindeutigkeit in \lm{ c_{0} } umbenannt.';
  $FrQFT_g_footnote_text_BasisteilchenMGravityLKMechanis = 'Vgl. \cite{Giese:TheOrigOfGravity2011}, Appendix C Variation in the Speed of Light, Speed Reduction in Detail, S. 20-22, hier in der Entwicklung der Formel C.8, S. 22.';
  $FrQFT_g_footnote_text_BasisteilchenMGravity  = 'Vgl. \cite{Giese:TheOrigOfGravity2011}, 3 Relationship between Gravity and the Basic Particle Model, S. 4-6, hier S. 5-6.';
  $FrQFT_g_footnote_text_BulletCluster          = 'Vgl. \cite{Angus:CanMONDTakeABullet2006}. \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Milgrom:BulletClusterOOJJ}. \\\\ Internet: \\\\ Vgl. \cite{wiki:BulletCluster2013}.\hidden{ \\\\ \color{*Bearb}{Vgl. YouTube, Dunkle Materie - Stand 2015 | Josef M. Gaßner.}}';
  $FrQFT_g_footnote_text_ComptonFrequenz        = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Vgl. \cite{Harrison:Kosmologie:1983}, Kap. 17 Die kosmischen Zahlen, S. 516-542, hier S. 518-523. \\\\ Internet: \\\\ Vgl. \cite{wiki:Compton-Effekt:2015}, Compton-Wellenlänge. Die Compton-Frequenz lässt sich aus der Compton-Wellenlänge berechnen.';
  $FrQFT_g_footnote_text_ComptonFrequenzGravi   = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Vgl. \cite{Giulini:GravitationEquivalencePrincipleAndQuantumMechanics2013}, S. 12-14. \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Giulini:EinsteinImQuantentest2013}, 63-64.\hidden{ \\\\ Internet: \\\\ \color{*Bearb}{X}}';
  $FrQFT_g_footnote_text_Confinement            = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Ent:DerKlebstoffDerWelt:2015}, S. 60, 61. \\\\ Internet: \\\\ Vgl. \cite{wiki:Confinement2013}. \\\\ Vgl. \cite{Alkofer:QuarkConfinementOnline2006}, S. 1.';
  $FrQFT_g_footnote_text_DeBroglieBohmTheorie   = '\color{*Bearb}{(Weitere Primärliteratur einfügen!)} \\\\ Vgl. \cite{Schaal:InwieweitIstEineRelativistischeFormulierungDerBohmschenMechanikMoeglich:2014}. \\\\ Populärwissenschaftliche Literatur: \\\\ Vgl. \cite{Ananthaswamy:KeinAuswegAusDerUnwirklichkeit:2018}, S. 17, 19. \\\\ Internet: \\\\ Vgl. \cite{wiki:De-Broglie-Bohm-Theorie:2018}.';
  $FrQFT_g_footnote_text_DeBroglieBohmTheorieKonsQM  = '\color{*Bearb}{(Weitere Primärliteratur einfügen!)} \\\\ Vgl. \cite{Schaal:InwieweitIstEineRelativistischeFormulierungDerBohmschenMechanikMoeglich:2014}, Kap. 2. Grundkonzepte der Bohmschen Mechanik, 2.1. Realitätsbezug, S. 2-5, hier S. 5. \\\\ Populärwissenschaftliche Literatur: \\\\ Vgl. \cite{Ananthaswamy:KeinAuswegAusDerUnwirklichkeit:2018}, S. 17, 19. \\\\ Internet: \\\\ Vgl. \cite{wiki:De-Broglie-Bohm-Theorie:2018}.';
  $FrQFT_g_footnote_text_DeBroglieFrequenzWellen = '\color{*Bearb}{(Weitere Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:Materiewelle:2020}.';
  $FrQFT_g_footnote_text_DoppelSpaltExp         = 'Vgl. \cite{Feynman:Quantenmechanik2009}, Kap. 1 Quantenverhalten, S. 3-15. \\\\ Internet: \\\\ Vgl. \cite{wiki:Doppelspaltexp2013}.';
  $FrQFT_g_footnote_text_Dualismus              = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:Dualismus:2015}.';
  $FrQFT_g_footnote_text_DunkleEnergie          = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Sekundärliteratur \\\\ Vgl. \cite{Frieman:DasDunkelsteGeheimnis:2016}.';
  $FrQFT_g_footnote_text_DunkleMat              = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Vgl. \cite{Lesch:Kosmologie2006}, Kap. II. Dunkle Materie, Was ist Dunkle Materie? S. 42-43. \\\\ Sekundärliteratur \\\\ Vgl. \cite{Kroupa:SMKPruefstand2010}, S. 22-23. \\\\ Vgl. \cite{Milgrom:DunkMat2002}, S. 34-36. \\\\ Internet: \\\\ Vgl. \cite{Eidemueller:WieWirftManLichtAufDunkleMaterie:2016}. \\\\ Vgl. \cite{Eidemueller:DieTuerInsDunkleUniversum:2016}. \\\\ Vgl. \cite{wiki:DunkleMaterie2013}.';
  $FrQFT_g_footnote_text_DunkleMatPhaeno        = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Vgl. \cite{Lesch:Kosmologie2006}, Kap. II. Dunkle Materie, Verborgene Materie, S. 23-30. \\\\ Sekundärliteratur \\\\ Vgl. \cite{Gast:WIMP2013}, S. 50. \\\\ Vgl. \cite{Kroupa:SMKPruefstand2010}, S. 22. \\\\ Vgl. \cite{Milgrom:DunkMat2002}, S. 34-36. \\\\ Internet: \\\\ Vgl. \cite{Eidemueller:WieWirftManLichtAufDunkleMaterie:2016}. \\\\ Vgl. \cite{wiki:DunkleMaterie2013}, Indizien für die Existenz Dunkler Materie.';
  $FrQFT_g_footnote_text_DunkleMatUnklar        = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Vgl. \cite{Lesch:Kosmologie2006}, Kap. II. Dunkle Materie, S. 15-90. \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Moskowitz:DunkleMaterieWirdExotischer2014} \\\\ Vgl. \cite{Kroupa:SMKPruefstand2010}, S. 22. \\\\ Vgl. \cite{Wolschin:DunklesOrakel2009}. \\\\ Vgl. \cite{Boerner:DunkEnergie2008}, S. 43. \\\\ Vgl. \cite{Musser:ZielRaumzeit2007}. \\\\ Vgl. \cite{Poessel:KosImCom2005}. \\\\ Vgl. \cite{Lublinski:JagtDunkMat2004}. \\\\ Vgl. \cite{Atwood:FenstUniv2004}, S. 36. \\\\ Vgl. \cite{Milgrom:DunkMat2002}. \\\\ Internet: \\\\ Vgl. \cite{Eidemueller:WieWirftManLichtAufDunkleMaterie:2016}.';
  $FrQFT_g_footnote_text_EinsteinAequiMasEner   = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:AequivalenzVonMasseUndEnergie:2018}.';
  $FrQFT_g_footnote_text_EinsteinGleichLichtq   = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Vgl. \cite{Born:RTEinsteins1969}, Kap. VI. Das spezielle Einsteinsche Relativitätsprinzip, 194-266, hier S. 251. \\\\ Internet: \\\\ Vgl. \cite{wiki:PlanckschesWirkungsquantum2013}, Historisches zur Entdeckung und Rezeption, h und die Lichtquanten.';
  $FrQFT_g_footnote_text_EinsteinSynchron       = 'Vgl. \cite{Weiss:AltToSpeedOfLight2006}, III. Synchronization of Clocks, S. 5-10. \\\\ Internet: \\\\ Vgl. \cite{wiki:Einstein-Synchronisation:2017}.';
  $FrQFT_g_footnote_text_Emergenz               = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:Emergenz2015}.';
  $FrQFT_g_footnote_text_EnergErhal             = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:Energieerhaltungssatz2014}.';
  $FrQFT_g_footnote_text_EreignHori             = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Vgl. \cite{Harrison:Kosmologie:1983}, Kap. 9 Schwarze Löcher, S. 291-323, hier S. 301-322. \\\\ Internet: \\\\ Vgl. \cite{wiki:Ereignishorizont2013}.';
  $FrQFT_g_footnote_text_EreignHoriFeuerwand    = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Polchinski:FeuerwandAmHorizont:2015}.';
  $FrQFT_g_footnote_text_FraktalLoestUnendlichk = 'Vgl. \cite{Eichhorn:DieZaehmungDesUnendlichen:2019}, S. 19.';
  $FrQFT_g_footnote_text_GesetzeDerFormMarkedSpaceUnmarkedSpace = '\color{*Bearb}{(Primärliteratur einfügen!!!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:GesetzeDerForm:2018}, Unmarked Space. \\\\ Gute Veranschaulichung, obwohl eigentlich nicht zitierfähig: \\\\ Vgl. \cite{UnbekannterAuthorFHVorarlberg:GesetzeDerFormWasIstEinSystem:2018}.';
  $FrQFT_g_footnote_text_Gleichzeitigkeit       = 'Vgl. \cite{Weiss:AltToSpeedOfLight2006}, IV. Medium transformation, A. Properties of medium transformation, 3. Simultaneity, S. 12. \\\\ Vgl. \cite{Selleri:EinsteinLorentz1998}, Kap. 6. Zeit und Bewegung, 6. Gleichzeitigkeit und Laufzeit, S. 162-166. \\\\ Internet: \\\\ Vgl. \cite{wiki:RelativitaetDerGleichzeitigkeit:2017}.';
  $FrQFT_g_footnote_text_GraviDurchLichtbeug    = 'Vgl. Kapitel \jumpname{OM:FrQFT:Quantengravitation:Mechanismus-der-Gravitation} \\\\ Vgl. \cite{Giese:TheOrigOfGravity2011}, Kap. 3 Relationship between Gravity and the Basic Particle Model, S. 4-6, hier S. 5-6. \\\\ Vgl. \cite{Huss:GFTv7.243j2009}, 5.2.2 Wechselwirkung von potenzialen Photonen-Beugungssystemen, S. 44-50, hier S. 45-46, Abbildung 5.6, S. 47. Dies ist die älteste im Netz veröffentlichte Version, die dies enthält. Die Idee ist aber schon viel älter. \color{*Bearb}{Mindestens aus dem Jahr 2003. Siehe „Persönliche Äußerung zur Relativistische Gravitonendynamik (RGD) und zur Gravitonenflusstheorie (GFT), als Entwurf von Wolfgang Huß“, Variante 5.08, vom 23.12.2003.}';
  $FrQFT_g_footnote_text_GraviLichtbeug         = 'Vgl. Kapitel \jumpname{OM:FrQFT:Quantengravitation:Lichtverlangsamung} und \jumpname{OM:FrQFT:Quantengravitation:Lichtbeugung} \\\\ Hier wird ohne die Quanten-Fluss-Theorie noch nicht die ganz exakte Formel hergeleitet, aber strukturell stimmt sie schon: Vgl. \cite{Giese:TheOrigOfGravity2011}, Kap. 6.1 The Variation of the Speed of Light, S. 8-9, sowie Appendix C Variation in the Speed of Light, S. 19-22. \\\\ Vgl. \cite{Huss:GFTv7.243j2009}, 3.2 Physikalische Realisierung der Grundannahmen, S. 30-35, hier S. 34, Abbildung 5.5, S. 47. Dies ist die älteste im Netz veröffentlichte Version, die dies enthält. Die Idee ist aber schon viel älter. \color{*Bearb}{Etwa aus dem Jahr X.} \\\\ ART: \\\\ Vgl. \cite{Shapiro:FourthTestOfGeneralRelativity:1964:PhysRevLett.13.789}. \\\\ Internet: \\\\ Vgl. \cite{wiki:ShapiroVerzoegerung:2019}.';
  $FrQFT_g_footnote_text_GraviLichtbeugART      = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:ART2013}, Physikalische Effekte, Lichtablenkung und Lichtverzögerung.';
  $FrQFT_g_footnote_text_GraviRotVersch         = 'Vgl. \cite{Fliessbach:ART1998}, Teil III Physikalische Grundlagen der ART, Kap. 12 Gravitationsrotverschiebung, S. 58-64. \\\\ Vgl. \cite{Giulini:GravitationEquivalencePrincipleAndQuantumMechanics2013}, S. 5-6. \\\\ Vgl. \cite{Harrison:Kosmologie:1983}, Kap. 8 Allgemeine Relativitätstheorie, S. 253-290, hier S. 275-278; Kap. 9 Schwarze Löcher, S. 291-323, hier S. 295, ergänzendes S. 297, 320; Kap. 11 Rotverschiebungen, S. 362-389, hier S. 369. \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Giulini:EinsteinImQuantentest2013}, 60-61. \\\\ Internet: \\\\ Vgl. \cite{wiki:Rotverschiebung:2015}, Gravitative Rot- und Blauverschiebung. \\\\ Vgl. \cite{wiki:GravitationalRedshift:2015}. \\\\ Vgl. \cite{wiki:ART2013}, Gravitative Zeitdilatation und Rotverschiebung.';
  $FrQFT_g_footnote_text_Gravitation            = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:Gravitation:2015}.';
  $FrQFT_g_footnote_text_HeisenbUnschaerf       = 'Vgl. \cite{Heisenberg:UeberQuantKinMech1927}. \\\\ Vgl. \cite{Heisenberg:UeberQuantKinMech1927Scan}. \\\\ Internet: \\\\ Vgl. \cite{wiki:HeisenbergUnschaerferel2012}.';
  $FrQFT_g_footnote_text_HeisenbUnschaerfAbzInt = 'Vgl. \cite{Treitz:Unbestimmtheit2010}.';
  $FrQFT_g_footnote_text_HiggsMech              = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:HiggsMechanismus2014}.';
  $FrQFT_g_footnote_text_HiggsMechAnalog        = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:HiggsMechanismus2014}, Populärwissenschaftliche Interpretation. \\\\ Vgl. \cite{Hagner:HiggsMechanismusOnline2009}, S. 5.';
  $FrQFT_g_footnote_text_HiggsPotenz            = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:HiggsMechanismus2014}, Higgs-Potential (mit Veranschaulichung). \\\\ Vgl. \cite{Mueller:HiggsTeilchen-LexikonDerAstrophysik2007}, Symmetriebrechung anschaulich.';
  $FrQFT_g_footnote_text_Hintergrundunabh       = 'Vgl. \cite{Smolin:ZukunftPhysik2009}, Kap. 6 Quantengravitation: Am Scheideweg, S. 126-149. \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Smolin:QuantRaum2004}, S. 57. \\\\ Internet: \\\\ Vgl. \cite{Smolin:SchauspielVeraeBuehne2005}.';
  $FrQFT_g_footnote_text_IndNachweisHiggsFeld   = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Luest:VomHiggsZurWeltformel2013}, S. 54-56. \\\\ Vgl. \cite{Tonelli:WegZumHiggs2012}. \\\\ Internet: \\\\ Vgl. \cite{wiki:HiggsBoson2013}, hier Higgs-Teilchen im Standardmodell.';
  $FrQFT_g_footnote_text_InertSys               = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:Inertialsystem2014}.';
  $FrQFT_g_footnote_text_Neutrinos              = 'Vgl. \cite{Fritzsch:Mikrokosmos2012}, 7. Kap. Oszillierende Neutrinos, S. 119-127. \\\\ Vgl. \cite{wiki:Neutrino2013}.';
  $FrQFT_g_footnote_text_Natuerlichkeit         = '\color{*Bearb}{(Primärliteratur einfügen!!!)} \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Gast:AmEndeDerNatuerlichkeit:2018}. \\\\ Internet: \\\\ \cite{wiki:Natuerlichkeitsproblem:2022}.';
  $FrQFT_g_footnote_text_NotNeuePhysik          = '\color{*Bearb}{(Primärliteratur einfügen!!!)} \\\\ Vgl. \cite{Smolin:ZukunftPhysik2009}, Kap. 1 Die fünf großen Probleme der theoretischen Physik, S. 31-48. \\\\ Populärwissenschaftliche Literatur: \\\\ Vgl. \cite{Kiefer:WegZurQG2012}, S. 34-35, 38. \\\\ Vgl. \cite{Kroupa:SMKPruefstand2010}, S. 30-31. \\\\ Vgl. \cite{Nicolai:AufPhysWeg21j2008}, S. 31. \\\\ Vgl. \cite{Boerner:DunkEnergie2008}, S. 43. \\\\ Vgl. \cite{Nicolai:GrossVereinig2005}, S. 84-85. \\\\ Vgl. \cite{Smolin:QuantRaum2004}, S. 56. \\\\ Video: \\\\ Vgl. \cite{SpektrumDerWissenschaft:WieFunktioniertDieSchwerkraftAufQuantenebene:2017}';
  $FrQFT_g_footnote_text_MachPrinz              = 'Vgl. \cite{Fliessbach:ART1998}, Teil IX Dynamische Sternmodelle, Kap. 44 Isotrope zeitabhängige Metrik und Birkhoff-Theorem, Machsches Prinzip, S. 253-254. \\\\ Vgl. \cite{Harrison:Kosmologie:1983}, Kap. 8 Allgemeine Relativitätstheorie, S. 253-290, hier S. 278-282. \\\\ Vgl. \cite{Born:RTEinsteins1969}, Kap. VII. Die allgemeine Relativitätstheorie Einsteins, S. 266-324, hier S. 311-321, besonders 268, 311, 318. \\\\ Internet: \\\\ Vgl. \cite{wiki:MachschesPrinzip2014}.';
  // #: Siehe auch für Veränderungen "FrQFT_g_footnote_text_LGEinZweiWeg".
  $FrQFT_g_footnote_text_MediumMessenLGEinZweiWeg = 'Das wir unsere Relativgeschwindigkeit im Medium nicht messen können, dass liegt daran, dass wir nur in der Lage sind die Zweiweg-Lichtgeschwindigkeit zu messen, nicht aber die Einweg-Lichtgeschwindigkeit: \\\\ \const{FrQFT_g_footnote_text_LGEinZweiWeg}';
  $FrQFT_g_footnote_text_MichelsonExp           = 'Vgl. \cite{Herrmann:RotatingOpticalCavityExperimentTestingLorentzInvariance:2009}. \\\\ Vgl. \cite{Michelson:RelativeMotionInLumiEther1887}. Siehe auch die Deutsche Übersetzung: \cite{Michelson:MichelMorExperi2011}. \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Giulini:EinsteinImQuantentest2013}, S. 60. \\\\ Internet: \\\\ Vgl. \cite{wiki:MichelsonMorleyExperiment2015}.';
  $FrQFT_g_footnote_text_MOND                   = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Vgl. \cite{Lesch:Kosmologie2006}, Kap. II. Dunkle Materie, MOND, S. 85-89. \\\\ Sekundärliteratur: \\\\ Vgl. \cite{wiki:ModifizierteNewtonscheDynamik2013}. \\\\ Vgl. \cite{Kroupa:SMKPruefstand2010}, S. 31. \\\\ Vgl. \cite{Milgrom:DunkMat2002}, S. 36-41.';
  $FrQFT_g_footnote_text_Kosmoi                 = 'In der Quanten-Fluss-Theorie werden die Begriffe Universum und Kosmos getrennt. Unser Kosmos bleibt das, was wir als Beobachter sehen, wenn wir mit unseren Teleskopen in den Weltraum schauen. Als Kosmos im Allgemeinen wird aber auch das Innere eines Schwarzen Lochs bezeichnet. Dadurch gibt es nicht nur unseren Kosmos, sondern viele Kosmoi. Das Universum meint alle geschachtelten Kosmoi gemeinsam.';
  $FrQFT_g_footnote_text_KosmoPrinz             = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:Urknall2015}, Grundannahmen, Kosmologisches Prinzip.';
  $FrQFT_g_footnote_text_KosmoZeit              = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{MaxPlanckInstituteForGravitationalPhysics:KosmischeZeit:2015}.';
  $FrQFT_g_footnote_text_KosmosEuklFlach        = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Vgl. \cite{Marinoni:AGeometricMeasureOfDarkEnergyWithPairsOfGalaxies2010}. \\\\ Vgl. \cite{Lesch:Kosmologie2006}, hier S. 144, 201. \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Boerner:DunkEnergie2008}, hier S. 41-42. \\\\ Vgl. \cite{Freedman:ExpUni2003}. \\\\ Internet: \\\\ \color{*Bearb}{(Internetliteratur einfügen!)}';
  $FrQFT_g_footnote_text_LaengenkontrBew        = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Vgl. \cite{Born:RTEinsteins1969}, Kap. VI. Das spezielle Einsteinsche Relativitätsprinzip, 194-266, hier S. 212-216. \\\\ Internet: \\\\ Vgl. \cite{wiki:Lorentzkontraktion2015}.';
  $FrQFT_g_footnote_text_LaengenkontrBewFrQFT   = 'Vgl. \cite{Giese:RelaContra2009}. \\\\ Vgl. \cite{Weiss:AltToSpeedOfLight2006}, IV. Medium transformation, A. Properties of medium transformation, 1. Length contraction, S. 12.';
  $FrQFT_g_footnote_text_LaengenkontrGravFrQFT  = 'Vgl. \cite{Giese:TheOrigOfGravity2011}, Appendix C Variation in the Speed of Light, S. 19-22. Bei veränderlicher Lichtgeschwindigkeit im Gravitationsfeld ist der Mechanismus der realen Längenkontraktion durch Bewegung hierauf übertragbar: Vgl. \cite{Giese:RelaContra2009}.';
  $FrQFT_g_footnote_text_LHC                    = 'Vgl. \cite{wiki:LHC2013}.';
  $FrQFT_g_footnote_text_Lichtuhr               = '\color{*Bearb}{(Primärliteratur einfügen! Z.B. \cite{Selleri:EinsteinLorentz1998}, S. X.)} \\\\ Internet: \\\\ Vgl. \cite{Poessel:VonDerLichtuhrZurZeitdilatation2010}. \\\\ Vgl. \cite{wiki:Zeitdilatation2014}, Zeitdilatation durch relative Bewegung, Lichtuhr.';
  $FrQFT_g_footnote_text_LG                     = 'Internationaler Standard: Vgl. \cite{NIST:CODATASpeedLightVac2011}. \\\\ Internet: \\\\ \color{*Bearb}{Wiki einpflegen.}';
  // #: Siehe auch für Veränderungen "FrQFT_g_footnote_text_MediumMessenLGEinZweiWeg".
  $FrQFT_g_footnote_text_LGEinZweiWeg           = 'Vgl. \cite{Selleri:EinsteinLorentz1998}, Kap. 4. Nichtinvarianz der Ein-Weg-Lichtgeschwindigkeit, S. 75-110. \\\\ Internet: \\\\ Vgl. \cite{wiki:EinwegLichtgeschwindigkeit2014}.';
  $FrQFT_g_footnote_text_LGUeberLG              = 'Da Informationen nur über die translative Lichtgeschwindigkeit der Wirkungsquanten transportiert werden, ergibt sich kein Informationsfuss mit Überlichtgeschwindigkeit und damit kein Widerspruch zu den Beobachtungen und anerkannten Theorien!';
  $FrQFT_g_footnote_text_LorentzAetherTh        = 'Vgl. \cite{Selleri:EinsteinLorentz1998}. \\\\ Vgl. \cite{Lorentz:AbhandlungTheoPhysik1907}. \\\\ Vgl. \cite{Lorentz:TheorieElecOptBewKoerper1895Scan}. \\\\ Vgl. \cite{Lorentz:TheorieElecOptBewKoerper1895Html}. \\\\ Internet: \\\\ Vgl. \cite{wiki:LorentzscheAethertheorie2014}. \\\\ Vgl. \cite{wiki:SpezielleRelativitaetstheorie2013}, Verhältnis zu anderen Theorien, Äthertheorien.';
  $FrQFT_g_footnote_text_LorentzAetherThGleichzeit = 'Vgl. \cite{Giese:RelaContra2009}. \\\\ Vgl. \cite{Giese:WhyTimeSlowing2009}. \\\\ Vgl. \cite{Weiss:AltToSpeedOfLight2006}. \\\\ Vgl. \cite{Selleri:EinsteinLorentz1998}, Kap. 3. Das Relativitätsprinzip und die Natur der Zeit, 3.2 Das Nachgehen sich bewegender Uhren, S. 41-45. \\\\ Vgl. \cite{Lorentz:AbhandlungTheoPhysik1907}. \\ Vgl. \cite{Lorentz:TheorieElecOptBewKoerper1895Scan}. \\\\ Vgl. \cite{Lorentz:TheorieElecOptBewKoerper1895Html}.';
  $FrQFT_g_footnote_text_LorentzKontrFelder     = 'Im Besonderen erarbeitete, vermutlich als erster, Oliver Heaviside die Kontraktion der Form von in einem Medium oder Äther bewegten, elektromagnetischen Feldern. Die Kontraktion einer bewegten Kugel oder Sphere wurde nach ihm als „Heaviside-Ellipsoid“ benannt: \\\\ Vgl. \cite{Giese:RelaContra2009}. \\\\ Vgl. \cite{Sexl:RelativitaetGruppenTeilchen:1976}, S. 96. \\\\ Vgl. \cite{Heaviside:OnTheElectromagneticEffectsDueToTheMotionOfElectrificationThroughADielectric:1889.2014}. \\\\ Vgl. \cite{Heaviside:OnTheElectromagneticEffectsDueToTheMotionOfElectrificationThroughADielectric:1889.2009}. \\\\ Internet: \\\\ Vgl. \cite{wiki:Lorentzkontraktion2015}. \\\\ Vgl. \cite{wiki:GeschichteDerLorentz-Transformation:2018}, Heaviside, Thomson, Searle (1888, 1889, 1896). \\\\ Vgl. \cite{wiki:MichelsonMorleyExperiment2015}, Erklärung, Spezielle Relativitätstheorie.';
  $FrQFT_g_footnote_text_LQG                    = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Kiefer:WegZurQG2012}, hier S. 40-41. \\\\ Vgl. \cite{Giesel:LoopQuantengravitation2011}. \\\\ Vgl. \cite{Smolin:ZukunftPhysik2009}, Kap. 15 Die Physik nach der Stringtheorie, S. 322-347, hier S. 334-342. \\\\ Vgl. \cite{Smolin:QuantRaum2004}. \\\\ Vgl. \cite{Weinberg:TheorieFuerAlles2001}, hier S. 27. \\\\ Internet: \\\\ Vgl. \cite{MaxPlanckInstituteForGravitationalPhysics:RelativitaetUndQuanten2013}, Schleifen-Quantengravitation. \\\\ Vgl. \cite{wiki:Schleifenquantengravitation2013}.';
  $FrQFT_g_footnote_text_Paarbildung            = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:Paarbildung:2018}.';
  $FrQFT_g_footnote_text_Photon                 = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:Photon:2015}.';
  $FrQFT_g_footnote_text_PhotonFrequenzGravi    = 'Vgl. \cite{Fliessbach:ART1998}, Teil III Physikalische Grundlagen der ART, Kap. 12 Gravitationsrotverschiebung, S. 58-64, hier S. 61. \\\\ Internet: \\\\ Vgl. \cite{wiki:GravitationalRedshift:2015}, Definition. \\\\ Vgl. \cite{wiki:Ereignishorizont2013}, Bedeutung und Eigenschaften des Ereignishorizonts eines Schwarzen Lochs, Gravitative Rotverschiebung.';
  $FrQFT_g_footnote_text_PhysikKrise            = '\color{*Bearb}{(Mehr Verweise!)} \\\\ Vgl. \cite{Falkowski:HiggsOnTheMoon:2017}.';
  $FrQFT_g_footnote_text_PoundRebka             = '\hidden{Gefunden auf http://de.wikipedia.org/wiki/Tests_der_allgemeinen_Relativitätstheorie#cite_note-Hafele1-35: Chou, C. W.; Hume, D. B.; Rosenband, T.; Wineland, D. J.: Optical Clocks and Relativity. In: Science. 329, Nr. 5999, 2010, S. 1630-1633. Bibcode: 2010Sci...329.1630C. doi:10.1126/science.1192720. \\\\ Gravity Probe A (1976) \\\\ }Vgl. \cite{Fliessbach:ART1998}, Teil III Physikalische Grundlagen der ART, Kap. 12 Gravitationsrotverschiebung, S. 58-64. \\\\ Vgl. \cite{Vessot:TestOfRelativGravi1980}. \\\\ Vgl. \cite{Pound:PoundSniderExper1965}. \\\\ Internet: \\\\ Vgl. \cite{wiki:PoundRebkaExperiment2013}.';
  $FrQFT_g_footnote_text_ProblemDerGleichzeit_Bearb = 'Vgl. \cite{Maudlin:QuantumNon-LocalityAndRelativity2011}, S. \color{*Bearb}{(nachlesen)}. \\\\ Vgl. \cite{Kiefer:DoesTimeExistInQuantumGravity2009}, \color{*Bearb}{S. X}. \\\\ Vgl. \cite{Smolin:ZukunftPhysik2009}, Kap. 15 Die Physik nach der Stringtheorie, S. 322-347, hier S. 327. \\\\ Vgl. \cite{Weiss:AltToSpeedOfLight2006}, IV. Medium transformation, S. 11 und A. Properties of medium transformation, 3. Simultaneity, S. 12. \\\\ Vgl. \cite{Selleri:EinsteinLorentz1998}, S.\color{*Bearb}{(nachlesen: so etwa S. 145 oder S. 198)}. \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Kiefer:WegZurQG2012}, hier S. 37. \\\\ Vgl. \cite{Callender:ZeitIllusion2010}, hier S. 34. \color{*Bearb}{(Er hat ein Buch dazu geschrieben, welches im Artikel Erwähnung findet.)} \\\\ Vgl. \cite{Albert:VerschraenkungEinstein2009}, hier S. 36.';
  $FrQFT_g_footnote_text_ProblemDerNaturkonstanten = '\color{*Bearb}{(Primärliteratur einfügen!!!)} \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Eichhorn:DieZaehmungDesUnendlichen:2019}, S. 14. \\\\ Vgl. \cite{Gast:AmEndeDerNatuerlichkeit:2018}. \\\\ Internet: \\\\ \cite{wiki:Natuerlichkeitsproblem:2022}.';
  $FrQFT_g_footnote_text_ProblemDerZeit         = 'Vgl. \cite{Giulini:GravitationEquivalencePrincipleAndQuantumMechanics2013}, Kap. 4 Äquivalenzprinzip und Quantenmechanik, S. 13. \\\\ Vgl. \cite{Kiefer:DoesTimeExistInQuantumGravity2009}. \\\\ Vgl. \cite{Smolin:ZukunftPhysik2009}, Kap. 15 Die Physik nach der Stringtheorie, S. 322-347, hier S. 344-346. \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Giulini:EinsteinImQuantentest2013}, S. 63-64, hier einfach als Widerspruch bezeichnet. \\\\ Vgl. \cite{Kiefer:WegZurQG2012}, S. 37.';
  // #: Siehe auch für Veränderungen "$FrQFT_g_footnote_text_StarkeWW".
  $FrQFT_g_footnote_text_QCD                    = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Ent:DerKlebstoffDerWelt:2015}. \\\\ Internet: \\\\ Vgl. \cite{wiki:Quantenchromodynamik2014}.';
  $FrQFT_g_footnote_text_QED                    = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:Quantenelektrodynamik2013}.';
  $FrQFT_g_footnote_text_QFT                    = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:Quantenfeldtheorie2013}.';
  $FrQFT_g_footnote_text_QFTAbsolutZeit         = 'Vgl. \cite{Kiefer:DoesTimeExistInQuantumGravity2009}, S. 2.\hidden{Er hat dazu auch ein Buch: C. Kiefer, Quantum Gravity, second edition (Oxford University Press, Oxford, 2007).} \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Kiefer:WegZurQG2012}, S. 37.';
  $FrQFT_g_footnote_text_QFTGleichzeitVerschr_Bearb   = 'Vgl. \cite{Smolin:ZukunftPhysik2009}, Kap. 15 Die Physik nach der Stringtheorie, S. 322-347, hier S. 327. \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Kiefer:WegZurQG2012}, hier S. 37. \\\\ Vgl. \cite{Callender:ZeitIllusion2010}, hier S. 34. \color{*Bearb}{(Er hat ein Buch dazu geschrieben, welches im Artikel Erwähnung findet.)} \\\\ Vgl. \cite{Albert:VerschraenkungEinstein2009}, hier S. 36. \color{*Bearb}{(Es wird dort auf ein Buch zu diesem Thema verwiesen, siehe BibTeX.)}';
  $FrQFT_g_footnote_text_QFTPruef               = 'Vgl. \cite{Greene:ElegUniv2000}, Kap. 5 Notwendigkeit einer neuen Theorie, S. 145-160, hier S. 149-153. \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Nicolai:AufPhysWeg21j2008}, S. 31. \\\\ Vgl. \cite{Musser:EinsteinRecht2005}, S. 64. \\\\ Vgl. \cite{Smolin:QuantRaum2004}, S. 55-56. \\\\ Internet: \\\\ Vgl. \cite{Eidemueller:DieTuerInsDunkleUniversum:2016}.';
  $FrQFT_g_footnote_text_QGMoeglOderNotwend     = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Tilloy:FuerImmerUnvereinbar:2019}. \\\\ Internet: \\\\ Vgl. \cite{Hossenfelder:TheFiveMostPromisingWaysToQuantizeGravity:2019}.';
  $FrQFT_g_footnote_text_QM                     = 'Vgl. \cite{Feynman:Quantenmechanik2009}. \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Poessel:AufAllenMoeglichenWegenZumZiel2006}. \\\\ Internet: \\\\ Vgl. \cite{wiki:Quantenmechanik2013}.';
  $FrQFT_g_footnote_text_QMKopenhagenerInter    = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:KopenhagenerDeutung:2019}.';
  $FrQFT_g_footnote_text_QMMessproblem          = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:QuantenmechanischeMessung:2019}.';
  $FrQFT_g_footnote_text_QMMessproblKorrprobl   = 'Das Messproblem der Quantenmechanik ist ein Korrekturproblem: \\\\ Internet: \\\\ Vgl. \cite{Hossenfelder:TheProblemWithQuantumMeasurements:2019}.';
  $FrQFT_g_footnote_text_QMSchroedingergleich   = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:Schroedingergleichung:2019}.';
  $FrQFT_g_footnote_text_Quantengravi           = 'Vgl. \cite{Giulini:GravitationEquivalencePrincipleAndQuantumMechanics2013}, Kap. 5 Ausblick, S. 14-15. \\\\ Vgl. \cite{Smolin:ZukunftPhysik2009}, Kap. 6 Quantengravitation: Am Scheideweg, S. 126-149. \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Giulini:EinsteinImQuantentest2013}, S. 62-64. \\\\ Vgl. \cite{Kiefer:WegZurQG2012}. \\\\ Vgl. \cite{Nicolai:AufPhysWeg21j2008}. \\\\ Internet: \\\\ Vgl. \cite{wiki:Quantengravitation2013}. \\\\ Vgl. \cite{MaxPlanckInstituteForGravitationalPhysics:RelativitaetUndQuanten2013}. \\\\ Vgl. \cite{Smolin:SchauspielVeraeBuehne2005}.';
  $FrQFT_g_footnote_text_Quantenphysik          = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:Quantenphysik2013}.';
  $FrQFT_g_footnote_text_QuantenphysikUnvollst  = 'Vgl. \cite{Smolin:ZukunftPhysik2009}, Kap. 1 Die fünf großen Probleme der theoretischen Physik, S. 31-48, hier S. 33.';
  // #: Siehe auch für Veränderungen "$SpaLeb_g_footnote_text_BiologischeRegelung".
  $FrQFT_g_footnote_text_Regelung               = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:BiologischeRegelung:2021}. \\\\ Vgl. \cite{SpektrumAkademischerVerlag:Regelung:1999}.';
  $FrQFT_g_footnote_text_RelatPrinzip           = 'Vgl. \cite{Selleri:EinsteinLorentz1998}, Kap. 3. Das Relativitätsprinzip und die Natur der Zeit, S. 38-74. \\\\ Vgl. \cite{Born:RTEinsteins1969}, Kap. VI. Das spezielle Einsteinsche Relativitätsprinzip, 194-266, hier S. 200-205. \\\\ Internet: \\\\ Vgl. \cite{MaxPlanckInstituteForGravitationalPhysics:Relativitaetsprinzip2014}. \\\\ Vgl. \cite{wiki:Relativitaetsprinzip2014}.';
  $FrQFT_g_footnote_text_Renormierung           = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Eichhorn:DieZaehmungDesUnendlichen:2019}, S. 17, 19 und Kasten S. 21. \\\\ Internet: \\\\ Vgl. \cite{wiki:Renormierung:2018}.';
  $FrQFT_g_footnote_text_RTKeinGleichzeit       = 'Vgl. \cite{Kaku:EinsteinsWuerfel2010}, S. 59. \\\\ Vgl. \cite{Weiss:AltToSpeedOfLight2006}, hier S. 8. \\\\ Vgl. \cite{Selleri:EinsteinLorentz1998}, Kap. 3. Das Relativitätsprinzip und die Natur der Zeit, S. 38-74, hier S. 49-70. \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Callender:ZeitIllusion2010}, hier S. 34. \\\\ Vgl. \cite{Albert:VerschraenkungEinstein2009}, hier S. 36. \\\\ Internet: \\\\ Vgl. \cite{wiki:RelativitaetDerGleichzeitigkeit:2017}. \\\\ Vgl. \cite{wiki:LorentzscheAethertheorie2014}, Prinzipien und Konventionen, Die Rolle des Äthers. \\\\ Vgl. \cite{wiki:SpezielleRelativitaetstheorie2013}, Lorentztransformationen, Gleichzeitigkeit.';
  $FrQFT_g_footnote_text_Ruhemasse              = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{MaxPlanckInstituteForGravitationalPhysics:Ruhemasse:2022}. \\\\ Vgl. \cite{wiki:Masse2013}, Spezielle Relativitätstheorie, Ruhemasse.';
  $FrQFT_g_footnote_text_RZKruem                = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:ART2013}, Grundlegende Konzepte, Raumzeitkrümmung.';
  $FrQFT_g_footnote_text_SchwLoch               = 'Vgl. \cite{Harrison:Kosmologie:1983}, Kap. 9 Schwarze Löcher, S. 291-323. \\\\ Internet: \\\\ Vgl. \cite{wiki:SchwarzesLoch2014}.';
  $FrQFT_g_footnote_text_SchwarzschildMetrik    = 'Vgl. \cite{Schwarzschild:UeberDasGravitationsfeldEinesMassenpunktes:1916.2014}. \\\\ Internet: \\\\ Vgl. \cite{wiki:Schwarzschild-Metrik:2020}.';
  $FrQFT_g_footnote_text_ShapiroVerzoegerung    = 'Vgl. \cite{Shapiro:FourthTestOfGeneralRelativity:1964:PhysRevLett.13.789}. \\\\ Internet: \\\\ Vgl. \cite{wiki:ShapiroVerzoegerung:2019}.';
  $FrQFT_g_footnote_text_Singularitaet          = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:SingularitaetAstronomie:2022}.';
  $FrQFT_g_footnote_text_SMK                    = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Peebles:Zustandsbericht2001}. \\\\ Internet: \\\\ Vgl. \cite{wiki:Kosmologie2015}, Standardmodell.';
  $FrQFT_g_footnote_text_SMT                    = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Kane:NeuePhysik2003}. \\\\ Internet: \\\\ Vgl. \cite{wiki:Standardmodell2015}.';
  $FrQFT_g_footnote_text_SpontSymBrech          = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Spillner:SymmetriebruecheInDerNatur:2008}. \\\\ Internet: \\\\ Vgl. \cite{wiki:SpontaneSymmetriebrechung2014}. \\\\ Vgl. \cite{wiki:Symmetriebrechung:2015}.';
  $FrQFT_g_footnote_text_SRT                    = 'Vgl. \cite{Fliessbach:ART1998}, Teil II Spezielle Relativitätstheorie, S. 7-38. \\\\ Vgl. \cite{Born:RTEinsteins1969}, Kap. VI. Das spezielle Einsteinsche Relativitätsprinzip, 194-266. \\\\ Vgl. \cite{Einstein:ZurElektrodynamikBewegterKoerper1905}. \\\\ Internet: \\\\ Vgl. \cite{MaxPlanckInstituteForGravitationalPhysics:SpezielleRelativitaetstheorie2013}. \\\\ Vgl. \cite{wiki:SpezielleRelativitaetstheorie2013}.';
  $FrQFT_g_footnote_text_SRTlorenzInter         = 'Vgl. \cite{Weiss:AltToSpeedOfLight2006}. \\\\ Vgl. \cite{Selleri:EinsteinLorentz1998}, Kap. 7. Die geometrische und dynamische Interpretation der Speziellen Relativitätstheorie, S. 198-248. \\\\ Internet: \\\\ Vgl. \cite{wiki:LorentzscheAethertheorie2014}. \\\\ Vgl. \cite{wiki:SpezielleRelativitaetstheorie2013}, Verhältnis zu anderen Theorien, Äthertheorien.';
  $FrQFT_g_footnote_text_ST                     = 'Vgl. \cite{Greene:ElegUniv2000}. \\\\ \color{*Bearb}{(Weitere Primärliteratur einfügen!)} \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Kiefer:WegZurQG2012}, hier S. 42-43. \\\\ Vgl. \cite{Bousso:String2005}. \\\\ Internet: \\\\ Vgl. \cite{MaxPlanckInstituteForGravitationalPhysics:RelativitaetUndQuanten2013}, Stringtheorie. \\\\ Vgl. \cite{wiki:Stringtheorie2013}.';
  // #: Siehe auch für Veränderungen "$FrQFT_g_footnote_text_QCD".
  $FrQFT_g_footnote_text_StarkeWW               = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Ent:DerKlebstoffDerWelt:2015}. \\\\ Internet: \\\\ Vgl. \cite{wiki:StarkeWechselwirkung:2019}.';
  $FrQFT_g_footnote_text_StarkeWWRestWW         = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:StarkeWechselwirkung:2019}, Bindung zwischen Nukleonen, Erklärung der Restwechselwirkung.';
  $FrQFT_g_footnote_text_SUSY                   = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Vgl. \cite{Smolin:ZukunftPhysik2009}, Kap. 5 Von der Vereinheitlichung zur Supervereinheitlichung, S. 107-125.';
  $FrQFT_g_footnote_text_SWW                    = 'Vgl. \cite{wiki:SchwacheWechselwirkung2013}. \\\\ \color{*Entwick}{Weitere Verweise.}';
  $FrQFT_g_footnote_text_Thermodynamik          = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:Thermodynamik:2015}.';
  $FrQFT_g_footnote_text_Trimurti               = '\const{NPYo_g_footnote_text_Trimurti}';
  $FrQFT_g_footnote_text_Unendlichkeiten        = 'Vgl. \cite{Smolin:ZukunftPhysik2009}, Kap. 1 Die fünf großen Probleme der theoretischen Physik, S. 31-48, hier S. 33. \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Eichhorn:DieZaehmungDesUnendlichen:2019}, S. 14. \\\\ Internet: \\\\ Vgl. \cite{wiki:SingularitaetAstronomie:2022}.';
  $FrQFT_g_footnote_text_VereinhNichtGelungen   = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Vgl. \cite{Smolin:ZukunftPhysik2009}, Kap. 15 Die Physik nach der Stringtheorie, S. 322-347, hier S. 343. \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Kiefer:WegZurQG2012}, hier S. 34, 41. \\\\ Vgl. \cite{Smolin:QuantRaum2004}, hier S. 56, 63.';
  $FrQFT_g_footnote_text_VereinhQMuART          = 'Vgl. \cite{Lesch:Kosmologie2006}, Kap. III. Dunkle Energie, Gleichungen – Lösungen, S. 93-98, hier S. 98. \\\\ Vgl. \cite{Greene:ElegUniv2000}, Kap. 5 Notwendigkeit einer neuen Theorie, S. 145-160. \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Kiefer:WegZurQG2012}, S. 37. \\\\ Vgl. \cite{Nicolai:AufPhysWeg21j2008}. \\\\ Vgl. \cite{Boerner:DunkEnergie2008}. \\\\ Vgl. \cite{Nicolai:GrossVereinig2005}. \\\\ Vgl. \cite{Musser:EinsteinRecht2005}. \\\\ Vgl. \cite{Musser:EinsteinVereinigt2005}. \\\\ Vgl. \cite{Bergia:Einstein2005}, Kap. Von Deutschland in die Vereinigten Staaten, S. 86-90. \\\\ Vgl. \cite{Smolin:QuantRaum2004}, S. 56. \\\\ Vgl. \cite{Kane:NeuePhysik2003}. \\\\ Vgl. \cite{Weinberg:TheorieFuerAlles2001}. \\\\ Internet: \\\\ Vgl. \cite{Eidemueller:DieTuerInsDunkleUniversum:2016}.';
  $FrQFT_g_footnote_text_VereinhQMuARTProbl     = 'Vgl. \cite{Lesch:Kosmologie2006}, Kap. II. Dunkle Materie, Einspruch, Euer Ehren! S. 83-85, hier S. 84. \\\\ Vgl. \cite{Greene:ElegUniv2000}, Kap. 3 Von Krümmungen und Kräuselwellen, S. 72-107, hier S. 107. Kap. 5. Notwendigkeit einer neuen Theorie, S. 145-160, hier 146, 156-160. \\\\ Populärwissenschaftliche Literatur: \\\\ Vgl. \cite{Kiefer:WegZurQG2012}, S. 37. \\\\ Vgl. \cite{Giesel:LoopQuantengravitation2011}, S. 34. \\\\ Vgl. \cite{Nicolai:AufPhysWeg21j2008}, S. 31. \\\\ Vgl. \cite{Smolin:QuantRaum2004}, S. 56. \\\\ Internet: \\\\ Vgl. \cite{wiki:ART2013}, Verhältnis zu anderen Theorien, Quantenphysik. \\\\ Video: \\\\ Vgl. \cite{SpektrumDerWissenschaft:WieFunktioniertDieSchwerkraftAufQuantenebene:2017}';
  $FrQFT_g_footnote_text_WellTeilDualAequiHeisenb = 'Vgl. \cite{Coles:EquivalenceOfWaveParticlEdualityToEntropicUncertainty2014}. \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Lingenhoehl:IstDieQuantenphysikWenigerKompliziert2014}.';
  $FrQFT_g_footnote_text_WQString               = 'Der Wirkungsquanten-String schwingt im 3-dimensionalen Bewegungsraum der Quanten-Fluss-Theorie und nicht in vielen Dimensionen, wie ein String der Strintheorie. Durch den Aufbau eines Wirkungsquanten-Strings schwingen allerdings viele seiner Eigenschaften gleichzeitig, die alle auf der Bewegung seiner Struktur in den uns bekannten drei Dimensionen beruhen. Anders als in der Stringtheorie, stehen diese schwingenden Eigenschaften dadurch in enger Abhängigkeit zueinander. Dies hat ein konkretes Modell mit nur wenigen oder gar keinen Freheitsgraden zur Folge. Dadurch liefert die Quanten-Fluss-Theorie eindeutigere Erklärungen und Vorhersagen als die heutige Stringtheorie.';
  $FrQFT_g_footnote_text_ZeitdilatationBew      = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Vgl. \cite{Born:RTEinsteins1969}, Kap. VI. Das spezielle Einsteinsche Relativitätsprinzip, 194-266, hier S. 212-216. \\\\ Internet: \\\\ Vgl. \cite{Poessel:VonDerLichtuhrZurZeitdilatation2010}. \\\\ Vgl. \cite{wiki:Zeitdilatation2014}, Zeitdilatation durch relative Bewegung, Zeitdilatation und Längenkontraktion.';
  $FrQFT_g_footnote_text_ZeitdilatationBewFrQFT = 'Vgl. \cite{Giese:WhyTimeSlowing2009}. \\\\ Vgl. \cite{Weiss:AltToSpeedOfLight2006}, IV. Medium transformation, A. Properties of medium transformation, 2. Time delation, S. 12.';
  $FrQFT_g_footnote_text_ZeitdilatationBewMyon  = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:Myon:2015}, Zeitdilatation.';
  $FrQFT_g_footnote_text_ZeitdilatationGrav     = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Vgl. \cite{Harrison:Kosmologie:1983}, Kap. 8 Allgemeine Relativitätstheorie, S. 253-290, hier S. 275-278, besonders S. 278. \\\\ Internet: \\\\ Vgl. \cite{wiki:Zeitdilatation2014}, 2 Zeitdilatation durch Gravitation. \\\\  Vgl. \cite{wiki:ART2013}, Gravitative Zeitdilatation und Rotverschiebung.';
  $FrQFT_g_footnote_text_ZeitdilatationGravFrQFT = 'Vgl. \cite{Giese:TheOrigOfGravity2011}, Appendix C Variation in the Speed of Light, S. 19-22.';
  $FrQFT_g_footnote_text_ZeitDjetNeheh          = 'Vgl. \cite{Assmann:ZeitUndGeschichteInFruehenKulturen:2006}, 2. Zyklische und lineare Zeit: Die altägyptische Lehre der „zwei Ewigkeiten“, hier S. 496-507. \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Assmann:DieZweiGesichterDerZeit2010}.';
  
  $FrQFT_g_footnote_Kombi_RT                    = '\footnote{Spezielle Relativitätstheorie: \\\\ \const{FrQFT_g_footnote_text_SRT}}\footnote{Allgemeine Relativitätstheorie: \\\\ \const{FrQFT_g_footnote_text_ART}}';

  $NPT_g_footnote_text_Naturphilosophie         = 'Internet: \\\\ Vgl. \cite{wiki:Naturphilosophie:2015}. \\\\ Video: \\\\ Vgl. \cite{Lesch:NaturphilosophieKosmosLebenUndDerSinnDerWelt:2016}.';

  $NPYo_g_footnote_text_GehirnLateralisation    = '\const{SpaLeb_g_footnote_text_GehirnLateralisation}';
  $NPYo_g_footnote_text_HathaHaTha              = 'Vgl. \cite{Yogawiki:Hatha:2018}.';
  $NPYo_g_footnote_text_Hermesstab              = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:Hermesstab:2019}.';
  $NPYo_g_footnote_text_HermesTrismegistos      = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:HermesTrismegistos:2019}.';
  $NPYo_g_footnote_text_Hermetik                = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:Hermetik:2019}.';
  $NPYo_g_footnote_text_PhilosophieDesYoga      = 'Vgl. \cite{Galke:PhilosophieDesYoga:2017}.';
  $NPYo_g_footnote_text_SamudraManthana         = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:SamudraManthana:2025}.';
  $NPYo_g_footnote_text_Trimurti                = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:Trimurti:2016}.';
  $NPYo_g_footnote_text_Veda                    = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:Veda:2025}.';
  $NPYo_g_footnote_text_YinUndYang              = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:YinUndYang:2019}.';
  $NPYo_g_footnote_text_ZeitDjetNeheh           = '\const{FrQFT_g_footnote_text_ZeitDjetNeheh}';
  
  $SpaLeb_g_footnote_text_AchtsamkeitMinfulness = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:AchtsamkeitMindfulness:2017}.';
  $SpaLeb_g_footnote_text_AtemSpannungUndSex    = 'Von diesen Sexpraktiken werde ich auf Nachfrage gerne berichten.\hidden{ Cum-Control erzeugt Atemspannung. Analorgasmen. Die Atemspannung macht einen auch enger und das Gefühl intensiver. Alle Orgasmen werden insgesamt intensiver.}';
  $SpaLeb_g_footnote_text_BauchmuskulaturRing   = 'Internet: \\\\ Vgl. \cite{Schumann:DerGeradeBauchmuskel:2011}, Muskulus obliquus externus abdominis, Muskulus obliquus internus abdominis, Muskulus transversus abdominis.';
  $SpaLeb_g_footnote_text_BauchmuskulaturGerade = 'Internet: \\\\ Vgl. \cite{Schumann:DerGeradeBauchmuskel:2011}, Muskulus rectus abdominis (1).';
  $SpaLeb_g_footnote_text_Bewusstsein           = 'Internet: \\\\ Vgl. \cite{wiki:Bewusstsein:2018}.';
  $SpaLeb_g_footnote_text_Biochemie             = 'Internet: \\\\ Vgl. \cite{wiki:Biochemie:2015}.';
  $SpaLeb_g_footnote_text_Biologie              = 'Internet: \\\\ Vgl. \cite{wiki:Biologie:2015}.';
  // #: Siehe auch für Veränderungen "$FrQFT_g_footnote_text_Regelung".
  $SpaLeb_g_footnote_text_BiologischeRegelung   = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:BiologischeRegelung:2021}. \\\\ Vgl. \cite{SpektrumAkademischerVerlag:Regelung:1999}.';
  $SpaLeb_g_footnote_text_Biomechanik           = 'Internet: \\\\ Vgl. \cite{wiki:Biomechanik:2015}.';
  $SpaLeb_g_footnote_text_ErkenneDichSelbst     = 'Vgl. \cite{Galke:PhilosophieDesYoga:2017}, 1 Philosophie und Yoga, S. 4-6, hier S. 5. \\\\ Vgl. \cite{Kitzler:PhilosophieToGo:2015}, Selbsterkenntnis, S. 23-30. \\\\ Internet: \\\\ Vgl. \cite{wiki:GnothiSeauton:2015}.';
  $SpaLeb_g_footnote_text_GehirnLateralisation  = 'Internet: \\\\ Vgl. \cite{wiki:LateralisationDesGehirns:2016}.';
  $SpaLeb_g_footnote_text_Kundalini             = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{YogaVidya:KundaliniYoga:2026}. \\\\ Vgl. \cite{Yogawiki:Kundalini:2025}.';
  $SpaLeb_g_footnote_text_LeibSeeleProblem      = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Poser:DieVernuenftigGeordneteWelt:2016}, Monaden, S. 56-58. \\\\ Internet: \\\\ Vgl. \cite{wiki:PhilosophieDesGeistes:2015}.';
  $SpaLeb_g_footnote_text_Psyche                = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:Psyche:2017}.';
  $SpaLeb_g_footnote_text_PsycheErlebUndVerhalt = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:Psyche:2015}, Definition und Allgemeines.';
  $SpaLeb_g_footnote_text_Psychosomatik         = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:Psychosomatik:2020}.';
  $SpaLeb_g_footnote_text_Quantenbiologie       = 'Vgl. \cite{Al-Khalili:DerQuantenbeatDesLebens:2015}. \\\\ Sekundärliteratur: \\\\ \color{*Bearb}{(Literatur einfügen! Siehe SdW-Online 2011 und DLF X)} \\\\ Vgl. \cite{Pollmann:MitAllenQuantenmitteln:2010}. \\\\ Internet: \\\\ Vgl. \cite{wiki:Quantenbiologie:2014}.';
  $SpaLeb_g_footnote_text_RueckenBauchmuskeln   = 'Internet: \\\\ Vgl. \cite{Schumann:DieRueckenmuskulatur:2016}.';
  $SpaLeb_g_footnote_text_Zwerchfell            = 'Internet: \\\\ Vgl. \cite{Schumann:DasZwerchfellIstDerAtemmuskelSchlechthin:2011}.';

  $SupNum_g_footnote_text_AlgebraischeKurve       = 'Vgl. \cite{Dedekind:TheorieDerAlgebraischenFunktionenEinerVeraenderlichen:1882} (algebraische Behandlung von Funktionenkörpern und algebraischen Kurven). \\\\ Internet: \\\\ Vgl. \cite{wiki:AlgebraischeKurve:2023}.';
  $SupNum_g_footnote_text_AlgebraischerZahlkoerper = 'Vgl. \cite{LejeuneDirichlet:VorlesungenUeberZahlentheorie:1894}, Supplement Ⅺ, Über die Theorie der ganzen algebraischen Zahlen, § 160 Zahlenkörper, S. 452–456. \\\\ Internet: \\\\ Vgl. \cite{wiki:AlgebraischerZahlkoerper:2020}.';
  $SupNum_g_footnote_text_AlgebraischeZahl      = 'Vgl. \cite{LejeuneDirichlet:VorlesungenUeberZahlentheorie:1894}, Supplement Ⅺ, Über die Theorie der ganzen algebraischen Zahlen, S. 434-647, § 160 Zahlenkörper, S. 452-456, § 173 Ganze algebraische Zahlen, S. 524-531. \\\\ Internet: \\\\ Vgl. \cite{wiki:AlgebraischeZahl:2022}.';
  $SupNum_g_footnote_text_AlgebraischeZahlDichtheit = 'Vgl. \cite{Cantor:UeberEineEigenschaftAllerAlgebraischenZahlen:1874} (algebraische Zahlen sind abzählbar; da \lm{ \Q \subset \mathbb{A}_{\R} } und \lm{ \Q } dicht in \lm{ \R } ist, sind die algebraischen Zahlen dicht). \\\\ Internet: \\\\ Vgl. \cite{wiki:AlgebraicNumber:2025}, Properties.';
  $SupNum_g_footnote_text_AnalytischeZahlentheorie = 'Vgl. \cite{Riemann:UeberDieAnzahlDerPrimzahlen:1859} (Zeta-Funktion und Primzahlverteilung). \\\\ Internet: \\\\ Vgl. \cite{wiki:AnalytischeZahlentheorie:2022}.';
  $SupNum_g_footnote_text_Binomialkoeffizient   = 'Vgl. \cite{Pascal:TraiteDuTriangleArithmetique:1665} (Pascalsches Dreieck und Rekursionsregel der Binomialkoeffizienten). \\\\ Internet: \\\\ Vgl. \cite{wiki:Binomialkoeffizient:2023}.';
  $SupNum_g_footnote_text_CauchyProduktformel   = 'Vgl. \cite{Cauchy:AlgebraischeAnalysis:1885}. \\\\ Internet: \\\\ Vgl. \cite{wiki:CauchyProduktformel:2024}.';
  $SupNum_g_footnote_text_DedekindscherSchnitt  = 'Vgl. \cite{Dedekind:StetigkeitUndIrrationaleZahlen:1872}, § 4 Schöpfung der irrationalen Zahlen, S. 19–24. \\\\ Internet: \\\\ Vgl. \cite{wiki:DedekindscherSchnitt:2025}.';
  $SupNum_g_footnote_text_DifferentialMathematik = 'Vgl. \cite{Cauchy:AlgebraischeAnalysis:1885} (formale Grundlage der Infinitesimalrechnung). \\\\ Internet: \\\\ Vgl. \cite{wiki:DifferentialMathematik:2024}.';
  $SupNum_g_footnote_text_Differentialrechnung  = 'Vgl. \cite{Cauchy:AlgebraischeAnalysis:1885} (formale Grundlage der Infinitesimalrechnung). \\\\ Internet: \\\\ Vgl. \cite{wiki:Differentialrechnung:2024}.';
  $SupNum_g_footnote_text_Disjunkt              = 'Vgl. \cite{Cantor:BeitraegeZurBegruendungDerTransfinitenMengenlehre:1895}, § 1. Mächtigkeit oder Cardinalzahl, Gl. (2) (Vereinigungsmenge zweier Mengen \lm{ M } und \lm{ N }, die kein gemeinsames Element haben). \\\\ Internet: \\\\ Vgl. \cite{wiki:Disjunkt:2025}. \\\\ Vgl. \cite{wiki:DisjunkteVereinigung:2025}.';
  $SupNum_g_footnote_text_DurchRadikaleDarAlgZ  = 'Vgl. \cite{Abel:UnmoeglichkeitAlgebraischerGleichungen:1826}. \\\\ Internet: \\\\ Vgl. \cite{wiki:RadikalMathematik:2022}, Auflösung eines Polynoms durch Radikale.';
  $SupNum_g_footnote_text_DiffernetialNichtInfinitesimal = 'Vgl. \cite{Cauchy:ResumeDesLecons:1823} (das Differential \lm{ \mathrm{d} x } als beliebig gewählter endlicher Zuwachs \lm{ h }, nicht als infinitesimale Zahl). \\\\ Internet: \\\\ Vgl. \cite{wiki:Infinitesimalzahl:2026}, Infinitesimalrechnung.';
  $SupNum_g_footnote_text_ElliptischeKurve      = 'Vgl. \cite{Abel:RecherchesSurLesFonctionsElliptiques:1827} (Grundlegung der Theorie der elliptischen Funktionen). \\\\ Internet: \\\\ Vgl. \cite{wiki:ElliptischeKurve:2024}.';
  $SupNum_g_footnote_text_EulerscheZahl         = 'Vgl. \cite{Euler:EinleitungInDieAnalysisDesUnendlichen:1788}. \\\\ Vgl. \cite{Hilbert:UeberDieTranszendenzDerZahlenEUndPi:1893} (Beweis der Transzendenz von \lm{ \e }). \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Bischoff:WieWurdeDieEulerscheZahlEntdeckt:2024}. \\\\ Internet: \\\\ Vgl. \cite{wiki:EulerscheZahl:2023}.';
  $SupNum_g_footnote_text_Exponentialfunktion    = 'Vgl. \cite{Euler:EinleitungInDieAnalysisDesUnendlichen:1788} (Grundlegung der Exponentialfunktion und der Eulerschen Zahl \lm{ \e }; Limes-Definition \lm{ \e = \lim_{n \to \infty} *( 1 + \frac{1}{n} *)^{n} }). \\\\ Internet: \\\\ Vgl. \cite{wiki:Exponentialfunktion:2022}.';
  $SupNum_g_footnote_text_FundamentalsatzDerAnalysis = 'Vgl. \cite{Cauchy:AlgebraischeAnalysis:1885} (rigorose Grundlegung der Infinitesimalrechnung; formale Grundlage für den Fundamentalsatz der Analysis). \\\\ Internet: \\\\ Vgl. \cite{wiki:FundamentalsatzDerAnalysis:2025}.';
  $SupNum_g_footnote_text_FundamentalsatzDerAnalysisT1 = 'Vgl. \cite{Cauchy:AlgebraischeAnalysis:1885} (rigorose Grundlegung der Infinitesimalrechnung; formale Grundlage für den Fundamentalsatz der Analysis). \\\\ Internet: \\\\ Vgl. \cite{wiki:FundamentalsatzDerAnalysis:2025}, Der Satz, Erster Teil; Beweis, Erster Teil.';
  $SupNum_g_footnote_text_FundamentalsatzDerArithmetik = 'Vgl. \cite{Lorenz:EuklidsElemente:1781}, Buch Ⅶ, Der 30. Satz (Primteiler eines Produkts), S. 129. \\\\ Vgl. \cite{Lorenz:EuklidsElemente:1781}, Buch Ⅸ, Der 14. Satz (eindeutige Primfaktorzerlegung), S. 157. \\\\ Internet: \\\\ Vgl. \cite{wiki:Primfaktorzerlegung:2022}, Fundamentalsatz der Arithmetik.';
  $SupNum_g_footnote_text_GanzAbgeschlossen     = 'Vgl. \cite{Krull:AllgemeineBewertungstheorie:1932}. \\\\ Internet: \\\\ Vgl. \cite{wiki:GanzesElement:2025}. \\\\ Vgl. \cite{wiki:IntegralElement:2025}. \\\\ Vgl. \cite{wiki:IntegrallyClosedDomain:2024}. \\\\ Vgl. \cite{wiki:NormalitaetKommutativeAlgebra:2022}.';
  $SupNum_g_footnote_text_GanzAbgeschlossenAlgZahlen = 'Vgl. \cite{LejeuneDirichlet:VorlesungenUeberZahlentheorie:1894}, Supplement Ⅺ, § 173 Ganze algebraische Zahlen, S. 524–531 (ganze algebraische Zahlen bilden einen ganz-abgeschlossenen Ring). \\\\ Internet: \\\\ Vgl. \cite{wiki:AlgebraischeZahl:2022}, Eigenschaften.';
  $SupNum_g_footnote_text_GanzesElement         = 'Vgl. \cite{LejeuneDirichlet:VorlesungenUeberZahlentheorie:1894}, Supplement Ⅺ, § 173 Ganze algebraische Zahlen, S. 524–531. \\\\ Internet: \\\\ Vgl. \cite{wiki:GanzesElement:2025}. \\\\ Vgl. \cite{wiki:IntegralElement:2025}.';
  $SupNum_g_footnote_text_Gaussklammer          = 'Vgl. \cite{Gauss:UntersuchungenUeberHoehereArithmetik:1889}. \\\\ Internet: \\\\ Vgl. \cite{wiki:AbrundungsfunktionUndAufrundungsfunktion:2022}.';
  $SupNum_g_footnote_text_GrenzwertFunktion     = 'Vgl. \cite{Cauchy:AlgebraischeAnalysis:1885}. \\\\ Internet: \\\\ Vgl. \cite{wiki:GrenzwertFunktion:2024}.';
  $SupNum_g_footnote_text_GeometrieZahlen       = 'Vgl. \cite{Minkowski:GeometrieDerZahlen:1896}.';
  $SupNum_g_footnote_text_GrosserFermatscherSatz = 'Vgl. \cite{Wiles:ModularEllipticCurvesAndFermatsLastTheorem:1995} (vollständiger Beweis des Großen Fermatschen Satzes). \\\\ Internet: \\\\ Vgl. \cite{wiki:GrosserFermatscherSatz:2025}.';
  $SupNum_g_footnote_text_HahnSeries            = 'Vgl. \cite{Hahn:UeberDieNichtarchimedischenGroessensysteme:1907}. \\\\ Internet: \\\\ Vgl. \cite{wiki:HahnSeries:2025}.';
  $SupNum_g_footnote_text_HyperreelleZahl       = 'Vgl. \cite{Robinson:NonStandardAnalysis:1966} (Begründung der Nichtstandard-Analysis mit hyperreellen Zahlen als rigorosem Fundament für Infinitesimalrechnung). \\\\ Internet: \\\\ Vgl. \cite{wiki:HyperreelleZahl:2025}.';
  $SupNum_g_footnote_text_Infinitesimalzahl     = 'Vgl. \cite{Leibniz:NovaMethodus:1684} (Einführung der Differentiale \lm{ \mathrm{d} x } als infinitesimale Größen). \\\\ Vgl. \cite{Cauchy:AlgebraischeAnalysis:1885}, Kapitel 2 (unendlich kleine Größen als Veränderliche mit dem Grenzwert Null). \\\\ Vgl. \cite{Robinson:NonStandardAnalysis:1966} (von null verschiedene infinitesimale Zahlen in den hyperreellen Zahlen). \\\\ Internet: \\\\ Vgl. \cite{wiki:Infinitesimalzahl:2026}.';
  $SupNum_g_footnote_text_IntegralityAndValuationRings = 'Vgl. \cite{Krull:AllgemeineBewertungstheorie:1932}. \\\\ Internet: \\\\ Vgl. \cite{wiki:IntegralityAndValuationRings:2011}.';
  $SupNum_g_footnote_text_Integralrechnung      = 'Vgl. \cite{Cauchy:AlgebraischeAnalysis:1885} (formale Grundlage der Infinitesimalrechnung). \\\\ Internet: \\\\ Vgl. \cite{wiki:Integralrechnung:2023}.';
  $SupNum_g_footnote_text_Primorial             = 'Vgl. \cite{Dubner:FactorialAndPrimorialPrimes:1987}. \\\\ Internet: \\\\ Vgl. \cite{wiki:Primorial:2015}.';
  $SupNum_g_footnote_text_PrimorialWikiWerte    = 'Vgl. \cite{wiki:Primorial:2015}, Eigenschaften, Grafik und Tabelle mit Beispielwerten.';
  $SupNum_g_footnote_text_PythagoreischesTripel = 'Vgl. \cite{Lorenz:EuklidsElemente:1781}, Buch Ⅰ, Der 47. Satz (Satz des Pythagoras), S. 23-24. \\\\ Vgl. \cite{Lorenz:EuklidsElemente:1781}, Buch Ⅹ, Der 28. Satz (Erzeugungsformel pythagoreischer Tripel), S. 188. \\\\ Internet: \\\\ Vgl. \cite{wiki:PythagoreischesTripel:2025}.';
  $SupNum_g_footnote_text_QuadratischePyramidalzahl = 'Vgl. \cite{Euler:EinleitungInDieAnalysisDesUnendlichen:1788} (Summation von Potenzen natürlicher Zahlen; enthält die Formel für die Summe der ersten \lm{ n } Quadratzahlen). \\\\ Internet: \\\\ Vgl. \cite{wiki:QuadratischePyramidalzahl:2021}. \\\\ Vgl. \cite{wiki:GaussscheSummenformel:2023}, Verwandte Summen.';
  $SupNum_g_footnote_text_KomplexeZahl          = 'Vgl. \cite{Euler:EinleitungInDieAnalysisDesUnendlichen:1788} (systematische Verwendung komplexer Zahlen und der eulerschen Formel \lm{ \e^{\i \varphi} = \cos \varphi + \i \sin \varphi }). \\\\ Internet: \\\\ Vgl. \cite{wiki:KomplexeZahl:2024}.';
  $SupNum_g_footnote_text_Kongruenz             = 'Vgl. \cite{Gauss:UntersuchungenUeberHoehereArithmetik:1889}, Erster Abschnitt (Von der Kongruenz der Zahlen überhaupt), Art. 1–4. \\\\ Internet: \\\\ Vgl. \cite{wiki:KongruenzZahlentheorie:2025}.';
  $SupNum_g_footnote_text_Kontinuumshypothese   = 'Vgl. \cite{Cantor:BeitraegeZurBegruendungDerTransfinitenMengenlehre:1895}. \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Wolchover:WieGrossIstDieUnendlichkeitDerReellenZahlen:2022}. \\\\ Internet: \\\\ Vgl. \cite{wiki:Kontinuumshypothese:2023}.';
  $SupNum_g_footnote_text_Kontinuumshypothese_Einfache = 'Vgl. \cite{Cantor:BeitraegeZurBegruendungDerTransfinitenMengenlehre:1895}. \\\\ Internet: \\\\ Vgl. \cite{wiki:Kontinuumshypothese:2023}, Aussage, Einfache Kontinuumshypothese.';
  $SupNum_g_footnote_text_Kreisteilungspolynom  = 'Vgl. \cite{Gauss:UntersuchungenUeberHoehereArithmetik:1889}, Siebenter Abschnitt (De aequationibus circuli), S. 397–448 (Kreisteilungspolynome und ihre Irreduzibilität). \\\\ Internet: \\\\ Vgl. \cite{wiki:Kreisteilungspolynom:2024}.';
  $SupNum_g_footnote_text_LanglandsProgramm     = 'Vgl. \cite{Langlands:ProblemsInAutomorphicForms:1970}. \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Bischoff:TausendSeitenBeweis:2025}. \\\\ Internet: \\\\ Vgl. \cite{wiki:LanglandsProgramm:2024}.';
  $SupNum_g_footnote_text_LexikographischeOrdnung = 'Vgl. \cite{Cantor:BeitraegeZurBegruendungDerTransfinitenMengenlehreII:1897}. \\\\ Internet: \\\\ Vgl. \cite{wiki:LexikographischeOrdnung:2023}. \\\\ Vgl. \cite{wiki:Stellenwertsystem:2024}, Lexikographische Ordnung.';
  $SupNum_g_footnote_text_Maechtigkeit          = 'Vgl. \cite{Cantor:BeitraegeZurBegruendungDerTransfinitenMengenlehre:1895}, § 1. Mächtigkeit oder Cardinalzahl, S. 481. \\\\ Internet: \\\\ Vgl. \cite{wiki:MaechtigkeitMathematik:2023}.';
  $SupNum_g_footnote_text_MittelwertsatzDerIntegralrechnung = 'Vgl. \cite{Cauchy:AlgebraischeAnalysis:1885} (Mittelwertsatz der Integralrechnung als Teil der rigorosen Infinitesimalrechnung). \\\\ Internet: \\\\ Vgl. \cite{wiki:MittelwertsatzDerIntegralrechnung:2024}.';
  $SupNum_g_footnote_text_Nichtstandardanalysis = 'Vgl. \cite{Robinson:NonStandardAnalysis:1966} (Begründung der Nichtstandard-Analysis). \\\\ Internet: \\\\ Vgl. \cite{wiki:Nichtstandardanalysis:2025}.';
  $SupNum_g_footnote_text_OmegaAnzahlNat        = 'Vgl. \cite{Cantor:BeitraegeZurBegruendungDerTransfinitenMengenlehre:1895}, § 7. Geordnete Mengen und ihre Ordnungstypen (ω als Ordnungstyp von \lm{ \mathbb{N} }). \\\\ Internet: \\\\ Vgl. \cite{wiki:Ordinalzahl:2021}, Topologische Eigenschaften.';
  $SupNum_g_footnote_text_Orthogonalitaet       = 'Vgl. \cite{Lorenz:EuklidsElemente:1781}, Buch Ⅰ, Def. 10 (rechter Winkel), Def. 11 (Senkrechte). \\\\ Internet: \\\\ Vgl. \cite{wiki:Orthogonalitaet:2025}.';
  $SupNum_g_footnote_text_PadischeBewertung     = 'Vgl. \cite{Hensel:NeueBegruendungDerTheorieDerAlgebraischenZahlen:1897}. \\\\ Vgl. \cite{Kuerschak:LimesbildungUndAllgemeineKoerpertheorie:1913}. \\\\ Internet: \\\\ Vgl. \cite{wiki:PAdischeZahl:2024}, Konstruktion, Analytische Konstruktion, Exponentenbewertung.';
  $SupNum_g_footnote_text_PadischeZahl          = 'Vgl. \cite{Hensel:NeueBegruendungDerTheorieDerAlgebraischenZahlen:1897}. \\\\ Internet: \\\\ Vgl. \cite{wiki:PAdischeZahl:2024}.';
  $SupNum_g_footnote_text_Paritaet              = 'Vgl. \cite{Lorenz:EuklidsElemente:1781}, Buch Ⅶ, Def. 6 (gerade Zahl), Def. 7 (ungerade Zahl). \\\\ Internet: \\\\ Vgl. \cite{wiki:ParitaetMathematik:2021}.';
  $SupNum_g_footnote_text_PfaffscheForm         = 'Vgl. \cite{Pfaff:MethodusGeneralis:1815} (Grundlegung der Theorie der Pfaffschen Differentialformen). \\\\ Internet: \\\\ Vgl. \cite{wiki:PfaffscheForm:2025}.';
  $SupNum_g_footnote_text_Polynomdivision       = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:Polynomdivision:2025}.';
  $SupNum_g_footnote_text_Primfaktorzerlegung   = 'Vgl. \cite{Lorenz:EuklidsElemente:1781}, Buch Ⅸ, Der 14. Satz (eindeutige Primfaktorzerlegung), S. 157. \\\\ Internet: \\\\ Vgl. \cite{wiki:Primfaktorzerlegung:2022}.';
  $SupNum_g_footnote_text_Primpolynom           = 'Vgl. \cite{Gauss:UntersuchungenUeberHoehereArithmetik:1889}, Siebenter Abschnitt, S. 397–448. \\\\ Vgl. \cite{LejeuneDirichlet:VorlesungenUeberZahlentheorie:1894}, Supplement Ⅺ, § 160 Zahlenkörper, S. 452–456. \\\\ Internet: \\\\ Vgl. \cite{wiki:IrreduziblesPolynom:2024}.';
  $SupNum_g_footnote_text_RationaleZahl         = 'Vgl. \cite{Lorenz:EuklidsElemente:1781}, Buch Ⅴ (Verhältnisse und Proportionen). \\\\ Vgl. \cite{Dedekind:StetigkeitUndIrrationaleZahlen:1872}, § 1: Eigenschaften der rationalen Zahlen. \\\\ Internet: \\\\ Vgl. \cite{wiki:RationaleZahl:2022}.';
  $SupNum_g_footnote_text_RationaleZahlDichtheit = '\color{*Bearb}{(Primärliteratur einfügen!)} \\\\ Internet: \\\\ Vgl. \cite{wiki:RationaleZahl:2022}, Eigenschaften.';
  $SupNum_g_footnote_text_RiemannschesIntegral  = 'Vgl. \cite{Riemann:UeberDieDarstellbarkeitEinerFunction:1867}, § 4 Ueber den Begriff eines bestimmten Integrals und den Umfang seiner Gültigkeit. \\\\ Internet: \\\\ Vgl. \cite{wiki:RiemannschesIntegral:2026}.';
  $SupNum_g_footnote_text_RiemannscheVermutung  = 'Vgl. \cite{Riemann:UeberDieAnzahlDerPrimzahlen:1859}. \\\\ Internet: \\\\ Vgl. \cite{wiki:RiemannscheVermutung:2023}.';
  $SupNum_g_footnote_text_Restklasse            = 'Vgl. \cite{Gauss:UntersuchungenUeberHoehereArithmetik:1889}, Erster Abschnitt (Von der Kongruenz der Zahlen überhaupt), Art. 2. \\\\ Internet: \\\\ Vgl. \cite{wiki:KongruenzZahlentheorie:2025}, Restklassen.';
  $SupNum_g_footnote_text_SatzDesEuklid         = 'Vgl. \cite{Lorenz:EuklidsElemente:1781}, Buch Ⅸ, Der 20. Satz, S. 160. \\\\ Internet: \\\\ Vgl. \cite{wiki:SatzDesEuklid:2023}.';
  $SupNum_g_footnote_text_Stellenwertsystem     = 'Vgl. \cite{Hahn:UeberDieNichtarchimedischenGroessensysteme:1907}, S. 601–655. \\\\ Internet: \\\\ Vgl. \cite{wiki:Stellenwertsystem:2024}.';
  $SupNum_g_footnote_text_Taylorreihe           = 'Vgl. \cite{Taylor:MethodusIncrementorum:1715} (Grundlegung der nach Taylor benannten Reihenentwicklung von Funktionen als Potenzreihe). \\\\ Vgl. \cite{Cauchy:AlgebraischeAnalysis:1885} (erste rigorose Konvergenztheorie der Taylorreihe). \\\\ Internet: \\\\ Vgl. \cite{wiki:Taylorreihe:2024}.';
  $SupNum_g_footnote_text_Teleskopsumme         = 'Vgl. \cite{Euler:EinleitungInDieAnalysisDesUnendlichen:1788} (systematische Verwendung von Teleskopsummen zur Auswertung von Reihen). \\\\ Internet: \\\\ Vgl. \cite{wiki:Teleskopsumme:2026}.';
  $SupNum_g_footnote_text_TranszendenteZahl     = 'Vgl. \cite{Cantor:UeberEineEigenschaftAllerAlgebraischenZahlen:1874}, S. 258–262. \\\\ Internet: \\\\ Vgl. \cite{wiki:TranszendenteZahl:2023}.';
  $SupNum_g_footnote_text_TranszendenteZahlEigenschaften = 'Vgl. \cite{Cantor:UeberEineEigenschaftAllerAlgebraischenZahlen:1874} (algebraische Zahlen sind abzählbar; Existenz transzendenter Zahlen). \\\\ Vgl. \cite{Hilbert:UeberDieTranszendenzDerZahlenEUndPi:1893} (Transzendenz von \lm{ \e } und \lm{ π }). \\\\ Internet: \\\\ Vgl. \cite{wiki:AlgebraischeZahl:2022}, Eigenschaften.';
  $SupNum_g_footnote_text_TranszendenteZahlUeberabzaehlbar = 'Vgl. \cite{Cantor:UeberEineEigenschaftAllerAlgebraischenZahlen:1874} (algebraische Zahlen sind abzählbar; da die reellen Zahlen überabzählbar sind, müssen transzendente Zahlen überabzählbar viele sein). \\\\ Internet: \\\\ Vgl. \cite{wiki:TranszendenteZahl:2023}, Überabzählbarkeit.';
  $SupNum_g_footnote_text_TraumDerSophomores    = 'Vgl. \cite{Bernoulli:PrincipiaCalculiExponentialium:1697} (Kalkül der Exponentialfunktionen x^x — Grundlage der Integral-Reihen-Identität). \\\\ Sekundärliteratur: \\\\ Vgl. \cite{Freistetter:WennMathematikZuSchoenIstUmWahrZuSein:2025}. \\\\ Internet: \\\\ Vgl. \cite{wiki:TraumDerSophomores:2024}.';
  $SupNum_g_footnote_text_Valuationsring        = 'Vgl. \cite{Kuerschak:LimesbildungUndAllgemeineKoerpertheorie:1913}. \\\\ Vgl. \cite{Krull:AllgemeineBewertungstheorie:1932}. \\\\ Internet: \\\\ Vgl. \cite{wiki:ValuationRing:2024}.';


  const fig_file_name = 'fig_file_name';
  const fig_alt_description = 'fig_alt_description';
  const width = 'width';
  const height = 'height';
  // const name = 'name';
  // const text = 'text';
  const figFileType = 'figFileType';
  const figPDF_is = 'figPDF_is';
  const figBigger_is = 'figBigger_is';
  const border = 'border';
  const source = 'source';

  $BiOrd_g_figure_ary_GanzeZahlenGerade         = array( fig_file_name => 'BO/ontologie-ganze-zahlen-v01', fig_alt_description => 'Ontologie der ganzen Zahlen', width => '600px', height => '290px', name => 'set local!',
                                                         text => 'Es erscheint zunächst erstaunlich, dass die Symmetrie der Existenz der endlichen ganzen Zahlen bei \lm{ -½ } liegt.'."\n".
                                                                 'Wenn wir etwas über die Struktur der Zahlen und damit des Zählens, auch mit Hilfe der Biordinalzahlen, nachdenken,'."\n".
                                                                 'was ich in der Grafik verbildlicht habe, dann erscheint dies doch in sich plausibel.'."\n".
                                                                 'Denn die Null gehört strukturell zu den positiven Zahlen und aus denen entstehen dann die negativen durch Verschiebung.'."\n".
                                                                 'Diese Asymmetrie spielt vermutlich unter anderem in der Riemannschen Vermutung eine Rolle, wie ich noch ergründen werde.'."\n".
                                                                 '');


  $FrQFT_g_figure_ary_Elapson                   = array( fig_file_name => 'Elapson_v05', fig_alt_description => 'Elapson (ep)', width => '514px', height => '327px', name => 'set local!',
                                                         text => 'Der Wirkunsquanten-String eines idealisierter Weise kreisförmigen Elapsons ist als elektromagnetisch unpolarisierter Prototyp des Photons zu verstehen.'."\n".
                                                                  'Als solcher ist das kreisförmige Elapson als Grundbaustein des Vakuums zu sehen und wird Vakuum-Elapson genannt.'."\n".
                                                                  'Eingezeichnet ist die helixförmige Spiralbahn der Wirkungsquanten, die sich durch das Existenzprinzip ergibt.'."\n".
                                                                  '\const{FrQFT_g_text_WQSWQMenge}'/*."\n".
                                                                  'Dabei ist die Rotationsebene immer senkrecht zur Bewegungsbahn orientiert.'."\n".
                                                                  'Im Falle eines relativ perfekten Kreises trägt das Elapson kein elektrisches Feld und entspricht'."\n".
                                                                  'somit nicht den von uns beobachteten Photonen. Es ist dann als idealisiertes Teilchen des Vakuums zu sehen.'."\n".
                                                                  'Ist das Elapson allerdings elliptisch verformt, so sind seine Wirkungsquanten unterschiedlich Dicht'."\n".
                                                                  'entlang des Ellipse angeordnet.'."\n".
                                                                  'Das hat dann ein rotierendes, elektromagnetisches Feld zur Folge.<span style="color: #FF0000;">(Verweis)</span><br>'."\n".
                                                                  'Die Bahngeschwindigkeit der Wirkungsquanten entlang der Helix entspricht der absoluten Zeit der Quantenmechanik.'."\n".
                                                                  'Die Bewegung des Elapsons im Raum (Translation) entspricht der von Ort zu Ort unterschiedlichen Lichtgeschwindigkeit der Allgemeinen'."\n".
                                                                  'Relativitätstheorie und somit ihrer variablen Zeit.'*/);

  //$FrQFT_g_figure_ary_ExistenzprinzipOhneStarr  = array( fig_file_name => 'Existenzprinzp_ohne_Starr_v03', fig_alt_description => 'Ohne Existenzprinzip starre Struktur', width => '700px', height => '234px', name => 'set local!',
  $FrQFT_g_figure_ary_ExistenzprinzipOhneStarr  = array( fig_file_name => 'Existenzprinzp_ohne_Starr_v03', fig_alt_description => 'Ohne Existenzprinzip starre Struktur', width => '660px', height => '221px', name => 'set local!',
                                                         text => 'Betrachtet man die Möglichkeiten, dass die gesamte Dynamik einer Struktur in ihrer äußeren Bewegung – nur geordnete Djet-Zeit – oder in ihrer inneren Bewegung – nur Neheh-Zeit – steckt, so erscheinen diese unrealistisch.'."\n".
                                                                  'Im Falle der rein äußeren Bewegung kann sich die Struktur zwar irgendwohin bewegen, aber sich niemals verändern.'."\n".
                                                                  'Im Falle der rein inneren Bewegung kann sich die Struktur überhaupt nicht im Raum bewegen und sich nur in stetig wiederholenden Prozessen befinden.');
  
  //$FrQFT_g_figure_ary_ExistenzprinzipOhneZerf   = array( fig_file_name => 'Existenzprinzp_ohne_Zerfall_v03', fig_alt_description => 'Ohne Existenzprinzip zerfallende Struktur', width => '700px', height => '234px', name => 'set local!',
  $FrQFT_g_figure_ary_ExistenzprinzipOhneZerf   = array( fig_file_name => 'Existenzprinzp_ohne_Zerfall_v03', fig_alt_description => 'Ohne Existenzprinzip zerfallende Struktur', width => '660px', height => '221px', name => 'set local!',
                                                         text => 'Ohne das Existenzprinzip und seine notwendige Wechselwirkung gibt es für eine Struktur, die aus Bestandteilen besteht, deren Bewegung chaotischer Djet-Zeit entspricht, keine Stabilität; also keine dauerhafte Existenz.'."\n".
                                                                  'Die denkbare Alternative, dass sich nichts bewegen würde, liefe auf eine unveränderliche, quasi tote Strutur hinaus.'."\n".
                                                                  'Das wäre in Bezug auf die Physik eine unsinnige Vorstellung.');
  
  //$FrQFT_g_figure_ary_GraviLeptonWirkung        = array( fig_file_name => 'Gravi_Lepton-Wirkung_v09', fig_alt_description => 'Gravitative Wirkung eines simplifizierten Leptons', width => '700px', height => '875px', name => 'set local',
  $FrQFT_g_figure_ary_GraviLeptonWirkung        = array( fig_file_name => 'FrQFT/Gravi_Lepton-Wirkung_v12', fig_alt_description => 'Graviradiation ei­nes sim­pli­fi­zier­ten Lep­to­nen-­Strings', width => '660px', height => '825px', name => 'set local',
                                                         text => 'Die Darstellung zeigt die graviradiative Wirkung eines simplifizierten Leptonen-Strings auf sein Umfeld.'."\n".
                                                                 'Jedes einzelne Wirkungsquant des Strings erzeugt ständig neue, virtuelle Wirkungsquanten, die ringförmig um den und'."\n".
                                                                 'senkrecht zum String abgestrahlt werden.'."\n".
                                                                 'Ihre Wirkung nimmt beim Abstand \lm{ r } zum String nur mit \lm{ \frac{ 1 }{ r } } ab.'."\n".
                                                                 'Bei doppelter Energie und Masse \lm{ m_{ele} } des Strings halbiert sich sein Radius \lm{ r_{ele} } und vervierfacht sich seine Wirkungsquanten-Dichte.'."\n".
                                                                 'Seine Graviradiation verdoppelt sich aber nur, weil die Länge \lm{ \Delta t_{vwq} } seiner abgestrahlten Impulse sich durch die doppelte Winkelgeschwindigkeit \lm{ \omega_{ele} }'."\n".
                                                                 'halbiert.');
  
  //$FrQFT_g_figure_ary_GraviLeptonLichtbahn      = array( fig_file_name => 'Gravi_Lepton-Lichtbahn_v08', fig_alt_description => 'Störung der Lichtbahn durch virtuelle Wirkungsquanten', width => '700px', height => '234px', name => 'set local',
  $FrQFT_g_figure_ary_GraviLeptonLichtbahn      = array( fig_file_name => 'FrQFT/Gravi_Lepton-Lichtbahn_v10', fig_alt_description => 'Störung der Lichtbahn durch virtuelle Wirkungsquanten', width => '660px', height => '221px', name => 'set local',
                                                         text => 'Die Darstellung zeigt, in Anlehnung an die entsprechenden Abbildungen von Giese,\footnote{\cite{Giese:TheOrigOfGravity2011}, Appendix C Variation in the Speed of Light, S. 19-22, hier Abbildungen C1, C2, C3, S. 20-21.}'."\n".
                                                                 'wie der Bewegungspfad eines vorbeifliegenden Photons durch die virtuellen Wirkungsquanten'."\n".
                                                                 'eines Elementarteilchens in eine wellige Form gezwungen wird.'."\n".
                                                                 'Dies verlangsamt die effektive Geschwindigkeit des Photons, und beugt schließlich auch seine Bahn.'."\n".
                                                                 'In der Analyse wird die Bewegungsbahn des Photons, in Bezug auf das'."\n".
                                                                 'Zentrum der Gravitationsquelle, in eine tangentiale und eine radiale Komponente zerlegt.'."\n".
                                                                 'Beide Komponenten erfahren eine unterschiedliche Bewegungsänderung.');
  
  $FrQFT_g_figure_ary_GraviMechanismus          = array( fig_file_name => 'Gravitation_Masse_v05', fig_alt_description => 'Gravitation zwischen Ruhemassen', width => '504px', height => '264px', name => 'set local',
                                                         text => 'Die beständige Beugung der lichtähnlichen Strukturen beziehungsweise der Wirkungsquanten eines Elementarteilchen-Strings in Richtung der anziehenden Masse'."\n".
                                                                 'führt dazu, dass der String in diese Richtung beschleunigt wird.');
  
  $FrQFT_g_figure_ary_GraviPhotonBeug           = array( fig_file_name => 'FrQFT/Gravitation_Photon-Beugung_v07', fig_alt_description => '(Photon-)Elapson-Beugung', width => '660px', height => '346px', name =>'set local',
                                                         text => 'Die von der Masse ausgesandten virtuellen Wirkungsquanten (Wirkungsquanten-Impulskegel als Störungswellen) verringern'."\n".
                                                                 'die Geschwindigkeit der Wirkungsquanten eines vorbeifliegenden Photons umso stärker,'."\n".
                                                                 'je näher sie der Masse sind. Dadurch verringert sich die Wellenlänge'."\n".
                                                                 '\lm{ \lambda_{innen} } des Photons auf der der Masse zugewandten Seite stärker'."\n".
                                                                 'als \lm{ \lambda_{außen} } auf der abgewandten Seite.'."\n".
                                                                 'Das Photon wird zur Masse hin gebeugt.');
  
  $FrQFT_g_figure_ary_GravitationspotMulti      = array( fig_file_name => 'FrQFT/Gravi-Potenzial-Multipol_v05', fig_alt_description => 'Mutlipoles, weiträumiges Gravitationspotenzial', width => '489px', height => '367px', name => 'set local!',
                                                         text => 'Die Grafik veranschaulicht schematisch die räumliche Verteilung der Wirkungsquanten-String-Dichte beziehungsweise die Elapsonen-Bahn-Dichte im multipolen, weiträumigen Gravitationspotenzial, bei sehr großen Massenansammlungen, wie Galaxien oder Galaxienhaufen.'."\n".
                                                                 'Das hier dargestellte Sandkastenmodell – jede Masse sitzt auf einem Haufen Sand respektive Vakuum-Energiedichte, wobei die Sand- oder Energiemenge insgesamt gleich bleibt – verdeutlicht, dass die Massen von Sphären – hier gestrichelte Linien – umgeben sind, wo die Sandhöhe immer noch der durchschnittlichen Höhe entspricht.'."\n".
                                                                 'Diese Sphären sind die Orte des kosmischen Beobachters, an denen die variable Lichtgeschwindigkeit im dreidimensionalen Raum der Lichtgeschwindigkeitskonstanten entspricht.'."\n".
                                                                 'Die Anhäufung der Energiedichte des Vakuums um große Massen herum und innerhalb ihrer Ansammlungen führt zu deren erhöhter Gravitation und so zum Phänomen der Dunklen Materie.');
  
  //$FrQFT_g_figure_ary_HeisenbUnschaerf          = array( fig_file_name => 'Heisenberg_Unschaerfe_v01', fig_alt_description => 'Abzählinterpretation der Heisenbergschen Unschärferelation', width => '700px', height => '234px', name => 'set local!',
  $FrQFT_g_figure_ary_HeisenbUnschaerf          = array( fig_file_name => 'Heisenberg_Unschaerfe_v01', fig_alt_description => 'Abzählinterpretation der Heisenbergschen Unschärferelation', width => '660px', height => '221px', name => 'set local!',
                                                         text => '\color{*Bearb}{(Grafik: Energiemessung und Wirkungsquant h erwähnen. Anzahl n. Beschriftung Messinstrument/Auge einpflegen. Die Iris grau färben. Messung 1 und Messung 2 drüber schreiben.)} Die Überzählung und die Unterzählung, welche für den maximalen positiven und negativen Fehler der dargestellten Energiemessung stehen, unterscheiden sich von der Feinstruktur des Elementarteilchens und vom Zeitinterval her im Prinzip beliebig gering.'."\n".
                                                                  'Die Zufälligkeit des Messbeginns und des Messendes entscheiden darüber, welcher Fehler bei der Messung der Energie \lm{ E = \frac{ n \cdot h }{ t } } auftritt.'."\n".
                                                                  'Der zufällig erscheinende Fehler kommt zustande, weil nicht vorhergesagt werden kann, welchen Zustand die Feinstruktur zum Beginn und zum Ende der Messung hat, und weil die Wirkungsquanten \lm{ h } eines Elementarteilchen-Strings prinzipiell nur digital, also nicht anteilig, gezählt werden können.'."\n".
                                                                  'Die Messgenauigkeit wird umso besser, je mehr Wirkungsquanten pro Zeit gezählt werden, denn dann fällt der Messfehler \lm{ \pm 1 \cdot h } im Verhältnis zur Gesamtzahl der Wirkungsquanten geringer aus.'."\n".
                                                                  'Eine genauere Messung kann folglich durch eine höhere Energie des Elementarteilchens – durch mehr Wirkungsquanten pro Zeit auf dem String – oder durch eine längere Messzeit erreicht werden.');
  
  $FrQFT_g_figure_ary_KosmosEuklid              = array( fig_file_name => 'FrQFT/Kosmos-euklidisch-flach-gebrochen_v04', fig_alt_description => 'Euklidisch flacher Kosmos mit Symmetriebruch', width => '660px', height => '224px', name => 'set local!',
                                                         text => 'Die Grafik zeigt schematisch die relative Wirkungsquanten-String-Dichte und Elapsonen-Bahn-Dichte im Kosmos (in umgekehrt proportionaler Darstellung und die Wirkungsquanten-String-Dichte ist mit dem Faktor \lm{ \sqrt{2} } versehen, damit die Kurven nicht zu sehr aufeinander fallen).'."\n".
                                                                 'Im symmetrischen Fall, ohne Gravitation, sind die Wirkungsquanten und Vakuum-Elapsonen sehr gleichmäßig im Raum verteilt, siehe gestrichelte Graphen.'."\n".
                                                                 'Gerät die Symmetrie aus der Balance, weil die Elementarteilchen sich zu großen Massen zusammenballen, dann sind die Wirkungsquanten und Vakuum-Elapsonen lokal asymmetrisch im Raum verteilt und die Gravitation kommt zum Vorschein, siehe durchgezogene Graphen.'."\n".
                                                                 'Weil Wirkungsquanten- und Elementarteilchen-Anzahlerhaltung gilt – zu den Elementarteilchen werden auch die Elapsonen gezählt –, ist in beiden Fällen der Raum im Durchschnitt euklidisch flach, so wie es in unserem Kosmos beobachtet wird.');
  
  /*$FrQFT_g_figure_ary_Lepton                    = array( fig_file_name => 'FrQFT/Leptonen-Struktur_3D_neu_v01_6-40fr-300ms-420x306px', figFileType => 'gif', figPDF_is => false, fig_alt_description => 'Leptonen-Modell, animiert', width => '420px', height => '306px', border => '1px', name => 'set local!',
                                                         text => 'Geladenes Lepton mit hypothetischen sechs wellenförmigen Phasen als Näherungsdarstellung. (In Bezug auf die festgelegte Konvention versehentlich ein Antiteilchen in Up-Orientierung.)'."\n".
                                                                  '\const{FrQFT_g_text_WQSWQMenge}');*/
  $FrQFT_g_figure_ary_Lepton_highRes            = array( fig_file_name => 'FrQFT/Leptonen-Struktur_3D-neu_v01_6-40fr-300ms-2272×1656', figFileType => 'gif', figPDF_is => false, figBigger_is => true, fig_alt_description => 'Leptonen-Modell, animiert', width => '420px', height => '306px', border => '1px', name => 'set local!',
                                                         text => 'Geladenes Lepton mit hypothetischen sechs wellenförmigen Phasen als Näherungsdarstellung. (In Bezug auf die festgelegte Konvention versehentlich ein Antiteilchen in Up-Orientierung.)'."\n".
                                                                  '\const{FrQFT_g_text_WQSWQMenge}');
  
  $FrQFT_g_figure_ary_LeptonELadung             = array( fig_file_name => 'Lepton_geladen_v09', fig_alt_description => 'Elektrisch geladenes Lepton', width => '660px', height => '353px', name => 'set local!',
                                                         text => '\color{*Bearb}{(Die Grafik enthält einen Rechenfehler und muss korrigiert werden! \lm{ r_{gr} } muss in \lm{ r_{wq} } umbenannt werden.)} Die Grafik zeigt die Struktur eines elektrisch geladenen Leptons mit hypothetischer Phasenzahl \lm{ n_{phase} = \frac{ n_{wel} }{ n_{polwel} } = \frac{ 6 }{ 1 } = 6 }.'."\n".
                                                                 'Die Wirkungsquanten eines Wirkungsquanten-Strings mit wechselnder Wirkungsquanten-Dichte bewegen sich auf einer doppelt geschachtelten, helixförmigen'."\n".
                                                                 'Spiralbahn um ein gemeinsames Rotationszentrum.'."\n".
                                                                 'In der gezeigten Struktur blinkt das Lepton mit der De-Broglie-Frequenz in einem Wechsel zwischen einer leicht positiven'."\n".
                                                                 'und einer stärker negativen Polarisation und damit elektrischen Ladung.'."\n".
                                                                 'Aus weitem Blickwinkel erscheint das Lepton im Mittel vornehmlich elektrisch negativ geladen, während von nahem die differenzierte'."\n".
                                                                 'Polarisation in ihrer zeitlichen Dynamik die elektroschwache Wechselwirkung erzeugt.'."\n".
                                                                 'Der Normradius \lm{ r_{0} } ist dabei die Bezugseinheit mit \lm{ r_{0} = \frac{ \hbar }{ m_{lep} \cdot c_{0} } }.');
  
  $FrQFT_g_figure_ary_LeptonENeutral            = array( fig_file_name => 'Lepton_neutral_v09', fig_alt_description => 'Elektrisch neutrales Lepton', width => '660px', height => '275px', name => 'set local!',
                                                         text => 'Die Grafik zeigt die Struktur eines elektrisch geladenen Leptons mit hypothetischer Phasenzahl \lm{ n_{phase} = \frac{ n_{wel} }{ n_{polwel} } = \frac{ 12 }{ 2 } = 6 }.'."\n".
                                                                 'Die Wirkungsquanten eines Wirkungsquanten-Strings mit wechselnder Wirkungsquanten-Dichte bewegen sich auf einer doppelt geschachtelten, helixförmigen'."\n".
                                                                 'Spiralbahn um ein gemeinsames Rotationszentrum.'."\n".
                                                                 'In der gezeigten Struktur blinkt das Lepton mit der De-Broglie-Frequenz in einem Wechsel zwischen einer positiven'."\n".
                                                                 'und einer gleich großen negativen Polarisation und ist damit ohne elektrische Ladung.'."\n".
                                                                 'Aus weitem Blickwinkel erscheint das Lepton im Mittel vornehmlich elektrisch neutral, während von nahem die differenzierte'."\n".
                                                                 'Polarisation in ihrer zeitlichen Dynamik die elektroschwache Wechselwirkung erzeugt.'."\n".
                                                                 'Der Normradius \lm{ r_{0} } ist dabei die Bezugseinheit mit \lm{ r_{0} = \frac{ \hbar }{ m_{lep} \cdot c_{0} } }.');
  
  $FrQFT_g_figure_ary_LeptonQuarkSpinAnti       = array( fig_file_name => 'FrQFT/Lepton-Quark-Spins-Anti-v09', fig_alt_description => 'Leptonen und Quarks - Verhältnis von Spins und Antiteilchen', width => '660px', height => '221px', name => 'set local',
                                                         text => 'Die Darstellung zeigt die räumlichen Verhältnisse des inneren Spins in Relation zum normalen, äußeren Spin in Bezug auf Teilchen und ihre Antiteilchen.'."\n".
                                                                 'Bemerkenswert ist dabei, dass alle Anti-Neutrinos den Teilchen und die Neutrinos den Antiteilchen zugeordnet sind.'."\n".
                                                                 'Die Vorzeichen und Orientierungen der Spins sind Konvention.');
  
  $FrQFT_g_figure_ary_LichtBewRaum              = array( fig_file_name => 'Gekruemmter_Licht-Bewegungsraum_v09', fig_alt_description => 'Gekrümmt erscheinender Licht-Bewegungsraum', width => '490px', height => '490px', name => 'set local!',
                                                         text => '\color{*Bearb}{(Grafik: Schwingungslinie in Spiralbahn umbenennen? Ruhemasse?)} Die variable Geschwindigkeit der Elapsonen, zu denen auch die Photonen gehören, installiert den'."\n".
                                                                  'Licht-Bewegungsraum im Vakuum des Kosmos mit der Eigenschaft variabler Dichte und variabler Gravitationsuhr.'."\n".
                                                                  'Unter der Annahme einer absolut konstanten Lichtgeschwindigkeit in der Allgemeinen Relativitätstheorie wird der Licht-Bewegungsraum zur gekrümmten, vierdimensionalen Raumzeit.'."\n".
                                                                  'Die eingezeichneten Helixspiralbahnen der Feinstruktur aus Wirkungsquanten zeigen, wie die Translationsbewegung – Einsteinsche Lichtgeschwindigkeit im dreidimensionalen Raum – nahe an der Masse abnimmt und die Rotationsbewegung zunimmt – die Photonen- und Vakuum-Elapsonen-Frequenz.');

  $FrQFT_g_figure_ary_Matrioschkas              = array( fig_file_name => 'Matrioschkas_IMG_1862', fig_alt_description => 'Matrioschkas', width => '433px', height => '224px',/* border => '1px',*/ name => 'set local!',
                                                         text => 'Ähnlich wie die Matrioschkas, sind die Kosmoi oder Schwarzen Löcher im Universum einander verschachtel.'."\n".
                                                                  'Nur das in jedem Kosmos mehrere Schwarze Löcher und damit auch Kosmoi enthalten sein können.');

  //$FrQFT_g_figure_ary_PhotonWQ                  = array( fig_file_name => 'Photon_zirkular_pol_v21', fig_alt_description => 'Elektromagnetisch zirkular polarisiertes Photon (ph)', width => '700px', height => '234px', name => 'set local!',
  $FrQFT_g_figure_ary_PhotonWQ                  = array( fig_file_name => 'Photon_zirkular_pol_v21', fig_alt_description => 'Elektromagnetisch zirkular polarisiertes Photon (ph)', width => '660px', height => '221px', name => 'set local!',
                                                         text => 'Der Wirkungsquanten-String eines elektromagnetisch zirkular polarisierten Photons besteht aus Wirkungsquanten, die auf elliptischen Bahnen um sein Zentrum kreisen.'."\n".
                                                                  'Die elliptische Bahn jedes Wirkungsquants hat dabei einen anderen Winkel.'."\n".
                                                                  'Die elektromagnetische Polarisation rotiert entgegengesetzt zu den Wirkungsquanten.');
  //$FrQFT_g_figure_ary_PhotonFT                  = array( fig_file_name => 'Photon_zirkular_pol_v21', fig_alt_description => 'Elektromagnetisch zirkular polarisiertes Photon (ph)', width => '700px', height => '234px', name => 'set local!',
  $FrQFT_g_figure_ary_PhotonFT                  = array( fig_file_name => 'Photon_zirkular_pol_v21', fig_alt_description => 'Elektromagnetisch zirkular polarisiertes Photon (ph)', width => '660px', height => '221px', name => 'set local!',
                                                         text => 'Der Fundamentalteilchen-String eines elektromagnetisch zirkular polarisierten Photons besteht aus Fundamentalteilchen, die auf elliptischen Bahnen um ihr Zentrum kreisen.'."\n".
                                                                  'Die elliptische Bahn jedes Fundamentalteilchens hat dabei einen anderen Winkel.'."\n".
                                                                  'Die elektromagnetische Polarisation rotiert entgegengesetzt zu den Fundamentalteilchen.');
  
  $FrQFT_g_figure_ary_PoundRebkaSnider          = array( fig_file_name => 'Pound-Repka-Snider_Exp_v03', fig_alt_description => 'Pound-Repka-Snider-Experiment', width => '514px', height => '187px', name => 'set local!',
                                                         text => '\color{*Bearb}{(Grafik: Vermerken, das \lm{ v_{wq} } konstant ist und der erhöhten LG entspricht! \lm{ v_{wq} = } Pythagoras hinschreiben.)} Die Darstellung zeigt, unter welchen Bedingungen das Pound-Rebka-Snider-Experiment mit der Quanten-Fluss-Theorie zusammenfällt.'."\n".
                                                                  'Der Wirkungsquanten-Geschwindigkeitsvektor – am Kreismittelpunkt ansetzend – stellt die Geschwindigkeitseigenschaft der drei Lichtgeschwindigkeiten – Einsteinsche Lichtgeschwindigkeit, Rotations-Lichtgeschwindigkeit und erhöhte Lichtgeschwindigkeit – dar.');
  
  $FrQFT_g_figure_ary_QuarkProton               = array( fig_file_name => 'FrQFT/Quark-Proton-v01', fig_alt_description => 'Protonen und Neutron - Aufbau aus Quarks', width => '660px', height => '221px', name => 'set local',
                                                         text => 'Protonen und Neutron bestehen aus Teil-Strings von Leptonen, die wir Quarks nennen.'."\n".
                                                                 'Nach dieser Idee sind die Wirkungsquanten-Strings der Teil-Leptonen über Teil-Strings von Vakuum-Photonen, den Gluonen, verbunden.'."\n".
                                                                 'Alle Strings zusammen haben eine Farbladung von Weiß, weil sich ihre Auslenkungen von den Rotationszentren ihrer Lichtbahnen zu Weiß zusammensetzen.');
  
  // $FrQFT_g_figure_ary_RelatDichte               = array( fig_file_name => 'Elapson-Graviton-Dicht_v04', fig_alt_description => 'Relation der Wirkungsquanten-String- zur Elapsonen-bahn-Dichte', width => '700px', height => '237px', name => 'set local!',
  $FrQFT_g_figure_ary_RelatDichte               = array( fig_file_name => 'Elapson-Graviton-Dicht_v04', fig_alt_description => 'Relation der Wirkungsquanten-String- zur Elapsonen-bahn-Dichte', width => '660px', height => '223px', name => 'set local!',
                                                         text => '\color{*Bearb}{(Die y-Achse entspricht dem Alterungsfaktor Alpha. Mit Gleichheitszeichen eintragen? • Ist die Bezeichnung Ereignishorizont wirklich zutreffend? Es ist nicht so einer wie in der ART. Übergangshorizont wäre vielleicht besser. (Siehe Artikel GEO 10/2014, "Wie schwarz ist Schwarz?", S. 130–144.) Die Bilddatei sollte nicht mehr den Namen Graviton tragen.)} Das Diagramm stellt auf der Horizontal-Achse den Kehrwert der relativen Wirkungsquanten-String-Dichte dar; je kleiner der Horizontal-Achswert, desto höher die Wirkungsquanten-Dichte.'."\n".
                                                                 'Die Vertikal-Achse hingegen stellt die entsprechende relative Elapsonen-Bahn-Dichte auch als Kehrwert dar, der nach Formel \jumpname[*FigDescr]{OM:FrQFT:ZeitAlterungFrequenz:Equ-RelatEpBDicht} dem absoluten Alterungsfaktor \lm{_{x}\alpha} entspricht; je kleiner der Vertikal-Achswert, desto höher die Elapsonen-Bahn-Dichte.'."\n".
                                                                 'Eine Zentrale Masse kann sich mit ihrem Mittelpunkt im Nullpunkt gedacht werden, wobei ein Schwarzes Loch am eingezeichneten Ereignishorizont seinen Schwarzschild-Radius hat.');
  
  $FrQFT_g_figure_ary_UnpolPhotFarb6Pol         = array( fig_file_name => 'FrQFT/Unpolarisiertes-Photon-Farbpolarisation-6polig-v01', fig_alt_description => 'Unpolarisiertes Photon, Farbpolarisation (6-polig)', width => '380px', height => '500px', name => 'set local!',
                                                         text => 'Das Kräftegleichgewicht der einfachsten räumlichen Struktur entspricht dem Krempenring eines Sombrero-Potentials.'."\n".
                                                                  'Der Symmetriebruch der die räumliche Struktur gebenden Auslenkung der Bewegung der Wirkungsquanten aus der Mitte auf den Ring wird hier symbolisch mit einer Farbpolarisation in der Ebene dargestellt.'."\n".
                                                                  'Die reinste und intensivste Farbe stellt den optimalen Abstand dar, in Bezug zu seiner Rotationsfrequenz.'."\n".
                                                                  'Zur Mitte hin werden die Farben unpolarisiert und neutral weiß.'."\n".
                                                                  'Nach außen gehen sie ins Graue bis hin zum Schwarz.'."\n".
                                                                  'Drei Grundfarben mit Komplementärfarben sind notwendig, dies in der Ebene zu veranschaulichen.'."\n".
                                                                  'Diese Struktur entspricht interessanterweise genau einem der vier sechseckigen Schnitte durch einen Kuboktaeder des Vektor-Gleichgewichts.'."\n".
                                                                  'Durch ihre Rotation wechseln die Wirkungsquanten ihre Farbpolarisation ständig.');
  
  $FrQFT_g_figure_ary_UnpolPhotFarb8Pol         = array( fig_file_name => 'FrQFT/Unpolarisiertes-Photon-Farbpolarisation-8polig-v01', fig_alt_description => 'Unpolarisiertes Photon, Farbpolarisation (8-polig)', width => '380px', height => '500px', name => 'set local!',
                                                         text => 'Hier ist das I Ging in der Xiantian-Anordnung anstatt durch die Yin-Yang-Linien durch Farben und Antifarben des Farbkreises dargestellt');
  
  $FrQFT_g_figure_ary_VakuumElapson             = array( fig_file_name => 'FrQFT/Vakuum-Elapson-String_v02-100fr-100ms-1280x720px', figFileType => 'gif', figPDF_is => false, figBigger_is => true, fig_alt_description => 'Vakuum-Elapson, animiert', width => '560px', height => '315px', border => '1px', name => 'set local!',
                                                         text => 'Die vereinfachende Animation zeigt, wie alle Wirkungsquanten eines Strings miteinander in Wechselwirkung stehen.'."\n".
                                                                  'Die Wechselwirkung zwischen allen Wirkungsquanten ist nur bei einer helixförmigen Spiralgeometrie ihrer Bahn möglich, wenn der String geschlossen ist.'."\n".
                                                                  '\const{FrQFT_g_text_WQSWQMenge}');
  
  $FrQFT_g_figure_ary_Wellenlaenge              = array( fig_file_name => 'Wellenlaenge_v02', fig_alt_description => 'Detektor- und Rotationswellenlänge', width => '514px', height => '187px', name => 'set local!',
                                                         text => 'Eine seitliche und eine frontale Projektion der Spiralbahn eines Wirkungsquants zeigen, wie die Rotationswellenlänge und die Detektorwellenlänge auseinander fallen, wenn starke Gravitation die Detektorwellenlänge halbiert.'."\n".
                                                                 'Es wird sichtbar, wie die Rotationsfrequenz dabei im Verhältnis zur Detektorfrequenz zunimmt, während die Rotationswellenlänge im Verhältnis zur Detektorwellenlänge abnimmt.');
  $FrQFT_g_figure_ary_Wellenlaenge_TextFrequenz =                'Unter Bedingungen, die nahe der Erde herrschen, sind Translation und Rotation der Helixspiralbahn nahezu gleich groß.'."\n".
                                                                 'Erhöht sich die Gravitation, dann wickelt sich die Bewegungsbahn der Wirkungsquanten enger auf.'."\n".
                                                                 'So ergibt sich eine höhere Rotationsgeschwindigkeit und die Frequenz der Elementarteilchen nimmt zu.';
  
  $FrQFT_g_figure_ary_WqBewRaum                 = array( fig_file_name => 'Wirkungsquanten-Bewegungsaum_v08', fig_alt_description => 'Wirkungsquanten-Bewegungsraum', width => '467px', height => '467px', name => 'set local!',
                                                         text => 'Die konstante Geschwindigkeit der Wirkungsquanten des Kosmos konstituiert die für die Quantenfeldtheorie'."\n".
                                                                  'notwendige grundlegende Zeit als Normaluhr.'."\n".
                                                                  'Die durch sie gegebene Gleichzeitigkeit ist für die Verschränkungphänomene unverzichtbar.');

  $FrQFT_g_figure_ary_WqSUnmoeg                 = array( fig_file_name => 'Wirkungsquanten-String_Unmoeg_v03', fig_alt_description => 'Wirkungsquanten-String: Unmögliche Konstellation', width => '438px', height => '369px', border => '1px', name => 'set local!',
                                                         text => 'Wirkungsquanten – hier rot dargestellt – strahlen ihre Wechselwirkung in Form einer Kegeloberfläche ab, die sich genau so schnell ausbreitet, wie sich die Wirkungsquanten bewegen.'."\n".
                                                                  'Beliebige, sich einigermaßen parallel oder hintereinander her bewegende Wirkungsquanten treten daher nur selten in Wechselwirkung.'."\n".
                                                                  'Dies kommt, weil sie sich im Allgemeinen nicht in der Wirkungskegeloberfläche der anderen Wirkungsquanten bewegen.'."\n".
                                                                  'Befindet sich ein solches Wirkungsquant doch einmal in der Wirkungskegeloberfläche eines anderen, so wird seine Bahn dadurch zum anderen gebeugt.'."\n".
                                                                  'Aus diesem Grund können sich in dieser Konstellation bewegende Wirkungsquanten auf Dauer keine stabilen, zusammenhängenden Systeme bilden.');

  $FrQFT_g_figure_ary_WqUngebroch               = array( fig_file_name => 'Wirkungsquant_ungebrochen_v01', fig_alt_description => 'Ungebrochenes Wirkungsquanten', width => '514px', height => '187px', name => 'set local!',
                                                         text => '\color{*Bearb}{(Überschrift: Ungebrochene Wirkungsquanten-Bahn? "wikelt" -> "wickelt")}'."\n".
                                                                  'Ein unbebrochenes Wirkungsquant bewegt sich auf einer symmetrisch geradlinigen Bahn.'."\n".
                                                                  'Es ist nicht abgelenkt durch Wechselwirkungen.');

  $FrQFT_g_iframe_ary_VakuumElapson             = array( source => $Glo_PathRel_back.'../share/animations/Light-Photon-3D.html?polarisation=0', width => '660px', height => '450px', name => 'set local',
                                                         text => 'Die Animation zeigt, wie alle Wirkungsquanten eines Strings miteinander in Wechselwirkung stehen.'."\n".
                                                                  'Die Wechselwirkung zwischen allen Wirkungsquanten ist nur bei einer helixförmigen Spiralgeometrie ihrer Bahn möglich, wenn der String geschlossen ist.'."\n".
                                                                  '\const{FrQFT_g_text_WQSWQMenge}'."\n",
                                                         print_image => $Glo_PathRel_back.'../share/images/FrQFT/Light-Photon-3D-unpolarisiert-print.png',
                                                         print_image_alt => 'Vakuum-Elapson, interaktive 3D-Animation');

  $FrQFT_g_iframe_ary_VakuumElapsonFT           = array( source => $Glo_PathRel_back.'../share/animations/Light-Photon-3D.html?polarisation=0', width => '660px', height => '450px', name => 'set local',
                                                         text => 'Die Animation zeigt eine wesentliche Grundstruktur der Elementarteilchen und des Vakuums.'."\n".
                                                                 'Die roten Punkte stehen hier für die Fundamentalteilchen.'."\n".
                                                                 'Das Nach-Vorne-Schrauben – der Gang oder die Translation der Helixspirale – steht für die Lichtgeschwindigkeit, die Alterung als Zeitbegriff der Relativitätstheorie.'."\n".
                                                                 'Die Gesamtbewegung der Fundamentalteilchen steht für die „neue“ Zeit, die jeder Veränderung zugrunde liegt.'."\n".
                                                                 'Diese Struktur kann als unpolarisiertes Vakuum-Photon verstanden werden.',
                                                         print_image => $Glo_PathRel_back.'../share/images/FrQFT/Light-Photon-3D-unpolarisiert-print.png',
                                                         print_image_alt => 'Vakuum-Elapson, interaktive 3D-Animation');

  $FrQFT_g_iframe_ary_PhotonWQ                  = array( source => $Glo_PathRel_back.'../share/animations/Light-Photon-3D.html', width => '660px', height => '450px', name => 'set local',
                                                         text => 'Die Animation zeigt, wie jedes Wirkungsquant auf einer eigenen, fest orientierten elliptischen Bahn um das Zentrum kreist.'."\n".
                                                                  'Da die Ellipsen der einzelnen Wirkungsquanten gegeneinander verdreht sind, ergibt ihre gemeinsame Bewegung die zirkulare Polarisation des Photons.'."\n".
                                                                  'Der Regler "Polarisation" erlaubt den stufenlosen Übergang zwischen einem unpolarisierten (kreisförmigen) und einem zirkular polarisierten (elliptischen) Wirkungsquanten-String.',
                                                         print_image => $Glo_PathRel_back.'../share/images/FrQFT/Light-Photon-3D-print.png',
                                                         print_image_alt => 'Helles Photon, interaktive 3D-Animation');

  $FrQFT_g_iframe_ary_PhotonFT                  = array( source => $Glo_PathRel_back.'../share/animations/Light-Photon-3D.html', width => '660px', height => '450px', name => 'set local',
                                                         text => 'Die Animation zeigt, wie jedes Fundamentalteilchen auf einer eigenen, fest orientierten elliptischen Bahn um das Zentrum kreist.'."\n".
                                                                  'Da die Ellipsen der einzelnen Fundamentalteilchen gegeneinander verdreht sind, ergibt ihre gemeinsame Bewegung die zirkulare Polarisation des Photons.'."\n".
                                                                  'Der Regler "Polarisation" erlaubt den stufenlosen Übergang zwischen einem unpolarisierten (kreisförmigen) und einem zirkular polarisierten (elliptischen) Fundamentalteilchen-String.',
                                                         print_image => $Glo_PathRel_back.'../share/images/FrQFT/Light-Photon-3D-print.png',
                                                         print_image_alt => 'Helles Photon, interaktive 3D-Animation');



  // alter Film $FrQFT_g_youtube_ary_Lepton                   = array( source => 'http://www.youtube.com/embed/SFW0iG_D28c?rel=0', width => '420px', height => '426px', name => 'OM:FrQFT:Elementarteilchen:Vid-Lepton',
  // #: Mit Loop. (Parameter siehe 'Tools_vX.php' funktion 'To_f_Paragraph' Parameter "$type = 'youtube'")
  // #!: Derzeit ungenutzt !!! Weil "$FrQFT_g_figure_ary_Lepton_highRes" in Verwendung.
  $FrQFT_g_youtube_ary_Lepton                   = array( video_title => 'FrQFT - Leptonen-String 3D, elektrisch geladen, 6-wellig neu v01_6', source => 'https://www.youtube-nocookie.com/embed/LsF93WgX9fE?rel=0&loop=1&playlist=LsF93WgX9fE', width => '420px', height => '307px'/* YouTube sagt 315px, was eine schwarze Kante oben und unten gibt */, name => 'set local',
                                                         text => 'Geladenes Lepton mit hypothetischen sechs wellenförmigen Phasen als Näherungsdarstellung. (In Bezug auf die festgelegte Konvention versehentlich ein Antiteilchen in Up-Orientierung.)'."\n".
                                                                  '\const{FrQFT_g_text_WQSWQMenge}');
  
  // ohne Loop $FrQFT_g_youtube_ary_VakuumElapson            = array( source => 'http://www.youtube.com/embed/XfNlH_aWhrE?rel=0', width => '560', height => '315', name => set local',
  // #: Mit Loop. (Parameter siehe 'Tools_vX.php' funktion 'To_f_Paragraph' Parameter "$type = 'youtube'")
  // #!: Derzeit ungenutzt !!! Weil "$FrQFT_g_figure_ary_VakuumElapson" in Verwendung.
  $FrQFT_g_youtube_ary_VakuumElapson            = array( video_title => 'FrQFT -- Vakuum-Elapsonen-String, mit Wirkungsquanten-Kegel v02', source => 'https://www.youtube-nocookie.com/embed/XfNlH_aWhrE?rel=0&loop=1&playlist=XfNlH_aWhrE', width => '560', height => '315', name => 'set local',
                                                         text => 'Der vereinfachende Film zeigt, wie alle Wirkungsquanten eines Strings miteinander in Wechselwirkung stehen.'."\n".
                                                                  'Die Wechselwirkung zwischen allen Wirkungsquanten ist nur bei einer helixförmigen Spiralgeometrie ihrer Bahn möglich, wenn der String geschlossen ist.'."\n".
                                                                  '\const{FrQFT_g_text_WQSWQMenge}');



  $NPYo_g_figure_ary_AchtsamkeitDracheSchlange   = array( fig_file_name => 'Naturphilosophie-Yoga/Achtsamkeit-Drache-Schlange-20211119-v01', figPDF_is => false, fig_alt_description => 'Der Care-Prozess oder Achtsamkeitsprozess als Unendlichkeit von Drache und Schlange', width => '440px', height => '302px', name => 'set local!',
                                                         text => 'Der männliche Drache – die Schlange mit Flügeln – und die weibliche Schlange stellen in diesem Bild'."\n".
                                                                  'die unendliche Schwingung zwischen der männlichen und weiblichen Seite der Dualität dar,'."\n".
                                                                  'die im Zentrum unseres Lebens steht.');
  
  $NPYo_g_figure_ary_AugeDesRa                   = array( fig_file_name => 'Naturphilosophie-Yoga/Auge-des-Ra-v01', fig_alt_description => 'Auge des Ra', width => '300px', height => '272px', name => 'set local!',
                                                         text => 'Hieroglyphe des Sonnengottes Ra (auch Re genannt). Männliches Prinzip, Djet-Zeit. \color{*Light}{\small{Lizenz: \jumpname{OM:nSOSp:Impressum:CopyrightLizenz:EyeOfHorus}}}');
  
  $NPYo_g_figure_ary_AugeDesHorus                = array( fig_file_name => 'Naturphilosophie-Yoga/Auge-des-Horus-v01', fig_alt_description => 'Auge des Horus', width => '300px', height => '272px', name => 'set local!',
                                                         text => 'Hieroglyphe des Himmelsgotts, später Königsgotts, Welten- oder Lichtgotts, Horus. Weibliches Prinzip, Neheh-Zeit. \color{*Light}{\small{Lizenz: \jumpname{OM:nSOSp:Impressum:CopyrightLizenz:EyeOfHorus}}}');
  
  $NPYo_g_figure_ary_Hermesstab                  = array( fig_file_name => 'Naturphilosophie-Yoga/Hermesstab-schwarzweisseFluegel-v01', fig_alt_description => 'Hermesstab', width => '380px', height => '500px', name => 'set local!',
                                                         text => '\color{*Bearb}{(Die Kugel sollte entsprechend der Zirbeldrüse die Form einer Zirbelnuss, eines Pinienzapfens, des Zapfens der Zirbelkiefer, bekommen, siehe Ordner Zirbeldrüse.)} Der Hermesstab mit seinen Flügeln steht für Heilung, Weisheit, und wie ich vermute für Erleuchtung und die Beflügelung der Seele und des Geistes durch ein polares Yin-Yang-Prinzip. Im Hermes Trismegistos kommt durch die Verschmelzung des griechischen Gottes Hermes mit dem ägyptischen Gott Thot auch das Wissen und die Philosophie in seine Bedeutung.');
  
  $NPYo_g_figure_ary_HerzChakraHerzkreisAtmung   = array( fig_file_name => 'Naturphilosophie-Yoga/Herz-Chakra-Herzkreislauf-Atmung-v01', fig_alt_description => 'Herz-Chakra, Herzkreislauf, Atmung', width => '380px', height => '500px', name => 'set local!',
                                                         text => 'Der Herzkreislauf ist das mehr unbewusste innere Care, die innere Versorgung, (weiblicher Aspekt) und die Atmung ist das mehr bewusste innere Care, mit Versorgungsbrücke nach Außen, (männlicher Aspekt).');
  
  $NPYo_g_figure_ary_HerzChakraShivaShakti       = array( fig_file_name => 'Naturphilosophie-Yoga/Herz-Chakra-Shiva-Shakti-v01', fig_alt_description => 'Herz-Chakra, Shiva-Shakti', width => '380px', height => '500px', name => 'set local!',
                                                         text => '\color{*Bearb}{(In Arbeit …)}');
  
  $NPYo_g_figure_ary_IGingXiantian               = array( fig_file_name => 'Naturphilosophie-Yoga/I-Ging-Xiantian-Anordnung-v01', fig_alt_description => 'Das Yin und Yang oder Taijitu', width => '380px', height => '500px', name => 'set local!',
                                                         text => 'Das I Ging in dieser Anordnung beschreibt eine Raum aufspannende Polarisation in einer Ebene.'."\n".
                                                                  'Die sich jeweils gegenüberliegenden Gegenpole haben sich quasi im Zentrum des Rings getrennt und sich in die Entgegengesetzte Raumrichtung bewegt.'."\n".
                                                                  'Dabei greifen sie Raum oder Fläche, wie hier dargestellt.');
  
  $NPYo_g_figure_ary_DunkelheitZuLicht     = array( fig_file_name => 'Naturphilosophie-Yoga/Phoenix-aus-der-Asche-v01', fig_alt_description => 'Phoenix aus der Asche', width => '660px', height => '600px', name => 'set local!',
                                                         text => '\color{*Bearb}{(In Arbeit …)}');
  
  $NPYo_g_figure_ary_LebenDesHorusAsklepiosstab  = array( fig_file_name => 'Naturphilosophie-Yoga/Leben-des-Horus-Asklepiosstab-v02', fig_alt_description => 'Leben des Horus mit Asklepiosstab', width => '660px', height => '600px', name => 'set local!',
                                                         text => 'Abbild des Lebens, das in vergleichbarer Form in altägyptischen Darstellungen zu finden ist. Hier in einer von mir modernisierten Variante mit Äskulap- oder Asklepiosstab, um einen Bezug zur heutigen Medizin, und auch zum Kundalini-Prozess des Tantra und Yoga, herzustellen. \color{*Light}{\small{Lizenz: \jumpname{OM:nSOSp:Impressum:CopyrightLizenz:EyeOfHorus}}}');
  
  $NPYo_g_figure_ary_LebenDesHorusHermesstab     = array( fig_file_name => 'Naturphilosophie-Yoga/Leben-des-Horus-Hermesstab-v02', fig_alt_description => 'Leben des Horus mit Hermesstab', width => '660px', height => '600px', name => 'set local!',
                                                         text => $NPYo_g_text_LebenDesHorusHermesstab_Orig);
  
  $NPYo_g_figure_ary_SymbolYinYangKoerperSeeleExistenz =
                                                  array( fig_file_name => 'Naturphilosophie-Yoga/Yin_und_Yang_der_Koerper_Seele_Existenz_v03', figPDF_is => false, fig_alt_description => 'Yin und Yang der Körper-Seele-Existenz', width => '284px', height => '379px', name => 'set local!',
                                                         text => 'Das transzendente Symbol für das Naturphilosophie-Yoga: Yin und Yang der Körper-Seele-Existenz'."\n".
                                                                  'als Dualismus von Djet und Neheh.');
  
  $NPYo_g_figure_ary_PhoenixAusDerAsche         = array( fig_file_name => 'Naturphilosophie-Yoga/Phoenix-aus-der-Asche-fuer-Tom-20220705-v02', figPDF_is => false, fig_alt_description => 'Phönix aus der Asche – Bewusstsein und Unterbewusstsein', width => '284px', height => '389px', name => 'set local!',
                                                         text => 'Der Phönix aus der Asche des Naturphilosophie-Yoga: Die Hoffnung im Yin und Yang als fraktaler Dualismus von Bewusstsein und Unterbewusstsein.');
  
  $NPYo_g_figure_ary_YinYang                    = array( fig_file_name => 'Naturphilosophie-Yoga/Yin-Yang-Taijitu-v01', fig_alt_description => 'Das Yin und Yang oder Taijitu', width => '380px', height => '500px', name => 'set local!',
                                                         text => 'Das Taijitu oder Yin-Yang-Symbol veranschaulicht, dass das Dao eine Einheit hervorbringt, die aus dynamischen Gegensätzen besteht.'."\n".
                                                                  'Durch die dynamischen Gegensätze entsteht die Welt und ihre Natur, die uns Menschen beinhaltet.');
  
  $NPYo_g_figure_ary_WeltenachseHimmelsrotationZeitfaden = array( fig_file_name => 'Naturphilosophie-Yoga/Weltenachse-Himmelsrotation-Zeitfaden_v01', figFileType => 'svg', figPDF_is => false, figBigger_is => true, fig_alt_description => 'Weltenbaum als ruhende Achse, um die der Himmel rotiert, mit Zeitfaden und den drei Nornen Urd, Verdandi und Skuld', width => '660px', height => '505px', name => 'set local!',
                                                         text => 'Schematische Darstellung der Grundidee: Der Weltenbaum steht als ruhende Achse unter dem Himmelspol, der Himmel rotiert um ihn, und aus der Drehung entsteht der Zeitfaden, den die drei Nornen Urd, Verdandi und Skuld spinnen.'."\n".
                                                                 'Quelle: Schaubild nach meiner Eingebung, mit ChatGPT erstellt; ohne externe Bildquelle.');

  $NPYo_g_figure_ary_SternspurenUmPolaris       = array( fig_file_name => 'Naturphilosophie-Yoga/Sternspuren-um-Polaris_v01', figPDF_is => false, figBigger_is => true, fig_alt_description => 'Konzentrische Sternspuren um den Himmelsnordpol bei Polaris', width => '500px', height => '498px', name => 'set local!',
                                                         text => 'Sternspuren um Polaris, Langzeitbelichtung von über sieben Stunden, Nord-Arizona, 1982.'."\n".
                                                                 'Fotograf: LCGS Russ. Quelle: \jump[https://commons.wikimedia.org/wiki/File:Circumpolar_AZ81.jpg][][_blank]{}{Wikimedia Commons, Circumpolar AZ81.jpg}.'."\n".
                                                                 'Lizenz: \jump[https://creativecommons.org/licenses/by-sa/3.0/][][_blank]{}{CC BY-SA 3.0}. Verkleinerte Wiedergabe.');

  $NPYo_g_figure_ary_SternspurenUeberBaeumen    = array( fig_file_name => 'Naturphilosophie-Yoga/Sternspuren-ueber-Baeumen_v01', figPDF_is => false, figBigger_is => true, fig_alt_description => 'Sternspuren über Bäumen', width => '660px', height => '380px', name => 'set local!',
                                                         text => 'Sternspuren über Bäumen, 2016.'."\n".
                                                                 'Fotograf: Tom Mrazek. Quelle: \jump[https://commons.wikimedia.org/wiki/File:Star_Trails_(157221829).jpeg][][_blank]{}{Wikimedia Commons, Star Trails (157221829).jpeg}, ursprünglich 500px.'."\n".
                                                                 'Lizenz: \jump[https://creativecommons.org/licenses/by/3.0/][][_blank]{}{CC BY 3.0}. Verkleinerte Wiedergabe.');

  $NPYo_g_figure_ary_AngkorWatReliefMilchocean  = array( fig_file_name => 'Naturphilosophie-Yoga/Angkor-Wat-Relief-Milchocean_v01', figPDF_is => false, figBigger_is => true, fig_alt_description => 'Relief zum Quirlen des Milchoceans in Angkor Wat', width => '660px', height => '438px', name => 'set local!',
                                                         text => 'Ausschnitt aus dem Relief zum Quirlen des Milchoceans, Angkor Wat, Kambodscha.'."\n".
                                                                 'Fotograf: Jadamta, 2012. Quelle: \jump[https://commons.wikimedia.org/wiki/File:Angkor_Wat_-_Churning_of_the_Sea_of_Milk.JPG][][_blank]{}{Wikimedia Commons, Angkor Wat - Churning of the Sea of Milk.JPG}.'."\n".
                                                                 'Das Relief ist alt, die Fotografie ist nicht gemeinfrei. Lizenz der Fotografie: \jump[https://creativecommons.org/licenses/by-sa/3.0/][][_blank]{}{CC BY-SA 3.0}. Verkleinerte Wiedergabe.');

  $NPYo_g_figure_ary_SamudraManthanGouache      = array( fig_file_name => 'Naturphilosophie-Yoga/Samudra-Manthan-Gouache_v01', figPDF_is => false, figBigger_is => true, fig_alt_description => 'Historische indische Malerei zum Quirlen des Milchoceans', width => '660px', height => '447px', name => 'set local!',
                                                         text => 'The Churning of the Milky Ocean, indische Gouache auf Papier, Company School, um 1820.'."\n".
                                                                 'Quelle: \jump[https://www.britishmuseum.org/collection/object/A_2007-3005-7][][_blank]{}{British Museum, Objekt A_2007-3005-7}, über \jump[https://commons.wikimedia.org/wiki/File:The_Churning_of_the_Milky_Ocean.jpg][][_blank]{}{Wikimedia Commons, The Churning of the Milky Ocean.jpg}.'."\n".
                                                                 'Gemeinfrei laut Commons, gekennzeichnet mit der \jump[https://creativecommons.org/publicdomain/mark/1.0/][][_blank]{}{Public Domain Mark 1.0}; die Rechtslage für fotografische Reproduktionen kann je nach Land abweichen.');

  $NPYo_g_figure_ary_AngkorThomSuedtor          = array( fig_file_name => 'Naturphilosophie-Yoga/Angkor-Thom-Suedtor_v01', figPDF_is => false, figBigger_is => true, fig_alt_description => 'Dammweg am Südtor von Angkor Thom mit Devas und Asuras', width => '660px', height => '445px', name => 'set local!',
                                                         text => 'Dammweg am Südtor von Angkor Thom mit den Devas auf der einen und den Asuras auf der anderen Seite.'."\n".
                                                                 'Fotograf: Dennis G. Jarvis (archer10), 2009. Quelle: \jump[https://commons.wikimedia.org/wiki/File:Devas_line_up_opposite_to_Asuras_in_Angkor_Thom_Hindu_temple_complex.jpg][][_blank]{}{Wikimedia Commons, Devas line up opposite to Asuras in Angkor Thom Hindu temple complex.jpg}, ursprünglich \jump[https://www.flickr.com/photos/22490717@N02/3595016972][][_blank]{}{Flickr}.'."\n".
                                                                 'Lizenz: \jump[https://creativecommons.org/licenses/by-sa/2.0/][][_blank]{}{CC BY-SA 2.0}. Verkleinerte Wiedergabe.');

  $NPYo_g_figure_ary_BayonTempel                = array( fig_file_name => 'Naturphilosophie-Yoga/Bayon-Tempel_v01', figPDF_is => false, figBigger_is => true, fig_alt_description => 'Außenansicht des Bayon-Tempels in Angkor Thom', width => '660px', height => '495px', name => 'set local!',
                                                         text => 'Außenansicht des Bayon-Tempels im Zentrum von Angkor Thom.'."\n".
                                                                 'Fotograf: KhalidAlzeyoudi, 2025. Quelle: \jump[https://commons.wikimedia.org/wiki/File:Bayon_Temple_Exterior_View.jpg][][_blank]{}{Wikimedia Commons, Bayon Temple Exterior View.jpg}.'."\n".
                                                                 'Der Gemeinfreiheit gewidmet: \jump[https://creativecommons.org/publicdomain/zero/1.0/][][_blank]{}{CC0 1.0}. Verkleinerte Wiedergabe.');

  $NPYo_g_figure_ary_PolhoeheBreitengrad = array( fig_file_name => 'Naturphilosophie-Yoga/Polhoehe-Breitengrad_v01', figFileType => 'svg', figPDF_is => false, figBigger_is => true, fig_alt_description => 'Die Höhe des Himmelsnordpols an vier geografischen Breitengraden', width => '660px', height => '193px', name => 'set local!',
                                                         text => 'Schematische Darstellung der Polhöhe: Am Nordpol ist die Himmelsachse senkrecht, bei 60° nördlicher Breite steht sie 60° über dem Nordhorizont, in Gizeh etwa 30°, am Äquator 0°.'."\n".
                                                                 'Quelle: Schaubild nach meiner Beobachtung, mit ChatGPT erstellt; ohne externe Bildquelle.');

  $NPYo_g_figure_ary_NornenThoma = array( fig_file_name => 'Naturphilosophie-Yoga/Nornen-Thoma-1889_v01', figFileType => 'png', figPDF_is => false, figBigger_is => true, fig_alt_description => 'Die drei Nornen von Hans Thoma', width => '400px', height => '518px', name => 'set local!',
                                                         text => 'Hans Thoma (1839–1924): „Die Nornen“, 1889. Künstlerische Interpretation des 19. Jahrhunderts.'."\n".
                                                                 'Quelle: \jump[https://www.kunsthalle-karlsruhe.de/kunstwerke/Hans-Thoma/Die-Nornen/DDBF7146462DF22C5213DBAC3C427289/][][_blank]{}{Staatliche Kunsthalle Karlsruhe}, über \jump[https://commons.wikimedia.org/wiki/File:Hans_Thoma_-_Die_Nornen_(1889)_-_Staatliche_Kunsthalle_Karlsruhe.jpg][][_blank]{}{Wikimedia Commons}.'."\n".
                                                                 'Gemälde gemeinfrei; die digitale Reproduktion ist laut Commons ebenfalls gemeinfrei, gekennzeichnet mit der \jump[https://creativecommons.org/publicdomain/mark/1.0/][][_blank]{}{Public Domain Mark 1.0}. Verkleinerte Wiedergabe.');

  $NPYo_g_figure_ary_MilchstrasseParanalESO = array( fig_file_name => 'Naturphilosophie-Yoga/Milchstrasse-Paranal-ESO_v01', figFileType => 'png', figPDF_is => false, figBigger_is => true, fig_alt_description => 'Das Band der Milchstraße als Bogen über dem Paranal-Observatorium', width => '660px', height => '201px', name => 'set local!',
                                                         text => '„Panorama of the Southern Sky“: die Milchstraße als Bogen über dem Paranal-Observatorium in Chile, Panorama aus mehreren Aufnahmen.'."\n".
                                                                 'Bildnachweis: ESO/H.H. Heyer. Quelle: \jump[https://www.eso.org/public/images/vlt-mw-potw/][][_blank]{}{ESO, Panorama of the Southern Sky}, über \jump[https://commons.wikimedia.org/wiki/File:Panorama_of_the_Southern_Sky.jpg][][_blank]{}{Wikimedia Commons}.'."\n".
                                                                 'Nicht gemeinfrei; Lizenz: \jump[https://creativecommons.org/licenses/by/4.0/][][_blank]{}{CC BY 4.0}. Verkleinerte Wiedergabe.');

  $NPYo_g_figure_ary_PalenqueBlaetterkreuztempel = array( fig_file_name => 'Naturphilosophie-Yoga/Palenque-Blaetterkreuztempel_v01', figPDF_is => false, figBigger_is => true, fig_alt_description => 'Weltbaum-Motiv im Tempel des Blätterkreuzes in Palenque', width => '660px', height => '440px', name => 'set local!',
                                                         text => 'Zentralbild im Tempel des Blätterkreuzes, Palenque (Chiapas, Mexiko). Im Zentrum steht ein pflanzlich gestaltetes Weltbaum-Motiv.'."\n".
                                                                 'Fotograf: Anagoria, 31.12.2013. Quelle: \jump[https://commons.wikimedia.org/wiki/File:2013-12-31_Palenque_Kreuzgruppe_Blätterkreuztempel_Zentralbild_anagoria.JPG][][_blank]{}{Wikimedia Commons}. Ikonografische Einordnung: \jump[https://research.famsi.org/schele_list.php?num_pages=14&rowstart=30&search=tablet&tab=schele&title=Schele+Drawing+Collection][][_blank]{}{FAMSI, Schele Drawing Collection}.'."\n".
                                                                 'Nicht gemeinfrei; Lizenz: \jump[https://creativecommons.org/licenses/by/3.0/][][_blank]{}{CC BY 3.0}. Verkleinerte Wiedergabe.');

  $NPYo_g_figure_ary_GizehCheopsPyramide = array( fig_file_name => 'Naturphilosophie-Yoga/Gizeh-Cheops-Pyramide_v01', figPDF_is => false, figBigger_is => true, fig_alt_description => 'Die Cheops-Pyramide in Gizeh', width => '660px', height => '413px', name => 'set local!',
                                                         text => 'Die Große Pyramide (Cheops-Pyramide) in Gizeh, Ägypten.'."\n".
                                                                 'Fotograf: kallerna, 2010. Quelle: \jump[https://commons.wikimedia.org/wiki/File:Great_Pyramid_of_Giza.jpg][][_blank]{}{Wikimedia Commons, Great Pyramid of Giza.jpg}.'."\n".
                                                                 'Nicht gemeinfrei; Lizenz: \jump[https://creativecommons.org/licenses/by-sa/3.0/][][_blank]{}{CC BY-SA 3.0}. Verkleinerte Wiedergabe.');

  $NPYo_g_figure_ary_DjedAmulettMet = array( fig_file_name => 'Naturphilosophie-Yoga/Djed-Amulett-Met_v01', figFileType => 'png', figPDF_is => false, figBigger_is => true, fig_alt_description => 'Altägyptisches Djed-Pfeiler-Amulett', width => '320px', height => '431px', name => 'set local!',
                                                         text => 'Djed-Pfeiler-Amulett, Fayence, 664–332 vor Christus, Inventarnummer 34.6.2.'."\n".
                                                                 'Quelle: \jump[https://www.metmuseum.org/art/collection/search/550987][][_blank]{}{The Metropolitan Museum of Art, Amulet: Djed Column}, über \jump[https://commons.wikimedia.org/wiki/File:Amulet-_Djed_Column_MET_DP279158.jpg][][_blank]{}{Wikimedia Commons}.'."\n".
                                                                 'Open Access, der Gemeinfreiheit gewidmet: \jump[https://creativecommons.org/publicdomain/zero/1.0/][][_blank]{}{CC0 1.0}. Verkleinerte Wiedergabe.');

  $NPYo_g_figure_ary_AbydosSethosDjed = array( fig_file_name => 'Naturphilosophie-Yoga/Abydos-Sethos-Djed_v01', figPDF_is => false, figBigger_is => true, fig_alt_description => 'Sethos I. richtet den Djed-Pfeiler auf', width => '400px', height => '494px', name => 'set local!',
                                                         text => 'Relief der Aufrichtung des Djed-Pfeilers durch Sethos I. vor Isis, Tempel von Abydos.'."\n".
                                                                 'Fotograf: Olaf Tausch, 6.3.2011. Quelle: \jump[https://commons.wikimedia.org/wiki/File:Abydos_Tempelrelief_Sethos_I._20.JPG][][_blank]{}{Wikimedia Commons, Abydos Tempelrelief Sethos I. 20.JPG}.'."\n".
                                                                 'Nicht gemeinfrei; Lizenz: \jump[https://creativecommons.org/licenses/by/3.0/][][_blank]{}{CC BY 3.0}. Verkleinerte Wiedergabe.');

  $NPYo_g_youtube_ary_ChurningTheSeaOfMilk      = array( video_title => 'Churning The Sea of Milk? Samudra Manthan Revealed | Praveen Mohan', source => 'https://www.youtube-nocookie.com/embed/Bu9vjNj1sqQ?si=3YDi1CNr3oeqSfWs', width => '560', height => '315'/* YouTube sagt 315px, was eine schwarze Kante oben und unten gibt */, name => 'set local',
                                                         text => '›Churning the sea of milk‹ meint ›Das Milchmeer umrühren‹ oder ›Den Milchocean quirlen‹.'."\n".
                                                                   'Dies ist eine zentrale hinduistische Legende, bei der Götter (Devas) und Dämonen (Asuras) gemeinsam den kosmischen Ozean aufwirbelten, um den Nektar der Unsterblichkeit (Amrita) zu gewinnen.'."\n".
                                                                   'Dafür verwendeten sie den Berg Mandara als Quirlstab und die Schlangenkönigin Vasuki als Quirlseil.'."\n".
                                                                   'Während dieses Prozesses entstanden zahlreiche Wunderwesen und Schätze, darunter die Göttin Lakshmi, aber auch das tödliche Gift Halahala.'."\n".
                                                                   '');

  $NPYo_g_youtube_ary_TheChurningOfTheOceanOfMilk =
                                                  array( video_title => 'Ayurveda-the Churning of the Ocean of Milk', source => 'https://www.youtube-nocookie.com/embed/MItyUwPAjLA?si=cXzh9t8tPMIjJCVp', width => '560', height => '315'/* YouTube sagt 315px, was eine schwarze Kante oben und unten gibt */, name => 'set local',
                                                         text => '›Ayurveda – the Churning of the Ocean of Milk‹ meint ›Ayurveda – Das Umrühren des Milchozeans‹.'."\n".
                                                                   'In diesem Video wird das ›Umrühren des Milchozeans‹ als mythologischer Ursprung des Ayurveda, und damit des Lebens und der Heilung, beschrieben.'."\n".
                                                                   '');

  $NPYo_g_youtube_ary_TheStoryOfSamudraManthan =
                                                  array( video_title => 'The Story of Samudra Manthan | Churning Of Ocean', source => 'https://www.youtube-nocookie.com/embed/BZYTAkkrgMY', width => '560', height => '315', name => 'set local',
                                                         text => 'Die Geschichte von ›Samudra Manthan‹, dem ›Umrühren des Milchozeans‹.'."\n".
                                                                   '');

  $NPYo_g_youtube_ary_SamudraManthanTrailer =
                                                  array( video_title => 'Trailer - Samudra Manthan (The Churning of the Ocean) by Kamal Swaroop', source => 'https://www.youtube-nocookie.com/embed/2A_qIvtBgRI', width => '560', height => '315', name => 'set local',
                                                         text => 'Trailer zu einem Dokumentarfilm von Kamal Swaroop über ›Samudra Manthan‹, das ›Umrühren des Milchozeans‹.'."\n".
                                                                   '');

  $NPYo_g_youtube_ary_ChurningSeaOfMilkGalleryAngkorWat =
                                                  array( video_title => 'Studying the Churning of the Sea of Milk Gallery at Angkor Wat', source => 'https://www.youtube-nocookie.com/embed/k_RNXQnOoPA', width => '560', height => '315', name => 'set local',
                                                         text => 'Der World Monuments Fund untersucht in Angkor Wat die Galerie mit dem Relief vom ›Umrühren des Milchozeans‹.'."\n".
                                                                   'Siehe auch die \jump[https://www.wmf.org/videos/studying-churning-sea-milk-gallery][][_blank]{}{Seite des World Monuments Fund}.'."\n".
                                                                   '');

  $NPYo_g_youtube_ary_ChurningMilkOceanEastGallery =
                                                  array( video_title => 'Churning the milk ocean on the south wing of the east gallery, Angkor Wat temple.', source => 'https://www.youtube-nocookie.com/embed/G9-AS8TLDRY', width => '560', height => '315', name => 'set local',
                                                         text => 'Dokumentarvideo über das ›Umrühren des Milchozeans‹ im Südflügel der Ostgalerie des Tempels Angkor Wat.'."\n".
                                                                   '');

  $NPYo_g_youtube_ary_ChurningOfTheSeaOfMilkChristinePage =
                                                  array( video_title => 'Churning of the Sea of Milk', source => 'https://www.youtube-nocookie.com/embed/M2uclY2mmdw', width => '560', height => '315', name => 'set local',
                                                         text => 'Video von Dr. Christine Page zum ›Umrühren des Milchozeans‹.'."\n".
                                                                   '');

  $NPYo_g_youtube_ary_SamudraManthanTeil1 =
                                                  array( video_title => 'Samudra Manthan Part 1: Battle for Immortality & The Rise of Divine KURMA Avatar', source => 'https://www.youtube-nocookie.com/embed/d1FI9nLDMJU', width => '560', height => '315', name => 'set local',
                                                         text => 'Teil 1 von 4: Der Kampf um die Unsterblichkeit und der Aufstieg des göttlichen Avatars Kurma.'."\n".
                                                                   'Gesprochen wird Hindi, mit deutschen und englischen Untertiteln. Die Reihe ist nach Angabe des Kanals mit künstlicher Intelligenz erstellt.'."\n".
                                                                   '');

  $NPYo_g_youtube_ary_SamudraManthanTeil2 =
                                                  array( video_title => 'Samudra Manthan Part 2: How Maa Tara Saved Mahadev from Halahal', source => 'https://www.youtube-nocookie.com/embed/2sShp3PNlYA', width => '560', height => '315', name => 'set local',
                                                         text => 'Teil 2 von 4: Wie Maa Tara Mahadev (Shiva) vor dem Gift Halahala rettet.'."\n".
                                                                   '');

  $NPYo_g_youtube_ary_SamudraManthanTeil3 =
                                                  array( video_title => 'Samudra Manthan Part 3: Cosmic Reunion of Lakshmi Narayan and Emergence of Ratnas', source => 'https://www.youtube-nocookie.com/embed/aZfh27Y3uVQ', width => '560', height => '315', name => 'set local',
                                                         text => 'Teil 3 von 4: Die Wiedervereinigung von Lakshmi und Narayana und das Erscheinen der Schätze (Ratnas).'."\n".
                                                                   '');

  $NPYo_g_youtube_ary_SamudraManthanTeil4 =
                                                  array( video_title => 'The Final Battle for Immortality: How Devas Got the Amrit?', source => 'https://www.youtube-nocookie.com/embed/8LUPxK2s4tY', width => '560', height => '315', name => 'set local',
                                                         text => 'Teil 4 von 4: Die Götter erhalten das Amrita, den Nektar der Unsterblichkeit, durch Vishnu in Gestalt der Mohini.'."\n".
                                                                   '');

  $NPYo_g_youtube_ary_HastDuShivaSchonEinmalSoGesehen =
                                                  array( video_title => 'Have you ever seen Shiva like this?🤯', source => 'https://www.youtube-nocookie.com/embed/stY3r0bUleI?si=iWhrbvjUEbNvl4uS', width => '315', height => '560'/* YouTube sagt 315px, was eine schwarze Kante oben und unten gibt */, name => 'set local',
                                                         text => 'Der Autor dieses Videos behauptet sogar, dass das englische Wort für Gott, also God oder G-O-D,'."\n".
                                                                   'im hinduistischen Verständnis für Generator, Operator und Destroyer steht.'."\n".
                                                                   '');
  
  $NPYo_g_youtube_ary_SecretSymbolOfShivaExposed =
                                                  array( video_title => 'Secret symbol of Shiva exposed!🕉️', source => 'https://www.youtube-nocookie.com/embed/CiIEwN6UVzE?si=tKqW57S_5-Wctgr0', width => '315', height => '560'/* YouTube sagt 315px, was eine schwarze Kante oben und unten gibt */, name => 'set local',
                                                         text => 'Schon Shiva erzählt uns vom Prinzip des Geschlechts, in dem er als Transformator seine weibliche Seite (vornehmlich die Gefühle)'."\n".
                                                                   'mit seiner männlichen (vornehmlich die Handlungen) in Einheit und Einklang bringt.'."\n".
                                                                   '');



  $NSOSA_g_youtube_ary_EinLebVerstaendnisYinYang =
                                                  array( video_title => 'Ein lebensnahes Verständnis von Yin und Yang, Sonne und Mond, dem Prinzip des Geschlechts', video_image => $Glo_PathRel_back.'../share/images/YouTube/Vortrag-Yin-Yang-Sonne-Mond-Prinzip-des-Geschlechts-Vorschaubild.jpg', source => 'https://www.youtube-nocookie.com/embed/JV0igRBnQUM?si=H5eGNBVYRx77pKBk', width => '560', height => '315'/* YouTube sagt 315px, was eine schwarze Kante oben und unten gibt */, name => 'set local',
                                                         text => 'Vortrag „Ein lebensnahes Verständnis von Yin und Yang, Sonne und Mond, dem Prinzip des Geschlechts“'."\n".
                                                                   'in der \jump[https://menschlichwirtschaften.de/akademie/]{}{Akademie} von \jump[https://menschlichwirtschaften.de]{}{Menschlich Wirtschaften eG}.'."\n".
                                                                   'Vortragsreihe \jump[https://menschlichwirtschaften.de/initiativen/hermes-trismegistos-weisheit-in-die-gegenwart-bringen/]{}{„Hermes Trismegistos’ Weisheit in die Gegenwart bringen und selbstwirksam entfalten – Akademie, Vortragsreihe“}.'."\n".
                                                                   'Hier die \jump[https://www.youtube.com/watch?v=JV0igRBnQUM&list=PLagK1_ZceisExXuPb-fg-UbghOBuRC46v]{}{Playliste} zur Reihe.'."\n".
                                                                   '');
  
  $NSOSA_g_youtube_ary_DemWechselspielVonBewusstsein = array( video_title => 'Dem Wechselspiel von Bewusstsein und Unterbewusstsein entspringt unsere Heilung – Psychosomatik', video_image => $Glo_PathRel_back.'../share/images/YouTube/Vortrag-Bewusstsein-Unterbewusstsein-Heilung-Psychosomatik-Vorschaubild.jpg', source => 'https://www.youtube-nocookie.com/embed/jwKjOlLx29k?si=HXVOYuzZZY6xppT0', width => '560', height => '315'/* YouTube sagt 315px, was eine schwarze Kante oben und unten gibt */, name => 'set local',
                                                         text => 'Vortrag „Dem Wechselspiel von Bewusstsein und Unterbewusstsein entspringt unsere Heilung – Psychosomatik“'."\n".
                                                                   'in der \jump[https://menschlichwirtschaften.de/akademie/]{}{Akademie} von \jump[https://menschlichwirtschaften.de]{}{Menschlich Wirtschaften eG}.'."\n".
                                                                   'Vortragsreihe \jump[https://menschlichwirtschaften.de/initiativen/hermes-trismegistos-weisheit-in-die-gegenwart-bringen/]{}{„Hermes Trismegistos’ Weisheit in die Gegenwart bringen und selbstwirksam entfalten – Akademie, Vortragsreihe“}.'."\n".
                                                                   'Hier die \jump[https://www.youtube.com/watch?v=JV0igRBnQUM&list=PLagK1_ZceisExXuPb-fg-UbghOBuRC46v]{}{Playliste} zur Reihe.'."\n".
                                                                   '');
  
  $NSOSA_g_youtube_ary_DieHelixSpirale          = array( video_title => 'Die Helix-Spirale. Die Zeit in Mythologien, Religionen und Wissenschaft', video_image => $Glo_PathRel_back.'../share/images/YouTube/Vortrag-Helix-Spirale-Zeit-Mythologien-Religionen-Wissenschaft-Vorschaubild.jpg', source => 'https://www.youtube-nocookie.com/embed/joyy7i-f6Rw?si=hKuo05W4qUvrtq1w', width => '560', height => '315'/* YouTube sagt 315px, was eine schwarze Kante oben und unten gibt */, name => 'set local',
                                                         text => 'Vortrag „Die Helix-Spirale. Die Zeit in Mythologien, Religionen und Wissenschaft“'."\n".
                                                                   'in der \jump[https://menschlichwirtschaften.de/akademie/]{}{Akademie} von \jump[https://menschlichwirtschaften.de]{}{Menschlich Wirtschaften eG}.'."\n".
                                                                   'Vortragsreihe \jump[https://menschlichwirtschaften.de/initiativen/hermes-trismegistos-weisheit-in-die-gegenwart-bringen/]{}{„Hermes Trismegistos’ Weisheit in die Gegenwart bringen und selbstwirksam entfalten – Akademie, Vortragsreihe“}.'."\n".
                                                                   'Hier die \jump[https://www.youtube.com/watch?v=JV0igRBnQUM&list=PLagK1_ZceisExXuPb-fg-UbghOBuRC46v]{}{Playliste} zur Reihe.'."\n".
                                                                   '');
  
  
  
  $NSOSP_g_figure_ary_WolfgangHuss              = array( fig_file_name => 'Wolfgang_Huss-2023', fig_alt_description => 'Wolfgang Huß ©2023 by Wolfgang Huß', figFileType => 'jpg', figPDF_is => false, width => '270px', height => '420px', name => 'set local!',
                                                         text => 'Yoga-Lehrer/-Coach, Forscher, Programmierer');
  


  $SpaLeb_g_figure_ary_Achtsamkeitsgradient      = array( fig_file_name => 'Spannungsspiel-des-Lebens/Achtsamkeitsgradient-v01', fig_alt_description => 'Der Achtsamkeitsgradient', width => '380px', height => '500px', name => 'set local!',
                                                         text => 'Die Basis des Achtsamkeitsgradienten ist der Anus.'."\n".
                                                                  'Die Intensitätszunahme des Gefühlsgradienten und des Handlungsgradienten bedingen einander.'."\n".
                                                                  'Beide Gradienten können jeweils nicht ohne den anderen beliebig zunehmen.'."\n".
                                                                  'Im Achtsamkeits- oder Kundalini-Prozess können der Gefühlspol und der Handlungspol im mythischen Bild nur gemeinsam als die beiden Schlangen aus dem Schoß zum Dritten Auge hin aufsteigen.'."\n".
                                                                  'Entlang dieser Diagonalen baut sich auch die Atemspannung auf und findet die Atmung statt.');

  $SpaLeb_g_figure_ary_Achtsamkeitsprozess       = array( fig_file_name => 'Achtsamkeitsprozess_v01', fig_alt_description => 'Der Achtsamkeitsprozess', width => '514px', height => '327px', name => 'set local!',
                                                         text => 'Als zentraler Regelprozess unseres Lebens organisiert er unsere Balance aus Stabilität und Fortentwicklung.');

  $SpaLeb_g_figure_ary_AchtsamkeitsprozessBewWiss
                                                 = array( fig_file_name => 'Achtsamkeitsprozess-Bewusstsein-Wissen_v03', fig_alt_description => 'Bewusstsein, Wissen und Können im Achtsamkeitsprozess', width => '514px', height => '327px', name => 'set local!',
                                                         text => 'Der Übergang zwischen den Etappen des Achtsamkeitsprozesses ist in starker, gegenseitiger Wechselwirkung mit unserem Bewusstsein, Wissen und Können.'."\n".
                                                                  'Der Lernprozess unseres Könnens ergibt sich dabei durch den Vergleich der Etappen eines Zirkels mit denen vorheriger Zirkel.');

  $SpaLeb_g_figure_ary_AnatomieRingfoermigeBauchmuskulatur = array( fig_file_name => 'Spannungsspiel-des-Lebens/Anatomie_ringfoermige-Bauchmuskulatur', figFileType => 'jpeg', figPDF_is => false, fig_alt_description => 'Anatomie der ringförmigen Bauchmuskulatur', width => '214px', height => '300px',/* border => '1px',*/ name => 'set local!',
                                                                text => 'Anatomie der ringförmigen Bauchmuskulatur');
  $SpaLeb_g_figure_ary_AnatomieZwerchfellAlleine           = array( fig_file_name => 'Spannungsspiel-des-Lebens/Anatomie_Zwerchfell_Alleine', figFileType => 'jpeg', figPDF_is => false, fig_alt_description => 'Anatomie des Zwerchfells, einzeln', width => '194px', height => '300px',/* border => '1px',*/ name => 'set local!',
                                                                text => 'Anatomie des Zwerchfells, einzeln');
  $SpaLeb_g_figure_ary_AnatomieZwerchfellKombi             = array( fig_file_name => 'Spannungsspiel-des-Lebens/Anatomie_Zwerchfell_Kombi', figFileType => 'jpeg', figPDF_is => false, fig_alt_description => 'Anatomie des Zwerchfells, in Kombination mit anderen Muskeln', width => '217px', height => '300px',/* border => '1px',*/ name => 'set local!',
                                                                text => 'Anatomie des Zwerchfells, in Kombination mit anderen Muskeln');
  $SpaLeb_g_figure_ary_AnatomieGeradeBauchmuskulatur       = array( fig_file_name => 'Spannungsspiel-des-Lebens/Anatomie_gerade-Bauchmuskulatur', figFileType => 'jpeg', figPDF_is => false, fig_alt_description => 'Anatomie der glatten Bauchmuskulatur', width => '217px', height => '300px',/* border => '1px',*/ name => 'set local!',
                                                                text => 'Anatomie der glatten Bauchmuskulatur');
  $SpaLeb_g_figure_ary_AnatomieAeussereSeitlicheBauchmuskulatur = array( fig_file_name => 'Spannungsspiel-des-Lebens/Anatomie_aeußere-seitliche-Bauchmuskulatur', figFileType => 'jpeg', figPDF_is => false, fig_alt_description => 'Anatomie der äußeren seitlichen Bauchmuskulatur', width => '212px', height => '300px',/* border => '1px',*/ name => 'set local!',
                                                                text => 'Anatomie der äußeren seitlichen Bauchmuskulatur');
  $SpaLeb_g_figure_ary_AnatomieSeitlicheRueckemuskulatur   = array( fig_file_name => 'Spannungsspiel-des-Lebens/Anatomie_seitliche-Rueckemuskulatur', figFileType => 'jpeg', figPDF_is => false, fig_alt_description => 'Anatomie der seitlichen Rückenmuskulatur', width => '212px', height => '300px',/* border => '1px',*/ name => 'set local!',
                                                                text => 'Anatomie der seitlichen Rückenmuskulatur');
  $SpaLeb_g_figure_ary_AnatomieLangeBrustkorbmuskulatur   = array( fig_file_name => 'Spannungsspiel-des-Lebens/Anatomie_lange-Brustkorbmuskulatur', figFileType => 'jpeg', figPDF_is => false, fig_alt_description => 'Anatomie der langen Brustkorbmuskulatur', width => '214px', height => '300px',/* border => '1px',*/ name => 'set local!',
                                                                text => 'Anatomie der langen Brustkorbmuskulatur');

  $SpaLeb_g_figure_ary_AtmungAtemspannung      = array( fig_file_name => 'Spannungsspiel-des-Lebens/Atmung-Atemspannung-v01', fig_alt_description => 'Atmung und Atemspannung', width => '380px', height => '600px', name => 'set local!',
                                                         text => 'Um die Atemspannung intensiv und optimal aufzubauen können wir uns vorstellen es ist als wenn wir die Schnur eines'."\n".
                                                                  'Flugdrachens mit dem Anus festhalten, beim Einatmen die Schnur bis ins Dritte Auge hoch führen und spannen'."\n".
                                                                  'und ihr durch öffnen der Kopf- und Nasenhöhlen so viel Führung und Flexibilität geben,'."\n".
                                                                  'das der Drache frei und flexibel geführt weiter aufsteigen kann.');

  $SpaLeb_g_figure_ary_DualKoerperspanStimmung      = array( fig_file_name => 'Naturphilosophie-Yoga/Koerperspannung-Charisma_v02', figPDF_is => false, fig_alt_description => 'Dualismus von Körperspannung und Stimmung', width => '300px', height => '308px', name => 'set local!',
                                                         text => 'Das körper- und ausstrahlungsbezogene Symbol der Stimmung und des Charisma für das Naturphilosophie-Yoga (erster Entwurf).');

  $SpaLeb_g_figure_ary_Handlungsgradient       = array( fig_file_name => 'Spannungsspiel-des-Lebens/Handlungsgradient-v01', fig_alt_description => 'Der Handlungsgradient', width => '380px', height => '500px', name => 'set local!',
                                                         text => 'Die Basis des Handlungsgradienten ist der Anus/Beckenboden.'."\n".
                                                                  'Als erweiterte Basis des Handlungsgradienten können die Fußsohlen gesehen werden.'."\n".
                                                                  'Je weiter die Körperspannung nach oben steigt, je intensiver wir aufgerichtet – erigiert – sind, desto höher ist unsere Handlungsintensität.');

  $SpaLeb_g_figure_ary_Hexagramm                 = array( fig_file_name => 'Spannungsspiel-des-Lebens/Hexagramm-v02', fig_alt_description => 'Das Hexagramm', width => '380px', height => '500px', name => 'set local!',
                                                         text => 'Das Hexagramm ist ein uraltes Symbol, dass im hinduistischen Tantra dafür steht, dass Gott alles umfasst, auch das Männliche und das Weibliche.'."\n".
                                                                  'Insofern ist es ein Symbol der Balance der Pole der Welt oder des Universums.');

  $SpaLeb_g_figure_ary_Gefuehlsgradient        = array( fig_file_name => 'Spannungsspiel-des-Lebens/Gefuehlsgradient-v01', fig_alt_description => 'Der Gefühlsgradient', width => '380px', height => '250px', name => 'set local!',
                                                         text => 'Die Basis des Gefühlsgradienten ist der Anus, der Rücken oder allgemeiner die Rückseite des Körpers.'."\n".
                                                                  'Bei Armen und Beinen die Außenseiten.'."\n".
                                                                  'Die wahrnehmungs- und gefühlsintensivsten und sensibelsten Stellen befinden sich überwiegend vorne im Körper und an den Innenseiten der Gliedmaßen:'."\n".
                                                                  'Die Handflächen, die vorderen Genitalien, der Bauch, das Dantien, der Solarplexus, die Brustwarzen, der Kehlkopf, das Gesicht, die Augen.'."\n".
                                                                  'Bedingte Ausnahme sind der Anus selber und die Fußsohlen.');

  $SpaLeb_g_figure_ary_GefuehlsHandlungspol    = array( fig_file_name => 'Spannungsspiel-des-Lebens/Gefuehls-Handlungspol-v02', fig_alt_description => 'Gefühls- und Handlungspol', width => '380px', height => '500px', name => 'set local!',
                                                         text => 'Wir finden die Entsprechung der Pole des Achtsamkeitsprozesses in der Spezialisierung unserer Gehirnhälften, links und rechts vertauscht zu den von der jeweiligen Hirnhälfte gesteuerten Körperhälften; die eine Seite mehr emotional und die andere eher auf die Handlung bezogen, oft rationale Seite genannt.'."\n".
                                                                  'Bei der überwiegenden Zahl der Menschen sind die Pole in Bezug auf unseren Körper wie im Bild angeordnet, kommen aber auch umgekehrt angeordnet vor.');

  $SpaLeb_g_figure_ary_GefuehlsHandlungspolWaage = array( fig_file_name => 'Spannungsspiel-des-Lebens/Gefuehls-Handlungspol-Waage-v01', fig_alt_description => 'Balance von Gefühl und Handlung', width => '380px', height => '500px', name => 'set local!',
                                                         text => 'Ausgeglichen und intensiv sein bedeutet hier, dass es sich für uns ausgeglichen und intensiv anfühlt.'."\n".
                                                                  'Niemand anders, außer wir selber, kann dies beurteilen.'."\n".
                                                                  'Daher ist es wichtig, dass wir unser Bewusstsein und unsere Achtsamkeit üben und die Filter unserer Wahrnehmung klug justieren.');

  $SpaLeb_g_figure_ary_KirstenBlockDoppellinkesGesicht  = array( fig_file_name => 'Spannungsspiel-des-Lebens/BLOPL-clip', figFileType => 'jpeg', figPDF_is => false, fig_alt_description => 'Doppellinkes Gesicht von Kirsten Block', width => /* '615px' */'308px', height => /* '669px' */'335px', border => '1px', name => 'set local!',
                                                         text => 'Doppellinkes Gesicht von Kirsten Block. Die Denk- und Handlungsseite. \color{*Light}{\small{Copyright: \jumpname{OM:nSOSp:Impressum:CopyrightLizenz:BilboCalvez}}}');
  $SpaLeb_g_figure_ary_KirstenBlockDoppelrechtesGesicht = array( fig_file_name => 'Spannungsspiel-des-Lebens/BLOCKR-clip', figFileType => 'jpeg', figPDF_is => false, fig_alt_description => 'Doppelrechtes Gesicht von Kirsten Block', width => /* '601px' */'301px', height => /* '670px' */'335px', border => '1px', name => 'set local!',
                                                         text => 'Doppelrechtes Gesicht von Kirsten Block. Die Gefühlsseite. \color{*Light}{\small{Copyright: \jumpname{OM:nSOSp:Impressum:CopyrightLizenz:BilboCalvez}}}');
                                                                  
  $SpaLeb_g_figure_ary_KundaliniProzess        = array( fig_file_name => 'Spannungsspiel-des-Lebens/Kundalini-Prozess-v02', fig_alt_description => 'Der Kundalini-Prozess', width => '380px', height => '500px', name => 'set local!',
                                                         text => 'Der Kundalini-Prozess kommt nach dem Yoga Vidja Kundalini Portal aus dem Tantra des Hinduismus und ist auch in den tibetanischen Buddhismus eingegangen.'."\n".
                                                                  'Die Darstellung bringt diesen Prozess mit dem Achtsamkeitsprozess in Zusammenhang, mit dem er, je nach Perspektive, identisch oder ein Teil von ihm ist.');

  $SpaLeb_g_iframe_ary_Merkaba                 = array( source => $Glo_PathRel_back.'../share/animations/Sterntetraeder-3D.html', width => '600px', height => '500px', name => 'set local',
                                                         text => '\color{*Bearb}{(In Arbeit …)}'."\n",
                                                         print_image => $Glo_PathRel_back.'../share/images/Spannungsspiel-des-Lebens/Sterntetraeder-3D-print.png',
                                                         print_image_alt => 'Sterntetraeder (Merkaba) — 3D-Animation');

  $SpaLeb_g_figure_ary_TomOriginalGesicht      = array( fig_file_name => 'Spannungsspiel-des-Lebens/Tom_Original_20160930_v1_1(7)', figFileType => 'jpeg', figPDF_is => false, fig_alt_description => 'Toms originales Gesicht', width => '204px', height => '300px', border => '1px', name => 'set local!',
                                                         text => 'Toms originales Gesicht.');
  $SpaLeb_g_figure_ary_TomGespiegeltesGesicht  = array( fig_file_name => 'Spannungsspiel-des-Lebens/Tom_Mirror_20160930_v1_1(7)', figFileType => 'jpeg', figPDF_is => false, fig_alt_description => 'Toms gespiegeltes Gesicht', width => '204px', height => '300px', border => '1px', name => 'set local!',
                                                         text => 'Toms gespiegeltes Gesicht.');

  $SpaLeb_g_figure_ary_TomDoppellinkesGesicht  = array( fig_file_name => 'Spannungsspiel-des-Lebens/Tom_Left_20160930_v1_1(7)', figFileType => 'jpeg', figPDF_is => false, fig_alt_description => 'Toms doppellinkes Gesicht', width => '196px', height => '300px', border => '1px', name => 'set local!',
                                                         text => 'Toms doppellinkes Gesicht.');
  $SpaLeb_g_figure_ary_TomDoppelrechtesGesicht = array( fig_file_name => 'Spannungsspiel-des-Lebens/Tom_Right_20160930_v1_1(7)', figFileType => 'jpeg', figPDF_is => false, fig_alt_description => 'Toms doppelrechtes Gesicht', width => '196px', height => '300px', border => '1px', name => 'set local!',
                                                         text => 'Toms doppelrechtes Gesicht.');

                                                         
  $SupNum_g_figure_ary_GeradeSuperialZahlen    = array( fig_file_name => 'SN/superial-zahlen-gerade-v02', fig_alt_description => 'Gerade der Superial-Zahlen in geschachtelten Dimensionen', width => '600px', height => '290px', name => 'set local!',
                                                         text => 'Die Grafik zeigt die fraktale Struktur der Geraden der Superial-Zahlen.'."\n".
                                                                 'Untereinander dargestellt sind die verschachtelten Zahlengeraden, die jeweils darunter die unendlich kleine Umgebung'."\n".
                                                                 'um eine Zahl der darüber liegenden Ebene herum zeigt.'."\n".
                                                                 'Auf der unendlich kleinen, umgebenden Zahlengeraden ist jeweils eine bestimmte Zahl angegeben, die wieder eine solche Umgebung hat. \\\\'."\n".
                                                                 'Die hier dargestellte Zahl ist: \lm{ 2,\!6 \, \s^{2} + 0,\!5 \, \s^{1} - 1,\!4 + 3,\!5 \, \s^{-1} } \\\\'."\n".
                                                                 'In der Stellenwertsystem-Schreibweise: \lm{ *〈 2,\!6 *〉*〈 0,\!5 *〉*〈 -1,\!4 *〉.*〈 3,\!5 *〉 }');
  
  $SupNum_g_figure_ary_sGeomKonstruktTeilung   = array( fig_file_name => 'SN/s-geom-Konstrukt-Teilung-v02', fig_alt_description => 'Rhythmische Zerlegung der Eins durch natürliche Zahlen', width => '600px', height => '290px', name => 'set local!',
                                                         text => 'Die Grafik zeigt, wie durch die Projektion der Begrenzungspunkte aller regelmäßigen natürlichzahligen Teilstrecken auf die Einheitsstrecke,'."\n".
                                                                 'von der Eins an bis ins Unendliche, und durch das Interpolieren ihrer Begrenzungspunkte zu einem gleichmäßigen Rhythmus,'."\n".
                                                                 'nach und nach als Abstand zwischen den Punkten die superiale Zahl \lm{ \s^{−1} } konstruiert wird.'."\n".
                                                                 'Als Begrenzungspunktanzahl, ohne die Eins, oder als Anzahl der Teilstrecken ergibt sich die superiale Basis \lm{ \s }.');
  
  $SupNum_g_figure_ary_sGeomKonstruktWiederholung = array( fig_file_name => 'SN/s-geom-Konstrukt-Wiederholung-v02', fig_alt_description => 'Rhythmische Wiederholung auf Basis natürlicher Zahlen', width => '600px', height => '290px', name => 'set local!',
                                                         text => 'Die Grafik zeigt, wie durch den Zusammenfall aller Rhythmen der natürlichen Zahlen,'."\n".
                                                                 'von der Eins an bis ins Unendliche, die superiale Basis \lm{ \s } konstruiert wird.'."\n");

  $SupNum_g_figure_ary_SchrittweiteSchrittanzahl = array( fig_file_name => 'SN/Schrittweite-Schrittanzahl-v01', figFileType => 'svg', figPDF_is => false, figBigger_is => true, fig_alt_description => 'Zahlenstrahl von 0 bis 1, unterteilt in s gleich große Schritte der Breite h', width => '660px', height => '235px', border => '1px', name => 'set local!',
                                                         text => 'Die Einheit \lm{ 1 } setzt sich aus \lm{ \s } gleich großen Schritten der Breite \lm{ h } zusammen.');

  $SupNum_g_iframe_ary_sGeomKonstrukt3D_Wiederholung = array( source => $Glo_PathRel_back.'../share/animations/Zwei-Konstruktionen-von-s-3D.html?konstruktion=wiederholung', width => '660px', height => '450px', name => 'set local',
                                                         text => 'Die Animation zeigt die Konstruktion der rhythmischen Wiederholung:'."\n".
                                                                 'jede natürliche Zahl fällt der Reihe nach in Königsblau herab und wird zur neuen Bodenlinie, deren Länge sich zuvor auf den Anteil verkürzt, den die bisherige Gesamtzahl an der neuen, feineren Gesamtzahl ausmacht.'."\n".
                                                                 'Die roten Punkte zeigen die jeweils aktuelle gleichmäßige Teilung, die jadegrün markierten Zwischenpunkte die noch fehlenden Punkte zu einer wirklich gleichmäßigen Verteilung.',
                                                         print_image => $Glo_PathRel_back.'../share/images/SN/Zwei-Konstruktionen-von-s-3D-Wiederholung-print.png',
                                                         print_image_alt => 'Die Konstruktion der Wiederholung von s, interaktive 3D-Animation');

  $SupNum_g_iframe_ary_sGeomKonstrukt3D_Teilung  = array( source => $Glo_PathRel_back.'../share/animations/Zwei-Konstruktionen-von-s-3D.html?konstruktion=teilung', width => '660px', height => '450px', name => 'set local',
                                                         text => 'Die Animation zeigt die Konstruktion der rhythmischen Zerlegung:'."\n".
                                                                 'jede natürliche Zahl fällt der Reihe nach in Königsblau auf die Zahlengerade zwischen Null und Eins und hinterlässt dort in Rot die Punkte, die zum bisherigen Rhythmus neu hinzukommen.'."\n".
                                                                 'Die jadegrün markierten Zwischenpunkte zeigen jeweils, welche weiteren Punkte für eine wirklich gleichmäßige Teilung an dieser Stelle noch fehlen würden.',
                                                         print_image => $Glo_PathRel_back.'../share/images/SN/Zwei-Konstruktionen-von-s-3D-print.png',
                                                         print_image_alt => 'Die Konstruktion der Teilung von s, interaktive 3D-Animation');

  $SupNum_g_iframe_ary_sGeomKonstrukt3D_Primturm = array( source => $Glo_PathRel_back.'../share/animations/Zwei-Konstruktionen-von-s-3D.html?konstruktion=primturm', width => '660px', height => '450px', name => 'set local',
                                                         text => 'Die Animation zeigt die Lücken der reinen Primzahltürme:'."\n".
                                                                 'Die Zweierteilung bis \lm{ 2_{\#}^{ω} } trifft den Punkt \lm{ \frac{ 1 }{ 3 } } nie, die Dreierteilung bis \lm{ 3_{\#}^{ω} } den Punkt \lm{ \frac{ 1 }{ 5 } } nicht,'."\n".
                                                                 'und selbst die Vereinigung beider Teilungen lässt \lm{ \frac{ 1 }{ 6 } } aus.'."\n".
                                                                 'Erst die Rhythmen \lm{ 6 }, \lm{ 12 }, \lm{ 18 } und \lm{ 36 } des Produkts \lm{ 2_{\#}^{ω} \cdot 3_{\#}^{ω} } treffen \lm{ \frac{ 1 }{ 6 } }.',
                                                         print_image => $Glo_PathRel_back.'../share/images/SN/Zwei-Konstruktionen-von-s-3D-Primturm-print.png',
                                                         print_image_alt => 'Die Lücken der Primzahltürme: 1/6 fehlt in der Vereinigung der Zweier- und Dreierteilung, interaktive 3D-Animation');

  $SupNum_g_iframe_ary_SekanteTangente           = array( source => $Glo_PathRel_back.'../share/animations/Sekante-Tangente-3D.html', width => '660px', height => '450px', name => 'set local',
                                                         text => 'Die Animation zeigt den Graphen von \lm{ f(x) = x^{2} } sowie die Sekante, die bei schrumpfendem Schritt \lm{ h } sichtbar gegen die Tangente läuft;'."\n".
                                                                 'die Punkte P und Q lassen sich über ein Kontrollkästchen zusätzlich einblenden.',
                                                         print_image => $Glo_PathRel_back.'../share/images/SN/Sekante-Tangente-3D-print.png',
                                                         print_image_alt => 'Sekante und Tangente am Graphen von f(x) = x², interaktive 3D-Animation');


  $SupNum_g_iframe_ary_FlaecheStreifen           = array( source => $Glo_PathRel_back.'../share/animations/Flaeche-Streifen-3D.html', width => '660px', height => '450px', name => 'set local',
                                                         text => 'Die Animation zeigt die Fläche unter dem Graphen von \lm{ f(x) = x^{2} } zwischen \lm{ 0 } und \lm{ 1 }, die aus immer mehr und immer schmaleren Streifen aufgebaut wird;'."\n".
                                                                 'der Regler stellt die Anzahl der Streifen von Hand ein, und ein Kontrollkästchen blendet die Treppenkurve entlang der Streifenoberkanten ein.',
                                                         print_image => $Glo_PathRel_back.'../share/images/SN/Flaeche-Streifen-3D-print.png',
                                                         print_image_alt => 'Fläche unter dem Graphen von f(x) = x², aus 16 Streifen aufgebaut, interaktive 3D-Animation');


  $ZS_g_figure_ary_GraviLeptonWirkung        = array( fig_file_name => 'Zahlensemantik/Gravi_Lepton-Wirkung_v12', fig_alt_description => 'Graviradiation ei­nes sim­pli­fi­zier­ten Lep­to­nen-­Strings', width => '660px', height => '825px', name => 'set local',
                                                         text => 'Die Darstellung zeigt die graviradiative Wirkung eines simplifizierten Leptonen-Strings auf sein Umfeld.'."\n".
                                                                 'Jedes einzelne Wirkungsquant des Strings erzeugt ständig neue, virtuelle Wirkungsquanten, die ringförmig um den und'."\n".
                                                                 'senkrecht zum String abgestrahlt werden.'."\n".
                                                                 'Ihre Wirkung nimmt beim Abstand \lm{ r } zum String nur mit \lm{ \frac{ 1 }{ r } } ab.'."\n".
                                                                 'Bei doppelter Energie und Masse \lm{ m_{ele} } des Strings halbiert sich sein Radius \lm{ r_{ele} } und vervierfacht sich seine Wirkungsquanten-Dichte.'."\n".
                                                                 'Seine Graviradiation verdoppelt sich aber nur, weil die Länge \lm{ \Delta t_{vwq} } seiner abgestrahlten Impulse sich durch die doppelte Winkelgeschwindigkeit \lm{ \omega_{ele} }'."\n".
                                                                 'halbiert.');
  
  


  // const color = 'color';

  $Glo_g_Color_list = array_merge( array(
                             '*Bearb'                 => array( color => '7000A0'),
                             '*Concl'                 => array( color => '*Conclusion'),
                             '*Entwick'               => array( color => '009000'),  // #: Grün
                             '*Light'                 => array( color => 'A0A0A0'),
                             '*ContentPart'           => array( color => '808080'),
                             '*ContentItemDisabled'   => array( color => 'A0A0A0'),
                             '*TitleAdd'              => array( color => '808080'),
                             '*CloserDesc'            => array( color => '*Conclusion'),  // #: Blau
                             '*WirkungsquantenRot'    => array( color => 'D00000'),
                             '*LichtbahnGruen'        => array( color => '00D000'),
                             '*SpinBahnBlau'          => array( color => '0000D0'),
                           ), $Glo_g_Color_list);
  
  
  $Glo_g_Theme_list = array(
    // #: FrQFT
    '*Alterung-Herlei'                      => array( jump_name => 'OM:FrQFT:NeuePhysik:Raum-Zeit-und-Existenzprinzip:Exist'),
    '*Alterung-Implem'                      => array( jump_name => 'OM:FrQFT:ZeitAlterungFrequenz:Alterung'),
    '*Anzahlerhaltung-Implem'               => array( jump_name => 'OM:FrQFT:ZeitAlterungFrequenz:Einfuehrung:ErhaltBruech'),
    '*BeobNotation-Einfuehr'                => array( jump_name => 'OM:FrQFT:ZeitAlterungFrequenz:Einfuehrung:Nota'),
    '*Bewegungsraum-Herlei'                 => array( jump_name => 'OM:FrQFT:NeuePhysik:Fraktales-Universum:BewegRaum'),
    '*Elapsonen-Herlei'                     => array( jump_name => 'OM:FrQFT:NeuePhysik:Raum-Zeit-und-Existenzprinzip:Ausblick'),
    '*Elapsonen-Vakuum-Herlei'              => array( jump_name => 'OM:FrQFT:NeuePhysik:Strings-aus-Wirkungsquanten:WQS-VE'),
    '*Elektromagnetische-Polar-Herlei'      => array( jump_name => 'OM:FrQFT:NeuePhysik:Elektromagnetische-Polarisation'),
    '*Elementarteilchen-Materie-Herlei'     => array( jump_name => 'OM:FrQFT:NeuePhysik:Elementarteilchen-der-Materie'),
    '*Elementarteilchen-String-Anzahlerhaltung-Einfuehr' => array( jump_name => '*Wirkungsquanten-String-Anzahlerhaltung-Einfuehr'),
    '*Energieeinheiten-Masse-Impuls-Herlei' => array( jump_name => 'OM:FrQFT:NeuePhysik:Heisenbergsche-Unschaerferelation:EE'),
    '*Energieerhaltung-Einfuehr'            => array( jump_name => '*Wirkungsquanten-Anzahlerhaltung-Einfuehr'),
    '*Energieerhaltung-Implem'              => array( jump_name => 'OM:FrQFT:ZeitAlterungFrequenz:Einfuehrung:ErhaltBruech'),
    '*Energieerhaltung-Verallgem-Einfuehr'  => array( jump_name => 'OM:FrQFT:NeuePhysik:Fraktales-Universum:VerSchwLoeKos'),
    '*Energieerhaltung-Verallgem-Implem'    => array( jump_name => 'OM:FrQFT:ZeitAlterungFrequenz:Einfuehrung:ErhaltBruech'),
    '*Farbpolarisation-Herlei'              => array( jump_name => 'OM:FrQFT:NeuePhysik:Symmetriebrechung:FarbPol'),
    '*FrQFT:Feinstruk-Photon-Einf'          => array( jump_name => 'OM:FrQFT:NeuePhysik:Loesungsansatz:HelixfSpiralb'),
    '*Fraktales-Existenzprinzip-Herlei'     => array( jump_name => 'OM:FrQFT:NeuePhysik:Fraktales-Universum:FrakExistUFrakStr'),
    '*FrQFT:Fundamentalteilchen-Herlei'     => array( jump_name => 'OM:FrQFT:NeuePhysik:Beobachtungen-und-nat-Ueberlegungen:WWSymBruch'),
    '*Graviradiation-Einfuehr'              => array( jump_name => 'OM:FrQFT:Quantengravitation:Vortext:Graviradiation'),
    '*Heisenb-Unschaerferelat-Interpret-Herlei' => array( jump_name => 'OM:FrQFT:NeuePhysik:Heisenbergsche-Unschaerferelation'),
    '*Helixfoermige-Spiralbahn-LoesAnsatz'  => array( jump_name => 'OM:FrQFT:NeuePhysik:Loesungsansatz:HelixfSpiralb'),
    '*Kosmos-Herlei'                        => array( jump_name => 'OM:FrQFT:NeuePhysik:Fraktales-Universum:VerSchwLoeKos'),
    '*KosmBeob-Herlei'                      => array( jump_name => 'OM:FrQFT:ZeitAlterungFrequenz:Einfuehrung:KosBeob'),
    '*Licht-Mat-Medium-Einfuer'             => array( jump_name => 'OM:FrQFT:NeuePhysik:Relativitaet:SRT'),
    '*FrQFT:Lichtuhr-Philosophie-Einfuer'   => array( jump_name => 'OM:FrQFT:NeuePhysik:Philosophie-der-Lichtuhr'),
    '*Lichtuhr-Prinzip-Einfuer'             => array( jump_name => 'OM:FrQFT:NeuePhysik:Philosophie-der-Lichtuhr:PrinzLichtuhr'),
    '*LG-erhoete-LoesAnsatz'                => array( jump_name => 'OM:FrQFT:NeuePhysik:Loesungsansatz:NeuLGDrilling'),
    '*LG-Rotation-LoesAnsatz'               => array( jump_name => 'OM:FrQFT:NeuePhysik:Loesungsansatz:NeuLGDrilling'),
    '*LG-Translat-LoesAnsatz'               => array( jump_name => 'OM:FrQFT:NeuePhysik:Loesungsansatz:NeuLGDrilling'),
    '*Mikro-Wirkungsquanten-Herlei'         => array( jump_name => 'OM:FrQFT:NeuePhysik:Fraktales-Universum:FrakExistUFrakStr'),
    '*Mikro-Wirkungsquanten-Strings-Herlei' => array( jump_name => 'OM:FrQFT:NeuePhysik:Fraktales-Universum:FrakExistUFrakStr'),
    '*Photonen-Herlei'                      => array( jump_name => 'OM:FrQFT:NeuePhysik:Elektromagnetische-Polarisation:Photonen'),
    '*Realt-Wq-Ep-Dichteverteilung-Analy'   => array( jump_name => 'OM:FrQFT:ZeitAlterungFrequenz:Dichtestruktur'),
    '*Schwarze-Loech-Herlei'                => array( jump_name => 'OM:FrQFT:NeuePhysik:Fraktales-Universum:VerSchwLoeKos'),
    '*Schwarze-Loech-Zusamm'                => array( jump_name => 'OM:FrQFT:Zusammenfassung:Urknall-und-Schwarze-Loecher'),
    '*FrQFT:Teilchen-Modell-RelatPrinz'     => array( jump_name => 'OM:FrQFT:NeuePhysik:Philosophie-der-Lichtuhr:TeilModRelatPrinzip'),
    '*Uebergangshorizont-Herlei'            => array( jump_name => 'OM:FrQFT:ZeitAlterungFrequenz:Dichtestruktur:RelatWQSundEBDicht'),
    '*Universum-fraktales-Herlei'           => array( jump_name => 'OM:FrQFT:NeuePhysik:Fraktales-Universum'),
    '*Urknall-Herlei'                       => array( jump_name => 'OM:FrQFT:NeuePhysik:Fraktales-Universum:VerSchwLoeKos'),
    '*Urknall-Zusamm'                       => array( jump_name => 'OM:FrQFT:Zusammenfassung:Urknall-und-Schwarze-Loecher'),
    '*FrQFT:Vakuum-Energ-Dichte-Herlei'     => array( jump_name => 'OM:FrQFT:ZeitAlterungFrequenz:Dichtestruktur:RelatVakEnergDichte'),
    '*Wirkungsquanten-GeschwKonst-Einfuehr' => array( jump_name => 'OM:FrQFT:NeuePhysik:Heisenbergsche-Unschaerferelation:EE'),
    '*Wirkungsquanten-Herlei'               => array( jump_name => 'OM:FrQFT:NeuePhysik:Heisenbergsche-Unschaerferelation:WQ'),
    '*Wirkungsquanten-Anzahlerhaltung-Einfuehr' => array( jump_name => 'OM:FrQFT:NeuePhysik:Fraktales-Universum:VerSchwLoeKos'),
    '*Wirkungsquanten-Strings-Herlei'       => array( jump_name => 'OM:FrQFT:NeuePhysik:Strings-aus-Wirkungsquanten:WQS-VE'),
    '*Wirkungsquanten-String-Anzahlerhaltung-Einfuehr' => array( jump_name => 'OM:FrQFT:NeuePhysik:Fraktales-Universum:VerSchwLoeKos'),
    '*Wirkungsquanten-virtuelle-Einfuehr'   => array( jump_name => 'OM:FrQFT:Quantengravitation:VereinfModellQGravitation:VereinfString'),
    '*Wirkungsquanten-Impulskegel-Herlei' => array( jump_name => 'OM:FrQFT:NeuePhysik:Strings-aus-Wirkungsquanten:WQ-WW'),

    // #: SpaLeb
    '*SpaLeb:Achtsamkeitsprozess-Implem'    => array( jump_name => 'OM:SpaLeb:Care-Prozess:Achtsamkeitsprozess'),
    '*SpaLeb:Care-Prozess-Implem'           => array( jump_name => 'OM:SpaLeb:Care-Prozess'),
    '*SpaLeb:Disharmonieprinzip'            => array( jump_name => 'OM:SpaLeb:Koerperliche-und-seelische-Existenz:OrganischesExistenzprinzip:DisharmPrinz'),
    '*SpaLeb:Selbstschutz'                  => array( jump_name => 'OM:SpaLeb:Psyche-und-Stimmung:Selbstmitgefuehl'),
    '*SpaLeb:Spannungsprinzip'              => array( jump_name => 'OM:SpaLeb:Koerperliche-und-seelische-Existenz:OrganischesExistenzprinzip:SpanPrinz'),
    
    // #: SupNum
                            
    '*SupNum:Stellenwertsystem-Schreibweise'  => array( jump_name => 'OM:SupNum:Algebraische-Grundlagen:Formalien:Stellenwertsystem'),
  );
  
  $Glo_g_Redirect_list = array(
    // #: SpaLeb
    'OM:SpaLeb:Achtsamkeitsprozess'         => array( jump_name => 'OM:SpaLeb:Care-Prozess'),
    'OM:SpaLeb:Achtsamkeitsprozess:'        => array( jump_name => 'OM:SpaLeb:Care-Prozess:'),
  );
  
  
  
  $nSOSp_g_formelName_FP_2 = 'FP.2';
  $nSOSp_g_formelName_FP_3 = 'FP.3';

  $FrQFT_g_Ani_idx = 0;
  $FrQFT_g_Fig_idx = 0;
  $FrQFT_g_Vid_idx = 0;
  
  $Glo_g_Site_ary = array_merge(

    $BiOrd_g_Site_ary,
    $FrQFT_g_Site_ary,
    $NPT_g_Site_ary,
    $NPYo_g_Site_ary,
    $nSOSa_g_Site_ary,
    $OT_g_Site_ary,
    $SpaLeb_g_Site_ary,
    $SupNum_g_Site_ary,
    $ZS_g_Site_ary,
    array(
                          

  'OM:FrQFT:Ausblick' =>
    array( url_abs => 'https://nsosp.org/de/Quanten-Fluss-Theorie/Ausblick_de.php',
           url_rel => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/Ausblick_de.php',
           titel => 'Ausblick - Fraktale Quanten-Fluss-Theorie (FrQFT) - Deutsch',
           description => 'Wie kann es mit der Fraktalen Quanten-Fluss-Theorie weiter gehen?',
           keywords => '',
           text_titel_h1 => 'Ausblick',
           text_titel_short => 'Ausblick',
           text_undertitel_h2 => 'Wie kann es mit der Fraktalen Quanten-Fluss-Theorie weiter gehen?',
           //text_titel_discr_h3 => 'X',
           jump_ary => array(
                  'OM:FrQFT:Ausblick:Experimentelle-Ueberpruefungen' => array( headline_text => 'Experimentelle Überprüfungen', headline_text_short => 'Experimentelle Überprüfungen'),
                  'OM:FrQFT:Ausblick:Theoretische-Ueberpruefungen' => array( headline_text => 'Theoretische Überprüfung', headline_text_short => 'Theoretische Überprüfung'),
                ),
         ),
  'OM:FrQFT:Basisteilchenmodell' =>
    array( url_abs => 'https://nsosp.org/de/Quanten-Fluss-Theorie/Basisteilchenmodell-im-Vergleich_de.php',
           url_rel => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/Basisteilchenmodell-im-Vergleich_de.php',
           titel => 'Basisteilchenmodell im Vergleich - Fraktale Quanten-Fluss-Theorie (FrQFT) - Deutsch',
           description => 'Das wunderbar einfache Basisteilchenmodell von Albrecht Giese beschriebt viele grundlegende Eigenschaften der Elementarteilchen, aber die Quanten-Fluss-Theorie dringt weiter in die Tiefe und merzt Probleme aus, welche Gieses Modell noch hat.',
           keywords => '',
           text_titel_h1 => 'Basisteilchenmodell im Vergleich',
           text_titel_short => 'Basisteilchenmodell im Vergleich',
           text_undertitel_h2 => 'Auf Ebene der Lichtbewegung ist das Basisteilchenmodell der fraktalen Quanten-Fluss-Theorie sehr ähnlich; in der Tiefe jedoch gibt es Unterschiede',
           //%! text_titel_discr_h3 => 'Das Basisteilchenmodell ist wunderbar einfach und beschriebt viele grundlegende Eigenschaften der Elementarteilchen. Die Quanten-Fluss-Theorie dringt weiter in die Tiefe und merzt Probleme aus, welche das Basisteilchenmodell noch hat',
           text_titel_discr_h3 => '',
           jump_ary => array(
                  'OM:FrQFT:Basisteilchenmodell:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                  'OM:FrQFT:Basisteilchenmodell:Gravitation' => array( headline_text => 'Gravitation', headline_text_short => 'Gravitation'),
                  'OM:FrQFT:Basisteilchenmodell:Elementarteilchen-im-Gravitationsfeld' => array( headline_text => 'Elementarteilchen im Gravitationsfeld', headline_text_short => 'Elementarteilchen im Gravitationsfeld'),
                    'OM:FrQFT:Basisteilchenmodell:Elementarteilchen-im-Gravitationsfeld:LichtgeschwGravi' => array( headline_text => 'Lichtgeschwindigkeitsänderung im Gravitationsfeld', headline_text_short => 'Lichtgeschwindigkeitsänderung im Gravitationsfeld'),
                    'OM:FrQFT:Basisteilchenmodell:Elementarteilchen-im-Gravitationsfeld:Equ-BasGraLGEinstein' => array( headline_text => 'Bas.EleGra.5', headline_text_short => 'Bas.EleGra.5'),
                    'OM:FrQFT:Basisteilchenmodell:Elementarteilchen-im-Gravitationsfeld:Equ-FrequnezGravi' => array( headline_text => 'Bas.EleGra.13', headline_text_short => 'Bas.EleGra.13'),
                    'OM:FrQFT:Basisteilchenmodell:Elementarteilchen-im-Gravitationsfeld:Ani-Lepton' => array( headline_text => 'Animation '.(++$FrQFT_g_Ani_idx), headline_text_short => 'Animation '.($FrQFT_g_Ani_idx)),
                  'OM:FrQFT:Basisteilchenmodell:Dunkle-Materie' => array( headline_text => 'Dunkle Materie', headline_text_short => 'Dunkle Materie'),
                  'OM:FrQFT:Basisteilchenmodell:Vakuum-und-virtuelle-Teilchen' => array( headline_text => 'Vakuum und virtuelle Teilchen', headline_text_short => 'Vakuum und virtuelle Teilchen'),
                ),
         ),
  'OM:FrQFT:De-Broglie-Bohm-Theorie' =>
    array( url_abs => 'https://nsosp.org/de/Quanten-Fluss-Theorie/Quantenmechanik-De-Broglie-Bohm-Theorie-Pilotwellentheorie-Bohmsche-Mechanik_de.php',
           url_rel => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/Quantenmechanik-De-Broglie-Bohm-Theorie-Pilotwellentheorie-Bohmsche-Mechanik_de.php',
           titel => 'Die Realisierung der De-Broglie-Bohm-Theorie (Bohmsche Mechanik, Pilotwellentheorie, Führungswellentheorie) - Fraktale Quanten-Fluss-Theorie (FrQFT) - Deutsch',
           description => 'Der Quantenmechanik äquivalente und deterministische Alternative.',
           keywords => '',
           text_titel_h1 => 'Die Realisierung der De-Broglie-Bohm-Theorie \\\\ \color{*TitleAdd}{\small{(Bohmsche Mechanik, Pilotwellentheorie, Führungswellentheorie)}}',
           text_titel_short => 'De-Broglie-Bohm-Theorie',
           // text_undertitel_h2 => 'Eine äquivalente und deterministische Alternative zur Quantenmechanik',
           text_undertitel_h2 => 'Der Quantenmechanik äquivalente und deterministische Alternative',
           //text_titel_discr_h3 => 'X klassischer',
           jump_ary => array(
                    // 'OM:FrQFT:De-Broglie-Bohm-Theorie:Vortext:X' => array( headline_text => 'X', headline_text_short => 'X'),
                             
                  // 'OM:FrQFT:De-Broglie-Bohm-Theorie:X' => array( headline_text => 'X', headline_text_short => 'X'),
                ),
         ),
  'OM:FrQFT:Diskussion' =>
    array( url_abs => 'https://nsosp.org/de/Quanten-Fluss-Theorie/Diskussion_de.php',
           url_rel => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/Diskussion_de.php',
           titel => 'Diskussion - Fraktale Quanten-Fluss-Theorie (FrQFT) - Deutsch',
           description => 'Die Erörterung wichtiger und kritischer Aspekte.',
           keywords => '',
           text_titel_h1 => 'Diskussion',
           text_titel_short => 'Diskussion',
           text_undertitel_h2 => 'Die Erörterung wichtiger und kritischer Aspekte',
           //text_titel_discr_h3 => 'X',
           jump_ary => array(
                  'OM:FrQFT:Diskussion:ErhaltungVerschraeQuantiEtc' => array( headline_text => 'Erhaltungssätze, Verschränkung, Quantisierung, Unschärferelation, Symmetriebrüche und Wechselwirkungen', headline_text_short => 'Erhaltungssätze, Verschränkung, Quantisierung, Unschärferelation, Symmetriebrüche und Wechselwirkungen'),
                  'OM:FrQFT:Diskussion:Naturkonstanten' => array( headline_text => 'Naturkonstanten und Eichung', headline_text_short => 'Naturkonstanten und Eichung'),
                  'OM:FrQFT:Diskussion:Zeit' => array( headline_text => 'Zeit', headline_text_short => 'Zeit'),
                  'OM:FrQFT:Diskussion:Bewegungsraum' => array( headline_text => 'Bewegungsraum', headline_text_short => 'Bewegungsraum'),
                  'OM:FrQFT:Diskussion:Urknall-SchwarzeLoecher-Kosmos' => array( headline_text => 'Urknall, Schwarze Löcher und der Kosmos', headline_text_short => 'Urknall, Schwarze Löcher und der Kosmos'),
                  'OM:FrQFT:Diskussion:Keine-Singularitaeten' => array( headline_text => 'Keine Singularitäten', headline_text_short => 'Keine Singularitäten'),
                  'OM:FrQFT:Diskussion:Nichtlokalitaet' => array( headline_text => 'Nichtlokalität', headline_text_short => 'Nichtlokalität'),
                  'OM:FrQFT:Diskussion:Relativitaet-und-Michelson-Morley-Experiment' => array( headline_text => 'Relativität und Michelson-Morley-Experiment', headline_text_short => 'Relativität und Michelson-Morley-Experiment'),
                  'OM:FrQFT:Diskussion:Ueberlichtgeschwindigkeit' => array( headline_text => 'Überlichtgeschwindigkeit', headline_text_short => 'Überlichtgeschwindigkeit'),
                  'OM:FrQFT:Diskussion:Digitales-Verhalten-der-Wirkungsquanten' => array( headline_text => 'Digitales Verhalten der Wirkungsquanten', headline_text_short => 'Digitales Verhalten der Wirkungsquanten'),
                  'OM:FrQFT:Diskussion:Absoluter-Raum-und-absolute-Zeit' => array( headline_text => 'Absoluter Raum und absolute Zeit', headline_text_short => 'Absoluter Raum und absolute Zeit'),
                  'OM:FrQFT:Diskussion:Hintergrundunabhaengigkeit' => array( headline_text => 'Hintergrundunabhängigkeit, Relationismus, Diffeomorphismeninvarianz', headline_text_short => 'Hintergrundunabhängigkeit'),
                  'OM:FrQFT:Diskussion:Paradigmenwechsel-zur-Quantenmechanik' => array( headline_text => 'Paradigmenwechsel zur Quantenmechanik', headline_text_short => 'Paradigmenwechsel zur Quantenmechanik'),
                  'OM:FrQFT:Diskussion:Paradigmenwechsel-zur-Relativitaetstheorie' => array( headline_text => 'Paradigmenwechsel zur Relativitätstheorie', headline_text_short => 'Paradigmenwechsel zur Relativitätstheorie'),
                             
                  'OM:FrQFT:Diskussion:Bewusstsein' => array( headline_text => 'Das Bewusstsein', headline_text_short => 'Das Bewusstsein'),
                             
                  'OM:FrQFT:Diskussion:LebenFrQFT' => array( headline_text => 'Leben in der Fraktalen Quanten-Fluss-Theorie', headline_text_short => 'Leben in der Fraktalen Quanten-Fluss-Theorie'),
                ),
         ),
  'OM:FrQFT:Dunkle-Energie' =>
    array( url_abs => 'https://nsosp.org/de/Quanten-Fluss-Theorie/Dunkle-Energie_de.php',
           url_rel => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/Dunkle-Energie_de.php',
           titel => 'Dunkle Energie - Fraktale Quanten-Fluss-Theorie (FrQFT) - Deutsch',
           description => 'Die Dynamik oder Energiedichte der Feinstruktur des Vakuums und der Elementarteilchen.',
           keywords => '',
           text_titel_h1 => 'Dunkle Energie',
           text_titel_short => 'Dunkle Energie',
           text_undertitel_h2 => 'Die Dynamik oder Energiedichte der Feinstruktur des Vakuums und der Elementarteilchen',
           text_titel_discr_h3 => '',
           jump_ary => array(
                  'OM:FrQFT:Dunkle-Energie:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                  // 'OM:FrQFT:Dunkle-Energie:X' => array( headline_text => 'X', headline_text_short => 'X'),
                ),
         ),
  'OM:FrQFT:Dunkle-Materie' =>
    array( url_abs => 'https://nsosp.org/de/Quanten-Fluss-Theorie/Dunkle-Materie-modifizierte-newtonsche-Dynamik-MOND_de.php',
           url_rel => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/Dunkle-Materie-modifizierte-newtonsche-Dynamik-MOND_de.php',
           titel => 'Phänomen der Dunklen Materie: Emergente Gravitation begründet die modifizierte newtonsche Dynamik (MOND) - Fraktale Quanten-Fluss-Theorie (FrQFT) - Deutsch',
           //description => 'Eine zusätzliche Gavitation in der Quanten-Fluss-Theorie wirkt wie die modifizierte newtonsche Dynamik (MOND) und ähnelt heißer Dunkler Materie (HDM).',
           //description => 'Eine höhere Energiedichte des Vakuums in und um große Massenansammlungen herum erzeugt zusätzliche Gavitation und hat Ähnlichkeit mit der modifizierten newtonschen Dynamik (MOND) und ähnelt Dunkler Materie.',
           description => 'Emergente Quantengravitation ist der modifizierten newtonschen Dynamik (MOND) ähnlich. Eine erhöhte Energiedichte des Vakuums in und um große Massenansammlungen herum entfaltet zusätzliche Gravitation.',
           keywords => '',
           //text_titel_h1 => 'Dunkle Materie oder modifizierte newtonsche Dynamik (MOND)?',
           // text_titel_h1 => '\color{*TitleAdd}{\small{Phänomen der Dunklen Materie:}} \\\\ Emergente Gravitation ist nicht ganz gleich der modifizierten newtonschen Dynamik (MOND)',
           text_titel_h1 => 'Phänomen der Dunklen Materie',
           text_titel_short => 'Phänomen der Dunklen Materie',
           //text_undertitel_h2 => 'Gravitation verstehen heißt Vakuum verstehen – der Higgs-Mechanismus auf großen Skalen',
           // text_undertitel_h2 => 'Höhere Energiedichten des Vakuums in und um große Massenansammlungen herum wirken zusätzlich gravitativ und erklären so das Phänomen der Dunklen Materie',
           text_undertitel_h2 => 'Emergente Quantengravitation ist der modifizierten newtonschen Dynamik (MOND) ähnlich',
           //text_titel_discr_h3 => 'Die Quanten-Fluss-Theorie bietet mit der zusätzlichen gravitativen Wirkung des verdichteten Vakuums einer Galaxie eine alternative Erklärung.',
           //text_titel_discr_h3 => 'Eine zusätzliche Gavitation durch verdichtetes Vakuum in einer Galaxie wirkt wie die modifizierte newtonsche Dynamik (MOND) und ähnelt heißer Dunkler Materie (HDM).',
           // text_titel_discr_h3 => 'Eine Wechselwirkung zwischen Materie und Dunkler Energie erzeugt eine Art Higgs-Mechanismus auf großen Skalen in Raum und Zeit\hidden{. Wer die Struktur des Kosmos und des Vakuums versteht, löst das Problem der Dunklen Materie}',
           text_titel_discr_h3 => 'Eine erhöhte Energiedichte des Vakuums in und um große Massenansammlungen herum entfaltet zusätzliche Gravitation',
           jump_ary => array(
                  'OM:FrQFT:Dunkle-Materie:Die-Sache-mit-der-Gravitation-der-Vakuumenergie' => array( headline_text => 'Die Sache mit der Gravitation der Vakuumenergie', headline_text_short => 'Die Sache mit der Gravitation der Vakuumenergie'),
                  'OM:FrQFT:Dunkle-Materie:Gravitative-Wirkung-des-Vakuums' => array( headline_text => 'Gravitative Wirkung des Vakuums', headline_text_short => 'Gravitative Wirkung des Vakuums'),
                  'OM:FrQFT:Dunkle-Materie:Mechanismus-des-Phaenomens-der-Dunklen-Materie' => array( headline_text => 'Mechanismus des Phänomens der Dunklen Materie', headline_text_short => 'Mechanismus des Phänomens der Dunklen Materie'),
                  'OM:FrQFT:Dunkle-Materie:Berechnung-der-Vakuumgravitation' => array( headline_text => 'Berechnung der Vakuumgravitation', headline_text_short => 'Berechnung der Vakuumgravitation'),
                  'OM:FrQFT:Dunkle-Materie:Heisze-Dunkle-Materie-und-MOND-aehnlich' => array( headline_text => 'Heiße Dunkle Materie und MOND ähnlich', headline_text_short => 'Heiße Dunkle Materie und MOND ähnlich'),
                  'OM:FrQFT:Dunkle-Materie:Phaenomene-in-der-Milchstrasse' => array( headline_text => 'Phänomene in der Milchstraße', headline_text_short => 'Phänomene in der Milchstraße'),
                ),
         ),
  'OM:FrQFT:ElektroschwacheWW' =>
    array( url_abs => 'https://nsosp.org/de/Quanten-Fluss-Theorie/Elektroschwache-Wechselwirkung-Teilchenumwandlungen-schwacher-Isospin_de.php',
           url_rel => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/Elektroschwache-Wechselwirkung-Teilchenumwandlungen-schwacher-Isospin_de.php',
           titel => 'Elektroschwache Wechselwirkung, Teilchenumwandlungen und innerer Spin (schwacher Isospin) - Fraktale Quanten-Fluss-Theorie (FrQFT) - Deutsch',
           description => 'Das neue Teilchenmodell gibt der elektroschwachen Kraft und ihrem schwachen Isospin eine reale Ursache. Der neue, innere Spin ergibt sich aus der Vereinheitlichung von Quantenmechanik und Allgemeiner Relativitätstheorie.',
           keywords => '',
           text_titel_h1 => 'Elektroschwache Wechselwirkung, Teilchenumwandlungen und innerer Spin',
           text_titel_short => 'Elektroschwache Wechselwirkung',
           text_undertitel_h2 => 'Das neue Teilchenmodell gibt der elektroschwachen Kraft und ihrem schwachen Isospin eine reale Ursache.',
           text_titel_discr_h3 => 'Der neue, innere Spin, als eine der realen Ursachen des schwachen Isospins, ergibt sich aus der Vereinheitlichung von Quantenmechanik und Allgemeiner Relativitätstheorie.',
           jump_ary => array(
                  'OM:FrQFT:ElektroschwacheWW:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                             
                    'OM:FrQFT:ElektroschwacheWW:Vortext:Ani-Lepton' => array( headline_text => 'Animation '.(++$FrQFT_g_Ani_idx), headline_text_short => 'Animation '.($FrQFT_g_Ani_idx)),
                             
                  'OM:FrQFT:ElektroschwacheWW:Elektromagnetische-WW' => array( headline_text => 'Elektromagnetische Wechselwirkung', headline_text_short => 'Elektromagnetische Wechselwirkung'),
                  'OM:FrQFT:ElektroschwacheWW:Schwache-WW' => array( headline_text => 'Schwache Wechselwirkung', headline_text_short => 'Schwache Wechselwirkung'),
                  'OM:FrQFT:ElektroschwacheWW:Neutrinos' => array( headline_text => 'Neutrinos', headline_text_short => 'Neutrinos'),
                    'OM:FrQFT:ElektroschwacheWW:Elektrisch-neutrales-Lepton' => array( headline_text => 'Abbildung 1', headline_text_short => 'Abbildung 1'),
                  'OM:FrQFT:ElektroschwacheWW:Quarks' => array( headline_text => 'Quarks', headline_text_short => 'Quarks'),
                  'OM:FrQFT:ElektroschwacheWW:Symbolismus' => array( headline_text => 'Symbolismus', headline_text_short => 'Symbolismus'),
                    'OM:FrQFT:ElektroschwacheWW:Leptonen-Quarks-Verhaeltnis-Spins-Antiteilchen' => array( headline_text => 'Abbildung 2', headline_text_short => 'Abbildung 2'),
                  'OM:FrQFT:ElektroschwacheWW:Teilchenumwandlungen' => array( headline_text => 'Teilchenumwandlungen', headline_text_short => 'Teilchenumwandlungen'),
                    'OM:FrQFT:ElektroschwacheWW:Equ-W-minus-Boson-Zerfall' => array( headline_text => 'Esw.3', headline_text_short => 'Esw.3'),
                    'OM:FrQFT:ElektroschwacheWW:Equ-W-minus-Boson-Zerfall-gespiegelt' => array( headline_text => 'Esw.11', headline_text_short => 'Esw.11'),
                ),
         ),
  'OM:FrQFT:Elementarteilchen' =>
    array( url_abs => 'https://nsosp.org/de/Quanten-Fluss-Theorie/Elementarteilchenmodell-mit-Wirkungsquanten-Strings_de.php',
           url_rel => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/Elementarteilchenmodell-mit-Wirkungsquanten-Strings_de.php',
           titel => 'Elementarteilchenmodell mit Wirkungsquanten-Strings - Fraktale Quanten-Fluss-Theorie (FrQFT) - Deutsch',
           description => 'Eine neues, fraktales Elementarteilchenmodell basiert auf Strings aus Wirkungsquanten.',
           keywords => '',
           text_titel_h1 => 'Elementarteilchenmodell mit Wirkungsquanten-Strings',
           text_titel_short => 'Elementarteilchenmodell',
           text_undertitel_h2 => 'Schwärme von Wirkungsquanten fügen sich zu Wirkungsquanten-Strings zusammen',
           text_titel_discr_h3 => 'Eingebettet in einem Vakuum aus Wirkungsquanten sind die Wirkungsquanten-Strings der Elementarteilchen von einer Wolke aus virtuellen Teilchen umgeben. Die geometrische Struktur ihres Strings verleiht ihnen ihre Eigenschaften.',
           jump_ary => array(
                  'OM:FrQFT:Elementarteilchen:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), LiveAni_init => ($FrQFT_g_LiveAni_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                             
                    'OM:FrQFT:Elementarteilchen:Vortext:LiveAni-Photon' => array( headline_text => '3D-Animation '.(++$FrQFT_g_LiveAni_idx)),
                    'OM:FrQFT:Elementarteilchen:Vortext:Ani-Lepton' => array( headline_text => 'Animation '.(++$FrQFT_g_Ani_idx), headline_text_short => 'Animation '.($FrQFT_g_Ani_idx)),
                             
                  'OM:FrQFT:Elementarteilchen:Elementarteilchen-mit-Ruhemasse' => array( headline_text => 'Elementarteilchen mit Ruhemasse', headline_text_short => 'Elementarteilchen mit Ruhemasse'),
                  'OM:FrQFT:Elementarteilchen:Photonen' => array( headline_text => 'Photonen (Lichtteilchen)', headline_text_short => 'Photonen'),
                  'OM:FrQFT:Elementarteilchen:Massentraegheit' => array( headline_text => 'Massenträgheit', headline_text_short => 'Massenträgheit'),
                  'OM:FrQFT:Elementarteilchen:Elektrische-Ladung' => array( headline_text => 'Elektrische Ladung', headline_text_short => 'Elektrische Ladung'),
                  'OM:FrQFT:Elementarteilchen:Higgs-Feld-Mechanismus-traege-Masse' => array( headline_text => 'Higgs-Feld, Higgs-Mechanismus und träge Masse', headline_text_short => 'Higgs-Feld, Higgs-Mechanismus und träge Masse'),
                  'OM:FrQFT:Elementarteilchen:Gravitation' => array( headline_text => 'Gravitation', headline_text_short => 'Gravitation'),
                  'OM:FrQFT:Elementarteilchen:Hadronen' => array( headline_text => 'Hadronen aus Quarks und Gluonen', headline_text_short => 'Hadronen aus Quarks und Gluonen'),
                  'OM:FrQFT:Elementarteilchen:Quantenmechanik' => array( headline_text => 'Quantenmechanik', headline_text_short => 'Quantenmechanik'),
                  'OM:FrQFT:Elementarteilchen:Welleneigenschaften-der-Elementarteilchen' => array( headline_text => 'Welleneigenschaften der Elementarteilchen', headline_text_short => 'Welleneigenschaften der Elementarteilchen'),
                    'OM:FrQFT:Elementarteilchen:Fig-Doppelspaltexperiment' => array( headline_text => 'Abbildung 1', headline_text_short => 'Abbildung 1'),
                  'OM:FrQFT:Elementarteilchen:Virtuelle-Teilchen' => array( headline_text => 'Virtuelle Teilchen', headline_text_short => 'Virtuelle Teilchen'),
                  'OM:FrQFT:Elementarteilchen:Verschraenkung' => array( headline_text => 'Verschränkung', headline_text_short => 'Verschränkung'),
                  'OM:FrQFT:Elementarteilchen:Punktfoermige-Erscheinung' => array( headline_text => 'Punktförmige Erscheinung', headline_text_short => 'Punktförmige Erscheinung'),
                  // 'OM:FrQFT:Elementarteilchen:X' => array( headline_text => 'X', headline_text_short => 'X'),
                ),
         ),
  'OM:FrQFT:Einleitung' =>
    array( url_abs => 'https://nsosp.org/de/Quanten-Fluss-Theorie/Einleitung_de.php',
           url_rel => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/Einleitung_de.php',
           titel => 'Einleitung - Fraktale Quanten-Fluss-Theorie (FrQFT) - Deutsch',
           description => 'Ein tiefgreifendes Verständnis von Raum und Zeit ist notwendig, um die grundlegenden Probleme der heutigen Physik zu lösen – die Physik zu vereinheitlichen.',
           keywords => '',
           text_titel_h1 => 'Einleitung',
           text_titel_short => 'Einleitung',
           //text_undertitel_h2 => 'Ein Prinzip für Alles – A Theory of Everything (TOE)',
           text_undertitel_h2 => 'Vereinheitlichung der Physik in einer neuen Physik',
           //text_titel_discr_h3 => 'Ein tiefes Verständnis von Raum, Zeit und Existenz ist notwendig, um die grundlegenden Probleme der heutigen Physik zu lösen; die Physik zu vereinheitlichen.',
           jump_ary => array(
                  'OM:FrQFT:Einleitung:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), LiveAni_init => ($FrQFT_g_LiveAni_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                             
                    // 'OM:FrQFT:Einleitung:Vortext:X' => array( headline_text => 'X', headline_text_short => 'X'),
                             
                  'OM:FrQFT:Einleitung:Ausgangssituation' => array( headline_text => 'Ausgangssituation der modernen Physik'/* , headline_text_short => 'X' */),
                    'OM:FrQFT:Einleitung:Ausgangssituation:GesuchteVereinheitlichung' => array( headline_text => 'Die gesuchte Vereinheitlichung der Physik bleibt bisher aus'/* , headline_text_short => 'X' */),
                  'OM:FrQFT:Einleitung:Fundierung' => array( headline_text => 'Fundierung der neuen Physik', headline_text_short => 'Fundierung der neuen Physik'),
                    'OM:FrQFT:Einleitung:Fundierung:LiveAni-VakuumElapson' => array( headline_text => '3D-Animation '.(++$FrQFT_g_LiveAni_idx)),
                    'OM:FrQFT:Einleitung:Fundierung:Ansatz-Unterscheidung-Zeit-Alterung' => array( headline_text => 'Ansatz: Unterscheidung von Zeit und Alterung', /* headline_text_short => 'X' */),
                    'OM:FrQFT:Einleitung:Fundierung:Ani-Lepton' => array( headline_text => 'Animation '.(++$FrQFT_g_Ani_idx), headline_text_short => 'Animation '.($FrQFT_g_Ani_idx)),
                    'OM:FrQFT:Einleitung:Fundierung:Folge-LichtUhr-Mat' => array( headline_text => 'Folge: Die Lichtuhr ist realer Bestandteil der Materie', headline_text_short => 'Folge: Die Lichtuhr ist realer Bestandteil der Materie'),
                    'OM:FrQFT:Einleitung:Fundierung:Fig-GravitationspotMulti' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:FrQFT:Einleitung:Fundierung:Fig-Photon' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:FrQFT:Einleitung:Fundierung:LiveAni-Photon' => array( headline_text => '3D-Animation '.(++$FrQFT_g_LiveAni_idx)),
                    'OM:FrQFT:Einleitung:Fundierung:Vakuum' => array( headline_text => 'Hypothese: Das Vakuum und wie es die Wechselwirkungen vermittelt'/*, headline_text_short => 'X'*/),
                  'OM:FrQFT:Einleitung:PhysikNeuVerstehen' => array( headline_text => 'Physik neu verstehen'/*, headline_text_short => 'X'*/),
                ),
         ),
  'OM:FrQFT:Fazit' =>
    array( url_abs => 'https://nsosp.org/de/Quanten-Fluss-Theorie/Fazit_de.php',
           url_rel => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/Fazit_de.php',
           titel => 'Fazit - Fraktale Quanten-Fluss-Theorie (FrQFT) - Deutsch',
           description => '\name[undertitle]{OM:FrQFT:Fazit}.\hidden{ – \name[description]{OM:FrQFT:Fazit}.}',
           keywords => '',
           text_titel_h1 => 'Fazit',
           text_titel_short => 'Fazit',
           text_undertitel_h2 => 'Was wir lernen',
           // text_titel_discr_h3 => '',
           jump_ary => array(
                  'OM:FrQFT:Fazit:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                             
                  'OM:FrQFT:Fazit:Quantenphysik' => array( headline_text => 'Quantenphysik', headline_text_short => 'Quantenphysik'),
                             
                  'OM:FrQFT:Fazit:Flacher-Kosmos' => array( headline_text => 'Flacher Kosmos', headline_text_short => 'Flacher Kosmos'),
                             
                  'OM:FrQFT:Fazit:Gravitation' => array( headline_text => 'Gravitation', headline_text_short => 'Gravitation'),
                ),
         ),
  'OM:FrQFT:FirstPrinciples' =>
    array( url_abs => 'https://nsosp.org/de/Quanten-Fluss-Theorie/First-Principles-Neue-Physik.php',
           url_rel => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/First-Principles-Neue-Physik.php',
           titel => 'First-Principles der neuen Physik - Fraktale Quanten-Fluss-Theorie (FrQFT) - Deutsch',
           description => 'Die Formulierung allgemeiner Naturprinzipien',
           keywords => '',
           text_titel_h1 => 'First-Principles der neuen Physik',
           text_titel_short => 'First-Principles der neuen Physik',
           text_undertitel_h2 => 'Die Formulierung allgemeiner Naturprinzipien',
           text_titel_discr_h3 => '',
           jump_ary => array(
                  'OM:FrQFT:FirstPrinciples:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                    'OM:FrQFT:FirstPrinciples:Vortext:Existenzprinzip' => array( headline_text => 'Existenzprinzip', headline_text_short => 'Existenzprinzip'),
                    'OM:FrQFT:FirstPrinciples:Vortext:Eigenschaftsprinzip' => array( headline_text => 'Eigenschaftsprinzip', headline_text_short => 'Eigenschaftsprinzip'),
                    'OM:FrQFT:FirstPrinciples:Vortext:Bewegungsprinzip' => array( headline_text => 'Bewegungsprinzip', headline_text_short => 'Bewegungsprinzip'),
                    'OM:FrQFT:FirstPrinciples:Vortext:Vereinfachungsprinzip' => array( headline_text => 'Vereinfachungsprinzip', headline_text_short => 'Vereinfachungsprinzip'),
                    'OM:FrQFT:FirstPrinciples:Vortext:Fraktalitaetsprinzip' => array( headline_text => 'Fraktalitätsprinzip', headline_text_short => 'Fraktalitätsprinzip'),
                    'OM:FrQFT:FirstPrinciples:Vortext:Abzaehlprinzip' => array( headline_text => 'Abzählprinzip', headline_text_short => 'Abzählprinzip'),
                    'OM:FrQFT:FirstPrinciples:Vortext:Equ-EnergieSumWQEnergie' => array( headline_text => 'FP.1'),
                    'OM:FrQFT:FirstPrinciples:Vortext:Equ-EMasseSumWQEnergie' => array( headline_text => $nSOSp_g_formelName_FP_2),
                    'OM:FrQFT:FirstPrinciples:Vortext:Equ-E-ele-aequi-zu-Masse' => array( headline_text => $nSOSp_g_formelName_FP_3),
                    'OM:FrQFT:FirstPrinciples:Vortext:Wechselwirkungsprinzip' => array( headline_text => 'Wechselwirkungsprinzip', headline_text_short => 'Wechselwirkungsprinzip'),
                ),
         ),
  'OM:FrQFT:Gravitation' =>
    array( url_abs => 'https://nsosp.org/de/Quanten-Fluss-Theorie/Gravitation-Higgs-Feld-Dichte_de.php',
           url_rel => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/Gravitation-Higgs-Feld-Dichte_de.php',
           titel => 'Emergente Gravitation - Fraktale Quanten-Fluss-Theorie (FrQFT) - Deutsch',
           //description => 'Der Eindruck der gekrümmten Raumzeit der Allgemeinen Relativitätstheorie entsteht in der Quanten-Fluss-Theorie durch eine variable Dichte- und Bewegungsverteilung der Elapsonen und Wirkungsquanten.',
           description => 'Raumzeitkrümmung als emergenter Dichtegradient der Vakuumenergie um eine Masse. Der Eindruck der gekrümmten Raumzeit der Allgemeinen Relativitätstheorie entsteht in der Quanten-Fluss-Theorie durch eine variable Dichte- und Bewegungsverteilung der Elapsonen und Wirkungsquanten des Vakuums.',
           keywords => '',
           //text_titel_h1 => 'Gravitation und Higgs-Feld-Dichte',
           text_titel_h1 => 'Emergente Gravitation',
           text_titel_short => 'Emergente Gravitation',
           text_undertitel_h2 => 'Raumzeitkrümmung als emergenter Dichtegradient der Vakuumenergie um eine Masse',
           text_titel_discr_h3 => 'Der Eindruck der gekrümmten Raumzeit der Allgemeinen Relativitätstheorie entsteht durch eine variable Dichte- und Bewegungsverteilung der Elapsonen und Wirkungsquanten des Vakuums',
           jump_ary => array(
                  'OM:FrQFT:Gravitation:Vakuumenergie-und-ihre-Gravitation' => array( headline_text => 'Vakuumenergie und ihre Gravitation', headline_text_short => 'Vakuumenergie und ihre Gravitation'),
                  'OM:FrQFT:Gravitation:Vakuum-als-Traeger-des-Gravitationsfelds' => array( headline_text => 'Vakuum als Träger des Gravitationsfelds', headline_text_short => 'Vakuum als Träger des Gravitationsfelds'),
                  'OM:FrQFT:Gravitation:Mechanismus-der-Gravitation' => array( headline_text => 'Mechanismus der Gravitation', headline_text_short => 'Mechanismus der Gravitation'),
                  'OM:FrQFT:Gravitation:Laengenkontraktion-im-Gravitationsfeld' => array( headline_text => 'Längenkontraktion im Gravitationsfeld', headline_text_short => 'Längenkontraktion im Gravitationsfeld'),
                    'OM:FrQFT:Gravitation:Laengenkontraktion-im-Gravitationsfeld:Equ-GraLKEinstein' => array( headline_text => 'Gra.LK.1'),
                  'OM:FrQFT:Gravitation:Zeitdilatation-im-Gravitationsfeld' => array( headline_text => 'Zeitdilatation im Gravitationsfeld', headline_text_short => 'Zeitdilatation im Gravitationsfeld'),
                  'OM:FrQFT:Gravitation:Variable-Vakuumenergie-und-Higgs-Feld-Dichte' => array( headline_text => 'Variable Vakuumenergie und Higgs-Feld-Dichte', headline_text_short => 'Variable Vakuumenergie und Higgs-Feld-Dichte'),
                  'OM:FrQFT:Gravitation:Elementarteilchen-Frequenz-im-Gravitationsfeld' => array( headline_text => 'Elementarteilchen-Frequenz im Gravitationsfeld', headline_text_short => 'Elementarteilchen-Frequenz im Gravitationsfeld'),
                  'OM:FrQFT:Gravitation:Traege-und-schwere-Masse-im-Gravitationsfeld' => array( headline_text => 'Träge und schwere Masse im Gravitationsfeld', headline_text_short => 'Träge und schwere Masse im Gravitationsfeld'),
                  'OM:FrQFT:Gravitation:Schwarze-Loecher' => array( headline_text => 'Schwarze Löcher', headline_text_short => 'Schwarze Löcher'),
                  'OM:FrQFT:Gravitation:Phaenomen-der-Dunkle-Materie-oder-MOND' => array( headline_text => 'Phänomen der Dunklen Materie oder MOND', headline_text_short => 'Phänomen der Dunklen Materie oder MOND'),
                ),
         ),
  'OM:FrQFT:Lepton' =>
    array( url_abs => 'https://nsosp.org/de/Quanten-Fluss-Theorie/Leptonen-Modell-Elektron-Positron-Myon-Tauon-Neutrino_de.php',
           url_rel => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/Leptonen-Modell-Elektron-Positron-Myon-Tauon-Neutrino_de.php',
           titel => 'Leptonen-Modell, Elektron/Positron, Myon, Tauon, Neutrino - Fraktale Quanten-Fluss-Theorie (FrQFT) - Deutsch',
           // description => 'Das neue Leptonen-Modell beschreibt, wie die elektroschwache Ladung die Gravitation sowie die Massen von Elektron/Positron, Myon, Tauon und Neutrino entstehen.',
           description => '\name[undertitle]{OM:FrQFT:Lepton}. – \name[description]{OM:FrQFT:Lepton}.',
           keywords => '',
           text_titel_h1 => 'Leptonen-Modell \\\\ \color{*TitleAdd}{<small>Elektron, Myon, Tauon und Neutrinos</small>}',
           text_titel_short => 'Leptonen-Modell',
           // text_undertitel_h2 => 'Aus den bekannten Eigenschaften der Leptonen lässt sich mit Hilfe der First-Principles die Struktur der Leptonen-Strings verstehen',
           text_undertitel_h2 => 'Ein neuartiges String-Modell trägt die Eigenschaften der Leptonen',
           text_titel_discr_h3 => 'Durch die Lösung des ›Problems der Zeit‹ lässt sich mit Hilfe der First-Principles die Struktur der Leptonen-Strings verstehen',
           jump_ary => array(
                  'OM:FrQFT:Lepton:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                    'OM:FrQFT:Lepton:Vortext:Ani-Lepton' => array( headline_text => 'Animation '.(++$FrQFT_g_Ani_idx)),
                  // 'OM:FrQFT:Lepton:Zeit-und-Alterung' => array( headline_text => 'Zeit und Alterung', headline_text_short => 'Zeit und Alterung'),
                  'OM:FrQFT:Lepton:Zeit-und-Alterung' => array( headline_text => 'Lösung des ›Problems der Zeit‹'/*, headline_text_short => ''*/),
                  'OM:FrQFT:Lepton:Naturphilosophie-der-Mechanik' => array( headline_text => 'Naturphilosophie der Mechanik'/*, headline_text_short => ''*/),
                  'OM:FrQFT:Lepton:Berechnung-der-String-Mechanik' => array( headline_text => 'Berechnung der String-Mechanik'/*, headline_text_short => ''*/),
                    'OM:FrQFT:Lepton:Berechnung-der-String-Mechanik:Equ-LG-aus-Frequenz-Lambda' => array( headline_text => 'Lep.Mod.1'),
                    'OM:FrQFT:Lepton:Berechnung-der-String-Mechanik:Equ-EinsteinEnergieLichtQuant' => array( headline_text => $nSOSp_g_formelName_FP_2),
                    'OM:FrQFT:Lepton:Berechnung-der-String-Mechanik:Equ-E-ele-aequi-zu-Masse' => array( headline_text => $nSOSp_g_formelName_FP_3),
                    'OM:FrQFT:Lepton:Berechnung-der-String-Mechanik:Equ-Frequenz-aus-Spin-Geschw-Radius' => array( headline_text => 'Lep.Mod.7'),
                    'OM:FrQFT:Lepton:Berechnung-der-String-Mechanik:Equ-Masse-Radius' => array( headline_text => 'Lep.Mod.12'),
                    'OM:FrQFT:Lepton:Berechnung-der-String-Mechanik:Equ-Spin-Lep' => array( headline_text => 'Lep.Mod.14'),
                    'OM:FrQFT:Lepton:Berechnung-der-String-Mechanik:Equ-Spin-Geschw-aus-LG' => array( headline_text => 'Lep.Mod.19'),
                    'OM:FrQFT:Lepton:Berechnung-der-String-Mechanik:Equ-LG-aus-Spin-Geschw' => array( headline_text => 'Lep.Mod.20'),
                    'OM:FrQFT:Lepton:Berechnung-der-String-Mechanik:Equ-c-licht-rot-aus-c-spin' => array( headline_text => 'Lep.Mod.28'),
                    'OM:FrQFT:Lepton:Berechnung-der-String-Mechanik:Equ-r-licht-rot-aus-r-spin' => array( headline_text => 'Lep.Mod.37'),
                    'OM:FrQFT:Lepton:Berechnung-der-String-Mechanik:Equ-r-spin-aus-Masse-LG' => array( headline_text => 'Lep.Mod.41'),
                    'OM:FrQFT:Lepton:Berechnung-der-String-Mechanik:Equ-r-wq-rot-aus-r-spin' => array( headline_text => 'Lep.Mod.64'),
                    'OM:FrQFT:Lepton:Berechnung-der-String-Mechanik:Equ-r-wq-rot-aus-hbar-m-ele-c' => array( headline_text => 'Lep.Mod.66'),
                    'OM:FrQFT:Lepton:Berechnung-der-String-Mechanik:StarkeWechselwirkung' => array( headline_text => 'Starke Wechselwirkung'/*, headline_text_short => ''*/),
                  'OM:FrQFT:Lepton:Elektrische-Ladung' => array( headline_text => 'Elektrische Ladung', headline_text_short => 'Elektrische Ladung'),
                    'OM:FrQFT:Lepton:Elektrisch-geladenes-Lepton' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx)),
                  'OM:FrQFT:Lepton:Schwache-Ladung' => array( headline_text => 'Schwache Ladung', headline_text_short => 'Schwache Ladung'),
                  'OM:FrQFT:Lepton:Masse-Impuls-Energie' => array( headline_text => 'Masse, Impuls und Energie', headline_text_short => 'Masse, Impuls und Energie'),
                  'OM:FrQFT:Lepton:Quantengravitation' => array( headline_text => 'Quantengravitation', headline_text_short => 'Quantengravitation'),
                  'OM:FrQFT:Lepton:Spins' => array( headline_text => 'Spins', headline_text_short => 'Spins'),
                  'OM:FrQFT:Lepton:Radius' => array( headline_text => 'Radius', headline_text_short => 'Radius'),
                  'OM:FrQFT:Lepton:Antiteilchen' => array( headline_text => 'Antiteilchen', headline_text_short => 'Antiteilchen'),
                  'OM:FrQFT:Lepton:Neutrinos' => array( headline_text => 'Neutrinos', headline_text_short => 'Neutrinos'),
                    'OM:FrQFT:Lepton:Elektrisch-neutrales-Lepton' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx)),
                  'OM:FrQFT:Lepton:Familien-und-Generationen' => array( headline_text => 'Familien und Generationen', headline_text_short => 'Familien und Generationen'),
                  'OM:FrQFT:Lepton:Quantenmechanik' => array( headline_text => 'Quantenmechanik', headline_text_short => 'Quantenmechanik'),
                  'OM:FrQFT:Lepton:Welle-Teilchen-Dualismus' => array( headline_text => 'Welle-Teilchen-Dualismus', headline_text_short => 'Welle-Teilchen-Dualismus'),
                  'OM:FrQFT:Lepton:Berechnungen' => array( headline_text => 'Berechnungen', headline_text_short => 'Berechnungen'),
                ),
         ),
   'OM:FrQFT:Literatur' =>
    array( url_abs => 'https://nsosp.org/de/Quanten-Fluss-Theorie/Literatur_de.php',
           url_rel => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/Literatur_de.php',
           titel => 'Literatur - Fraktale Quanten-Fluss-Theorie (FrQFT) - Deutsch',
           description => 'Literatur zur fraktalen Quanten-Fluss-Theorie.',
           keywords => '',
           text_titel_h1 => 'Literatur',
           text_titel_short => 'Literatur',
           text_undertitel_h2 => 'und Informationen',
           //text_titel_discr_h3 => 'Vereinheitlichte Physik auf Basis eines selbstorganisierten, fraktalen Systems von lichtähnlichen, zu Strings verbundenen Wirkungsquanten.',
           jump_ary => array(
                ),
         ),
  'OM:FrQFT:NotwenVereinheit' =>
    array( url_abs => 'https://nsosp.org/de/Quanten-Fluss-Theorie/Notwendige-Vereinheitlichung-Physik-Dilemma_de.php',
           url_rel => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/Notwendige-Vereinheitlichung-Physik-Dilemma_de.php',
           titel => 'Notwendige Vereinheitlichung der Physik - Fraktale Quanten-Fluss-Theorie (FrQFT) - Deutsch',
           description => 'Ungelöste Probleme treiben die Suche nach einer Vereinheitlichung in einer neuen Physik voran.',
           keywords => '',
           text_titel_h1 => 'Notwendige Vereinheitlichung der Physik',
           text_titel_short => 'Notwendige Vereinheitlichung',
           //text_undertitel_h2 => 'Das Dilemma der heutigen Physik erfordert ein Umdenken',
           text_undertitel_h2 => 'Ungelöste Probleme treiben die Suche nach einer Vereinheitlichung in einer neuen Physik voran',
           text_titel_discr_h3 => '',
           jump_ary => array(
                  'OM:FrQFT:NotwenVereinheit:Problem-der-Zeit' => array( headline_text => 'Problem der Zeit', headline_text_short => 'Problem der Zeit'),
                  'OM:FrQFT:NotwenVereinheit:Problem-der-Quantengravitation' => array( headline_text => 'Problem der Quantengravitation', headline_text_short => 'Problem der Quantengravitation'),
                  'OM:FrQFT:NotwenVereinheit:Problem-der-Feuerwand' => array( headline_text => 'Problem der Feuerwand', headline_text_short => 'Problem der Feuerwand'),
                  'OM:FrQFT:NotwenVereinheit:Problem-der-Dunklen-Materie' => array( headline_text => 'Problem der Dunklen Materie', headline_text_short => 'Problem der Dunklen Materie'),
                  'OM:FrQFT:NotwenVereinheit:Problem-der-kosmologischen-Konstanten' => array( headline_text => 'Problem der kosmologischen Konstanten', headline_text_short => 'Problem der kosmologischen Konstanten'),
                  'OM:FrQFT:NotwenVereinheit:Problem-der-Dunklen-Energie' => array( headline_text => 'Problem der Dunklen Energie', headline_text_short => 'Problem der Dunklen Energie'),
                  'OM:FrQFT:NotwenVereinheit:Problem-der-Singularitaeten' => array( headline_text => 'Problem der Singularitäten', headline_text_short => 'Problem der Singularitäten'),
                  'OM:FrQFT:NotwenVereinheit:Probleme-der-Quantenchromodynamik' => array( headline_text => 'Probleme der Quantenchromodynamik', headline_text_short => 'Probleme der Quantenchromodynamik'),
                  'OM:FrQFT:NotwenVereinheit:Problem-der-Naturkonstanten' => array( headline_text => 'Problem der Naturkonstanten', headline_text_short => 'Problem der Naturkonstanten'),
                ),
         ),
  'OM:FrQFT:Meetup-Physik-Neu-Sehen-Ergruenden' =>
    array( url_abs => 'https://nsosp.org/de/Quanten-Fluss-Theorie/Meetup-Physik-Neu-Sehen-Ergruenden.php',
           url_rel => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/Meetup-Physik-Neu-Sehen-Ergruenden.php',
           titel => 'Meetup: Physik Neu Sehen und Ergründen - Fraktale Quanten-Fluss-Theorie (FrQFT) - Deutsch',
           description => 'Neue Perspektiven auf die Grundlagen der Physik.',
           keywords => '',
           text_titel_h1 => 'Meetup: Physik Neu Sehen und Ergründen',
           text_titel_short => 'Meetup: Physik Neu Sehen und Ergründen',
           text_undertitel_h2 => 'Neue Perspektiven auf die Grundlagen der Physik',
           //text_titel_discr_h3 => 'Unser Achtsamkeitsprozess, als zentraler Regelprozess des Lebens, ist die Grundlage unseres Gedeihens und unserer Heilung',
           jump_ary => array(
                  // 'OM:FrQFT:Meetup-Physik-Neu-Sehen-Ergruenden:X' => array( headline_text => 'X', headline_text_short => 'X'),
                ),
         ),
  'OM:FrQFT:Quantenchromodynamik' =>
    array( url_abs => 'https://nsosp.org/de/Quanten-Fluss-Theorie/Quantenchromodynamik-Hadronen-Quarks-Gluonen_de.php',
           url_rel => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/Quantenchromodynamik-Hadronen-Quarks-Gluonen_de.php',
           titel => 'Quantenchromodynamik, starke Wechselwirkung, Hadronen, Quarks, Gluonen - Fraktale Quanten-Fluss-Theorie (FrQFT) - Deutsch',
           description => 'Die Quantenchromodynamik in der Quanten-Fluss-Theorie basiert auf einer Symmetriebrechung der Farbpolarisation.',
           keywords => '',
           text_titel_h1 => 'Quantenchromodynamik, starke Wechselwirkung (Hadronen-Modell) \\\\ \color{*TitleAdd}{<small>in der Quanten-Fluss-Theorie</small>}',
           text_titel_short => 'Quantenchromodynamik (Hadronen-Modell)',
           text_undertitel_h2 => 'Ein Symmetriebruch der Farbpolarisation des Leptonen-Wirkungsquanten-Strings bringt Quarks und Gluonen hervor',
           text_titel_discr_h3 => '',
           jump_ary => array(
                  'OM:FrQFT:Quantenchromodynamik:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), LiveAni_init => ($FrQFT_g_LiveAni_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                  'OM:FrQFT:Quantenchromodynamik:FarbPolUndLadung' => array( headline_text => 'Farbpolarisation und Farbladung', headline_text_short => 'Farbpolarisation und Farbladung'),
                    'OM:FrQFT:Quantenchromodynamik:FarbPolUndLadung:LiveAni-VakuumElapson' => array( headline_text => '3D-Animation '.(++$FrQFT_g_LiveAni_idx)),
                    'OM:FrQFT:Quantenchromodynamik:FarbPolUndLadung:Fig-Wirkungsquant-ungebrochen' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:FrQFT:Quantenchromodynamik:FarbPolUndLadung:Fig-Elapson-Farbpolarisation' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:FrQFT:Quantenchromodynamik:FarbPolUndLadung:Fig-UnpolPhotFarbpol6pol' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                             
                  'OM:FrQFT:Quantenchromodynamik:Quarks' => array( headline_text => 'Quarks', headline_text_short => 'Quarks'),
                    'OM:FrQFT:Quantenchromodynamik:Quarks:Fig-QuarkProton' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                             
                  'OM:FrQFT:Quantenchromodynamik:Gluonen' => array( headline_text => 'Gluonen', headline_text_short => 'Gluonen'),
                             
                  'OM:FrQFT:Quantenchromodynamik:Confinement' => array( headline_text => 'Confinement', headline_text_short => 'Confinement'),
                ),
         ),
  'OM:FrQFT:Quantengravitation' =>
    array( url_abs => 'https://nsosp.org/de/Quanten-Fluss-Theorie/Quantengravitation-der-Elementarteilchen_de.php',
           url_rel => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/Quantengravitation-der-Elementarteilchen_de.php',
           titel => 'Quantengravitation der Elementarteilchen - Fraktale Quanten-Fluss-Theorie (FrQFT) - Deutsch',
           //description => 'Das Teilchenmodell der Quanten-Fluss-Theorie beschreibt die Ursache der Quantengravitation und vereinheitlicht so die Quantenmechanik mit der Relativitätstheorie.',
           description => 'Impulskegel ihrer Wirkungsquanten-Strings verlangsamen und beugen die Bewegung lichtähnlicher Strukturen in ihrem Umfeld. Die Gravitation der Allgemeinen Relativitätstheorie ergibt sich als emergentes Phänomen der Beugung lichtähnlicher rotierender Strukturen in den gravitativ angezogenen Elementarteilchen-Strings.',
           keywords => '',
           text_titel_h1 => 'Quantengravitation der Elementarteilchen',
           text_titel_short => 'Quantengravitation der Elementarteilchen',
           //text_undertitel_h2 => 'Die Allgemeine Relativitätstheorie in der Quanten-Fluss-Theorie – ein Lichtverlangsamungs- und Lichtbeugungseffekt',
           // text_undertitel_h2 => 'Impulskegel ihrer Wirkungsquanten-Strings verlangsamen und beugen die Bewegung lichtähnlicher Strukturen in ihrem Umfeld',
           text_undertitel_h2 => 'Die Gravitation der Allgemeinen Relativitätstheorie offenbart sich als emergentes Phänomen der Beugung lichtähnlicher Strukturen in einem Modell von Elementarteilchen-Strings neuer Art',
           // text_titel_discr_h3 => 'Die Gravitation der Allgemeinen Relativitätstheorie ergibt sich als emergentes Phänomen der Beugung lichtähnlicher rotierender Strukturen in den gravitativ angezogenen Elementarteilchen-Strings',
           text_titel_discr_h3 => 'Rotierende Impulskegel der neuen Feinstruktur der gravitativ wirkenden Elementarteilchen-Strings einer Zentralmasse verlangsamen und beugen die Bewegung lichtähnlicher Strukturen in ihrem Umfeld und führen so zur Quantengravitation',
           jump_ary => array(
                  'OM:FrQFT:Quantengravitation:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), LiveAni_init => ($FrQFT_g_LiveAni_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                    // #!: Wiederholt in "Mechanismus der Gravitation"! Dort mit fester Nummer !!!!
                    'OM:FrQFT:Quantengravitation:Vortext:Fig-Gravitation-Masse' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:FrQFT:Quantengravitation:Vortext:Ani-Lepton' => array( headline_text => 'Animation '.(++$FrQFT_g_Ani_idx), headline_text_short => 'Animation '.($FrQFT_g_Ani_idx)),
                    'OM:FrQFT:Quantengravitation:Vortext:LiveAni-VakuumElapson' => array( headline_text => '3D-Animation '.(++$FrQFT_g_LiveAni_idx)),
                    'OM:FrQFT:Quantengravitation:Vortext:Graviradiation' => array( headline_text => 'Graviradiation – eine neue Wechselwirkung', headline_text_short => 'Graviradiation'),
                             
                  'OM:FrQFT:Quantengravitation:VereinfModellQGravitation' => array( headline_text => 'Vereinfachtes Modell der Quantengravitation', headline_text_short => 'Vereinfachtes Modell der Quantengravitation'),
                    'OM:FrQFT:Quantengravitation:Fig-GraviLeptonWirkung' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:FrQFT:Quantengravitation:VereinfModellQGravitation:VereinfString' => array( headline_text => 'Vereinfachter Wirkungsquanten-String', headline_text_short => 'Vereinfachter Wirkungsquanten-String'),
                    'OM:FrQFT:Quantengravitation:VereinfModellQGravitation:WarumImpulskegel' => array( headline_text => 'Warum Impulskegel?', headline_text_short => 'Warum Impulskegel?'),
                    'OM:FrQFT:Quantengravitation:VereinfModellQGravitation:WQIUmgekehrtProport' => array( headline_text => 'Wirkungsquanten-Impulse verringern ihre Intensität im Raum mit \lm{ \frac{ 1 }{ r } }', headline_text_short => 'Wirkungsquanten-Impulse verringern ihre Intensität im Raum mit \term{1/r}'),
                             
                  'OM:FrQFT:Quantengravitation:Lichtverlangsamung' => array( headline_text => 'Lichtverlangsamung', headline_text_short => 'Lichtverlangsamung'),
                    'OM:FrQFT:Quantengravitation:Fig-GraviLeptonLichtbahn' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:FrQFT:Quantengravitation:Lichtverlangsamung:Equ-c-eff-tan' => array( headline_text => 'QGra.LV.3'),
                    'OM:FrQFT:Quantengravitation:Lichtverlangsamung:Equ-c-eff-rad' => array( headline_text => 'QGra.LV.18'),
                    'OM:FrQFT:Quantengravitation:Lichtverlangsamung:Equ-c-eff' => array( headline_text => 'QGra.LV.19'),
                    'OM:FrQFT:Quantengravitation:Lichtverlangsamung:Equ-h-eff' => array( headline_text => 'QGra.LV.21'),
                    'OM:FrQFT:Quantengravitation:Lichtverlangsamung:Equ-DetektWellenlaengeAlt' => array( headline_text => 'ZAF.RED.1'),
                    'OM:FrQFT:Quantengravitation:Lichtverlangsamung:Equ-h-eff-aus-f-ele' => array( headline_text => 'QGra.LV.37'),
                    'OM:FrQFT:Quantengravitation:Lichtverlangsamung:Equ-EinsteinEnergieLichtQuant-1' => array( headline_text => $nSOSp_g_formelName_Un_10),
                    'OM:FrQFT:Quantengravitation:Lichtverlangsamung:Equ-E-aus-omega' => array( headline_text => 'QGra.LV.42'),
                    'OM:FrQFT:Quantengravitation:Lichtverlangsamung:Equ-E-ele-aequi-zu-Masse-1' => array( headline_text => $nSOSp_g_formelName_FP_3),
                    'OM:FrQFT:Quantengravitation:Lichtverlangsamung:Equ-EMasseSumWQEnergie-1' => array( headline_text => $nSOSp_g_formelName_FP_2),
                    'OM:FrQFT:Quantengravitation:Lichtverlangsamung:Equ-T-kegel' => array( headline_text => 'QGra.LV.53'),
                    'OM:FrQFT:Quantengravitation:Lichtverlangsamung:NaeherungGrosseAbstaend' => array( headline_text => 'Näherung bei großen Abständen', headline_text_short => 'Näherung bei großen Abständen'),
                    'OM:FrQFT:Quantengravitation:Lichtverlangsamung:Equ-h-ele-eff' => array( headline_text => 'QGra.LV.64'),
                    'OM:FrQFT:Quantengravitation:Lichtverlangsamung:Equ-v-ele-abl' => array( headline_text => 'QGra.LV.67'),
                    'OM:FrQFT:Quantengravitation:Lichtverlangsamung:Equ-v-ele-abl-aus-m-ele-r' => array( headline_text => 'QGra.LV.68'),
                    'OM:FrQFT:Quantengravitation:Lichtverlangsamung:Equ-h-M-eff' => array( headline_text => 'QGra.LV.96'),
                    'OM:FrQFT:Quantengravitation:Lichtverlangsamung:Equ-g-s' => array( headline_text => 'QGra.LV.100'),
                    'OM:FrQFT:Quantengravitation:Lichtverlangsamung:Equ-v-abl' => array( headline_text => 'QGra.LV.103'),
                    'OM:FrQFT:Quantengravitation:Lichtverlangsamung:Equ-GraLGEinstein' => array( headline_text => 'QGra.LV.106'),
                    'OM:FrQFT:Quantengravitation:Lichtverlangsamung:Equ-GraviKonstStruktur' => array( headline_text => 'QGra.LV.107'),
                             
                  'OM:FrQFT:Quantengravitation:Struktur-Gravitationskonstante' => array( headline_text => 'Struktur der Gravitationskonstanten', headline_text_short => 'Struktur der Gravitationskonstanten'),
                    'OM:FrQFT:Quantengravitation:Struktur-Gravitationskonstante:Equ-GraviKonstAnhaeng' => array( headline_text => 'QGra.SG.2'),
                             
                  'OM:FrQFT:Quantengravitation:Laengenkontraktion' => array( headline_text => 'Längenkontraktion', headline_text_short => 'Längenkontraktion'),
                             
                  'OM:FrQFT:Quantengravitation:Lichtbeugung' => array( headline_text => 'Lichtbeugung', headline_text_short => 'Lichtbeugung'),
                    'OM:FrQFT:Quantengravitation:Lichtbeugung:Fig-GravitationPhotonBeugung' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                             
                  'OM:FrQFT:Quantengravitation:Mechanismus-der-Gravitation' => array( headline_text => 'Mechanismus der Gravitation', headline_text_short => 'Mechanismus der Gravitation'),
                    // #!: Duplikat vom Vortext!
                    'OM:FrQFT:Quantengravitation:Mechanismus-der-Gravitation:Fig-GravitationMasse' => array( headline_text => 'Abbildung 1 (Duplikat)', headline_text_short => 'Abbildung 1'),
                             
                  'OM:FrQFT:Quantengravitation:Keine-Singularitaet' => array( headline_text => 'Keine problematische Singularität', headline_text_short => 'Keine Singularität'),
                             
                  'OM:FrQFT:Quantengravitation:PhaenoDunkMat' => array( headline_text => 'Phänomen der Dunklen Materie', headline_text_short => 'Phänomen der Dunklen Materie'),
                    'OM:FrQFT:Quantengravitation:PhaenoDunkMat:Fig-KosmosEuklid' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:FrQFT:Quantengravitation:PhaenoDunkMat:Fig-GravitationspotMulti' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                ),
         ),
  'OM:FrQFT:Universum-SchwarzeLoecher-Kosmos-Urknall' =>
    array( url_abs => 'https://nsosp.org/de/Quanten-Fluss-Theorie/Universum-Schwarze-Loecher-Kosmos-Urknall_de.php',
           url_rel => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/Universum-Schwarze-Loecher-Kosmos-Urknall_de.php',
           titel => 'Universum, Schwarze Löcher, Kosmos und Urknall - Fraktale Quanten-Fluss-Theorie (FrQFT) - Deutsch',
           description => 'Die fraktale Struktur des Universums, in der der Urknall eines Kosmos die Innensicht der Entstehung eines Schwarzen Lochs ist.',
           keywords => '',
           text_titel_h1 => 'Universum, Schwarze Löcher, Kosmos und Urknall',
           text_titel_short => 'Universum, Schwarze Löcher, Kosmos und Urknall',
           text_undertitel_h2 => 'Die fraktale Struktur des Universums',
           text_titel_discr_h3 => 'Der Urknall eines Kosmos ist die Innensicht der Entstehung eines Schwarzen Lochs',
           jump_ary => array(
                  // 'OM:FrQFT:Universum-SchwarzeLoecher-Kosmos-Urknall:X' => array( headline_text => 'X', headline_text_short => 'X'),
                ),
         ),
  'OM:FrQFT:Vakuum' =>
    array( url_abs => 'https://nsosp.org/de/Quanten-Fluss-Theorie/Vakuum-Higgs-Mechanismus-und-Gravitation_de.php',
           url_rel => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/Vakuum-Higgs-Mechanismus-und-Gravitation_de.php',
           titel => 'Vakuum, Higgs-Mechanismus und Gravitation - Fraktale Quanten-Fluss-Theorie (FrQFT) - Deutsch',
           description => 'Die Grundstruktur des Vakuums entsteht aus der inneren Gravitation der Vakuumenergie.',
           keywords => '',
           text_titel_h1 => 'Vakuum, Higgs-Feld und Wechselwirkungen',
           text_titel_short => 'Vakuum, Higgs-Feld und Wechselwirkungen',
           text_undertitel_h2 => 'Vakuum verstehen heißt Gravitation verstehen und die Grundlage für die Wechselwirkungen des Standarmodells der Teilchenphysik erkennen',
           text_titel_discr_h3 => 'Die Grundstruktur des Vakuums entsteht aus der inneren Gravitation der Vakuumenergie und liefert die Grundlage für alle Wechselwirkungen.',
           jump_ary => array(
                  'OM:FrQFT:Vakuum:Higgs-Feld-und-Higgs-Mechanismus' => array( headline_text => 'Higgs-Feld und Higgs-Mechanismus', headline_text_short => 'Higgs-Feld und Higgs-Mechanismus'),
                  'OM:FrQFT:Vakuum:Grundstruktur-des-Vakuums' => array( headline_text => 'Grundstruktur des Vakuums', headline_text_short => 'Grundstruktur des Vakuums'),
                  'OM:FrQFT:Vakuum:Erhaltungssaetze' => array( headline_text => 'Erhaltungssätze', headline_text_short => 'Erhaltungssätze'),
                  'OM:FrQFT:Vakuum:Gravitationsfelder' => array( headline_text => 'Gravitationsfelder', headline_text_short => 'Gravitationsfelder'),
                  'OM:FrQFT:Vakuum:Elektroschwache-Felder' => array( headline_text => 'Elektroschwache Felder', headline_text_short => 'Elektroschwache Felder'),
                  'OM:FrQFT:Vakuum:Starke-Felder' => array( headline_text => 'Starke Felder', headline_text_short => 'Starke Felder'),
                  'OM:FrQFT:Vakuum:Quantenfluktuationen' => array( headline_text => 'Quantenfluktuationen', headline_text_short => 'Quantenfluktuationen'),
                  'OM:FrQFT:Vakuum:Fraktales-Vakuum' => array( headline_text => 'Fraktales Vakuum', headline_text_short => 'Fraktales Vakuum'),
                  // 'OM:FrQFT:Vakuum:X' => array( headline_text => 'X', headline_text_short => 'X'),
                ),
         ),
  'OM:FrQFT:Vergleich' =>
    array( url_abs => 'https://nsosp.org/de/Quanten-Fluss-Theorie/Vergleich-mit-anderen-Theorien_de.php',
           url_rel => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/Vergleich-mit-anderen-Theorien_de.php',
           titel => 'Vergleich mit anderen Theorien - Fraktale Quanten-Fluss-Theorie (FrQFT) - Deutsch',
           description => 'Was verbindet die Quanten-Fluss-Theorie mit und was unterscheidet sie von anderen Theorien?',
           keywords => '',
           text_titel_h1 => 'Vergleich mit anderen Theorien',
           text_titel_short => 'Vergleich mit anderen Theorien',
           text_undertitel_h2 => 'Was verbindet die Quanten-Fluss-Theorie mit und was unterscheidet sie von anderen Theorien?',
           // text_titel_discr_h3 => 'X',
           jump_ary => array(
                  'OM:FrQFT:Vergleich:Spezielle-Relativitaetstheorie' => array( headline_text => 'Spezielle Relativitätstheorie', headline_text_short => 'Spezielle Relativitätstheorie'),
                  'OM:FrQFT:Vergleich:Stringtheorien' => array( headline_text => 'Stringtheorien', headline_text_short => 'Stringtheorien'),
                  'OM:FrQFT:Vergleich:Schleifen-Quantengravitation' => array( headline_text => 'Schleifen-Quantengravitation', headline_text_short => 'Schleifen-Quantengravitation'),
                  'OM:FrQFT:Vergleich:Heim-Theorie' => array( headline_text => 'Heim-Theorie', headline_text_short => 'Heim-Theorie'),
                  'OM:FrQFT:Vergleich:The-Reciprocal-System' => array( headline_text => 'The Reciprocal System', headline_text_short => 'The Reciprocal System'),
                  'OM:FrQFT:Vergleich:Wellenmodell-eines-Teilchens' => array( headline_text => 'Wellenmodell eines Teilchens', headline_text_short => 'Wellenmodell eines Teilchens'),
                  'OM:FrQFT:Vergleich:Verschiedene-Theorien-oder-Ideen' => array( headline_text => 'Verschiedene Theorien', headline_text_short => 'Verschiedene Theorien'),
                ),
         ),
  'OM:FrQFT:Vorwort' =>
    array( url_abs => 'https://nsosp.org/de/Quanten-Fluss-Theorie/Vorwort_de.php',
           url_rel => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/Vorwort_de.php',
           titel => 'Vorwort - Fraktale Quanten-Fluss-Theorie (FrQFT) - Deutsch',
           description => 'Begreifen, welche Philosophie hinter unserer physischen Existenz steckt.',
           keywords => '',
           text_titel_h1 => 'Vorwort',
           text_titel_short => 'Vorwort',
           text_undertitel_h2 => 'Begreifen, welche Philosophie hinter unserer physischen Existenz steckt',
           // text_titel_discr_h3 => 'X',
           jump_ary => array(
                ),
         ),
  'OM:FrQFT:WasIstPhysik' =>
    array( url_abs => 'https://nsosp.org/de/Quanten-Fluss-Theorie/Was-ist-Physik_de.php',
           url_rel => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/Was-ist-Physik_de.php',
           titel => 'Was ist Physik? (Ⅰ) - Fraktale Quanten-Fluss-Theorie (FrQFT) - Deutsch',
           description => 'Was wir tun, wenn wir Naturwissenschaft betreiben – Wissenschaftsphilosophische, erkenntnistheoretische und naturphilosophische Überlegungen und Hypothesen zur Grundstruktur der realen Dinge führen zu ›Neuer Physik‹.',
           keywords => '',
           text_titel_h1 => 'Was ist Physik? (Ⅰ)',
           text_titel_short => 'Was ist Physik? (Ⅰ)',
           text_undertitel_h2 => 'Was wir tun, wenn wir Naturwissenschaft betreiben',
           text_titel_discr_h3 => 'Wissenschaftsphilosophische, erkenntnistheoretische und naturphilosophische Überlegungen und Hypothesen zur Grundstruktur der realen Dinge führen zu ›Neuer Physik‹',
           jump_ary => array(
                  'OM:FrQFT:WasIstPhysik:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), LiveAni_init => ($FrQFT_g_LiveAni_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                             
                    'OM:FrQFT:WasIstPhysik:Vortext:WarumDynamStrukt' => array( headline_text => 'Warum müssen es dynamische Strukturen sein?', headline_text_short => 'Warum müssen es dynamische Strukturen sein?'),
                    'OM:FrQFT:WasIstPhysik:Vortext:Bestandteile-Immer-Aehnlicher' => array( headline_text => 'Warum werden sich die Bestandteile immer ähnlicher, je weiter man die Dinge zerlegt?', headline_text_short => 'Warum werden sich die Bestandteile immer ähnlicher, je weiter man die Dinge zerlegt?'),
                    'OM:FrQFT:WasIstPhysik:Vortext:Veraenderung-Strukturen-hat-zwei-zeitliche-Aspekte' => array( headline_text => 'Die Veränderung der Strukturen der Dinge hat zwei zeitliche Aspekte', /* headline_text_short => 'X' */),
                    'OM:FrQFT:WasIstPhysik:Vortext:Fig-ExistOhneZerf' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:FrQFT:WasIstPhysik:Vortext:Fig-ExistOhneStarr' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:FrQFT:WasIstPhysik:Vortext:Fig-Elapson-Existenzprinzip' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:FrQFT:WasIstPhysik:Vortext:Djet-Neheh-Dualismus' => array( headline_text => 'Der Djet-Neheh-Dualismus und das Existenzprinzip \\\\ \color{*TitleAdd}{– der Welle-Teilchen-Dualismus}', headline_text_short => 'Djet-Neheh-Dualismus und Existenzprinzip'),
                    'OM:FrQFT:WasIstPhysik:Vortext:Symmetriebrueche-Pole-und-Wechselwirkungen' => array( headline_text => 'Symmetriebrüche, Pole und Wechselwirkungen', headline_text_short => 'Symmetriebrüche, Pole und Wechselwirkungen'),
                    'OM:FrQFT:WasIstPhysik:Vortext:Fraktales-Existenzprinzip' => array( headline_text => 'Das Existenzprinzip ist ein fraktales Prinzip', headline_text_short => 'Fraktales Existenzprinzip'),
                    'OM:FrQFT:WasIstPhysik:Vortext:Ani-Lepton' => array( headline_text => 'Animation '.(++$FrQFT_g_Ani_idx), headline_text_short => 'Animation '.($FrQFT_g_Ani_idx)),
                    'OM:FrQFT:WasIstPhysik:Vortext:LiveAni-VakuumElapson' => array( headline_text => '3D-Animation '.(++$FrQFT_g_LiveAni_idx)),
                ),
         ),
  'OM:FrQFT:WieMessenWirInDerPhysik' =>
    array( url_abs => 'https://nsosp.org/de/Quanten-Fluss-Theorie/Wie-messen-wir-in-der-Physik.php',
           url_rel => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/Wie-messen-wir-in-der-Physik.php',
           titel => 'Wie messen wir in der Physik? - Fraktale Quanten-Fluss-Theorie (FrQFT) - Deutsch',
           description => 'Was ist Physik? (Ⅱ) – Wie funktioniert Beobachtung in Quantensystemen? — Die Verzauberung unseres Verständnisses der Quantensysteme durch deren Entzauberung. — Die Zusammenhänge zwischen Erhaltung, Verschränkung, Quantisierung, Unschärferelation, Symmetriebruch und Wechselwirkung sowie Quantengravitation anhand eines vereinfachten Modells.',
           keywords => '',
           text_titel_h1 => 'Wie messen wir in der Physik?',
           text_titel_short => 'Wie messen wir in der Physik?',
           text_undertitel_h2 => 'Was ist Physik? (Ⅱ)',
           text_titel_discr_h3 => 'Wie funktioniert Beobachtung in Quantensystemen? — Die Verzauberung unseres Verständnisses der Quantensysteme durch deren Entzauberung \\\\ \small{Die Zusammenhänge zwischen Erhaltung, Verschränkung, Quantisierung, Unschärferelation, Symmetriebruch und Wechselwirkung sowie Quantengravitation anhand eines vereinfachten Modells}',
           jump_ary => array(
                  'OM:FrQFT:WieMessenWirInDerPhysik:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                    // 'OM:FrQFT:WieMessenWirInDerPhysik:X' => array( headline_text => 'X', headline_text_short => 'X'),
                ),
         ),
  'OM:FrQFT:ZeitAlterungFrequenz' =>
    array( url_abs => 'https://nsosp.org/de/Quanten-Fluss-Theorie/Raum-Zeit-Alterung-Frequenz-Energie-Problem-der-Zeit-Pound-Rebka-Snider-Experiment_de.php',
           url_rel => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/Raum-Zeit-Alterung-Frequenz-Energie-Problem-der-Zeit-Pound-Rebka-Snider-Experiment_de.php',
           titel => 'Raum, Zeit, Alterung, Frequenz und Energie - Fraktale Quanten-Fluss-Theorie (FrQFT) - Deutsch',
           description => 'Die Auflösung des scheinbaren Widerspruchs zwischen der absoluten Zeit der Quantentheorie und der relativen Zeit der Allgemeinen Relativitätstheorie; zwischen der Alterung und der inneren Frequenz der Elementarteilchen im Gravitationsfeld – das Pound-Rebka-Snider-Experiment.',
           keywords => '',
           text_titel_h1 => 'Raum, Zeit, Alterung, Frequenz und Energie',
           text_titel_short => 'Raum, Zeit, Alterung, Frequenz und Energie',
           text_undertitel_h2 => 'Das strukturelle und prozessuale Verständnis von Raum und Zeit im Pound-Rebka-Snider-Experiment – die formale Lösung des ›Problems der Zeit‹',
           text_titel_discr_h3 => '',
           jump_ary => array(
                  'OM:FrQFT:ZeitAlterungFrequenz:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), LiveAni_init => ($FrQFT_g_LiveAni_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),

                             
                    'OM:FrQFT:ZeitAlterungFrequenz:Fig-Elapson' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                             
                  'OM:FrQFT:ZeitAlterungFrequenz:Einfuehrung' => array( headline_text => 'Einführung', headline_text_short => 'Einführung'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Einfuehrung:ErhaltBruech' => array( headline_text => 'Erhaltungssätze des Bewegungsraums des Kosmos und deren Brüche', headline_text_short => 'Erhaltungssätze des Bewegungsraums und deren Brüche'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Einfuehrung:EuklFlachKos' => array( headline_text => 'Euklidisch flacher Kosmos mit lokalem Symmetriebruch', headline_text_short => 'Euklidisch flacher Kosmos mit Symmetriebruch'),
                      'OM:FrQFT:ZeitAlterungFrequenz:Fig-KosmosEuklid' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                      'OM:FrQFT:ZeitAlterungFrequenz:Fig-GravitationspotMulti' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:FrQFT:ZeitAlterungFrequenz:Einfuehrung:Nota' => array( headline_text => 'Notation', headline_text_short => 'Notation'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Einfuehrung:KosBeob' => array( headline_text => 'Kosmische Beobachter', headline_text_short => 'Kosmische Beobachter'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Equ-LGKos-2' => array( headline_text => '\name{OM:FrQFT:ZeitAlterungFrequenz:Equ-LGKos-1}'),
                             
                  'OM:FrQFT:ZeitAlterungFrequenz:Zeit' => array( headline_text => 'Zeit', headline_text_short => 'Zeit'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Fig-Wirkungsquanten-Bewegungsraum' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:FrQFT:ZeitAlterungFrequenz:Equ-KosWQGeschw' => array( headline_text => 'ZAF.Zt.4'),
                             
                  'OM:FrQFT:ZeitAlterungFrequenz:Alterung' => array( headline_text => 'Alterung und strukturierter Raum', headline_text_short => 'Alterung und strukturierter Raum'),
                    'OM:FrQFT:ZeitAlterungFrequenz:LiveAni-VakuumElapson' => array( headline_text => '3D-Animation '.(++$FrQFT_g_LiveAni_idx)),
                    'OM:FrQFT:ZeitAlterungFrequenz:Fig-Gekruemmter-Licht-Bewegungsraum' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:FrQFT:ZeitAlterungFrequenz:Equ-AltProZeit' => array( headline_text => 'ZAF.Alt.2'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Equ-AlphaAusAltUndZeit' => array( headline_text => 'ZAF.Alt.3'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Equ-AlphaPropLG' => array( headline_text => 'ZAF.Alt.7'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Equ-AltGleichZeit' => array( headline_text => 'ZAF.Alt.8'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Equ-AltKos' => array( headline_text => 'ZAF.Alt.10'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Equ-LGKos-1' => array( headline_text => 'ZAF.Alt.11'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Equ-LGKos-2' => array( headline_text => 'ZAF.Alt.13'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Equ-LGAenderungKos' => array( headline_text => 'ZAF.Alt.14'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Equ-AltAenderungKos' => array( headline_text => 'ZAF.Alt.15'),
                             
                  'OM:FrQFT:ZeitAlterungFrequenz:Frequenz' => array( headline_text => 'Frequenz und Energie', headline_text_short => 'Frequenz und Energie'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Equ-WQGeschw' => array( headline_text => 'ZAF.FE.1'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Equ-FrequenzAusWQGeschwKos' => array( headline_text => 'ZAF.FE.7'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Equ-WQGeschwKonst-2' => array( headline_text => '\name{OM:FrQFT:ZeitAlterungFrequenz:Equ-WQGeschwKonst-1}'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Equ-FrequenzAusAlpha' => array( headline_text => 'ZAF.FE.11'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Equ-EinsteinEnergieLichtQuant-1' => array( headline_text => '\name{OM:FrQFT:HeisenbergUnschaerfe:Equ-EinsteinEnergieLichtQuant}'),
                             
                  'OM:FrQFT:ZeitAlterungFrequenz:Wirkungsquanten-Geschwindigkeit' => array( headline_text => 'Wirkungsquanten-Geschwindigkeit', headline_text_short => 'Wirkungsquanten-Geschwindigkeit'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Fig-PoundRebkaSnider' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:FrQFT:ZeitAlterungFrequenz:Fig-Wellenlaenge' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:FrQFT:ZeitAlterungFrequenz:Equ-WQGeschw-2' => array( headline_text => '\name{OM:FrQFT:ZeitAlterungFrequenz:Equ-WQGeschw}'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Equ-FrequenzRelAenderung' => array( headline_text => 'ZAF.Wq.1'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Equ-DeltaPhiSehrKlein' => array( headline_text => 'ZAF.Wq.2'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Equ-AlphaNaeherFrequenzaender' => array( headline_text => 'ZAF.Wq.5'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Equ-FrequenzAusWQGeschwKos-2' => array( headline_text => '\name{OM:FrQFT:ZeitAlterungFrequenz:Equ-FrequenzAusWQGeschwKos}'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Equ-WQGeschw-3' => array( headline_text => '\name{OM:FrQFT:ZeitAlterungFrequenz:Equ-WQGeschw}'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Equ-WQGeschwKonst-1' => array( headline_text => 'ZAF.Wq.29'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Equ-WQGeschwRot' => array( headline_text => 'ZAF.Wq.31'),

                  'OM:FrQFT:ZeitAlterungFrequenz:Dichtestruktur' => array( headline_text => 'Dichtestruktur von Raum und Zeit', headline_text_short => 'Dichtestruktur von Raum und Zeit'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Dichtestruktur:RelatWQDicht' => array( headline_text => 'Relative Wirkungsquanten-String-Dichte oder -String-Energiedichte des Kosmos', headline_text_short => 'Relative Wirkungsquanten-String-Dichte des Kosmos'),
                      'OM:FrQFT:ZeitAlterungFrequenz:Equ-RelatWQSDicht' => array( headline_text => 'ZAF.RWD.9'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Dichtestruktur:EBDicht' => array( headline_text => 'Relative Elapsonen-Bahn-Dichte oder Elementarteilchen-Liniendichte des Kosmos', headline_text_short => 'Relative Elapsonen-Bahn-Dichte des Kosmos'),
                      'OM:FrQFT:ZeitAlterungFrequenz:Equ-DetektWellenlaengeAlt' => array( headline_text => 'ZAF.RED.1'),
                      'OM:FrQFT:ZeitAlterungFrequenz:Equ-RelatEpBDicht' => array( headline_text => 'ZAF.RED.7'),
                    'OM:FrQFT:ZeitAlterungFrequenz:Dichtestruktur:RelatWQSundEBDicht' => array( headline_text => 'Relation von Wirkungsquanten-String-Dichte und Elapsonen-Bahn-Dichte im Kosmos', headline_text_short => 'Relation von Wirkungsquanten-String-Dichte und Elapsonen-Bahn-Dichte im Kosmos'),
                      'OM:FrQFT:ZeitAlterungFrequenz:Fig-RelatDichte' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:FrQFT:ZeitAlterungFrequenz:Dichtestruktur:RelatVakEnergDichte' => array( headline_text => 'Relative Wirkungsquanten- oder Vakuum-Energie-Dichte im Kosmos', headline_text_short => 'Relative Wirkungsquanten- oder Vakuum-Energie-Dichte im Kosmos'),
                             
                  'OM:FrQFT:ZeitAlterungFrequenz:FormBewegRaum' => array( headline_text => 'Formeln des Bewegungsraums', headline_text_short => 'Formeln des Bewegungsraums'),
                    'OM:FrQFT:ZeitAlterungFrequenz:FormBewegRaum:Bw' => array( headline_text => 'Beobachter- und Beobachtungsortswechsel', headline_text_short => 'Beobachter- und Beobachtungsortswechsel'),
                      'OM:FrQFT:ZeitAlterungFrequenz:Equ-AltGleichZeit-2' => array( headline_text => '\name{OM:FrQFT:ZeitAlterungFrequenz:Equ-AltGleichZeit}'),
                      'OM:FrQFT:ZeitAlterungFrequenz:Equ-AltKos-2' => array( headline_text => '\name{OM:FrQFT:ZeitAlterungFrequenz:Equ-AltKos}'),
                      'OM:FrQFT:ZeitAlterungFrequenz:Equ-AltAenderungKos-2' => array( headline_text => '\name{OM:FrQFT:ZeitAlterungFrequenz:Equ-AltAenderungKos}'),
                      'OM:FrQFT:ZeitAlterungFrequenz:Equ-AltFakAllg' => array( headline_text => 'ZAF.Bw.1'),
                      'OM:FrQFT:ZeitAlterungFrequenz:Equ-LGAenderungAllg' => array( headline_text => 'ZAF.Bw.7'),
                      'OM:FrQFT:ZeitAlterungFrequenz:Equ-FrequOrtsWechsel' => array( headline_text => 'ZAF.Bw.10'),
                      'OM:FrQFT:ZeitAlterungFrequenz:Equ-EnergOrtsWechsel' => array( headline_text => 'ZAF.Bw.12'),
                      'OM:FrQFT:ZeitAlterungFrequenz:Equ-ProzBeobWechsel' => array( headline_text => 'ZAF.Bw.19'),
                    'OM:FrQFT:ZeitAlterungFrequenz:FormBewegRaum:WqStr' => array( headline_text => 'Wirkungsquanten-Strings', headline_text_short => 'Wirkungsquanten-Strings'),
                      'OM:FrQFT:ZeitAlterungFrequenz:Equ-WQEnergieOrtUnabh' => array( headline_text => 'ZAF.WS.1'),
                      'OM:FrQFT:ZeitAlterungFrequenz:Equ-EnergieSumWQEnergie' => array( headline_text => 'ZAF.WS.3'),
                      'OM:FrQFT:ZeitAlterungFrequenz:Equ-WQAnzAusEnergieVerhaelt' => array( headline_text => 'ZAF.WS.5'),
                             
                  'OM:FrQFT:ZeitAlterungFrequenz:DefinitionVonSubraeumen' => array( headline_text => 'Definition von Subräumen', headline_text_short => 'Definition von Subräumen'),
                    'OM:FrQFT:ZeitAlterungFrequenz:DefinitionVonSubraeumen:Fig-UnpolPhotFarbpol6pol' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                             
                  'OM:FrQFT:ZeitAlterungFrequenz:HolografischesPrinzip' => array( headline_text => 'Holografisches Prinzip', headline_text_short => 'Holografisches Prinzip'),
                ),
         ),
  'OM:FrQFT:Zusammenfassung' =>
    array( url_abs => 'https://nsosp.org/de/Quanten-Fluss-Theorie/Zusammenfassung_de.php',
           url_rel => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/Zusammenfassung_de.php',
           titel => 'Zusammenfassung - Fraktale Quanten-Fluss-Theorie (FrQFT) - Deutsch',
           description => '\name[undertitle]{OM:FrQFT:Zusammenfassung}.\hidden{ – \name[description]{OM:FrQFT:Zusammenfassung}.}',
           keywords => '',
           text_titel_h1 => 'Zusammenfassung',
           text_titel_short => 'Zusammenfassung',
           text_undertitel_h2 => 'Was erreicht wurde',
           // text_titel_discr_h3 => 'X',
           jump_ary => array(
                  'OM:FrQFT:Zusammenfassung:Zeit-Ebenen' => array( headline_text => 'Zeit-Ebenen', headline_text_short => 'Zeit-Ebenen'),
                  'OM:FrQFT:Zusammenfassung:Universum-aus-geschachtelten-Kosmoi' => array( headline_text => 'Universum aus geschachtelten Kosmoi', headline_text_short => 'Universum aus geschachtelten Kosmoi'),
                  'OM:FrQFT:Zusammenfassung:Urknall-und-Schwarze-Loecher' => array( headline_text => 'Urknall und Schwarze Löcher', headline_text_short => 'Urknall und Schwarze Löcher'),
                  // 'OM:FrQFT:Zusammenfassung:X' => array( headline_text => 'X', headline_text_short => 'X'),
                ),
         ),
  'OM:FrQFT:X-Notizen' =>
    array( url_abs => 'https://nsosp.org/de/Quanten-Fluss-Theorie/XXX_Notizen.php',
           url_rel => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/XXX_Notizen.php',
           titel => 'X-Notizen',
           description => 'Diese Seite sollte von Google nicht angezeigt werden!',
           keywords => '',
           text_titel_h1 => 'Notizen zum Aufbewahren',
           text_titel_short => 'Notizen zum Aufbewahren',
           text_undertitel_h2 => 'X',
           text_titel_discr_h3 => 'X',
           jump_ary => array(
                  'OM:FrQFT:X-Notizen:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                  'OM:FrQFT:X-Notizen:Higgs-Feld-Aether' => array( headline_text => 'Higgs-Feld entspricht einem Äther', headline_text_short => 'Higgs-Feld entspricht Äther'),
                  'OM:FrQFT:X-Notizen:Problem-der-fehlenden-Gravitation-der-Vakuumenergie' => array( headline_text => 'Problem der fehlenden Gravitation der Vakuumenergie', headline_text_short => 'Problem der fehlenden Gravitation der Vakuumenergie'),
                  'OM:FrQFT:X-Notizen:Alte-Einleitung' => array( headline_text => 'Rest Alte Einleitung', headline_text_short => 'Rest Alte Einleitung'),
                  'OM:FrQFT:X-Notizen:NeuePhysik-AlterVortext' => array( headline_text => 'Neue Physik: alter Vortext', headline_text_short => 'Neue Physik: alter Vortext'),
                  'OM:FrQFT:X-Notizen:NeuePhysik-Loesung-des-Problems-der-Zeit' => array( headline_text => 'Neue Physik: Lösung des Problems der Zeit', headline_text_short => 'Neue Physik: Lösung des Problems der Zeit'),
                    'OM:FrQFT:X-Notizen:NeuePhysik-Fig-Elapson' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:FrQFT:X-Notizen:NeuePhysik-Fig-Wirkungsquanten-Bewegungsraum' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:FrQFT:X-Notizen:NeuePhysik-Fig-Gekruemmter-Licht-Bewegungsraum' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                  'OM:FrQFT:X-Notizen:Sonnensys-und-moderne-Physik' => array( headline_text => 'Sonnensystem und moderne Physik', headline_text_short => 'Sonnensystem und moderne Physik'),
                  // 'OM:FrQFT:X-Notizen:X' => array( headline_text => 'X', headline_text_short => 'X'),
                ),
         ),

  // 'OM:NPYo:' is in separate file in theme folder and included here.
  'OM:NPYo:Angebote-Veranstaltungen' =>
    array( url_abs => 'https://nsosp.org/de/Naturphilosophie-Yoga/Angebote-Veranstaltungen_de.php',
           url_rel => $Glo_PathRel_back.'../de/Naturphilosophie-Yoga/Angebote-Veranstaltungen_de.php',
           titel => 'Angebote und Veranstaltungen - Naturphilosophie-Yoga (NaPhil-Yoga) - Deutsch',
           description => 'Was kannst du bei mir bekommen oder buchen?',
           keywords => '',
           text_titel_h1 => 'Angebote und Veranstaltungen',
           text_titel_short => 'Angebote und Veranstaltungen',
           text_undertitel_h2 => 'Was kannst du bei mir bekommen oder buchen?',
           text_titel_discr_h3 => '',
           jump_ary => array(
                  'OM:NPYo:Angebote-Veranstaltungen:NaPhilYogaCoaching' => array( headline_text => 'NaPhil-Yoga Coaching', headline_text_short => 'NaPhil-Yoga Coaching'),
                  'OM:NPYo:Angebote-Veranstaltungen:YogaMeetsWissenschaft' => array( headline_text => 'Yoga, Alternativmedizin meets Wissenschaft, Medizin, Physik \color{*TitleAdd}{\small{(Meetup Gruppe)}}', headline_text_short => 'Yoga, Alternativmedizin meets Wissenschaft, Medizin, Physik'),
                  'OM:NPYo:Angebote-Veranstaltungen:LGBTSpiritualHamburg' => array( headline_text => 'LGBT Spiritual Hamburg \color{*TitleAdd}{\small{(Meetup Gruppe)}}', headline_text_short => 'LGBT Spiritual Hamburg'),
                  'OM:NPYo:Angebote-Veranstaltungen:PhysikNeuSehenErgruenden' => array( headline_text => 'Physik Neu Sehen und Ergründen \color{*TitleAdd}{\small{(Meetup Gruppe)}}', headline_text_short => 'Physik Neu Sehen und Ergründen'),
                  'OM:NPYo:Angebote-Veranstaltungen:PhysikAchtsamkeitYoga' => array( headline_text => 'Physik, Achtsamkeit und Yoga \color{*TitleAdd}{\small{(Vortrag mit Diskussion)}}', headline_text_short => 'Physik, Achtsamkeit und Yoga'),
                  'OM:NPYo:Angebote-Veranstaltungen:PerspektivwechselAmbiguitaetstoleranzEntscheidungen' => array( headline_text => 'Perspektivwechsel, Ambiguitätstoleranz und Entscheidungen \color{*TitleAdd}{\small{(Vortrag mit Diskussion)}}', headline_text_short => 'Perspektivwechsel, Ambiguitätstoleranz und Entscheidungen'),
                  'OM:NPYo:Angebote-Veranstaltungen:AchtsamkeitsprozessWoPhysikAufYogaTrifft' => array( headline_text => 'Der Achtsamkeitsprozess — Wo Physik auf Yoga trifft \color{*TitleAdd}{\small{(Worshop)}}', headline_text_short => 'Der Achtsamkeitsprozess — Wo Physik auf Yoga trifft'),
                ),
         ),
  'OM:NPYo:Chakras-Kabbala-Tarot' =>
    array( url_abs => 'https://nsosp.org/de/Naturphilosophie-Yoga/Chakras-Kabbala-Tarot.php',
           url_rel => $Glo_PathRel_back.'../de/Naturphilosophie-Yoga/Chakras-Kabbala-Tarot.php',
           titel => 'Chakras, Kabbala und Tarot - Naturphilosophie-Yoga (NaPhil-Yoga) - Deutsch',
           description => '\name[undertitle]{OM:NPYo:Chakras-Kabbala-Tarot}.\hidden{ – \name[description]{OM:NPYo:Chakras-Kabbala-Tarot}.}',
           keywords => '',
           text_titel_h1 => 'Chakras, Kabbala und Tarot',
           text_titel_short => 'Chakras, Kabbala und Tarot',
           text_undertitel_h2 => 'Die Energiezentren unseres Körpers',
           // text_titel_discr_h3 => 'X',
           jump_ary => array(
                  'OM:NPYo:Chakras-Kabbala-Tarot:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                    // 'OM:NPYo:Chakras-Kabbala-Tarot:Vortext:X' => array( headline_text => 'X', headline_text_short => 'X'),
                             
                  // 'OM:NPYo:Chakras-Kabbala-Tarot:X' => array( headline_text => 'X', headline_text_short => 'X'),
                ),
         ),
  'OM:NPYo:Einleitung' =>
    array( url_abs => 'https://nsosp.org/de/Naturphilosophie-Yoga/Einleitung.php',
           url_rel => $Glo_PathRel_back.'../de/Naturphilosophie-Yoga/Einleitung.php',
           titel => 'Einleitung - Naturphilosophie-Yoga (NaPhil-Yoga) - Deutsch',
           //description => 'Die Naturphilosophie des Yoga.',
           //description => 'Emotionen leiten uns durch unser Leben und entscheiden über seine Qualität. Unser intelligenter Umgang mit unseren Emotionen – unser Wissen und Verständnis darüber, wie sie mit unserer Lebenssituation und unseren Handlungen verwoben sind – hilft uns, leichtere Wege durchs Leben zu finden.',
           //description => 'Emotionen leiten uns durch unser Leben und bestimmen unsere Qualität. Der intelligenter Umgang mit unseren Emotionen hilft uns, leichtere Wege durchs Leben zu finden.',
           //description => 'Zuversicht ist zentral für ein gutes Leben. Der kluge Umgang mit unseren Emotionen und Gefühlen erleichtert unser Leben.',
           description => 'Zuversicht, die Suche unseres Lebens. Der kluge Umgang mit unseren Emotionen und Gefühlen erleichtert uns die Suche nach Zuversicht und einem guten Leben.',
           keywords => '',
           text_titel_h1 => 'Einleitung',
           text_titel_short => 'Einleitung',
           //text_undertitel_h2 => 'Die Naturphilosophie des Yoga',
           //text_undertitel_h2 => 'Emotionen leiten uns durch unser Leben und entscheiden über seine Qualität',
           //text_undertitel_h2 => 'Emotionen leiten uns durch unser Leben und bestimmen unsere Qualität',
           //text_undertitel_h2 => 'Zuversicht ist zentral für ein gutes Leben',
           text_undertitel_h2 => 'Zuversicht, die Suche unseres Lebens',
           //text_titel_discr_h3 => 'Unser intelligenter Umgang mit unseren Emotionen – unser Wissen und Verständnis darüber, wie sie mit unserer Lebenssituation und unseren Handlungen verwoben sind – hilft uns, leichtere Wege durchs Leben zu finden',
           //text_titel_discr_h3 => 'Der intelligente Umgang mit unseren Emotionen hilft uns, leichtere Wege durchs Leben zu finden',
           //text_titel_discr_h3 => 'Der kluge Umgang mit unseren Emotionen und Gefühlen erleichtert unser Leben',
           text_titel_discr_h3 => 'Der kluge Umgang mit unseren Emotionen und Gefühlen erleichtert uns die Suche nach Zuversicht und einem guten Leben',
           jump_ary => array(
                  'OM:NPYo:Einleitung:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                    'OM:NPYo:Einleitung:Vortext:UnserAchtsamkeitsprozess' => array( headline_text => 'Unser Achtsamkeitsprozess – Lebenlernen und Persönlichkeitsentwicklung', headline_text_short => 'Unser Achtsamkeitsprozess'),
                    'OM:NPYo:Einleitung:Vortext:UnsereAtmung' => array( headline_text => 'Unsere Atmung – Stabilität und Flexibilität, Bewusstsein und Unterbewusstsein', headline_text_short => 'Unsere Atmung'),
                             
                  'OM:NPYo:Einleitung:YinYangKoerperspannung' => array( headline_text => 'Yin und Yang der Körperspannung und Stimmung', headline_text_short => 'Yin und Yang der Körperspannung und Stimmung'),
                    //'OM:NPYo:Einleitung:YinYangKoerperspannung:Fig-Symbol' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:NPYo:Einleitung:YinYangKoerperspannung:Fig-SymbolYinYangKoerperSeeleExistenz' => array( headline_text => 'Yin und Yang der Körper-Seele-Existenz', headline_text_short => 'Yin und Yang der Körper-Seele-Existenz'),
                    'OM:NPYo:Einleitung:YinYangKoerperspannung:Fig-SymbolKoerperspanStimmung' => array( headline_text => 'Dualismus von Körperspannung und Stimmung', headline_text_short => 'Dualismus von Körperspannung und Stimmung'),
                    'OM:NPYo:Einleitung:YinYangKoerperspannung:InnenFeder' => array( headline_text => 'Die Innenfedern im Körper', headline_text_short => 'Die Innenfedern im Körper'),
                             
                  'OM:NPYo:Einleitung:LichtTunnelAuge' => array( headline_text => 'Wahrnehmung des Lichts im Tunnel', headline_text_short => 'Wahrnehmung des Lichts im Tunnel'),
                             
                  'OM:NPYo:Einleitung:ErkenneDichSelbst' => array( headline_text => '›Erkenne dich selbst‹ als Achtsamkeitsprozess', headline_text_short => '›Erkenne dich selbst‹ als Achtsamkeitsprozess'),
                    'OM:NPYo:Einleitung:ErkenneDichSelbst:Achtsamkeitsprozess' => array( headline_text => 'Unser Achtsamkeitsprozess', headline_text_short => 'Unser Achtsamkeitsprozess'),
                    'OM:NPYo:Einleitung:ErkenneDichSelbst:Psyche' => array( headline_text => 'Unsere Psyche', headline_text_short => 'Unsere Psyche'),
                             
                  'OM:NPYo:Einleitung:Atmung' => array( headline_text => 'Atmung und Stimmung', headline_text_short => 'Atmung und Stimmung'),
                  'OM:NPYo:Einleitung:Ehrgeiz' => array( headline_text => 'Leichtigkeit – Ehrgeiz herausnehmen', headline_text_short => 'Leichtigkeit – Ehrgeiz herausnehmen'),
                    'OM:NPYo:Einleitung:Ehrgeiz:Die-Kunst-der-Leichtigkeit' => array( headline_text => 'Die Kunst der Leichtigkeit', headline_text_short => 'Die Kunst der Leichtigkeit'),
                  'OM:NPYo:Einleitung:Differenzierung' => array( headline_text => 'Differenzierung von Schmerz', headline_text_short => 'Differenzierung von Schmerz'),
                  'OM:NPYo:Einleitung:Widerstand-reduzieren' => array( headline_text => 'Widerstand reduzieren', headline_text_short => 'Widerstand reduzieren'),
                  'OM:NPYo:Einleitung:Praxis-Achtsamkeit' => array( headline_text => 'Praxis: Achtsamkeit', headline_text_short => 'Praxis: Achtsamkeit'),
                  'OM:NPYo:Einleitung:Praxis-Atmung' => array( headline_text => 'Praxis: Atmung und Stimmung', headline_text_short => 'Praxis: Atmung und Stimmung'),
                  'OM:NPYo:Einleitung:Praxis-Asanas' => array( headline_text => 'Praxis: Asanas', headline_text_short => 'Praxis: Asanas'),
                  'OM:NPYo:Einleitung:Bilder' => array( headline_text => 'Wir sind was wir denken – unsere Bilder bestimmen uns', headline_text_short => 'wir sind was wir denken – unsere Bilder bestimmen uns'),
                  'OM:NPYo:Einleitung:Bild-GebaendigtesLicht' => array( headline_text => 'Bild: Wir sind gebändigtes Licht', headline_text_short => 'Bild: Wir sind gebändigtes Licht'),
                  'OM:NPYo:Einleitung:Veranstaltungen' => array( headline_text => 'Veranstaltungen', headline_text_short => 'Veranstaltungen'),
                ),
         ),
  'OM:NPYo:Literatur' =>
    array( url_abs => 'https://nsosp.org/de/Naturphilosophie-Yoga/Literatur_de.php',
           url_rel => $Glo_PathRel_back.'../de/Naturphilosophie-Yoga/Literatur_de.php',
           titel => 'Literatur - Naturphilosophie-Yoga (NaPhil-Yoga) - Deutsch',
           description => 'Literatur zum Naturphilosophie-Yoga.',
           keywords => '',
           text_titel_h1 => 'Literatur',
           text_titel_short => 'Literatur',
           text_undertitel_h2 => 'und Informationen',
           //text_titel_discr_h3 => 'Vereinheitlichte Physik auf Basis eines selbstorganisierten, fraktalen Systems von lichtähnlichen, zu Strings verbundenen Wirkungsquanten.',
           jump_ary => array(
                ),
         ),
  'OM:NPYo:Meetup-LGBT-Spiritual-Hamburg' =>
    array( url_abs => 'https://nsosp.org/de/Naturphilosophie-Yoga/Meetup-LGBT-Spiritual-Hamburg.php',
           url_rel => $Glo_PathRel_back.'../de/Naturphilosophie-Yoga/Meetup-LGBT-Spiritual-Hamburg.php',
           titel => 'Meetup: LGBT Spiritual Hamburg - Naturphilosophie-Yoga (NaPhil-Yoga) - Deutsch',
           description => 'Diese Gruppe ist für lesbische, bisexuelle, schwule und alle* Menschen, die Freunde suchen, mit denen sie sich über spirituelle Erfahrungen austauschen können.',
           keywords => '',
           text_titel_h1 => 'Meetup: LGBT Spiritual Hamburg',
           text_titel_short => 'Meetup: LGBT Spiritual Hamburg',
           text_undertitel_h2 => 'Diese Gruppe ist für lesbische, bisexuelle, schwule und alle* Menschen, die Freunde suchen, mit denen sie sich über spirituelle Erfahrungen austauschen können',
           text_titel_discr_h3 => '',
           jump_ary => array(
                  // 'OM:NPYo:Meetup-LGBT-Spiritual-Hamburg:X' => array( headline_text => 'X', headline_text_short => 'X'),
                ),
         ),
  'OM:NPYo:Stein-der-Weisen' =>
    array( url_abs => 'https://nsosp.org/de/Naturphilosophie-Yoga/Stein-der-Weisen-(Lapis-Philosophorum)-Heiliger-Gral-Phoenix.php',
           url_rel => $Glo_PathRel_back.'../de/Naturphilosophie-Yoga/Stein-der-Weisen-(Lapis-Philosophorum)-Heiliger-Gral-Phoenix.php',
           titel => 'Stein der Weisen (Lapis Philosophorum), Heiliger Gral und Phönix aus der Asche - Naturphilosophie-Yoga (NaPhil-Yoga) - Deutsch',
           description => 'Naturphilosophische Hintergründe und Verbindungen der Mythen und Sagen, ihrer Weisheiten, mit unserem Leben.',
           keywords => '',
           text_titel_h1 => 'Stein der Weisen \color{*TitleAdd}{\small{(Lapis Philosophorum)}}, \\\\ Heiliger Gral und \\\\ Phönix aus der Asche',
           text_titel_short => 'Stein der Weisen, Heiliger Gral und Phönix aus der Asche',
           text_undertitel_h2 => 'Naturphilosophische Hintergründe und Verbindungen der Mythen und Sagen, ihrer Weisheiten, mit unserem Leben',
           text_titel_discr_h3 => '',
           jump_ary => array(
                  'OM:NPYo:Stein-der-Weisen:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                    // 'OM:NPYo:Stein-der-Weisen:Vortext:X' => array( headline_text => 'X'/*, headline_text_short => 'X' */),
                             
                  'OM:NPYo:Stein-der-Weisen:Stein-der-Weisen' => array( headline_text => 'Stein der Weisen'/* , headline_text_short => ''*/),
                    'OM:NPYo:Stein-der-Weisen:Stein-der-Weisen:Fig-Hermesstab' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx)),
                             
                  'OM:NPYo:Stein-der-Weisen:Heiliger-Gral' => array( headline_text => 'Heiliger Gral'/*, headline_text_short => ''*/),
                    'OM:NPYo:Stein-der-Weisen:Heiliger-Gral:Fig-Hexagramm' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx)),
                             
                  'OM:NPYo:Stein-der-Weisen:Phoenix-aus-der-Asche' => array( headline_text => 'Phönix aus der Asche'/*, headline_text_short => ''*/),
                    'OM:NPYo:Stein-der-Weisen:Phoenix-aus-der-Asche:Fig-DunkelheitZuLicht' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx)),
                    'OM:NPYo:Stein-der-Weisen:Phoenix-aus-der-Asche:Fig-LebenDesHorusHermesstab' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx)),
                    'OM:NPYo:Stein-der-Weisen:Phoenix-aus-der-Asche:Fig-PhoenixAusDerAscheYinYang' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx)),
                ),
         ),
  'OM:NPYo:Vorwort' =>
    array( url_abs => 'https://nsosp.org/de/Naturphilosophie-Yoga/Vorwort.php',
           url_rel => $Glo_PathRel_back.'../de/Naturphilosophie-Yoga/Vorwort.php',
           titel => 'Vorwort - Naturphilosophie-Yoga (NaPhil-Yoga) - Deutsch',
           description => '›Liebe zur Weisheit‹ Yoga – die Natur des Lebens verstehen und dieses Wissen anwenden. Körper und Seele als Einheit sehen, die Gedanken zur Ruhe kommen lassen …',
           keywords => '',
           text_titel_h1 => 'Vorwort',
           text_titel_short => 'Vorwort',
           text_undertitel_h2 => '\color{*FigDescr}{›Liebe zur Weisheit‹ Yoga} – die Natur des Lebens verstehen und dieses Wissen anwenden. Körper und Seele als Einheit sehen, die Gedanken zur Ruhe kommen lassen …',
           //text_undertitel_h2 => 'Die Naturphilosophie des Yoga',
           //text_undertitel_h2 => 'Emotionen leiten uns durch unser Leben und entscheiden über seine Qualität',
           //text_undertitel_h2 => 'Emotionen leiten uns durch unser Leben und bestimmen unsere Qualität',
           //text_undertitel_h2 => 'Zuversicht ist zentral für ein gutes Leben',
           //text_undertitel_h2 => 'Zuversicht, die Suche unseres Lebens',
           //text_titel_discr_h3 => 'Unser intelligenter Umgang mit unseren Emotionen – unser Wissen und Verständnis darüber, wie sie mit unserer Lebenssituation und unseren Handlungen verwoben sind – hilft uns, leichtere Wege durchs Leben zu finden',
           //text_titel_discr_h3 => 'Der intelligente Umgang mit unseren Emotionen hilft uns, leichtere Wege durchs Leben zu finden',
           //text_titel_discr_h3 => 'Der kluge Umgang mit unseren Emotionen und Gefühlen erleichtert unser Leben',
           //text_titel_discr_h3 => 'Der kluge Umgang mit unseren Emotionen und Gefühlen erleichtert uns die Suche nach Zuversicht und einem guten Leben',
           jump_ary => array(
                  'OM:NPYo:Vorwort:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                  //  'OM:NPYo:Vorwort:Vortext:X' => array( headline_text => 'X', headline_text_short => 'X'),
                ),
         ),
  'OM:NPYo:WasIstYoga' =>
    array( url_abs => 'https://nsosp.org/de/Naturphilosophie-Yoga/Was-ist-Yoga_de.php',
           url_rel => $Glo_PathRel_back.'../de/Naturphilosophie-Yoga/Was-ist-Yoga_de.php',
           titel => 'Was ist Yoga? - Naturphilosophie-Yoga (NaPhil-Yoga) - Deutsch',
           description => 'Yoga ist an sich selber und an der Welt zu wachsen, Achtsamkeit und Zufriedenheit zu lernen. Körper- und Seelenpflege von innen.',
           keywords => '',
           text_titel_h1 => 'Was ist Yoga?',
           text_titel_short => 'Was ist Yoga?',
           text_undertitel_h2 => 'Yoga ist an sich selber und an der Welt zu wachsen, Achtsamkeit und Zufriedenheit zu lernen',
           text_titel_discr_h3 => 'Körper- und Seelenpflege von innen',
           jump_ary => array(
                  'OM:NPYo:WasIstYoga:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                    'OM:NPYo:WasIstYoga:Vortext:X' => array( headline_text => 'X', headline_text_short => 'X'),
                ),
         ),
  'OM:NPYo:WasUnterschiedYogaSport' =>
    array( url_abs => 'https://nsosp.org/de/Naturphilosophie-Yoga/Was-unterscheidet-Yoga-von-Sport-Persoenlichkeitsentwicklung-oder-Leistung_de.php',
           url_rel => $Glo_PathRel_back.'../de/Naturphilosophie-Yoga/Was-unterscheidet-Yoga-von-Sport-Persoenlichkeitsentwicklung-oder-Leistung_de.php',
           titel => 'Was unterscheidet Yoga von Sport? - Naturphilosophie-Yoga (NaPhil-Yoga) - Deutsch',
           description => 'Hast du deine Persönlichkeitsentwicklung oder direkt deine Leistung im Fokus?',
           keywords => '',
           text_titel_h1 => 'Was unterscheidet Yoga von Sport?',
           text_titel_short => 'Was unterscheidet Yoga von Sport?',
           text_undertitel_h2 => 'Hast du deine Persönlichkeitsentwicklung oder direkt deine Leistung im Fokus?',
           text_titel_discr_h3 => '',
           jump_ary => array(
                  'OM:NPYo:WasUnterschiedYogaSport:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                    // 'OM:NPYo:WasUnterschiedYogaSport:Vortext:X' => array( headline_text => 'X', headline_text_short => 'X'),
                ),
         ),
  'OM:NPYo:WieVeraendereIchMeineVergangenheit' =>
    array( url_abs => 'https://nsosp.org/de/Naturphilosophie-Yoga/Wie-veraendere-ich-meine-Vergangenheit.php',
           url_rel => $Glo_PathRel_back.'../de/Naturphilosophie-Yoga/Wie-veraendere-ich-meine-Vergangenheit.php',
           titel => 'Wie verändere ich meine Vergangenheit - Naturphilosophie-Yoga (NaPhil-Yoga) - Deutsch',
           description => 'Unsere Vergangenheit ist für uns, was sie uns bedeutet.',
           keywords => '',
           text_titel_h1 => 'Wie verändere ich meine Vergangenheit',
           text_titel_short => 'Wie verändere ich meine Vergangenheit',
           text_undertitel_h2 => 'Unsere Vergangenheit ist für uns, was sie uns bedeutet',
           text_titel_discr_h3 => '',
           jump_ary => array(
                  'OM:NPYo:WieVeraendereIchMeineVergangenheit:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                    // 'OM:NPYo:WieVeraendereIchMeineVergangenheit:Vortext:X' => array( headline_text => 'X', headline_text_short => 'X'),
                             
                  // 'OM:NPYo:WieVeraendereIchMeineVergangenheit:X' => array( headline_text => 'X', headline_text_short => 'X'),
                ),
         ),
  'OM:NPYo:WS-Achtsamkeitsprozess-WoPhysikAufYogaTrifft' =>
    array( url_abs => 'https://nsosp.org/de/Naturphilosophie-Yoga/Workshop-Achtsamkeitsprozess-Wo-Physik-auf-Yoga-trifft_de.php',
           url_rel => $Glo_PathRel_back.'../de/Naturphilosophie-Yoga/Workshop-Achtsamkeitsprozess-Wo-Physik-auf-Yoga-trifft_de.php',
           titel => 'Workshop: Der Achtsamkeitsprozess, Wo Physik auf Yoga trifft … - Naturphilosophie-Yoga (NaPhil-Yoga) - Deutsch',
           description => 'Fundamentale Einsichten zur Achtsamkeit, ihrer Verknüpfung mit den Prozessen des Lebens und den Grundlagen der Physik.',
           keywords => '',
           text_titel_h1 => 'Workshop: Der Achtsamkeitsprozess – Wo Physik auf Yoga trifft …',
           text_titel_short => 'Workshop: Der Achtsamkeitsprozess – Wo Physik auf Yoga trifft …',
           text_undertitel_h2 => 'Die Verknüpfung der Achtsamkeit mit dem Prozess des Lebens',
           text_titel_discr_h3 => '',
           jump_ary => array(
                  'OM:NPYo:WS-Achtsamkeitsprozess-WoPhysikAufYogaTrifft:AchtsamkeitAchtsamkeitsprozess' => array( headline_text => 'Achtsamkeit und Achtsamkeitsprozess', headline_text_short => 'Achtsamkeit und Achtsamkeitsprozess'),
                  'OM:NPYo:WS-Achtsamkeitsprozess-WoPhysikAufYogaTrifft:HerzAtemMedi' => array( headline_text => 'Herzöffnungs- und Atemfluss-Meditation', headline_text_short => 'Herzöffnungs- und Atemfluss-Meditation'),
                ),
         ),
  'OM:NPYo:X-Notizen' =>
    array( url_abs => 'https://nsosp.org/de/Naturphilosophie-Yoga/XXX_Notizen.php',
           url_rel => $Glo_PathRel_back.'../de/Naturphilosophie-Yoga/XXX_Notizen.php',
           titel => 'X-Notizen',
           description => 'Diese Seite sollte von Google nicht angezeigt werden!',
           keywords => '',
           text_titel_h1 => 'Notizen zum Aufbewahren',
           text_titel_short => 'Notizen zum Aufbewahren',
           text_undertitel_h2 => 'X',
           text_titel_discr_h3 => 'X',
           jump_ary => array(
                  'OM:NPYo:X-Notizen:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                  'OM:NPYo:X-Notizen:MeditationAchtsamkeitTechniken' => array( headline_text => 'Achtsamkeits- und Meditationstechniken', headline_text_short => 'Achtsamkeits- und Meditationstechniken'),
                  // 'OM:NPYo:X-Notizen:X' => array( headline_text => 'X', headline_text_short => 'X'),
                ),
         ),

  'OM:nSOSp:' =>
    array_merge( $nSOSp_g_info_wolfgangHuss,
    array( url_abs => 'https://nsosp.org/de/New-Soul-Of-Science-Project/',
           url_rel => $Glo_PathRel_back.'../de/New-Soul-Of-Science-Project/',
           favicons_url_rel_opt => $Glo_PathRel_back.'../de/New-Soul-Of-Science-Project/favicon/',
           name_short => 'NSOSP',
           font_ary => array(
                              '<link href="'.$Glo_PathRel_back.'../share/fonts/open-sans/open-sans.css" rel="stylesheet">',
                              '<link href="'.$Glo_PathRel_back.'../share/fonts/open-sans-condensed/open-sans-condensed.css" rel="stylesheet">',
                            ),
           header_bgcolor => '#FFFFFF',
           header_pict_name => 'NSOSP/NSOSP_header_v01_9.jpg',
           header_pict_width => '930px',
           header_pict_height => '177px',
           header_pict_bgcolor => '#FFFFFF',
           header_pict_alt => 'New Soul Of Science Project, Knowledge And Care Helps',
           header_links_marginLeft => '369px',
           copy_right => 'New Soul Of Science Project (NSOSP) \\\\'."\n".
                          '© 1986–2026 by \\\\'."\n".
                          'Wolfgang Huß und \\\\'."\n".
                          'Media Line Digital e.K. \\\\'."\n".
                          'is licensed under \\\\'."\n".
                          '\jump{OM:nSOSp:Impressum:CopyrightLizenz:Inhalt}{CC BY-ND 4.0}',
           litera_url_rel => $Glo_PathRel_back.'../de/New-Soul-Of-Science-Project/Literatur.php',
           litera_bibtex_url_rel => $Glo_PathRel_back.'../share/bibtex/quantum-flow-theory_bibliographie_v8_002.bib',
         )),
  'OM:nSOSp:Home' =>
    array( url_abs => 'https://nsosp.org/de/New-Soul-Of-Science-Project/index.php',
           url_rel => $Glo_PathRel_back.'../de/New-Soul-Of-Science-Project/index.php',
           titel => 'New Soul Of Science Project (NSOSP) – Deutsch',
           description => 'Knowledge And Care Helps – Bewusstsein, Wissen, Fürsorge und Können helfen gegen Hilflosigkeit in der Not, in dem sie uns Werkzeuge zur Verbesserung unserer Lebenssituation und Lebensqualität an die Hand geben.',
           keywords => '',
           text_titel_h1 => 'New Soul Of Science Project \color{*TitleAdd}{\small{(NSOSP)}}',
           text_titel_short => 'New Soul Of Science Project',
           text_undertitel_h2 => 'Knowledge And Care Helps',
           text_titel_discr_h3 => 'Bewusstsein, Wissen, Fürsorge und Können helfen gegen Hilflosigkeit in der Not, in dem sie uns Werkzeuge zur Verbesserung unserer Lebenssituation und Lebensqualität an die Hand geben',
           jump_ary => array(
                  'OM:nSOSp:Home:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                  'OM:nSOSp:Home:Forschungsstand' => array( headline_text => 'Forschungsstand', headline_text_short => 'Forschungsstand'),
                    'OM:nSOSp:Home:Forschungsstand:Ani-Lepton' => array( headline_text => 'Animation '.(++$FrQFT_g_Ani_idx), headline_text_short => 'Animation '.($FrQFT_g_Ani_idx)),
                    'OM:nSOSp:Home:Forschungsstand:Fig-Photon' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                             
                  'OM:nSOSp:Home:nSOSp' => array( headline_text => '\name[title]{OM:nSOSp:Home}', headline_text_short => '\name[shorttitle]{OM:nSOSp:Home}'),
                  'OM:nSOSp:Home:nSOSa' => array( headline_text => '\name[title]{OM:nSOSa:Home}', headline_text_short => '\name[shorttitle]{OM:nSOSa:Home}'),
                             
                  'OM:nSOSp:Home:Wolfgang-Huss' => array( headline_text => 'Wolfgang Huß', headline_text_short => 'Wolfgang Huß'),
                    'OM:nSOSp:Home:Wolfgang-Huss:Fig-WolfgangHuss' => array( headline_text => 'Wolfgang Huß', headline_text_short => 'Wolfgang Huß'),
                    'OM:nSOSp:Home:Wolfgang-Huss:SpaLeb' => array( headline_text => '\name[title]{OM:SpaLeb:Home}', headline_text_short => '\name[shorttitle]{OM:SpaLeb:Home}'),
                    'OM:nSOSp:Home:Wolfgang-Huss:NPYo' => array( headline_text => '\name[title]{OM:NPYo:Home}', headline_text_short => '\name[shorttitle]{OM:NPYo:Home}'),
                    'OM:nSOSp:Home:Wolfgang-Huss:FrQFT' => array( headline_text => '\name[title]{OM:FrQFT:Home}', headline_text_short => '\name[shorttitle]{OM:FrQFT:Home}'),
                    'OM:nSOSp:Home:Wolfgang-Huss:VRT' => array( headline_text => '\name[title]{OM:VRT:Home}', headline_text_short => '\name[shorttitle]{OM:VRT:Home}'),
                    'OM:nSOSp:Home:Wolfgang-Huss:SupNum' => array( headline_text => '\name[title]{OM:SupNum:Home}', headline_text_short => '\name[shorttitle]{OM:SupNum:Home}'),
                    'OM:nSOSp:Home:Wolfgang-Huss:NPT' => array( headline_text => 'Strukturelle Naturphilosophie der Gegensätze', headline_text_short => 'Naturphilosophie der Gegensätze'),
                    // 'OM:nSOSp:Home:Wolfgang-Huss:X' => array( headline_text => 'X', headline_text_short => 'X'),
                             
                  'OM:nSOSp:Home:Spannungsspiel-des-Lebens' => array( headline_text => '\name[title]{OM:SpaLeb:Home}', headline_text_short => '\name[shorttitle]{OM:SpaLeb:Home}'),
                  'OM:nSOSp:Home:Naturphilosophie-Yoga' => array( headline_text => '\name[title]{OM:NPYo:Home}', headline_text_short => '\name[shorttitle]{OM:NPYo:Home}'),
                  'OM:nSOSp:Home:Fraktale-Quanten-Fluss-Theorie' => array( headline_text => '\name[title]{OM:FrQFT:Home}', headline_text_short => '\name[shorttitle]{OM:FrQFT:Home}'),
                  'OM:nSOSp:Home:Vereinheitlichte-Relativitaetstheorie' => array( headline_text => '\name[title]{OM:VRT:Home}', headline_text_short => '\name[shorttitle]{OM:VRT:Home}'),
                  'OM:nSOSp:Home:Naturphilosophie-der-Zeit' => array( headline_text => '\name[title]{OM:NPT:Home}', headline_text_short => '\name[shorttitle]{OM:NPT:Home}'),
                  'OM:nSOSp:Home:Naturphilosophie-der-Gegensaetze' => array( headline_text => 'Naturphilosophie der Gegensätze', headline_text_short => 'Naturphilosophie der Gegensätze'),
                  'OM:nSOSp:Home:Superial-Zahlen' => array( headline_text => '\name[title]{OM:SupNum:Home}', headline_text_short => '\name[shorttitle]{OM:SupNum:Home}'),
                  'OM:nSOSp:Home:Biordinalzahlen' => array( headline_text => '\name[title]{OM:BiOrd:Home}', headline_text_short => '\name[shorttitle]{OM:BiOrd:Home}'),
                  'OM:nSOSp:Home:Operialtheorie' => array( headline_text => '\name[title]{OM:OT:Home}', headline_text_short => '\name[shorttitle]{OM:OT:Home}'),
                  'OM:nSOSp:Home:Zahlensemantik' => array( headline_text => '\name[title]{OM:ZS:Home}', headline_text_short => '\name[shorttitle]{OM:ZS:Home}'),
                  'OM:nSOSp:Home:Inspiration' => array( headline_text => 'Inspiration', headline_text_short => 'Inspiration'),
                ),
         ),
   'OM:nSOSp:Buchprojekt' =>
    array( url_abs => 'https://nsosp.org/de/New-Soul-Of-Science-Project/Buchprojekt.php',
           url_rel => $Glo_PathRel_back.'../de/New-Soul-Of-Science-Project/Buchprojekt.php',
           titel => 'Buchprojekt - New Soul Of Science Project (NSOSP) - Deutsch',
           description => 'Buchprojekt des New Soul Of Science Projects.',
           keywords => '',
           text_titel_h1 => 'Buchprojekt',
           text_titel_short => 'Buchprojekt',
           //text_undertitel_h2 => 'und Informationen',
           //text_titel_discr_h3 => 'Vereinheitlichte Physik auf Basis eines selbstorganisierten, fraktalen Systems von lichtähnlichen, zu Strings verbundenen Wirkungsquanten.',
           jump_ary => array(
                  // 'OM:nSOSp:Buchprojekt:X' => array( headline_text => 'X', headline_text_short => 'X'),
                ),
         ),
  'OM:nSOSp:Impressum' =>
    array( url_abs => 'https://nsosp.org/de/New-Soul-Of-Science-Project/Impressum_de.php',
           url_rel => $Glo_PathRel_back.'../de/New-Soul-Of-Science-Project/Impressum_de.php',
           titel => 'Impressum - New Soul Of Science Project (NSOSP) - Deutsch',
           description => 'Impressum von The New Soul Of Science Project; Kontaktdaten des Inhabers.',
           keywords => '',
           text_titel_h1 => 'Impressum',
           text_titel_short => 'Impressum',
           text_undertitel_h2 => '',
           text_titel_discr_h3 => '',
           jump_ary => array(
                  'OM:nSOSp:Impressum:Inhaberdaten' => array( headline_text => 'Inhaberdaten', headline_text_short => 'Inhaberdaten'),
                             
                  'OM:nSOSp:Impressum:Beteiligung' => array( headline_text => 'Beteiligung', headline_text_short => 'Beteiligung'),
                    'OM:nSOSp:Impressum:Beteiligung:GitHub' => array( headline_text => 'GitHub', headline_text_short => 'GitHub'),
                             
                  'OM:nSOSp:Impressum:Netzwerke' => array( headline_text => 'Soziale Netzwerke, Foren', headline_text_short => 'Soziale Netzwerke, Foren'),
                             
                  'OM:nSOSp:Impressum:Spenden' => array( headline_text => 'Crowdfunding Spenden', headline_text_short => 'Crowdfunding Spenden'),
                             
                  'OM:nSOSp:Impressum:Supporter' => array( headline_text => 'Spender und Unterstützer', headline_text_short => 'Spender und Unterstützer'),
                             
                  'OM:nSOSp:Impressum:Haftungshinweis' => array( headline_text => 'Haftungshinweis', headline_text_short => 'Haftungshinweis'),
                             
                  'OM:nSOSp:Impressum:Datenschutz' => array( headline_text => 'Datenschutzerklärung', headline_text_short => 'Datenschutz'),
                             
                  'OM:nSOSp:Impressum:CopyrightLizenz' => array( headline_text => 'Copyrights und Lizenzen', headline_text_short => 'Copyrights und Lizenzen'),
                    'OM:nSOSp:Impressum:CopyrightLizenz:Inhalt' => array( headline_text => 'Copyright des Inhalts', headline_text_short => 'Copyright des Inhalts'),
                    'OM:nSOSp:Impressum:CopyrightLizenz:OpenSansFont' => array( headline_text => 'Open Sans Font', headline_text_short => 'Open Sans Font'),
                    'OM:nSOSp:Impressum:CopyrightLizenz:EyeOfHorus' => array( headline_text => 'Eye of Horus', headline_text_short => 'Eye of Horus'),
                    'OM:nSOSp:Impressum:CopyrightLizenz:BilboCalvez' => array( headline_text => 'Bilbo Calvez'/* , headline_text_short => 'X' */),
                ),
         ),
   'OM:nSOSp:Literatur' =>
    array( url_abs => 'https://nsosp.org/de/New-Soul-Of-Science-Project/Literatur.php',
           url_rel => $Glo_PathRel_back.'../de/New-Soul-Of-Science-Project/Literatur.php',
           titel => 'Literatur - New Soul Of Science Project (NSOSP) - Deutsch',
           description => 'Literatur zum New Soul Of Science Project.',
           keywords => '',
           text_titel_h1 => 'Literatur',
           text_titel_short => 'Literatur',
           text_undertitel_h2 => 'und Informationen',
           //text_titel_discr_h3 => 'Vereinheitlichte Physik auf Basis eines selbstorganisierten, fraktalen Systems von lichtähnlichen, zu Strings verbundenen Wirkungsquanten.',
           jump_ary => array(
                ),
         ),
   'OM:nSOSp:Projekt' =>
    array( url_abs => 'https://nsosp.org/de/New-Soul-Of-Science-Project/Projekt.php',
           url_rel => $Glo_PathRel_back.'../de/New-Soul-Of-Science-Project/Projekt.php',
           titel => 'Das Projekt - New Soul Of Science Project (NSOSP) - Deutsch',
           description => 'Inhalt des New Soul Of Science Project.',
           keywords => '',
           text_titel_h1 => 'Das Projekt',
           text_titel_short => 'Das Projekt',
           //text_undertitel_h2 => 'und Informationen',
           //text_titel_discr_h3 => 'Vereinheitlichte Physik auf Basis eines selbstorganisierten, fraktalen Systems von lichtähnlichen, zu Strings verbundenen Wirkungsquanten.',
           jump_ary => array(
                  'OM:nSOSp:Projekt:Inhalt' => array( headline_text => 'Inhalt', headline_text_short => 'Inhalt'),
                  'OM:nSOSp:Projekt:Lexikon' => array( headline_text => 'Lexikon', headline_text_short => 'Lexikon'),
                ),
         ),

  // 'OM:OT:' is in separate file in theme folder and included here.

  // 'OM:SpaLeb:' parts are in separate file in theme folder and included here.
  'OM:SpaLeb:Atmung-Bauch-Zwerchfell-Stabilitaet' =>
    array( url_abs => 'https://nsosp.org/de/Spannungsspiel-des-Lebens/Atmung-Bauch-Zwerchfell-Koerperstabilitaet-Bewegungsstabilitaet_de.php',
           url_rel => $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/Atmung-Bauch-Zwerchfell-Koerperstabilitaet-Bewegungsstabilitaet_de.php',
           titel => 'Atmung, Bauch, Zwerchfell, Körperstabilität und Bewegungsstabilität - Spannungsspiel des Lebens - Deutsch',
           description => 'Die bisher unbekannte Rolle des Zwerchfells. Wie die Atmung über die Spannung des Bauchs und des Zwerchfells dem Körper Stabilität gibt.',
           keywords => '',
           text_titel_h1 => 'Atmung, Bauchmuskeln und Zwerchfell',
           text_titel_short => 'Atmung',
           //text_undertitel_h2 => 'Permanente Atemspannung und Oberkörperbalance',
           text_undertitel_h2 => 'Funktion der Atemspannung und Oberkörperbalance',
           //text_titel_discr_h3 => 'Wie die Atmung über die Gegenspannung zwischen der ringförmigen Bauchmuskulatur und dem Zwerchfell den Oberkörper aufrichtet, ihn aufschweben lässt und ihm über weitere Muskeln Stabilität und Balance gibt',
           //text_titel_discr_h3 => 'Die permanente Gegenspannung zwischen der ringförmigen Bauchmuskulatur und dem Zwerchfell richtet den Oberkörper auf, lässt ihn aufschweben und gibt ihm über weitere Muskeln Stabilität und Balance',
           text_titel_discr_h3 => 'Die Atemspannung, die permanente Gegenspannung zwischen der ringförmigen Bauchmuskulatur und dem Zwerchfell, richtet den Oberkörper auf, lässt ihn aufschweben und gibt ihm über weitere Muskeln Stabilität und Balance',
           jump_ary => array(
                  'OM:SpaLeb:Atmung-Bauch-Zwerchfell-Stabilitaet:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                    'OM:SpaLeb:Atmung-Bauch-Zwerchfell-Stabilitaet:Fig-AnatomieRingfoermigeBauchmuskulatur' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:SpaLeb:Atmung-Bauch-Zwerchfell-Stabilitaet:Fig-AnatomieZwerchfellAlleine' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:SpaLeb:Atmung-Bauch-Zwerchfell-Stabilitaet:Fig-AnatomieZwerchfellKombi' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:SpaLeb:Atmung-Bauch-Zwerchfell-Stabilitaet:Fig-AnatomieGeradeBauchmuskulatur' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:SpaLeb:Atmung-Bauch-Zwerchfell-Stabilitaet:Fig-AnatomieAeussereSeitlicheBauchmuskulatur' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:SpaLeb:Atmung-Bauch-Zwerchfell-Stabilitaet:Fig-AnatomieSeitlicheRueckemuskulatur' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:SpaLeb:Atmung-Bauch-Zwerchfell-Stabilitaet:Fig-AnatomieLangeBrustkorbmuskulatur' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                             
                    'OM:SpaLeb:Atmung-Bauch-Zwerchfell-Stabilitaet:AtemspannungOberkoeperbalancespannung' => array( headline_text => 'Atemspannung und Oberköperbalancespannung', headline_text_short => 'Atemspannung und Oberköperbalancespannung'),
                             
                  'OM:SpaLeb:Atmung-Bauch-Zwerchfell-Stabilitaet:KomplexAtmung' => array( headline_text => 'Komlexere Beschreibung der Atmung', headline_text_short => 'Komlexere Beschreibung der Atmung'),
                  'OM:SpaLeb:Atmung-Bauch-Zwerchfell-Stabilitaet:PhysioAtmung' => array( headline_text => 'Physiologie der Atmung', headline_text_short => 'Physiologie der Atmung'),
                  'OM:SpaLeb:Atmung-Bauch-Zwerchfell-Stabilitaet:Gesang' => array( headline_text => 'Gesang', headline_text_short => 'Gesang'),
                  'OM:SpaLeb:Atmung-Bauch-Zwerchfell-Stabilitaet:StirnNasennebenhoehlen' => array( headline_text => 'Stirn- und Nasennebenhöhlen', headline_text_short => 'Stirn- und Nasennebenhöhlen'),
                ),
         ),
  'OM:SpaLeb:Bewusstsein' =>
    array( url_abs => 'https://nsosp.org/de/Spannungsspiel-des-Lebens/Bewusstsein-Physik-Leben-Regelprozesse_de.php',
           url_rel => $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/Bewusstsein-Physik-Leben-Regelprozesse_de.php',
           titel => 'Das Bewusstsein – Physik und Leben auf Basis von Regelprozessen - Spannungsspiel des Lebens - Deutsch',
           description => 'Physik und Leben auf Basis von Regelprozessen. Eine Überlegung, wie wir uns Bewusstsein ganz grundsätzlich physikalisch vorstellen können und wie Leben zu verstehen ist.',
           keywords => '',
           text_titel_h1 => 'Das Bewusstsein',
           //text_titel_h1 => 'Das Bewusstsein \\\\ \color{*TitleAdd}{\small{in der Physik auf Basis von Regelprozessen}}',
           text_titel_short => 'Bewusstsein',
           text_undertitel_h2 => 'Physik und Leben auf Basis von Regelprozessen',
           text_titel_discr_h3 => 'Eine Überlegung, wie wir uns Bewusstsein ganz grundsätzlich physikalisch vorstellen können und wie Leben zu verstehen ist',
           jump_ary => array(
                  'OM:SpaLeb:Bewusstsein:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                    'OM:SpaLeb:Bewusstsein:Vortext:Elementarprozess' => array( headline_text => 'Der Elementarprozess \color{*TitleAdd}{– (Eigen-)Resonanz in Regelprozessen}', headline_text_short => 'Der Elementarprozess'),
                    'OM:SpaLeb:Bewusstsein:Vortext:ElementarBewusstsein' => array( headline_text => 'Elementares Bewusstsein', headline_text_short => 'Elementares Bewusstsein'),
                    'OM:SpaLeb:Bewusstsein:Vortext:RudimentaeresBewusstsein' => array( headline_text => 'Rudimentäres Bewusstsein, Lernen und Erinnern', headline_text_short => 'Rudimentäres Bewusstsein'),
                    'OM:SpaLeb:Bewusstsein:Vortext:KognitivesBewusstsein' => array( headline_text => 'Kognitives Bewusstsein, Lernen und Erinnern', headline_text_short => 'Kognitives Bewusstsein'),

                  'OM:SpaLeb:Bewusstsein:InformationIstWirkung' => array( headline_text => 'Information ist Wirkung'/* , headline_text_short => 'X' */),

                  'OM:SpaLeb:Bewusstsein:BewusstseinUndMathematik' => array( headline_text => 'Bewusstsein und Mathematik'/* , headline_text_short => 'X' */),
                ),
         ),
  'OM:SpaLeb:Demenz' =>
    array( url_abs => 'https://nsosp.org/de/Spannungsspiel-des-Lebens/Demenz-Konzentrationsstoerungen-Alzheimer-Parkinson_de.php',
           url_rel => $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/Demenz-Konzentrationsstoerungen-Alzheimer-Parkinson_de.php',
           titel => 'Demenz wie Konzentrationsstörungen, Alzheimer und Parkinson - Spannungsspiel des Lebens - Deutsch',
           description => 'Demenz wie Konzentrationsstörungen, Alzheimer und Parkinson im Licht des Prinzips des Lebens.',
           keywords => '',
           text_titel_h1 => 'Demenz wie Konzentrationsstörungen, Alzheimer und Parkinson',
           text_titel_short => 'Demenz wie Konzentrationsstörungen, Alzheimer und Parkinson',
           text_undertitel_h2 => 'Chronische Prozesse im Nervensystem könnten an der Entstehung von Demenzerkrankungen beteiligt sein',
           //text_titel_discr_h3 => 'Ein tiefes Verständnis von Raum, Zeit und Existenz ist notwendig, um die grundlegenden Probleme der heutigen Physik zu lösen; die Physik zu vereinheitlichen.',
           jump_ary => array(
                  //'OM:SpaLeb:Demenz:X' => array( headline_text => 'X', headline_text_short => 'X'),
                             
                  'OM:SpaLeb:Demenz:Konzentrationsstoerungen' => array( headline_text => 'Konzentrationsstörungen', headline_text_short => 'Konzentrationsstörungen'),
                  'OM:SpaLeb:Demenz:Alzheimer-Parkinson' => array( headline_text => 'Alzheimer und Parkinson', headline_text_short => 'Alzheimer und Parkinson'),
                ),
         ),
  'OM:SpaLeb:Diskussion' =>
    array( url_abs => 'https://nsosp.org/de/Spannungsspiel-des-Lebens/Diskussion_de.php',
           url_rel => $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/Diskussion_de.php',
           titel => 'Diskussion - Spannungsspiel des Lebens - Deutsch',
           description => 'Diskussionen von Themen und Begriffen zum ›Spannungsspiel des Lebens‹.',
           keywords => '',
           text_titel_h1 => 'Diskussion',
           text_titel_short => 'Diskussion',
           text_undertitel_h2 => 'Umfassendere Beleuchtung des ›Spannungsspiels des Lebens‹',
           //text_titel_discr_h3 => 'X',
           jump_ary => array(
                  'OM:SpaLeb:Diskussion:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                  'OM:SpaLeb:Diskussion:Achtsamkeit' => array( headline_text => 'Achtsamkeit', headline_text_short => 'Achtsamkeit'),
                ),
         ),
  'OM:SpaLeb:Einleitung' =>
    array( url_abs => 'https://nsosp.org/de/Spannungsspiel-des-Lebens/Einleitung_de.php',
           url_rel => $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/Einleitung_de.php',
           titel => 'Einleitung - Spannungsspiel des Lebens - Deutsch',
           description => 'Was ist Leben? (Ⅰ)',
           keywords => '',
           text_titel_h1 => 'Einleitung',
           text_titel_short => 'Einleitung',
           text_undertitel_h2 => 'Was ist Leben? (Ⅰ)',
           //text_titel_discr_h3 => 'Ein tiefes Verständnis von Raum, Zeit und Existenz ist notwendig, um die grundlegenden Probleme der heutigen Physik zu lösen; die Physik zu vereinheitlichen.',
           jump_ary => array(
                  //'OM:FrQFT:Einleitung:X' => array( headline_text => 'X', headline_text_short => 'X'),
                ),
         ),
  'OM:SpaLeb:Ernaehrung-Spannung-und-Gewicht' =>
    array( url_abs => 'https://nsosp.org/de/Spannungsspiel-des-Lebens/Ernaehrung-innere-Spannung-und-Gewicht_de.php',
           url_rel => $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/Ernaehrung-innere-Spannung-und-Gewicht_de.php',
           titel => 'Ernährung, innere Spannung und Körpergewicht/Übergewicht - Spannungsspiel des Lebens - Deutsch',
           description => 'Ernährung, innere Spannung und Körpergewicht/Übergewicht im Licht des Prinzips des Lebens.',
           keywords => '',
           text_titel_h1 => 'Ernährung, innere Spannung und Körpergewicht/Übergewicht',
           text_titel_short => 'Ernährung, innere Spannung und Körpergewicht',
           text_undertitel_h2 => 'Die Ernährung beeinflusst die innere Spannung und darüber auch das Körpergewicht – du bist, was du isst',
           //text_titel_discr_h3 => 'Ein tiefes Verständnis von Raum, Zeit und Existenz ist notwendig, um die grundlegenden Probleme der heutigen Physik zu lösen; die Physik zu vereinheitlichen.',
           jump_ary => array(
                  //'OM:SpaLeb:Ernaehrung-Spannung-und-Gewicht:X' => array( headline_text => 'X', headline_text_short => 'X'),
                             
                  'OM:SpaLeb:Ernaehrung-Spannung-und-Gewicht:Nahrungsmittel' => array( headline_text => 'Nahrungsmittel beeinflussen die innere Spannung', headline_text_short => 'Nahrungsmittel beeinflussen die innere Spannung'),
                  'OM:SpaLeb:Ernaehrung-Spannung-und-Gewicht:StresssignaleUebergewicht' => array( headline_text => 'Stresssignale befördern das Übergewicht', headline_text_short => 'Stresssignale befördern das Übergewicht'),
                  'OM:SpaLeb:Ernaehrung-Spannung-und-Gewicht:SchonhaltungenGrundenergieverbrauch' => array( headline_text => 'Schonhaltungen und Grundenergieverbrauch', headline_text_short => 'Schonhaltungen und Grundenergieverbrauch'),
                ),
         ),
  'OM:SpaLeb:Gesangstechnik' =>
    array( url_abs => 'https://nsosp.org/de/Spannungsspiel-des-Lebens/Gesangstechnik_de.php',
           url_rel => $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/Gesangstechnik_de.php',
           titel => 'Gesangstechnik - Spannungsspiel des Lebens - Deutsch',
           description => 'Singen nach dem ›Spannungsspiel des Lebens‹. Mit Wissen über die Funktion der Atemspannung, Oberkörperbalance und Standstabilität, mit tieferem Verständnis des Achtsamkeitsprozesses und mit pubertärer Experimentierfreude besser singen lernen.',
           keywords => '',
           text_titel_h1 => 'Gesangstechnik (Vocal-Coaching)',
           text_titel_short => 'Gesangstechnik',
           text_undertitel_h2 => 'Singen nach dem ›Spannungsspiel des Lebens‹',
           text_titel_discr_h3 => 'Mit Wissen über die Funktion der Atemspannung, Oberkörperbalance und Standstabilität, mit tieferem Verständnis des Achtsamkeitsprozesses und mit pubertärer Experimentierfreude besser singen lernen',
           jump_ary => array(
                  'OM:SpaLeb:Gesangstechnik:Uebungsvorbereitung' => array( headline_text => 'Übungsvorbereitung', headline_text_short => 'Übungsvorbereitung'),
                ),
         ),
  'OM:SpaLeb:Gesichtsausdruck' =>
    array( url_abs => 'https://nsosp.org/de/Spannungsspiel-des-Lebens/Gesichtshaelften-Gesichtsausdruck-Gesichtsspiegelung_de.php',
           url_rel => $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/Gesichtshaelften-Gesichtsausdruck-Gesichtsspiegelung_de.php',
           titel => 'Gesichtshälften, Gesichtsspannung und Gesichtsspiegelung - Spannungsspiel des Lebens - Deutsch',
           // -> Gesichtssymmetrie wg Google?
           description => 'Erkenne deine beiden Gesichter, die Balance deiner Achtsamkeit. Deine Gesichtshälften, ein Ausdruck der Balance deines Achtsamkeitsprozesses. Die Muskel- und Faszienspannung deines Gesichts und ihre Verbindung zu deinem Achtsamkeitsprozess; zum linken und rechten Pol deines Gehirns – zur eher rationalen und eher emotionalen Seite.',
           keywords => '',
           text_titel_h1 => 'Gesichtshälften, Gesichtsausdruck und Gesichtsspiegelung',
           text_titel_short => 'Gesichtshälften, Gesichtsausdruck und Gesichtsspiegelung',
           //text_undertitel_h2 => 'Stell dich deinem Gesicht'/*'Zeig mir dein Gesicht'*/,
           //text_undertitel_h2 => 'Erkenne deine beiden Gesichter, die Balance deiner Achtsamkeit',
           text_undertitel_h2 => 'Erkenne deine beiden Gesichter, den Zustand und die Balance deiner Achtsamkeit',
           //text_titel_discr_h3 => 'Die Muskel- und Faszienspannung des Gesichts und ihre Verbindung mit dem linken und rechten Pol des Gehirns – die rationale und emotionale Hälfte des Gehirns – sowie mit der Psyche und Stimme',
           //text_titel_discr_h3 => 'Die Differenz deiner Gesichtshälften, ein Ausdruck der Balance deines Achtsamkeitsprozesses',
           //text_titel_discr_h3 => 'Deine Gesichtshälften spiegeln in ihrem Ausdruck den Gefühls-Pol und den Handlungs-Pol deines Achtsamkeitsprozesses wider, die Spezialisierung deiner Gehirmhälften – die Lateralisation deines Gehirns',
           text_titel_discr_h3 => 'Deine Gesichtshälften spiegeln in ihrem Ausdruck den Gefühlspol und den Denk-/Handlungspol deines Achtsamkeitsprozesses wider, die Spezialisierung deiner Gehirnhälften – die Lateralisation deines Gehirns',
           jump_ary => array(
                  'OM:SpaLeb:Gesichtsausdruck:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                    'OM:SpaLeb:Gesichtsausdruck:Vortext:Fig-KirstenBlockDoppelrechtesGesicht' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx)),
                    'OM:SpaLeb:Gesichtsausdruck:Vortext:Fig-KirstenBlockDoppellinkesGesicht' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx)),
                    'OM:SpaLeb:Gesichtsausdruck:Vortext:Fig-AchtsamkeitsprozessBewWiss' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:SpaLeb:Gesichtsausdruck:Vortext:Fig-Achtsamkeitsprozess' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:SpaLeb:Gesichtsausdruck:Vortext:Fig-Hermesstab' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:SpaLeb:Gesichtsausdruck:Vortext:Fig-Kundalini-Prozess' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:SpaLeb:Gesichtsausdruck:Vortext:Fig-Gefuehls-Handlungspol-Waage' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:SpaLeb:Gesichtsausdruck:Vortext:Fig-AugeDesRa' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:SpaLeb:Gesichtsausdruck:Vortext:Fig-AugeDesHorus' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx)),
                    'OM:SpaLeb:Gesichtsausdruck:Vortext:Fig-LebenDesHorusHermesstab' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx)),
                             
                  'OM:SpaLeb:Gesichtsausdruck:YogaTantra' => array( headline_text => 'Hatha Yoga und Tantra', headline_text_short => 'Hatha Yoga und Tantra'),
                             
                  'OM:SpaLeb:Gesichtsausdruck:SozialeKomponente' => array( headline_text => 'Die soziale Komponente', headline_text_short => 'Die soziale Komponente'),
                             
                  'OM:SpaLeb:Gesichtsausdruck:UnbefelltesGesicht' => array( headline_text => 'Unbefelltes Gesicht?', headline_text_short => 'Unbefelltes Gesicht?'),
                             
                  'OM:SpaLeb:Gesichtsausdruck:Psyche' => array( headline_text => 'Gesichtsausdruck und Psyche', headline_text_short => 'Gesichtsausdruck und Psyche'),
                             
                  'OM:SpaLeb:Gesichtsausdruck:Muskulatur' => array( headline_text => 'Gesichtsausdruck, Stimme und Muskulatur', headline_text_short => 'Gesichtsausdruck, Stimme und Muskulatur'),
                             
                  'OM:SpaLeb:Gesichtsausdruck:AufgabenteilungGehirnhaelften' => array( headline_text => 'Aufgabenteilung der Gehirnhälften', headline_text_short => 'Aufgabenteilung der Gehirnhälften'),
                             
                  'OM:SpaLeb:Gesichtsausdruck:Gesichtsspiegelung' => array( headline_text => 'Gesichtsspiegelung', headline_text_short => 'Gesichtsspiegelung'),
                    'OM:SpaLeb:Gesichtsausdruck:Gesichtsspiegelung:Fig-TomOriginalesGesicht' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:SpaLeb:Gesichtsausdruck:Gesichtsspiegelung:Fig-TomGespiegeltesGesicht' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:SpaLeb:Gesichtsausdruck:Gesichtsspiegelung:Fig-TomDoppellinkesGesicht' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:SpaLeb:Gesichtsausdruck:Gesichtsspiegelung:Fig-TomDoppelrechtesGesicht' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:SpaLeb:Gesichtsausdruck:Gesichtsspiegelung:Kunst' => array( headline_text => 'Kunst', headline_text_short => 'Kunst'),
                             
                  'OM:SpaLeb:Gesichtsausdruck:FaceYourFaceApp' => array( headline_text => 'FaceYourFace App \small{\color{*TitleAdd}{(Face Your Face App)}}', headline_text_short => 'FaceYourFace App'),
                    'OM:SpaLeb:Gesichtsausdruck:FaceYourFaceApp:Fig-TomDoppelrechtesGesicht' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:SpaLeb:Gesichtsausdruck:FaceYourFaceApp:Fig-TomDoppellinkesGesicht' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                ),
         ),
  'OM:SpaLeb:Gesundheit-Heilung' =>
    array( url_abs => 'https://nsosp.org/de/Spannungsspiel-des-Lebens/Gesundheit-Heilung.php',
           url_rel => $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/Gesundheit-Heilung.php',
           titel => 'Gesundheit und Heilung - Spannungsspiel des Lebens - Deutsch',
           // -> Gesichtssymmetrie wg Google?
           description => '\name[undertitle]{OM:SpaLeb:Gesundheit-Heilung}. — \name[description]{OM:SpaLeb:Gesundheit-Heilung}.',
           keywords => '',
           text_titel_h1 => 'Gesundheit und Heilung',
           text_titel_short => 'Gesundheit und Heilung',
           text_undertitel_h2 => 'Gesundheit und Heilung lassen sich nicht delegieren',
           text_titel_discr_h3 => 'Jede Form von Heilung ist immer eine Selbstheilung. Wir können diese unterstützen und uns dabei von anderen helfen lassen',
           jump_ary => array(
                  'OM:SpaLeb:Gesundheit-Heilung:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                    // 'OM:SpaLeb:Gesundheit-Heilung:Vortext:Fig-X' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx)),
                  'OM:SpaLeb:Gesundheit-Heilung:HeilungSchlaf' => array( headline_text => 'Heilung und Schlaf'/*, headline_text_short => 'X'*/),
                    'OM:SpaLeb:Gesundheit-Heilung:HeilungSchlaf:HeilungImSchlaf' => array( headline_text => 'Heilung im Schlaf'/*, headline_text_short => 'X'*/),
                ),
         ),
  'OM:SpaLeb:Glueck' =>
    array( url_abs => 'https://nsosp.org/de/Spannungsspiel-des-Lebens/Glueck-Sinn-Spannend-Leben.php',
           url_rel => $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/Glueck-Sinn-Spannend-Leben.php',
           titel => 'Glück, Sinn und angenehme Spannung im Leben - Spannungsspiel des Lebens - Deutsch',
           description => 'Stellen wir die Frage nach dem Sinn des Lebens auch, wenn wir glücklich sind? Das Leben und seinen Sinn verstehen – geht das?',
           keywords => '',
           text_titel_h1 => 'Glück, Sinn und angenehme Spannung im Leben',
           text_titel_short => 'Glück, Sinn und angenehme Spannung im Leben',
           // text_undertitel_h2 => 'Wie führen wir ein glückliches, mit Sinn erfülltes und angenehm spannendes Leben? Stellen wir die Frage nach dem Sinn unseres Lebens, wenn wir glücklich sind?',
           text_undertitel_h2 => 'Stellen wir die Frage nach dem Sinn des Lebens auch, wenn wir glücklich sind?',
           text_titel_discr_h3 => 'Das Leben und seinen Sinn verstehen – geht das?',
           jump_ary => array(
                  'OM:SpaLeb:Glueck:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                  'OM:SpaLeb:Glueck:Resilienz' => array( headline_text => 'Resilienz', headline_text_short => 'Resilienz'),
                ),
         ),
  'OM:SpaLeb:Information-Kommunikation' =>
    array( url_abs => 'https://nsosp.org/de/Spannungsspiel-des-Lebens/Information-und-Kommunikation-Rueckkopplung-Regelprozesse.php',
           url_rel => $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/Information-und-Kommunikation-Rueckkopplung-Regelprozesse.php',
           titel => 'Information und Kommunikation - Spannungsspiel des Lebens - Deutsch',
           description => 'Information gewinnt erst in einem rückgekoppelten System nachhaltigen Sinn und wird so zur Kommunikation.',
           keywords => '',
           text_titel_h1 => 'Information und Kommunikation',
           text_titel_short => 'Information und Kommunikation',
           text_undertitel_h2 => 'Information gewinnt erst in einem rückgekoppelten System nachhaltigen Sinn und wird so zur Kommunikation',
           text_titel_discr_h3 => '',
           jump_ary => array(
                  'OM:SpaLeb:Information-Kommunikation:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                    // 'OM:SpaLeb:Information-Kommunikation:Vortext:X' => array( headline_text => 'X', headline_text_short => 'X'),
                ),
         ),
  'OM:SpaLeb:Koerperliche-und-seelische-Existenz' =>
    array( url_abs => 'https://nsosp.org/de/Spannungsspiel-des-Lebens/Koerperliche-seelische-Existenz_de.php',
           url_rel => $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/Koerperliche-seelische-Existenz_de.php',
           titel => 'Körperliche und seelische Existenz - Spannungsspiel des Lebens - Deutsch',
           description => 'Körperliche und seelische Existenz im Licht des Prinzips des Lebens.',
           keywords => '',
           text_titel_h1 => 'Körperliche und seelische Existenz',
           text_titel_short => 'Körperliche und seelische Existenz',
           //text_undertitel_h2 => 'Ein Prinzip für Alles – A Theory of Everything (TOE)',
           text_undertitel_h2 => 'Trenne nicht Dinge, die zwei Seiten der selben Medaille sind',
           //text_titel_discr_h3 => 'Ein tiefes Verständnis von Raum, Zeit und Existenz ist notwendig, um die grundlegenden Probleme der heutigen Physik zu lösen; die Physik zu vereinheitlichen.',
           jump_ary => array(
                  //'OM:SpaLeb:Koerperliche-und-seelische-Existenz:X' => array( headline_text => 'X', headline_text_short => 'X'),
                             
                  'OM:SpaLeb:Koerperliche-und-seelische-Existenz:OrganischesExistenzprinzip' => array( headline_text => 'Biologisches Existenzprinzip \color{*FigDescr}{<small>(organisches Existenzprinzip)</small>}', headline_text_short => 'Biologisches Existenzprinzip'),
                    'OM:SpaLeb:Koerperliche-und-seelische-Existenz:OrganischesExistenzprinzip:SpanPrinz' => array( headline_text => 'Spannungsprinzip – Stabilisierung des Körpers', headline_text_short => 'Spannungsprinzip'),
                    'OM:SpaLeb:Koerperliche-und-seelische-Existenz:OrganischesExistenzprinzip:DisharmPrinz' => array( headline_text => 'Disharmonieprinzip – Antrieb der Seele', headline_text_short => 'Disharmonieprinzip'),
                  'OM:SpaLeb:Koerperliche-und-seelische-Existenz:RitualFortentwicklung' => array( headline_text => 'Ewige Fortentwicklung und stabilisierendes Ritual', headline_text_short => 'Fortentwicklung und Ritual'),
                    'OM:SpaLeb:Koerperliche-und-seelische-Existenz:RitualFortentwicklung:DjetNehehDual' => array( headline_text => 'Der Djet-Neheh-Dualismus', headline_text_short => 'Der Djet-Neheh-Dualismus'),
                    'OM:SpaLeb:Koerperliche-und-seelische-Existenz:RitualFortentwicklung:DjetNehehPhys' => array( headline_text => 'Djet und Neheh in der Physik', headline_text_short => 'Djet und Neheh in der Physik'),
                  'OM:SpaLeb:Koerperliche-und-seelische-Existenz:Spannungsbiologie' => array( headline_text => 'Spannungsbiologie', headline_text_short => 'Spannungsbiologie'),
                    'OM:SpaLeb:Koerperliche-und-seelische-Existenz:Spannungsbiologie:Quantenbiologie' => array( headline_text => 'Quantenbiologie', headline_text_short => 'Quantenbiologie'),
                    'OM:SpaLeb:Koerperliche-und-seelische-Existenz:Spannungsbiologie:KIundRobotik' => array( headline_text => 'Künstliche Intelligenz und Robotik', headline_text_short => 'Künstliche Intelligenz und Robotik'),
                  'OM:SpaLeb:Koerperliche-und-seelische-Existenz:ErkenneDichSelbst' => array( headline_text => 'Erkenne dich selbst', headline_text_short => 'Erkenne dich selbst'),
                  'OM:SpaLeb:Koerperliche-und-seelische-Existenz:SeeleIstVerhalten' => array( headline_text => 'Seele ist Antrieb und resultierendes Verhalten', headline_text_short => 'Seele ist Antrieb'),
                  'OM:SpaLeb:Koerperliche-und-seelische-Existenz:KoerperSpaPsycheSpiegelbilder' => array( headline_text => 'Körperspannung und Psyche sind Spiegelbilder', headline_text_short => 'Körperspannung und Psyche'),
                  'OM:SpaLeb:Koerperliche-und-seelische-Existenz:Urvertrauen' => array( headline_text => 'Urvertrauen', headline_text_short => 'Urvertrauen'),
                  'OM:SpaLeb:Koerperliche-und-seelische-Existenz:DauerhafteUndGesundeExistenz' => array( headline_text => 'Dauerhafte, gesunde Existenz und Gesellschaft', headline_text_short => 'Dauerhafte, gesunde Existenz und Gesellschaft'),
                ),
         ),
  'OM:SpaLeb:Koerperspannung' =>
    array( url_abs => 'https://nsosp.org/de/Spannungsspiel-des-Lebens/Koerperspannung_de.php',
           url_rel => $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/Koerperspannung_de.php',
           titel => 'Körperspannung - Spannungsspiel des Lebens - Deutsch',
           description => 'Körperspannung, Körper, Seele und Psychosomatik, im Licht des Prinzips des Lebens.',
           keywords => '',
           text_titel_h1 => 'Körperspannung',
           text_titel_short => 'Körperspannung',
           //text_undertitel_h2 => 'Wie Brüche und neue Balancen mit Körperspannung und Verspannungen sowie mit Psyche, Stimmung, Emotionalität und Geist in Wechselwirkung stehen',
           text_undertitel_h2 => 'Körper, Seele und Psychosomatik',
           //text_titel_discr_h3 => 'X',
           jump_ary => array(
                  'OM:SpaLeb:Koerperspannung:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                  'OM:SpaLeb:Koerperspannung:Fortentwicklung-und-Stabilisierung' => array( headline_text => 'Spannungsfeld Fortentwicklung und Stabilisierung', headline_text_short => 'Spannungsfeld Fortentwicklung und Stabilisierung'),
                  'OM:SpaLeb:Koerperspannung:Muskeln-Faszien-und-Knochen' => array( headline_text => 'Muskeln, Faszien und Knochen', headline_text_short => 'Muskeln, Faszien und Knochen'),
                  'OM:SpaLeb:Koerperspannung:DasAnatomieMenschchen' => array( headline_text => 'Das Anatomie-Menschchen', headline_text_short => 'Das Anatomie-Menschchen'),
                  'OM:SpaLeb:Koerperspannung:Gegenfaszien' => array( headline_text => 'Gegenmuskulatur  \color{*TitleAdd}{<small>(Gegenfaszien)</small>}', headline_text_short => 'Gegenmuskulatur'),
                  'OM:SpaLeb:Koerperspannung:Atemspannung-und-Oberkoerperbalance' => array( headline_text => 'Atemspannung und Oberkörperbalance', headline_text_short => 'Atemspannung und Oberkörperbalance'),
                    'OM:SpaLeb:Koerperspannung:Atemspannung-und-Oberkoerperbalance:Fig-AnatomieRingfoermigeBauchmuskulatur' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:SpaLeb:Koerperspannung:Atemspannung-und-Oberkoerperbalance:Fig-AnatomieZwerchfellKombi' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                  'OM:SpaLeb:Koerperspannung:Bewegung' => array( headline_text => 'Bewegung', headline_text_short => 'Bewegung'),
                  //'OM:SpaLeb:Koerperspannung:Aengste-und-Selbstschutz' => array( headline_text => 'Ängste und Selbstschutz', headline_text_short => 'Ängste und Selbstschutz'),
                  'OM:SpaLeb:Koerperspannung:Aengste-und-Selbstschutz' => array( headline_text => 'Psychosomatische Urreflexe auf Stress', headline_text_short => 'Psychosomatische Urreflexe auf Stress'),
                  'OM:SpaLeb:Koerperspannung:Schonhaltung' => array( headline_text => 'Körperliche Schonhaltung', headline_text_short => 'Körperliche Schonhaltung'),
                  'OM:SpaLeb:Koerperspannung:Verspannungen' => array( headline_text => 'Verspannungen', headline_text_short => 'Verspannungen'),
                  'OM:SpaLeb:Koerperspannung:Widerstand' => array( headline_text => 'Widerstand', headline_text_short => 'Widerstand'),
                  'OM:SpaLeb:Koerperspannung:AktivesSchlafen' => array( headline_text => 'Aktives Schlafen', headline_text_short => 'Aktives Schlafen'),
                  'OM:SpaLeb:Koerperspannung:SpannungsfeldEmotionVerstand' => array( headline_text => 'Spannungsfeld Emotion und Verstand', headline_text_short => 'Spannungsfeld Emotion und Verstand'),
                  'OM:SpaLeb:Koerperspannung:Gehirnhaelften' => array( headline_text => 'Linke und rechte Gehirnhälfte', headline_text_short => 'Linke und rechte Gehirnhälfte'),
                  'OM:SpaLeb:Koerperspannung:Gesichtsspannung' => array( headline_text => 'Gesichtsspannung', headline_text_short => 'Gesichtsspannung'),
                  'OM:SpaLeb:Koerperspannung:Sexualitaet' => array( headline_text => 'Sexualität', headline_text_short => 'Sexualität'),
                  'OM:SpaLeb:Koerperspannung:Praevention-und-Hilfe' => array( headline_text => 'Prävention und Hilfe', headline_text_short => 'Prävention und Hilfe'),
                ),
         ),
  'OM:SpaLeb:KIundRobotik' =>
    array( url_abs => 'https://nsosp.org/de/Spannungsspiel-des-Lebens/Kuenstliche-Inteligenz-Robotik_de.php',
           url_rel => $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/Kuenstliche-Inteligenz-Robotik_de.php',
           titel => 'Künstliche Intelligenz und Robotik - Spannungsspiel des Lebens - Deutsch',
           description => 'Menschenähnliche Künstliche Intelligenz und Robotik sind nur über einen zentralen Regelprozess des (körperlichen) Lernens möglich. Die Nachbildung des Achtsamkeitsprozesses des Lebens.',
           keywords => '',
           text_titel_h1 => 'Künstliche Intelligenz und Robotik',
           text_titel_short => 'Künstliche Intelligenz und Robotik',
           text_undertitel_h2 => 'Die Nachbildung des Achtsamkeitsprozesses des Lebens',
           text_titel_discr_h3 => 'Menschenähnliche Künstliche Intelligenz und Robotik sind nur über einen zentralen Regelprozess des (körperlichen) Lernens möglich',
           jump_ary => array(
                  'OM:SpaLeb:KIundRobotik:X' => array( headline_text => 'X', headline_text_short => 'X'),
                ),
         ),
   'OM:SpaLeb:Literatur' =>
    array( url_abs => 'https://nsosp.org/de/Spannungsspiel-des-Lebens/Literatur_de.php',
           url_rel => $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/Literatur_de.php',
           titel => 'Literatur - Spannungsspiel des Lebens - Deutsch',
           description => 'Literatur zum ›Spannungsspiel des Lebens‹.',
           keywords => '',
           text_titel_h1 => 'Literatur',
           text_titel_short => 'Literatur',
           text_undertitel_h2 => 'und Informationen',
           text_titel_discr_h3 => '',
           jump_ary => array(
                ),
         ),
  'OM:SpaLeb:Meditation-Selbstakupressur' =>
    array( url_abs => 'https://nsosp.org/de/Spannungsspiel-des-Lebens/Meditation-Selbstakupressur_de.php',
           url_rel => $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/Meditation-Selbstakupressur_de.php',
           titel => 'Meditation mit Selbstakupressur - Spannungsspiel des Lebens - Deutsch',
           description => 'Achtsamkeitsmeditation und der magische Selbstschutz – Durch sanfte Akupressur versteckte psychosomatische Schmerzen aufspüren und in achtsamer Meditation einen Prozess der Veränderung und Verarbeitung anstoßen.',
           keywords => '',
           text_titel_h1 => 'Meditation mit Selbstakupressur',
           text_titel_short => 'Meditation mit Selbstakupressur',
           text_undertitel_h2 => 'Achtsamkeitsmeditation und der magische Selbstschutz',
           text_titel_discr_h3 => 'Durch sanfte Akupressur versteckte psychosomatische Schmerzen aufspüren und in achtsamer Meditation einen Prozess der Veränderung und Verarbeitung anstoßen',
           jump_ary => array(
                  'OM:SpaLeb:Meditation-Selbstakupressur:Achtsamkeitsprozess' => array( headline_text => 'Achtsamkeitsprozess und bessere Selbstwahrnehmung', headline_text_short => 'Achtsamkeitsprozess und Selbstwahrnehmung'),
                ),
         ),
  'OM:SpaLeb:Meetup-Yoga-Meets-Wissenschaft' =>
    array( url_abs => 'https://nsosp.org/de/Spannungsspiel-des-Lebens/Meetup-Yoga-Alternativmedizin-meets-Wissenschaft-Medizin-Physik.php',
           url_rel => $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/Meetup-Yoga-Alternativmedizin-meets-Wissenschaft-Medizin-Physik.php',
           titel => 'Meetup: Yoga, Alternativmedizin meets Wissenschaft, Medizin, Physik - Spannungsspiel des Lebens - Deutsch',
           description => 'Medizin, Psychologie, alternative Medizin (Heilpraktik) und Yoga können mit Hilfe des Modells des Achtsamkeitsprozesses im Zusammenhang verstanden werden. Unser Achtsamkeitsprozess, als zentraler Regelprozess des Lebens, ist die Grundlage unseres Gedeihens und unserer Heilung.',
           keywords => '',
           text_titel_h1 => 'Meetup: Yoga, Alternativmedizin meets Wissenschaft, Medizin, Physik',
           text_titel_short => 'Meetup: Yoga, Alternativmedizin meets Wissenschaft, Medizin, Physik',
           text_undertitel_h2 => 'Medizin, Psychologie, alternative Medizin (Heilpraktik) und Yoga können mit Hilfe des Modells des Achtsamkeitsprozesses im Zusammenhang verstanden werden',
           //text_titel_discr_h3 => 'Unser Achtsamkeitsprozess, als zentraler Regelprozess des Lebens, ist die Grundlage unseres Gedeihens und unserer Heilung',
           jump_ary => array(
                  // 'OM:SpaLeb:Meetup-Yoga-Meets-Wissenschaft:X' => array( headline_text => 'X', headline_text_short => 'X'),
                ),
         ),
  'OM:SpaLeb:Philosophie' =>
    array( url_abs => 'https://nsosp.org/de/Spannungsspiel-des-Lebens/Philosophie.php',
           url_rel => $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/Philosophie.php',
           titel => 'Philosophie - Spannungsspiel des Lebens - Deutsch',
           description => 'Die Wichtigkeit des Philosophierens für unsere Persönlichkeitsentwicklung, unser Wohlbefinden und unsere Gesundheit neu verstehen. — Philosophieren trägt nicht nur analytische, sondern auch starke psychotherapeutische und körpertherapeutische Anteile in sich.',
           keywords => '',
           text_titel_h1 => 'Philosophie',
           text_titel_short => 'Philosophie',
           text_undertitel_h2 => 'Die Wichtigkeit des Philosophierens für unsere Persönlichkeitsentwicklung, unser Wohlbefinden und unsere Gesundheit neu verstehen',
           text_titel_discr_h3 => 'Philosophieren trägt nicht nur analytische, sondern auch starke psychotherapeutische und körpertherapeutische Anteile in sich',
           jump_ary => array(
                  'OM:SpaLeb:Philosophie:SinnBedeuExistenz' => array( headline_text => 'Sinnstiftung bedeutet Existenzstiftung', headline_text_short => 'Sinnstiftung bedeutet Existenzstiftung'),
                ),
         ),
  'OM:SpaLeb:Psyche-und-Stimmung' =>
    array( url_abs => 'https://nsosp.org/de/Spannungsspiel-des-Lebens/Psyche-und-Stimmung_de.php',
           url_rel => $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/Psyche-und-Stimmung_de.php',
           titel => 'Psyche, Stimmung, Emotionalität und Geist - Spannungsspiel des Lebens - Deutsch',
           //description => 'Psyche, Stimmung, Emotionalität und Geist im Licht des Prinzips des Lebens.',
           description => 'Unsere Psyche: Der Achtsamkeitsprozess als zentraler Prozess unseres Lebens und Überlebens. Lebenslang leben lernen, uns selber kennenlernen und erforschen.',
           keywords => '',
           text_titel_h1 => 'Psyche, Stimmung, Emotionalität und Geist',
           text_titel_short => 'Psyche, Stimmung, Emotionalität und Geist',
           //text_undertitel_h2 => 'Wie Brüche und neue Balancen mit Psyche, Stimmung, Emotionalität sowie Geist und auch mit dem Körper in Wechselwirkung stehen',
           text_undertitel_h2 => 'Der Achtsamkeitsprozess als zentraler Prozess unseres Lebens und Überlebens',
           text_titel_discr_h3 => 'Lebenslang leben lernen, uns selber kennenlernen und erforschen',
           jump_ary => array(
                  'OM:SpaLeb:Psyche-und-Stimmung:Achtsamkeitsprozess' => array( headline_text => 'Achtsamkeitsprozess', headline_text_short => 'Achtsamkeitsprozess'),
                  'OM:SpaLeb:Psyche-und-Stimmung:Geburt' => array( headline_text => 'Geburt', headline_text_short => 'Geburt'),
                  'OM:SpaLeb:Psyche-und-Stimmung:Pubertaet' => array( headline_text => 'Pubertät', headline_text_short => 'Pubertät'),
                  'OM:SpaLeb:Psyche-und-Stimmung:Individualitaet-und-Gesellschaft' => array( headline_text => 'Individualität, Familie und Gesellschaft', headline_text_short => 'Individualität, Familie und Gesellschaft'),
                  'OM:SpaLeb:Psyche-und-Stimmung:BewusstseinWahrnehmung' => array( headline_text => 'Bewusstsein und Wahrnehmung', headline_text_short => 'Bewusstsein und Wahrnehmung'),
                  'OM:SpaLeb:Psyche-und-Stimmung:Selbstmitgefuehl' => array( headline_text => 'Traumata, Selbstschutz und Selbstmitgefühl', headline_text_short => 'Traumata, Selbstschutz und Selbstmitgefühl'),
                  'OM:SpaLeb:Psyche-und-Stimmung:Verspannungen-Kreisgedanken' => array( headline_text => 'Verspannungen und Kreisgedanken', headline_text_short => 'Verspannungen und Kreisgedanken'),
                  'OM:SpaLeb:Psyche-und-Stimmung:Widerstand-und-Umlenkung' => array( headline_text => 'Widerstand und Umlenkung', headline_text_short => 'Widerstand und Umlenkung'),
                  'OM:SpaLeb:Psyche-und-Stimmung:Staerke' => array( headline_text => 'Stärke und Resilienz', headline_text_short => 'Stärke und Resilienz'),
                  'OM:SpaLeb:Psyche-und-Stimmung:Schonhaltung' => array( headline_text => 'Psychische Schonhaltung', headline_text_short => 'Psychische Schonhaltung'),
                  'OM:SpaLeb:Psyche-und-Stimmung:In-Fesseln-tanzen' => array( headline_text => 'In Fesseln tanzen'/* (!!! Vorsicht, denn es gibt das Buch: „In Ketten Tanzen“ !!!) */, headline_text_short => 'In Fesseln tanzen'),
                  'OM:SpaLeb:Psyche-und-Stimmung:Schmerz' => array( headline_text => 'Schmerz und Angst', headline_text_short => 'Schmerz und Angst'),
                  'OM:SpaLeb:Psyche-und-Stimmung:HektikFleckma' => array( headline_text => 'Hektik oder Fleckma', headline_text_short => 'Hektik oder Fleckma'),
                  'OM:SpaLeb:Psyche-und-Stimmung:Stimmung' => array( headline_text => 'Stimmung und Empfänglichkeit', headline_text_short => 'Stimmung und Empfänglichkeit'),
                             
                  'OM:SpaLeb:Psyche-und-Stimmung:Vertrauen' => array( headline_text => 'Vertrauen', headline_text_short => 'Vertrauen'),
                    'OM:SpaLeb:Psyche-und-Stimmung:Vertrauen:LogBruch' => array( headline_text => 'Logische Brüche – unlogische Festlegungen', headline_text_short => 'Logische Brüche'),
                             
                  'OM:SpaLeb:Psyche-und-Stimmung:Motivation' => array( headline_text => 'Motivation', headline_text_short => 'Motivation'),
                  'OM:SpaLeb:Psyche-und-Stimmung:Zwaenge' => array( headline_text => 'Zwänge', headline_text_short => 'Zwänge'),
                  'OM:SpaLeb:Psyche-und-Stimmung:Abwechslung' => array( headline_text => 'Abwechslung', headline_text_short => 'Abwechslung'),
                  'OM:SpaLeb:Psyche-und-Stimmung:Musse' => array( headline_text => 'Muße', headline_text_short => 'Muße'),
                  'OM:SpaLeb:Psyche-und-Stimmung:Wahrheit' => array( headline_text => 'Wahrheit', headline_text_short => 'Wahrheit'),
                  'OM:SpaLeb:Psyche-und-Stimmung:Ambiguitaetstoleranz' => array( headline_text => 'Ambiguitätstoleranz', headline_text_short => 'Ambiguitätstoleranz'),
                  'OM:SpaLeb:Psyche-und-Stimmung:Entscheidungen' => array( headline_text => 'Die Kunst der Entscheidung', headline_text_short => 'Entscheidungen'),
                  'OM:SpaLeb:Psyche-und-Stimmung:GeschenkVerlust' => array( headline_text => 'Geschenk und Verlust', headline_text_short => 'Geschenk und Verlust'),
                  'OM:SpaLeb:Psyche-und-Stimmung:Denken-und-Fuehlen' => array( headline_text => 'Denken und Fühlen', headline_text_short => 'Denken und Fühlen'),
                  'OM:SpaLeb:Psyche-und-Stimmung:Notizen' => array( headline_text => 'Notizen', headline_text_short => 'Notizen'),
                ),
         ),
  'OM:SpaLeb:Psychosomatik-Entscheidungen' =>
    array( url_abs => 'https://nsosp.org/de/Spannungsspiel-des-Lebens/Psychosomatik-unser-kluger-Umgang-mit-Entscheidungen.php',
           url_rel => $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/Psychosomatik-unser-kluger-Umgang-mit-Entscheidungen.php',
           titel => 'Psychosomatik — unser kluger Umgang mit Entscheidungen - Spannungsspiel des Lebens - Deutsch',
           description => 'Das Spiel mit der Tolleranz von Ambiguitäten und deren Auflösungen. Vorschnelle Entscheidungen führen zur Hektik. Unaufgelöste Widersprüche in unseren Gefühlen und Handlungen erzeugen psychische und körperliche Blockaden – Verspannungen –, oder führen dazu, dass wir letargisch werden.',
           keywords => '',
           text_titel_h1 => 'Psychosomatik – unser kluger Umgang mit Entscheidungen',
           text_titel_short => 'Psychosomatik – unser kluger Umgang mit Entscheidungen',
           text_undertitel_h2 => 'Das Spiel mit der Tolleranz von Ambiguitäten und deren Auflösungen',
           text_titel_discr_h3 => 'Vorschnelle Entscheidungen führen zur Hektik. Unaufgelöste Widersprüche in unseren Gefühlen und Handlungen erzeugen psychische und körperliche Blockaden – Verspannungen –, oder führen dazu, dass wir letargisch werden',
           jump_ary => array(
                  'OM:SpaLeb:Psychosomatik-Entscheidungen:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                    // 'OM:SpaLeb:Psychosomatik-Entscheidungen:Vortext:X' => array( headline_text => 'X', headline_text_short => 'X'),
                             
                  // 'OM:SpaLeb:Psychosomatik-Entscheidungen:X' => array( headline_text => 'X', headline_text_short => 'X'),
                ),
         ),
  'OM:SpaLeb:Psychosomatik-Stress' =>
    array( url_abs => 'https://nsosp.org/de/Spannungsspiel-des-Lebens/Psychosomatische-Verspannungen-durch-Stress_de.php',
           url_rel => $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/Psychosomatische-Verspannungen-durch-Stress_de.php',
           titel => 'Psychosomatische Verspannungen durch Stress - Spannungsspiel des Lebens - Deutsch',
           description => 'Auswirkungen von Stress auf den Körper durch psychosomatische Urreflexe. Chronischer Stress durch Sorgen und Ängste triggert über ursprüngliche Selbstschutzreflexe Muskeln und Faszien, die so chronisch und entzündlich Verspannen können, und kann Körperfunktionen unterdrücken.',
           keywords => '',
           text_titel_h1 => 'Psychosomatische Verspannungen durch Stress',
           text_titel_short => 'Psychosomatische Verspannungen durch Stress',
           text_undertitel_h2 => 'Auswirkungen von Stress auf den Körper durch psychosomatische Urreflexe',
           text_titel_discr_h3 => 'Chronischer Stress durch Sorgen und Ängste triggert über ursprüngliche Selbstschutzreflexe Muskeln und Faszien, die so chronisch und entzündlich Verspannen können, und kann Körperfunktionen unterdrücken',
           jump_ary => array(
                  'OM:SpaLeb:Psychosomatik-Stress:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                  'OM:SpaLeb:Psychosomatik-Stress:Erkenntnisweg' => array( headline_text => 'Erkenntnisweg', headline_text_short => 'Erkenntnisweg'),
                             
                  'OM:SpaLeb:Psychosomatik-Stress:EinatemreflexAtemunterdrueckung' => array( headline_text => 'Einatemreflex und Atemunterdrückung', headline_text_short => 'Einatemreflex und Atemunterdrückung'),
                    'OM:SpaLeb:Psychosomatik-Stress:EinatemreflexAtemunterdrueckung:Fig-AnatomieRingfoermigeBauchmuskulatur' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:SpaLeb:Psychosomatik-Stress:EinatemreflexAtemunterdrueckung:Fig-AnatomieZwerchfellAlleine' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:SpaLeb:Psychosomatik-Stress:EinatemreflexAtemunterdrueckung:Fig-AnatomieZwerchfellKombi' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:SpaLeb:Psychosomatik-Stress:EinatemreflexAtemunterdrueckung:Fig-AnatomieGeradeBauchmuskulatur' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:SpaLeb:Psychosomatik-Stress:EinatemreflexAtemunterdrueckung:Fig-AnatomieAeussereSeitlicheBauchmuskulatur' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:SpaLeb:Psychosomatik-Stress:EinatemreflexAtemunterdrueckung:Fig-AnatomieSeitlicheRueckemuskulatur' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:SpaLeb:Psychosomatik-Stress:EinatemreflexAtemunterdrueckung:Fig-AnatomieLangeBrustkorbmuskulatur' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                             
                  'OM:SpaLeb:Psychosomatik-Stress:SchulterBeugeReflex' => array( headline_text => 'Schulterhochzieh- und Oberkörperbeugereflex', headline_text_short => 'Schulterhochzieh- und Oberkörperbeugereflex'),
                  'OM:SpaLeb:Psychosomatik-Stress:BoesesGesichtBeissreflex' => array( headline_text => 'Böses-Gesicht- und Beißreflex', headline_text_short => 'Böses-Gesicht- und Beißreflex'),
                  'OM:SpaLeb:Psychosomatik-Stress:FluchtAngriffsreflex' => array( headline_text => 'Flucht- und Angriffsreflex', headline_text_short => 'Flucht- und Angriffsreflex'),
                  'OM:SpaLeb:Psychosomatik-Stress:AnusGesaessreflex' => array( headline_text => 'Anus-Gesäß-Reflex', headline_text_short => 'Anus-Gesäß-Reflex'),
                  'OM:SpaLeb:Psychosomatik-Stress:NervenGehirn' => array( headline_text => 'Nerven und Gehirn', headline_text_short => 'Nerven und Gehirn'),
                  'OM:SpaLeb:Psychosomatik-Stress:Problemloesungsansaetze' => array( headline_text => 'Problemlösungsansätze', headline_text_short => 'Problemlösungsansätze'),
                ),
         ),
  'OM:SpaLeb:Rueckenschmerzen-Atmung-Zwerchfell' =>
    array( url_abs => 'https://nsosp.org/de/Spannungsspiel-des-Lebens/Rueckenschmerzen-Bandscheibenvorfall-Atmung-Zwerchfell_de.php',
           url_rel => $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/Rueckenschmerzen-Bandscheibenvorfall-Atmung-Zwerchfell_de.php',
           titel => 'Rückenschmerzen, Bandscheibenvorfall, Atmung und Zwerchfell - Spannungsspiel des Lebens - Deutsch',
           description => 'Die bisher unbekannte Rolle des Zwerchfells. Die Störung der Atemspannung kann massive gesundheitliche Probleme mit sich bringen.',
           keywords => '',
           text_titel_h1 => 'Rückenschmerzen, Bandscheibenvorfall, Atmung und Zwerchfell',
           text_titel_short => 'Rückenschmerzen und Bandscheibenvorfall',
           text_undertitel_h2 => 'Die bisher unbekannte Rolle des Zwerchfells',
           text_titel_discr_h3 => 'Die Störung der Atemspannung kann massive gesundheitliche Probleme mit sich bringen',
           jump_ary => array(
                  'OM:SpaLeb:Rueckenschmerzen-Atmung-Zwerchfell:ZwerchfellBandscheiben' => array( headline_text => 'Zwerchfell und Bauch-Ringspannung entlasten die Bandscheiben', headline_text_short => 'Zwerchfell und Bauch-Ringspannung entlasten die Bandscheiben'),
                  'OM:SpaLeb:Rueckenschmerzen-Atmung-Zwerchfell:ZwerchfellverspannungBauch-Zwerchfell-Schonhaltung' => array( headline_text => 'Zwerchfellverspannung führt zur Bauch-Zwerchfell-Schonhaltung', headline_text_short => 'Zwerchfellverspannung führt zur Bauch-Zwerchfell-Schonhaltung'),
                  'OM:SpaLeb:Rueckenschmerzen-Atmung-Zwerchfell:Bauch-Zwerchfell-SchonhaltungRueckenprobleme' => array( headline_text => 'Bauch-Zwerchfell-Schonhaltung führt zu Rückenschmerzen und Bandscheibenvorfall', headline_text_short => 'Bauch-Zwerchfell-Schonhaltung führt zu Rückenschmerzen und Bandscheibenvorfall'),
                ),
         ),
  'OM:SpaLeb:Schlaf-und-Aktivsein' =>
    array( url_abs => 'https://nsosp.org/de/Spannungsspiel-des-Lebens/Schlaf-und-Aktivsein-Unterbewustsein-und-Bewusstsein.php',
           url_rel => $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/Schlaf-und-Aktivsein-Unterbewustsein-und-Bewusstsein.php',
           titel => 'Schlaf und Aktivsein, Unterbewusstsein und Bewusstsein - Spannungsspiel des Lebens - Deutsch',
           description => 'Unser Schlaf entspringt dem Gefühlspol unseres Achtsamkeitsprozesses, unser Aktivsein unserem Handlungspol. Ebenso ist unser Unterbewusstsein mit unserem Schlaf und Gefühl verbunden, wie unser Bewusstsein mit unserem Aktivsein und unseren Handlungen.',
           keywords => '',
           text_titel_h1 => 'Schlaf und Aktivsein, Unterbewusstsein und Bewusstsein',
           text_titel_short => 'Schlaf und Aktivsein, Unterbewusstsein und Bewusstsein',
           text_undertitel_h2 => 'Unser Schlaf entspringt dem Gefühlspol unseres Achtsamkeitsprozesses, unser Aktivsein unserem Handlungspol',
           text_titel_discr_h3 => 'Ebenso ist unser Unterbewusstsein mit unserem Schlaf und Gefühl verbunden, wie unser Bewusstsein mit unserem Aktivsein und unseren Handlungen verbunden ist',
           jump_ary => array(
                  // 'OM:SpaLeb:Schlaf-und-Aktivsein:X' => array( headline_text => 'X', headline_text_short => 'X'),
                ),
         ),
  'OM:SpaLeb:Vor-Physik-Achtsamkeit-und-Yoga' =>
    array( url_abs => 'https://nsosp.org/de/Spannungsspiel-des-Lebens/Vortrag-Physik-Achtsamkeit-und-Yoga_de.php',
           url_rel => $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/Vortrag-Physik-Achtsamkeit-und-Yoga_de.php',
           titel => 'Vortrag: Physik, Achtsamkeit und Yoga - Spannungsspiel des Lebens - Deutsch',
           description => 'Was hat Physik mit Leben und Yoga zu tun? Und welche Rolle spielt dabei der Achtsamkeitsprozess?',
           keywords => '',
           text_titel_h1 => 'Vortrag: Physik, Achtsamkeit und Yoga',
           text_titel_short => 'Vortrag: Physik, Achtsamkeit und Yoga',
           text_undertitel_h2 => 'Was hat Physik mit Leben und Yoga zu tun?',
           text_titel_discr_h3 => 'Und welche Rolle spielt dabei der Achtsamkeitsprozess?',
           jump_ary => array(
                    'OM:SpaLeb:Vor-Physik-Achtsamkeit-und-Yoga:Unterprozesse' => array( headline_text => 'Unterprozesse des Achtsamkeitsprozesses', headline_text_short => 'Unterprozesse des Achtsamkeitsprozesses'),
                    'OM:SpaLeb:Vor-Physik-Achtsamkeit-und-Yoga:Achtsamkeit' => array( headline_text => 'Achtsamkeit', headline_text_short => 'Achtsamkeit'),
                    'OM:SpaLeb:Vor-Physik-Achtsamkeit-und-Yoga:MBSR' => array( headline_text => 'Achtsamkeit nach Kabat-Zinn', headline_text_short => 'Achtsamkeit nach Kabat-Zinn'),
                             
                  // 'OM:SpaLeb:Vor-Physik-Achtsamkeit-und-Yoga:X' => array( headline_text => 'X', headline_text_short => 'X'),
                ),
         ),
  'OM:SpaLeb:Vor-PerspektivW-AmbiguitaetsT-Entscheid-Demokra' =>
    array( url_abs => 'https://nsosp.org/de/Spannungsspiel-des-Lebens/Vortrag-Perspektivwechsel-Ambiguitaetstoleranz-Entscheidungen-Demokratie_de.php',
           url_rel => $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/Vortrag-Perspektivwechsel-Ambiguitaetstoleranz-Entscheidungen-Demokratie_de.php',
           titel => 'Vortrag: Perspektivwechsel, Ambiguitätstoleranz und Entscheidungen - Spannungsspiel des Lebens - Deutsch',
           description => 'Wie Standpunkte und ihre Wahrheiten meine Gefühle bestimmen können. Wann Widersprüche bleiben, wann sie aufgelöste werden sollten und was dies für unsere Entscheidungen bedeutet.',
           keywords => '',
           text_titel_h1 => 'Vortrag: Perspektivwechsel, Ambiguitätstoleranz, Entscheidungen und Demokratie',
           text_titel_short => 'Vortrag: Perspektivwechsel, Ambiguitätstoleranz, Entscheidungen und Demokratie',
           text_undertitel_h2 => 'Wie Standpunkte und ihre Wahrheiten meine Gefühle bestimmen können. Wann Widersprüche bleiben, wann sie aufgelöst werden sollten und was dies für unsere Entscheidungen und unsere Demokratie bedeutet',
           // text_titel_discr_h3 => 'X',
           jump_ary => array(
                    // 'OM:SpaLeb:Vor-PerspektivW-AmbiguitaetsT-Entscheid-Demokra:X' => array( headline_text => 'X', headline_text_short => 'X'),
                             
                  'OM:SpaLeb:Vor-PerspektivW-AmbiguitaetsT-Entscheid-Demokra:WahrnehmRealiWahrhObjekt' => array( headline_text => 'Wahrnehmung, Realität, Wahrheit und Objektivität', headline_text_short => 'Wahrnehmung, Realität, Wahrheit und Objektivität'),
                ),
         ),
  'OM:SpaLeb:Vorwort' =>
    array( url_abs => 'https://nsosp.org/de/Spannungsspiel-des-Lebens/Vorwort_de.php',
           url_rel => $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/Vorwort_de.php',
           titel => 'Vorwort - Spannungsspiel des Lebens - Deutsch',
           description => 'Sich auf den Weg zu machen zu versuchen zu verstehen, wie das Leben und wie am Ende vielleicht die Welt funktioniert, ist ein faszinierendes Abendteuer.',
           keywords => '',
           text_titel_h1 => 'Vorwort',
           text_titel_short => 'Vorwort',
           //text_undertitel_h2 => 'Ein Prinzip für Alles – A Theory of Everything (TOE)',
           text_undertitel_h2 => '',
           //text_titel_discr_h3 => 'Ein tiefes Verständnis von Raum, Zeit und Existenz ist notwendig, um die grundlegenden Probleme der heutigen Physik zu lösen; die Physik zu vereinheitlichen.',
           jump_ary => array(
                  // 'OM:FrQFT:Vorwort:X' => array( headline_text => 'X', headline_text_short => 'X'),
                ),
         ),
  'OM:SpaLeb:Was-ist-Leben' =>
    array( url_abs => 'https://nsosp.org/de/Spannungsspiel-des-Lebens/Was-ist-Leben.php',
           url_rel => $Glo_PathRel_back.'../de/Spannungsspiel-des-Lebens/Was-ist-Leben.php',
           titel => 'Was ist Leben? - Spannungsspiel des Lebens - Deutsch',
           description => 'Neue Biophysik – alles existiert durch Regelprozesse. Das Prinzip des Lebens aus einer physikalisch-psychologischen Perspektive sehen.',
           keywords => '',
           text_titel_h1 => 'Was ist Leben? (Ⅱ)',
           text_titel_short => 'Was ist Leben? (Ⅱ)',
          //text_undertitel_h2 => 'Eine funktional-existenzielle Perspektive',
           text_undertitel_h2 => 'Neue Biophysik – jedes Lebewesen ist selber ein Regelprozess',
           //text_titel_discr_h3 => 'Wie unsere Stabilität – unsere Gesundheit – organisiert wird',
           //text_titel_discr_h3 => 'Das Prinzip des Lebens tiefer verstehen',
           text_titel_discr_h3 => 'Das Prinzip des Lebens aus einer physikalisch-psychologischen Perspektive sehen',
           jump_ary => array(
                  'OM:SpaLeb:Was-ist-Leben:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                    'OM:SpaLeb:Was-ist-Leben:Vortext:Fig-Achtsamkeitsprozess' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                             
                  // 'OM:SpaLeb:Was-ist-Leben:X' => array( headline_text => 'X', headline_text_short => 'X'),
                ),
         ),

  // 'OM:SupNum:' is in separate file in theme folder and included here.

  'OM:VRT:' =>
    array_merge( $nSOSp_g_info_wolfgangHuss,
    array( url_abs => 'https://nsosp.org/de/Vereinheitlichte-Relativitaetstheorie/',
           url_rel => $Glo_PathRel_back.'../de/Vereinheitlichte-Relativitaetstheorie/',
           favicons_url_rel_opt => $Glo_PathRel_back.'../de/Quanten-Fluss-Theorie/favicon/',
           //header_pict_name => 'Fractal-Quantum-Flow-Theory_En.jpg',
           //header_pict_alt => 'Fractal Quantum Flow Theory, Ideas of new Science',
           name_short => 'VRT',
           font_ary => array(
                              '<link href="'.$Glo_PathRel_back.'../share/fonts/open-sans/open-sans.css" rel="stylesheet">',
                              '<link href="'.$Glo_PathRel_back.'../share/fonts/open-sans-condensed/open-sans-condensed.css" rel="stylesheet">',
                            ),
           header_bgcolor => '#FFFFFF',
           header_pict_name => 'VRT/VRT_header_v01_3.jpg',
           header_pict_width => '930px',
           header_pict_height => '177px',
           header_pict_bgcolor => '#FFFFFF',
           header_pict_alt => 'Vereinheitlichte Relativitätstheorie, in der Quanten-Fluss-Theorie',
           header_links_marginLeft => '383px',
           copy_right => 'Vereinheitlichte Relativitätstheorie (VRT) \\\\'."\n".
                          '© 1990–2026 by \\\\'."\n".
                          'Wolfgang Huß und \\\\'."\n".
                          'Media Line Digital e.K. \\\\'."\n".
                          'is licensed under \\\\'."\n".
                          '\jump{OM:nSOSp:Impressum:CopyrightLizenz:Inhalt}{CC BY-ND 4.0}',
           litera_url_rel => $Glo_PathRel_back.'../de/Vereinheitlichte-Relativitaetstheorie/Literatur_de.php',
           litera_bibtex_url_rel => $Glo_PathRel_back.'../share/bibtex/quantum-flow-theory_bibliographie_v8_002.bib',
         )),
   'OM:VRT:Home' =>
    array( url_abs => 'https://nsosp.org/de/Vereinheitlichte-Relativitaetstheorie/index.php',
           url_rel => $Glo_PathRel_back.'../de/Vereinheitlichte-Relativitaetstheorie/index.php',
           titel => 'Vereinheitlichte Relativitätstheorie (VRT) - Deutsch',
           description => 'Die strukturelle Vereinheitlichung der Speziellen und Allgemeinen Relativitätstheorie mit der Lorentzschen Äthertheorie. Ein Schritt zu Vereinheitlichung der Physik im Rahmen der Quanten-Fluss-Theorie. — Eine Vereinfachung Einsteins bei der Formulierung der Relativitätstheorie steht der Quantengravitation und der Vereinheitlichung der Physik im Weg.',
           keywords => '',
           text_titel_h1 => 'Vereinheitlichte Relativitätstheorie \color{*TitleAdd}{\small{(VRT)}}',
           text_titel_short => 'Vereinheitlichte Relativitätstheorie',
           //text_undertitel_h2 => 'Vereinheitlichung der Speziellen und Allgemeinen Relativitätstheorie mit der Lorentzschen Äthertheorie im Rahmen der Quanten-Fluss-Theorie',
           text_undertitel_h2 => 'Die strukturelle Vereinheitlichung der Speziellen und Allgemeinen Relativitätstheorie mit der Lorentzschen Äthertheorie. Ein Schritt zu Vereinheitlichung der Physik im Rahmen der Quanten-Fluss-Theorie',
           text_titel_discr_h3 => 'Eine Vereinfachung Einsteins bei der Formulierung der Relativitätstheorie steht der Quantengravitation und der Vereinheitlichung der Physik im Weg',
           jump_ary => array(
                  'OM:VRT:Home:Inhalt' => array( headline_text => 'Inhalt', headline_text_short => 'Inhalt'),
                  'OM:VRT:Home:Lexikon' => array( headline_text => 'Lexikon', headline_text_short => 'Lexikon'),
                ),
         ),
   'OM:VRT:Einleitung' =>
    array( url_abs => 'https://nsosp.org/de/Vereinheitlichte-Relativitaetstheorie/Einleitung_und_Hypothesen_zur_Quantengravitation_de.php',
           url_rel => $Glo_PathRel_back.'../de/Vereinheitlichte-Relativitaetstheorie/Einleitung_und_Hypothesen_zur_Quantengravitation_de.php',
           titel => 'Einleitung und Hypothesen zur Quantengravitation - Vereinheitlichte Relativitätstheorie (VRT) - Deutsch',
           description => 'Die Vereinheitlichung der Speziellen und Allgemeinen Relativitätstheorie mit der Lorentzschen Äthertheorie. Ein Schritt zu Vereinheitlichung der Physik im Rahmen der Quanten-Fluss-Theorie. – Die Quantengravitation ergibt sich aus einer Mediumtheorie der Gravitation.',
           keywords => '',
           text_titel_h1 => 'Einleitung und Hypothesen zur Quantengravitation',
           text_titel_short => 'Einleitung und Hypothesen zur Quantengravitation',
           text_undertitel_h2 => 'Vereinheitlichung der Speziellen und Allgemeinen Relativitätstheorie mit der Lorentzschen Äthertheorie. Ein Schritt zu Vereinheitlichung der Physik im Rahmen der Quanten-Fluss-Theorie',
           text_titel_discr_h3 => 'Die Quantengravitation ergibt sich aus einer Mediumtheorie der Gravitation',
           jump_ary => array(
                  'OM:VRT:Einleitung:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                    'OM:VRT:Einleitung:Equ-GraLGEinstein' => array( headline_text => 'QGra.LV.37'),
                    'OM:VRT:Einleitung:Equ-GraLKEinstein' => array( headline_text => 'Gra.LK.1'),
                    'OM:VRT:Einleitung:OM:VRT:Einleitung:Djet-Neheh-Dualismus' => array( headline_text => 'Der Djet-Neheh-Dualismus, das grundlegende Ordnungsprinzip \\\\ \color{*TitleAdd}{– Das Verhältnis und die Balance der Erhaltung sowie der Entstehung und der Zerstörung von Systemen aus Bestandteilen}', headline_text_short => 'Der Djet-Neheh-Dualismus, das grundlegende Ordnungsprinzip'),
                             
                  // 'OM:VRT:Einleitung:X' => array( headline_text => 'Philosophie der Lichtuhr', headline_text_short => 'Philosophie der Lichtuhr'),
                ),
         ),
   'OM:VRT:Laengenkontraktion-Bewegung' =>
    array( url_abs => 'https://nsosp.org/de/Vereinheitlichte-Relativitaetstheorie/Laengenkontraktion-Materie-Bewegung_de.php',
           url_rel => $Glo_PathRel_back.'../de/Vereinheitlichte-Relativitaetstheorie/Laengenkontraktion-Materie-Bewegung_de.php',
           titel => 'Längenkontraktion der Materie bei Bewegung  - Vereinheitlichte Relativitätstheorie (VRT) - Deutsch',
           description => 'Längenkontraktion der Materie bei Bewegung durch Kontraktion der Wechselwirkungsfelder in Bewegungsrichtung.',
           keywords => '',
           text_titel_h1 => 'Längenkontraktion der Materie bei Bewegung',
           text_titel_short => 'Längenkontraktion der Materie bei Bewegung',
           text_undertitel_h2 => 'Veränderung der Wechselwirkungsfelder eines Materie-Elementarteilchens durch seine Bewegung im Licht-Materie-Medium',
           //text_titel_discr_h3 => 'Vereinheitlichte Physik auf Basis eines selbstorganisierten, fraktalen Systems von lichtähnlichen, zu Strings verbundenen Wirkungsquanten.',
           jump_ary => array(
                  // 'OM:VRT:Laengenkontraktion-Bewegung:X' => array( headline_text => 'X', headline_text_short => 'X'),
                ),
         ),
   'OM:VRT:Literatur' =>
    array( url_abs => 'https://nsosp.org/de/Vereinheitlichte-Relativitaetstheorie/Literatur_de.php',
           url_rel => $Glo_PathRel_back.'../de/Vereinheitlichte-Relativitaetstheorie/Literatur_de.php',
           titel => 'Literatur - Vereinheitlichte Relativitätstheorie (VRT) - Deutsch',
           description => 'Literatur zur Vereinheitlichten Relativitätstheorie.',
           keywords => '',
           text_titel_h1 => 'Literatur',
           text_titel_short => 'Literatur',
           text_undertitel_h2 => 'und Informationen',
           //text_titel_discr_h3 => 'Vereinheitlichte Physik auf Basis eines selbstorganisierten, fraktalen Systems von lichtähnlichen, zu Strings verbundenen Wirkungsquanten.',
           jump_ary => array(
                ),
         ),
   'OM:VRT:Vereinheitlichung-RT-LET' =>
    array( url_abs => 'https://nsosp.org/de/Vereinheitlichte-Relativitaetstheorie/Vereinheitlichung-Relativitaetstheorie-Lorentzsche-Aethertheorie_de.php',
           url_rel => $Glo_PathRel_back.'../de/Vereinheitlichte-Relativitaetstheorie/Vereinheitlichung-Relativitaetstheorie-Lorentzsche-Aethertheorie_de.php',
           titel => 'Vereinheitlichung der Relativitaetstheorie und der Lorentzschen Äthertheorie - Vereinheitlichte Relativitätstheorie (VRT) - Deutsch',
           description => 'Die Vereinheitlichung der Speziellen und Allgemeinen Relativitätstheorie mit der Lorentzschen Äthertheorie. Ein Schritt zu Vereinheitlichung der Physik im Rahmen der Quanten-Fluss-Theorie – Vereinheitlichung.',
           keywords => '',
           text_titel_h1 => 'Vereinheitlichung der Relativitaetstheorie und der Lorentzschen Äthertheorie',
           text_titel_short => 'Vereinheitlichung der Relativitaetstheorie und der Lorentzschen Äthertheorie',
           text_undertitel_h2 => 'Vereinheitlichung der Speziellen und Allgemeinen Relativitätstheorie mit der Lorentzschen Äthertheorie. Ein Schritt zu Vereinheitlichung der Physik im Rahmen der Quanten-Fluss-Theorie',
           //text_titel_discr_h3 => 'X',
           jump_ary => array(
                  'OM:VRT:Vereinheitlichung-RT-LET:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), LiveAni_init => ($FrQFT_g_LiveAni_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                             
                             
                  'OM:VRT:Vereinheitlichung-RT-LET:Philosophie-der-Lichtuhr' => array( headline_text => 'Philosophie der Lichtuhr', headline_text_short => 'Philosophie der Lichtuhr'),
                             
                  'OM:VRT:Vereinheitlichung-RT-LET:Loesung-des-Problems-der-Zeit' => array( headline_text => 'Lösung des ›Problems der Zeit‹', headline_text_short => 'Lösung des ›Problems der Zeit‹'),
                    'OM:VRT:Vereinheitlichung-RT-LET:Fig-Elapson' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:VRT:Vereinheitlichung-RT-LET:LiveAni-VakuumElapson' => array( headline_text => '3D-Animation '.(++$FrQFT_g_LiveAni_idx)),
                    'OM:VRT:Vereinheitlichung-RT-LET:Loesung-des-Problems-der-Zeit:GedankExpErwLichtuhr' => array( headline_text => 'Gedankenexperiment der erweiterten Lichtuhr \\\\ \color{*TitleAdd}{– in der Quanten-Fluss-Theorie}', headline_text_short => 'Gedankenexperiment der erweiterten Lichtuhr‹'),
                             
                  'OM:VRT:Vereinheitlichung-RT-LET:Relativistisches-Licht-Materie-Medium' => array( headline_text => 'Relativistisches Licht-Materie-Medium', headline_text_short => 'Relativistisches Licht-Materie-Medium'),
                    'OM:VRT:Vereinheitlichung-RT-LET:Fig-Wirkungsquanten-Bewegungsraum' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:VRT:Vereinheitlichung-RT-LET:Relativistisches-Licht-Materie-Medium:Ani-Lepton' => array( headline_text => 'Animation '.(++$FrQFT_g_Ani_idx), headline_text_short => 'Animation '.($FrQFT_g_Ani_idx)),
                             
                  'OM:VRT:Vereinheitlichung-RT-LET:Spezielle-Vereinheitlichte-Relativitaetstheorie' => array( headline_text => 'Spezielle Vereinheitlichte Relativitätstheorie \color{*TitleAdd}{<small>(sVRT)</small>}', headline_text_short => 'Spezielle Vereinheitlichte Relativitätstheorie'),
                             
                  'OM:VRT:Vereinheitlichung-RT-LET:Kosmologisches-Prinzip-und-flacher-Kosmos' => array( headline_text => 'Kosmologisches Prinzip und flacher Kosmos', headline_text_short => 'Kosmologisches Prinzip und flacher Kosmos'),
                    'OM:VRT:Vereinheitlichung-RT-LET:Fig-KosmosEuklid' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    //%!'OM:VRT:Vereinheitlichung-RT-LET:KosmoPrinz' => array( headline_text => 'Kosmologisches Prinzip und flacher Kosmos', headline_text_short => 'Kosmologisches Prinzip und flacher Kosmos'),
                             
                  'OM:VRT:Vereinheitlichung-RT-LET:Vereinheitlichte-Relativitaetstheorie' => array( headline_text => 'Vereinheitlichte Relativitätstheorie \color{*TitleAdd}{<small>(VRT)</small>}', headline_text_short => 'Vereinheitlichte Relativitätstheorie'),
                    'OM:VRT:Vereinheitlichung-RT-LET:Fig-Gekruemmter-Licht-Bewegungsraum' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    'OM:VRT:Vereinheitlichung-RT-LET:Fig-Gravitation-Masse' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                    //%!'OM:VRT:Vereinheitlichung-RT-LET:VereinheitART' => array( headline_text => 'Vereinheitlichung mit der Allgemeinen Relativitätstheorie', headline_text_short => 'Vereinheitlichung mit der Allgemeinen Relativitätstheorie'),
                ),
         ),

  ));
  
  $Glo_g_Site_activ = null;
  $Glo_g_Site_activ_GenInfo_idx = null;

  
  
  const vorname = 'vorname';
  const nachname = 'nachname';
  const stadt = 'stadt';
  const euro = 'euro';
  const support = 'support';

  $FrQFT_g_donater_list   = array(
                                   array( vorname => 'Angelika', nachname => 'Bröder', stadt => 'Castrop Rauxel \\\\ \color{*TitleAdd}{\small{ (die Europastadt im Grünen ;) )}}', euro => '10'),
                                 );
  
  $FrQFT_g_supporter_list = array(
                                   array( vorname => 'Thomas', nachname => 'Melloh', stadt => 'Hamburg', support => 'Testleser, Korrektur, Beratung, Betreuung'),
                                   array( vorname => 'Matthias', nachname => 'Galke', stadt => 'Hamburg', support => 'Inspiration, Beratung, Lehre'),
                                   array( vorname => 'Raimund', nachname => 'Welsch', stadt => 'Aachen', support => 'Korrektur, Beratung, Prüfung (Review)'),
                                 );
                                 
                                 
                                 
  function NSOSP_f_header_menuList()
  {
    global $Glo_PathRel_back, $Glo_g_Site_ary, $Glo_g_Site_activ, $Glo_g_Site_activ_GenInfo_idx;

    $header_menuList = array();
    array_push( $header_menuList, array(
      'text' => 'NSOSP-Home',
      'href' => $Glo_g_Site_ary['OM:nSOSp:'][url_rel],
    ));
    // #?: Not the global homepage? Then show link to theory homepage.
    if ($Glo_g_Site_activ_GenInfo_idx != 'OM:nSOSp:')
      array_push( $header_menuList, array(
        'text' => ((array_key_exists( name_short, $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx])) ? $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][name_short] : 'Theorie').'-Home',
        'href' => $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][url_rel],
      ));
    array_push( $header_menuList, array(
      'text' => 'Kontakt',
      'href' => $Glo_PathRel_back.'../de/New-Soul-Of-Science-Project/Impressum_de.php#OM:nSOSp:Impressum:Inhaberdaten',
    ));
    array_push( $header_menuList, array(
      'text' => 'Impressum',
      'href' => $Glo_PathRel_back.'../de/New-Soul-Of-Science-Project/Impressum_de.php',
    ));
    
    return $header_menuList;
  }



  const title = 'title';
  const jumpname = 'jumpname';
  const startsign = 'startsign';

  function nSOSp_f_tableOfContents_elementAry( $site_activ, $descriptionManual='')
  {
    //global $Glo_g_Site_ary;

    // #!: In case "$site_activ" is here a link to a chapter of the site. Manage better for the future!!! Even in call of "nSOSp_f_tableOfContents_descriptionString".

    $ary_ret = array( title => '\name[title]{'.$site_activ.'}', jumpname => $site_activ, startsign => '',
                      description => nSOSp_f_tableOfContents_descriptionString( $site_activ, $descriptionManual));
    
    return $ary_ret;
    
  }
  

  function nSOSp_f_tableOfContents_descriptionString( $site_activ, $descriptionManual='')
  {
    global $Glo_g_Site_ary;
    
    if (0 < strlen( $descriptionManual))
    {
      $str_ret = $descriptionManual;
    }
    else
      // #!: Catch error: In case "$site_activ" is here a link to a chapter of the site. Manage better for the future!!!
      if ($Glo_g_Site_ary[$site_activ] != null)
      {
        $str_ret = '';
        $str_ret = $str_ret.((array_key_exists( text_undertitel_h2, $Glo_g_Site_ary[$site_activ]) && (0 < strlen( $Glo_g_Site_ary[$site_activ][text_undertitel_h2]))) ? ($Glo_g_Site_ary[$site_activ][text_undertitel_h2]) : '');
        $str_ret = $str_ret.((array_key_exists( text_titel_discr_h3, $Glo_g_Site_ary[$site_activ]) && (0 < strlen( $Glo_g_Site_ary[$site_activ][text_titel_discr_h3]))) ? ' — \italic{'.($Glo_g_Site_ary[$site_activ][text_titel_discr_h3]).'}' : '');
        //$str_ret = $str_ret.X;
      }
    
    return $str_ret;
    
  }
  

  
  function FrQFT_f_donator_table_html()
  {
    global $FrQFT_g_donater_list;
    
    //print_r( $FrQFT_g_donater_list);
    
    $ret_str = '';
    
    // #?: List not empty?
    if (0 < count( $FrQFT_g_donater_list))
    {
      $ret_str .= '<table>'."\n";
      $ret_str .= '  <colgroup>'."\n";
      $ret_str .= '    <col width="300px">'."\n";
      $ret_str .= '  </colgroup>'."\n";

      $ret_str .= '  <tr>'."\n";
      $ret_str .= '    <td><small>(chronologisch, frühe Spender vorne)</small></td>'."\n";
      $ret_str .= '    <td><small>(umgekehrt chronologisch, letzte Spender vorne)</small></td>'."\n";
      $ret_str .= '  </tr>'."\n";
      
      $ret_str .= '  <tr>'."\n";
      $ret_str .= '    <td height="10px"></td>'."\n";
      $ret_str .= '    <td height="10px"></td>'."\n";
      $ret_str .= '  </tr>'."\n";
      
      for ($i = 0; $i < count( $FrQFT_g_donater_list); $i++)
      {
        $ret_str .= '  <tr>'."\n";
        $ret_str .= '    <td>'.($FrQFT_g_donater_list[$i][vorname]).' '.($FrQFT_g_donater_list[$i][nachname]).((0 < strlen( $FrQFT_g_donater_list[$i][stadt])) ? ', '.($FrQFT_g_donater_list[$i][stadt]) : '').((0 < strlen( $FrQFT_g_donater_list[$i][euro])) ? ', € '.($FrQFT_g_donater_list[$i][euro]) : '').'</td>'."\n";
        $ret_str .= '    <td>'.($FrQFT_g_donater_list[(count( $FrQFT_g_donater_list) - 1) - $i][vorname]).' '.($FrQFT_g_donater_list[(count( $FrQFT_g_donater_list) - 1) - $i][nachname]).((0 < strlen( $FrQFT_g_donater_list[(count( $FrQFT_g_donater_list) - 1) - $i][stadt])) ? ', '.($FrQFT_g_donater_list[(count( $FrQFT_g_donater_list) - 1) - $i][stadt]) : ''). ((0 < strlen( $FrQFT_g_donater_list[(count( $FrQFT_g_donater_list) - 1) - $i][euro])) ? ', € '.($FrQFT_g_donater_list[(count( $FrQFT_g_donater_list) - 1) - $i][euro]) : '').'</td>'."\n";
        $ret_str .= '  </tr>'."\n";
      }
      
      $ret_str .= '</table>'."\n";
    }
    else
      $ret_str .= 'Noch kein Spender …'."\n";
    
    return( $ret_str);
  }
    
    
  function FrQFT_f_supporter_table_html()
  {
    global $FrQFT_g_supporter_list;
    
    //print_r( $FrQFT_g_supporter_list);
    
    $ret_str = '';
    
    // #?: List not empty?
    if (0 < count( $FrQFT_g_supporter_list))
    {
      $ret_str .= '<table>'."\n";
      $ret_str .= '  <colgroup>'."\n";
      $ret_str .= '    <col width="350px">'."\n";
      $ret_str .= '  </colgroup>'."\n";

      $ret_str .= '  <tr>'."\n";
      $ret_str .= '    <td><small>(chronologisch, frühe Unterstützer vorne)</small></td>'."\n";
      $ret_str .= '    <td><small>(umgekehrt chronologisch, neuste Unterstützer vorne)</small></td>'."\n";
      $ret_str .= '  </tr>'."\n";
      
      $ret_str .= '  <tr>'."\n";
      $ret_str .= '    <td height="10px"></td>'."\n";
      $ret_str .= '    <td height="10px"></td>'."\n";
      $ret_str .= '  </tr>'."\n";
      
      for ($i = 0; $i < count( $FrQFT_g_supporter_list); $i++)
      {
        $ret_str .= '  <tr>'."\n";
        $ret_str .= '    <td>'.($FrQFT_g_supporter_list[$i][vorname]).' '.($FrQFT_g_supporter_list[$i][nachname]).', '.($FrQFT_g_supporter_list[$i][stadt]).' \\\\ \color{A0A0A0}{<small>'.($FrQFT_g_supporter_list[$i][support]).'</small>}</td>'."\n";
        $ret_str .= '    <td>'.($FrQFT_g_supporter_list[(count( $FrQFT_g_supporter_list) - 1) - $i][vorname]).' '.($FrQFT_g_supporter_list[(count( $FrQFT_g_supporter_list) - 1) - $i][nachname]).', '.($FrQFT_g_supporter_list[(count( $FrQFT_g_supporter_list) - 1) - $i][stadt]).' \\\\ \color{A0A0A0}{<small>'.($FrQFT_g_supporter_list[(count( $FrQFT_g_supporter_list) - 1) - $i][support]).'</small>}</td>'."\n";
        $ret_str .= '  </tr>'."\n";
      }
      
      $ret_str .= '</table>'."\n";
    }
    else
      $ret_str .= 'Noch keine Unterstützer …'."\n";
    
    return( $ret_str);
  }
    
    
  
  function FrQFT_f_HTML_BeginHeaderBodyContainer( $site_activ)
  {
    global $Glo_PathRel_back, $To_g_Text_replace_ary, $To_g_Text_replace_preg_ary, $Glo_g_Site_ary, $Glo_g_Site_activ, $Glo_g_Site_activ_GenInfo_idx;
    
    /*%!$Glo_g_Site_activ = $site_activ;
    $Glo_g_Site_activ_GenInfo_idx = To_f_SiteName_Parent( $Glo_g_Site_activ);

    Sc_f_litera_bibtex( $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][litera_bibtex_url_rel]);*/
    Sc_f_HTMLHeader_init( $site_activ);

    //echo '<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">'."\n";
    echo '<!DOCTYPE html>'."\n";  /* #!: Only this, see here https://wiki.selfhtml.org/wiki/HTML/Dokumentstruktur_und_Aufbau and here https://wiki.selfhtml.org/wiki/HTML/Dokumentstruktur_und_Aufbau#Dokumenttyp-Deklaration */
    echo '<html lang="de">'."\n";  /* #!: lang="de" needed for hyphenation (Silbentrennung)! More see here https://wiki.selfhtml.org/wiki/HTML/Dokumentstruktur_und_Aufbau and here https://www.w3.org/International/questions/qa-lang-why */
    echo '  <head>'."\n";
    // #: Next two meta tags  and title see: https://wiki.selfhtml.org/wiki/HTML/Dokumentstruktur_und_Aufbau
    echo '    <meta charset="utf-8" />'."\n";  // #?: doppled to 'content="text/html; charset=UTF-8"', see below?
    //%! echo '    <meta name="viewport" content="width=device-width, initial-scale=1.0" />'."\n";
    // #!: 'content="width=device-width"' is not working correctly on Safari iOS, see https://stackoverflow.com/a/37136777
    echo '    <meta name="viewport" content="initial-scale=1.0" />'."\n";
    echo ''."\n";
    echo '    <title>'.(To_f_Text_replace_html( $To_g_Text_replace_ary, $To_g_Text_replace_preg_ary, $Glo_g_Site_ary[$Glo_g_Site_activ][titel])).'</title>'."\n";
    echo ''."\n";
    echo '    <meta http-equiv="content-type" content="text/html; charset=UTF-8">'."\n";
    // #: "htmlspecialchars( strip_tags( ...))" - "description"/"keywords" are plain-text meta
    // attributes (no HTML markup makes sense in a search-result snippet), but "To_f_Text_replace_html"
    // can return real markup here (e.g. "\jump{...}{...}" -> "<a href=\"...\">", "\color{...}{...}"
    // -> "<span style=\"...\">") - without stripping/escaping, a quote in that markup (or in the raw
    // authored text) would end the "content" attribute early and spill the rest into the page head,
    // the same bug class already found and fixed for link hints/footnotes ("To_f_hint_attr_html").
    echo '    <meta name="description"        content="'.htmlspecialchars( strip_tags( To_f_Text_replace_html( $To_g_Text_replace_ary, $To_g_Text_replace_preg_ary, $Glo_g_Site_ary[$Glo_g_Site_activ][description])), ENT_QUOTES, 'UTF-8').'">'."\n";
    echo '    <meta name="keywords"           content="'.htmlspecialchars( strip_tags( To_f_Text_replace_html( $To_g_Text_replace_ary, $To_g_Text_replace_preg_ary, $Glo_g_Site_ary[$Glo_g_Site_activ][keywords])), ENT_QUOTES, 'UTF-8').'">'."\n";
    echo '    <meta name="author"             content="Wolfgang Huss">'."\n";
    echo '    <meta name="DC.Publisher"       content="MEDIA LINE DIGITAL e.K., info@media-line-digital.de">'."\n";
    echo '    <meta name="DC.Date"            content="2026-12-03T17:00+01:00"><!-- Zeitstempel Beispiel: 01.08.2001, 12:00 Uhr, +1 Std. zu Greenwich -->'."\n";
    echo '    <meta name="DC.Identifier"      content="'.($Glo_g_Site_ary[$Glo_g_Site_activ][url_abs]).'" scheme="DCTERMS.URI">'."\n";
    echo '    <meta rel="canonical"           href="'.($Glo_g_Site_ary[$Glo_g_Site_activ][url_abs]).'" />'."\n";
    echo '    <meta name="DC.Language"        content="de">'."\n";
    echo ''."\n";
    
    // #: Favicons as given by "Image2Icon.app".
    To_f_HTMLHeader_Favicons_make();
    // #: Additional fonts
    To_f_HTMLHeader_Fonts_make();
    
    echo ''."\n";
    //%!echo '    <link rel="shortcut icon" type="image/x-icon" href="'.$Glo_PathRel_back.'../favicon.ico">'."\n";
    echo '    <link rel="stylesheet" type="text/css" href="'.$Glo_PathRel_back.'../share/css/reset.yui.css" media="screen" />'."\n";
    //--echo '    <link rel="stylesheet" type="text/css" href="'.$Glo_PathRel_back.'../share/css/minireset.css" media="screen" />'."\n";
    echo '    <link rel="stylesheet" type="text/css" href="'.$Glo_PathRel_back.'../share/css/font.yui.css" media="screen" />'."\n";
    echo '    <link rel="stylesheet" type="text/css" href="'.$Glo_PathRel_back.'../share/css/grid.af-33.css" media="screen" />'."\n";
    echo '    <script type="text/javascript">'."\n";
    echo '          <!--'."\n";
    echo '      document.write(\'<link rel="stylesheet" type="text/css" href="'.$Glo_PathRel_back.'../share/css/script.css" media="screen" />\');'."\n";
    echo '          -->'."\n";
    echo '    </script>'."\n";
    echo '    <link rel="stylesheet" type="text/css" href="'.$Glo_PathRel_back.'../share/css/main.css" media="screen" />'."\n";
    echo '    <link rel="stylesheet" type="text/css" href="'.$Glo_PathRel_back.'../share/css/buttons.css" />'."\n";
    echo '    <link rel="stylesheet" type="text/css" href="'.$Glo_PathRel_back.'../share/css/reset.yui.css" media="print" />'."\n";
    echo '    <link rel="stylesheet" type="text/css" href="'.$Glo_PathRel_back.'../share/css/font.yui.css" media="print" />'."\n";
    echo '    <link rel="stylesheet" type="text/css" href="'.$Glo_PathRel_back.'../share/css/grid.af-33.css" media="print" />'."\n";
    echo '    <link rel="stylesheet" type="text/css" href="'.$Glo_PathRel_back.'../share/css/main.css" media="print" />'."\n";
    echo '    <link rel="stylesheet" type="text/css" href="'.$Glo_PathRel_back.'../share/css/print.css" media="print" />'."\n";
    echo ''."\n";
    // #: Vue.js
    // echo '    <!-- Vue.js: production version, optimized for size and speed -->'."\n";
    // echo '    <script src="https://cdn.jsdelivr.net/npm/vue"></script>'."\n";
    echo '    <script src="'.$Glo_PathRel_back.'../share/js/NSOSP.js" type="text/javascript" language="JavaScript"></script>'."\n";
    // #: Additionals
    Sc_f_HeaderElements();
    echo ''."\n";
    //%!echo '    <meta name="google-site-verification" content="NlimpkZJCzPWdpRJbzHIukufnG6rcgdfj_awkAePjE4" />'."\n";
    echo '    <meta name="google-site-verification" content="6dWK_kE5WWR_uun6-aesldccQJuTIJSWaaBOQOQqG7Y" />'."\n";
    echo '    <meta name="google-translate-customization" content="395c924796ab172b-779d327ac112ea66-g6db384d78375a9c1-19"></meta>'."\n";
    echo '  </head>'."\n";
    echo ''."\n";
    echo '  <body id="colorManagement">'."\n";
    echo ''."\n";
    echo '    <div id="container" class="container">'."\n";
  }

  
  
  function FrQFT_f_HTML_EndDivsNavExtrFootContainerBody()
  {
    global $Glo_PathRel_back, $Glo_g_Site_ary, $Glo_g_Site_activ, $Glo_g_Site_activ_GenInfo_idx, $To_g_Text_replace_ary, $To_g_Text_replace_preg_ary;

    echo '      <div id="navigation" class="navigation main-shadow-0-5-30 main-layer-2">'."\n";
    echo '        <br>'."\n";
    echo '        <br>'."\n";
    echo '        <div id="NavigationMenu" class="tools-class-text">'."\n";
    echo '          <h3 align="left" style="padding-top: 16px; margin-bottom: 16px;"><a href="'.($Glo_g_Site_ary[$Glo_g_Site_activ][url_rel]).'">'.(To_f_Text_replace_html( $To_g_Text_replace_ary, $To_g_Text_replace_preg_ary, $Glo_g_Site_ary[$Glo_g_Site_activ][text_titel_short])).'</a></h3>'."\n";
    To_f_headline_make();
    echo '        </div>'."\n";
    /* At the moment extra "div" is not used, because of the shadow. */
    //--echo '      </div>'."\n";
    //--echo ''."\n";
    //--echo '      <div id="extra" class="extra main-shadow-0-5-30 main-layer-1">'."\n";
    echo '        <br>'."\n";
    echo '        <br>'."\n";
    //echo '        <p align="left">'."\n";
    //echo '          <a href="'.$Glo_PathRel_back.'../de/New-Soul-Of-Science-Project/Impressum_de.php#OM:nSOSp:Impressum:Inhaberdaten"> <img class="main-shadow-5-5-20" src="'.$Glo_PathRel_back.'../share/images/Wolfgang-Huss-2013_IMG_1322_beschn_klein_entf.jpg" width="180" height="277" border="0" alt="Wolfgang Hu&szlig; alias Lucius Damian Stardust &copy;2013 Wolfgang Hu&szlig;"> </a>'."\n";
    //echo '          <small>'."\n";
    //echo '            <!&copy; 2013 Wolfgang Hu&szlig; alias>Lucius Damian <!Cosmas> Stardust'."\n";
    //echo '            <!Lucius Damian [Cosmas] Stardust (Lichtbringer DerM&auml;chtigeMann [Schmuck-Ordnung-Welt] Sternenstaub)>'."\n";
    //echo '          </small>'."\n";
    //echo '        </p>'."\n";
    if (array_key_exists( author_image_URL, $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx])) {
      echo '        <p align="left" style="margin-bottom: 4px;">'."\n";
      echo '          <a href="'.$Glo_PathRel_back.'../de/New-Soul-Of-Science-Project/Impressum_de.php#OM:nSOSp:Impressum:Inhaberdaten"> <img class="tools-class-fig" src="'.$Glo_PathRel_back.'../share/images/'.($Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][author_image_URL]).'" width="'.($Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][author_image_width]).'" height="'.($Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][author_image_height]).'" border="0" alt="'.htmlspecialchars( $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][author_image_alt], ENT_QUOTES, 'UTF-8').'"> </a>'."\n";
      echo '        </p>'."\n";
      echo '        <p class="navigation-extra-text" align="left">'."\n";
      echo '          '.($Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][author_name])."\n";
      echo '        </p>'."\n";
      echo '        <br>'."\n";
      echo '        <br>'."\n";
    }
    echo '        <p class="navigation-extra-text" align="left">'."\n";
                  // #: Siehe "http://www.youtube.com/watch?feature=player_embedded&v=HkBEKU-E38k", Sek. 7:05, gespeichert als "Don Lincoln Welches sind die kleinsten Bausteine des Universums.mp4", und "http://en.wikiquote.org/wiki/Talk:Albert_Einstein". Zitat ähnlich siehe URL: http://www.liss-kompendium.de/zitate/einstein-zitate.htm
                  //    Auch auf der Home-Seite von NSOSP.
    echo '          '.(To_f_Text_replace_html( $To_g_Text_replace_ary, $To_g_Text_replace_preg_ary, '\quote{Wenn ich [immer] wüsste, was ich tue, dann würde man es nicht Forschung nennen, oder?} \small{~Einstein zugeschrieben} \\\\'))."\n";
    echo '        </p>'."\n";
    echo '        <br>'."\n";
    echo '        <br>'."\n";
    echo '        <p class="navigation-extra-text" align="left">'."\n";
    echo '          '.(To_f_Text_replace_html( $To_g_Text_replace_ary, $To_g_Text_replace_preg_ary, $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][copy_right]))."\n";
    echo '        </p>'."\n";
    echo '        <br>'."\n";
    echo '        <br>'."\n";
    echo '        <br>'."\n";
    echo '        <br>'."\n";
    
    // is moved to navigation and back here in file "NSOSP.js"
    echo '<div id="GoogleTranslateNavigation" class="main-google-translate">'."\n";
    echo '  <div id="google_translate_element" class="" style="white-space: normal!important;"></div>'."\n";
    // #: Loads Google's widget only after a click.
    echo '  <script type="text/javascript" src="'.$Glo_PathRel_back.'../share/js/Translate-on-click.js"></script>'."\n";
    echo '</div>'."\n";
    // patched solution, see: "GoogleTranlatePatch.js"
      // for the second instance of the code see end of content
    // echo '<div class="main-google-translate">'."\n";
    // echo '  <div id="google_translate_element" class="" style="white-space: normal!important;"></div>'."\n";
    // echo '</div>'."\n";
    // echo '<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>'."\n";
    // echo '<script src="http://code.jquery.com/jquery-1.11.0.min.js"></script>'."\n"; // see: https://stackoverflow.com/questions/22268881/referenceerror-is-not-defined
    // echo '<script src="'.$Glo_PathRel_back.'../share/js/GoogleTranlatePatch.js" type="text/javascript" language="JavaScript"></script>'."\n";

    echo '<div class="main-paypal">'."\n";
    echo '        <form action="https://www.paypal.com/cgi-bin/webscr" method="post" target="_top" style="">'."\n";
    //%!echo '          <input type="hidden" name="cmd" value="_s-xclick">'."\n";
    //%!echo '          <input type="hidden" name="hosted_button_id" value="R8468ZLUN4UPL">'."\n";
    //%!echo '          <input type="image" src="https://www.paypalobjects.com/de_DE/DE/i/btn/btn_donate_SM.gif" border="0" name="submit" alt="Jetzt einfach, schnell und sicher online bezahlen – mit PayPal.">'."\n";
    echo '          <a href="'.$Glo_PathRel_back.'../de/New-Soul-Of-Science-Project/Impressum_de.php#OM:nSOSp:Impressum:Spenden"> <span class="own-button">Crowdfunding</span> </a>'."\n";
    echo '        </form>'."\n";
    echo '</div>'."\n";

    echo '        <br>'."\n";
    echo '        <br>'."\n";
    echo '      </div>'."\n";
    echo ''."\n";
    echo '      <div id="footer" class="footer main-shadow-0-5-30 main-layer-3">'."\n";
    /* echo '        <table class="footer-extra-table" width="700px" align="center" style="padding-top: 16px;">'."\n";
    echo '          <colgroup>'."\n";
    echo '            <col width="150">'."\n";
    echo '            <col width="150">'."\n";
    echo '            <! col height="134">'."\n";
    echo '          </colgroup>'."\n";
    echo '          <tr>'."\n";
    echo '            <td>'."\n";
    echo '            </td>'."\n";
    echo '            <td>'."\n";
    if (array_key_exists( author_image_URL, $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx])) {
      echo '              <p align="left" style="margin-top: 16px; margin-bottom: -4px;">'."\n";
      echo '                <a href="'.$Glo_PathRel_back.'../de/New-Soul-Of-Science-Project/Impressum_de.php#OM:nSOSp:Impressum:Inhaberdaten"> <img class="tools-class-fig" src="'.$Glo_PathRel_back.'../share/images/'.($Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][author_image_URL]).'" width="'.($Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][author_image_width]).'" height="'.($Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][author_image_height]).'" border="0" alt="'.htmlspecialchars( $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][author_image_alt], ENT_QUOTES, 'UTF-8').'"> </a>'."\n";
      echo '              </p>'."\n";
      echo '              <p class="footer-extra-text">'."\n";
      echo '                '.($Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][author_name])."\n";
      echo '              </p>'."\n";
    }
    echo '            </td>'."\n";
    echo '            <td>'."\n";
    echo '              <p class="footer-extra-text">'."\n";
    echo '                '.(To_f_Text_replace_html( $To_g_Text_replace_ary, $To_g_Text_replace_preg_ary, $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][copy_right]))."\n";
    echo '              </p>'."\n";
    echo '              <p class="footer-extra-text">'."\n";
    echo '                '.(To_f_Text_replace_html( $To_g_Text_replace_ary, $To_g_Text_replace_preg_ary, $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][author_adress]))."\n";
    echo '              </p>'."\n";
    echo '              <p class="footer-extra-text">'."\n";
    echo '                '.(To_f_Text_replace_html( $To_g_Text_replace_ary, $To_g_Text_replace_preg_ary, $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][author_contact]))."\n";
    echo '              </p>'."\n";
    echo '            </td>'."\n";
    echo '          </tr>'."\n";
    echo '        </table>'."\n"; */
    echo '        <div align="center">'."\n";
    echo '        <ul class="footer-extra-table footer-extra-author">'."\n";
    echo '          <li>'."\n";
    if (array_key_exists( author_image_URL, $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx])) {
      echo '              <p class="footer-extra-text" style="margin-top: 16px; margin-bottom: -4px;">'."\n";
      echo '                <a href="'.$Glo_PathRel_back.'../de/New-Soul-Of-Science-Project/Impressum_de.php#OM:nSOSp:Impressum:Inhaberdaten"> <img class="tools-class-fig" src="'.$Glo_PathRel_back.'../share/images/'.($Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][author_image_URL]).'" width="'.($Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][author_image_width]).'" height="'.($Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][author_image_height]).'" border="0" alt="'.htmlspecialchars( $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][author_image_alt], ENT_QUOTES, 'UTF-8').'"> </a>'."\n";
      echo '              </p>'."\n";
      echo '              <p class="footer-extra-text">'."\n";
      echo '                '.($Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][author_name])."\n";
      echo '              </p>'."\n";
    }
    echo '          </li>'."\n";
    echo '          <li>'."\n";
    echo '              <p class="footer-extra-text">'."\n";
    echo '                '.(To_f_Text_replace_html( $To_g_Text_replace_ary, $To_g_Text_replace_preg_ary, $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][copy_right]))."\n";
    echo '              </p>'."\n";
    echo '              <p class="footer-extra-text">'."\n";
    echo '                '.(To_f_Text_replace_html( $To_g_Text_replace_ary, $To_g_Text_replace_preg_ary, $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][author_adress]))."\n";
    echo '              </p>'."\n";
    echo '              <p class="footer-extra-text">'."\n";
    echo '                '.(To_f_Text_replace_html( $To_g_Text_replace_ary, $To_g_Text_replace_preg_ary, $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][author_contact]))."\n";
    echo '              </p>'."\n";
    echo '          </li>'."\n";
    echo '        </ul>'."\n";
    echo '        </div>'."\n";
    // #: Theories of other authors name them here ("footer_copy_right" in their "*-Data.php").
    $footer_copy_right = array_key_exists( footer_copy_right, $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx])
                           ? $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][footer_copy_right]
                           : '© 1986–2026 by Wolfgang Huß und Media Line Digital e.K. is licensed under CC BY-ND 4.0';
    echo '        <p align="center">'."\n";
    echo '          <a href="'.$Glo_PathRel_back.'../de/New-Soul-Of-Science-Project/Impressum_de.php#OM:nSOSp:Impressum:CopyrightLizenz:Inhalt"'.To_f_hint_attr_html( 'Lizenz des Inhalts: Creative Commons Namensnennung – Keine Bearbeitungen 4.0 International. Details im Impressum.').'>'.$footer_copy_right.'</a>'."\n";
    echo '          &nbsp; &nbsp; &#149; &nbsp; &nbsp;'."\n";
    echo '          <a href="'.$Glo_PathRel_back.'../de/New-Soul-Of-Science-Project/Impressum_de.php#OM:nSOSp:Impressum:Inhaberdaten">Impressum</a>'."\n";
    echo '          &nbsp; &nbsp; &#149; &nbsp; &nbsp;'."\n";
    echo '          <a class="footer-version" href="https://github.com/New-Soul-Of-Science-Project/New-Soul-Of-Science-Project-Web/releases#release-v9.47.1-d20261203-t1700" target="_blank"'.To_f_hint_attr_html( 'Version 9.47.1 dieser Website. Öffnet das Release auf GitHub in neuem Fenster.').'>v9.47.1</a>'."\n";
    echo '        </p>'."\n";
    echo '      </div>'."\n";
    echo ''."\n";
    echo '    </div>'."\n";
    echo ''."\n";
    echo '    <script type="text/javascript"> <!--'."\n";
    echo '        // #: Open hidden areas for the hash of first site call.'."\n";
    echo '        To_f_manage_site_end( true, NSOSP_f_manage_resize);'."\n";
    echo '    --> </script>'."\n";
    //echo '    '.$To_g_pageUrl."<br>\n";
    //echo '    '.$To_g_query."<br>\n";
    //echo '    '.($To_g_openAll ? 'true' : 'false')."<br>\n";
    echo ''."\n";
    echo '  </body>'."\n";
    echo '</html>'."\n";
  }

  
  
  function FrQFT_f_Div_Header( $offset)
  {
    global $Glo_PathRel_back, $Glo_g_Site_ary, $Glo_g_Site_activ, $Glo_g_Site_activ_GenInfo_idx, $To_g_Text_replace_ary, $To_g_Text_replace_preg_ary;

    echo         '<div id="header" class="header main-shadow-0-5-30 main-layer-3">'."\n";
    echo $offset.'  <table'.((array_key_exists( header_bgcolor, $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx])) ? ' bgcolor="'.($Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][header_bgcolor]).'"' : '').'>'."\n";
    echo $offset.'    <colgroup>'."\n";
    echo $offset.'      <col width="930">'."\n";
    echo $offset.'      <col height="134">'."\n";
    echo $offset.'    </colgroup>'."\n";
    echo $offset.'    <tr'.((array_key_exists( header_pict_bgcolor, $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx])) ? ' bgcolor="'.($Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][header_pict_bgcolor]).'"' : '').'>'."\n";
    echo $offset.'      <td align="center" valign="middle">'."\n";
    echo $offset.'        <img class="print-header-image" src="'.$Glo_PathRel_back.'../share/images/'.($Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][header_pict_name]).'" width="'.((array_key_exists( header_pict_width, $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx])) ? $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][header_pict_width] : '930').'" height="'.((array_key_exists( header_pict_height, $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx])) ? $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][header_pict_height] : '134').'" border="0" alt="'.htmlspecialchars( strip_tags( To_f_Text_replace_html( $To_g_Text_replace_ary, $To_g_Text_replace_preg_ary, $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][header_pict_alt])), ENT_QUOTES, 'UTF-8').'"><br>'."\n";
    echo $offset.'      </td>'."\n";
    echo $offset.'    </tr>'."\n";
    echo $offset.'    <tr class="header-links">'."\n";
    echo $offset.'      <td>'."\n";
    To_f_menuList_header_create( '        ', NSOSP_f_header_menuList(), (array_key_exists( header_links_marginLeft, $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx])) ? $Glo_g_Site_ary[$Glo_g_Site_activ_GenInfo_idx][header_links_marginLeft] : null);
    echo $offset.'      </td>'."\n";
    echo $offset.'    </tr>'."\n";
    echo $offset.'  </table>'."\n";
    echo $offset.'</div>'."\n";
  }

  
  $NSOSP_g_printSVG = file_get_contents(
      $Glo_PathRel_back.'../share/images/_icons/svg/print.svg'
  );
  $NSOSP_g_expandSVG = file_get_contents(
      $Glo_PathRel_back.'../share/images/_icons/svg/expand.svg'
  );
  $NSOSP_g_barsSVG = file_get_contents(
      $Glo_PathRel_back.'../share/images/_icons/svg/bars.svg'
  );

  function FrQFT_f_Div_WrapperBegin( $offset, $backward_link='')
  {
    global $Glo_PathRel_back, $Glo_g_Site_ary, $Glo_g_Site_activ;
    global $Sc_g_Text_replace_ary, $Sc_g_Text_replace_preg_ary;
    global $NSOSP_g_barsSVG, $NSOSP_g_printSVG, $NSOSP_g_expandSVG;

    echo         '<div id="wrapper" class="wrapper">'."\n";
    
    echo $offset.'  <div class="main-function-buttons-sticky main-layer-4">'."\n";
    echo $offset.'    <div id="Menu" class="main-menu main-menu-shadow" style="display: none;">'."\n";
    To_f_menuList_table_create( '              ', NSOSP_f_header_menuList());
    echo $offset.'    </div>'."\n";
    echo $offset.'    <div class="main-function-buttons-div">'."\n";
    echo $offset.'      <div id="MenuButton" class="main-function-button-menu">'."\n";
    echo $offset.'        <div id="MenuUnviewed" class="main-function-button--inaktiv" style="display: ;" onclick="To_f_showMenu()">'."\n";
    echo $offset.'          <img class="main-function-button">'."\n";
    echo $offset.'            '.($NSOSP_g_barsSVG)."\n";
    echo $offset.'          </img>'."\n";
    echo $offset.'        </div>'."\n";
    echo $offset.'        <div id="MenuViewed" class="main-function-button--aktiv" style="display: none;" onclick="To_f_showMenu()">'."\n";
    echo $offset.'          <img class="main-function-button">'."\n";
    echo $offset.'            '.($NSOSP_g_barsSVG)."\n";
    echo $offset.'          </img>'."\n";
    echo $offset.'        </div>'."\n";
    echo $offset.'      </div>'."\n";
    echo $offset.'      <div class="main-function-button--inaktiv" onclick="To_f_print()">'."\n";
    echo $offset.'        <img class="main-function-button">'."\n";
    echo $offset.'          '.($NSOSP_g_printSVG)."\n";
    echo $offset.'        </img>'."\n";
    echo $offset.'      </div>'."\n";
    echo $offset.'      <div id="Expand">'."\n";
    echo $offset.'        <div id="isUnexpanded" class="main-function-button--inaktiv" style="display: ;" onclick="To_f_expand()">'."\n";
    echo $offset.'          <img class="main-function-button">'."\n";
    echo $offset.'            '.($NSOSP_g_expandSVG)."\n";
    echo $offset.'          </img>'."\n";
    echo $offset.'        </div>'."\n";
    echo $offset.'        <div id="isExpanded" class="main-function-button--aktiv" style="display: none;" onclick="To_f_expand()">'."\n";
    echo $offset.'          <img class="main-function-button">'."\n";
    echo $offset.'          '.($NSOSP_g_expandSVG)."\n";
    echo $offset.'          </img>'."\n";
    echo $offset.'        </div>'."\n";
    echo $offset.'      </div>'."\n";
    echo $offset.'    </div>'."\n";
    echo $offset.'  </div>'."\n";
    
    echo $offset.'  <div id="content" class="content main-shadow-0-5-30" style="">'."\n";
    echo $offset.''."\n";
    echo $offset.''."\n";
    echo $offset.'    <br>'."\n";
    echo $offset.''."\n";
    if ($Glo_g_Site_activ == 'OM:FrQFT:Home')
    {
      echo $offset.'    <p>'."\n";
      echo $offset.'        <small style="color: #505050; font-weight: normal;">Zur Einstimmung etwas Musik: &nbsp;'."\n";
      echo $offset.'        <a target="_blank" href="http://www.youtube.com/watch?v=buqtdpuZxvk&feature=fvw">Monty Python - The Galaxy Song</a></small>'."\n";
      echo $offset.'    </p>'."\n";
    }
    else
      if (0 < strlen( $backward_link))
      {
        To_f_Paragraph( 'jumplist', $Sc_g_Text_replace_ary, $Sc_g_Text_replace_preg_ary, '        ', array( array( jump_name => $backward_link, type => 'back', margin => 'margin_small')));
      }
    echo $offset.'    <br>'."\n";
    echo $offset.''."\n";
    echo $offset.''."\n";
    echo $offset.'    <p>'."\n";
    echo $offset.'      <h1 class="tools-class-text">'.(To_f_Text_replace_html( $Sc_g_Text_replace_ary, $Sc_g_Text_replace_preg_ary, $Glo_g_Site_ary[$Glo_g_Site_activ][text_titel_h1])).'</h1>'."\n";
    if (array_key_exists( text_undertitel_h2, $Glo_g_Site_ary[$Glo_g_Site_activ]) && (0 < strlen( $Glo_g_Site_ary[$Glo_g_Site_activ][text_undertitel_h2])))
      echo $offset.'      <h2 class="tools-class-text" style="color: '.(To_f_Color('*SiteUndertitleH2', false)).'">'.(To_f_Text_replace_html( $Sc_g_Text_replace_ary, $Sc_g_Text_replace_preg_ary, $Glo_g_Site_ary[$Glo_g_Site_activ][text_undertitel_h2])).'</h2>'."\n";
    echo $offset.'    </p>'."\n";
    echo $offset.'    <br>'."\n";
    echo $offset.''."\n";
    echo $offset.''."\n";
    if (array_key_exists( text_titel_discr_h3, $Glo_g_Site_ary[$Glo_g_Site_activ]) && (0 < strlen( $Glo_g_Site_ary[$Glo_g_Site_activ][text_titel_discr_h3])))
    {
      echo $offset.'    <p>'."\n";
      echo $offset.'      <h3 class="tools-class-text" style="line-height: 1.4em;">'.(To_f_Text_replace_html( $Sc_g_Text_replace_ary, $Sc_g_Text_replace_preg_ary, $Glo_g_Site_ary[$Glo_g_Site_activ][text_titel_discr_h3])).'</h3>'."\n";
      echo $offset.'    </p>'."\n";
      echo $offset.'    <br>'."\n";
      echo $offset.''."\n";
      echo $offset.''."\n";
    }
  }

  
  function FrQFT_f_Div_WrapperEnd( $offset)
  {
    global $Glo_PathRel_back, $Glo_g_Site_ary, $Glo_g_Site_activ, $Sc_g_Text_replace_ary, $Sc_g_Text_replace_preg_ary, $Sc_g_footnote_ary_dim;

    $offset = '          ';

    if (0 < $Sc_g_footnote_ary_dim)
    {
      To_f_headline_add_hides_begin( 'Fußnoten', 'Fußnoten', $Glo_g_Site_activ.':Fussnoten', $offset, 'hideContent');
        Sc_g_footnote_make( false);
      To_f_headline_add_hides_end( $offset, 'hideContent');
    }
    echo $offset.''."\n";
    echo $offset.''."\n";
    echo $offset.'    <br>'."\n";
    echo $offset.'    <p>'."\n";
    echo $offset.'      Stand 03. Dezember 2026, 17:00 CET.'."\n";
    echo $offset.'    </p>'."\n";
    echo $offset.'    <br>'."\n";
    echo $offset.'    <ul class="content-archive-list">'."\n";
    echo $offset.'      <li>'."\n";
    echo $offset.'        <p style="font-size: 13px; line-height: 1.2em; margin: 0px; display: inline-block;">'."\n";
    echo $offset.'          Permanente Links:<br>'."\n";
    echo $offset.'          <span style="font-size: 11px; color: #A0A0A0">(Klicke auf die Archivlogos<br />zum Abruf und Ansehen<br />der Archive dieser Seite.)</span>'."\n";
    echo $offset.'        </p>'."\n";
    echo $offset.'      </li>'."\n";
    echo $offset.'      <li>'."\n";
    echo $offset.'        <a target="_blank" href="http://web.archive.org/save/'.($Glo_g_Site_ary[$Glo_g_Site_activ][url_abs]).'"'.To_f_hint_attr_html( 'WayBack Machine – permanenten Link auf Webseiten-Kopie erstellen').' style="display: inline-block;">'."\n";
    echo $offset.'          <img src="'.$Glo_PathRel_back.'../share/images/Archive/logo_wayback_210x77.png" width="120" height="44" border="0" alt="Logo Wayback Machine">'."\n";
    echo $offset.'        </a>'."\n";
    echo $offset.'      </li>'."\n";
    echo $offset.'      <li>'."\n";
    echo $offset.'        <a target="_blank" href="http://archive.today/?run=1&url='.($Glo_g_Site_ary[$Glo_g_Site_activ][url_abs]).'%3FopenAll%26stillImage"'.To_f_hint_attr_html( 'archive.today – permanenten Link auf Webseiten-Kopie erstellen').' style="display: inline-block;">'."\n";
    echo $offset.'          <div>'."\n";
    echo $offset.'            <table style="margin: 0;">'."\n";
    echo $offset.'              <tr><td><div class="main-archive-today" style="text-align: center; font-family: Arial, Helvetica, sans-serif; font-size: 18px; line-height: 1.1em;">archive.today</div></td></tr>'."\n";
    echo $offset.'              <tr><td><div class="main-archive-today" style="text-align: center; font-family: Arial, Helvetica, sans-serif; font-size: 9px;">webpage capture</div></td></tr>'."\n";
    echo $offset.'            </table>'."\n";
    echo $offset.'          </div>'."\n";
    echo $offset.'        </a>'."\n";
    echo $offset.'      </li>'."\n";
    echo $offset.'    </ul>'."\n";
    echo $offset.'    <ul class="content-google-translate-paypal-list">'."\n";
    echo $offset.'      <li>'."\n";
    // is moved here and back to navigation in file "NSOSP.js"
    echo '<div id="GoogleTranslateContent" class="main-google-translate-content" style="display: inline; white-space: normal!important;"></div>'."\n";
    // echo '<div id="google_translate_element_content" class="main-google-translate-content" style="display: inline; white-space: normal!important;"></div>'."\n";
      // for the remainders of the code see navigation
    echo $offset.'      </li>'."\n";
    echo $offset.'      <li>'."\n";
    echo '        <form class="main-paypal-content" action="https://www.paypal.com/cgi-bin/webscr" method="post" target="_top" style="display: inline;">'."\n";
    //%!echo '          <input type="hidden" name="cmd" value="_s-xclick">'."\n";
    //%!echo '          <input type="hidden" name="hosted_button_id" value="R8468ZLUN4UPL">'."\n";
    //%!echo '          <input type="image" src="https://www.paypalobjects.com/de_DE/DE/i/btn/btn_donate_SM.gif" border="0" name="submit" alt="Jetzt einfach, schnell und sicher online bezahlen – mit PayPal.">'."\n";
    echo '          <a href="'.$Glo_PathRel_back.'../de/New-Soul-Of-Science-Project/Impressum_de.php#OM:nSOSp:Impressum:Spenden"> <span class="own-button">Crowdfunding</span> </a>'."\n";
    echo '        </form>'."\n";
    echo $offset.'      </li>'."\n";
    echo $offset.'    </ul>'."\n";
    echo $offset.''."\n";
    echo $offset.''."\n";
    
    
// #: Vue.js
// #: Testing und showing that it's working at all.
    
    // #: Text ersetzen
    /*echo $offset.'    <div id="app">'."\n";
    echo $offset.'      <p>{{ message }}</p>'."\n";
    echo $offset.'    </div>'."\n";
    echo $offset.'    <script>'."\n";
    echo $offset.'      var app = new Vue({'."\n";
    echo $offset.'        el: \'#app\','."\n";
    echo $offset.'        data: {'."\n";
    echo $offset.'          message: \'Hello Vue!\''."\n";
    echo $offset.'        }'."\n";
    echo $offset.'      })'."\n";
    echo $offset.'    </script>'."\n";*/

    // #: Text durch Klick switchen
    /*echo $offset.'    <div id="app-3">'."\n";
    echo $offset.'      <a v-if="seen" @click="seen = false">'."\n";
    echo $offset.'        <p>Now you see me: Because it is true</p>'."\n";
    echo $offset.'      </a>'."\n";
    echo $offset.'      <a v-else @click="seen = true">'."\n";
    echo $offset.'        <p>Now you see me not: Because it is false</p>'."\n";
    echo $offset.'      </a>'."\n";
    echo $offset.'    </div>'."\n";
    echo $offset.'    <script>'."\n";
    echo $offset.'      var app3 = new Vue({'."\n";
    echo $offset.'        el: \'#app-3\','."\n";
    echo $offset.'        data: {'."\n";
    echo $offset.'          seen: true'."\n";
    echo $offset.'        }'."\n";
    echo $offset.'      })'."\n";
    echo $offset.'    </script>'."\n";*/
    
    
    echo $offset.'  </div>'."\n";
    echo $offset.'</div>'."\n";
  }
  
  
  
  const content_ary = 'content_ary';

  $NPYo_g_index_KurseVortraegeWorkshops_Head      =
                  array( 'normal',
                    '<h3 class="tools-class-contentlist-header">Kurse, Vorträge, Workshops\hidden{, Seminare} \small{ \\\\ Erfahrungs- und Wissensvermittlung}</h3>'."\n");
  $NPYo_g_index_KurseVortraegeWorkshops_ContentList      =
                  array( 'contentlist',
                    array( content_ary => array(
                      nSOSp_f_tableOfContents_elementAry( 'OM:NPYo:Angebote-Veranstaltungen'),
                      nSOSp_f_tableOfContents_elementAry( 'OM:SpaLeb:Meetup-Yoga-Meets-Wissenschaft'),
                      nSOSp_f_tableOfContents_elementAry( 'OM:NPYo:Meetup-LGBT-Spiritual-Hamburg'),
                      nSOSp_f_tableOfContents_elementAry( 'OM:FrQFT:Meetup-Physik-Neu-Sehen-Ergruenden'),
                      nSOSp_f_tableOfContents_elementAry( 'OM:SpaLeb:Vor-Physik-Achtsamkeit-und-Yoga'),
                      nSOSp_f_tableOfContents_elementAry( 'OM:SpaLeb:Vor-PerspektivW-AmbiguitaetsT-Entscheid-Demokra'),
                      nSOSp_f_tableOfContents_elementAry( 'OM:NPYo:WS-Achtsamkeitsprozess-WoPhysikAufYogaTrifft'),
                    )));
  $NPYo_g_index_SozialeNetzwerkeForenSpenden_Head      =
                  array( 'normal',
                    '<h3 class="tools-class-contentlist-header">Soziale Netzwerke, Foren, Spenden \small{ \\\\ Öffentlichkeitsarbeit}</h3>'."\n");
  $NPYo_g_index_SozialeNetzwerkeForenSpenden_ContentList      =
                  array( 'contentlist',
                    array( content_ary => array(
                      nSOSp_f_tableOfContents_elementAry( 'OM:nSOSp:Impressum:Netzwerke', 'Informiert werden, unterstützen, beteiligen …'),
                      nSOSp_f_tableOfContents_elementAry( 'OM:nSOSp:Impressum:Spenden', 'Ich freu mich über jede Unterstützung! 💚'),
                    )));

  
  
?>
