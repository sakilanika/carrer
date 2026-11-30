<script setup>
import { reactive, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { ArrowRight, Eye, EyeOff, KeyRound, LoaderCircle, Lock, Mail, ShieldCheck } from '@lucide/vue';
import { login } from '../auth';

const router = useRouter();
const route = useRoute();

const form = reactive({ email: '', password: '', remember: true });
const errors = ref({});
const message = ref('');
const loading = ref(false);
const show = ref(false);

const submit = async () => {
    errors.value = {};
    message.value = '';
    loading.value = true;
    try {
        await login(form);
        const redirect = typeof route.query.redirect === 'string' && route.query.redirect.startsWith('/') ? route.query.redirect : '/';
        router.replace(redirect);
    } catch (e) {
        errors.value = e.errors ?? {};
        if (!Object.keys(errors.value).length) message.value = e.message;
    } finally {
        loading.value = false;
    }
};
</script>

<template>
    <div class="login">
        <!-- Brand side -->
        <aside class="side">
            <span class="grid" aria-hidden="true"></span>
            <span class="glow" aria-hidden="true"></span>
            <span class="rings" aria-hidden="true"><i></i><i></i><i></i></span>

            <div class="brand">
                <span class="mark">KH</span>
                <span>
                    <strong>Portfolio Admin</strong>
                    <small>Content management</small>
                </span>
            </div>

            <div class="pitch">
                <h2>Update your whole portfolio without touching code.</h2>
                <ul>
                    <li><ShieldCheck :size="18" /> Edit every section: text, images, icons</li>
                    <li><ShieldCheck :size="18" /> Upload project screenshots</li>
                    <li><ShieldCheck :size="18" /> Read and manage client inquiries</li>
                </ul>
            </div>

            <small class="foot">Secured with Laravel session authentication</small>
        </aside>

        <!-- Form side -->
        <main class="form-side">
            <form class="card form" novalidate @submit.prevent="submit">
                <span class="lock"><KeyRound :size="24" /></span>
                <h1>Welcome back</h1>
                <p class="sub">Sign in to manage your portfolio.</p>

                <div v-if="message" class="alert" role="alert">{{ message }}</div>

                <label class="label" for="email">Email</label>
                <div class="input-wrap">
                    <Mail :size="17" />
                    <input
                        id="email"
                        v-model="form.email"
                        class="input"
                        :class="{ invalid: errors.email }"
                        type="email"
                        autocomplete="username"
                        placeholder="you@example.com"
                        autofocus
                    />
                </div>
                <p v-if="errors.email" class="error-text">{{ errors.email[0] }}</p>

                <label class="label pw-label" for="password">Password</label>
                <div class="input-wrap">
                    <Lock :size="17" />
                    <input
                        id="password"
                        v-model="form.password"
                        class="input"
                        :class="{ invalid: errors.password }"
                        :type="show ? 'text' : 'password'"
                        autocomplete="current-password"
                        placeholder="••••••••"
                    />
                    <button type="button" class="eye" :aria-label="show ? 'Hide password' : 'Show password'" @click="show = !show">
                        <EyeOff v-if="show" :size="17" />
                        <Eye v-else :size="17" />
                    </button>
                </div>
                <p v-if="errors.password" class="error-text">{{ errors.password[0] }}</p>

                <label class="remember">
                    <input v-model="form.remember" type="checkbox" />
                    Keep me signed in
                </label>

                <button class="btn btn-primary submit" type="submit" :disabled="loading">
                    <LoaderCircle v-if="loading" class="spin" :size="18" />
                    <template v-else>
                        Sign in
                        <ArrowRight :size="18" />
                    </template>
                </button>

                <a href="/" class="back">← Back to website</a>
            </form>
        </main>
    </div>
</template>

<style scoped>
.login {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    min-height: 100vh;
}

/* Brand side */
.side {
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 44px;
    overflow: hidden;
    background: linear-gradient(160deg, #0d2a20, #071510 70%);
    color: #edf8f3;
    isolation: isolate;
}

.grid {
    position: absolute;
    z-index: -1;
    inset: 0;
    background-image:
        linear-gradient(rgba(237, 248, 243, 0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(237, 248, 243, 0.05) 1px, transparent 1px);
    background-size: 44px 44px;
    mask-image: radial-gradient(ellipse at 30% 30%, #000, transparent 70%);
    -webkit-mask-image: radial-gradient(ellipse at 30% 30%, #000, transparent 70%);
}

.glow {
    position: absolute;
    z-index: -1;
    right: -20%;
    bottom: -20%;
    width: 80%;
    height: 70%;
    border-radius: 50%;
    background: radial-gradient(closest-side, rgba(23, 168, 110, 0.45), transparent);
    filter: blur(30px);
    animation: breathe 8s ease-in-out infinite alternate;
}

.rings {
    position: absolute;
    z-index: -1;
    right: 18%;
    bottom: 26%;
}

.rings i {
    position: absolute;
    width: 140px;
    height: 140px;
    border: 1px solid rgba(110, 225, 173, 0.35);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    animation: ripple 5s linear infinite;
}

.rings i:nth-child(2) {
    animation-delay: -1.7s;
}

.rings i:nth-child(3) {
    animation-delay: -3.4s;
}

.brand {
    display: flex;
    align-items: center;
    gap: 12px;
}

.mark {
    display: grid;
    width: 46px;
    height: 46px;
    place-items: center;
    border-radius: 14px;
    background: linear-gradient(145deg, var(--accent), var(--accent-strong));
    font-family: var(--font-display);
    font-weight: 800;
}

.brand strong,
.brand small {
    display: block;
}

.brand strong {
    font-family: var(--font-display);
    font-size: 1.05rem;
}

.brand small {
    color: #a7b8b1;
    font-size: 0.8rem;
}

.pitch h2 {
    max-width: 16ch;
    font-family: var(--font-display);
    font-size: clamp(1.8rem, 3vw, 2.6rem);
    font-weight: 800;
    line-height: 1.1;
    letter-spacing: -0.03em;
}

.pitch ul {
    display: grid;
    gap: 12px;
    margin: 26px 0 0;
    padding: 0;
    list-style: none;
}

.pitch li {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #c9d8d2;
    font-weight: 600;
}

.pitch li svg {
    color: #6ee1ad;
}

.foot {
    color: #7d918a;
    font-size: 0.8rem;
}

/* Form side */
.form-side {
    display: grid;
    place-items: center;
    padding: 30px 20px;
}

.form {
    width: min(420px, 100%);
    padding: 34px;
    box-shadow: 0 40px 80px -40px rgba(9, 20, 16, 0.35);
    animation: rise 0.6s var(--ease-out) both;
}

.lock {
    display: inline-grid;
    width: 54px;
    height: 54px;
    place-items: center;
    border-radius: 16px;
    background: var(--accent-soft);
    color: var(--accent);
}

.form h1 {
    margin-top: 18px;
    font-family: var(--font-display);
    font-size: 1.6rem;
    font-weight: 800;
}

.sub {
    margin: 6px 0 24px;
    color: var(--muted);
}

.alert {
    margin-bottom: 16px;
    padding: 12px 14px;
    border-radius: 12px;
    background: rgba(239, 68, 68, 0.1);
    color: var(--danger);
    font-size: 0.88rem;
    font-weight: 600;
}

.pw-label {
    margin-top: 16px;
}

.input-wrap {
    position: relative;
}

.input-wrap > svg {
    position: absolute;
    top: 50%;
    left: 14px;
    color: var(--muted);
    transform: translateY(-50%);
    pointer-events: none;
}

.input-wrap .input {
    min-height: 48px;
    padding-left: 42px;
}

.eye {
    position: absolute;
    top: 50%;
    right: 8px;
    display: grid;
    width: 34px;
    height: 34px;
    place-items: center;
    border: 0;
    border-radius: 9px;
    background: none;
    color: var(--muted);
    cursor: pointer;
    transform: translateY(-50%);
}

.eye:hover {
    background: var(--surface-2);
    color: var(--text);
}

.remember {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 16px;
    color: var(--muted);
    font-size: 0.88rem;
    font-weight: 600;
    cursor: pointer;
}

.remember input {
    width: 16px;
    height: 16px;
    accent-color: var(--accent);
}

.submit {
    width: 100%;
    min-height: 50px;
    margin-top: 22px;
    font-size: 0.95rem;
}

.back {
    display: block;
    margin-top: 18px;
    color: var(--muted);
    font-size: 0.85rem;
    font-weight: 600;
    text-align: center;
}

.back:hover {
    color: var(--accent-text);
}

@keyframes rise {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
}

@keyframes breathe {
    to {
        transform: scale(1.2) translate(-8%, -8%);
    }
}

@keyframes ripple {
    from {
        opacity: 1;
        transform: translate(-50%, -50%) scale(0.4);
    }
    to {
        opacity: 0;
        transform: translate(-50%, -50%) scale(3);
    }
}

@media (max-width: 860px) {
    .login {
        grid-template-columns: 1fr;
    }

    .side {
        display: none;
    }
}
</style>
