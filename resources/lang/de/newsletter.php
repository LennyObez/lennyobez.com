<?php

declare(strict_types=1);

return [
    // Inline subscribe form (blog + article pages)
    'label_email' => 'E-Mail-Adresse',
    'ph_email' => 'sie@beispiel.com',
    'gdpr' => 'Double-Opt-in, Abmeldung mit einem Klick, Ihre Adresse wird nie weitergegeben.',

    // Form errors
    'error_email' => 'Bitte geben Sie eine gültige E-Mail-Adresse ein.',
    'error_rate' => 'Sie haben kürzlich mehrere Anfragen gesendet. Warten Sie kurz und versuchen Sie es erneut.',
    'error_generic' => 'Auf meiner Seite ist etwas schiefgelaufen. Versuchen Sie es in einigen Minuten erneut.',

    // Status page states
    'subscribed_title' => 'Prüfen Sie Ihr Postfach',
    'subscribed_message' => 'Noch ein Schritt: Ich habe Ihnen eine E-Mail mit einem Bestätigungslink gesendet. Nichts ist aktiv, bis Sie darauf klicken.',
    'already_title' => 'Sie sind bereits angemeldet',
    'already_message' => 'Diese Adresse ist auf der Liste bereits bestätigt. Es gibt nichts zu tun.',
    'error_title' => 'Das hat nicht geklappt',
    'confirmed_title' => 'Anmeldung bestätigt',
    'confirmed_message' => 'Erledigt. Neue Beiträge landen ab jetzt in Ihrem Postfach. Jede E-Mail enthält einen Abmeldelink mit einem Klick.',
    'unsubscribed_title' => 'Sie sind abgemeldet',
    'unsubscribed_message' => 'Ihre Adresse wurde von der Liste gelöscht, nicht archiviert, nicht aufbewahrt. Schade, dass Sie gehen.',
    'invalid_title' => 'Dieser Link ist nicht gültig',
    'invalid_message' => 'Der Link wurde bereits verwendet oder hat nie existiert. Wollten Sie sich anmelden, nutzen Sie das Formular im Blog.',
    'back_to_blog' => 'Zurück zum Blog',

    // Page meta
    'meta_description' => 'Newsletter-Anmeldung für lennyobez.com: Bestätigung per Double-Opt-in und Abmeldung mit einem Klick.',

    // Confirmation email (plain text)
    'mail_subject' => 'Bestätigen Sie Ihre Anmeldung bei lennyobez.com',
    'mail_intro' => 'Sie (oder jemand mit dieser Adresse) haben darum gebeten, neue Beiträge von lennyobez.com zu erhalten. Öffnen Sie zur Bestätigung diesen Link:',
    'mail_ignore' => 'Waren Sie das nicht, ignorieren Sie diese E-Mail: Ohne Bestätigung wird nichts aktiviert und Sie hören nie wieder von mir.',
    'mail_unsubscribe_note' => 'Bereits bestätigt und umentschieden? Ein Klick löscht Ihre Adresse endgültig:',
];
