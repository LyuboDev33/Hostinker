<x-frontend>

    @section('SEO')
        <title>Общи условия за ползване | HostFox</title>

        <meta name="description"
            content="Запознайте се с общите условия за ползване на HostFox, условията за предоставяне на хостинг услуги, регистрация на домейни, плащания и защита на личните данни.">

        <meta name="robots" content="index,follow">

        <link rel="canonical" href="{{ url()->current() }}">

        <meta property="og:title" content="Общи условия | HostFox">
        <meta property="og:type" content="website">
        <meta property="og:locale" content="bg_BG">
        <meta property="og:site_name" content="HostFox">
        <meta property="og:url" content="{{ url()->current() }}">

        
    @endsection

    <!-- Legal Hero -->
    <section class="hf-legal-hero">
        <div class="container">

            <div class="hf-legal-heading">

                <span class="hf-legal-badge">
                    <i class="fa-solid fa-shield-halved"></i>
                    Правна информация
                </span>

                <h1>Общи условия <span>за ползване.</span></h1>

                <p>
                    Прозрачността е важна за нас. Запознайте се с условията,
                    правата и задълженията, свързани с използването на
                    услугите на HostFox.
                </p>

            </div>

        </div>
    </section>

    <!-- Legal Content -->
    <section class="hf-legal-area">
        <div class="container">
            <div class="row">

                <!-- Sidebar -->
                <div class="col-xl-3 col-lg-4">

                    <aside class="hf-legal-sidebar">

                        <div class="hf-legal-sidebar-heading">
                            <i class="fa-solid fa-list-ul"></i>
                            Съдържание
                        </div>

                        <nav class="hf-legal-navigation"
                            aria-label="Съдържание на общите условия">

                            <a href="#company">
                                <i class="fa-solid fa-building"></i>
                                Информация за дружеството
                            </a>

                            <a href="#general">
                                <i class="fa-solid fa-file-contract"></i>
                                Общи положения
                            </a>

                            <a href="#accounts">
                                <i class="fa-solid fa-user-shield"></i>
                                Потребителски профили
                            </a>

                            <a href="#hosting">
                                <i class="fa-solid fa-server"></i>
                                Хостинг услуги
                            </a>

                            <a href="#domains">
                                <i class="fa-solid fa-globe"></i>
                                Домейни
                            </a>

                            <a href="#payments">
                                <i class="fa-solid fa-credit-card"></i>
                                Цени и плащания
                            </a>

                            <a href="#renewals">
                                <i class="fa-solid fa-arrows-rotate"></i>
                                Подновяване на услуги
                            </a>

                            <a href="#restrictions">
                                <i class="fa-solid fa-ban"></i>
                                Забранени дейности
                            </a>

                            <a href="#backups">
                                <i class="fa-solid fa-database"></i>
                                Резервни копия
                            </a>

                            <a href="#withdrawal">
                                <i class="fa-solid fa-rotate-left"></i>
                                Право на отказ
                            </a>

                            <a href="#termination">
                                <i class="fa-solid fa-circle-xmark"></i>
                                Прекратяване на услуги
                            </a>

                            <a href="#liability">
                                <i class="fa-solid fa-scale-balanced"></i>
                                Отговорност
                            </a>

                            <a href="#privacy">
                                <i class="fa-solid fa-lock"></i>
                                Лични данни
                            </a>

                            <a href="#cookies">
                                <i class="fa-solid fa-cookie-bite"></i>
                                Бисквитки
                            </a>

                            <a href="#copyright">
                                <i class="fa-solid fa-copyright"></i>
                                Интелектуална собственост
                            </a>

                            <a href="#disputes">
                                <i class="fa-solid fa-gavel"></i>
                                Решаване на спорове
                            </a>

                        </nav>

                        <div class="hf-legal-sidebar-footer">
                            <i class="fa-solid fa-shield-halved"></i>
                            <p>
                                Вашите права и сигурност са важни за нас.
                            </p>
                        </div>

                    </aside>

                </div>

                <!-- Main Content -->
                <div class="col-xl-9 col-lg-8">

                    <div class="hf-legal-content">

                        <!-- Company -->
                        <article class="hf-legal-card" id="company">

                            <div class="hf-legal-card-heading">
                                <div class="hf-legal-icon">
                                    <i class="fa-solid fa-building"></i>
                                </div>

                                <div>
                                    <span>РАЗДЕЛ 01</span>
                                    <h2>Информация за дружеството</h2>
                                </div>
                            </div>

                            <p>
                                HostFox е платформа за предоставяне на
                                уеб хостинг, регистрация, трансфер и
                                управление на домейни, управлявана от
                                „СОФТЕКС ИТ“ ЕООД.
                            </p>

                            <div class="hf-legal-company-grid">

                                <div class="hf-legal-company-item">
                                    <i class="fa-solid fa-building"></i>
                                    <div>
                                        <span>Наименование</span>
                                        <strong>СОФТЕКС ИТ ЕООД</strong>
                                    </div>
                                </div>

                                <div class="hf-legal-company-item">
                                    <i class="fa-solid fa-earth-europe"></i>
                                    <div>
                                        <span>Наименование на латиница</span>
                                        <strong>SOFTEX IT LTD</strong>
                                    </div>
                                </div>

                                <div class="hf-legal-company-item">
                                    <i class="fa-solid fa-id-card"></i>
                                    <div>
                                        <span>ЕИК</span>
                                        <strong>208679039</strong>
                                    </div>
                                </div>

                                <div class="hf-legal-company-item">
                                    <i class="fa-solid fa-briefcase"></i>
                                    <div>
                                        <span>Правна форма</span>
                                        <strong>ЕООД</strong>
                                    </div>
                                </div>

                                <div class="hf-legal-company-item">
                                    <i class="fa-solid fa-user-tie"></i>
                                    <div>
                                        <span>Управител</span>
                                        <strong>Любомир Николаев Стоянов</strong>
                                    </div>
                                </div>

                                <div class="hf-legal-company-item">
                                    <i class="fa-solid fa-globe"></i>
                                    <div>
                                        <span>Уебсайт</span>
                                        <strong>
                                            <a href="https://hostfox.net">
                                                hostfox.net
                                            </a>
                                        </strong>
                                    </div>
                                </div>

                                <div class="hf-legal-company-item hf-legal-company-full">
                                    <i class="fa-solid fa-location-dot"></i>
                                    <div>
                                        <span>Седалище и адрес на управление</span>
                                        <strong>
                                            България, гр. Варна, п.к. 9002,
                                            район Приморски,
                                            ул. „Христина Морфова“ № 2
                                        </strong>
                                    </div>
                                </div>

                                {{-- Добавете официалния имейл и телефон
                                     на дружеството преди публикуване. --}}

                            </div>

                        </article>

                        <!-- General Terms -->
                        <article class="hf-legal-card" id="general">

                            <div class="hf-legal-card-heading">
                                <div class="hf-legal-icon">
                                    <i class="fa-solid fa-file-contract"></i>
                                </div>
                                <div>
                                    <span>РАЗДЕЛ 02</span>
                                    <h2>Общи положения</h2>
                                </div>
                            </div>

                            <p>
                                Настоящите Общи условия уреждат отношенията
                                между „СОФТЕКС ИТ“ ЕООД, наричано по-долу
                                „Доставчик“, и лицата, използващи услугите
                                на HostFox, наричани по-долу „Клиенти“.
                            </p>

                            <p>
                                Услугите са предназначени както за физически,
                                така и за юридически лица, които желаят да
                                изградят или управляват своето онлайн присъствие.
                            </p>

                            <p>
                                При извършване на поръчка Клиентът потвърждава,
                                че се е запознал с приложимите Общи условия,
                                характеристиките на избраната услуга,
                                нейната цена и срока на предоставяне.
                            </p>

                            <p>
                                Договорът се сключва след приемане на поръчката
                                от Доставчика, за което Клиентът получава
                                потвърждение по електронен път.
                            </p>

                        </article>

                        <!-- Accounts -->
                        <article class="hf-legal-card" id="accounts">

                            <div class="hf-legal-card-heading">
                                <div class="hf-legal-icon">
                                    <i class="fa-solid fa-user-shield"></i>
                                </div>
                                <div>
                                    <span>РАЗДЕЛ 03</span>
                                    <h2>Потребителски профили</h2>
                                </div>
                            </div>

                            <p>
                                За управление на закупените услуги Клиентът
                                създава потребителски профил в платформата HostFox.
                            </p>

                            <ul class="hf-legal-list">
                                <li>Предоставя верни и актуални данни при регистрация.</li>
                                <li>Пази поверителността на своите данни за достъп.</li>
                                <li>Използва сигурна и уникална парола.</li>
                                <li>Уведомява Доставчика при съмнение за неоторизиран достъп.</li>
                                <li>Актуализира информацията си при настъпила промяна.</li>
                            </ul>

                            <p>
                                Клиентът носи отговорност за действията,
                                извършени от него или от упълномощени от него
                                лица чрез потребителския профил.
                            </p>

                        </article>

                        <!-- Hosting -->
                        <article class="hf-legal-card" id="hosting">

                            <div class="hf-legal-card-heading">
                                <div class="hf-legal-icon">
                                    <i class="fa-solid fa-server"></i>
                                </div>
                                <div>
                                    <span>РАЗДЕЛ 04</span>
                                    <h2>Хостинг услуги</h2>
                                </div>
                            </div>

                            <p>
                                HostFox предоставя хостинг услуги, позволяващи
                                съхраняването и публикуването на уебсайтове,
                                приложения, бази данни и други допустими ресурси.
                            </p>

                            <p>
                                Характеристиките на всяка услуга, включително
                                дисковото пространство, техническите ограничения
                                и включените функционалности, са описани
                                в съответния хостинг план.
                            </p>

                            <ul class="hf-legal-list">
                                <li>Услугите се активират след потвърждение на плащането и успешно техническо конфигуриране.</li>
                                <li>Ресурсите се предоставят съобразно избрания план.</li>
                                <li>Клиентът отговаря за поддръжката и актуализирането на собствените си приложения.</li>
                                <li>При необходимост от допълнителни ресурси може да бъде избран подходящ по-висок план.</li>
                            </ul>

                            <div class="hf-legal-notice">
                                <i class="fa-solid fa-circle-info"></i>
                                <p>
                                    Възможни са временни прекъсвания във връзка
                                    с техническа профилактика, актуализации,
                                    аварии или мерки за сигурност.
                                    Това не ограничава законовите права
                                    на потребителите.
                                </p>
                            </div>

                        </article>

                        <!-- Domains -->
                        <article class="hf-legal-card" id="domains">

                            <div class="hf-legal-card-heading">
                                <div class="hf-legal-icon">
                                    <i class="fa-solid fa-globe"></i>
                                </div>
                                <div>
                                    <span>РАЗДЕЛ 05</span>
                                    <h2>Регистрация и трансфер на домейни</h2>
                                </div>
                            </div>

                            <p>
                                Регистрацията, трансферът и подновяването
                                на домейни се извършват посредством
                                партньорски регистратори и съответните
                                регистри на домейн разширения.
                            </p>

                            <ul class="hf-legal-list">
                                <li>Проверката за свободен домейн не гарантира неговата регистрация.</li>
                                <li>Регистрацията е успешна след потвърждение от съответния регистратор.</li>
                                <li>Клиентът предоставя точни регистрационни данни.</li>
                                <li>Домейните се регистрират за избрания при поръчката период.</li>
                                <li>Трансферът може да изисква валиден EPP код и отключване на домейна.</li>
                                <li>Прилагат се правилата на съответния регистър и регистратор.</li>
                            </ul>

                            <p>
                                При неуспешна регистрация или трансфер,
                                за които Клиентът е заплатил, Доставчикът
                                урежда възстановяването на сумата съобразно
                                причината за неизпълнението, договора и
                                приложимото законодателство.
                            </p>

                            <div class="hf-legal-notice hf-legal-notice-warning">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                <p>
                                    Неподновяването на домейн в необходимия срок
                                    може да доведе до допълнителни такси
                                    за възстановяване или окончателна загуба
                                    на правото за използването му.
                                </p>
                            </div>

                        </article>

                        <!-- Payments -->
                        <article class="hf-legal-card" id="payments">

                            <div class="hf-legal-card-heading">
                                <div class="hf-legal-icon">
                                    <i class="fa-solid fa-credit-card"></i>
                                </div>
                                <div>
                                    <span>РАЗДЕЛ 06</span>
                                    <h2>Цени и плащания</h2>
                                </div>
                            </div>

                            <p>
                                Цените на услугите са посочени в платформата
                                HostFox. Преди финализиране на поръчката
                                Клиентът получава информация за крайната
                                дължима сума, приложимите данъци и периода
                                на предоставяне на услугата.
                            </p>

                            <p>
                                Електронните плащания с банкови карти се
                                обработват чрез платежната инфраструктура
                                на Stripe.
                            </p>

                            <ul class="hf-legal-list">
                                <li>Плащанията се извършват чрез наличните при поръчката платежни методи.</li>
                                <li>Промоционалните цени могат да се отнасят само за първоначалния период.</li>
                                <li>Цената за подновяване може да се различава от първоначалната цена.</li>
                                <li>Вече платените периоди не се преоценяват едностранно.</li>
                                <li>Документите за извършените плащания се издават съобразно приложимото законодателство.</li>
                            </ul>

                            <div class="hf-legal-notice">
                                <i class="fa-solid fa-lock"></i>
                                <p>
                                    При плащане чрез Stripe данните на банковата
                                    карта се обработват от платежния доставчик.
                                    HostFox не съхранява пълния номер на картата
                                    или нейния код за сигурност.
                                </p>
                            </div>

                        </article>

                        <!-- Renewals -->
                        <article class="hf-legal-card" id="renewals">

                            <div class="hf-legal-card-heading">
                                <div class="hf-legal-icon">
                                    <i class="fa-solid fa-arrows-rotate"></i>
                                </div>
                                <div>
                                    <span>РАЗДЕЛ 07</span>
                                    <h2>Абонаменти и подновяване</h2>
                                </div>
                            </div>

                            <p>
                                Абонаментните услуги се предоставят за
                                избрания при закупуването период.
                            </p>

                            <p>
                                Когато Клиентът е избрал автоматично
                                подновяване, плащанията се извършват
                                периодично чрез предоставения платежен метод
                                съобразно договорените условия.
                            </p>

                            <p>
                                Клиентът може да управлява или прекрати
                                автоматичното подновяване чрез своя
                                потребителски профил.
                            </p>

                            <p>
                                При промяна на цената за бъдещ период
                                Клиентът се уведомява съобразно приложимото
                                законодателство и условията на договора.
                            </p>

                            <p>
                                При неуспешно плащане услугата може да бъде
                                временно ограничена след изтичане на
                                предплатения период и приложимия срок
                                за допълнително плащане, ако има такъв.
                            </p>

                        </article>

                        <!-- Restrictions -->
                        <article class="hf-legal-card" id="restrictions">

                            <div class="hf-legal-card-heading">
                                <div class="hf-legal-icon">
                                    <i class="fa-solid fa-ban"></i>
                                </div>
                                <div>
                                    <span>РАЗДЕЛ 08</span>
                                    <h2>Забранени дейности</h2>
                                </div>
                            </div>

                            <p>
                                Клиентите се задължават да използват услугите
                                на HostFox законосъобразно и по начин,
                                който не застрашава сигурността на
                                инфраструктурата и останалите потребители.
                            </p>

                            <div class="hf-legal-prohibited">

                                <div>
                                    <i class="fa-solid fa-envelope-circle-check"></i>
                                    Изпращане на непоискани масови съобщения (SPAM).
                                </div>

                                <div>
                                    <i class="fa-solid fa-virus"></i>
                                    Разпространение на зловреден софтуер.
                                </div>

                                <div>
                                    <i class="fa-solid fa-user-secret"></i>
                                    Фишинг, измами и кражба на идентичност.
                                </div>

                                <div>
                                    <i class="fa-solid fa-network-wired"></i>
                                    Неоторизирани атаки срещу системи и мрежи.
                                </div>

                                <div>
                                    <i class="fa-brands fa-bitcoin"></i>
                                    Неоторизирано добиване на криптовалути.
                                </div>

                                <div>
                                    <i class="fa-solid fa-copyright"></i>
                                    Нарушаване на права на интелектуална собственост.
                                </div>

                                <div>
                                    <i class="fa-solid fa-gauge-high"></i>
                                    Злоупотреба с предоставените сървърни ресурси.
                                </div>

                                <div>
                                    <i class="fa-solid fa-gavel"></i>
                                    Публикуване или разпространение на незаконно съдържание.
                                </div>

                            </div>

                            <p>
                                При установено нарушение Доставчикът може
                                да предприеме пропорционални мерки,
                                включително ограничаване на засегнатата услуга,
                                при спазване на приложимите изисквания
                                за уведомяване и обжалване.
                            </p>

                        </article>

                        <!-- Backups -->
                        <article class="hf-legal-card" id="backups">

                            <div class="hf-legal-card-heading">
                                <div class="hf-legal-icon">
                                    <i class="fa-solid fa-database"></i>
                                </div>
                                <div>
                                    <span>РАЗДЕЛ 09</span>
                                    <h2>Резервни копия и съхранение на данни</h2>
                                </div>
                            </div>

                            <p>
                                Клиентите следва да поддържат независими
                                резервни копия на своите уебсайтове,
                                файлове, бази данни и друга важна информация.
                            </p>

                            <p>
                                Когато избраният хостинг план включва
                                автоматични резервни копия, тяхната честота,
                                срок на съхранение и възможности за
                                възстановяване се определят от условията
                                на съответната услуга.
                            </p>

                            <div class="hf-legal-notice hf-legal-notice-warning">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                <p>
                                    Препоръчваме да изтеглите копие на
                                    своите данни преди прекратяване или
                                    изтичане на хостинг услугата.
                                </p>
                            </div>

                        </article>

                        <!-- Withdrawal -->
                        <article class="hf-legal-card" id="withdrawal">

                            <div class="hf-legal-card-heading">
                                <div class="hf-legal-icon">
                                    <i class="fa-solid fa-rotate-left"></i>
                                </div>
                                <div>
                                    <span>РАЗДЕЛ 10</span>
                                    <h2>Право на отказ и възстановяване на суми</h2>
                                </div>
                            </div>

                            <p>
                                Потребителите по смисъла на Закона за защита
                                на потребителите имат право да се откажат
                                от договор за услуга, сключен от разстояние,
                                в срок от 14 дни от сключването му,
                                освен в предвидените от закона случаи.
                            </p>

                            <p>
                                Когато потребителят изрично е поискал
                                изпълнението на услугата да започне преди
                                изтичане на срока за отказ, при упражняване
                                на това право може да дължи пропорционална
                                сума за действително предоставената услуга,
                                ако са изпълнени законовите предпоставки.
                            </p>

                            <p>
                                Правото на отказ може да отпадне при
                                напълно изпълнена услуга, когато са налице
                                изискуемите от закона предварително изрично
                                съгласие и потвърждение от потребителя.
                            </p>

                            <p>
                                Регистрацията и трансферът на домейни
                                се разглеждат съобразно естеството на
                                услугата, степента на нейното изпълнение
                                и приложимите законови разпоредби.
                            </p>

                            <p>
                                При основателно упражнено право на отказ
                                дължимите суми се възстановяват в законовия
                                срок чрез първоначалното платежно средство,
                                освен ако потребителят изрично не се е
                                съгласил с друг начин без допълнителни разходи.
                            </p>

                            <div class="hf-legal-form-example">

                                <h3>
                                    <i class="fa-solid fa-file-lines"></i>
                                    Формуляр за отказ от договор
                                </h3>

                                <p>До: „СОФТЕКС ИТ“ ЕООД, ЕИК 208679039</p>

                                <p>
                                    С настоящото Ви уведомявам, че се
                                    отказвам от сключения от мен договор
                                    за предоставяне на следната услуга:
                                </p>

                                <div class="hf-legal-form-line">Услуга:</div>
                                <div class="hf-legal-form-line">Номер на поръчка:</div>
                                <div class="hf-legal-form-line">Дата на сключване на договора:</div>
                                <div class="hf-legal-form-line">Име на потребителя:</div>
                                <div class="hf-legal-form-line">Адрес на потребителя:</div>
                                <div class="hf-legal-form-line">Дата:</div>
                                <div class="hf-legal-form-line">Подпис (при подаване на хартия):</div>

                            </div>

                        </article>

                        <!-- Termination -->
                        <article class="hf-legal-card" id="termination">

                            <div class="hf-legal-card-heading">
                                <div class="hf-legal-icon">
                                    <i class="fa-solid fa-circle-xmark"></i>
                                </div>
                                <div>
                                    <span>РАЗДЕЛ 11</span>
                                    <h2>Прекратяване и ограничаване на услуги</h2>
                                </div>
                            </div>

                            <p>
                                Предоставянето на услуга може да бъде
                                прекратено при:
                            </p>

                            <ul class="hf-legal-list">
                                <li>Изтичане на договорения период без подновяване.</li>
                                <li>Подадено искане за прекратяване от Клиента.</li>
                                <li>Неплащане на дължими суми.</li>
                                <li>Съществено нарушение на настоящите Общи условия.</li>
                                <li>Законово основание или разпореждане на компетентен орган.</li>
                            </ul>

                            <p>
                                След окончателно прекратяване на услугата
                                съхраняваните данни могат да бъдат изтрити
                                съобразно предварително обявените срокове
                                за съхранение и приложимите законови задължения.
                            </p>

                            <p>
                                Прекратяването на автоматичното подновяване
                                не означава непременно незабавно прекратяване
                                на вече заплатения период.
                            </p>

                        </article>

                        <!-- Liability -->
                        <article class="hf-legal-card" id="liability">

                            <div class="hf-legal-card-heading">
                                <div class="hf-legal-icon">
                                    <i class="fa-solid fa-scale-balanced"></i>
                                </div>
                                <div>
                                    <span>РАЗДЕЛ 12</span>
                                    <h2>Отговорност</h2>
                                </div>
                            </div>

                            <p>
                                Доставчикът полага дължимата професионална
                                грижа за сигурното и надеждно предоставяне
                                на договорените услуги.
                            </p>

                            <p>
                                Клиентът отговаря за законосъобразността
                                на публикуваното от него съдържание,
                                конфигурацията на собствените си приложения
                                и предоставянето на достъп на трети лица.
                            </p>

                            <p>
                                Отговорността на страните при технически
                                неизправности, действия на трети лица,
                                непреодолима сила или неизпълнение се
                                определя съобразно договора и приложимото
                                законодателство.
                            </p>

                            <p>
                                Никоя разпоредба от настоящите Общи условия
                                не ограничава задължителните законови права
                                на потребителите или отговорност, която
                                не може да бъде изключена по закон.
                            </p>

                        </article>

                        <!-- Privacy -->
                        <article class="hf-legal-card" id="privacy">

                            <div class="hf-legal-card-heading">
                                <div class="hf-legal-icon">
                                    <i class="fa-solid fa-lock"></i>
                                </div>
                                <div>
                                    <span>РАЗДЕЛ 13</span>
                                    <h2>Защита на личните данни</h2>
                                </div>
                            </div>

                            <p>
                                „СОФТЕКС ИТ“ ЕООД обработва лични данни
                                във връзка с предоставянето на услугите
                                на HostFox при спазване на Регламент
                                (ЕС) 2016/679 (GDPR) и приложимото
                                българско законодателство.
                            </p>

                            <h3>Цели на обработването</h3>

                            <ul class="hf-legal-list">
                                <li>Регистрация и управление на потребителски профили.</li>
                                <li>Изпълнение на поръчки и предоставяне на услуги.</li>
                                <li>Обработка на плащания и счетоводна отчетност.</li>
                                <li>Регистрация и управление на домейни.</li>
                                <li>Техническа поддръжка и комуникация.</li>
                                <li>Предотвратяване на измами и защита на инфраструктурата.</li>
                            </ul>

                            <h3>Права на субектите на данни</h3>

                            <ul class="hf-legal-list">
                                <li>Право на достъп до личните данни.</li>
                                <li>Право на коригиране.</li>
                                <li>Право на изтриване при наличие на законово основание.</li>
                                <li>Право на ограничаване на обработването.</li>
                                <li>Право на преносимост, когато е приложимо.</li>
                                <li>Право на възражение срещу обработването.</li>
                                <li>Право на оттегляне на дадено съгласие.</li>
                                <li>Право на жалба до компетентния надзорен орган.</li>
                            </ul>

                            <p>
                                Подробна информация за правните основания,
                                получателите на данни, сроковете за съхранение
                                и упражняването на тези права следва да бъде
                                предоставена в Политиката за поверителност
                                на HostFox.
                            </p>

                        </article>

                        <!-- Cookies -->
                        <article class="hf-legal-card" id="cookies">

                            <div class="hf-legal-card-heading">
                                <div class="hf-legal-icon">
                                    <i class="fa-solid fa-cookie-bite"></i>
                                </div>
                                <div>
                                    <span>РАЗДЕЛ 14</span>
                                    <h2>Политика за използване на бисквитки</h2>
                                </div>
                            </div>

                            <p>
                                Бисквитките (cookies) са малки файлове,
                                които могат да бъдат съхранявани на Вашето
                                устройство при посещение на уебсайт.
                                Те подпомагат функционирането на платформата
                                и предоставянето на определени функционалности.
                            </p>

                            <h3>Категории бисквитки</h3>

                            <div class="hf-legal-cookie-grid">

                                <div class="hf-legal-cookie-card">

                                    <div class="hf-legal-cookie-icon">
                                        <i class="fa-solid fa-shield-halved"></i>
                                    </div>

                                    <span class="hf-legal-cookie-tag required">
                                        Необходими
                                    </span>

                                    <h4>Строго необходими</h4>

                                    <p>
                                        Осигуряват вход в профила, управление
                                        на сесията, количката и защитата
                                        на електронните формуляри.
                                    </p>

                                </div>

                                <div class="hf-legal-cookie-card">

                                    <div class="hf-legal-cookie-icon">
                                        <i class="fa-solid fa-sliders"></i>
                                    </div>

                                    <span class="hf-legal-cookie-tag">
                                        Според предназначението
                                    </span>

                                    <h4>Функционални</h4>

                                    <p>
                                        Позволяват запомняне на предпочитания
                                        и персонализиране на потребителското
                                        изживяване, когато се използват.
                                    </p>

                                </div>

                                <div class="hf-legal-cookie-card">

                                    <div class="hf-legal-cookie-icon">
                                        <i class="fa-solid fa-chart-line"></i>
                                    </div>

                                    <span class="hf-legal-cookie-tag">
                                        Със съгласие
                                    </span>

                                    <h4>Аналитични</h4>

                                    <p>
                                        При използване на аналитични инструменти
                                        подпомагат измерването на посещаемостта
                                        и подобряването на платформата.
                                    </p>

                                </div>

                                <div class="hf-legal-cookie-card">

                                    <div class="hf-legal-cookie-icon">
                                        <i class="fa-solid fa-bullhorn"></i>
                                    </div>

                                    <span class="hf-legal-cookie-tag">
                                        Със съгласие
                                    </span>

                                    <h4>Маркетингови</h4>

                                    <p>
                                        При използване на рекламни инструменти
                                        позволяват измерване на кампании
                                        и персонализиране на рекламите.
                                    </p>

                                </div>

                            </div>

                            <h3>Управление на бисквитките</h3>

                            <p>
                                Строго необходимите бисквитки се използват
                                за осигуряване на изрично поисканите
                                функционалности на платформата.
                            </p>

                            <p>
                                Бисквитките, за които се изисква съгласие,
                                могат да бъдат активирани единствено след
                                неговото предоставяне. Потребителят може
                                да откаже или оттегли съгласието си
                                по всяко време.
                            </p>

                            <p>
                                Можете също да управлявате или изтривате
                                бисквитките чрез настройките на Вашия браузър.
                                Ограничаването на необходимите бисквитки
                                може да наруши работата на определени
                                функционалности.
                            </p>

                            <div class="hf-legal-notice">
                                <i class="fa-solid fa-cookie-bite"></i>
                                <p>
                                    Използването на строго необходимите
                                    бисквитки не означава автоматично
                                    съгласие за аналитични или
                                    маркетингови бисквитки.
                                </p>
                            </div>

                        </article>

                        <!-- Copyright -->
                        <article class="hf-legal-card" id="copyright">

                            <div class="hf-legal-card-heading">
                                <div class="hf-legal-icon">
                                    <i class="fa-solid fa-copyright"></i>
                                </div>
                                <div>
                                    <span>РАЗДЕЛ 15</span>
                                    <h2>Интелектуална собственост</h2>
                                </div>
                            </div>

                            <p>
                                Дизайнът, логото, текстовете, графичните
                                елементи и програмните компоненти на HostFox
                                са защитени съобразно приложимото
                                законодателство и принадлежат на
                                Доставчика или съответните правоносители.
                            </p>

                            <p>
                                Клиентът запазва правата върху собственото
                                си съдържание, публикувано чрез предоставените
                                хостинг услуги.
                            </p>

                            <p>
                                Предоставянето на хостинг услуга не води
                                до прехвърляне на собствеността върху
                                съдържанието на Клиента към Доставчика.
                            </p>

                        </article>

                        <!-- Disputes -->
                        <article class="hf-legal-card" id="disputes">

                            <div class="hf-legal-card-heading">
                                <div class="hf-legal-icon">
                                    <i class="fa-solid fa-gavel"></i>
                                </div>
                                <div>
                                    <span>РАЗДЕЛ 16</span>
                                    <h2>Приложимо право и решаване на спорове</h2>
                                </div>
                            </div>

                            <p>
                                За неуредените в настоящите Общи условия
                                въпроси се прилага действащото законодателство
                                на Република България и приложимото право
                                на Европейския съюз.
                            </p>

                            <p>
                                При възникване на спор страните могат да
                                потърсят доброволно уреждане чрез преговори,
                                помирителна процедура или друг допустим
                                извънсъдебен способ.
                            </p>

                            <p>
                                Това не ограничава правото на Клиента
                                да сезира компетентен орган или съд.
                            </p>

                            <h3>Компетентни институции</h3>

                            <div class="hf-legal-authorities">

                                <a href="https://kzp.bg"
                                    target="_blank"
                                    rel="noopener noreferrer">

                                    <div class="hf-legal-authority-icon">
                                        <i class="fa-solid fa-shield-halved"></i>
                                    </div>

                                    <div>
                                        <strong>Комисия за защита на потребителите</strong>
                                        <span>kzp.bg</span>
                                    </div>

                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>

                                </a>

                                <a href="https://cpdp.bg"
                                    target="_blank"
                                    rel="noopener noreferrer">

                                    <div class="hf-legal-authority-icon">
                                        <i class="fa-solid fa-user-lock"></i>
                                    </div>

                                    <div>
                                        <strong>Комисия за защита на личните данни</strong>
                                        <span>cpdp.bg</span>
                                    </div>

                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>

                                </a>

                                <a href="https://nra.bg"
                                    target="_blank"
                                    rel="noopener noreferrer">

                                    <div class="hf-legal-authority-icon">
                                        <i class="fa-solid fa-landmark"></i>
                                    </div>

                                    <div>
                                        <strong>Национална агенция за приходите</strong>
                                        <span>nra.bg</span>
                                    </div>

                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>

                                </a>

                            </div>

                            <h3>Изменения на Общите условия</h3>

                            <p>
                                Доставчикът може да актуализира настоящите
                                Общи условия при промени в услугите,
                                техническите изисквания или законодателството.
                            </p>

                            <p>
                                За изменения, засягащи действащи договори,
                                Клиентите се уведомяват съобразно приложимите
                                законови изисквания. Запазват се всички
                                законови права на потребителите.
                            </p>

                        </article>

                        <!-- Bottom Card -->
                        <div class="hf-legal-bottom">

                            <div class="hf-legal-bottom-icon">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>

                            <div>
                                <h3>Доверие, сигурност и прозрачност.</h3>
                                <p>
                                    HostFox е услуга на „СОФТЕКС ИТ“ ЕООД.
                                    Благодарим Ви, че ни се доверявате.
                                </p>
                            </div>

                            <a href="#company" class="hf-legal-top-btn"
                                aria-label="Обратно към началото">
                                <i class="fa-solid fa-arrow-up"></i>
                            </a>

                        </div>

                    </div>

                </div>

            </div>
        </div>
    </section>

</x-frontend>
