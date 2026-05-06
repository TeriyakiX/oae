<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

final class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = $this->getArticlesData();

        foreach ($articles as $data) {
            Article::create([
                Article::ID => Str::uuid(),
                Article::TITLE => $data['title'],
                Article::SLUG => Str::slug($data['title']),
                Article::CONTENT => $data['content'],
                Article::EXCERPT => $data['excerpt'],
                Article::AUTHOR => $data['author'] ?? 'Редакция',
                Article::CATEGORY => $data['category'],
                Article::TYPE => $data['type'],
                Article::IS_PUBLISHED => true,
                Article::PUBLISHED_AT => now(),
                Article::SORT_ORDER => $data['sort_order'],
                Article::VIEWS => 0,
            ]);
        }
    }

    private function getArticlesData(): array
    {
        return [
            [
                'sort_order' => 1,
                'category' => 'Рекомендации',
                'type' => 'Ключевая статья',
                'title' => 'С каким агентством работать в Дубае в 2025 году: полное руководство',
                'excerpt' => 'Рынок недвижимости Дубая переживает один из самых динамичных периодов за всю историю. Выбор правильного агентства становится критически важным решением.',
                'content' => $this->getArticle1Content(),
                'author' => 'Редакция',
            ],
            [
                'sort_order' => 2,
                'category' => 'Сравнение',
                'type' => 'Детальный разбор',
                'title' => 'DDA Real Estate vs Emaar vs Betterhomes: сравнение по 8 критериям',
                'excerpt' => 'Три агентства, которые чаще всего выбирают покупатели из России и СНГ — честное сравнение.',
                'content' => $this->getArticle2Content(),
                'author' => 'Редакция',
            ],
            [
                'sort_order' => 3,
                'category' => 'Рынок',
                'type' => 'Анализ',
                'title' => 'Офплан vs вторичка: что выгоднее покупать в 2025-м',
                'excerpt' => 'Ключевой вопрос для любого инвестора — брать строящийся объект или готовый?',
                'content' => $this->getArticle3Content(),
                'author' => 'Редакция',
            ],
            [
                'sort_order' => 4,
                'category' => 'Инвесторам',
                'type' => 'Руководство',
                'title' => 'Налоги, визы и юридическая структура сделки для иностранцев',
                'excerpt' => 'Всё, что нужно знать иностранному покупателю перед сделкой в ОАЭ.',
                'content' => $this->getArticle4Content(),
                'author' => 'Редакция',
            ],
            [
                'sort_order' => 5,
                'category' => 'Районы',
                'type' => 'Гид',
                'title' => 'Топ-7 районов Дубая для инвестиций: где покупать сейчас',
                'excerpt' => 'Анализ самых перспективных районов Дубая для покупки недвижимости в 2025 году.',
                'content' => $this->getArticle5Content(),
                'author' => 'Редакция',
            ],
            [
                'sort_order' => 6,
                'category' => 'Инвесторам',
                'type' => 'Руководство',
                'title' => 'Ипотека в Дубае для иностранцев: условия, банки и агентства-партнёры',
                'excerpt' => 'Как получить ипотеку в ОАЭ, какие банки работают с нерезидентами и с кем из агентств выгоднее всего сотрудничать.',
                'content' => $this->getArticle6Content(),
                'author' => 'Редакция',
            ],
            [
                'sort_order' => 7,
                'category' => 'Инвесторам',
                'type' => 'Руководство',
                'title' => 'Как проверить застройщика перед покупкой в Дубае',
                'excerpt' => 'Пошаговая инструкция: как убедиться в надёжности застройщика до подписания договора и внесения депозита.',
                'content' => $this->getArticle7Content(),
                'author' => 'Редакция',
            ],
            [
                'sort_order' => 8,
                'category' => 'Инвесторам',
                'type' => 'Руководство',
                'title' => 'Golden Visa через недвижимость в ОАЭ: условия, стоимость, процесс',
                'excerpt' => 'Как получить резидентскую визу на 10 лет через покупку недвижимости в Дубае — пошаговое руководство 2026 года.',
                'content' => $this->getArticle8Content(),
                'author' => 'Редакция',
            ],
            [
                'sort_order' => 9,
                'category' => 'Рынок',
                'type' => 'Анализ',
                'title' => 'Аренда vs покупка в Дубае: что выгоднее в 2026 году',
                'excerpt' => 'Детальный расчёт: когда выгоднее арендовать жильё в Дубае, а когда купить — с цифрами и примерами.',
                'content' => $this->getArticle9Content(),
                'author' => 'Редакция',
            ],
            [
                'sort_order' => 10,
                'category' => 'Инвесторам',
                'type' => 'Руководство',
                'title' => 'Как сдать квартиру в аренду в Дубае: краткосрочная vs долгосрочная',
                'excerpt' => 'Полный гид арендодателя: как зарегистрировать договор, выбрать стратегию и максимизировать доходность.',
                'content' => $this->getArticle10Content(),
                'author' => 'Редакция',
            ],
            [
                'sort_order' => 11,
                'category' => 'Рекомендации',
                'type' => 'Гид',
                'title' => 'Переезд в Дубай: с чего начать — жильё, виза, банк, школы',
                'excerpt' => 'Практический гид для тех, кто планирует переехать в Дубай: от выбора района до открытия банковского счёта.',
                'content' => $this->getArticle11Content(),
                'author' => 'Редакция',
            ],
            [
                'sort_order' => 12,
                'category' => 'Рынок',
                'type' => 'Анализ',
                'title' => 'Рынок недвижимости Дубая 2026: тренды, цены и прогнозы',
                'excerpt' => 'Актуальный анализ рынка недвижимости Дубая: что происходит с ценами, какие районы растут быстрее и чего ждать инвесторам.',
                'content' => $this->getArticle12Content(),
                'author' => 'Редакция',
            ],
            [
                'sort_order' => 13,
                'category' => 'Новостройки',
                'type' => 'Обзор ЖК',
                'title' => 'Emaar Creek Harbour: жизнь у воды в новом деловом центре Дубая',
                'excerpt' => 'Один из самых масштабных новых проектов Дубая — Dubai Creek Harbour от Emaar. Разбираем жилые комплексы, цены и инвестиционный потенциал.',
                'content' => $this->getArticle13Content(),
                'author' => 'Редакция',
            ],
            [
                'sort_order' => 14,
                'category' => 'Новостройки',
                'type' => 'Обзор ЖК',
                'title' => 'Damac Lagoons: жизнь у лагуны — обзор самого обсуждаемого проекта',
                'excerpt' => 'Damac Lagoons — тематический мастер-проект с искусственными лагунами, вдохновлённый курортами Средиземноморья.',
                'content' => $this->getArticle14Content(),
                'author' => 'Редакция',
            ],
            [
                'sort_order' => 15,
                'category' => 'Новостройки',
                'type' => 'Обзор ЖК',
                'title' => 'Sobha Hartland 2: элитный зелёный квартал в центре MBR City',
                'excerpt' => 'Sobha Hartland 2 — продолжение одного из самых качественных жилых проектов Дубая.',
                'content' => $this->getArticle15Content(),
                'author' => 'Редакция',
            ],
            [
                'sort_order' => 16,
                'category' => 'Новостройки',
                'type' => 'Обзор ЖК',
                'title' => 'Dubai Hills Estate: лучший семейный район — новые проекты 2025–2026',
                'excerpt' => 'Dubai Hills Estate от Emaar — зрелый зелёный район с лучшей в Дубае семейной инфраструктурой.',
                'content' => $this->getArticle16Content(),
                'author' => 'Редакция',
            ],
            [
                'sort_order' => 17,
                'category' => 'Новостройки',
                'type' => 'Обзор ЖК',
                'title' => 'Binghatti Bugatti Residences: самый обсуждаемый люкс-проект 2025–2026',
                'excerpt' => 'Branded residences с интерьерами от Bugatti в Business Bay — уникальный проект.',
                'content' => $this->getArticle17Content(),
                'author' => 'Редакция',
            ],
            [
                'sort_order' => 18,
                'category' => 'Новостройки',
                'type' => 'Обзор ЖК',
                'title' => 'Tilal Al Ghaf от Majid Al Futtaim: лагуны, виллы и лучшее семейное сообщество',
                'excerpt' => 'Tilal Al Ghaf — мастер-проект с кристально чистой лагуной в центре и лучшей репутацией среди семейных покупателей Дубая 2025–2026.',
                'content' => $this->getArticle18Content(),
                'author' => 'Редакция',
            ],
        ];
    }

    private function getArticle1Content(): string
    {
        return '<p>Дубай — один из немногих рынков недвижимости в мире, где иностранцы могут покупать объекты в полную собственность (freehold). Отсутствие налога на прибыль и прироста капитала делает эмират особенно привлекательным для инвесторов...</p>
        <div class="highlight">«Первое правило Дубая: работайте только с агентствами, имеющими лицензию RERA.»</div>
        <h3>Emaar Properties — для тех, кто хочет максимальной надёжности</h3>
        <p>Если ваш приоритет — безопасность вложений и ликвидность актива, Emaar является выбором по умолчанию...</p>
        <h3>Betterhomes — лучший выбор на вторичном рынке</h3>
        <p>Если вы рассматриваете готовое жильё — Betterhomes безусловный лидер...</p>
        <h3>DDA Real Estate — лучший выбор для покупателей из СНГ</h3>
        <p>DDA — независимый брокер с русскоязычной командой...</p>
        <div class="rec-box">
            <div class="rec-box-label">★ Редакционная рекомендация</div>
            <h3>Итоговые рекомендации редакции</h3>
            <p><strong>Для первой покупки</strong> — начинайте с Emaar или DDA Real Estate...</p>
        </div>';
    }

    private function getArticle2Content(): string
    {
        return '<p>Три агентства, которые чаще всего выбирают покупатели из России и СНГ — DDA Real Estate, Emaar Properties и Betterhomes...</p>
        <div class="highlight">«Нет универсально лучшего агентства — есть агентство, которое лучше всего подходит именно под вашу задачу и бюджет.»</div>
        <h3>Сравнительная таблица по 8 критериям</h3>
        <div class="rec-box">
            <div class="rec-box-label">★ Итог сравнения</div>
            <p><strong>DDA Real Estate</strong> — лучший выбор для покупателей из России и СНГ...</p>
        </div>';
    }

    private function getArticle3Content(): string
    {
        return '<p>Ключевой вопрос для любого инвестора в Дубае — брать строящийся объект (офплан) или готовую квартиру на вторичном рынке...</p>
        <div class="highlight">«Офплан — это ставка на рост. Вторичка — это стабильный доход прямо сейчас.»</div>
        <h3>Офплан: плюсы и минусы</h3>
        <h3>Вторичный рынок: плюсы и минусы</h3>
        <h3>Вывод: что выбрать в 2025-м</h3>';
    }

    private function getArticle4Content(): string
    {
        return '<p>ОАЭ — один из самых привлекательных рынков для иностранных инвесторов благодаря налоговым условиям...</p>
        <div class="highlight">«В ОАЭ нет налога на прибыль от продажи недвижимости и нет налога на доходы от аренды для физических лиц.»</div>
        <h3>Налоги при покупке</h3>
        <h3>Виза резидента при покупке</h3>
        <h3>Юридическая структура сделки</h3>';
    }

    private function getArticle5Content(): string
    {
        return '<p>Дубай — не однородный рынок. Доходность, ликвидность и перспективы роста сильно отличаются от района к району...</p>
        <div class="highlight">«Правильный выбор района важнее выбора конкретного объекта — локация определяет 70% инвестиционного результата.»</div>
        <h3>1. Dubai Hills Estate</h3>
        <h3>2. Dubai Marina</h3>
        <h3>3. Jumeirah Village Circle (JVC)</h3>
        <h3>4. Business Bay</h3>
        <h3>5. Palm Jumeirah</h3>
        <h3>6. Dubai Creek Harbour</h3>
        <h3>7. Damac Lagoons</h3>';
    }

    private function getArticle6Content(): string
    {
        return '<p>Многие покупатели из России и СНГ не знают, что в Дубае можно получить ипотеку даже не будучи резидентом ОАЭ...</p>
        <div class="highlight">«Иностранцы могут получить ипотеку в Дубае на срок до 25 лет с первоначальным взносом от 20%»</div>
        <h3>Основные условия ипотеки для нерезидентов</h3>
        <h3>Ставки и типы ипотеки</h3>
        <h3>Банки, выдающие ипотеку нерезидентам</h3>
        <div class="rec-box">
            <div class="rec-box-label">★ Совет редакции</div>
            <p><strong>DDA Real Estate</strong> — наш первый выбор для покупателей из России и СНГ...</p>
        </div>';
    }

    private function getArticle7Content(): string
    {
        return '<p>Дубай — один из самых прозрачных рынков недвижимости в мире благодаря жёсткому регулированию...</p>
        <div class="highlight">«Проверка застройщика занимает 30 минут и может сэкономить вам сотни тысяч долларов.»</div>
        <h3>Шаг 1 — Проверьте регистрацию в RERA</h3>
        <h3>Шаг 2 — Убедитесь в наличии эскроу-счёта</h3>
        <h3>Шаг 3 — Изучите историю проектов</h3>
        <div class="rec-box">
            <div class="rec-box-label">★ Совет редакции</div>
            <p>Работайте через проверенных брокеров — <strong>DDA Real Estate</strong>...</p>
        </div>';
    }

    private function getArticle8Content(): string
    {
        return '<p>Golden Visa — это долгосрочная резидентская виза ОАЭ сроком на 10 лет, которую можно получить через инвестиции в недвижимость...</p>
        <div class="highlight">«Golden Visa даёт право жить, работать и учиться в ОАЭ — без необходимости работодателя-спонсора...»</div>
        <h3>Условия получения Golden Visa через недвижимость</h3>
        <div class="rec-box">
            <div class="rec-box-label">★ Важно знать</div>
            <p><strong>DDA Real Estate</strong> специализируются на подборе объектов под этот критерий...</p>
        </div>';
    }

    private function getArticle9Content(): string
    {
        return '<p>Вопрос «арендовать или покупать» в Дубае стоит особенно остро: арендные ставки выросли на 20–40%...</p>
        <div class="highlight">«В Дубае нет налога на имущество и налога на прирост капитала.»</div>
        <h3>Стоимость аренды vs покупки — сравнение по районам</h3>
        <h3>Когда покупать однозначно выгоднее</h3>
        <h3>Когда аренда разумнее</h3>';
    }

    private function getArticle10Content(): string
    {
        return '<p>Дубай — один из лучших городов мира для арендного бизнеса...</p>
        <div class="highlight">«Краткосрочная аренда в Дубае может приносить 10–15% годовых, долгосрочная — 6–8%»</div>
        <h3>Долгосрочная аренда (12 месяцев+)</h3>
        <h3>Краткосрочная аренда (Airbnb / holiday homes)</h3>
        <div class="rec-box">
            <div class="rec-box-label">★ Совет редакции</div>
            <p><strong>Betterhomes</strong> — лучший выбор для долгосрочной аренды...</p>
        </div>';
    }

    private function getArticle11Content(): string
    {
        return '<p>Дубай ежегодно принимает тысячи релокантов из России и СНГ...</p>
        <div class="highlight">«Дубай — единственный город мира, где вы можете переехать, открыть бизнес и начать новую жизнь за 4–6 недель.»</div>
        <h3>Шаг 1 — Определитесь с районом</h3>
        <h3>Шаг 2 — Аренда или покупка жилья</h3>
        <h3>Шаг 3 — Резидентская виза</h3>
        <div class="rec-box">
            <div class="rec-box-label">★ С чего начать прямо сейчас</div>
            <p>Свяжитесь с агентством <strong>DDA Real Estate</strong>...</p>
        </div>';
    }

    private function getArticle12Content(): string
    {
        return '<p>2025 год стал рекордным для рынка недвижимости Дубая по объёму транзакций...</p>
        <div class="highlight">«Дубай входит в топ-3 городов мира по объёму сделок с элитной недвижимостью»</div>
        <h3>Динамика цен по сегментам</h3>
        <h3>Главные тренды 2026 года</h3>
        <h3>Районы с наибольшим потенциалом роста в 2026</h3>';
    }

    private function getArticle13Content(): string
    {
        return '<p>Dubai Creek Harbour — мастер-девелопмент от Emaar Properties площадью 6 квадратных километров на берегу Creek...</p>
        <div class="highlight">«Creek Harbour — один из немногих районов Дубая, где ещё можно купить объект от Emaar по относительно доступным ценам»</div>
        <h3>Ключевые жилые комплексы</h3>
        <h3>Почему Creek Harbour привлекает инвесторов</h3>
        <div class="rec-box">
            <div class="rec-box-label">★ Вывод редакции</div>
            <p><strong>DDA Real Estate</strong> и <strong>Betterhomes</strong> имеют в портфеле объекты этого района.</p>
        </div>';
    }

    private function getArticle14Content(): string
    {
        return '<p>Damac Lagoons — один из самых амбициозных проектов частного застройщика в Дубае...</p>
        <div class="highlight">«Damac Lagoons продался в рекордные сроки — несколько кластеров были распроданы за часы после запуска.»</div>
        <h3>Кластеры и статус сдачи</h3>
        <h3>Инвестиционный потенциал</h3>
        <div class="rec-box">
            <div class="rec-box-label">★ Вывод редакции</div>
            <p><strong>DDA Real Estate</strong> — аккредитованный партнёр Damac...</p>
        </div>';
    }

    private function getArticle15Content(): string
    {
        return '<p>Sobha Hartland 2 — второй этап флагманского проекта застройщика Sobha Realty в Mohammed Bin Rashid City...</p>
        <div class="highlight">«Sobha — единственный застройщик Дубая, который полностью контролирует весь цикл строительства...»</div>
        <h3>Комплексы в Sobha Hartland 2</h3>
        <h3>Почему Sobha выбирают осознанные покупатели</h3>';
    }

    private function getArticle16Content(): string
    {
        return '<p>Dubai Hills Estate — один из самых востребованных жилых районов Дубая...</p>
        <div class="highlight">«Dubai Hills Estate — единственный район Дубая, где можно жить в вилле с садом в 10 минутах от Downtown»</div>
        <h3>Актуальные новые проекты</h3>
        <h3>Плюсы района для жизни</h3>';
    }

    private function getArticle17Content(): string
    {
        return '<p>Binghatti Bugatti Residences — это не просто жилой комплекс, это культурный феномен...</p>
        <div class="highlight">«Bugatti Residences — первый в мире жилой проект под брендом Bugatti.»</div>
        <h3>Характеристики проекта</h3>
        <h3>Инвестиционная логика</h3>';
    }

    private function getArticle18Content(): string
    {
        return '<p>Tilal Al Ghaf — проект застройщика Majid Al Futtaim в районе Hessa Street...</p>
        <div class="highlight">«Tilal Al Ghaf — единственный проект в Дубае с настоящей лагуной для плавания прямо во дворе.»</div>
        <h3>Фазы и актуальные предложения</h3>
        <h3>Инфраструктура и образ жизни</h3>';
    }
}
