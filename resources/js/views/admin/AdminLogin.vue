<template>
    <div class="admin-login">
        <div class="login-card">
            <div class="login-header">
                <h1>Гид агентств в ОАЭ</h1>
                <p>Вход в админ-панель</p>
            </div>
            <form @submit.prevent="handleLogin">
                <div class="form-group">
                    <label>Email</label>
                    <input v-model="form.email" type="email" class="form-control" required autofocus>
                </div>
                <div class="form-group">
                    <label>Пароль</label>
                    <input v-model="form.password" type="password" class="form-control" required>
                </div>
                <button type="submit" class="btn-login" :disabled="loading">
                    {{ loading ? 'Вход...' : 'Войти в админку' }}
                </button>
                <p v-if="error" class="error">{{ error }}</p>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';

const router = useRouter();
const form = ref({ email: '', password: '' });
const loading = ref(false);
const error = ref('');

const handleLogin = async () => {
    loading.value = true;
    error.value = '';

    try {
        const response = await fetch('/api/auth/login', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(form.value),
        });

        const data = await response.json();

        if (data.success) {
            localStorage.setItem('admin_token', data.data.token);
            localStorage.setItem('admin_user', JSON.stringify(data.data.user));
            router.push('/admin');
        } else {
            error.value = data.message || 'Неверный email или пароль';
        }
    } catch (err) {
        error.value = 'Ошибка соединения с сервером';
    } finally {
        loading.value = false;
    }
};
</script>

<style scoped>
.admin-login {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #0F2140 0%, #1E3A6E 100%);
}
.login-card {
    background: var(--cream);
    border-radius: 12px;
    padding: 2.5rem;
    width: 100%;
    max-width: 420px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
}
.login-header {
    text-align: center;
    margin-bottom: 2rem;
}
.login-header h1 {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    color: var(--navy);
}
.login-header p {
    font-size: 0.8rem;
    color: var(--muted);
    margin-top: 0.3rem;
}
.form-group {
    margin-bottom: 1.2rem;
}
.form-group label {
    display: block;
    font-size: 0.7rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--dim);
    margin-bottom: 0.3rem;
}
.form-control {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 1px solid var(--border);
    border-radius: 4px;
    font-size: 0.85rem;
    font-family: 'Outfit', sans-serif;
    outline: none;
    transition: border-color 0.2s;
}
.form-control:focus {
    border-color: var(--teal);
}
.btn-login {
    width: 100%;
    padding: 0.85rem;
    background: var(--teal);
    color: white;
    border: none;
    border-radius: 4px;
    font-size: 0.9rem;
    font-weight: 500;
    letter-spacing: 0.05em;
    cursor: pointer;
    transition: background 0.2s;
}
.btn-login:hover:not(:disabled) {
    background: var(--teal-d);
}
.btn-login:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}
.error {
    color: var(--red);
    font-size: 0.8rem;
    text-align: center;
    margin-top: 1rem;
}
</style>
