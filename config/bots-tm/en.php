<?php
// TeleManager+ page copy (en). Generated structure; edit text freely. Same shape in all four languages.
return [
    'hero' => [
        'eyebrow' => 'Telegram bots',
        'sub' => 'Your whole business, managed inside Telegram.',
        'lead' => 'Bookings, reminders, payments, a team calendar, stock and an AI assistant, in the app your clients already open every day. Built for studios, salons and small services, and running today.',
        'cta' => 'Request a bot',
        'more' => 'See what it does',
        'note' => 'Czech, English, Russian and Ukrainian · nothing to install for your clients',
        'alt_home' => 'Client home: services, prices and a Book button',
        'alt_slots' => 'A client picks a time in the Telegram Mini App',
    ],
    'intro' => [
        'eyebrow' => 'What TeleManager+ does',
        'title' => 'One bot. Twelve jobs.',
        'lead' => 'Every feature below is part of the working reference build for a beauty studio. Each is tagged honestly: what works out of the box, what is optional, and what needs your own account first. Your bot gets the parts you need.',
    ],
    'tags' => [
        'inc' => 'Included',
        'opt' => 'Optional',
        'setup' => 'Needs setup',
        'unv' => 'Not yet verified live',
        'staff2' => 'Shows with 2+ staff',
        'loc2' => 'Shows with 2+ locations',
        'ai' => 'Needs an AI key',
        'new' => 'New, not yet checked live',
        'bank' => 'Needs the bank token',
    ],
    'legend' => [
        [
            'tag' => 'inc',
            'text' => 'works out of the box',
        ],
        [
            'tag' => 'opt',
            'text' => 'built, switched off until you want it',
        ],
        [
            'tag' => 'setup',
            'text' => 'needs your own account or key',
        ],
        [
            'tag' => 'unv',
            'text' => 'built and tested, not yet checked with the real third party',
        ],
    ],
    'sections' => [
        [
            'id' => 'clients',
            'num' => '01',
            'label' => 'Your clients',
            'title' => 'Booked in 3–5 taps,|at any hour',
            'lead' => 'Clients book where they already chat. No app to install, no account to create, no phone call to make. You wake up to a full calendar.',
            'chat' => null,
            'shots' => [
                [
                    'img' => 'c-home',
                    'cap' => 'Home: services, prices, one big Book button',
                ],
                [
                    'img' => 'c-slots',
                    'cap' => 'Only real free times, per day',
                ],
                [
                    'img' => 'c-summary',
                    'cap' => 'A clear summary before confirming',
                ],
            ],
            'args' => [
                [
                    'h' => 'Booking inside Telegram',
                    'p' => 'A service, add-ons, a person and a time in a few taps: in the Mini App or with plain chat buttons. Nothing to install, nothing to remember.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Only real free times',
                    'p' => 'Slots are built from the service, its add-ons, preparation time, working hours, days off and breaks. Two clients can never take the same slot.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Four languages, per client',
                    'p' => 'Czech, English, Russian and Ukrainian everywhere: app, messages, reminders. Each client chooses; you can add your own wording.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Choose a person, or “any available”',
                    'p' => 'Clients pick their master, or let the app pick whoever is free, so no calendar column stays empty.',
                    'tags' => ['staff2'],
                ],
                [
                    'h' => 'Choose a location',
                    'p' => 'With several branches the client chooses where to be served before choosing a time.',
                    'tags' => ['loc2'],
                ],
                [
                    'h' => 'Self-service reschedule and cancel',
                    'p' => 'Inside the window you set. Fewer messages for you, and you are told every time.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Waiting list',
                    'p' => 'A client can wait for a fuller day. When a slot frees up, it is offered with a time limit, so cancellations get refilled instead of lost.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Add to calendar',
                    'p' => 'A calendar file for every appointment, so the visit lands in the client’s own calendar.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Your brand, light and dark',
                    'p' => 'Follows Telegram’s theme; you set brand colours and your logo. It looks like your studio, not like a template.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Questions at booking',
                    'p' => 'Ask what you need to know before they arrive (“Which look do you want?”). Required answers must be given first. Health wording is refused; allergies use a consent flow.',
                    'tags' => ['opt'],
                ],
                [
                    'h' => 'Vouchers at checkout',
                    'p' => 'Clients enter a voucher code and the app checks it on the spot.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Privacy tools for clients',
                    'p' => 'A legal-information screen, a download of their own data and a one-tap “Delete my data”. GDPR-ready from day one.',
                    'tags' => ['inc'],
                ],
            ],
        ],
        [
            'id' => 'visit',
            'num' => '02',
            'label' => 'After the booking',
            'title' => 'Clients show up,|and come back',
            'lead' => 'Reminders that cut no-shows, aftercare that feels personal, and nudges that bring clients back for the next visit.',
            'chat' => [
                [
                    'k' => 'b',
                    'v' => 'Reminder: your visit is tomorrow at 14:30.',
                ],
                [
                    'k' => 'chips',
                    'v' => ['I’ll be there', 'Reschedule', 'Cancel'],
                ],
                [
                    'k' => 'me',
                    'v' => 'I’ll be there',
                ],
                [
                    'k' => 'b',
                    'v' => 'See you! After the visit I will send aftercare tips and a button to book your next fill.',
                ],
            ],
            'shots' => [
                [
                    'img' => 'c-card',
                    'cap' => 'The client card: vouchers, payments, history',
                ],
                [
                    'img' => 'p-after',
                    'cap' => 'Aftercare and refill reminders per service',
                ],
                [
                    'img' => 'p-reviews',
                    'cap' => 'Reviews with reply, hide and moderate',
                ],
                [
                    'img' => 'p-referral',
                    'cap' => 'Invite a friend: both sides win',
                ],
            ],
            'args' => [
                [
                    'h' => 'Reminders that get an answer',
                    'p' => 'A reminder before the visit with I’ll be there, Reschedule and Cancel buttons, and a nudge when nobody answers. Quiet hours: nobody is messaged at night.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Aftercare that feels personal',
                    'p' => 'Your own care text after each visit, with a button to book the next one.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => '“Time to come back” nudges',
                    'p' => 'A reminder to rebook after the number of days you set per service (for example a fill after three weeks).',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Reviews you control',
                    'p' => 'Only a client with a completed visit can review it, once. You can reply, hide or moderate (edits are marked). The public sees first names only.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Loyalty reward',
                    'p' => 'After the number of visits you set, a discount is offered automatically.',
                    'tags' => ['opt'],
                ],
                [
                    'h' => 'Invite a friend',
                    'p' => 'A personal link: the friend gets a coupon, the inviter is rewarded after the friend’s paid, completed visit. The inviter never learns who the friend is.',
                    'tags' => ['opt'],
                ],
                [
                    'h' => 'Offers without spam',
                    'p' => 'Broadcasts for offers; every ad carries an Unsubscribe button and a limit of one ad per client per period.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Satisfaction question',
                    'p' => 'One question on the review message. It never decides whether the client is offered the review link.',
                    'tags' => ['opt'],
                ],
            ],
        ],
        [
            'id' => 'owner',
            'num' => '03',
            'label' => 'You, the owner',
            'title' => 'The whole day|on one screen',
            'lead' => 'A calendar, a Today screen, requests to answer and quick actions. On your phone, and as a full admin on a computer.',
            'chat' => [
                [
                    'k' => 'b',
                    'v' => 'New booking: Wed 14:30, lash fill.',
                ],
                [
                    'k' => 'chips',
                    'v' => ['Confirm', 'Decline'],
                ],
                [
                    'k' => 'me',
                    'v' => 'Confirm',
                ],
                [
                    'k' => 'b',
                    'v' => 'Confirmed. The client has been notified.',
                ],
            ],
            'shots' => [
                [
                    'img' => 'a-today',
                    'cap' => 'Today: money, visits, requests, alerts',
                ],
                [
                    'img' => 'a-calendar',
                    'cap' => 'Calendar: one column per person',
                ],
                [
                    'img' => 'p-schedule',
                    'cap' => 'Booking rules and the time grid',
                ],
            ],
            'args' => [
                [
                    'h' => 'Today at a glance',
                    'p' => 'Cash today, visits today, requests waiting for an answer, payments to check and alerts, all on the first screen.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Calendar, day and week',
                    'p' => 'One column per team member. Tap an empty time to add an appointment, tap a booking for the card.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Confirm or decline in one tap',
                    'p' => 'An instant notice with Confirm and Decline, plus an evening agenda. Move, complete, mark no-show or cancel: every change tells the client.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Working hours your way',
                    'p' => 'Hours per person, exceptions for single days, days off, holidays, blocked time and preparation time that may overlap closing.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Booking rules',
                    'p' => 'Slot step, minimum notice, how far ahead clients can book and the cancellation cutoff, all set once.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Book on a client’s behalf',
                    'p' => 'Add a client yourself and book for them: phone bookings go into the same calendar.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Client view',
                    'p' => 'Open the app exactly as a client sees it (without the address) to check what your clients experience.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Order statuses',
                    'p' => 'Private team labels such as Paid or Waiting for a photo, set by hand or by simple rules. Clients never see them.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Automatic completion',
                    'p' => 'Visits close themselves after a set number of hours, so your history stays clean.',
                    'tags' => ['opt'],
                ],
                [
                    'h' => 'Set up in minutes',
                    'p' => 'A setup wizard and a launch checklist show what is still missing, plus built-in help in four languages.',
                    'tags' => ['inc'],
                ],
            ],
        ],
        [
            'id' => 'team',
            'num' => '04',
            'label' => 'Team and services',
            'title' => 'From one master|to a whole studio',
            'lead' => 'Each person has a profile, a colour and their own schedule. Masters see only their own work.',
            'chat' => null,
            'shots' => [
                [
                    'img' => 'a-team',
                    'cap' => 'Staff with their hours and commission',
                ],
                [
                    'img' => 'a-services',
                    'cap' => 'Services, add-ons and prices',
                ],
                [
                    'img' => 'p-locations',
                    'cap' => 'Several branches',
                ],
            ],
            'args' => [
                [
                    'h' => 'Several people, one calendar',
                    'p' => 'Each has a profile (bio, years of experience, portfolio link), a colour and their own schedule.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Who does what',
                    'p' => 'Per person, services they do not offer are excluded, add-ons included. Clients only see valid choices.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Roles that fit',
                    'p' => 'Owner, administrator (owner powers) and master (sees and edits only their own work). A person’s Telegram account is linked to their profile by you.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Commission and payouts',
                    'p' => 'Commission per person in basis points, and payouts recorded, so month-end is no puzzle.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Services in four languages',
                    'p' => 'Length, preparation time, price in whole crowns, “from” price, categories, drag-to-order and add-ons.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Staff-only services',
                    'p' => 'Visible and bookable only to staff, hidden from clients and from statistics. Perfect for tests and internal use.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Several branches',
                    'p' => 'Per-day places, hours and exceptions per location, and which services each location offers.',
                    'tags' => ['loc2'],
                ],
                [
                    'h' => 'Translation on autopilot',
                    'p' => 'Service names and texts are translated into the other languages for you.',
                    'tags' => ['ai'],
                ],
            ],
        ],
        [
            'id' => 'money',
            'num' => '05',
            'label' => 'Money',
            'title' => 'Every crown|accounted for',
            'lead' => 'Every booking carries its own variable symbol, so every payment can be matched. Only verified money counts as paid, everywhere.',
            'chat' => null,
            'shots' => [
                [
                    'img' => 'p-payments',
                    'cap' => 'Payments to check and to return',
                ],
                [
                    'img' => 'p-finance',
                    'cap' => 'Finance: earned, paid, to verify, to return',
                ],
                [
                    'img' => 'p-returns',
                    'cap' => 'Returns list: only the owner marks money returned',
                ],
                [
                    'img' => 'c-card',
                    'cap' => 'Voucher and payment history for the client',
                ],
            ],
            'args' => [
                [
                    'h' => 'Cash, bank transfer or card',
                    'p' => 'Bank transfer with an automatic Czech QR Platba code; a deposit or the full price, chosen by you. In plain chat booking a required deposit really blocks the booking until it is paid.',
                    'tags' => ['opt'],
                ],
                [
                    'h' => 'Variable symbol per booking',
                    'p' => 'Every booking item has its own variable symbol, so every payment can be matched with certainty.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Bank check',
                    'p' => 'The app reads your bank account and marks matching payments as received. A person verifies before it counts as paid.',
                    'tags' => ['bank'],
                ],
                [
                    'h' => 'Card payment',
                    'p' => 'Through Telegram, or via a Stripe Checkout route. Clients see the card option only when it is live.',
                    'tags' => ['setup', 'unv'],
                ],
                [
                    'h' => 'Unpaid-booking rule',
                    'p' => 'A nudge, then a release of bookings that stay unpaid past the deadline. Money that was reported or received is never cancelled; trusted clients are exempt.',
                    'tags' => ['opt'],
                ],
                [
                    'h' => 'Vouchers',
                    'p' => 'Sell or issue, send a card to the client, extend, reissue or void. Scan the voucher QR with Telegram’s scanner (typed code as a fallback).',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Refunds and returns',
                    'p' => 'When a paid booking is cancelled, the money appears in a returns list. Only the owner marks it returned.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Finance overview and reports',
                    'p' => 'Earned, paid, to verify, to return, outstanding and vouchers, and reports for a period. Staff-only test data is always excluded.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'PDF receipts',
                    'p' => 'Numbered without gaps and built from your business details. Marked “needs review by an accountant” until you confirm. Not for VAT payers.',
                    'tags' => ['setup'],
                ],
            ],
        ],
        [
            'id' => 'crm',
            'num' => '06',
            'label' => 'Clients and protection',
            'title' => 'Know your clients,|keep the good ones',
            'lead' => 'A searchable client list with labels, standing and notes, and protection against fake and repeated bookings.',
            'chat' => null,
            'shots' => [
                [
                    'img' => 'p-marketing',
                    'cap' => 'Offers to clients, a test send first',
                ],
                [
                    'img' => 'p-statuses',
                    'cap' => 'Private labels and rules',
                ],
                [
                    'img' => 'p-protect',
                    'cap' => 'Protection mode and strikes',
                ],
            ],
            'args' => [
                [
                    'h' => 'Client list and search',
                    'p' => 'Everyone who ever booked, with visit history, notes and all actions in one card.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Labels and rules',
                    'p' => 'Custom labels such as VIP, added by hand or by a rule (“when paid in full, add Paid”).',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Client standing',
                    'p' => 'Trusted, restricted or banned, with reasons and strikes for no-shows and late cancellations.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Notes and “ask the master”',
                    'p' => 'Notes to the master and a thread for client questions, so nothing is lost in a chat scroll.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Protection against abuse',
                    'p' => 'Limits on bookings, a ladder of strikes, a protection mode, signals for suspicious accounts and a way to restrict a whole cluster of accounts with an undo window.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Extra client facts',
                    'p' => 'Up to eight extra facts per client (text, choice, yes/no), visible only to the owner and administrators, never health data.',
                    'tags' => ['opt'],
                ],
            ],
        ],
        [
            'id' => 'website',
            'num' => '07',
            'label' => 'Your website',
            'title' => 'Clients without Telegram|can book too',
            'lead' => 'On your website the booking sheet first asks “Continue with Telegram” or “Continue on website”. Both end in the same calendar, with the same rules.',
            'chat' => [
                [
                    'k' => 'b',
                    'v' => 'New website request: Fri 16:00, lash fill. Confirm?',
                ],
                [
                    'k' => 'chips',
                    'v' => ['Confirm', 'Decline'],
                ],
            ],
            'shots' => [
                [
                    'img' => 'p-website',
                    'cap' => 'The website connection in the admin',
                ],
                [
                    'img' => 'c-slots',
                    'cap' => 'The same times as in Telegram',
                ],
            ],
            'args' => [
                [
                    'h' => 'A booking button for your site',
                    'p' => 'A ready booking button or page for your own website, with an allowed-sites list.',
                    'tags' => ['opt'],
                ],
                [
                    'h' => 'Branch, service, specialist, time',
                    'p' => 'The visitor picks a branch, a service, a specialist (“anyone available” or a person) and a day and time, then enters name, phone and consent.',
                    'tags' => ['opt'],
                ],
                [
                    'h' => 'Always a request, never a surprise',
                    'p' => 'A website booking is always pending and never confirmed automatically. The studio is told at once, and several new accounts booking quickly raise an alert.',
                    'tags' => ['opt'],
                ],
                [
                    'h' => 'One source of truth',
                    'p' => 'Times, prices, team and hours come live from the same system as the Telegram app. A taken time is refused; an open sheet re-reads its times.',
                    'tags' => ['opt'],
                ],
                [
                    'h' => 'E-mail to the guest',
                    'p' => 'The guest gets e-mails about their own request.',
                    'tags' => ['setup'],
                ],
            ],
        ],
        [
            'id' => 'ai',
            'num' => '08',
            'label' => 'AI assistant',
            'title' => 'Answers at 2 a.m.,|honestly',
            'lead' => 'An assistant that answers client questions in their language, uses only your real services, prices and free times, and hands over to a person when it should.',
            'chat' => [
                [
                    'k' => 'me',
                    'v' => 'Do you have a free time on Friday?',
                ],
                [
                    'k' => 'b',
                    'v' => 'Yes: Fri 16:00 or 17:30. Shall I open the booking?',
                ],
                [
                    'k' => 'chips',
                    'v' => ['Fri 16:00', 'Fri 17:30'],
                ],
                [
                    'k' => 'me',
                    'v' => 'I have an allergy. Is that a problem?',
                ],
                [
                    'k' => 'b',
                    'v' => 'That is a question for the master. Pass it on?',
                ],
                [
                    'k' => 'chips',
                    'v' => ['Yes', 'No'],
                ],
            ],
            'shots' => [],
            'args' => [
                [
                    'h' => 'Replies in the client’s language',
                    'p' => 'Czech, English, Russian or Ukrainian, whichever the client writes in.',
                    'tags' => ['ai'],
                ],
                [
                    'h' => 'Never invents availability',
                    'p' => 'It uses only your real services, prices, hours and free times, and never invents a price.',
                    'tags' => ['ai'],
                ],
                [
                    'h' => 'Honest about being an AI',
                    'p' => 'It introduces itself as an AI assistant and gives no medical advice; it passes health questions to the master.',
                    'tags' => ['ai'],
                ],
                [
                    'h' => 'You stay in control',
                    'p' => 'You choose the mode and the prompt, and you can turn it off at any time.',
                    'tags' => ['ai'],
                ],
            ],
        ],
        [
            'id' => 'inventory',
            'num' => '09',
            'label' => 'Stock and supplies',
            'title' => 'Never run out of glue|on a Friday',
            'lead' => 'For colour, towels, razor blades, gloves, glue or wax. Owner and administrator only.',
            'chat' => [
                [
                    'k' => 'b',
                    'v' => '⚠ Low stock: Lash glue 2 pcs (minimum 3). Order up to 10.',
                ],
            ],
            'shots' => [
                [
                    'img' => 'p-inventory',
                    'cap' => 'Items, minimums and the shopping list',
                ],
            ],
            'args' => [
                [
                    'h' => 'Stock that counts itself',
                    'p' => 'Set what each service uses; stock is taken off automatically when a visit is completed.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Shopping list and one alert',
                    'p' => 'A list of what to order, up to the maximum, in whole packs, and a single Telegram alert when something runs low.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Deliveries, write-offs, stocktake',
                    'p' => 'Deliveries with price and best-before date, write-offs with a reason, stocktake to correct numbers, history per item, cost per visit and stock value.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Sizes and variants',
                    'p' => 'A group with its sizes (for example lash lengths); after a visit the master picks which were used.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Batches and expiry',
                    'p' => 'Each delivery keeps its own date; the earliest-expiring batch is used first, with a warning a week ahead.',
                    'tags' => ['opt'],
                ],
                [
                    'h' => 'Several places',
                    'p' => 'Stock per location, transfers between places and a minimum per place.',
                    'tags' => ['loc2'],
                ],
                [
                    'h' => 'Supplier orders',
                    'p' => 'Build an order per supplier, share the text, mark it sent and receive in parts. The app never sends anything to the supplier by itself.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Barcodes',
                    'p' => 'Type a code or use a hardware scanner; the camera works where the device supports it (not on iPhones).',
                    'tags' => ['inc'],
                ],
            ],
        ],
        [
            'id' => 'trust',
            'num' => '11',
            'label' => 'Privacy and reliability',
            'title' => 'Private by design,|dependable by default',
            'lead' => 'Client data is handled like it matters, and the whole thing is built to stay up on inexpensive hosting.',
            'chat' => [
                [
                    'k' => 'b',
                    'v' => 'Your booking is confirmed. Studio area: Prague 4.',
                ],
                [
                    'k' => 'b',
                    'v' => 'The exact address is sent after confirmation, only in this private chat.',
                ],
            ],
            'shots' => [],
            'args' => [
                [
                    'h' => 'The address stays private',
                    'p' => 'The public sees only your area. The exact address and pin go to a client only by your rule, only in their own private chat, never in logs.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Allergies, handled with care',
                    'p' => 'Collected only with explicit consent; never in logs, exports, calendar files or ads; visible to the client, the owner or administrator and the assigned person.',
                    'tags' => ['opt'],
                ],
                [
                    'h' => 'Encrypted backups',
                    'p' => 'Sent to your chat on a schedule, or on demand with Back up now. You can add missing data from a backup file; it never changes anything that exists.',
                    'tags' => ['setup'],
                ],
                [
                    'h' => 'Clean logs',
                    'p' => 'The app never logs the bot token, bank or payment data, or request bodies; phones and notes stay out of logs.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'A queue behind every message',
                    'p' => 'A slow Telegram never breaks a booking, and a duplicate tap never books twice.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Cheap to run, hard to break',
                    'p' => 'Runs on inexpensive shared hosting with no server to manage. Reminders, reports and backups are driven by a small shared scheduler.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Safe releases',
                    'p' => 'Tests, build, release, a health check, and a rollback to the previous release if the check fails.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Your own private copy',
                    'p' => 'Each business gets its own copy: its own brand, languages, colours, features and data. Features are switched on per business.',
                    'tags' => ['inc'],
                ],
            ],
        ],
        [
            'id' => 'social',
            'num' => '12',
            'label' => 'Marketing',
            'title' => 'Post once,|reach everywhere',
            'lead' => 'One page to publish a Story, Post or Video to a Telegram channel, a Facebook Page and Instagram.',
            'chat' => null,
            'shots' => [
                [
                    'img' => 'p-social',
                    'cap' => 'One page, per-platform text and preview',
                ],
            ],
            'args' => [
                [
                    'h' => 'Per-platform text and preview',
                    'p' => 'Write once, adapt the text per platform, preview it, and see a status for each platform.',
                    'tags' => ['opt', 'unv'],
                ],
                [
                    'h' => 'Honest about limits',
                    'p' => 'Facebook and Instagram need your own Meta app and are not yet verified against live accounts. TikTok is not offered.',
                    'tags' => ['setup'],
                ],
            ],
        ],
    ],
    'desk' => [
        'eyebrow' => 'The desktop admin',
        'title' => 'The same app,|full size',
        'lead' => 'On a computer the admin opens with every area in a sidebar, so the front desk can run the day there. Clients always keep the phone layout.',
        'label' => 'Desktop screens',
        'items' => [
            [
                'img' => 'd-today',
                'label' => 'Today',
                'cap' => 'Money received, visits, requests to answer, payments to check and suspicious-account alerts on one screen.',
            ],
            [
                'img' => 'd-calendar',
                'label' => 'Calendar',
                'cap' => 'One column per team member. The grid scrolls inside the page and ends where the sidebar ends.',
            ],
            [
                'img' => 'l-orders',
                'label' => 'Orders',
                'cap' => 'Every order with what is paid, what is still open and what has to be returned.',
            ],
            [
                'img' => 'l-clients',
                'label' => 'Clients',
                'cap' => 'Client list with contacts, number of visits and the last visit.',
            ],
            [
                'img' => 'l-equipment',
                'label' => 'Inventory',
                'cap' => 'Supplies and equipment, with a status and a label code for each thing.',
            ],
            [
                'img' => 'd-settings',
                'label' => 'Settings',
                'cap' => 'Orders and money, clients and offers, studio setup, help and system, with a search.',
            ],
            [
                'img' => 'd-tasks',
                'label' => 'Tasks',
                'cap' => 'Operations modules sit in the sidebar once you switch them on.',
            ],
            [
                'img' => 'd-checklists',
                'label' => 'Checklists',
                'cap' => 'Opening and cleaning lists done step by step; entries can never be edited, only corrected.',
            ],
            [
                'img' => 'd-approvals',
                'label' => 'Approvals',
                'cap' => 'A master asks, you approve in one tap. Approving never cancels a booking by itself.',
            ],
        ],
    ],
    'ops' => [
        'num' => '10',
        'label' => 'The back office',
        'title' => 'Run a team,|not just a calendar',
        'lead' => 'Tasks, checklists, approvals, service levels and more. Every module is off until you switch it on, one at a time. Nothing messages a client by itself unless you build a rule that does.',
        'shots' => [
            [
                'img' => 'p-tasks',
                'cap' => 'Tasks with rules and due dates',
            ],
            [
                'img' => 'p-checklists',
                'cap' => 'The hygiene log you can show an inspector',
            ],
            [
                'img' => 'p-approvals',
                'cap' => 'Approvals in one tap',
            ],
            [
                'img' => 'p-automation',
                'cap' => 'Automation with alert routing',
            ],
        ],
        'mods' => [
            [
                'n' => 'Tasks',
                'd' => 'Due dates, snooze and overdue alerts in Telegram.',
            ],
            [
                'n' => 'Automation rules',
                'd' => '“When this happens, do that”, with a preview before it goes live.',
            ],
            [
                'n' => 'Service levels',
                'd' => 'Response targets, priorities and up to four escalation levels.',
            ],
            [
                'n' => 'Checklists and hygiene log',
                'd' => 'Opening and cleaning lists done in the chat; entries can never be edited, only corrected.',
            ],
            [
                'n' => 'Approvals',
                'd' => 'A master asks for time off or a price change; you approve in one tap.',
            ],
            [
                'n' => 'Customer satisfaction',
                'd' => 'One question, never gating the review link.',
            ],
            [
                'n' => 'Reports',
                'd' => 'Weekly and monthly digests and CSV, owner only.',
            ],
            [
                'n' => 'Knowledge base',
                'd' => 'Articles for staff and for the assistant.',
            ],
            [
                'n' => 'Problem tags',
                'd' => 'What went wrong, with counts and trends, never client names.',
            ],
            [
                'n' => 'Vendors and contracts',
                'd' => 'Suppliers and a renewal reminder before the notice date.',
            ],
            [
                'n' => 'Worklogs',
                'd' => 'Time per person: quick 5/15/30/60 minutes or typed.',
            ],
            [
                'n' => 'Auto-assignment',
                'd' => 'New requests go to the person with the fewest open items.',
            ],
            [
                'n' => 'Notice board',
                'd' => 'A pinned team board with read marks.',
            ],
            [
                'n' => 'Leave and holidays',
                'd' => 'Time off that working hours respect.',
            ],
            [
                'n' => 'Custom roles',
                'd' => 'Safe grants for a master; money and health data can never be granted.',
            ],
            [
                'n' => 'Audit log',
                'd' => 'Who did what, personal values masked, kept at least 90 days.',
            ],
            [
                'n' => 'Reply templates',
                'd' => 'Ready answers in four languages; a person presses send.',
            ],
            [
                'n' => 'Client fields',
                'd' => 'Up to eight extra facts, staff-only.',
            ],
            [
                'n' => 'Alert routing',
                'd' => 'Choose who gets each kind of team alert.',
            ],
            [
                'n' => 'My notifications',
                'd' => 'Each person picks the Telegram notes they get.',
            ],
            [
                'n' => 'My queue in the chat',
                'd' => '/queue: my open tasks and requests with Reply, Done, Snooze and Log time.',
            ],
            [
                'n' => 'Quiet-request closure',
                'd' => 'Closes an answered request the client left quiet.',
            ],
            [
                'n' => 'Outbound webhooks',
                'd' => 'Signed event notices to your own address (ids only).',
            ],
            [
                'n' => 'Gmail / Outlook mailbox',
                'd' => 'Connects the studio mailbox over OAuth.',
            ],
        ],
        'fine' => 'All modules are optional, built and covered by automated tests. The Inbox screen is a preview with sample data until the ticket inbox is built.',
    ],
    'limits' => [
        'eyebrow' => 'What is not included',
        'title' => 'Said plainly',
        'lead' => 'We would rather you know now than find out later.',
        'items' => [
            [
                'b' => 'No SMS',
                't' => 'Reminders and messages go through Telegram. Guests without Telegram can book on the website and get e-mails about their own request.',
            ],
            [
                'b' => 'No real inbox yet',
                't' => 'The Inbox screen is a preview with sample data. There are no tickets and no replies to e-mail customers from the app.',
            ],
            [
                'b' => 'Not a cash register',
                't' => 'PDF receipts are issued, but the app is not a till and has no EET. Supplier ordering stays manual: you order. If your business must record sales under EET 2.0 from 1 January 2027, you need a separate register.',
            ],
            [
                'b' => 'No barcode camera on iPhone',
                't' => 'Hardware scanners and Telegram’s QR scanner work; the camera scanner does not run on iPhones.',
            ],
            [
                'b' => 'Apple Pay and Google Pay',
                't' => 'They depend on the payment provider and country, and are not confirmed for Czechia. The Stripe route is not yet verified in test mode.',
            ],
            [
                'b' => 'Setup items are yours',
                't' => 'A bank token, a payment provider, an AI key or a backup key connect to your own accounts. We help, but we cannot promise features before those accounts exist.',
            ],
        ],
    ],
    'note' => 'Every screen is a demo studio with synthetic data, shown in English.',
    'present' => [
        'menu_label' => 'Features',
        'menu' => [
            [
                'title' => 'Bookings',
                'links' => [
                    [
                        'id' => 'clients',
                        'label' => 'Booking in Telegram',
                    ],
                    [
                        'id' => 'visit',
                        'label' => 'Reminders and return visits',
                    ],
                    [
                        'id' => 'website',
                        'label' => 'Booking from your website',
                    ],
                ],
            ],
            [
                'title' => 'Team and calendar',
                'links' => [
                    [
                        'id' => 'owner',
                        'label' => 'Calendar and Today screen',
                    ],
                    [
                        'id' => 'team',
                        'label' => 'Team, services, branches',
                    ],
                    [
                        'id' => 'ops',
                        'label' => 'Tasks and checklists',
                    ],
                ],
            ],
            [
                'title' => 'Money and clients',
                'links' => [
                    [
                        'id' => 'money',
                        'label' => 'Payments and receipts',
                    ],
                    [
                        'id' => 'crm',
                        'label' => 'Client records',
                    ],
                    [
                        'id' => 'inventory',
                        'label' => 'Stock and supplies',
                    ],
                ],
            ],
            [
                'title' => 'Growth',
                'links' => [
                    [
                        'id' => 'ai',
                        'label' => 'AI assistant',
                    ],
                    [
                        'id' => 'social',
                        'label' => 'Social posts',
                    ],
                    [
                        'id' => 'price',
                        'label' => 'Price calculator',
                    ],
                ],
            ],
        ],
        'trades' => [
            'title' => 'For businesses that live by appointments',
            'note' => 'The reference build is a lash studio. Your bot is set up with your services and only the parts you need.',
            'items' => [
                'Lashes and brows',
                'Hair salons',
                'Barbershops',
                'Nail studios',
                'Cosmetics',
                'Massage',
            ],
        ],
        'tour' => [
            'title' => 'See it on the phone', 'lead' => 'Pick a part and the screen changes.', 'pause' => 'Pause', 'play' => 'Play',
            'items' => [
                ['img' => 'c-slots', 'label' => 'Booking', 'text' => 'The client picks a service, a day and a free time.'],
                ['img' => 'a-today', 'label' => 'Today', 'text' => 'The day at a glance: visits, cash, requests waiting for you.'],
                ['img' => 'a-calendar', 'label' => 'Calendar', 'text' => 'Everyone on the team in one day view.'],
                ['img' => 'c-card', 'label' => 'Client card', 'text' => 'The client’s own card with payments and vouchers.'],
                ['img' => 'p-payments', 'label' => 'Payments', 'text' => 'Transfers to check and money to return.'],
                ['img' => 'p-finance', 'label' => 'Finance', 'text' => 'What was earned, what is unpaid, what is owed.'],
                ['img' => 'p-tasks', 'label' => 'Tasks', 'text' => 'Team tasks with a deadline and an owner.'],
                ['img' => 'p-reviews', 'label' => 'Reviews', 'text' => 'Ratings and comments from clients.'],
            ],
        ],
        'cards' => [
            [
                'id' => 'owner',
                'img' => 'd-calendar',
                'shape' => 'wide',
                'title' => 'Bookings and calendar',
                'text' => 'Clients book themselves, and the whole team sits in one calendar.',
            ],
            [
                'id' => 'money',
                'img' => 'l-orders',
                'shape' => 'wide',
                'title' => 'Payments and orders',
                'text' => 'See what is paid, what is still open and what has to be returned.',
            ],
            [
                'id' => 'inventory',
                'img' => 'l-equipment',
                'shape' => 'wide',
                'title' => 'Stock and equipment',
                'text' => 'Supplies go down with each finished visit; chairs, lamps and devices are tracked one by one.',
            ],
            [
                'id' => 'crm',
                'img' => 'l-clients',
                'shape' => 'wide',
                'title' => 'Client records',
                'text' => 'History, vouchers, payments and notes for every client.',
            ],
        ],
        'rail_title' => 'All features',
        'more' => 'Show all {n} features',
        'window' => 'The calendar on a computer: one column per team member',
        'calc' => [
            'title' => 'Calculate your price',
            'lead' => 'Choose how long you want hosting and what your studio needs. This is an estimate, not an offer.',
            'years' => 'Years of hosting',
            'options' => 'What you need',
            'result' => 'Your estimate',
            'once' => 'Development, one-time',
            'yearly' => 'Hosting, per year',
            'total' => 'Total for the chosen years',
            'from' => 'from',
            'currency' => 'CZK',
            'proposal' => 'Priced in the written proposal, not included above:',
            'cta' => 'Send this as a request',
            'note' => 'Non-binding. No payment is taken on this website.',
        ],
    ],
    'fresh' => [
        'visit' => [
            [
                'h' => 'Birthday offer',
                'p' => 'A discount on the next booking, once a year, with wishes sent in Telegram.',
                'tags' => [
                    'new',
                ],
            ],
            [
                'h' => 'Overdue clients',
                'p' => 'A list of people past their usual gap between visits. Nothing is sent until you press send.',
                'tags' => [
                    'new',
                ],
            ],
        ],
        'owner' => [
            [
                'h' => 'Recurring visits',
                'p' => 'Book a series every one to four weeks in one go.',
                'tags' => [
                    'new',
                ],
            ],
            [
                'h' => 'Your own calendar app',
                'p' => 'Bookings show in Google, Apple or Outlook, and busy time from a private calendar blocks booking.',
                'tags' => [
                    'new',
                ],
            ],
        ],
        'money' => [
            [
                'h' => 'Visit packages',
                'p' => 'Sell prepaid visits of one service; each booking takes one off.',
                'tags' => [
                    'new',
                ],
            ],
            [
                'h' => 'Deposit rules',
                'p' => 'Ask for prepayment from new clients, above a price, or for chosen services.',
                'tags' => [
                    'new',
                ],
            ],
            [
                'h' => 'For your accountant',
                'p' => 'A CSV of verified payments, refunds and voucher sales for the dates you choose, plus a tax helper for sole traders without VAT.',
                'tags' => [
                    'new',
                ],
            ],
        ],
        'crm' => [
            [
                'h' => 'Bring your clients with you',
                'p' => 'Import clients and past visits from a CSV. Existing records are not overwritten.',
                'tags' => [
                    'new',
                ],
            ],
        ],
        'website' => [
            [
                'h' => 'Edit your studio website',
                'p' => 'Change texts, pictures and blocks yourself; the site stays off until you publish.',
                'tags' => [
                    'new',
                ],
            ],
        ],
        'inventory' => [
            [
                'h' => 'Equipment and labels',
                'p' => 'Track chairs, lamps and devices one by one, and print QR or barcode labels.',
                'tags' => [
                    'new',
                ],
            ],
        ],
    ],
];
