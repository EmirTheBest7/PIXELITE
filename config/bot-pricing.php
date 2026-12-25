<?php
// TeleManager+ price calculator. The two base prices are NOT here: they are read from bots.price_cards in lang/*.php, so they cannot drift.
// Option prices are whole CZK. The first figures were made up on 2026-12-25 and are shown as ordinary prices (owner's choice): the owner
// should confirm or change them. 'example' => true would add an "example prices" note on the page. null/null = priced in the proposal.
return [
    'example' => false,
    'years' => [1, 2, 3, 5],
    'options' => [
        'website' => ['once' => 3000, 'yearly' => 0,
            'label' => ['en' => 'Booking from your website', 'cs' => 'Rezervace z vašeho webu', 'ru' => 'Запись с вашего сайта', 'uk' => 'Запис із вашого сайту'],
            'desc' => ['en' => 'A “Book” button or page on your own website.', 'cs' => 'Tlačítko nebo stránka „Objednat“ na vašem webu.', 'ru' => 'Кнопка или страница «Записаться» на вашем сайте.', 'uk' => 'Кнопка або сторінка «Записатися» на вашому сайті.']],
        'branches' => ['once' => 2500, 'yearly' => 1200,
            'label' => ['en' => 'Two or more locations', 'cs' => 'Dvě a více poboček', 'ru' => 'Две и более локаций', 'uk' => 'Дві та більше локацій'],
            'desc' => ['en' => 'Own hours, team and services for each place.', 'cs' => 'Vlastní hodiny, tým a služby pro každé místo.', 'ru' => 'Свои часы, команда и услуги для каждой точки.', 'uk' => 'Свої години, команда та послуги для кожної точки.']],
        'card' => ['untested' => 'unv', 'once' => 3500, 'yearly' => 0,
            'label' => ['en' => 'Card payments', 'cs' => 'Platby kartou', 'ru' => 'Оплата картой', 'uk' => 'Оплата карткою'],
            'desc' => ['en' => 'Clients pay by card. Your provider’s fees are separate.', 'cs' => 'Klienti platí kartou. Poplatky poskytovatele se platí zvlášť.', 'ru' => 'Клиенты платят картой. Комиссии провайдера отдельно.', 'uk' => 'Клієнти платять карткою. Комісії провайдера окремо.']],
        'bank' => ['once' => 2000, 'yearly' => 600,
            'label' => ['en' => 'Bank account check', 'cs' => 'Kontrola plateb z banky', 'ru' => 'Проверка банковских платежей', 'uk' => 'Перевірка банківських платежів'],
            'desc' => ['en' => 'Incoming transfers are matched to bookings.', 'cs' => 'Příchozí převody se párují s rezervacemi.', 'ru' => 'Входящие переводы сопоставляются с записями.', 'uk' => 'Вхідні перекази зіставляються із записами.']],
        'ai' => ['once' => 4000, 'yearly' => 2400,
            'label' => ['en' => 'AI assistant', 'cs' => 'AI asistent', 'ru' => 'ИИ-ассистент', 'uk' => 'ШІ-асистент'],
            'desc' => ['en' => 'Answers clients’ questions. AI usage fees are separate.', 'cs' => 'Odpovídá na dotazy klientů. Poplatky za AI se platí zvlášť.', 'ru' => 'Отвечает на вопросы клиентов. Оплата ИИ-сервиса отдельно.', 'uk' => 'Відповідає на запитання клієнтів. Оплата ШІ-сервісу окремо.']],
        'import' => ['untested' => 'new', 'once' => 1500, 'yearly' => 0,
            'label' => ['en' => 'Moving your clients over', 'cs' => 'Převod vašich klientů', 'ru' => 'Перенос ваших клиентов', 'uk' => 'Перенесення ваших клієнтів'],
            'desc' => ['en' => 'We import your client list from a file.', 'cs' => 'Seznam klientů naimportujeme ze souboru.', 'ru' => 'Импортируем список клиентов из файла.', 'uk' => 'Імпортуємо список клієнтів із файлу.']],
    ],
];
