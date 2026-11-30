<script setup>
import { computed, onMounted, ref } from 'vue';
import { ArrowRight, ExternalLink, FolderKanban, Inbox, Mail, MailOpen, Star } from '@lucide/vue';
import { api } from '../api';
import { auth } from '../auth';
import { icon } from '../../icons';
import { schemas, sectionOrder } from '../schemas';
import { timeAgo } from '../format';

const data = ref(null);
const error = ref('');

onMounted(async () => {
    try {
        data.value = await api.get('dashboard');
    } catch (e) {
        error.value = e.message;
    }
});

const greeting = computed(() => {
    const h = new Date().getHours();
    return h < 12 ? 'Good morning' : h < 18 ? 'Good afternoon' : 'Good evening';
});

const firstName = computed(() => auth.user?.name?.split(' ')[0] ?? '');

const cards = computed(() => {
    const s = data.value?.stats ?? {};
    return [
        { label: 'New inquiries', value: s.unread, icon: Mail, to: { name: 'inquiries' }, accent: true },
        { label: 'Total inquiries', value: s.inquiries, icon: Inbox, to: { name: 'inquiries' } },
        { label: 'Projects on site', value: s.projects, icon: FolderKanban, to: { name: 'section', params: { key: 'projects' } } },
        { label: 'Testimonials', value: s.testimonials, icon: Star, to: { name: 'section', params: { key: 'testimonials' } } },
    ];
});
</script>

<template>
    <div class="dash">
        <section class="hello">
            <div>
                <h2>{{ greeting }}, {{ firstName }} 👋</h2>
                <p>Here is what is happening with your portfolio today.</p>
            </div>
            <a href="/" target="_blank" rel="noopener" class="btn btn-primary"><ExternalLink :size="16" /> View live site</a>
        </section>

        <p v-if="error" class="error-text">{{ error }}</p>

        <!-- Stats -->
        <section class="stats">
            <RouterLink v-for="(card, i) in cards" :key="card.label" :to="card.to" class="stat card" :class="{ accent: card.accent }" :style="{ '--i': i }">
                <span class="stat-icon"><component :is="card.icon" :size="20" /></span>
                <strong v-if="data">{{ card.value }}</strong>
                <span v-else class="skeleton num"></span>
                <span class="stat-label">{{ card.label }}</span>
            </RouterLink>
        </section>

        <div class="cols">
            <!-- Recent inquiries -->
            <section class="card panel">
                <header>
                    <h3>Recent inquiries</h3>
                    <RouterLink :to="{ name: 'inquiries' }" class="more">View all <ArrowRight :size="15" /></RouterLink>
                </header>

                <div v-if="!data" class="list">
                    <span v-for="n in 3" :key="n" class="skeleton row-sk"></span>
                </div>
                <div v-else-if="!data.recent.length" class="empty">
                    <MailOpen :size="28" />
                    <p>No messages yet. New contact-form messages will show up here.</p>
                </div>
                <div v-else class="list">
                    <RouterLink v-for="item in data.recent" :key="item.id" :to="{ name: 'inquiries', query: { id: item.id } }" class="msg">
                        <span class="msg-avatar">{{ item.name.charAt(0).toUpperCase() }}</span>
                        <span class="msg-body">
                            <strong>{{ item.name }} <i v-if="!item.read_at" class="dot" title="Unread"></i></strong>
                            <small>{{ item.message }}</small>
                        </span>
                        <span class="msg-meta">
                            <span class="badge badge-muted">{{ item.project_type }}</span>
                            <small>{{ timeAgo(item.created_at) }}</small>
                        </span>
                    </RouterLink>
                </div>
            </section>

            <!-- Sections -->
            <section class="card panel">
                <header>
                    <h3>Website content</h3>
                </header>
                <div class="sections">
                    <RouterLink v-for="key in sectionOrder" :key="key" :to="{ name: 'section', params: { key } }" class="sec">
                        <span class="sec-icon"><component :is="icon(schemas[key].icon)" :size="17" /></span>
                        <span class="sec-text">
                            <strong>{{ schemas[key].title }}</strong>
                            <small>{{ data?.sections?.[key] ? `Edited ${timeAgo(data.sections[key])}` : 'Default content' }}</small>
                        </span>
                        <ArrowRight class="sec-arrow" :size="15" />
                    </RouterLink>
                </div>
            </section>
        </div>
    </div>
</template>

<style scoped>
.dash {
    display: grid;
    gap: 22px;
}

.hello {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 26px 28px;
    border-radius: 22px;
    background:
        radial-gradient(70% 120% at 100% 0%, rgba(23, 168, 110, 0.4), transparent 60%),
        linear-gradient(150deg, #0d2a20, #071510);
    color: #edf8f3;
}

.hello h2 {
    font-family: var(--font-display);
    font-size: 1.5rem;
    font-weight: 800;
}

.hello p {
    margin-top: 6px;
    color: #a7b8b1;
}

.stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
}

.stat {
    display: grid;
    gap: 4px;
    padding: 18px;
    animation: rise 0.5s var(--ease-out) both;
    animation-delay: calc(var(--i) * 70ms);
    transition:
        transform 0.3s var(--ease-spring),
        border-color 0.2s;
}

.stat:hover {
    border-color: var(--accent-line);
    transform: translateY(-3px);
}

.stat-icon {
    display: grid;
    width: 40px;
    height: 40px;
    margin-bottom: 10px;
    place-items: center;
    border-radius: 12px;
    background: var(--surface-2);
    color: var(--accent);
}

.stat.accent .stat-icon {
    background: linear-gradient(145deg, var(--accent), var(--accent-strong));
    color: #fff;
}

.stat strong {
    font-family: var(--font-display);
    font-size: 1.8rem;
    font-weight: 800;
    line-height: 1.1;
}

.num {
    width: 50px;
    height: 32px;
}

.stat-label {
    color: var(--muted);
    font-size: 0.84rem;
    font-weight: 600;
}

.cols {
    display: grid;
    grid-template-columns: minmax(0, 1.3fr) minmax(0, 1fr);
    gap: 14px;
    align-items: start;
}

.panel {
    padding: 20px;
}

.panel header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
}

.panel h3 {
    font-family: var(--font-display);
    font-size: 1.02rem;
}

.more {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: var(--accent-text);
    font-size: 0.85rem;
    font-weight: 700;
}

.list {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 6px;
}

.row-sk {
    height: 58px;
}

.msg {
    min-width: 0;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px;
    border-radius: 14px;
    transition: background 0.2s;
}

.msg:hover {
    background: var(--surface-2);
}

.msg-avatar {
    display: grid;
    flex: 0 0 auto;
    width: 38px;
    height: 38px;
    place-items: center;
    border-radius: 12px;
    background: var(--accent-soft);
    color: var(--accent-text);
    font-weight: 800;
}

.msg-body {
    flex: 1;
    min-width: 0;
}

.msg-body strong {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.9rem;
}

.msg-body small {
    display: block;
    overflow: hidden;
    color: var(--muted);
    font-size: 0.8rem;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--accent);
}

.msg-meta {
    flex: 0 0 auto;
    display: grid;
    justify-items: end;
    gap: 4px;
}

.msg-meta small {
    color: var(--muted);
    font-size: 0.74rem;
}

.empty {
    display: grid;
    justify-items: center;
    gap: 8px;
    padding: 30px 10px;
    color: var(--muted);
    text-align: center;
}

.empty svg {
    color: var(--accent);
}

.sections {
    display: grid;
    gap: 4px;
}

.sec {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 9px 10px;
    border-radius: 12px;
    transition: background 0.2s;
}

.sec:hover {
    background: var(--surface-2);
}

.sec-icon {
    display: grid;
    width: 34px;
    height: 34px;
    place-items: center;
    border-radius: 10px;
    background: var(--accent-soft);
    color: var(--accent);
}

.sec-text {
    flex: 1;
}

.sec-text strong,
.sec-text small {
    display: block;
}

.sec-text strong {
    font-size: 0.88rem;
}

.sec-text small {
    color: var(--muted);
    font-size: 0.75rem;
}

.sec-arrow {
    color: var(--muted);
    transition: transform 0.25s var(--ease-spring);
}

.sec:hover .sec-arrow {
    color: var(--accent);
    transform: translateX(3px);
}

@keyframes rise {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
}

@media (max-width: 1100px) {
    .stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .cols {
        grid-template-columns: minmax(0, 1fr);
    }
}

@media (max-width: 520px) {
    .msg-meta .badge {
        display: none;
    }
}
</style>
