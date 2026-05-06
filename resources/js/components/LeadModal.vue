<template>
    <Teleport to="body">
        <Transition name="modal-fade">
            <div v-if="isOpen" class="modal-overlay" @click.self="closeModal">
                <div class="modal-container">
                    <div class="modal-header">
                        <div>
                            <div class="modal-header-label">Бесплатная консультация</div>
                            <div class="modal-header-title">Подобрать агентство</div>
                        </div>
                        <button class="modal-close" @click="closeModal">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M18 6L6 18M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <div class="modal-body">
                        <div v-if="!submitted && !loading">
                            <div class="modal-desc">
                                Оставьте заявку — мы подберём агентство под ваши задачи и бюджет. Ответим в течение 30 минут.
                            </div>

                            <form @submit.prevent="submitForm" class="modal-form">
                                <!-- Honeypot поле для ботов (скрыто) -->
                                <div style="display: none;">
                                    <label for="website">Website</label>
                                    <input id="website" type="text" name="website" v-model="honeypot" autocomplete="off" tabindex="-1">
                                </div>

                                <div class="form-group">
                                    <label>Ваше имя <span class="required">*</span></label>
                                    <input
                                        v-model="form.name"
                                        type="text"
                                        placeholder="Александр"
                                        :class="{ 'error': errors.name }"
                                    >
                                    <span v-if="errors.name" class="error-text">{{ errors.name }}</span>
                                </div>

                                <div class="form-group">
                                    <label>Телефон / WhatsApp <span class="required">*</span></label>
                                    <input
                                        v-model="form.phone"
                                        type="tel"
                                        placeholder="+7 900 000 00 00"
                                        :class="{ 'error': errors.phone }"
                                    >
                                    <span v-if="errors.phone" class="error-text">{{ errors.phone }}</span>
                                </div>

                                <div class="form-group">
                                    <label>Email (опционально)</label>
                                    <input
                                        v-model="form.email"
                                        type="email"
                                        placeholder="your@email.com"
                                        :class="{ 'error': errors.email }"
                                    >
                                    <span v-if="errors.email" class="error-text">{{ errors.email }}</span>
                                </div>

                                <div class="form-group">
                                    <label>Комментарий</label>
                                    <textarea
                                        v-model="form.message"
                                        rows="3"
                                        placeholder="Расскажите о ваших пожеланиях..."
                                    ></textarea>
                                </div>

                                <button type="submit" class="submit-btn" :disabled="submitting">
                                    <span v-if="submitting">Отправка...</span>
                                    <span v-else>Отправить заявку</span>
                                </button>

                                <p class="form-note">
                                    Нажимая кнопку, вы соглашаетесь на
                                    <a href="#" @click.prevent="showPrivacyModal">обработку персональных данных</a>
                                </p>
                            </form>
                        </div>

                        <div v-else-if="loading" class="loading-state">
                            <div class="spinner"></div>
                            <p>Отправка заявки...</p>
                        </div>

                        <div v-else class="success-state">
                            <div class="success-icon">✓</div>
                            <div class="success-title">Заявка отправлена!</div>
                            <p class="success-text">
                                Мы свяжемся с вами в течение 30 минут и подберём лучшее агентство под ваши задачи.
                            </p>
                            <button class="close-success-btn" @click="closeModal">Закрыть</button>
                        </div>
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';

const isOpen = ref(false);
const submitted = ref(false);
const loading = ref(false);
const submitting = ref(false);
const honeypot = ref('');

const form = ref({
    name: '',
    phone: '',
    email: '',
    message: ''
});

const errors = ref({
    name: '',
    phone: '',
    email: ''
});

const showPrivacyModal = () => {
    alert('Ваши данные используются только для связи с вами и подбора агентства. Мы не передаём данные третьим лицам.');
};

const validateForm = () => {
    let isValid = true;
    errors.value = { name: '', phone: '', email: '' };

    // Проверка honeypot — если заполнено, то бот
    if (honeypot.value) {
        return false;
    }

    if (!form.value.name.trim()) {
        errors.value.name = 'Введите ваше имя';
        isValid = false;
    } else if (form.value.name.length < 2) {
        errors.value.name = 'Имя должно содержать не менее 2 символов';
        isValid = false;
    }

    if (!form.value.phone.trim()) {
        errors.value.phone = 'Введите номер телефона';
        isValid = false;
    } else if (form.value.phone.length < 10) {
        errors.value.phone = 'Введите корректный номер телефона';
        isValid = false;
    }

    if (form.value.email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.value.email)) {
        errors.value.email = 'Введите корректный email';
        isValid = false;
    }

    return isValid;
};

const submitForm = async () => {
    if (!validateForm()) return;

    submitting.value = true;
    loading.value = true;

    try {
        const response = await fetch('/api/public/leads', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                name: form.value.name,
                phone: form.value.phone,
                email: form.value.email || null,
                message: form.value.message || null
            })
        });

        const data = await response.json();

        if (data.success) {
            submitted.value = true;
            form.value = { name: '', phone: '', email: '', message: '' };
        } else {
            alert(data.message || 'Ошибка при отправке. Попробуйте позже.');
        }
    } catch (error) {
        console.error('Submit error:', error);
        alert('Ошибка соединения. Проверьте интернет и попробуйте снова.');
    } finally {
        submitting.value = false;
        loading.value = false;
    }
};

const openModal = () => {
    isOpen.value = true;
    document.body.style.overflow = 'hidden';
    submitted.value = false;
    loading.value = false;
    submitting.value = false;
    honeypot.value = '';
    errors.value = { name: '', phone: '', email: '' };
};

const closeModal = () => {
    isOpen.value = false;
    document.body.style.overflow = '';
};

const handleOpenEvent = () => openModal();

onMounted(() => {
    window.addEventListener('open-lead-modal', handleOpenEvent);
});

onUnmounted(() => {
    window.removeEventListener('open-lead-modal', handleOpenEvent);
});
</script>

<style scoped>
/* Transition */
.modal-fade-enter-active,
.modal-fade-leave-active {
    transition: opacity 0.3s ease;
}

.modal-fade-enter-from,
.modal-fade-leave-to {
    opacity: 0;
}

/* Overlay */
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(15, 33, 64, 0.8);
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1rem;
    backdrop-filter: blur(8px);
}

/* Container */
.modal-container {
    background: var(--cream);
    border-radius: 16px;
    width: 100%;
    max-width: 520px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
    animation: slideUp 0.3s ease;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Header */
.modal-header {
    background: linear-gradient(135deg, var(--navy) 0%, var(--navy2) 100%);
    padding: 1.5rem 1.8rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    position: sticky;
    top: 0;
    z-index: 10;
}

.modal-header-label {
    font-size: 0.7rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--teal-light);
    margin-bottom: 0.3rem;
    font-family: 'Outfit', sans-serif;
}

.modal-header-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.3rem;
    color: var(--text-muted);
    font-weight: 500;
}

.modal-close {
    background: rgba(255, 255, 255, 0.1);
    border: none;
    color: rgba(245, 240, 232, 0.6);
    cursor: pointer;
    padding: 8px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}

.modal-close:hover {
    background: rgba(255, 255, 255, 0.2);
    color: var(--sand);
}

/* Body */
.modal-body {
    padding: 1.8rem;
}

.modal-desc {
    font-size: 0.9rem;
    color: var(--text-muted);
    line-height: 1.7;
    margin-bottom: 1.8rem;
    font-family: 'Outfit', sans-serif;
}

/* Form */
.modal-form {
    display: flex;
    flex-direction: column;
    gap: 1.2rem;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
}

.form-group label {
    font-size: 0.7rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--dim);
    font-family: 'Outfit', sans-serif;
    font-weight: 500;
}

.form-group .required {
    color: var(--teal);
    font-weight: 600;
}

.form-group input,
.form-group textarea {
    padding: 0.8rem 1rem;
    border: 1.5px solid var(--border);
    border-radius: 10px;
    font-size: 0.9rem;
    font-family: 'Outfit', sans-serif;
    color: var(--text);
    background: var(--sand);
    outline: none;
    transition: all 0.2s;
    width: 100%;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: var(--teal);
    background: var(--cream);
    box-shadow: 0 0 0 3px rgba(29, 158, 117, 0.1);
}

.form-group input.error,
.form-group textarea.error {
    border-color: var(--red);
}

.error-text {
    font-size: 0.7rem;
    color: var(--red);
    margin-top: 0.2rem;
}

/* Submit Button */
.submit-btn {
    margin-top: 0.8rem;
    padding: 1rem;
    background: linear-gradient(135deg, var(--teal) 0%, var(--teal-dim) 100%);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 0.9rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    font-family: 'Outfit', sans-serif;
}

.submit-btn:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(29, 158, 117, 0.3);
}

.submit-btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

.form-note {
    font-size: 0.7rem;
    color: var(--dim);
    text-align: center;
    font-family: 'Outfit', sans-serif;
    margin-top: 0.5rem;
}
.form-note a {
    color: var(--teal);
    text-decoration: none;
}
.form-note a:hover {
    text-decoration: underline;
}

/* Success State */
.success-state {
    text-align: center;
    padding: 1rem 0;
}

.success-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, var(--teal) 0%, var(--teal-dim) 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    font-size: 2.5rem;
    color: white;
    font-weight: 700;
}

.success-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    color: var(--navy);
    margin-bottom: 0.8rem;
    font-weight: 500;
}

.success-text {
    font-size: 0.9rem;
    color: var(--text-muted);
    font-family: 'Outfit', sans-serif;
    line-height: 1.7;
    margin-bottom: 1.8rem;
}

.close-success-btn {
    padding: 0.8rem 1.8rem;
    background: var(--teal);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 0.85rem;
    cursor: pointer;
    transition: background 0.2s;
}

.close-success-btn:hover {
    background: var(--teal-dim);
}

/* Loading State */
.loading-state {
    text-align: center;
    padding: 2rem 0;
}

.spinner {
    width: 50px;
    height: 50px;
    border: 3px solid var(--border);
    border-top-color: var(--teal);
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
    margin: 0 auto 1rem;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

.loading-state p {
    color: var(--text-muted);
    font-size: 0.9rem;
}

/* Scrollbar */
.modal-container::-webkit-scrollbar {
    width: 6px;
}

.modal-container::-webkit-scrollbar-track {
    background: var(--sand);
}

.modal-container::-webkit-scrollbar-thumb {
    background: var(--border2);
    border-radius: 3px;
}

.modal-container::-webkit-scrollbar-thumb:hover {
    background: var(--teal);
}
</style>
