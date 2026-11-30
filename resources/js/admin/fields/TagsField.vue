<script setup>
import { ref } from 'vue';
import { X } from '@lucide/vue';

const model = defineModel({ type: Array, default: () => [] });
defineProps({ placeholder: { type: String, default: '' } });

const draft = ref('');
const input = ref(null);

const add = () => {
    const parts = draft.value
        .split(',')
        .map((s) => s.trim())
        .filter(Boolean);
    parts.forEach((p) => {
        if (!model.value.includes(p)) model.value.push(p);
    });
    draft.value = '';
};

const onKey = (e) => {
    if (e.key === 'Enter' || e.key === ',') {
        e.preventDefault();
        add();
    } else if (e.key === 'Backspace' && !draft.value && model.value.length) {
        model.value.pop();
    }
};

const remove = (i) => model.value.splice(i, 1);
</script>

<template>
    <div class="tags" @click="input?.focus()">
        <TransitionGroup name="tag">
            <span v-for="(tag, i) in model" :key="tag" class="tag">
                {{ tag }}
                <button type="button" :aria-label="`Remove ${tag}`" @click.stop="remove(i)"><X :size="12" /></button>
            </span>
        </TransitionGroup>
        <input
            ref="input"
            v-model="draft"
            type="text"
            :placeholder="model.length ? 'Add more…' : placeholder || 'Type and press Enter'"
            @keydown="onKey"
            @blur="add"
        />
    </div>
</template>

<style scoped>
.tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    min-height: 44px;
    padding: 6px;
    border: 1px solid var(--line-strong);
    border-radius: 12px;
    background: var(--surface-2);
    cursor: text;
    transition:
        border-color 0.2s,
        box-shadow 0.2s;
}

.tags:focus-within {
    border-color: var(--accent);
    background: var(--surface-solid);
    box-shadow: 0 0 0 4px var(--accent-soft);
}

.tag {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 6px 4px 10px;
    border-radius: 8px;
    background: var(--accent-soft);
    color: var(--accent-text);
    font-size: 0.82rem;
    font-weight: 650;
}

.tag button {
    display: grid;
    width: 18px;
    height: 18px;
    place-items: center;
    padding: 0;
    border: 0;
    border-radius: 5px;
    background: transparent;
    color: inherit;
    cursor: pointer;
}

.tag button:hover {
    background: rgba(239, 68, 68, 0.15);
    color: var(--danger);
}

input {
    flex: 1;
    min-width: 120px;
    border: 0;
    outline: none;
    background: transparent;
    color: var(--text);
    font: inherit;
    font-size: 0.9rem;
}

.tag-enter-active,
.tag-leave-active {
    transition:
        opacity 0.2s,
        transform 0.25s var(--ease-spring);
}

.tag-enter-from,
.tag-leave-to {
    opacity: 0;
    transform: scale(0.7);
}
</style>
