<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { ArrowLeft, Calendar, Copy, Inbox, Mail, MailOpen, Reply, Search, Tag, Trash2, Wallet } from '@lucide/vue';
import { api } from '../api';
import { confirm } from '../confirm';
import { toast } from '../toast';
import { counters } from '../stats';
import { formatDate, timeAgo } from '../format';

const route = useRoute();
const router = useRouter();

const items = ref([]);
const loading = ref(true);
const filter = ref('all');
const search = ref('');
const selectedId = ref(route.query.id ? Number(route.query.id) : null);

const selected = computed(() => items.value.find((i) => i.id === selectedId.value) ?? null);

const load = async () => {
    loading.value = true;
    try {
        const params = new URLSearchParams({ filter: filter.value, search: search.value });
        const res = await api.get(`inquiries?${params}`);
        items.value = res.items;
        counters.unread = res.unread;
        if (selectedId.value) markRead(selected.value);
    } catch (e) {
        toast(e.message, 'error');
    } finally {
        loading.value = false;
    }
};

let timer;
watch(search, () => {
    clearTimeout(timer);
    timer = setTimeout(load, 300);
});
watch(filter, load);

const open = (item) => {
    selectedId.value = item.id;
    router.replace({ query: { id: item.id } });
    markRead(item);
};

const close = () => {
    selectedId.value = null;
    router.replace({ query: {} });
};

const setRead = async (item, read) => {
    const updated = await api.patch(`inquiries/${item.id}`, { read });
    item.read_at = updated.read_at;
    counters.unread = Math.max(0, counters.unread + (read ? -1 : 1));
};

const markRead = (item) => {
    if (item && !item.read_at) setRead(item, true).catch(() => {});
};

const markUnread = async () => {
    await setRead(selected.value, false);
    toast('Marked as unread', 'info');
    close();
};

const remove = async () => {
    const item = selected.value;
    const ok = await confirm({
        title: `Delete message from ${item.name}?`,
        message: 'This cannot be undone.',
        confirmLabel: 'Delete',
        danger: true,
    });
    if (!ok) return;
    await api.delete(`inquiries/${item.id}`);
    items.value = items.value.filter((i) => i.id !== item.id);
    if (!item.read_at) counters.unread = Math.max(0, counters.unread - 1);
    close();
    toast('Message deleted');
};

const copyEmail = async () => {
    try {
        await navigator.clipboard.writeText(selected.value.email);
        toast('Email copied');
    } catch {
        toast('Could not copy', 'error');
    }
};

const replyHref = computed(() =>
    selected.value
        ? `mailto:${selected.value.email}?subject=${encodeURIComponent(`Re: your ${selected.value.project_type ?? 'project'} inquiry`)}`
        : '#',
);

onMounted(load);
</script>

<template>
    <div class="inbox" :class="{ 'has-selection': selected }">
        <!-- List -->
        <section class="card list-pane">
            <div class="toolbar">
                <div class="tabs">
                    <button type="button" :class="{ on: filter === 'all' }" @click="filter = 'all'">All</button>
                    <button type="button" :class="{ on: filter === 'unread' }" @click="filter = 'unread'">
                        Unread <span v-if="counters.unread" class="badge">{{ counters.unread }}</span>
                    </button>
                </div>
                <div class="search">
                    <Search :size="15" />
                    <input v-model="search" type="search" placeholder="Search name, email, message…" />
                </div>
            </div>

            <div v-if="loading && !items.length" class="rows">
                <span v-for="n in 5" :key="n" class="skeleton sk"></span>
            </div>

            <div v-else-if="!items.length" class="empty">
                <Inbox :size="34" />
                <strong>{{ search || filter === 'unread' ? 'No matching messages' : 'Your inbox is empty' }}</strong>
                <p>Messages sent through the contact form on your website appear here.</p>
            </div>

            <TransitionGroup v-else name="row" tag="div" class="rows">
                <button
                    v-for="item in items"
                    :key="item.id"
                    type="button"
                    class="row"
                    :class="{ active: item.id === selectedId, unread: !item.read_at }"
                    @click="open(item)"
                >
                    <span class="avatar">{{ item.name.charAt(0).toUpperCase() }}</span>
                    <span class="row-body">
                        <span class="row-top">
                            <strong>{{ item.name }}</strong>
                            <small>{{ timeAgo(item.created_at) }}</small>
                        </span>
                        <span class="row-type">{{ item.project_type }}</span>
                        <span class="row-msg">{{ item.message }}</span>
                    </span>
                </button>
            </TransitionGroup>
        </section>

        <!-- Detail -->
        <section class="card detail-pane">
            <Transition name="page" mode="out-in">
                <div v-if="selected" :key="selected.id" class="detail">
                    <button type="button" class="btn btn-ghost btn-sm back" @click="close"><ArrowLeft :size="15" /> Back</button>

                    <header class="d-head">
                        <span class="avatar big">{{ selected.name.charAt(0).toUpperCase() }}</span>
                        <div class="d-who">
                            <h2>{{ selected.name }}</h2>
                            <button type="button" class="email" title="Copy email" @click="copyEmail">
                                {{ selected.email }} <Copy :size="13" />
                            </button>
                        </div>
                    </header>

                    <div class="chips">
                        <span v-if="selected.project_type" class="chip"><Tag :size="14" /> {{ selected.project_type }}</span>
                        <span v-if="selected.budget" class="chip"><Wallet :size="14" /> {{ selected.budget }}</span>
                        <span class="chip"><Calendar :size="14" /> {{ formatDate(selected.created_at) }}</span>
                    </div>

                    <div class="message">{{ selected.message }}</div>

                    <div class="actions">
                        <a :href="replyHref" class="btn btn-primary"><Reply :size="16" /> Reply by email</a>
                        <button type="button" class="btn" @click="markUnread"><Mail :size="16" /> Mark unread</button>
                        <button type="button" class="btn btn-danger" @click="remove"><Trash2 :size="16" /> Delete</button>
                    </div>
                </div>

                <div v-else class="placeholder">
                    <span class="ph-icon"><MailOpen :size="30" /></span>
                    <strong>Select a message</strong>
                    <p>Choose an inquiry on the left to read it and reply.</p>
                </div>
            </Transition>
        </section>
    </div>
</template>

<style scoped>
.inbox {
    display: grid;
    grid-template-columns: minmax(300px, 380px) minmax(0, 1fr);
    gap: 16px;
    height: calc(100vh - 68px - 56px);
    min-height: 520px;
}

.list-pane,
.detail-pane {
    display: flex;
    flex-direction: column;
    min-height: 0;
    overflow: hidden;
}

.toolbar {
    display: grid;
    gap: 10px;
    padding: 14px;
    border-bottom: 1px solid var(--line);
}

.tabs {
    display: flex;
    gap: 4px;
    padding: 4px;
    border-radius: 12px;
    background: var(--surface-2);
}

.tabs button {
    display: inline-flex;
    flex: 1;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-height: 34px;
    border: 0;
    border-radius: 9px;
    background: none;
    color: var(--muted);
    font-size: 0.86rem;
    font-weight: 700;
    cursor: pointer;
}

.tabs button.on {
    background: var(--surface-solid);
    color: var(--text);
    box-shadow: 0 2px 8px -2px rgba(9, 20, 16, 0.15);
}

.search {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 0 12px;
    border: 1px solid var(--line-strong);
    border-radius: 11px;
    color: var(--muted);
}

.search:focus-within {
    border-color: var(--accent);
    box-shadow: 0 0 0 4px var(--accent-soft);
}

.search input {
    flex: 1;
    min-height: 38px;
    border: 0;
    outline: none;
    background: none;
    color: var(--text);
    font: inherit;
    font-size: 0.88rem;
}

.rows {
    display: grid;
    align-content: start;
    gap: 2px;
    flex: 1;
    padding: 6px;
    overflow-y: auto;
}

.sk {
    height: 76px;
    margin: 2px 0;
}

.row {
    display: flex;
    gap: 12px;
    padding: 12px;
    border: 0;
    border-radius: 14px;
    background: none;
    color: var(--text);
    text-align: left;
    cursor: pointer;
    transition: background 0.2s;
}

.row:hover {
    background: var(--surface-2);
}

.row.active {
    background: var(--accent-soft);
}

.avatar {
    display: grid;
    flex: 0 0 auto;
    width: 40px;
    height: 40px;
    place-items: center;
    border-radius: 12px;
    background: var(--surface-2);
    color: var(--muted);
    font-weight: 800;
}

.row.unread .avatar {
    background: linear-gradient(145deg, var(--accent), var(--accent-strong));
    color: #fff;
}

.row-body {
    display: grid;
    flex: 1;
    min-width: 0;
    gap: 2px;
}

.row-top {
    display: flex;
    justify-content: space-between;
    gap: 8px;
}

.row-top strong {
    overflow: hidden;
    font-size: 0.9rem;
    font-weight: 600;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.row.unread .row-top strong {
    font-weight: 800;
}

.row-top small {
    flex: 0 0 auto;
    color: var(--muted);
    font-size: 0.74rem;
}

.row-type {
    color: var(--accent-text);
    font-size: 0.76rem;
    font-weight: 700;
}

.row-msg {
    overflow: hidden;
    color: var(--muted);
    font-size: 0.82rem;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.empty,
.placeholder {
    display: grid;
    flex: 1;
    align-content: center;
    justify-items: center;
    gap: 8px;
    padding: 30px;
    color: var(--muted);
    text-align: center;
}

.empty svg {
    color: var(--accent);
}

.empty strong,
.placeholder strong {
    color: var(--text);
    font-family: var(--font-display);
}

.ph-icon {
    display: grid;
    width: 70px;
    height: 70px;
    margin-bottom: 6px;
    place-items: center;
    border-radius: 22px;
    background: var(--accent-soft);
    color: var(--accent);
}

/* Detail */
.detail {
    flex: 1;
    padding: 26px;
    overflow-y: auto;
}

.back {
    display: none;
    margin-bottom: 12px;
}

.d-head {
    display: flex;
    align-items: center;
    gap: 14px;
}

.avatar.big {
    width: 56px;
    height: 56px;
    border-radius: 17px;
    background: linear-gradient(145deg, var(--accent), var(--accent-strong));
    color: #fff;
    font-size: 1.3rem;
}

.d-who h2 {
    font-family: var(--font-display);
    font-size: 1.3rem;
}

.email {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 2px;
    padding: 0;
    border: 0;
    background: none;
    color: var(--accent-text);
    font-weight: 650;
    cursor: pointer;
}

.chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 18px;
}

.chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border: 1px solid var(--line);
    border-radius: 999px;
    background: var(--surface-2);
    font-size: 0.82rem;
    font-weight: 650;
}

.chip svg {
    color: var(--accent);
}

.message {
    margin-top: 20px;
    padding: 20px;
    border: 1px solid var(--line);
    border-radius: 16px;
    background: var(--surface-2);
    line-height: 1.75;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
}

.actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 20px;
}

.row-enter-active,
.row-leave-active {
    transition:
        opacity 0.25s,
        transform 0.3s var(--ease-out);
}

.row-enter-from,
.row-leave-to {
    opacity: 0;
    transform: translateX(-10px);
}

@media (max-width: 900px) {
    .inbox {
        grid-template-columns: minmax(0, 1fr);
        height: auto;
    }

    .list-pane {
        max-height: none;
    }

    .detail-pane {
        display: none;
    }

    .has-selection .list-pane {
        display: none;
    }

    .has-selection .detail-pane {
        display: flex;
    }

    .back {
        display: inline-flex;
    }
}
</style>
