<?php

declare(strict_types=1);

// Privacy notice (GDPR art. 13). Written from the site's real processing
// inventory: contact form (email only, not stored), appointments table,
// double opt-in newsletter, server logs + anti-abuse filters.
return [
    'meta_title' => 'Privacy policy | Lenny Obez',
    'meta_description' => 'What lennyobez.com collects, why, on what legal basis, for how long, who has access and how to exercise your rights.',
    'page_heading' => 'Privacy policy',
    'page_intro' => 'What lennyobez.com collects, why, for how long and who can see it. Written to be read, not to be ticked.',
    'body' => <<<'HTML'
<h2>Who processes your data</h2>
<p>Obez, Lenny Ind., the sole proprietorship of Lenny Obez, Rue Ste Catherine 12/000A, 4500 Huy, Belgium. CBE and VAT BE 0713.634.146. Write to <a class="cloak-mail" data-u="contact" data-d="lennyobez.com">contact@lennyobez.com</a>.</p>
<p>There is no data protection officer: the business meets none of the criteria in article 37 GDPR. So I answer, directly.</p>

<h2>What I collect, and why</h2>

<h3>Contact form</h3>
<p>Name, email address, nature of the request, subject and message. These go to my mailbox and are <strong>not stored in the site database</strong>. Legal basis: pre-contractual steps taken at your request (article 6.1.b), or my legitimate interest in answering someone who writes to me (article 6.1.f) when your message is not about an assignment. Retention: three years from the last exchange, seven years if the request led to an invoice, under Belgian accounting obligations.</p>

<h3>Quote and booking requests</h3>
<p>Name, email address, type of work, preferred date, location, description of the need, language and request status. A fingerprint of your IP address is added, meaning an irreversible digest: it only serves to spot automated submissions and cannot be turned back into the address. This data is stored in the database. Legal basis and retention: same as the contact form.</p>

<h3>Newsletter</h3>
<p>Email address, language, confirmation date. Sign-up is double opt-in: until you click the confirmation link, nothing is sent to you. Legal basis: your consent (article 6.1.a), which you can withdraw at any time through the unsubscribe link in every message. Retention: until you unsubscribe.</p>

<h3>Technical logs and anti-abuse filters</h3>
<p>The server records requests with the IP address, timestamp, requested URL and the browser announced. These logs rotate and are overwritten. When a form submission is rejected by the anti-abuse filters, the reason is logged along with the fields entered, so that a real person wrongly blocked can be found and contacted again. Legal basis: my legitimate interest in keeping the service available and protecting it from automated submissions (article 6.1.f).</p>

<h2>Cookies</h2>
<p>This site sets no advertising cookies, no analytics cookies and no third-party trackers. It therefore shows no consent banner, having nothing to ask consent for.</p>
<p>Three strictly functional cookies may be set:</p>
<ul>
<li><code>locale</code>: remembers the language you chose. One year.</li>
<li><code>theme</code>: remembers light or dark. One year.</li>
<li><code>PULSAR_SESSION</code>: only on pages carrying a form, to secure the submission. Two hours.</li>
</ul>
<p>These fall under the consent exemption for trackers strictly necessary to the service you asked for.</p>

<h2>Who else has access</h2>
<p>Two processors, both established in the European Union:</p>
<ul>
<li><strong>Mailgun</strong>, Europe region, delivers the site's email.</li>
<li><strong>Amazon Web Services</strong>, Europe region, hosts the site and its database.</li>
</ul>
<p>No data is sold, rented or traded. No transfer outside the European Union takes place. A third party receives your data only where the law requires it of me.</p>

<h2>Your rights</h2>
<p>The GDPR gives you the right:</p>
<ul>
<li><strong>of access</strong>: to know whether I process data about you, and to obtain a copy;</li>
<li><strong>to rectification</strong>: to have inaccurate or incomplete data corrected;</li>
<li><strong>to erasure</strong>: to ask for deletion, except where a legal obligation requires me to keep it;</li>
<li><strong>to restriction</strong>: to have processing frozen while a dispute is settled;</li>
<li><strong>to portability</strong>: to receive your data in a machine-readable format, or have it transmitted;</li>
<li><strong>to object</strong>: to object to processing based on my legitimate interest;</li>
<li><strong>to withdraw consent</strong> at any time, without affecting what was done before.</li>
</ul>
<p>Write to <a class="cloak-mail" data-u="contact" data-d="lennyobez.com">contact@lennyobez.com</a>. I answer within a month. No identity document is asked for by default; I may ask for a clarification if there is reasonable doubt about who you are.</p>

<h2>Automated decisions</h2>
<p>No decision producing legal effects is taken automatically. The price calculators produce an indicative estimate, never a commitment, and no profiling is carried out.</p>

<h2>Complaints</h2>
<p>If my answer does not satisfy you, you can contact the Belgian Data Protection Authority:</p>
<ul>
<li>Rue de la Presse 35, 1000 Brussels, Belgium</li>
<li><a href="mailto:contact@apd-gba.be">contact@apd-gba.be</a></li>
<li><a href="https://www.dataprotectionauthority.be" target="_blank" rel="noopener">www.dataprotectionauthority.be</a></li>
</ul>
<p>You may also contact the authority of the country where you live.</p>

<h2>Security</h2>
<p>The site is served over HTTPS only. The session cookie is marked Secure, HttpOnly and SameSite=Strict. Forms are protected against cross-site submission. Should a breach present a high risk to your rights, I will tell you and notify the Authority within 72 hours.</p>

<h2>Changes</h2>
<p>Any change to this document is dated above. Substantial changes are announced to newsletter subscribers.</p>
HTML,
];
