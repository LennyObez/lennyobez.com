<?php

declare(strict_types=1);

// Discipline detail pages: only the chrome shared by the six disciplines (labels, kickers, safety frame,
// services bridge, empty field log, photo captions). Name, definition and facts live in
// App\Support\Disciplines; the fact band renders nothing until real figures are supplied.
return [
    // %s = the localized discipline name (App\Support\Disciplines::viewModel).
    'meta' => '%s, practised and documented in Wallonia. Terrain, practice framing, and what the discipline brings to your scouting and action footage.',

    // Hero + section kickers (mono, uppercased by the theme).
    'kicker_world' => 'explore',
    'kicker_discipline' => 'discipline',
    'kicker_of' => 'of',
    'sec_field_kick' => 'field',
    'sec_practice_kick' => 'practice',
    'sec_bridge_kick' => 'productions',
    'sec_log_kick' => 'log',
    'sec_others_kick' => 'disciplines',

    // 01 · On the field. Heading + transfer label are chrome; the lived account
    // (field prose + transfer line) is per-discipline in App\Support\Disciplines.
    'field_h2' => 'On the field',
    'field_transfer_label' => 'What the discipline teaches:',

    // 02 · Where and how + the safety frame.
    'practice_h2' => 'Where and how',
    'where_spots_note' => 'Spot types and access notes are listed on the locations map, not here.',
    'where_locations_cta' => 'Open the locations map',

    // Safety frame · factual, responsible, never dramatised, never glorified. The
    // kicker is chrome; lead, the three "nots" and the close are per-discipline in
    // App\Support\Disciplines (each discipline's specific safety points).
    'frame_kick' => 'frame //',

    // 03 · Bridge to the explore services. Generic, no figures.
    'bridge_h2' => 'What it brings to your productions',
    'bridge_intro' => 'Practising these terrains is what makes the location work reliable: knowing where a camera sits, where an athlete can pass, and what is realistic before a crew is booked.',
    'bridge_a' => 'Set and location scouting: qualified spots, access and constraints documented.',
    'bridge_b' => 'Action photo and video: shot from inside the movement, on difficult terrain.',
    'bridge_c' => 'Field support and safety: approach logistics, plateau safety in unmanaged environments.',
    'bridge_cta' => 'Discuss a project',

    // 04 · Field log. Two states drawn; the empty one shows for now.
    'log_h2' => 'Field log',
    'log_intro' => 'Short, dated entries, added when there is something to say. The section can live empty.',
    'log_state_label' => 'state // zero entries',
    'log_empty' => 'First entry in writing // the notebook fills at the pace of the field.',

    // 05 · The five other terrains.
    'others_h2' => 'The five other terrains',
    'others_more_locations' => 'the plotted locations',
    'others_more_gear' => 'the field gear',

    // Photo placeholders (real photos swap in later at the same geometry).
    'photo_frame' => 'photo // to add',
    'photo_credit' => 'photo Lenny Obez',
    'photo_cap' => 'frame to come',

    // ARIA labels.
    'facts_aria' => 'Facts',
    'field_photos_aria' => 'Field photos',
    'frame_aria' => 'Practice frame',
    'others_aria' => 'Other disciplines',

    // Fact-band labels (rendered only once a real value is filled in).
    'fact_years' => 'practice',
    'fact_years_unit' => 'yrs',
    'fact_years_note' => 'continuous',
    'fact_terrain' => 'terrain',
    'fact_terrain_note' => 'Wallonia',
    'fact_spots' => 'documented spots',
    'fact_spots_note' => 'with access notes',
];
