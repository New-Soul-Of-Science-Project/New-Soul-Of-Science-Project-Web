<?php
  $ZS_g_Site_ary = array(
    'OM:ZS:' =>
      array( url_abs => 'https://nsosp.org/de/Zahlensemantik/',
             url_rel => $Glo_PathRel_back.'../de/Zahlensemantik/',
             favicons_url_rel_opt => $Glo_PathRel_back.'../de/Zahlensemantik/favicon/',
             //header_pict_name => 'Fractal-Quantum-Flow-Theory_En.jpg',
             //header_pict_alt => 'Fractal Quantum Flow Theory, Ideas of new Science',
             name_short => 'ZS',
             font_ary => array(
                                '<link href="'.$Glo_PathRel_back.'../share/fonts/open-sans/open-sans.css" rel="stylesheet">',
                                '<link href="'.$Glo_PathRel_back.'../share/fonts/open-sans-condensed/open-sans-condensed.css" rel="stylesheet">',
                              ),
             header_bgcolor => '#FFFFFF',
             header_pict_name => 'Zahlensemantik/Zahlensymantik_header_v01_1.jpg',
             header_pict_width => '930px',
             header_pict_height => '177px',
             header_pict_bgcolor => '#FFFFFF',
             header_pict_alt => 'Zahlensemantik',
             header_links_marginLeft => '356px',
             author_adress => 'Raimund Welsch',
             author_contact => '',
             author_name => 'Raimund Welsch',
             // author_image_URL => '',
             // author_image_alt => 'Raimund Welsch',
             // author_image_width => '',
             // author_image_height => '',
             copy_right => 'Zahlensemantik (ZS) \\\\'."\n".
                            '© 2010–2026 by \\\\'."\n".
                            'Raimund Welsch \\\\'."\n".
                            'is licensed under \\\\'."\n".
                            '\jump{OM:nSOSp:Impressum:CopyrightLizenz:Inhalt}{CC BY-ND 4.0}',
             // line at the very bottom of every page; without this entry the one of the project is shown
             footer_copy_right => '© 2010–2026 by Raimund Welsch is licensed under CC BY-ND 4.0',
             litera_url_rel => $Glo_PathRel_back.'../de/Zahlensemantik/Literatur_de.php',
             litera_bibtex_url_rel => $Glo_PathRel_back.'../share/bibtex/zahlensemantik_bibliographie.bib',
           ),

     'OM:ZS:Home' =>
      array( url_abs => 'https://nsosp.org/de/Zahlensemantik/index.php',
             url_rel => $Glo_PathRel_back.'../de/Zahlensemantik/index.php',
             titel => 'Zahlensemantik (ZS) - Deutsch',
             description => '\name[undertitle]{OM:ZS:Home}. — \name[description]{OM:ZS:Home}.',
             keywords => '',
             text_titel_h1 => 'Zahlensemantik \color{*TitleAdd}{\small{(ZS)}}',
             text_titel_short => 'Zahlensemantik',
             text_undertitel_h2 => '',
             text_titel_discr_h3 => '',
             jump_ary => array(
                    'OM:ZS:Home:Inhalt' => array( headline_text => 'Inhalt', headline_text_short => 'Inhalt'),
                    'OM:ZS:Home:Lexikon' => array( headline_text => 'Lexikon', headline_text_short => 'Lexikon'),
                  ),
           ),
     'OM:ZS:Einleitung' =>
      array( url_abs => 'https://nsosp.org/de/Zahlensemantik/Einleitung.php',
             url_rel => $Glo_PathRel_back.'../de/Zahlensemantik/Einleitung.php',
             titel => 'Einleitung zur Zahlensemantik - Zahlensemantik (ZS) - Deutsch',
             description => '\name[undertitle]{OM:ZS:Einleitung}. — \name[description]{OM:ZS:Einleitung}.',
             keywords => '',
             text_titel_h1 => 'Einleitung',
             text_titel_short => 'Einleitung',
             text_undertitel_h2 => '',
             text_titel_discr_h3 => '',
             jump_ary => array(
                    'OM:ZS:Einleitung:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                               
                      // 'OM:ZS:Einleitung:Vortext:Fig-GraviLeptonWirkung' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                               
                    // 'OM:ZS:Einleitung:Philogie' => array( headline_text => '\lm{ \phi }-Formel', headline_text_short => 'Φ-Formel'),
                  ),
           ),
     'OM:ZS:Eulogie' =>
      array( url_abs => 'https://nsosp.org/de/Zahlensemantik/Eulogie.php',
             url_rel => $Glo_PathRel_back.'../de/Zahlensemantik/Eulogie.php',
             titel => 'Eulogie - Zahlensemantik (ZS) - Deutsch',
             description => '',// '\name[undertitle]{OM:ZS:Einleitung}. — \name[description]{OM:ZS:Einleitung}.',
             keywords => '',
             text_titel_h1 => 'Eulogie',
             text_titel_short => 'Eulogie',
             text_undertitel_h2 => '',
             text_titel_discr_h3 => '',
             jump_ary => array(
                    'OM:ZS:Eulogie:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                               
                      // 'OM:ZS:Eulogie:Vortext:Fig-GraviLeptonWirkung' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                               
                    // 'OM:ZS:Eulogie:XXX' => array( headline_text => 'Eulogie', headline_text_short => 'Eulogie'),
                  ),
           ),
     'OM:ZS:Philogie' =>
      array( url_abs => 'https://nsosp.org/de/Zahlensemantik/Philogie.php',
             url_rel => $Glo_PathRel_back.'../de/Zahlensemantik/Philogie.php',
             titel => 'Philogie - Zahlensemantik (ZS) - Deutsch',
             description => '',// '\name[undertitle]{OM:ZS:Einleitung}. — \name[description]{OM:ZS:Einleitung}.',
             keywords => '',
             text_titel_h1 => 'Philogie',
             text_titel_short => 'Philogie',
             text_undertitel_h2 => '',
             text_titel_discr_h3 => '',
             jump_ary => array(
                    'OM:ZS:Philogie:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                               
                      // 'OM:ZS:Philogie:Vortext:Fig-GraviLeptonWirkung' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                               
                    // 'OM:ZS:Philogie:XXX' => array( headline_text => '\lm{ \phi }-Formel', headline_text_short => 'Φ-Formel'),
                  ),
           ),
     'OM:ZS:Pilogie' =>
      array( url_abs => 'https://nsosp.org/de/Zahlensemantik/Pilogie.php',
             url_rel => $Glo_PathRel_back.'../de/Zahlensemantik/Pilogie.php',
             titel => 'Pilogie - Zahlensemantik (ZS) - Deutsch',
             description => '',// '\name[undertitle]{OM:ZS:Einleitung}. — \name[description]{OM:ZS:Einleitung}.',
             keywords => '',
             text_titel_h1 => 'Pilogie',
             text_titel_short => 'Pilogie',
             text_undertitel_h2 => '',
             text_titel_discr_h3 => '',
             jump_ary => array(
                    'OM:ZS:Pilogie:<init>' => array( Ani_init => ($FrQFT_g_Ani_idx = 0), Fig_init => ($FrQFT_g_Fig_idx = 0), Vid_init => ($FrQFT_g_Vid_idx = 0)),
                               
                      // 'OM:ZS:Pilogie:Vortext:Fig-GraviLeptonWirkung' => array( headline_text => 'Abbildung '.(++$FrQFT_g_Fig_idx), headline_text_short => 'Abbildung '.($FrQFT_g_Fig_idx)),
                               
                    'OM:ZS:Pilogie:Pi-Vektor' => array( headline_text => '\lm{ \pi }-Vektor', headline_text_short => 'π-Vektor'),
                    'OM:ZS:Pilogie:Pi-Vektor:SprungItem' => array( headline_text => 'Überschrift'), // headline_text_short => 'x'),
                  ),
           ),
     'OM:ZS:Literatur' =>
      array( url_abs => 'https://nsosp.org/de/Zahlensemantik/Literatur.php',
             url_rel => $Glo_PathRel_back.'../de/Zahlensemantik/Literatur.php',
             titel => 'Literatur - Zahlensemantik (ZS) - Deutsch',
             description => 'Literatur zur Zahlensemantik.',
             keywords => '',
             text_titel_h1 => 'Literatur',
             text_titel_short => 'Literatur',
             text_undertitel_h2 => 'und Informationen',
             text_titel_discr_h3 => '',
             jump_ary => array(
                  ),
           ),
  );
?>
