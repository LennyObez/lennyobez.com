<?php

declare(strict_types=1);

// Shared scaffolding of the comparison pages; each competitor's own sentences live in its private entry.
// French text uses narrow no-break spaces (U+202F), except in meta_title and meta_desc (HTML attributes).

return [
    // Head
    'meta_title' => 'Alternative à %s · Lenny Obez',
    'meta_desc' => '%s ou Lenny Obez, développeur web à Huy ? Comparaison factuelle et datée : tarifs publics, propriété du code, coûts récurrents, avis.',

    // Hero
    'hero_kicker' => 'alternative',
    'h1' => 'Alternative à %s : comparer avant de choisir',
    'lead' => 'Cette page compare, critère par critère et sur des données publiques datées, l’offre de %1$s (%2$s) et celle de Lenny Obez, développeur web indépendant à Huy. À vous de juger ce qui convient à votre projet.',
    'hero_legal' => 'critères objectifs et vérifiables // sources datées en pied de tableau',
    'cta_quote' => 'Recevoir un devis',
    'cta_cases' => 'Voir les études de cas',
    'cta_contact' => 'Écrire un message',

    // Comparison module
    'cmp_kicker' => 'comparaison',
    'cmp_h2' => 'Sept critères, deux colonnes',
    'cmp_intro' => 'Uniquement des faits publics et vérifiables. Quand une information n’est pas publiée, la cellule le dit, sans interprétation.',
    'col_crit' => 'critère //',
    'lenny_who' => 'indépendant · Huy',
    'lenny_wholabel' => 'lenny obez //',
    'verified' => 'vérifié le 10/07',

    // Column-header form words (article-free)
    'form_agency' => 'agence web',
    'form_freelance' => 'développeur indépendant',
    'form_individual' => 'indépendant',
    'form_company' => 'société',
    'form_collective' => 'présentation collective',

    // Criteria titles + "why it matters"
    'crit_pricing_title' => 'Tarifs affichés publiquement',
    'crit_pricing_why' => 'Peut-on connaître le prix avant de demander ?',
    'crit_contact_title' => 'Interlocuteur',
    'crit_contact_why' => 'Qui répond, et qui code réellement ?',
    'crit_ownership_title' => 'Propriété du code et du domaine',
    'crit_ownership_why' => 'Que reste-t-il à vous si vous partez ?',
    'crit_recurring_title' => 'Coûts récurrents écrits',
    'crit_recurring_why' => 'Hébergement et maintenance, noir sur blanc ?',
    'crit_reviews_title' => 'Avis publics',
    'crit_reviews_why' => 'Note, volume et plateforme, tout est vérifiable.',
    'crit_reply_title' => 'Délai de réponse annoncé',
    'crit_reply_why' => 'Un engagement écrit, pas une promesse orale.',
    'crit_langs_title' => 'Langues de travail',
    'crit_langs_why' => 'Devis, échanges et livrables.',

    // Lenny column (constant across every page)
    'lenny_pricing_v' => 'Oui, grille complète en ligne',
    'lenny_pricing_sub' => 'à partir de 1 500 € (site vitrine)',
    'lenny_pricing_scope' => 'développé sur mesure, SEO technique inclus',
    'lenny_contact_v' => 'La même personne, du devis au code',
    'lenny_contact_sub' => 'un seul interlocuteur, onze ans de pratique',
    'lenny_ownership_v' => 'Le client, contractuellement',
    'lenny_ownership_sub' => 'code, domaine et données cédés à la livraison',
    'lenny_recurring_v' => 'Oui, grille publique',
    'lenny_recurring_sub' => 'hébergement dès 29 €/mois, maintenance dès 49 €/mois',
    'lenny_reviews_v' => '4,8/5 sur Google',
    'lenny_reviews_sub' => '17 avis, relevés le 12/07/2026',
    'lenny_reply_v' => 'Sous un jour ouvré',
    'lenny_reply_sub' => 'devis chiffré et détaillé',
    'lenny_langs_v' => 'NL · FR · DE · EN',

    // Neutral "not published" states
    'nc' => 'Non communiqué',
    'nc_pricing' => 'aucune grille de prix affichée sur le site au 12/07/2026',
    'nc_ownership' => 'conditions de propriété non publiées au 12/07/2026',
    'nc_recurring' => 'montants récurrents non chiffrés sur le site au 12/07/2026',
    'nc_reply' => 'aucun délai de réponse publié au 12/07/2026',

    // Shared competitor fact phrasings (data comes as args)
    'v_pricing_public' => 'Oui, grille publiée',
    'nc_scope' => 'périmètre non communiqué au 12/07/2026',
    'sub_from' => 'à partir de %s €',
    'v_contact_solo' => 'Un développeur seul',
    'v_contact_freelance' => 'Freelance',
    'v_contact_collective' => 'Présentation collective',
    'v_contact_company_team' => 'Société',
    'v_ownership_proprietary' => 'Bâti sur un CMS tiers',
    'v_recurring_partial' => 'En partie chiffré',
    'v_reviews_score' => '%s/5 sur Google',
    'v_reviews_none' => 'Fiche sans avis publié',
    'v_reply_24h' => 'Devis annoncé sous 24 h',
    'v_langs' => '%s',

    // Shared sub lines
    'sub_reviews_count' => '%s avis publiés',
    'sub_reviews_count_one' => '%s avis publié',
    'sub_reviews_none' => 'fiche Google active, aucune note',
    'sub_reply_src' => 'mention relevée sur le site',
    'sub_langs_menu_en' => 'menu de navigation en anglais',

    // Sources footer
    'src_label' => 'sources //',
    'src_google' => 'fiche Google Business',
    'src_dated' => 'relevé le 12/07/2026',
    'src_archived' => 'capture d’écran archivée à chaque relevé',

    // Correction note
    'cmp_note' => 'Comparaison établie sur des critères objectifs et vérifiables, à partir d’informations publiées par %s et relevées le 12/07/2026. Une erreur ou une mise à jour ? Écrivez-moi, la page est corrigée sous un jour ouvré.',

    // Fair-play section
    'common_kicker' => 'fair-play',
    'common_h2' => 'Ce que nous avons en commun',
    'common_p1' => '%s propose aussi des services web. Nous servons souvent la même région et les mêmes métiers, et un projet bien mené chez eux vaut mieux qu’un projet mal cadré chez moi.',
    'common_p2' => 'Ce que nous partageons : %s.',
    'common_p3' => 'La vraie différence est de structure, pas de qualité : selon votre projet, l’un ou l’autre est le bon choix.',

    // Proof section
    'proof_kicker' => 'preuves',
    'proof_h2' => 'Trois projets à examiner',
    'proof_intro' => 'Des références consultables, avec un chiffre vérifiable chacune. L’index complet compte une centaine de projets en onze ans.',
    'proof_gebel_client' => 'IWC et les communes, élections 2024',
    'proof_gebel_metric' => '4 500 visiteurs le jour du scrutin',
    'proof_ynnova_client' => 'Groupe de distribution sport, 23 boutiques',
    'proof_ynnova_metric' => 'marge brute ×8,12 en 2,5 ans',
    'proof_naturhome_client' => 'Construction bois, site multilingue',
    'proof_naturhome_metric' => '×2 mots-clés en top 3 Google',
    'quote_k' => 'parole de client //',

    // FAQ (native details)
    'faq_kicker' => 'questions',
    'faq_h2' => 'Questions fréquentes',
    'faq_migrate_q' => 'Puis-je migrer depuis %s ?',
    'faq_migrate_a' => 'Oui. La migration est gratuite : reprise du site, du domaine et des données, sans interruption de service. Un état des lieux écrit précède toute intervention.',
    'faq_online_q' => 'Mon site restera-t-il en ligne pendant la migration ?',
    'faq_online_a' => 'Oui. Le nouveau site se prépare sur un environnement de test ; la bascule se fait en dernière étape, généralement en moins d’une heure.',
    'faq_data_q' => 'Que deviennent mon nom de domaine et mes données ?',
    'faq_data_a' => 'Ils vous appartiennent. Le domaine est transféré à votre nom si ce n’est pas déjà le cas, et les données restent hébergées dans l’Union européenne.',
    'faq_best_q' => 'Et si %s reste le meilleur choix pour moi ?',
    'faq_best_a' => 'Alors restez-y, sincèrement. Si votre projet demande une équipe entière en continu ou des compétences que je n’ai pas, je vous le dirai au premier échange.',

    // Closing band
    'close_kicker' => 'contact',
    'close_h2' => 'Comparez sur pièce',
    'close_body' => 'Décrivez votre projet : vous recevez un devis chiffré, détaillé ligne par ligne, sous un jour ouvré. Gratuit et sans engagement.',
];
