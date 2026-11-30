<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { ExternalLink, House, Inbox, LayoutDashboard, LogOut, Menu, Moon, Sun, UserRound, X } from '@lucide/vue';
import { icon } from '../../icons';
import { schemas, sectionOrder } from '../schemas';
import { auth, logout } from '../auth';
import { counters, refreshUnread } from '../stats';
import { toast } from '../toast';
import { useTheme } from '../../composables/useTheme';

const route = useRoute();
const router = useRouter();
const { isDark, toggle } = useTheme();

const drawer = ref(false);
const menu = ref(false);

watch(() => route.fullPath, () => {
    drawer.value = false;
    menu.value = false;
});

const pageTitle = computed(() =>
    route.name === 'section' ? schemas[route.params.key]?.title : route.meta.title,
);
const pageIcon = computed(() => (route.name === 'section' ? icon(schemas[route.params.key]?.icon) : null));

const initials = computed(() =>
    (auth.user?.name ?? 'A')
        .split(' ')
        .map((w) => w[0])
        .join('')
        .slice(0, 2)
        .toUpperCase(),
);

const signOut = async () => {
    await logout();
    toast('Signed out', 'info');
    router.push({ name: 'login' });
};

let poll;
onMounted(() => {
    refreshUnread();
    poll = setInterval(refreshUnread, 60_000);
});
onBeforeUnmount(() => clearInterval(poll));
</script>

<template>
    <div class="shell" :class="{ 'drawer-open': drawer }">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="brand">
                <span class="mark">KH</span>
                <span>
                    <strong>Portfolio</strong>
                    <small>Admin panel</small>
                </span>
                <button type="button" class="btn btn-ghost btn-icon close" aria-label="Close menu" @click="drawer = false"><X :size="18" /></button>
            </div>

            <nav class="nav">
                <span class="nav-label">Overview</span>
                <RouterLink :to="{ name: 'dashboard' }" class="link" exact-active-class="active">
                    <LayoutDashboard :size="18" /> Dashboard
                </RouterLink>
                <RouterLink :to="{ name: 'inquiries' }" class="link" active-class="active">
                    <Inbox :size="18" /> Inquiries
                    <span v-if="counters.unread" class="count">{{ counters.unread }}</span>
                </RouterLink>

                <span class="nav-label">Website content</span>
                <RouterLink
                    v-for="key in sectionOrder"
                    :key="key"
                    :to="{ name: 'section', params: { key } }"
                    class="link"
                    active-class="active"
                >
                    <component :is="icon(schemas[key].icon)" :size="18" />
                    {{ schemas[key].title }}
                </RouterLink>

                <span class="nav-label">Settings</span>
                <RouterLink :to="{ name: 'account' }" class="link" active-class="active">
                    <UserRound :size="18" /> Account
                </RouterLink>
            </nav>

            <a href="/" target="_blank" rel="noopener" class="view-site">
                <House :size="17" />
                <span>View live site</span>
                <ExternalLink :size="15" />
            </a>
        </aside>
        <div class="scrim" @click="drawer = false"></div>

        <!-- Main -->
        <div class="main">
            <header class="topbar">
                <button type="button" class="btn btn-icon burger" aria-label="Open menu" @click="drawer = true"><Menu :size="19" /></button>
                <h1>
                    <span v-if="pageIcon" class="title-icon"><component :is="pageIcon" :size="18" /></span>
                    {{ pageTitle }}
                </h1>

                <div class="top-actions">
                    <button type="button" class="btn btn-icon" :aria-label="isDark ? 'Light mode' : 'Dark mode'" @click="toggle">
                        <Sun v-if="isDark" :size="18" />
                        <Moon v-else :size="18" />
                    </button>

                    <div class="user" @mouseleave="menu = false">
                        <button type="button" class="user-btn" :aria-expanded="menu" @click="menu = !menu">
                            <span class="avatar">{{ initials }}</span>
                            <span class="user-text">
                                <strong>{{ auth.user?.name }}</strong>
                                <small>{{ auth.user?.email }}</small>
                            </span>
                        </button>
                        <Transition name="drop">
                            <div v-if="menu" class="user-menu card">
                                <RouterLink :to="{ name: 'account' }"><UserRound :size="16" /> Account settings</RouterLink>
                                <a href="/" target="_blank" rel="noopener"><ExternalLink :size="16" /> View site</a>
                                <button type="button" class="danger" @click="signOut"><LogOut :size="16" /> Sign out</button>
                            </div>
                        </Transition>
                    </div>
                </div>
            </header>

            <main class="content">
                <RouterView v-slot="{ Component, route: r }">
                    <Transition name="page" mode="out-in">
                        <component :is="Component" :key="r.fullPath" />
                    </Transition>
                </RouterView>
            </main>
        </div>
    </div>
</template>

<style scoped>
.shell {
    min-height: 100vh;
}

/* ---------- Sidebar ---------- */
.sidebar {
    position: fixed;
    z-index: 50;
    top: 0;
    bottom: 0;
    left: 0;
    display: flex;
    flex-direction: column;
    width: var(--sidebar);
    padding: 18px 14px;
    border-right: 1px solid var(--line);
    background: var(--surface-solid);
}

.brand {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 4px 8px 18px;
}

.mark {
    display: grid;
    width: 40px;
    height: 40px;
    place-items: center;
    border-radius: 12px;
    background: linear-gradient(145deg, var(--accent-strong), var(--accent));
    color: #fff;
    font-family: var(--font-display);
    font-weight: 800;
    box-shadow: 0 8px 18px -8px var(--accent-glow);
}

.brand strong,
.brand small {
    display: block;
}

.brand strong {
    font-family: var(--font-display);
}

.brand small {
    color: var(--muted);
    font-size: 0.75rem;
    font-weight: 600;
}

.close {
    display: none;
    margin-left: auto;
}

.nav {
    display: grid;
    flex: 1;
    align-content: start;
    gap: 2px;
    overflow-y: auto;
    padding-right: 2px;
}

.nav-label {
    margin: 16px 10px 6px;
    color: var(--muted);
    font-size: 0.7rem;
    font-weight: 750;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.nav-label:first-child {
    margin-top: 0;
}

.link {
    position: relative;
    display: flex;
    align-items: center;
    gap: 11px;
    min-height: 40px;
    padding: 0 12px;
    border-radius: 11px;
    color: var(--muted);
    font-size: 0.9rem;
    font-weight: 600;
    transition:
        background 0.2s,
        color 0.2s;
}

.link:hover {
    background: var(--surface-2);
    color: var(--text);
}

.link.active {
    background: var(--accent-soft);
    color: var(--accent-text);
}

.link.active::before {
    position: absolute;
    top: 9px;
    bottom: 9px;
    left: -14px;
    width: 4px;
    border-radius: 0 4px 4px 0;
    background: var(--accent);
    content: '';
}

.count {
    margin-left: auto;
    min-width: 22px;
    padding: 2px 7px;
    border-radius: 999px;
    background: var(--accent);
    color: #fff;
    font-size: 0.72rem;
    font-weight: 800;
    text-align: center;
    animation: pulse 2s infinite;
}

.view-site {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 12px;
    padding: 12px 14px;
    border-radius: 14px;
    background: linear-gradient(140deg, #0d2a20, #071510);
    color: #edf8f3;
    font-size: 0.88rem;
    font-weight: 700;
    transition: transform 0.25s var(--ease-spring);
}

.view-site span {
    flex: 1;
}

.view-site svg {
    color: #6ee1ad;
}

.view-site:hover {
    transform: translateY(-2px);
}

.scrim {
    display: none;
}

/* ---------- Main ---------- */
.main {
    min-width: 0;
    margin-left: var(--sidebar);
}

.topbar {
    position: sticky;
    z-index: 40;
    top: 0;
    display: flex;
    align-items: center;
    gap: 12px;
    min-height: 68px;
    padding: 0 28px;
    border-bottom: 1px solid var(--line);
    background: color-mix(in srgb, var(--bg) 82%, transparent);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
}

.burger {
    display: none;
}

.topbar h1 {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
    overflow: hidden;
    font-family: var(--font-display);
    font-size: 1.15rem;
    font-weight: 750;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.title-icon {
    display: grid;
    flex: 0 0 auto;
    width: 32px;
    height: 32px;
    place-items: center;
    border-radius: 10px;
    background: var(--accent-soft);
    color: var(--accent);
}

.top-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-left: auto;
}

.user {
    position: relative;
}

.user-btn {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 4px 12px 4px 4px;
    border: 1px solid var(--line);
    border-radius: 14px;
    background: var(--surface-solid);
    color: var(--text);
    text-align: left;
    cursor: pointer;
}

.avatar {
    display: grid;
    width: 32px;
    height: 32px;
    place-items: center;
    border-radius: 10px;
    background: linear-gradient(145deg, var(--accent), var(--accent-2));
    color: #fff;
    font-size: 0.75rem;
    font-weight: 800;
}

.user-text strong,
.user-text small {
    display: block;
    max-width: 160px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.user-text strong {
    font-size: 0.85rem;
}

.user-text small {
    color: var(--muted);
    font-size: 0.72rem;
}

.user-menu {
    position: absolute;
    top: 100%;
    right: 0;
    display: grid;
    width: 220px;
    margin-top: 6px;
    padding: 6px;
    box-shadow: 0 24px 50px -20px rgba(9, 20, 16, 0.45);
}

.user-menu::before {
    position: absolute;
    top: -8px;
    right: 0;
    left: 0;
    height: 8px;
    content: '';
}

.user-menu a,
.user-menu button {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    border: 0;
    border-radius: 10px;
    background: none;
    color: var(--text);
    font-size: 0.88rem;
    font-weight: 600;
    text-align: left;
    cursor: pointer;
}

.user-menu a:hover,
.user-menu button:hover {
    background: var(--surface-2);
}

.user-menu .danger:hover {
    background: rgba(239, 68, 68, 0.1);
    color: var(--danger);
}

.content {
    width: min(1100px, 100%);
    margin: 0 auto;
    padding: 28px;
}

.drop-enter-active,
.drop-leave-active {
    transition:
        opacity 0.15s,
        transform 0.2s var(--ease-out);
}

.drop-enter-from,
.drop-leave-to {
    opacity: 0;
    transform: translateY(-6px);
}

@keyframes pulse {
    0% {
        box-shadow: 0 0 0 0 var(--accent-glow);
    }
    70%,
    100% {
        box-shadow: 0 0 0 7px transparent;
    }
}

/* ---------- Responsive ---------- */
@media (max-width: 960px) {
    .sidebar {
        box-shadow: 30px 0 60px -30px rgba(0, 0, 0, 0.4);
        transform: translateX(-105%);
        transition: transform 0.35s var(--ease-out);
    }

    .drawer-open .sidebar {
        transform: none;
    }

    .scrim {
        position: fixed;
        z-index: 45;
        inset: 0;
        display: block;
        background: rgba(4, 12, 9, 0.5);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s;
    }

    .drawer-open .scrim {
        opacity: 1;
        pointer-events: auto;
    }

    .close,
    .burger {
        display: grid;
    }

    .main {
        margin-left: 0;
    }

    .topbar {
        padding: 0 16px;
    }

    .content {
        padding: 20px 16px;
    }

    .user-text {
        display: none;
    }

    .user-btn {
        padding: 4px;
    }
}
</style>
