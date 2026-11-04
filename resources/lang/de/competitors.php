<?php

declare(strict_types=1);

// Shared scaffolding of the comparison pages; each competitor's own sentences live in its private entry.

return [
    // Head
    'meta_title' => 'Alternative zu %s · Lenny Obez',
    'meta_desc' => '%s oder Lenny Obez, Webentwickler in Huy? Sachlicher, datierter Vergleich: Preise, Code-Eigentum, laufende Kosten und Bewertungen.',

    // Hero
    'hero_kicker' => 'alternative',
    'h1' => 'Alternative zu %s: vergleichen, bevor Sie wählen',
    'lead' => 'Diese Seite vergleicht, Punkt für Punkt und anhand datierter öffentlicher Daten, das Angebot von %1$s (%2$s) und das von Lenny Obez, freiberuflicher Webentwickler in Huy. Sie entscheiden, was zu Ihrem Projekt passt.',
    'hero_legal' => 'objektive, überprüfbare Kriterien // datierte Quellen unter der Tabelle',
    'cta_quote' => 'Angebot erhalten',
    'cta_cases' => 'Fallstudien ansehen',
    'cta_contact' => 'Nachricht senden',

    // Comparison module
    'cmp_kicker' => 'vergleich',
    'cmp_h2' => 'Sieben Kriterien, zwei Spalten',
    'cmp_intro' => 'Nur öffentliche, überprüfbare Fakten. Wenn etwas nicht veröffentlicht ist, sagt die Zelle das, ohne Deutung.',
    'col_crit' => 'kriterium //',
    'lenny_who' => 'freiberuflich · Huy',
    'lenny_wholabel' => 'lenny obez //',
    'verified' => 'geprüft am 10/07',

    // Column-header form words (article-free)
    'form_agency' => 'Webagentur',
    'form_freelance' => 'freiberuflicher Entwickler',
    'form_individual' => 'Einzelunternehmer',
    'form_company' => 'Gesellschaft',
    'form_collective' => 'kollektive Darstellung',

    // Criteria titles + "why it matters"
    'crit_pricing_title' => 'Öffentlich angezeigte Preise',
    'crit_pricing_why' => 'Kennen Sie den Preis, bevor Sie fragen?',
    'crit_contact_title' => 'Ansprechpartner',
    'crit_contact_why' => 'Wer antwortet, und wer schreibt wirklich den Code?',
    'crit_ownership_title' => 'Eigentum an Code und Domain',
    'crit_ownership_why' => 'Was bleibt Ihnen, wenn Sie gehen?',
    'crit_recurring_title' => 'Laufende Kosten schriftlich',
    'crit_recurring_why' => 'Hosting und Wartung, schwarz auf weiß?',
    'crit_reviews_title' => 'Öffentliche Bewertungen',
    'crit_reviews_why' => 'Note, Anzahl und Plattform, alles prüfbar.',
    'crit_reply_title' => 'Angekündigte Reaktionszeit',
    'crit_reply_why' => 'Eine schriftliche Zusage, kein mündliches Versprechen.',
    'crit_langs_title' => 'Arbeitssprachen',
    'crit_langs_why' => 'Angebote, Austausch und Lieferungen.',

    // Lenny column (constant across every page)
    'lenny_pricing_v' => 'Ja, vollständige Preisliste online',
    'lenny_pricing_sub' => 'ab 1 500 € (Visitenkarten-Website)',
    'lenny_pricing_scope' => 'maßgeschneidert entwickelt, technisches SEO inklusive',
    'lenny_contact_v' => 'Dieselbe Person, vom Angebot bis zum Code',
    'lenny_contact_sub' => 'ein einziger Ansprechpartner, elf Jahre Praxis',
    'lenny_ownership_v' => 'Der Kunde, vertraglich',
    'lenny_ownership_sub' => 'Code, Domain und Daten bei Lieferung übergeben',
    'lenny_recurring_v' => 'Ja, öffentliche Preisliste',
    'lenny_recurring_sub' => 'Hosting ab 29 €/Monat, Wartung ab 49 €/Monat',
    'lenny_reviews_v' => '4,8/5 auf Google',
    'lenny_reviews_sub' => '17 Bewertungen, gelesen am 12/07/2026',
    'lenny_reply_v' => 'Innerhalb eines Werktags',
    'lenny_reply_sub' => 'beziffertes, detailliertes Angebot',
    'lenny_langs_v' => 'NL · FR · DE · EN',

    // Neutral "not published" states
    'nc' => 'Nicht veröffentlicht',
    'nc_pricing' => 'keine Preisliste auf der Website am 12/07/2026',
    'nc_ownership' => 'Eigentumsbedingungen nicht veröffentlicht am 12/07/2026',
    'nc_recurring' => 'laufende Beträge auf der Website nicht beziffert am 12/07/2026',
    'nc_reply' => 'keine Reaktionszeit veröffentlicht am 12/07/2026',

    // Shared competitor fact phrasings (data comes as args)
    'v_pricing_public' => 'Ja, Preisliste veröffentlicht',
    'nc_scope' => 'Umfang nicht veröffentlicht am 12/07/2026',
    'sub_from' => 'ab %s €',
    'v_contact_solo' => 'Ein einzelner Entwickler',
    'v_contact_freelance' => 'Freiberuflich',
    'v_contact_collective' => 'Kollektive Darstellung',
    'v_contact_company_team' => 'Gesellschaft',
    'v_ownership_proprietary' => 'Auf einem Fremd-CMS gebaut',
    'v_recurring_partial' => 'Teilweise beziffert',
    'v_reviews_score' => '%s/5 auf Google',
    'v_reviews_none' => 'Profil ohne veröffentlichte Bewertung',
    'v_reply_24h' => 'Angebot angekündigt binnen 24 h',
    'v_langs' => '%s',

    // Shared sub lines
    'sub_reviews_count' => '%s Bewertungen veröffentlicht',
    'sub_reviews_count_one' => '%s Bewertung veröffentlicht',
    'sub_reviews_none' => 'aktives Google-Profil, keine Note',
    'sub_reply_src' => 'auf der Website angegeben',
    'sub_langs_menu_en' => 'Navigationsmenü auf Englisch',

    // Sources footer
    'src_label' => 'quellen //',
    'src_google' => 'Google-Unternehmensprofil',
    'src_dated' => 'gelesen am 12/07/2026',
    'src_archived' => 'Screenshot bei jeder Erhebung archiviert',

    // Correction note
    'cmp_note' => 'Vergleich auf objektiven, überprüfbaren Kriterien, aus von %s veröffentlichten und am 12/07/2026 gelesenen Informationen. Ein Fehler oder eine Aktualisierung? Schreiben Sie mir, die Seite wird binnen eines Werktags korrigiert.',

    // Fair-play section
    'common_kicker' => 'fair-play',
    'common_h2' => 'Was wir gemeinsam haben',
    'common_p1' => '%s bietet ebenfalls Webdienste an. Wir bedienen oft dieselbe Region und dieselben Berufe, und ein gut geführtes Projekt bei ihnen ist besser als ein schlecht umrissenes bei mir.',
    'common_p2' => 'Was wir teilen: %s.',
    'common_p3' => 'Der wahre Unterschied ist einer der Struktur, nicht der Qualität: je nach Projekt ist das eine oder das andere die richtige Wahl.',

    // Proof section
    'proof_kicker' => 'belege',
    'proof_h2' => 'Drei Projekte zum Prüfen',
    'proof_intro' => 'Einsehbare Referenzen, jede mit einer überprüfbaren Zahl. Der vollständige Index umfasst rund hundert Projekte in elf Jahren.',
    'proof_gebel_client' => 'IWC und die Gemeinden, Wahlen 2024',
    'proof_gebel_metric' => '4 500 Besucher am Wahltag',
    'proof_ynnova_client' => 'Sportvertriebsgruppe, 23 Geschäfte',
    'proof_ynnova_metric' => 'Bruttomarge ×8,12 in 2,5 Jahren',
    'proof_naturhome_client' => 'Holzbau, mehrsprachige Website',
    'proof_naturhome_metric' => '×2 Keywords in den Google-Top-3',
    'quote_k' => 'kundenstimme //',

    // FAQ (native details)
    'faq_kicker' => 'fragen',
    'faq_h2' => 'Häufige Fragen',
    'faq_migrate_q' => 'Kann ich von %s migrieren?',
    'faq_migrate_a' => 'Ja. Die Migration ist kostenlos: Website, Domain und Daten werden ohne Unterbrechung übernommen. Eine schriftliche Bestandsaufnahme geht jedem Eingriff voraus.',
    'faq_online_q' => 'Bleibt meine Website während der Migration online?',
    'faq_online_a' => 'Ja. Die neue Website wird in einer Testumgebung vorbereitet; die Umschaltung erfolgt als letzter Schritt, meist in unter einer Stunde.',
    'faq_data_q' => 'Was geschieht mit meinem Domainnamen und meinen Daten?',
    'faq_data_a' => 'Sie gehören Ihnen. Die Domain wird auf Ihren Namen übertragen, falls noch nicht geschehen, und die Daten bleiben in der Europäischen Union gehostet.',
    'faq_best_q' => 'Und wenn %s doch die beste Wahl für mich bleibt?',
    'faq_best_a' => 'Dann bleiben Sie dabei, ehrlich. Wenn Ihr Projekt ein ganzes Team im Dauerbetrieb oder Fähigkeiten braucht, die ich nicht habe, sage ich Ihnen das beim ersten Austausch.',

    // Closing band
    'close_kicker' => 'kontakt',
    'close_h2' => 'Vergleichen Sie anhand von Fakten',
    'close_body' => 'Beschreiben Sie Ihr Projekt: Sie erhalten ein beziffertes, Zeile für Zeile detailliertes Angebot binnen eines Werktags. Kostenlos und unverbindlich.',
];
