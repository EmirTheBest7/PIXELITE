<?php
// TeleManager+ page copy (cs). Generated structure; edit text freely. Same shape in all four languages.
return [
    'hero' => [
        'eyebrow' => 'Telegram boti',
        'sub' => 'Celý váš byznys řízený přímo v Telegramu.',
        'lead' => 'Rezervace, upomínky, platby, týmový kalendář, sklad a AI asistent v aplikaci, kterou vaši klienti otevírají každý den. Pro studia, salony a malé služby, a už dnes funguje.',
        'cta' => 'Nezávazná poptávka',
        'more' => 'Co všechno umí',
        'note' => 'Česky, anglicky, rusky a ukrajinsky · klienti nic neinstalují',
        'alt_home' => 'Úvodní obrazovka klienta: služby, ceny a tlačítko Rezervovat',
        'alt_slots' => 'Klient vybírá čas v Telegram Mini App',
    ],
    'intro' => [
        'eyebrow' => 'Co TeleManager+ umí',
        'title' => 'Jeden bot. Dvanáct úkolů.',
        'lead' => 'Každá funkce níže je součástí funkčního referenčního řešení pro kosmetické studio. U každé je poctivě uvedeno, co funguje hned, co je volitelné a co vyžaduje váš vlastní účet. Váš bot dostane jen to, co potřebujete.',
    ],
    'tags' => [
        'inc' => 'V ceně',
        'opt' => 'Volitelné',
        'setup' => 'Vyžaduje nastavení',
        'unv' => 'Zatím neověřeno naostro',
        'staff2' => 'Zobrazí se od 2 lidí',
        'loc2' => 'Zobrazí se od 2 poboček',
        'ai' => 'Vyžaduje AI klíč',
        'new' => 'Novinka, zatím neověřeno v provozu',
        'bank' => 'Vyžaduje token banky',
    ],
    'legend' => [
        [
            'tag' => 'inc',
            'text' => 'funguje hned',
        ],
        [
            'tag' => 'opt',
            'text' => 'hotové, vypnuté, dokud nechcete',
        ],
        [
            'tag' => 'setup',
            'text' => 'potřebuje váš účet nebo klíč',
        ],
        [
            'tag' => 'unv',
            'text' => 'postaveno a otestováno, zatím neověřeno u skutečné třetí strany',
        ],
    ],
    'sections' => [
        [
            'id' => 'clients',
            'num' => '01',
            'label' => 'Vaši klienti',
            'title' => 'Rezervace na 3–5 klepnutí,|v kteroukoli hodinu',
            'lead' => 'Klienti si rezervují tam, kde už si píšou. Žádná aplikace, žádný účet, žádné telefonování. Ráno máte plný kalendář.',
            'chat' => null,
            'shots' => [
                [
                    'img' => 'c-home',
                    'cap' => 'Úvod: služby, ceny, jedno velké tlačítko Rezervovat',
                ],
                [
                    'img' => 'c-slots',
                    'cap' => 'Jen skutečně volné časy, po dnech',
                ],
                [
                    'img' => 'c-summary',
                    'cap' => 'Přehledné shrnutí před potvrzením',
                ],
            ],
            'args' => [
                [
                    'h' => 'Rezervace přímo v Telegramu',
                    'p' => 'Služba, doplňky, osoba a čas na pár klepnutí: v Mini App nebo obyčejnými tlačítky v chatu. Nic k instalaci, nic k pamatování.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Jen skutečně volné časy',
                    'p' => 'Termíny se skládají ze služby, doplňků, času na přípravu, pracovní doby, volných dnů a přestávek. Dva klienti nikdy nezískají stejný termín.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Čtyři jazyky, podle klienta',
                    'p' => 'Česky, anglicky, rusky a ukrajinsky všude: aplikace, zprávy, upomínky. Každý klient si vybere; vlastní formulace si můžete doplnit.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Výběr osoby, nebo „kdokoli volný“',
                    'p' => 'Klient si vybere svou specialistku, nebo nechá aplikaci vybrat toho, kdo je volný, takže žádný sloupec kalendáře nezůstane prázdný.',
                    'tags' => ['staff2'],
                ],
                [
                    'h' => 'Výběr pobočky',
                    'p' => 'Při více pobočkách si klient před výběrem času zvolí, kde chce být obsloužen.',
                    'tags' => ['loc2'],
                ],
                [
                    'h' => 'Přesun a zrušení samoobslužně',
                    'p' => 'V časovém okně, které nastavíte. Méně zpráv pro vás a o každé změně se dozvíte.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Čekací listina',
                    'p' => 'Klient může čekat na plnější den. Když se termín uvolní, nabídne se s časovým limitem, takže zrušené termíny se znovu zaplní.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Přidání do kalendáře',
                    'p' => 'Ke každé rezervaci kalendářní soubor, takže návštěva skončí v kalendáři klienta.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Vaše značka, světlý i tmavý režim',
                    'p' => 'Řídí se motivem Telegramu; barvy značky a logo nastavíte vy. Vypadá jako vaše studio, ne jako šablona.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Otázky při rezervaci',
                    'p' => 'Zeptejte se, co potřebujete vědět před příchodem („Jaký look chcete?“). Povinné odpovědi je nutné zadat. Zdravotní formulace jsou odmítnuty; alergie řeší samostatný souhlas.',
                    'tags' => ['opt'],
                ],
                [
                    'h' => 'Poukazy při rezervaci',
                    'p' => 'Klient zadá kód poukazu a aplikace ho hned ověří.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Nástroje soukromí pro klienty',
                    'p' => 'Obrazovka s právními informacemi, stažení vlastních dat a „Smazat moje data“ jedním klepnutím. GDPR od prvního dne.',
                    'tags' => ['inc'],
                ],
            ],
        ],
        [
            'id' => 'visit',
            'num' => '02',
            'label' => 'Po rezervaci',
            'title' => 'Klienti přijdou|a vrátí se',
            'lead' => 'Upomínky, které snižují počet nedostavení, osobní péče po návštěvě a připomenutí, která klienty přivedou zpět.',
            'chat' => [
                [
                    'k' => 'b',
                    'v' => 'Připomínka: vaše návštěva je zítra ve 14:30.',
                ],
                [
                    'k' => 'chips',
                    'v' => ['Přijdu', 'Přesunout', 'Zrušit'],
                ],
                [
                    'k' => 'me',
                    'v' => 'Přijdu',
                ],
                [
                    'k' => 'b',
                    'v' => 'Uvidíme se! Po návštěvě pošlu tipy na péči a tlačítko pro další termín.',
                ],
            ],
            'shots' => [
                [
                    'img' => 'c-card',
                    'cap' => 'Karta klienta: poukazy, platby, historie',
                ],
                [
                    'img' => 'p-after',
                    'cap' => 'Péče a připomínky dalšího termínu podle služby',
                ],
                [
                    'img' => 'p-reviews',
                    'cap' => 'Recenze s odpovědí, skrytím a moderací',
                ],
                [
                    'img' => 'p-referral',
                    'cap' => 'Pozvěte kamarádku: vyhrají obě',
                ],
            ],
            'args' => [
                [
                    'h' => 'Upomínky, na které klient odpoví',
                    'p' => 'Upomínka před návštěvou s tlačítky Přijdu, Přesunout a Zrušit a připomenutí, když nikdo neodpoví. Tiché hodiny: v noci se nikomu nepíše.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Péče, která působí osobně',
                    'p' => 'Váš vlastní text s radami po každé návštěvě a tlačítko pro další rezervaci.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Připomínka „je čas se vrátit“',
                    'p' => 'Připomínka k nové rezervaci po počtu dní, který nastavíte u služby (například doplnění po třech týdnech).',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Recenze pod kontrolou',
                    'p' => 'Recenzi může napsat jen klient s dokončenou návštěvou, a to jednou. Můžete odpovědět, skrýt nebo upravit (úpravy jsou označeny). Veřejnost vidí jen křestní jména.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Věrnostní odměna',
                    'p' => 'Po počtu návštěv, který nastavíte, se sleva nabídne automaticky.',
                    'tags' => ['opt'],
                ],
                [
                    'h' => 'Pozvěte kamarádku',
                    'p' => 'Osobní odkaz: kamarádka dostane kupón, zvoucí odměnu po její zaplacené a dokončené návštěvě. Zvoucí se nikdy nedozví, kdo kamarádka je.',
                    'tags' => ['opt'],
                ],
                [
                    'h' => 'Nabídky bez spamu',
                    'p' => 'Rozesílky nabídek; každá reklama má tlačítko Odhlásit a limit jedné reklamy na klienta za období.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Otázka na spokojenost',
                    'p' => 'Jedna otázka ve zprávě s žádostí o recenzi. Nikdy nerozhoduje, zda klient odkaz na recenzi dostane.',
                    'tags' => ['opt'],
                ],
            ],
        ],
        [
            'id' => 'owner',
            'num' => '03',
            'label' => 'Vy, majitel',
            'title' => 'Celý den|na jedné obrazovce',
            'lead' => 'Kalendář, obrazovka Dnes, žádosti k vyřízení a rychlé akce. V telefonu i jako plnohodnotná administrace v počítači.',
            'chat' => [
                [
                    'k' => 'b',
                    'v' => 'Nová rezervace: st 14:30, doplnění řas.',
                ],
                [
                    'k' => 'chips',
                    'v' => ['Potvrdit', 'Odmítnout'],
                ],
                [
                    'k' => 'me',
                    'v' => 'Potvrdit',
                ],
                [
                    'k' => 'b',
                    'v' => 'Potvrzeno. Klient byl informován.',
                ],
            ],
            'shots' => [
                [
                    'img' => 'a-today',
                    'cap' => 'Dnes: tržba, návštěvy, žádosti, upozornění',
                ],
                [
                    'img' => 'a-calendar',
                    'cap' => 'Kalendář: jeden sloupec na osobu',
                ],
                [
                    'img' => 'p-schedule',
                    'cap' => 'Pravidla rezervací a časová mřížka',
                ],
            ],
            'args' => [
                [
                    'h' => 'Dnešek na první pohled',
                    'p' => 'Dnešní tržba, návštěvy, žádosti čekající na odpověď, platby ke kontrole a upozornění, vše na první obrazovce.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Kalendář, den a týden',
                    'p' => 'Jeden sloupec na člena týmu. Klepnutím na volný čas přidáte rezervaci, klepnutím na rezervaci otevřete kartu.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Potvrzení nebo odmítnutí jedním klepnutím',
                    'p' => 'Okamžité oznámení s tlačítky Potvrdit a Odmítnout a večerní přehled. Přesun, dokončení, nedostavení i zrušení: o každé změně se klient dozví.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Pracovní doba podle vás',
                    'p' => 'Pracovní doba na osobu, výjimky pro jednotlivé dny, volno, dovolená, blokovaný čas a příprava, která může přesáhnout zavírací dobu.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Pravidla rezervací',
                    'p' => 'Krok termínů, minimální předstih, jak daleko dopředu lze rezervovat a lhůta pro zrušení, vše nastavíte jednou.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Rezervace za klienta',
                    'p' => 'Klienta přidáte sami a objednáte ho: telefonické rezervace skončí ve stejném kalendáři.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Pohled klienta',
                    'p' => 'Otevřete aplikaci přesně tak, jak ji vidí klient (bez adresy), a zkontrolujte, co klienti zažívají.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Stavy objednávek',
                    'p' => 'Soukromé štítky týmu, například Zaplaceno nebo Čeká na fotku, nastavené ručně nebo jednoduchými pravidly. Klienti je nikdy nevidí.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Automatické dokončení',
                    'p' => 'Návštěvy se po nastaveném počtu hodin samy uzavřou, takže historie zůstává čistá.',
                    'tags' => ['opt'],
                ],
                [
                    'h' => 'Nastavení během minut',
                    'p' => 'Průvodce nastavením a kontrolní seznam před spuštěním ukážou, co ještě chybí, plus nápověda ve čtyřech jazycích.',
                    'tags' => ['inc'],
                ],
            ],
        ],
        [
            'id' => 'team',
            'num' => '04',
            'label' => 'Tým a služby',
            'title' => 'Od jedné mistryně|po celé studio',
            'lead' => 'Každý má profil, barvu a vlastní rozvrh. Specialistky vidí jen svou práci.',
            'chat' => null,
            'shots' => [
                [
                    'img' => 'a-team',
                    'cap' => 'Tým s pracovní dobou a provizí',
                ],
                [
                    'img' => 'a-services',
                    'cap' => 'Služby, doplňky a ceny',
                ],
                [
                    'img' => 'p-locations',
                    'cap' => 'Více poboček',
                ],
            ],
            'args' => [
                [
                    'h' => 'Více lidí, jeden kalendář',
                    'p' => 'Každý má profil (medailonek, praxe, odkaz na portfolio), barvu a vlastní rozvrh.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Kdo co dělá',
                    'p' => 'U každého se vyloučí služby, které nenabízí, včetně doplňků. Klienti vidí jen platné možnosti.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Role, které sedí',
                    'p' => 'Majitel, administrátor (pravomoci majitele) a specialistka (vidí a upravuje jen svou práci). Telegram účet osoby propojíte s jejím profilem vy.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Provize a výplaty',
                    'p' => 'Provize na osobu v základních bodech a evidované výplaty, takže konec měsíce není hádanka.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Služby ve čtyřech jazycích',
                    'p' => 'Délka, příprava, cena v celých korunách, cena „od“, kategorie, řazení přetažením a doplňky.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Služby jen pro personál',
                    'p' => 'Vidí a rezervuje je jen personál, klienti ani statistiky je nevidí. Ideální pro testy a interní použití.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Více poboček',
                    'p' => 'Místa podle dnů, pracovní doba a výjimky pro každou pobočku a služby, které která nabízí.',
                    'tags' => ['loc2'],
                ],
                [
                    'h' => 'Překlad na autopilota',
                    'p' => 'Názvy služeb a texty se za vás přeloží do ostatních jazyků.',
                    'tags' => ['ai'],
                ],
            ],
        ],
        [
            'id' => 'money',
            'num' => '05',
            'label' => 'Peníze',
            'title' => 'Každá koruna|pod kontrolou',
            'lead' => 'Každá rezervace má svůj variabilní symbol, takže každou platbu lze spárovat. Jako zaplacené se všude počítají jen ověřené peníze.',
            'chat' => null,
            'shots' => [
                [
                    'img' => 'p-payments',
                    'cap' => 'Platby ke kontrole a k vrácení',
                ],
                [
                    'img' => 'p-finance',
                    'cap' => 'Finance: vyděláno, zaplaceno, k ověření, k vrácení',
                ],
                [
                    'img' => 'p-returns',
                    'cap' => 'Vratky: jen majitel označí peníze za vrácené',
                ],
                [
                    'img' => 'c-card',
                    'cap' => 'Poukazy a historie plateb klienta',
                ],
            ],
            'args' => [
                [
                    'h' => 'Hotově, převodem nebo kartou',
                    'p' => 'Převod s automatickým českým QR kódem platby; záloha nebo celá cena podle vás. V rezervaci přes chat povinná záloha rezervaci opravdu blokuje, dokud není zaplacena.',
                    'tags' => ['opt'],
                ],
                [
                    'h' => 'Variabilní symbol ke každé rezervaci',
                    'p' => 'Každá položka rezervace má vlastní variabilní symbol, takže každou platbu lze spárovat s jistotou.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Kontrola banky',
                    'p' => 'Aplikace čte váš bankovní účet a odpovídající platby označí jako přijaté. Než se počítá jako zaplaceno, ověří ji člověk.',
                    'tags' => ['bank'],
                ],
                [
                    'h' => 'Platba kartou',
                    'p' => 'Přes Telegram nebo přes Stripe Checkout. Klienti volbu karty uvidí, až když je v provozu.',
                    'tags' => ['setup', 'unv'],
                ],
                [
                    'h' => 'Pravidlo pro nezaplacené rezervace',
                    'p' => 'Připomenutí a poté uvolnění rezervací, které zůstanou po termínu nezaplaceny. Nahlášené nebo přijaté peníze se nikdy neruší; důvěryhodní klienti jsou vyňati.',
                    'tags' => ['opt'],
                ],
                [
                    'h' => 'Poukazy',
                    'p' => 'Prodej nebo vydání, odeslání karty klientovi, prodloužení, znovuvydání či zneplatnění. QR poukazu naskenujete skenerem Telegramu (záložně lze kód opsat).',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Vratky a vrácení peněz',
                    'p' => 'Když se zaplacená rezervace zruší, peníze se objeví v seznamu vratek. Za vrácené je označí jen majitel.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Přehled financí a reporty',
                    'p' => 'Vyděláno, zaplaceno, k ověření, k vrácení, nedoplatky a poukazy, plus reporty za období. Testovací data jen pro personál jsou vždy vyloučena.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'PDF doklady',
                    'p' => 'Číslované bez mezer a sestavené z vašich firemních údajů. Označeny „vyžaduje kontrolu účetní“, dokud je nepotvrdíte. Nejsou určeny pro plátce DPH.',
                    'tags' => ['setup'],
                ],
            ],
        ],
        [
            'id' => 'crm',
            'num' => '06',
            'label' => 'Klienti a ochrana',
            'title' => 'Poznejte klienty,|udržte ty dobré',
            'lead' => 'Prohledávatelný seznam klientů se štítky, statusem a poznámkami a ochrana před falešnými a opakovanými rezervacemi.',
            'chat' => null,
            'shots' => [
                [
                    'img' => 'p-marketing',
                    'cap' => 'Nabídky klientům, nejdřív zkušební odeslání',
                ],
                [
                    'img' => 'p-statuses',
                    'cap' => 'Soukromé štítky a pravidla',
                ],
                [
                    'img' => 'p-protect',
                    'cap' => 'Režim ochrany a penalizace',
                ],
            ],
            'args' => [
                [
                    'h' => 'Seznam klientů a vyhledávání',
                    'p' => 'Všichni, kdo kdy rezervovali, s historií návštěv, poznámkami a všemi akcemi v jedné kartě.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Štítky a pravidla',
                    'p' => 'Vlastní štítky, například VIP, přidané ručně nebo pravidlem („po úplném zaplacení přidej Zaplaceno“).',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Status klienta',
                    'p' => 'Důvěryhodný, omezený nebo zablokovaný, s důvody a penalizací za nedostavení a pozdní zrušení.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Poznámky a „zeptej se mistryně“',
                    'p' => 'Poznámky pro specialistku a vlákno pro dotazy klientů, aby se nic neztratilo v posouvání chatu.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Ochrana proti zneužití',
                    'p' => 'Limity rezervací, stupnice penalizací, režim ochrany, signály podezřelých účtů a možnost omezit celou skupinu účtů s oknem pro vrácení.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Další údaje o klientech',
                    'p' => 'Až osm dalších údajů na klienta (text, výběr, ano/ne), viditelných jen majiteli a administrátorům, nikdy zdravotní data.',
                    'tags' => ['opt'],
                ],
            ],
        ],
        [
            'id' => 'website',
            'num' => '07',
            'label' => 'Váš web',
            'title' => 'I klienti bez Telegramu|se mohou objednat',
            'lead' => 'Na vašem webu se rezervační okno nejdřív zeptá „Pokračovat v Telegramu“ nebo „Pokračovat na webu“. Obojí končí ve stejném kalendáři a podle stejných pravidel.',
            'chat' => [
                [
                    'k' => 'b',
                    'v' => 'Nová žádost z webu: pá 16:00, doplnění řas. Potvrdit?',
                ],
                [
                    'k' => 'chips',
                    'v' => ['Potvrdit', 'Odmítnout'],
                ],
            ],
            'shots' => [
                [
                    'img' => 'p-website',
                    'cap' => 'Propojení s webem v administraci',
                ],
                [
                    'img' => 'c-slots',
                    'cap' => 'Stejné časy jako v Telegramu',
                ],
            ],
            'args' => [
                [
                    'h' => 'Rezervační tlačítko pro váš web',
                    'p' => 'Hotové rezervační tlačítko nebo stránka pro váš web se seznamem povolených webů.',
                    'tags' => ['opt'],
                ],
                [
                    'h' => 'Pobočka, služba, specialistka, čas',
                    'p' => 'Návštěvník vybere pobočku, službu, specialistku („kdokoli volný“ nebo konkrétní osobu), den a čas a zadá jméno, telefon a souhlas.',
                    'tags' => ['opt'],
                ],
                [
                    'h' => 'Vždy žádost, nikdy překvapení',
                    'p' => 'Rezervace z webu vždy čeká na potvrzení a nepotvrzuje se automaticky. Studio se to dozví hned a více nových účtů rezervujících rychle za sebou spustí upozornění.',
                    'tags' => ['opt'],
                ],
                [
                    'h' => 'Jeden zdroj pravdy',
                    'p' => 'Časy, ceny, tým i pracovní doba se berou živě ze stejného systému jako v Telegramu. Obsazený čas se odmítne; otevřené okno si časy znovu načte.',
                    'tags' => ['opt'],
                ],
                [
                    'h' => 'E-mail hostovi',
                    'p' => 'Host dostává e-maily o své vlastní žádosti.',
                    'tags' => ['setup'],
                ],
            ],
        ],
        [
            'id' => 'ai',
            'num' => '08',
            'label' => 'AI asistent',
            'title' => 'Odpovídá ve 2 ráno,|poctivě',
            'lead' => 'Asistent, který odpovídá klientům v jejich jazyce, používá jen vaše skutečné služby, ceny a volné časy a ve správnou chvíli předá konverzaci člověku.',
            'chat' => [
                [
                    'k' => 'me',
                    'v' => 'Máte v pátek volný čas?',
                ],
                [
                    'k' => 'b',
                    'v' => 'Ano: pá 16:00 nebo 17:30. Mám otevřít rezervaci?',
                ],
                [
                    'k' => 'chips',
                    'v' => ['Pá 16:00', 'Pá 17:30'],
                ],
                [
                    'k' => 'me',
                    'v' => 'Mám alergii. Je to problém?',
                ],
                [
                    'k' => 'b',
                    'v' => 'To je otázka pro mistryni. Mám ji předat?',
                ],
                [
                    'k' => 'chips',
                    'v' => ['Ano', 'Ne'],
                ],
            ],
            'shots' => [],
            'args' => [
                [
                    'h' => 'Odpovídá v jazyce klienta',
                    'p' => 'Česky, anglicky, rusky nebo ukrajinsky, podle toho, v čem klient píše.',
                    'tags' => ['ai'],
                ],
                [
                    'h' => 'Nevymýšlí si dostupnost',
                    'p' => 'Používá jen vaše skutečné služby, ceny, hodiny a volné časy a nikdy si nevymýšlí cenu.',
                    'tags' => ['ai'],
                ],
                [
                    'h' => 'Poctivě přizná, že je AI',
                    'p' => 'Představí se jako AI asistent a nedává zdravotní rady; zdravotní dotazy předá mistryni.',
                    'tags' => ['ai'],
                ],
                [
                    'h' => 'Máte to pod kontrolou',
                    'p' => 'Vy volíte režim i instrukce a kdykoli ho můžete vypnout.',
                    'tags' => ['ai'],
                ],
            ],
        ],
        [
            'id' => 'inventory',
            'num' => '09',
            'label' => 'Sklad a zásoby',
            'title' => 'Nikdy nedojde lepidlo|v pátek',
            'lead' => 'Pro barvu, ručníky, žiletky, rukavice, lepidlo nebo vosk. Jen pro majitele a administrátora.',
            'chat' => [
                [
                    'k' => 'b',
                    'v' => '⚠ Dochází zásoby: Lepidlo na řasy 2 ks (minimum 3). Objednejte do 10.',
                ],
            ],
            'shots' => [
                [
                    'img' => 'p-inventory',
                    'cap' => 'Položky, minima a nákupní seznam',
                ],
            ],
            'args' => [
                [
                    'h' => 'Sklad, který se počítá sám',
                    'p' => 'Nastavíte, co která služba spotřebuje; po dokončení návštěvy se zásoby odečtou automaticky.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Nákupní seznam a jedno upozornění',
                    'p' => 'Seznam, co objednat, až do maxima a v celých baleních, a jedno upozornění v Telegramu, když něco dochází.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Dodávky, odpisy, inventura',
                    'p' => 'Dodávky s cenou a datem spotřeby, odpisy s důvodem, inventura pro opravu počtů, historie položky, náklad na návštěvu a hodnota skladu.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Velikosti a varianty',
                    'p' => 'Skupina s velikostmi (například délky řas); po návštěvě mistryně vybere, které se použily.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Šarže a expirace',
                    'p' => 'Každá dodávka si drží vlastní datum; jako první se spotřebuje šarže s nejbližší expirací, s upozorněním týden předem.',
                    'tags' => ['opt'],
                ],
                [
                    'h' => 'Více míst',
                    'p' => 'Zásoby podle poboček, přesuny mezi místy a minimum pro každé místo.',
                    'tags' => ['loc2'],
                ],
                [
                    'h' => 'Objednávky dodavatelům',
                    'p' => 'Sestavte objednávku pro dodavatele, sdílejte text, označte odeslání a příjem po částech. Aplikace dodavateli nikdy nic sama neposílá.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Čárové kódy',
                    'p' => 'Kód opište nebo použijte čtečku; kamera funguje tam, kde ji zařízení podporuje (ne na iPhonech).',
                    'tags' => ['inc'],
                ],
            ],
        ],
        [
            'id' => 'trust',
            'num' => '11',
            'label' => 'Soukromí a spolehlivost',
            'title' => 'Soukromé už z podstaty,|spolehlivé ze základu',
            'lead' => 'S daty klientů se zachází, jako že na nich záleží, a celé řešení je postavené tak, aby běželo i na levném hostingu.',
            'chat' => [
                [
                    'k' => 'b',
                    'v' => 'Rezervace potvrzena. Oblast studia: Praha 4.',
                ],
                [
                    'k' => 'b',
                    'v' => 'Přesná adresa se pošle po potvrzení, jen v tomto soukromém chatu.',
                ],
            ],
            'shots' => [],
            'args' => [
                [
                    'h' => 'Adresa zůstává soukromá',
                    'p' => 'Veřejnost vidí jen vaši oblast. Přesná adresa a poloha se klientovi pošlou jen podle vašeho pravidla, jen v jeho soukromém chatu a nikdy do logů.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Alergie s péčí',
                    'p' => 'Sbírají se jen s výslovným souhlasem; nikdy v lozích, exportech, kalendářních souborech ani reklamách; vidí je klient, majitel či administrátor a přiřazená osoba.',
                    'tags' => ['opt'],
                ],
                [
                    'h' => 'Šifrované zálohy',
                    'p' => 'Posílají se do vašeho chatu podle plánu nebo na požádání tlačítkem Zálohovat teď. Chybějící data lze doplnit ze záložního souboru; nikdy nic existujícího nezmění.',
                    'tags' => ['setup'],
                ],
                [
                    'h' => 'Čisté logy',
                    'p' => 'Aplikace nikdy neloguje token bota, bankovní či platební údaje ani těla požadavků; telefony a poznámky v lozích nejsou.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Fronta za každou zprávou',
                    'p' => 'Pomalý Telegram nikdy nerozbije rezervaci a dvojité klepnutí nikdy nezarezervuje dvakrát.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Levný provoz, těžko rozbitný',
                    'p' => 'Běží na levném sdíleném hostingu bez serveru, který byste spravovali. Upomínky, reporty a zálohy řídí malý sdílený plánovač.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Bezpečná vydání',
                    'p' => 'Testy, sestavení, vydání, kontrola zdraví a návrat k předchozí verzi, pokud kontrola selže.',
                    'tags' => ['inc'],
                ],
                [
                    'h' => 'Vaše vlastní kopie',
                    'p' => 'Každý podnik dostane vlastní kopii: vlastní značku, jazyky, barvy, funkce a data. Funkce se zapínají pro každý podnik zvlášť.',
                    'tags' => ['inc'],
                ],
            ],
        ],
        [
            'id' => 'social',
            'num' => '12',
            'label' => 'Marketing',
            'title' => 'Přidejte jednou,|zveřejní se všude',
            'lead' => 'Jedna stránka pro zveřejnění Story, příspěvku nebo videa na Telegram kanál, Facebook stránku a Instagram.',
            'chat' => null,
            'shots' => [
                [
                    'img' => 'p-social',
                    'cap' => 'Jedna stránka, text a náhled pro každou platformu',
                ],
            ],
            'args' => [
                [
                    'h' => 'Text a náhled pro každou platformu',
                    'p' => 'Napište jednou, upravte text pro každou platformu, zobrazte náhled a sledujte stav u každé z nich.',
                    'tags' => ['opt', 'unv'],
                ],
                [
                    'h' => 'Poctivě o omezeních',
                    'p' => 'Facebook a Instagram vyžadují vlastní aplikaci Meta a zatím nejsou ověřeny na reálných účtech. TikTok se nenabízí.',
                    'tags' => ['setup'],
                ],
            ],
        ],
    ],
    'desk' => [
        'eyebrow' => 'Desktopová administrace',
        'title' => 'Stejná aplikace,|v plné velikosti',
        'lead' => 'Na počítači má správa všechny části v postranním panelu, takže den můžete řídit z recepce. Klienti vždy vidí podobu pro telefon.',
        'label' => 'Obrazovky pro počítač',
        'items' => [
            [
                'img' => 'd-today',
                'label' => 'Dnes',
                'cap' => 'Přijaté peníze, návštěvy, žádosti k vyřízení, platby ke kontrole a upozornění na podezřelé účty na jedné obrazovce.',
            ],
            [
                'img' => 'd-calendar',
                'label' => 'Kalendář',
                'cap' => 'Jeden sloupec na člena týmu. Mřížka se posouvá uvnitř stránky a končí tam, kde panel.',
            ],
            [
                'img' => 'l-orders',
                'label' => 'Objednávky',
                'cap' => 'Všechny objednávky: co je zaplaceno, co zbývá a co se má vrátit.',
            ],
            [
                'img' => 'l-clients',
                'label' => 'Klienti',
                'cap' => 'Seznam klientů s kontakty, počtem návštěv a poslední návštěvou.',
            ],
            [
                'img' => 'l-equipment',
                'label' => 'Sklad',
                'cap' => 'Zásoby a vybavení, u každé věci stav a kód štítku.',
            ],
            [
                'img' => 'd-settings',
                'label' => 'Nastavení',
                'cap' => 'Objednávky a peníze, klienti a nabídky, nastavení studia, nápověda a systém, s vyhledáváním.',
            ],
            [
                'img' => 'd-tasks',
                'label' => 'Úkoly',
                'cap' => 'Provozní moduly se v panelu objeví, jakmile je zapnete.',
            ],
            [
                'img' => 'd-checklists',
                'label' => 'Checklisty',
                'cap' => 'Otevírací a úklidové seznamy krok za krokem; záznamy nelze upravit, jen opravit.',
            ],
            [
                'img' => 'd-approvals',
                'label' => 'Schvalování',
                'cap' => 'Specialistka požádá, vy schválíte jedním klepnutím. Schválení samo nikdy nezruší rezervaci.',
            ],
        ],
    ],
    'ops' => [
        'num' => '10',
        'label' => 'Zázemí',
        'title' => 'Veďte tým,|ne jen kalendář',
        'lead' => 'Úkoly, checklisty, schvalování, úrovně služeb a další. Každý modul je vypnutý, dokud ho nezapnete, jeden po druhém. Nic samo neosloví klienta, pokud k tomu nevytvoříte pravidlo.',
        'shots' => [
            [
                'img' => 'p-tasks',
                'cap' => 'Úkoly s pravidly a termíny',
            ],
            [
                'img' => 'p-checklists',
                'cap' => 'Hygienický deník, který ukážete inspekci',
            ],
            [
                'img' => 'p-approvals',
                'cap' => 'Schvalování jedním klepnutím',
            ],
            [
                'img' => 'p-automation',
                'cap' => 'Automatizace se směrováním upozornění',
            ],
        ],
        'mods' => [
            [
                'n' => 'Úkoly',
                'd' => 'Termíny, odložení a upozornění na zpoždění v Telegramu.',
            ],
            [
                'n' => 'Automatizační pravidla',
                'd' => '„Když se stane tohle, udělej tohle“, s náhledem před spuštěním.',
            ],
            [
                'n' => 'Úrovně služeb (SLA)',
                'd' => 'Cíle odezvy, priority a až čtyři úrovně eskalace.',
            ],
            [
                'n' => 'Checklisty a hygienický deník',
                'd' => 'Otevírací a úklidové seznamy v chatu; záznamy nelze upravit, jen opravit.',
            ],
            [
                'n' => 'Schvalování',
                'd' => 'Specialistka požádá o volno nebo změnu ceny; vy schválíte jedním klepnutím.',
            ],
            [
                'n' => 'Spokojenost zákazníků',
                'd' => 'Jedna otázka, která nikdy nebrání odkazu na recenzi.',
            ],
            [
                'n' => 'Reporty',
                'd' => 'Týdenní a měsíční přehledy a CSV, jen pro majitele.',
            ],
            [
                'n' => 'Znalostní báze',
                'd' => 'Články pro personál a pro asistenta.',
            ],
            [
                'n' => 'Štítky problémů',
                'd' => 'Co se pokazilo, s počty a trendy, nikdy se jmény klientů.',
            ],
            [
                'n' => 'Dodavatelé a smlouvy',
                'd' => 'Dodavatelé a připomínka obnovení před výpovědní lhůtou.',
            ],
            [
                'n' => 'Výkazy práce',
                'd' => 'Čas na osobu: rychle 5/15/30/60 minut nebo zadáním.',
            ],
            [
                'n' => 'Automatické přiřazení',
                'd' => 'Nové žádosti jdou osobě s nejméně otevřenými položkami.',
            ],
            [
                'n' => 'Nástěnka',
                'd' => 'Připnutá týmová nástěnka se značkami přečtení.',
            ],
            [
                'n' => 'Volno a dovolená',
                'd' => 'Volno, které pracovní doba respektuje.',
            ],
            [
                'n' => 'Vlastní role',
                'd' => 'Bezpečná oprávnění pro specialistku; peníze a zdravotní data nelze nikdy přidělit.',
            ],
            [
                'n' => 'Auditní záznam',
                'd' => 'Kdo co udělal, osobní hodnoty maskované, uchováno nejméně 90 dní.',
            ],
            [
                'n' => 'Šablony odpovědí',
                'd' => 'Hotové odpovědi ve čtyřech jazycích; odeslat musí člověk.',
            ],
            [
                'n' => 'Pole klientů',
                'd' => 'Až osm dalších údajů, jen pro personál.',
            ],
            [
                'n' => 'Směrování upozornění',
                'd' => 'Vyberte, kdo dostává jaký druh týmových upozornění.',
            ],
            [
                'n' => 'Moje oznámení',
                'd' => 'Každý si vybere, jaká oznámení v Telegramu dostává.',
            ],
            [
                'n' => 'Moje fronta v chatu',
                'd' => '/queue: moje otevřené úkoly a žádosti s tlačítky Odpovědět, Hotovo, Odložit a Zapsat čas.',
            ],
            [
                'n' => 'Uzavření nečinných žádostí',
                'd' => 'Uzavře zodpovězenou žádost, na kterou klient už nereaguje.',
            ],
            [
                'n' => 'Odchozí webhooky',
                'd' => 'Podepsaná oznámení o událostech na vaši adresu (jen identifikátory).',
            ],
            [
                'n' => 'Schránka Gmail / Outlook',
                'd' => 'Připojí schránku studia přes OAuth.',
            ],
        ],
        'fine' => 'Všechny moduly jsou volitelné, hotové a pokryté automatickými testy. Obrazovka Inbox je zatím ukázka s vzorovými daty, dokud nevznikne schránka požadavků.',
    ],
    'limits' => [
        'eyebrow' => 'Co není v ceně',
        'title' => 'Řečeno na rovinu',
        'lead' => 'Raději, abyste to věděli teď, než abyste to zjistili později.',
        'items' => [
            [
                'b' => 'Žádné SMS',
                't' => 'Upomínky a zprávy jdou přes Telegram. Hosté bez Telegramu se mohou objednat na webu a dostávají e-maily o své žádosti.',
            ],
            [
                'b' => 'Zatím žádná skutečná schránka',
                't' => 'Obrazovka Inbox je ukázka se vzorovými daty. Nejsou tu tikety ani odpovědi e-mailovým zákazníkům z aplikace.',
            ],
            [
                'b' => 'Není to pokladna',
                't' => 'PDF doklady se vystavují, ale aplikace není pokladna a nemá EET. Objednávání u dodavatelů zůstává ruční: objednáváte vy. Pokud musíte od 1. ledna 2027 evidovat tržby v EET 2.0, potřebujete samostatnou pokladnu.',
            ],
            [
                'b' => 'Žádná kamera pro čárové kódy na iPhonu',
                't' => 'Čtečky a QR skener Telegramu fungují; skenování kamerou na iPhonech neběží.',
            ],
            [
                'b' => 'Apple Pay a Google Pay',
                't' => 'Závisí na poskytovateli plateb a zemi a pro Česko nejsou potvrzeny. Cesta přes Stripe zatím není ověřena v testovacím režimu.',
            ],
            [
                'b' => 'Nastavení je na vás',
                't' => 'Token banky, poskytovatel plateb, AI klíč nebo klíč záloh se propojují s vašimi vlastními účty. Pomůžeme, ale funkce nemůžeme slíbit dřív, než tyto účty existují.',
            ],
        ],
    ],
    'note' => 'Všechny obrazovky jsou ukázkové studio se syntetickými daty, zobrazené anglicky.',
    'present' => [
        'menu_label' => 'Funkce',
        'menu' => [
            [
                'title' => 'Rezervace',
                'links' => [
                    [
                        'id' => 'clients',
                        'label' => 'Rezervace v Telegramu',
                    ],
                    [
                        'id' => 'visit',
                        'label' => 'Připomínky a návraty',
                    ],
                    [
                        'id' => 'website',
                        'label' => 'Rezervace z webu',
                    ],
                ],
            ],
            [
                'title' => 'Tým a kalendář',
                'links' => [
                    [
                        'id' => 'owner',
                        'label' => 'Kalendář a přehled dne',
                    ],
                    [
                        'id' => 'team',
                        'label' => 'Tým, služby, pobočky',
                    ],
                    [
                        'id' => 'ops',
                        'label' => 'Úkoly a kontrolní seznamy',
                    ],
                ],
            ],
            [
                'title' => 'Peníze a klienti',
                'links' => [
                    [
                        'id' => 'money',
                        'label' => 'Platby a doklady',
                    ],
                    [
                        'id' => 'crm',
                        'label' => 'Karty klientů',
                    ],
                    [
                        'id' => 'inventory',
                        'label' => 'Sklad a zásoby',
                    ],
                ],
            ],
            [
                'title' => 'Růst',
                'links' => [
                    [
                        'id' => 'ai',
                        'label' => 'AI asistent',
                    ],
                    [
                        'id' => 'social',
                        'label' => 'Příspěvky na sítě',
                    ],
                    [
                        'id' => 'price',
                        'label' => 'Kalkulačka ceny',
                    ],
                ],
            ],
        ],
        'trades' => [
            'title' => 'Pro podniky, které stojí na objednávkách',
            'note' => 'Vzorové řešení je řasové studio. Váš bot dostane vaše služby a jen části, které potřebujete.',
            'items' => [
                'Řasy a obočí',
                'Kadeřnictví',
                'Barbershopy',
                'Nehtová studia',
                'Kosmetika',
                'Masáže',
            ],
        ],
        'tour' => [
            'title' => 'Podívejte se v telefonu', 'lead' => 'Vyberte část a obrazovka se změní.', 'pause' => 'Pozastavit', 'play' => 'Spustit',
            'items' => [
                ['img' => 'c-slots', 'label' => 'Rezervace', 'text' => 'Klient si vybere službu, den a volný čas.'],
                ['img' => 'a-today', 'label' => 'Dnes', 'text' => 'Den na jeden pohled: návštěvy, hotovost, žádosti, které čekají.'],
                ['img' => 'a-calendar', 'label' => 'Kalendář', 'text' => 'Celý tým v jednom denním přehledu.'],
                ['img' => 'c-card', 'label' => 'Karta klienta', 'text' => 'Vlastní karta klienta s platbami a poukazy.'],
                ['img' => 'p-payments', 'label' => 'Platby', 'text' => 'Převody ke kontrole a peníze k vrácení.'],
                ['img' => 'p-finance', 'label' => 'Finance', 'text' => 'Co se vydělalo, co není zaplaceno a co dlužíte.'],
                ['img' => 'p-tasks', 'label' => 'Úkoly', 'text' => 'Úkoly týmu s termínem a odpovědnou osobou.'],
                ['img' => 'p-reviews', 'label' => 'Recenze', 'text' => 'Hodnocení a komentáře od klientů.'],
            ],
        ],
        'cards' => [
            [
                'id' => 'owner',
                'img' => 'd-calendar',
                'shape' => 'wide',
                'title' => 'Rezervace a kalendář',
                'text' => 'Klienti se objednají sami a celý tým je v jednom kalendáři.',
            ],
            [
                'id' => 'money',
                'img' => 'l-orders',
                'shape' => 'wide',
                'title' => 'Platby a zakázky',
                'text' => 'Vidíte, co je zaplaceno, co chybí a co se má vrátit.',
            ],
            [
                'id' => 'inventory',
                'img' => 'l-equipment',
                'shape' => 'wide',
                'title' => 'Sklad a vybavení',
                'text' => 'Zásoby ubývají s každou hotovou návštěvou; křesla, lampy a přístroje evidujete po kusech.',
            ],
            [
                'id' => 'crm',
                'img' => 'l-clients',
                'shape' => 'wide',
                'title' => 'Karty klientů',
                'text' => 'Historie, poukazy, platby a poznámky u každého klienta.',
            ],
        ],
        'rail_title' => 'Všechny funkce',
        'more' => 'Zobrazit všech {n} funkcí',
        'window' => 'Kalendář na počítači: sloupec pro každého člena týmu',
        'calc' => [
            'title' => 'Spočítejte si cenu',
            'lead' => 'Vyberte délku hostingu a co vaše studio potřebuje. Jde o odhad, ne o nabídku.',
            'years' => 'Počet let hostingu',
            'options' => 'Co potřebujete',
            'result' => 'Váš odhad',
            'once' => 'Vývoj, jednorázově',
            'yearly' => 'Hosting za rok',
            'total' => 'Celkem za zvolené roky',
            'from' => 'od',
            'currency' => 'Kč',
            'proposal' => 'Ocení se v písemné nabídce, v částce výše nejsou:',
            'cta' => 'Poslat jako poptávku',
            'note' => 'Nezávazné. Na tomto webu se nic neplatí.',
        ],
    ],
    'fresh' => [
        'visit' => [
            [
                'h' => 'Narozeninová nabídka',
                'p' => 'Sleva na další rezervaci jednou ročně a přání v Telegramu.',
                'tags' => [
                    'new',
                ],
            ],
            [
                'h' => 'Klienti po termínu',
                'p' => 'Seznam lidí, kteří přesáhli svůj obvyklý odstup mezi návštěvami. Nic neodejde, dokud nestisknete odeslat.',
                'tags' => [
                    'new',
                ],
            ],
        ],
        'owner' => [
            [
                'h' => 'Opakované návštěvy',
                'p' => 'Naplánujte sérii po jednom až čtyřech týdnech najednou.',
                'tags' => [
                    'new',
                ],
            ],
            [
                'h' => 'Vaše kalendářová aplikace',
                'p' => 'Rezervace uvidíte v Google, Apple nebo Outlook a obsazený čas ze soukromého kalendáře rezervaci zablokuje.',
                'tags' => [
                    'new',
                ],
            ],
        ],
        'money' => [
            [
                'h' => 'Balíčky návštěv',
                'p' => 'Prodávejte předplacené návštěvy jedné služby; každá rezervace jednu odečte.',
                'tags' => [
                    'new',
                ],
            ],
            [
                'h' => 'Pravidla záloh',
                'p' => 'Zálohu můžete chtít od nových klientů, od určité ceny nebo u vybraných služeb.',
                'tags' => [
                    'new',
                ],
            ],
            [
                'h' => 'Pro účetní',
                'p' => 'CSV s ověřenými platbami, vratkami a prodejem poukazů za zvolené období a daňový pomocník pro OSVČ bez DPH.',
                'tags' => [
                    'new',
                ],
            ],
        ],
        'crm' => [
            [
                'h' => 'Přeneste si klienty',
                'p' => 'Naimportujte klienty a dřívější návštěvy z CSV. Stávající záznamy se nepřepisují.',
                'tags' => [
                    'new',
                ],
            ],
        ],
        'website' => [
            [
                'h' => 'Upravujte web studia',
                'p' => 'Texty, obrázky i bloky měníte sami; web se zveřejní až po publikování.',
                'tags' => [
                    'new',
                ],
            ],
        ],
        'inventory' => [
            [
                'h' => 'Vybavení a štítky',
                'p' => 'Sledujte křesla, lampy a přístroje po kusech a tiskněte štítky s QR nebo čárovým kódem.',
                'tags' => [
                    'new',
                ],
            ],
        ],
    ],
];
