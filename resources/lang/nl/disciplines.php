<?php

declare(strict_types=1);

// Discipline detail pages: only the chrome shared by the six disciplines (labels, kickers, safety frame,
// services bridge, empty field log, photo captions). Name, definition and facts live in
// App\Support\Disciplines; the fact band renders nothing until real figures are supplied.
return [
    // %s = the localized discipline name (App\Support\Disciplines::viewModel).
    'meta' => '%s, beoefend en gedocumenteerd in Wallonië. Terrein, kader van de praktijk, en wat de discipline uw locatiewerk en actiebeelden oplevert.',

    // Hero + section kickers (mono, uppercased by the theme).
    'kicker_world' => 'verkennen',
    'kicker_discipline' => 'discipline',
    'kicker_of' => 'van',
    'sec_field_kick' => 'terrein',
    'sec_practice_kick' => 'praktijk',
    'sec_bridge_kick' => 'producties',
    'sec_log_kick' => 'logboek',
    'sec_others_kick' => 'disciplines',

    // 01 · On the field. Heading + transfer label are chrome; the lived account
    // (field prose + transfer line) is per-discipline in App\Support\Disciplines.
    'field_h2' => 'Op het terrein',
    'field_transfer_label' => 'Wat de discipline aanleert:',

    // 02 · Where and how + the safety frame.
    'practice_h2' => 'Waar en hoe',
    'where_spots_note' => 'De soorten spots en de toegangsnotities staan op de locatiekaart, niet hier.',
    'where_locations_cta' => 'Open de locatiekaart',

    // Safety frame · factual, responsible, never dramatised, never glorified. The
    // kicker is chrome; lead, the three "nots" and the close are per-discipline in
    // App\Support\Disciplines (each discipline's specific safety points).
    'frame_kick' => 'kader //',

    // 03 · Bridge to the explore services. Generic, no figures.
    'bridge_h2' => 'Wat het uw producties oplevert',
    'bridge_intro' => 'Deze terreinen beoefenen is wat het locatiewerk betrouwbaar maakt: weten waar een camera staat, waar een atleet door kan, en wat realistisch is voordat een ploeg wordt geboekt.',
    'bridge_a' => 'Decor- en locatiescouting: gekwalificeerde spots, toegang en beperkingen gedocumenteerd.',
    'bridge_b' => 'Actiefoto en -video: van binnen de beweging uit geschoten, op moeilijk terrein.',
    'bridge_c' => 'Terreinondersteuning en veiligheid: aanlooplogistiek, setveiligheid in onaangelegde omgevingen.',
    'bridge_cta' => 'Een project bespreken',

    // 04 · Field log. Two states drawn; the empty one shows for now.
    'log_h2' => 'Veldlogboek',
    'log_intro' => 'Korte, gedateerde vermeldingen, toegevoegd wanneer er iets te zeggen is. De sectie mag leeg blijven.',
    'log_state_label' => 'staat // nul vermeldingen',
    'log_empty' => 'eerste vermelding in de maak // het logboek vult zich op het ritme van het terrein.',

    // 05 · The five other terrains.
    'others_h2' => 'De vijf andere terreinen',
    'others_more_locations' => 'de geplotte locaties',
    'others_more_gear' => 'de terreinuitrusting',

    // Photo placeholders (real photos swap in later at the same geometry).
    'photo_frame' => 'foto // toe te voegen',
    'photo_credit' => 'foto Lenny Obez',
    'photo_cap' => 'beeld volgt',

    // ARIA labels.
    'facts_aria' => 'Feiten',
    'field_photos_aria' => 'Terreinfoto’s',
    'frame_aria' => 'Kader van de praktijk',
    'others_aria' => 'Andere disciplines',

    // Fact-band labels (rendered only once a real value is filled in).
    'fact_years' => 'praktijk',
    'fact_years_unit' => 'jr',
    'fact_years_note' => 'doorlopend',
    'fact_terrain' => 'terrein',
    'fact_terrain_note' => 'Wallonië',
    'fact_spots' => 'gedocumenteerde spots',
    'fact_spots_note' => 'met toegangsnotities',
];
