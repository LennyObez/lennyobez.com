<?php

declare(strict_types=1);

return [
    // Inline subscribe form (blog + article pages)
    'label_email' => 'Adresse e-mail',
    'ph_email' => 'vous@exemple.com',
    'gdpr' => 'Double opt-in, désinscription en un clic, adresse jamais partagée.',

    // Form errors
    'error_email' => 'Veuillez saisir une adresse e-mail valide.',
    'error_rate' => 'Vous avez envoyé plusieurs demandes récemment. Patientez un peu, puis réessayez.',
    'error_generic' => 'Un problème est survenu de mon côté. Réessayez dans quelques minutes.',

    // Status page states
    'subscribed_title' => 'Vérifiez votre boîte mail',
    'subscribed_message' => 'Encore une étape : je vous ai envoyé un e-mail avec un lien de confirmation. Rien n’est actif tant que vous n’avez pas cliqué.',
    'already_title' => 'Vous êtes déjà abonné',
    'already_message' => 'Cette adresse est déjà confirmée sur la liste. Rien à faire.',
    'error_title' => 'Ça n’a pas fonctionné',
    'confirmed_title' => 'Abonnement confirmé',
    'confirmed_message' => 'C’est fait. Les nouveaux articles arriveront désormais dans votre boîte mail. Chaque e-mail contient un lien de désinscription en un clic.',
    'unsubscribed_title' => 'Vous êtes désinscrit',
    'unsubscribed_message' => 'Votre adresse a été supprimée de la liste, ni archivée, ni conservée. Au plaisir de vous revoir.',
    'invalid_title' => 'Ce lien n’est pas valide',
    'invalid_message' => 'Le lien a déjà été utilisé ou n’a jamais existé. Si vous vouliez vous abonner, utilisez le formulaire du blog.',
    'back_to_blog' => 'Retour au blog',

    // Page meta
    'meta_description' => 'Abonnement à la newsletter de lennyobez.com : confirmation en double opt-in et désinscription en un clic.',

    // Confirmation email (plain text)
    'mail_subject' => 'Confirmez votre abonnement à lennyobez.com',
    'mail_intro' => 'Vous (ou quelqu’un utilisant cette adresse) avez demandé à recevoir les nouveaux articles de lennyobez.com. Pour confirmer, ouvrez ce lien :',
    'mail_ignore' => 'Si ce n’était pas vous, ignorez cet e-mail : sans confirmation, rien n’est activé et vous n’entendrez plus jamais parler de moi.',
    'mail_unsubscribe_note' => 'Déjà confirmé et changé d’avis ? Un clic supprime votre adresse pour de bon :',
];
