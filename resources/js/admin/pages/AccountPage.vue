<script setup>
import { reactive, ref } from 'vue';
import { Bell, Info, KeyRound, LoaderCircle, Save, Send, UserRound } from '@lucide/vue';
import { api } from '../api';
import { auth } from '../auth';
import { toast } from '../toast';

const profile = reactive({ name: auth.user?.name ?? '', email: auth.user?.email ?? '' });
const profileErrors = ref({});
const savingProfile = ref(false);

const notify = ref(auth.user?.notify_inquiries ?? true);
const savingNotify = ref(false);
const testing = ref(false);
const logNotice = ref(false);

const saveNotify = async () => {
    savingNotify.value = true;
    try {
        const { user } = await api.put('account/notifications', { notify_inquiries: notify.value });
        auth.user = user;
        toast(notify.value ? 'Email notifications turned on' : 'Email notifications turned off', 'info');
    } catch (e) {
        notify.value = !notify.value;
        toast(e.message, 'error');
    } finally {
        savingNotify.value = false;
    }
};

const sendTest = async () => {
    testing.value = true;
    try {
        const { mailer } = await api.post('account/test-email');
        logNotice.value = mailer === 'log';
        toast(mailer === 'log' ? 'Test email written to the log (mail not configured yet)' : `Test email sent to ${auth.user.email}`, mailer === 'log' ? 'info' : 'success', 6000);
    } catch (e) {
        toast(e.message, 'error', 8000);
    } finally {
        testing.value = false;
    }
};

const pw = reactive({ current_password: '', password: '', password_confirmation: '' });
const pwErrors = ref({});
const savingPw = ref(false);

const saveProfile = async () => {
    profileErrors.value = {};
    savingProfile.value = true;
    try {
        const { user } = await api.put('account/profile', profile);
        auth.user = user;
        toast('Profile updated');
    } catch (e) {
        profileErrors.value = e.errors;
        if (!Object.keys(e.errors).length) toast(e.message, 'error');
    } finally {
        savingProfile.value = false;
    }
};

const savePassword = async () => {
    pwErrors.value = {};
    savingPw.value = true;
    try {
        await api.put('account/password', pw);
        Object.assign(pw, { current_password: '', password: '', password_confirmation: '' });
        toast('Password changed');
    } catch (e) {
        pwErrors.value = e.errors;
        if (!Object.keys(e.errors).length) toast(e.message, 'error');
    } finally {
        savingPw.value = false;
    }
};
</script>

<template>
    <div class="account">
        <form class="card block" @submit.prevent="saveProfile">
            <header>
                <span class="b-icon"><UserRound :size="20" /></span>
                <div>
                    <h3>Profile</h3>
                    <p>The name and email you sign in with.</p>
                </div>
            </header>
            <div class="grid">
                <div>
                    <label class="label" for="name">Name</label>
                    <input id="name" v-model="profile.name" class="input" :class="{ invalid: profileErrors.name }" type="text" autocomplete="name" />
                    <p v-if="profileErrors.name" class="error-text">{{ profileErrors.name[0] }}</p>
                </div>
                <div>
                    <label class="label" for="email">Email</label>
                    <input id="email" v-model="profile.email" class="input" :class="{ invalid: profileErrors.email }" type="email" autocomplete="email" />
                    <p v-if="profileErrors.email" class="error-text">{{ profileErrors.email[0] }}</p>
                </div>
            </div>
            <footer>
                <button class="btn btn-primary" type="submit" :disabled="savingProfile">
                    <LoaderCircle v-if="savingProfile" class="spin" :size="16" />
                    <Save v-else :size="16" />
                    Save profile
                </button>
            </footer>
        </form>

        <section class="card block">
            <header>
                <span class="b-icon"><Bell :size="20" /></span>
                <div>
                    <h3>Notifications</h3>
                    <p>Get an email whenever someone sends a message through your contact form.</p>
                </div>
            </header>

            <label class="switch-row">
                <span>
                    <strong>Email me about new inquiries</strong>
                    <small>Sent to {{ auth.user?.email }} · hit “Reply” in your email app to answer the client directly.</small>
                </span>
                <span class="switch">
                    <input v-model="notify" type="checkbox" :disabled="savingNotify" @change="saveNotify" />
                    <span class="track"><i></i></span>
                </span>
            </label>

            <div v-if="logNotice" class="notice">
                <Info :size="17" />
                <span>
                    Mail is not configured yet (<code>MAIL_MAILER=log</code>), so emails are written to
                    <code>storage/logs/laravel.log</code> instead of being delivered. Add your SMTP details to <code>.env</code> to receive them.
                </span>
            </div>

            <footer>
                <button class="btn" type="button" :disabled="testing" @click="sendTest">
                    <LoaderCircle v-if="testing" class="spin" :size="16" />
                    <Send v-else :size="16" />
                    Send test email
                </button>
            </footer>
        </section>

        <form class="card block" @submit.prevent="savePassword">
            <header>
                <span class="b-icon"><KeyRound :size="20" /></span>
                <div>
                    <h3>Change password</h3>
                    <p>Use at least 8 characters. A long passphrase is best.</p>
                </div>
            </header>
            <div class="grid">
                <div class="full">
                    <label class="label" for="current">Current password</label>
                    <input id="current" v-model="pw.current_password" class="input" :class="{ invalid: pwErrors.current_password }" type="password" autocomplete="current-password" />
                    <p v-if="pwErrors.current_password" class="error-text">{{ pwErrors.current_password[0] }}</p>
                </div>
                <div>
                    <label class="label" for="new">New password</label>
                    <input id="new" v-model="pw.password" class="input" :class="{ invalid: pwErrors.password }" type="password" autocomplete="new-password" />
                    <p v-if="pwErrors.password" class="error-text">{{ pwErrors.password[0] }}</p>
                </div>
                <div>
                    <label class="label" for="confirm">Confirm new password</label>
                    <input id="confirm" v-model="pw.password_confirmation" class="input" type="password" autocomplete="new-password" />
                </div>
            </div>
            <footer>
                <button class="btn btn-primary" type="submit" :disabled="savingPw">
                    <LoaderCircle v-if="savingPw" class="spin" :size="16" />
                    <KeyRound v-else :size="16" />
                    Update password
                </button>
            </footer>
        </form>
    </div>
</template>

<style scoped>
.account {
    display: grid;
    gap: 18px;
    max-width: 760px;
}

.block {
    padding: 22px;
}

header {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 20px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--line);
}

.b-icon {
    display: grid;
    width: 44px;
    height: 44px;
    place-items: center;
    border-radius: 13px;
    background: var(--accent-soft);
    color: var(--accent);
}

h3 {
    font-family: var(--font-display);
    font-size: 1.05rem;
}

header p {
    margin-top: 2px;
    color: var(--muted);
    font-size: 0.86rem;
}

.grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}

.full {
    grid-column: 1 / -1;
}

footer {
    display: flex;
    justify-content: flex-end;
    margin-top: 20px;
}

.switch-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 16px;
    border: 1px solid var(--line);
    border-radius: 14px;
    background: var(--surface-2);
    cursor: pointer;
}

.switch-row strong,
.switch-row small {
    display: block;
}

.switch-row strong {
    font-size: 0.92rem;
}

.switch-row small {
    margin-top: 3px;
    color: var(--muted);
    font-size: 0.8rem;
    line-height: 1.5;
}

.switch {
    position: relative;
    flex: 0 0 auto;
}

.switch input {
    position: absolute;
    opacity: 0;
}

.track {
    position: relative;
    display: block;
    width: 46px;
    height: 26px;
    border-radius: 999px;
    background: var(--line-strong);
    transition: background 0.25s;
}

.track i {
    position: absolute;
    top: 3px;
    left: 3px;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #fff;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
    transition: transform 0.3s var(--ease-spring);
}

.switch input:checked + .track {
    background: var(--accent);
}

.switch input:checked + .track i {
    transform: translateX(20px);
}

.switch input:focus-visible + .track {
    outline: 2px solid var(--accent);
    outline-offset: 2px;
}

.notice {
    display: flex;
    gap: 10px;
    margin-top: 14px;
    padding: 12px 14px;
    border: 1px solid rgba(245, 158, 11, 0.35);
    border-radius: 12px;
    background: rgba(245, 158, 11, 0.08);
    font-size: 0.84rem;
    line-height: 1.6;
}

.notice svg {
    flex: 0 0 auto;
    margin-top: 2px;
    color: var(--warn);
}

.notice code {
    padding: 1px 5px;
    border-radius: 5px;
    background: var(--surface-2);
    font-size: 0.8em;
}

@media (max-width: 640px) {
    .grid {
        grid-template-columns: minmax(0, 1fr);
    }

    footer .btn {
        width: 100%;
    }
}
</style>
