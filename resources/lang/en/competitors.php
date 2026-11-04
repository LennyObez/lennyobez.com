<?php

declare(strict_types=1);

// Shared scaffolding of the comparison pages; each competitor's own sentences live in its private entry.
// Criteria must stay objective, verifiable and non-denigrating; "not published" (nc_*) is never a judgement.

return [
    // Head
    'meta_title' => 'Alternative to %s · Lenny Obez',
    'meta_desc' => '%s or Lenny Obez, freelance web developer in Huy? A factual, dated comparison: public prices, code ownership, recurring costs, reviews.',

    // Hero
    'hero_kicker' => 'alternative',
    'h1' => 'Alternative to %s: compare before you choose',
    'lead' => 'This page compares, point by point and on dated public data, the offer from %1$s (%2$s) and that of Lenny Obez, a freelance web developer in Huy. You decide what suits your project.',
    'hero_legal' => 'objective, verifiable criteria // dated sources below the table',
    'cta_quote' => 'Get a quote',
    'cta_cases' => 'See the case studies',
    'cta_contact' => 'Send a message',

    // Comparison module
    'cmp_kicker' => 'comparison',
    'cmp_h2' => 'Seven criteria, two columns',
    'cmp_intro' => 'Public, verifiable facts only. When something is not published, the cell says so, without interpretation.',
    'col_crit' => 'criterion //',
    'lenny_who' => 'freelance · Huy',
    'lenny_wholabel' => 'lenny obez //',
    'verified' => 'checked 10/07',

    // Column-header form words (article-free)
    'form_agency' => 'web agency',
    'form_freelance' => 'freelance developer',
    'form_individual' => 'sole trader',
    'form_company' => 'company',
    'form_collective' => 'collective presentation',

    // Criteria titles + "why it matters"
    'crit_pricing_title' => 'Publicly displayed prices',
    'crit_pricing_why' => 'Can you know the price before asking?',
    'crit_contact_title' => 'Who you deal with',
    'crit_contact_why' => 'Who answers, and who actually writes the code?',
    'crit_ownership_title' => 'Code and domain ownership',
    'crit_ownership_why' => 'What is left to you if you leave?',
    'crit_recurring_title' => 'Recurring costs in writing',
    'crit_recurring_why' => 'Hosting and maintenance, in black and white?',
    'crit_reviews_title' => 'Public reviews',
    'crit_reviews_why' => 'Rating, volume and platform, all checkable.',
    'crit_reply_title' => 'Stated response time',
    'crit_reply_why' => 'A written commitment, not a spoken promise.',
    'crit_langs_title' => 'Working languages',
    'crit_langs_why' => 'Quotes, exchanges and deliverables.',

    // Lenny column (constant across every page)
    'lenny_pricing_v' => 'Yes, full grid online',
    'lenny_pricing_sub' => 'from 1 500 € (showcase site)',
    'lenny_pricing_scope' => 'custom-built, technical SEO included',
    'lenny_contact_v' => 'The same person, from quote to code',
    'lenny_contact_sub' => 'a single contact, eleven years of practice',
    'lenny_ownership_v' => 'The client, contractually',
    'lenny_ownership_sub' => 'code, domain and data handed over on delivery',
    'lenny_recurring_v' => 'Yes, public grid',
    'lenny_recurring_sub' => 'hosting from 29 €/month, maintenance from 49 €/month',
    'lenny_reviews_v' => '4,8/5 on Google',
    'lenny_reviews_sub' => '17 reviews, read on 12/07/2026',
    'lenny_reply_v' => 'Within one business day',
    'lenny_reply_sub' => 'itemised, costed quote',
    'lenny_langs_v' => 'NL · FR · DE · EN',

    // Neutral "not published" states
    'nc' => 'Not published',
    'nc_pricing' => 'no price grid shown on the site on 12/07/2026',
    'nc_ownership' => 'ownership terms not published on 12/07/2026',
    'nc_recurring' => 'recurring amounts not stated on the site on 12/07/2026',
    'nc_reply' => 'no response time published on 12/07/2026',

    // Shared competitor fact phrasings (data comes as args)
    'v_pricing_public' => 'Yes, grid published',
    'nc_scope' => 'scope not published on 12/07/2026',
    'sub_from' => 'from %s €',
    'v_contact_solo' => 'A single developer',
    'v_contact_freelance' => 'Freelance',
    'v_contact_collective' => 'Collective presentation',
    'v_contact_company_team' => 'Company',
    'v_ownership_proprietary' => 'Built on a third-party CMS',
    'v_recurring_partial' => 'Partly costed',
    'v_reviews_score' => '%s/5 on Google',
    'v_reviews_none' => 'Profile without a published review',
    'v_reply_24h' => 'Quote stated within 24 h',
    'v_langs' => '%s',

    // Shared sub lines
    'sub_reviews_count' => '%s reviews published',
    'sub_reviews_count_one' => '%s review published',
    'sub_reviews_none' => 'active Google profile, no rating',
    'sub_reply_src' => 'stated on the site',
    'sub_langs_menu_en' => 'navigation menu in English',

    // Sources footer
    'src_label' => 'sources //',
    'src_google' => 'Google Business profile',
    'src_dated' => 'read on 12/07/2026',
    'src_archived' => 'screenshot archived at each reading',

    // Correction note
    'cmp_note' => 'Comparison built on objective, verifiable criteria from information published by %s and read on 12/07/2026. An error or an update? Write to me and the page is corrected within one business day.',

    // Fair-play section
    'common_kicker' => 'fair-play',
    'common_h2' => 'What we have in common',
    'common_p1' => '%s also offers web services. We often serve the same region and the same trades, and a project done well there beats one poorly framed here.',
    'common_p2' => 'What we share: %s.',
    'common_p3' => 'The real difference is one of structure, not quality: depending on your project, one or the other is the right choice.',

    // Proof section
    'proof_kicker' => 'evidence',
    'proof_h2' => 'Three projects to examine',
    'proof_intro' => 'Checkable references, each with a verifiable figure. The full index runs to about a hundred projects over eleven years.',
    'proof_gebel_client' => 'IWC and the municipalities, 2024 elections',
    'proof_gebel_metric' => '4 500 visitors on polling day',
    'proof_ynnova_client' => 'Sports retail group, 23 shops',
    'proof_ynnova_metric' => 'gross margin ×8,12 over 2.5 years',
    'proof_naturhome_client' => 'Timber construction, multilingual site',
    'proof_naturhome_metric' => '×2 keywords in Google top 3',
    'quote_k' => 'client voice //',

    // FAQ (native details)
    'faq_kicker' => 'questions',
    'faq_h2' => 'Frequently asked questions',
    'faq_migrate_q' => 'Can I migrate from %s?',
    'faq_migrate_a' => 'Yes. Migration is free: the site, domain and data are taken over with no service interruption. A written status report precedes any work.',
    'faq_online_q' => 'Will my site stay online during the migration?',
    'faq_online_a' => 'Yes. The new site is prepared on a test environment; the switch happens as the last step, usually in under an hour.',
    'faq_data_q' => 'What happens to my domain name and my data?',
    'faq_data_a' => 'They belong to you. The domain is transferred to your name if it is not already, and the data stays hosted in the European Union.',
    'faq_best_q' => 'What if %s is still the best choice for me?',
    'faq_best_a' => 'Then stay with them, honestly. If your project needs a full team on a continuous basis, or skills I do not have, I will tell you at the first exchange.',

    // Closing band
    'close_kicker' => 'contact',
    'close_h2' => 'Compare on the evidence',
    'close_body' => 'Describe your project: you receive a costed quote, itemised line by line, within one business day. Free and with no commitment.',
];
