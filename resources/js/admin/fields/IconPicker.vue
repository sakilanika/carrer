<script setup>
import { computed, nextTick, onBeforeUnmount, ref, watch } from 'vue';
import { ChevronDown, Plus, Search, X } from '@lucide/vue';
import { icon, iconNames } from '../../icons';

const model = defineModel({ type: [String, Array], default: '' });
const props = defineProps({ multiple: { type: Boolean, default: false } });

const open = ref(false);
const query = ref('');
const root = ref(null);
const search = ref(null);

const results = computed(() => {
    const q = query.value.trim().toLowerCase();
    return q ? iconNames.filter((n) => n.toLowerCase().includes(q)) : iconNames;
});

const isSelected = (name) => (props.multiple ? (model.value ?? []).includes(name) : model.value === name);

const pick = (name) => {
    if (props.multiple) {
        const list = Array.isArray(model.value) ? model.value : (model.value = []);
        const i = list.indexOf(name);
        i === -1 ? list.push(name) : list.splice(i, 1);
    } else {
        model.value = name;
        open.value = false;
    }
};

const onDoc = (e) => {
    if (!root.value?.contains(e.target)) open.value = false;
};
const onEsc = (e) => e.key === 'Escape' && (open.value = false);

watch(open, (v) => {
    if (v) {
        query.value = '';
        document.addEventListener('mousedown', onDoc);
        document.addEventListener('keydown', onEsc);
        nextTick(() => search.value?.focus());
    } else {
        document.removeEventListener('mousedown', onDoc);
        document.removeEventListener('keydown', onEsc);
    }
});

onBeforeUnmount(() => {
    document.removeEventListener('mousedown', onDoc);
    document.removeEventListener('keydown', onEsc);
});
</script>

<template>
    <div ref="root" class="picker">
        <!-- Single -->
        <button v-if="!multiple" type="button" class="trigger" :class="{ active: open }" @click="open = !open">
            <span class="ic"><component :is="icon(model)" :size="18" /></span>
            <span class="name">{{ model || 'Choose icon' }}</span>
            <ChevronDown :size="16" class="chev" />
        </button>

        <!-- Multiple -->
        <div v-else class="multi">
            <span v-for="name in model" :key="name" class="chip">
                <component :is="icon(name)" :size="15" />
                {{ name }}
                <button type="button" :aria-label="`Remove ${name}`" @click="pick(name)"><X :size="12" /></button>
            </span>
            <button type="button" class="btn btn-sm" @click="open = !open"><Plus :size="15" /> Add icon</button>
        </div>

        <Transition name="pop">
            <div v-if="open" class="panel">
                <div class="search">
                    <Search :size="15" />
                    <input ref="search" v-model="query" type="text" placeholder="Search icons…" />
                </div>
                <div class="grid">
                    <button
                        v-for="name in results"
                        :key="name"
                        type="button"
                        class="cell"
                        :class="{ on: isSelected(name) }"
                        :title="name"
                        @click="pick(name)"
                    >
                        <component :is="icon(name)" :size="19" />
                    </button>
                    <p v-if="!results.length" class="none">No icons match “{{ query }}”.</p>
                </div>
            </div>
        </Transition>
    </div>
</template>

<style scoped>
.picker {
    position: relative;
}

.trigger {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    min-height: 44px;
    padding: 0 12px 0 6px;
    border: 1px solid var(--line-strong);
    border-radius: 12px;
    background: var(--surface-2);
    color: var(--text);
    cursor: pointer;
    transition:
        border-color 0.2s,
        box-shadow 0.2s;
}

.trigger.active,
.trigger:hover {
    border-color: var(--accent);
}

.trigger.active {
    box-shadow: 0 0 0 4px var(--accent-soft);
}

.ic {
    display: grid;
    width: 32px;
    height: 32px;
    place-items: center;
    border-radius: 9px;
    background: linear-gradient(145deg, var(--accent), var(--accent-strong));
    color: #fff;
}

.name {
    flex: 1;
    overflow: hidden;
    font-size: 0.9rem;
    font-weight: 600;
    text-align: left;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.chev {
    color: var(--muted);
}

.multi {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
}

.chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 6px 5px 10px;
    border-radius: 9px;
    background: var(--accent-soft);
    color: var(--accent-text);
    font-size: 0.82rem;
    font-weight: 650;
}

.chip button {
    display: grid;
    width: 18px;
    height: 18px;
    place-items: center;
    padding: 0;
    border: 0;
    border-radius: 5px;
    background: none;
    color: inherit;
    cursor: pointer;
}

.chip button:hover {
    color: var(--danger);
}

.panel {
    position: absolute;
    z-index: 30;
    top: calc(100% + 6px);
    left: 0;
    width: min(340px, 86vw);
    padding: 10px;
    border: 1px solid var(--line-strong);
    border-radius: 16px;
    background: var(--surface-solid);
    box-shadow: 0 24px 60px -20px rgba(9, 20, 16, 0.45);
}

.search {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 0 10px;
    border: 1px solid var(--line);
    border-radius: 10px;
    background: var(--surface-2);
    color: var(--muted);
}

.search input {
    flex: 1;
    min-height: 36px;
    border: 0;
    outline: none;
    background: none;
    color: var(--text);
    font: inherit;
    font-size: 0.88rem;
}

.grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(40px, 1fr));
    gap: 4px;
    max-height: 230px;
    margin-top: 8px;
    overflow-y: auto;
}

.cell {
    display: grid;
    aspect-ratio: 1;
    place-items: center;
    border: 1px solid transparent;
    border-radius: 10px;
    background: none;
    color: var(--text);
    cursor: pointer;
    transition:
        background 0.15s,
        color 0.15s,
        transform 0.2s var(--ease-spring);
}

.cell:hover {
    background: var(--surface-2);
    color: var(--accent);
    transform: scale(1.08);
}

.cell.on {
    border-color: var(--accent);
    background: var(--accent-soft);
    color: var(--accent-text);
}

.none {
    grid-column: 1 / -1;
    padding: 16px;
    color: var(--muted);
    font-size: 0.85rem;
    text-align: center;
}

.pop-enter-active,
.pop-leave-active {
    transition:
        opacity 0.15s,
        transform 0.2s var(--ease-out);
}

.pop-enter-from,
.pop-leave-to {
    opacity: 0;
    transform: translateY(-6px) scale(0.98);
}
</style>
