<?php

declare(strict_types=1);

return [
    // Inline subscribe form (blog + article pages)
    'label_email' => 'Email address',
    'ph_email' => 'you@example.com',
    'gdpr' => 'Double opt-in, one-click unsubscribe, your address is never shared.',

    // Form errors
    'error_email' => 'Please enter a valid email address.',
    'error_rate' => 'You have sent several requests recently. Please wait a little and try again.',
    'error_generic' => 'Something went wrong on my side. Please try again in a few minutes.',

    // Status page states
    'subscribed_title' => 'Check your inbox',
    'subscribed_message' => 'One more step: I sent you an email with a confirmation link. Nothing is active until you click it.',
    'already_title' => 'You are already subscribed',
    'already_message' => 'This address is already confirmed on the list. Nothing to do.',
    'error_title' => 'That did not work',
    'confirmed_title' => 'Subscription confirmed',
    'confirmed_message' => 'Done. New posts will land in your inbox from now on. Every email carries a one-click unsubscribe link.',
    'unsubscribed_title' => 'You are unsubscribed',
    'unsubscribed_message' => 'Your address has been deleted from the list, not archived, not kept. Sorry to see you go.',
    'invalid_title' => 'This link is not valid',
    'invalid_message' => 'The link has already been used or never existed. If you meant to subscribe, use the form on the blog.',
    'back_to_blog' => 'Back to the blog',

    // Page meta
    'meta_description' => 'Newsletter subscription for lennyobez.com: double opt-in confirmation and one-click unsubscribe.',

    // Confirmation email (plain text)
    'mail_subject' => 'Confirm your subscription to lennyobez.com',
    'mail_intro' => 'You (or someone using this address) asked to receive new posts from lennyobez.com. To confirm, open this link:',
    'mail_ignore' => 'If this was not you, ignore this email: without confirmation, nothing is stored active and you will never hear from me again.',
    'mail_unsubscribe_note' => 'Already confirmed and changed your mind? One click removes your address for good:',
];
