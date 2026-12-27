<?php
// Site-wide settings. Change these here and every page follows.
const SITE_NAME     = 'Grozex';
const SITE_URL      = 'https://grozex.com';
const CONTACT_EMAIL = 'hello@grozex.com';      // Enquiries are sent here. The mailbox must exist.
const MAIL_FROM     = 'website@grozex.com';    // Sender address on this domain.

const ADDRESS       = 'House 8, Road 1, Future Town, Mohammadpur, Dhaka, Bangladesh';

function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
