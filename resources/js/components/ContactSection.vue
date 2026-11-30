<script setup>
import { computed, reactive, ref } from 'vue';
import {
    ArrowUpRight,
    AtSign,
    Check,
    CircleAlert,
    Copy,
    LoaderCircle,
    MailCheck,
    MessageSquareText,
    RotateCcw,
    Send,
    User,
} from '@lucide/vue';
import { contact, socials } from '../data/site';
import { icon } from '../icons';

const form = reactive({
    name: '',
    email: '',
    type: contact.projectTypes[0].label,
    budget: '',
    message: '',
});

const errors = reactive({});
const status = ref('idle'); // idle | sending | sent
const shake = ref(false);
const copied = ref('');

const remaining = computed(() => contact.messageLimit - form.message.length);

const validate = () => {
    errors.name = form.name.trim().length < 2 ? 'Please enter your name.' : '';
    errors.email = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email.trim()) ? '' : 'Please enter a valid email address.';
    errors.message =
        form.message.trim().length < 10 ? 'Tell me a little more about your project (10+ characters).' : '';
    return !errors.name && !errors.email && !errors.message;
};

const clearError = (field) => {
    if (errors[field]) errors[field] = '';
};

const mailtoHref = computed(() => {
    const subject = `New project inquiry: ${form.type}`;
    const lines = [`Name: ${form.name}`, `Email: ${form.email}`, `Project type: ${form.type}`];
    if (form.budget) lines.push(`Budget: ${form.budget}`);
    lines.push('', form.message);
    return `mailto:${contact.recipient}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(lines.join('\n'))}`;
});

const sendError = ref('');
const honeypot = ref('');

const submit = async () => {
    sendError.value = '';
    if (!validate()) {
        shake.value = false;
        requestAnimationFrame(() => (shake.value = true));
        return;
    }

    status.value = 'sending';
    try {
        const res = await fetch('/contact', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
            },
            body: JSON.stringify({
                name: form.name,
                email: form.email,
                project_type: form.type,
                budget: form.budget || null,
                message: form.message,
                website: honeypot.value,
            }),
        });

        if (res.status === 422) {
            const { errors: serverErrors = {} } = await res.json();
            Object.entries(serverErrors).forEach(([field, messages]) => (errors[field] = messages[0]));
            status.value = 'idle';
            return;
        }
        if (res.status === 429) throw new Error('Too many messages. Please wait a minute and try again.');
        if (!res.ok) throw new Error('Something went wrong while sending.');

        status.value = 'sent';
    } catch (e) {
        sendError.value = e.message || 'Something went wrong while sending.';
        status.value = 'idle';
    }
};

const reset = () => {
    sendError.value = '';
    Object.assign(form, { name: '', email: '', type: contact.projectTypes[0].label, budget: '', message: '' });
    status.value = 'idle';
};

const copy = async (value) => {
    try {
        await navigator.clipboard.writeText(value);
        copied.value = value;
        setTimeout(() => (copied.value = ''), 1800);
    } catch {
        /* clipboard blocked: the link itself still works */
    }
};
</script>

<template>
    <section id="contact" class="contact">
        <div v-reveal class="shell">
            <!-- Info panel -->
            <aside class="info">
                <span class="info-grid" aria-hidden="true"></span>
                <span class="info-glow" aria-hidden="true"></span>

                <span class="kicker">
                    <component :is="icon(contact.icon)" :size="16" />
                    {{ contact.kicker }}
                </span>
                <h2>{{ contact.title }}</h2>
                <p class="lead">{{ contact.description }}</p>

                <div class="status">
                    <span class="pulse" aria-hidden="true"><i></i></span>
                    <span>
                        <strong>{{ contact.availability.text }}</strong>
                        <small>{{ contact.availability.note }}</small>
                    </span>
                </div>

                <div class="methods">
                    <div v-for="method in contact.methods" :key="method.label" class="method">
                        <span class="m-icon"><component :is="icon(method.icon)" :size="19" /></span>
                        <component :is="method.href ? 'a' : 'span'" :href="method.href || undefined" class="m-text">
                            <small>{{ method.label }}</small>
                            <strong>{{ method.value }}</strong>
                        </component>
                        <button
                            v-if="method.copy"
                            type="button"
                            class="m-copy"
                            :class="{ done: copied === method.value }"
                            :aria-label="`Copy ${method.label.toLowerCase()}`"
                            @click="copy(method.value)"
                        >
                            <Check v-if="copied === method.value" :size="15" />
                            <Copy v-else :size="15" />
                            <span class="tip">{{ copied === method.value ? 'Copied!' : 'Copy' }}</span>
                        </button>
                    </div>
                </div>

                <div class="info-socials">
                    <a
                        v-for="social in socials"
                        :key="social.label"
                        :href="social.href"
                        :aria-label="social.label"
                        target="_blank"
                        rel="noopener"
                    >
                        <component :is="icon(social.icon)" :size="17" />
                    </a>
                </div>
            </aside>

            <!-- Form -->
            <div class="form-wrap">
                <Transition name="swap" mode="out-in">
                    <form v-if="status !== 'sent'" key="form" class="form" :class="{ shake }" novalidate @submit.prevent="submit" @animationend="shake = false">
                        <div class="row">
                            <label class="field" :class="{ invalid: errors.name }">
                                <User class="f-icon" :size="18" />
                                <input v-model="form.name" type="text" name="name" placeholder=" " autocomplete="name" @input="clearError('name')" />
                                <span class="f-label">Your name</span>
                                <small v-if="errors.name" class="err"><CircleAlert :size="13" /> {{ errors.name }}</small>
                            </label>
                            <label class="field" :class="{ invalid: errors.email }">
                                <AtSign class="f-icon" :size="18" />
                                <input v-model="form.email" type="email" name="email" placeholder=" " autocomplete="email" @input="clearError('email')" />
                                <span class="f-label">Email address</span>
                                <small v-if="errors.email" class="err"><CircleAlert :size="13" /> {{ errors.email }}</small>
                            </label>
                        </div>

                        <fieldset class="group">
                            <legend>What do you need?</legend>
                            <div class="chips">
                                <label v-for="type in contact.projectTypes" :key="type.label" class="chip" :class="{ on: form.type === type.label }">
                                    <input v-model="form.type" type="radio" name="type" :value="type.label" />
                                    <component :is="icon(type.icon)" :size="16" />
                                    {{ type.label }}
                                </label>
                            </div>
                        </fieldset>

                        <fieldset class="group">
                            <legend>Estimated budget <span>(optional)</span></legend>
                            <div class="chips">
                                <label v-for="budget in contact.budgets" :key="budget" class="chip chip-sm" :class="{ on: form.budget === budget }">
                                    <input v-model="form.budget" type="radio" name="budget" :value="budget" />
                                    {{ budget }}
                                </label>
                            </div>
                        </fieldset>

                        <label class="field area" :class="{ invalid: errors.message }">
                            <MessageSquareText class="f-icon" :size="18" />
                            <textarea
                                v-model="form.message"
                                name="message"
                                rows="5"
                                placeholder=" "
                                :maxlength="contact.messageLimit"
                                @input="clearError('message')"
                            ></textarea>
                            <span class="f-label">Project details: pages, features, deadline…</span>
                            <span class="counter" :class="{ low: remaining < 100 }">{{ remaining }}</span>
                            <small v-if="errors.message" class="err"><CircleAlert :size="13" /> {{ errors.message }}</small>
                        </label>

                        <input v-model="honeypot" class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" />

                        <p v-if="sendError" class="send-error" role="alert">
                            <CircleAlert :size="16" />
                            <span>{{ sendError }} You can also <a :href="mailtoHref">send it by email</a>.</span>
                        </p>

                        <button class="submit" type="submit" :disabled="status === 'sending'">
                            <span class="submit-text">
                                <template v-if="status === 'sending'">
                                    <LoaderCircle class="spin" :size="19" />
                                    Sending your message…
                                </template>
                                <template v-else>
                                    Send Message
                                    <span class="submit-icon"><Send :size="17" /></span>
                                </template>
                            </span>
                        </button>
                    </form>

                    <div v-else key="sent" class="sent">
                        <span class="sent-icon"><MailCheck :size="34" /></span>
                        <h3>Message sent. Thank you!</h3>
                        <p>
                            I have received your project details and will reply to
                            <strong>{{ form.email }}</strong> within 24 hours.
                        </p>
                        <div class="sent-actions">
                            <button type="button" class="ghost" @click="reset"><RotateCcw :size="16" /> Send another</button>
                            <a class="ghost" href="#projects">See projects <ArrowUpRight :size="16" /></a>
                        </div>
                    </div>
                </Transition>
            </div>
        </div>
    </section>
</template>

<style scoped>
.contact {
    width: min(1160px, calc(100% - 40px));
    margin: 0 auto;
    padding: 60px 0 100px;
}

.shell {
    display: grid;
    grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.1fr);
    overflow: hidden;
    border: 1px solid var(--line);
    border-radius: 32px;
    background: var(--surface-solid);
    box-shadow: 0 50px 100px -50px rgba(9, 20, 16, 0.4);
}

/* ---------- Info panel ---------- */
.info {
    position: relative;
    display: flex;
    flex-direction: column;
    padding: 40px;
    overflow: hidden;
    background: linear-gradient(160deg, #0d2a20 0%, #071510 70%);
    color: #edf8f3;
    isolation: isolate;
}

.info-grid {
    position: absolute;
    z-index: -1;
    inset: 0;
    background-image:
        linear-gradient(rgba(237, 248, 243, 0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(237, 248, 243, 0.05) 1px, transparent 1px);
    background-size: 36px 36px;
    mask-image: radial-gradient(ellipse at 100% 0%, #000, transparent 70%);
    -webkit-mask-image: radial-gradient(ellipse at 100% 0%, #000, transparent 70%);
}

.info-glow {
    position: absolute;
    z-index: -1;
    right: -30%;
    bottom: -30%;
    width: 80%;
    height: 70%;
    border-radius: 50%;
    background: radial-gradient(closest-side, rgba(23, 168, 110, 0.4), transparent);
    filter: blur(20px);
    animation: breathe 7s ease-in-out infinite alternate;
}

.kicker {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    width: fit-content;
    padding: 7px 14px;
    border: 1px solid rgba(110, 225, 173, 0.3);
    border-radius: 999px;
    background: rgba(23, 168, 110, 0.14);
    color: #6ee1ad;
    font-size: 0.8rem;
    font-weight: 700;
}

.info h2 {
    margin: 18px 0 0;
    font-family: var(--font-display);
    font-size: clamp(1.8rem, 3vw, 2.5rem);
    font-weight: 800;
    line-height: 1.1;
    letter-spacing: -0.03em;
    text-wrap: balance;
}

.lead {
    margin: 14px 0 0;
    color: #a7b8b1;
    line-height: 1.7;
}

.status {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 26px;
    padding: 12px 14px;
    border: 1px solid rgba(110, 225, 173, 0.2);
    border-radius: 16px;
    background: rgba(23, 168, 110, 0.08);
}

.pulse {
    display: grid;
    width: 26px;
    height: 26px;
    place-items: center;
    border-radius: 50%;
    background: rgba(34, 197, 94, 0.15);
}

.pulse i {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: #22c55e;
    animation: ping 1.8s infinite;
}

.status strong,
.status small {
    display: block;
}

.status strong {
    font-size: 0.92rem;
}

.status small {
    color: #a7b8b1;
    font-size: 0.78rem;
    font-weight: 600;
}

.methods {
    display: grid;
    gap: 10px;
    margin-top: 16px;
}

.method {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px;
    border: 1px solid rgba(237, 248, 243, 0.08);
    border-radius: 16px;
    background: rgba(237, 248, 243, 0.03);
    transition:
        border-color 0.3s,
        background 0.3s,
        transform 0.35s var(--ease-spring);
}

.method:hover {
    border-color: rgba(110, 225, 173, 0.35);
    background: rgba(23, 168, 110, 0.08);
    transform: translateX(4px);
}

.m-icon {
    display: grid;
    flex: 0 0 auto;
    width: 42px;
    height: 42px;
    place-items: center;
    border-radius: 13px;
    background: linear-gradient(145deg, var(--accent), var(--accent-strong));
    color: #fff;
}

.m-text {
    min-width: 0;
}

.m-text small,
.m-text strong {
    display: block;
}

.m-text small {
    color: #a7b8b1;
    font-size: 0.74rem;
    font-weight: 600;
}

.m-text strong {
    overflow: hidden;
    font-size: 0.95rem;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.m-copy {
    position: relative;
    display: grid;
    flex: 0 0 auto;
    width: 36px;
    height: 36px;
    margin-left: auto;
    place-items: center;
    border: 1px solid rgba(237, 248, 243, 0.12);
    border-radius: 11px;
    background: transparent;
    color: #a7b8b1;
    cursor: pointer;
    transition:
        color 0.25s,
        border-color 0.25s,
        background 0.25s;
}

.m-copy:hover {
    border-color: rgba(110, 225, 173, 0.4);
    color: #6ee1ad;
}

.m-copy.done {
    border-color: transparent;
    background: var(--accent);
    color: #fff;
}

.tip {
    position: absolute;
    bottom: calc(100% + 8px);
    left: 50%;
    padding: 4px 8px;
    border-radius: 7px;
    background: #fff;
    color: #071510;
    font-size: 0.7rem;
    font-weight: 700;
    white-space: nowrap;
    opacity: 0;
    transform: translate(-50%, 4px);
    transition:
        opacity 0.2s,
        transform 0.25s var(--ease-out);
    pointer-events: none;
}

.m-copy:hover .tip,
.m-copy.done .tip {
    opacity: 1;
    transform: translate(-50%, 0);
}

.info-socials {
    display: flex;
    gap: 8px;
    margin-top: auto;
    padding-top: 28px;
}

.info-socials a {
    display: grid;
    width: 42px;
    height: 42px;
    place-items: center;
    border: 1px solid rgba(237, 248, 243, 0.12);
    border-radius: 13px;
    color: #a7b8b1;
    transition:
        background 0.25s,
        color 0.25s,
        transform 0.35s var(--ease-spring);
}

.info-socials a:hover {
    border-color: transparent;
    background: var(--accent);
    color: #fff;
    transform: translateY(-3px);
}

/* ---------- Form ---------- */
.form-wrap {
    display: grid;
    padding: 40px;
}

.form {
    display: grid;
    gap: 22px;
    align-content: start;
}

.form.shake {
    animation: shake 0.45s;
}

.row {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
}

.field {
    position: relative;
    display: block;
}

.field input,
.field textarea {
    width: 100%;
    padding: 24px 16px 10px 46px;
    border: 1px solid var(--line-strong);
    border-radius: 16px;
    outline: none;
    background: var(--surface-2);
    color: var(--text);
    font: inherit;
    font-size: 0.95rem;
    transition:
        border-color 0.25s,
        box-shadow 0.25s,
        background 0.25s;
}

.field textarea {
    min-height: 150px;
    padding-bottom: 28px;
    resize: vertical;
}

.field input:focus,
.field textarea:focus {
    border-color: var(--accent);
    background: var(--surface-solid);
    box-shadow: 0 0 0 4px var(--accent-soft);
}

.f-icon {
    position: absolute;
    top: 19px;
    left: 16px;
    color: var(--muted);
    transition: color 0.25s;
    pointer-events: none;
}

.field:focus-within .f-icon {
    color: var(--accent);
}

/* Floating label */
.f-label {
    position: absolute;
    top: 18px;
    left: 46px;
    right: 16px;
    overflow: hidden;
    color: var(--muted);
    font-size: 0.95rem;
    text-overflow: ellipsis;
    white-space: nowrap;
    transform-origin: left top;
    transition:
        transform 0.25s var(--ease-out),
        color 0.25s;
    pointer-events: none;
}

.field input:focus ~ .f-label,
.field input:not(:placeholder-shown) ~ .f-label,
.field textarea:focus ~ .f-label,
.field textarea:not(:placeholder-shown) ~ .f-label {
    color: var(--accent-text);
    font-weight: 650;
    transform: translateY(-11px) scale(0.78);
}

.field.invalid input,
.field.invalid textarea {
    border-color: #ef4444;
    box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.12);
}

.field.invalid .f-icon,
.field.invalid .f-label {
    color: #ef4444;
}

.err {
    display: flex;
    align-items: center;
    gap: 5px;
    margin-top: 7px;
    color: #ef4444;
    font-size: 0.8rem;
    font-weight: 600;
}

.counter {
    position: absolute;
    right: 14px;
    bottom: 12px;
    color: var(--muted);
    font-size: 0.75rem;
    font-weight: 650;
}

.field.invalid .counter {
    bottom: 36px;
}

.counter.low {
    color: #f59e0b;
}

.group {
    margin: 0;
    padding: 0;
    border: 0;
}

legend {
    margin-bottom: 10px;
    font-size: 0.9rem;
    font-weight: 700;
}

legend span {
    color: var(--muted);
    font-weight: 500;
}

.chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.chip {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 14px;
    border: 1px solid var(--line-strong);
    border-radius: 12px;
    background: var(--surface-solid);
    color: var(--muted);
    font-size: 0.86rem;
    font-weight: 650;
    cursor: pointer;
    transition:
        border-color 0.25s,
        background 0.25s,
        color 0.25s,
        transform 0.3s var(--ease-spring);
}

.chip input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.chip:hover {
    border-color: var(--accent-line);
    color: var(--text);
    transform: translateY(-2px);
}

.chip.on {
    border-color: var(--accent);
    background: var(--accent-soft);
    color: var(--accent-text);
    box-shadow: 0 8px 18px -12px var(--accent-glow);
}

.chip:has(input:focus-visible) {
    outline: 2px solid var(--accent);
    outline-offset: 2px;
}

.chip-sm {
    padding: 8px 14px;
}

.submit {
    position: relative;
    min-height: 58px;
    overflow: hidden;
    border: 0;
    border-radius: 16px;
    background: linear-gradient(135deg, var(--accent), var(--accent-strong));
    color: #fff;
    font: inherit;
    font-weight: 750;
    cursor: pointer;
    box-shadow: 0 18px 36px -16px var(--accent-glow);
    transition:
        transform 0.35s var(--ease-spring),
        box-shadow 0.35s,
        opacity 0.25s;
}

.submit::before {
    position: absolute;
    inset: 0;
    background: linear-gradient(110deg, transparent 30%, rgba(255, 255, 255, 0.35) 50%, transparent 70%);
    transform: translateX(-120%);
    content: '';
    transition: transform 0.8s var(--ease-out);
}

.submit:hover:not(:disabled) {
    transform: translateY(-3px);
    box-shadow: 0 24px 44px -18px var(--accent-glow);
}

.submit:hover::before {
    transform: translateX(120%);
}

.submit:disabled {
    cursor: progress;
    opacity: 0.85;
}

.submit-text {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

.submit-icon {
    display: grid;
    width: 34px;
    height: 34px;
    place-items: center;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.2);
    transition: transform 0.4s var(--ease-spring);
}

.submit:hover .submit-icon {
    transform: translate(3px, -3px) rotate(-12deg);
}

.spin {
    animation: spin 0.9s linear infinite;
}

.hp {
    position: absolute;
    left: -9999px;
    width: 1px;
    height: 1px;
    opacity: 0;
}

.send-error {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    margin: 0;
    padding: 12px 14px;
    border: 1px solid rgba(239, 68, 68, 0.3);
    border-radius: 14px;
    background: rgba(239, 68, 68, 0.08);
    color: #ef4444;
    font-size: 0.88rem;
    font-weight: 600;
}

.send-error svg {
    flex: 0 0 auto;
    margin-top: 2px;
}

.send-error a {
    text-decoration: underline;
}

/* Success */
.sent {
    display: grid;
    align-content: center;
    justify-items: center;
    padding: 30px 10px;
    text-align: center;
}

.sent-icon {
    display: grid;
    width: 84px;
    height: 84px;
    place-items: center;
    border-radius: 26px;
    background: linear-gradient(145deg, var(--accent), var(--accent-strong));
    color: #fff;
    box-shadow:
        0 0 0 10px var(--accent-soft),
        0 24px 40px -16px var(--accent-glow);
    animation: pop 0.7s var(--ease-spring) both;
}

.sent h3 {
    margin: 28px 0 0;
    font-family: var(--font-display);
    font-size: 1.6rem;
    font-weight: 800;
}

.sent p {
    max-width: 40ch;
    margin: 10px 0 0;
    color: var(--muted);
    line-height: 1.7;
}

.sent p a {
    color: var(--accent-text);
    font-weight: 700;
}

.sent-actions {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
    margin-top: 24px;
}

.ghost {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 18px;
    border: 1px solid var(--line-strong);
    border-radius: 14px;
    background: none;
    color: var(--text);
    font: inherit;
    font-size: 0.9rem;
    font-weight: 700;
    cursor: pointer;
    transition:
        border-color 0.25s,
        color 0.25s;
}

.ghost:hover {
    border-color: var(--accent-line);
    color: var(--accent);
}

.swap-enter-active,
.swap-leave-active {
    transition:
        opacity 0.3s,
        transform 0.4s var(--ease-out);
}

.swap-enter-from {
    opacity: 0;
    transform: scale(0.96);
}

.swap-leave-to {
    opacity: 0;
    transform: scale(1.02);
}

/* ---------- Keyframes ---------- */
@keyframes ping {
    0% {
        box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.6);
    }
    80%,
    100% {
        box-shadow: 0 0 0 10px transparent;
    }
}

@keyframes breathe {
    to {
        transform: scale(1.2) translate(-10%, -10%);
    }
}

@keyframes shake {
    20%,
    60% {
        transform: translateX(-7px);
    }
    40%,
    80% {
        transform: translateX(7px);
    }
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

@keyframes pop {
    from {
        opacity: 0;
        transform: scale(0.4) rotate(-20deg);
    }
}

/* ---------- Responsive ---------- */
@media (max-width: 980px) {
    .shell {
        grid-template-columns: minmax(0, 1fr);
    }
}

@media (max-width: 640px) {
    .contact {
        width: calc(100% - 32px);
        padding: 50px 0 70px;
    }

    .shell {
        border-radius: 26px;
    }

    .info,
    .form-wrap {
        padding: 24px 20px;
    }

    .row {
        grid-template-columns: minmax(0, 1fr);
    }
}

@media (prefers-reduced-motion: reduce) {
    .info-glow,
    .pulse i {
        animation: none;
    }
}
</style>
