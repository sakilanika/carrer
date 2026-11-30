<script setup>
import { computed, nextTick, onBeforeUnmount, onMounted, reactive, ref } from 'vue';
import { onBeforeRouteLeave, useRoute } from 'vue-router';
import { CircleAlert, Clock, ExternalLink, History, LoaderCircle, RotateCcw, Save } from '@lucide/vue';
import { api } from '../api';
import { schemas } from '../schemas';
import { icon } from '../../icons';
import { toast } from '../toast';
import { confirm } from '../confirm';
import { timeAgo } from '../format';

const route = useRoute();
const key = route.params.key;
const schema = schemas[key];

const anchors = { general: 'home', hero: 'home', process: 'about', footer: 'contact', seo: 'home' };
const previewUrl = `/#${anchors[key] ?? key}`;

const loading = ref(true);
const saving = ref(false);
const loadError = ref('');
const updatedAt = ref(null);
const model = reactive({});
const baseline = ref('{}');

const snapshot = () => JSON.stringify(model);
const dirty = computed(() => !loading.value && snapshot() !== baseline.value);

// Replace the model, then take the baseline after fields have rendered
// (fields may initialise missing arrays/objects on mount).
const apply = async (data) => {
    Object.keys(model).forEach((k) => delete model[k]);
    Object.assign(model, JSON.parse(JSON.stringify(data ?? {})));
    await nextTick();
    baseline.value = snapshot();
};

const load = async () => {
    loading.value = true;
    loadError.value = '';
    try {
        const res = await api.get(`sections/${key}`);
        updatedAt.value = res.updated_at;
        loading.value = false;
        await apply(res.data);
    } catch (e) {
        loadError.value = e.message;
        loading.value = false;
    }
};

const save = async () => {
    if (!dirty.value || saving.value) return;
    saving.value = true;
    try {
        const res = await api.put(`sections/${key}`, { data: JSON.parse(snapshot()) });
        updatedAt.value = res.updated_at;
        await apply(res.data);
        toast(`${schema.title} saved, live on your site now`);
    } catch (e) {
        toast(e.message, 'error', 6000);
    } finally {
        saving.value = false;
    }
};

const discard = () => apply(JSON.parse(baseline.value));

const restoreDefaults = async () => {
    const ok = await confirm({
        title: `Restore default ${schema.title.toLowerCase()} content?`,
        message: 'Your saved changes for this section will be replaced with the original content.',
        confirmLabel: 'Restore defaults',
        danger: true,
    });
    if (!ok) return;
    const res = await api.delete(`sections/${key}`);
    updatedAt.value = null;
    await apply(res.data);
    toast('Default content restored');
};

const scrollTo = (i) => document.getElementById(`group-${i}`)?.scrollIntoView({ behavior: 'smooth', block: 'start' });

/* Keyboard save + leave guards */
const onKey = (e) => {
    if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 's') {
        e.preventDefault();
        save();
    }
};
const onUnload = (e) => {
    if (dirty.value) {
        e.preventDefault();
        e.returnValue = '';
    }
};

onBeforeRouteLeave(async () => {
    if (!dirty.value) return true;
    return confirm({ title: 'Leave without saving?', message: 'You have unsaved changes on this page.', confirmLabel: 'Discard changes', danger: true });
});

onMounted(() => {
    load();
    window.addEventListener('keydown', onKey);
    window.addEventListener('beforeunload', onUnload);
});

onBeforeUnmount(() => {
    window.removeEventListener('keydown', onKey);
    window.removeEventListener('beforeunload', onUnload);
});
</script>

<template>
    <div class="editor">
        <!-- Header -->
        <section class="head card">
            <span class="head-icon"><component :is="icon(schema.icon)" :size="24" /></span>
            <div class="head-text">
                <h2>{{ schema.title }}</h2>
                <p>{{ schema.description }}</p>
                <span class="meta">
                    <Clock :size="13" />
                    {{ updatedAt ? `Last saved ${timeAgo(updatedAt)}` : 'Using default content' }}
                </span>
            </div>
            <div class="head-actions">
                <a :href="previewUrl" target="_blank" rel="noopener" class="btn"><ExternalLink :size="15" /> Preview</a>
                <button type="button" class="btn btn-ghost" title="Restore default content" @click="restoreDefaults">
                    <History :size="15" /> Defaults
                </button>
            </div>
        </section>

        <!-- Group jump links -->
        <nav v-if="schema.groups.length > 2" class="jump">
            <button v-for="(group, i) in schema.groups" :key="group.title" type="button" @click="scrollTo(i)">{{ group.title }}</button>
        </nav>

        <div v-if="loading" class="groups">
            <div v-for="n in 3" :key="n" class="card group"><span class="skeleton" style="display: block; height: 140px"></span></div>
        </div>

        <div v-else-if="loadError" class="card load-error">
            <CircleAlert :size="22" />
            <p>{{ loadError }}</p>
            <button type="button" class="btn" @click="load">Try again</button>
        </div>

        <form v-else class="groups" @submit.prevent="save">
            <section v-for="(group, i) in schema.groups" :id="`group-${i}`" :key="group.title" class="card group" :style="{ '--i': i }">
                <header>
                    <h3>{{ group.title }}</h3>
                    <p v-if="group.description">{{ group.description }}</p>
                </header>
                <div class="fields">
                    <FormField v-for="field in group.fields" :key="field.key" :field="field" :model="model" />
                </div>
            </section>
        </form>

        <!-- Sticky save bar -->
        <Transition name="bar">
            <div v-if="dirty" class="savebar">
                <span class="savebar-text"><i></i> You have unsaved changes</span>
                <span class="kbd">⌘/Ctrl + S</span>
                <button type="button" class="btn btn-ghost" :disabled="saving" @click="discard"><RotateCcw :size="15" /> Discard</button>
                <button type="button" class="btn btn-primary" :disabled="saving" @click="save">
                    <LoaderCircle v-if="saving" class="spin" :size="16" />
                    <Save v-else :size="16" />
                    {{ saving ? 'Saving…' : 'Save changes' }}
                </button>
            </div>
        </Transition>
    </div>
</template>

<style scoped>
.editor {
    display: grid;
    gap: 18px;
    padding-bottom: 90px;
}

.head {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    padding: 22px;
}

.head-icon {
    display: grid;
    flex: 0 0 auto;
    width: 52px;
    height: 52px;
    place-items: center;
    border-radius: 16px;
    background: linear-gradient(145deg, var(--accent), var(--accent-strong));
    color: #fff;
    box-shadow: 0 12px 24px -12px var(--accent-glow);
}

.head-text {
    flex: 1;
    min-width: 0;
}

.head h2 {
    font-family: var(--font-display);
    font-size: 1.35rem;
    font-weight: 800;
}

.head p {
    margin-top: 4px;
    color: var(--muted);
}

.meta {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 10px;
    color: var(--muted);
    font-size: 0.78rem;
    font-weight: 600;
}

.head-actions {
    display: flex;
    gap: 8px;
}

.jump {
    position: sticky;
    z-index: 5;
    top: 76px;
    display: flex;
    gap: 6px;
    overflow-x: auto;
    padding: 6px;
    border: 1px solid var(--line);
    border-radius: 14px;
    background: color-mix(in srgb, var(--surface-solid) 85%, transparent);
    backdrop-filter: blur(10px);
    scrollbar-width: none;
}

.jump button {
    flex: 0 0 auto;
    padding: 7px 12px;
    border: 0;
    border-radius: 9px;
    background: none;
    color: var(--muted);
    font-size: 0.82rem;
    font-weight: 650;
    cursor: pointer;
}

.jump button:hover {
    background: var(--accent-soft);
    color: var(--accent-text);
}

.groups {
    display: grid;
    gap: 18px;
}

.group {
    padding: 22px;
    scroll-margin-top: 140px;
    animation: rise 0.45s var(--ease-out) both;
    animation-delay: calc(var(--i, 0) * 60ms);
}

.group header {
    margin-bottom: 18px;
    padding-bottom: 14px;
    border-bottom: 1px solid var(--line);
}

.group h3 {
    font-family: var(--font-display);
    font-size: 1.02rem;
    font-weight: 750;
}

.group header p {
    margin-top: 4px;
    color: var(--muted);
    font-size: 0.84rem;
}

.fields {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}

.load-error {
    display: grid;
    justify-items: center;
    gap: 10px;
    padding: 40px;
    color: var(--danger);
    text-align: center;
}

/* Save bar */
.savebar {
    position: fixed;
    z-index: 60;
    right: 24px;
    bottom: 20px;
    left: calc(var(--sidebar) + 24px);
    display: flex;
    align-items: center;
    gap: 10px;
    width: min(760px, calc(100% - var(--sidebar) - 48px));
    margin: 0 auto;
    padding: 10px 10px 10px 18px;
    border: 1px solid var(--line-strong);
    border-radius: 18px;
    background: var(--surface-solid);
    box-shadow: 0 24px 60px -20px rgba(9, 20, 16, 0.5);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
}

.savebar-text {
    display: flex;
    flex: 1;
    align-items: center;
    gap: 9px;
    font-size: 0.9rem;
    font-weight: 700;
}

.savebar-text i {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: var(--warn);
    box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.2);
}

.kbd {
    padding: 4px 8px;
    border: 1px solid var(--line);
    border-radius: 7px;
    color: var(--muted);
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    font-size: 0.72rem;
}

.bar-enter-active,
.bar-leave-active {
    transition:
        opacity 0.25s,
        transform 0.35s var(--ease-spring);
}

.bar-enter-from,
.bar-leave-to {
    opacity: 0;
    transform: translateY(30px);
}

@keyframes rise {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
}

@media (max-width: 960px) {
    .savebar {
        left: 16px;
        right: 16px;
        width: auto;
    }
}

@media (max-width: 640px) {
    .head {
        flex-wrap: wrap;
    }

    .head-actions {
        width: 100%;
    }

    .head-actions .btn {
        flex: 1;
    }

    .fields {
        grid-template-columns: minmax(0, 1fr);
    }

    .group {
        padding: 16px;
    }

    .kbd,
    .savebar-text {
        font-size: 0;
    }

    .savebar-text i {
        font-size: 0.9rem;
    }

    .kbd {
        display: none;
    }
}
</style>
