<template>
    <section class="tips" id="tips">
        <div class="section-label">Практические советы</div>
        <h2 class="section-title">Как выбрать агентство:<br><em>8 правил</em></h2>

        <div class="tips-grid">
            <div class="tip-card"><div class="tip-num">01</div><div class="tip-title">Проверяйте лицензию RERA</div><p class="tip-body">Каждый брокер в Дубае обязан иметь лицензию RERA. Проверить номер можно бесплатно на сайте DubaiLand или через приложение Dubai REST.</p></div>
            <div class="tip-card"><div class="tip-num">02</div><div class="tip-title">Избегайте эксклюзивных контрактов</div><p class="tip-body">Надёжные агентства не требуют подписывать эксклюзив на первом же этапе. Если вас давят на быстрое решение и эксклюзивный договор — это тревожный сигнал.</p></div>
            <div class="tip-card"><div class="tip-num">03</div><div class="tip-title">Работайте с русскоязычными агентами</div><p class="tip-body">У всех крупных агентств есть русскоязычные менеджеры. Это критически важно для понимания всех нюансов договора и финансовых условий.</p></div>
            <div class="tip-card"><div class="tip-num">04</div><div class="tip-title">Проверяйте проект в DLD</div><p class="tip-body">Все зарегистрированные объекты недвижимости в Дубае видны в реестре Dubai Land Department. Прежде чем вносить депозит — убедитесь, что проект зарегистрирован и эскроу-счёт открыт.</p></div>
            <div class="tip-card"><div class="tip-num">05</div><div class="tip-title">Уточняйте условия SPA</div><p class="tip-body">Sale & Purchase Agreement — ключевой документ. Обратите внимание на штрафные санкции при задержке застройщика, механизм расторжения и условия рассрочки.</p></div>
            <div class="tip-card"><div class="tip-num">06</div><div class="tip-title">Не покупайте через Instagram</div><p class="tip-body">Большинство мошеннических схем начинается в социальных сетях. Всегда работайте с официальными офисами компаний или их верифицированными партнёрами.</p></div>
            <div class="tip-card"><div class="tip-num">07</div><div class="tip-title">Изучайте сервисные сборы</div><p class="tip-body">Service charge — ежегодный взнос за обслуживание комплекса. В luxury-проектах он может достигать 30–50 AED/кв.фут в год. Это существенно влияет на реальный ROI.</p></div>
            <div class="tip-card"><div class="tip-num">08</div><div class="tip-title">Посетите объект лично</div><p class="tip-body">Даже при покупке офплана — посетите шоурум, готовые аналоги, район. Многие покупатели, сделавшие сделку дистанционно под давлением агентов, потом сожалели о выборе локации.</p></div>
        </div>

        <div class="tips-cta">
            <div class="tips-cta-content">
                <p class="tips-cta-label">Бесплатная консультация</p>
                <h3 class="tips-cta-title">Выбрать подходящее <em>агентство</em></h3>
                <p class="tips-cta-desc">Оставьте имя и телефон — мы изучим ваши задачи и подберём агентство, которое подходит именно вам. Ответим в течение 30 минут.</p>
            </div>
            <div class="tips-cta-form">
                <button class="btn-consult" @click="openModal">
                    Выбрать подходящее агентство
                </button>
            </div>
        </div>
    </section>
</template>

<script setup>
const openModal = () => {
    window.dispatchEvent(new CustomEvent('open-lead-modal'));
};
</script>

<style scoped>
.tips {
    background: var(--cream);
    padding: 6rem 3rem;
}
.section-label {
    font-size: 0.68rem;
    letter-spacing: 0.3em;
    text-transform: uppercase;
    color: var(--teal);
    margin-bottom: 0.9rem;
}
.section-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2rem, 4vw, 3rem);
    font-weight: 400;
    line-height: 1.15;
    margin-bottom: 1.4rem;
    color: var(--navy);
}
.section-title em {
    font-style: italic;
    color: var(--teal);
}
.tips-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 1.5rem;
    margin-top: 3rem;
}
.tip-card {
    background: var(--sand);
    border: 1px solid var(--border);
    border-radius: 4px;
    padding: 2rem;
    transition: border-color 0.3s, background 0.3s;
}
.tip-card:hover {
    border-color: var(--teal);
    background: var(--cream);
}
.tip-num {
    font-family: 'Playfair Display', serif;
    font-size: 2.8rem;
    font-weight: 400;
    color: var(--teal);
    opacity: 0.4;
    line-height: 1;
    margin-bottom: 1rem;
}
.tip-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.05rem;
    font-weight: 700;
    margin-bottom: 0.7rem;
    color: var(--navy);
}
.tip-body {
    font-size: 0.83rem;
    color: var(--text-muted);
    line-height: 1.85;
}
.tips-cta {
    margin-top: 3.5rem;
    background: var(--navy);
    border-radius: 6px;
    padding: 3rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 2.5rem;
    flex-wrap: wrap;
}
.tips-cta-content {
    max-width: 420px;
}
.tips-cta-label {
    font-size: 0.68rem;
    letter-spacing: 0.25em;
    text-transform: uppercase;
    color: var(--teal-light);
    margin-bottom: 0.8rem;
    font-family: 'Outfit', sans-serif;
}
.tips-cta-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.7rem;
    font-weight: 400;
    color: var(--sand);
    line-height: 1.25;
    margin-bottom: 0.9rem;
}
.tips-cta-title em {
    font-style: italic;
    color: var(--teal-light);
}
.tips-cta-desc {
    font-size: 0.88rem;
    color: rgba(245, 240, 232, 0.55);
    font-family: 'Outfit', sans-serif;
    line-height: 1.8;
}
.tips-cta-form {
    flex: 1;
    min-width: 280px;
    max-width: 380px;
}
.btn-consult {
    width: 100%;
    padding: 0.9rem;
    border: none;
    border-radius: 3px;
    cursor: pointer;
    background: linear-gradient(135deg, #C9A84C, #E8C96A);
    color: #0F2140;
    font-family: 'Outfit', sans-serif;
    font-size: 0.85rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    box-shadow: 0 4px 18px rgba(201, 168, 76, 0.3);
    transition: all 0.2s;
}
.btn-consult:hover {
    filter: brightness(1.08);
    transform: translateY(-1px);
}
@media (max-width: 768px) {
    .tips {
        padding: 3rem 1.2rem;
    }
    .tips-grid {
        grid-template-columns: 1fr;
    }
    .tips-cta {
        padding: 1.5rem;
    }
}
</style>
