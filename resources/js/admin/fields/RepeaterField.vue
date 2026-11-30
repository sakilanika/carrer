<script setup>
import { reactive } from 'vue';
import { ArrowDown, ArrowUp, ChevronDown, Copy, ImageIcon, Plus, Trash2 } from '@lucide/vue';
import { emptyItem, getPath } from '../schemas';
import { confirm } from '../confirm';

const props = defineProps({
    field: { type: Object, required: true },
    items: { type: Array, required: true },
});

// Collapsed state per item object (WeakMap-like via reactive Map keyed by index id).
const open = reactive(new Map());
let uid = 0;
const keyOf = (item) => {
    if (!item.__k) Object.defineProperty(item, '__k', { value: ++uid, enumerable: false });
    return item.__k;
};
const isOpen = (item) => (props.field.compact ? open.get(keyOf(item)) !== false : open.get(keyOf(item)) === true);
const toggle = (item) => open.set(keyOf(item), !isOpen(item));

const title = (item, index) => {
    const label = props.field.itemLabel ? getPath(item, props.field.itemLabel) : '';
    return label || `${props.field.itemName ?? 'Item'} ${index + 1}`;
};
const thumb = (item) => (props.field.itemImage ? getPath(item, props.field.itemImage) : '');

const add = () => {
    const item = emptyItem(props.field.fields);
    props.items.push(item);
    open.set(keyOf(item), true);
};

const duplicate = (index) => {
    const copy = JSON.parse(JSON.stringify(props.items[index]));
    props.items.splice(index + 1, 0, copy);
    open.set(keyOf(copy), true);
};

const move = (index, dir) => {
    const target = index + dir;
    if (target < 0 || target >= props.items.length) return;
    const [item] = props.items.splice(index, 1);
    props.items.splice(target, 0, item);
};

const remove = async (index) => {
    const ok = await confirm({
        title: `Remove “${title(props.items[index], index)}”?`,
        message: 'It disappears from the site after you save.',
        confirmLabel: 'Remove',
        danger: true,
    });
    if (ok) props.items.splice(index, 1);
};

const canAdd = () => !props.field.max || props.items.length < props.field.max;
</script>

<template>
    <div class="repeater" :class="{ compact: field.compact }">
        <TransitionGroup name="list" tag="div" class="items">
            <div v-for="(item, index) in items" :key="keyOf(item)" class="item" :class="{ open: isOpen(item) }">
                <div class="head" @click="toggle(item)">
                    <span class="no">{{ index + 1 }}</span>
                    <span v-if="field.itemImage" class="thumb">
                        <img v-if="thumb(item)" :src="thumb(item)" alt="" />
                        <ImageIcon v-else :size="15" />
                    </span>
                    <span class="title">{{ title(item, index) }}</span>

                    <span class="tools" @click.stop>
                        <button type="button" class="btn btn-ghost btn-icon btn-sm" title="Move up" :disabled="index === 0" @click="move(index, -1)">
                            <ArrowUp :size="15" />
                        </button>
                        <button
                            type="button"
                            class="btn btn-ghost btn-icon btn-sm"
                            title="Move down"
                            :disabled="index === items.length - 1"
                            @click="move(index, 1)"
                        >
                            <ArrowDown :size="15" />
                        </button>
                        <button type="button" class="btn btn-ghost btn-icon btn-sm" title="Duplicate" :disabled="!canAdd()" @click="duplicate(index)">
                            <Copy :size="15" />
                        </button>
                        <button type="button" class="btn btn-ghost btn-icon btn-sm danger" title="Remove" @click="remove(index)">
                            <Trash2 :size="15" />
                        </button>
                    </span>
                    <ChevronDown class="chev" :size="18" />
                </div>

                <div v-if="isOpen(item)" class="body">
                    <FormField v-for="sub in field.fields" :key="sub.key" :field="sub" :model="item" />
                </div>
            </div>
        </TransitionGroup>

        <p v-if="!items.length" class="empty">No {{ field.itemName ?? 'item' }}s yet.</p>

        <button v-if="canAdd()" type="button" class="add" @click="add">
            <Plus :size="16" />
            Add {{ field.itemName ?? 'item' }}
        </button>
        <p v-else class="help">Maximum of {{ field.max }} reached.</p>
    </div>
</template>

<style scoped>
.repeater {
    display: grid;
    gap: 10px;
}

.items {
    display: grid;
    gap: 10px;
}

.item {
    overflow: hidden;
    border: 1px solid var(--line);
    border-radius: 16px;
    background: var(--surface-solid);
    transition:
        border-color 0.2s,
        box-shadow 0.25s;
}

.item.open {
    border-color: var(--accent-line);
    box-shadow: 0 10px 30px -20px rgba(9, 20, 16, 0.35);
}

.head {
    display: flex;
    align-items: center;
    gap: 10px;
    min-height: 52px;
    padding: 8px 10px 8px 12px;
    cursor: pointer;
    user-select: none;
}

.head:hover {
    background: var(--surface-2);
}

.no {
    display: grid;
    flex: 0 0 auto;
    width: 26px;
    height: 26px;
    place-items: center;
    border-radius: 8px;
    background: var(--accent-soft);
    color: var(--accent-text);
    font-size: 0.75rem;
    font-weight: 800;
}

.thumb {
    display: grid;
    flex: 0 0 auto;
    width: 44px;
    height: 32px;
    place-items: center;
    overflow: hidden;
    border: 1px solid var(--line);
    border-radius: 7px;
    background: var(--surface-2);
    color: var(--muted);
}

.thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top;
}

.title {
    flex: 1;
    min-width: 0;
    overflow: hidden;
    font-size: 0.9rem;
    font-weight: 650;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.tools {
    display: flex;
    gap: 2px;
    opacity: 0.55;
    transition: opacity 0.2s;
}

.head:hover .tools,
.item.open .tools {
    opacity: 1;
}

.tools .danger:hover {
    background: rgba(239, 68, 68, 0.1);
    color: var(--danger);
}

.chev {
    flex: 0 0 auto;
    color: var(--muted);
    transition: transform 0.3s var(--ease-out);
}

.item.open .chev {
    transform: rotate(180deg);
}

.body {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
    padding: 16px;
    border-top: 1px solid var(--line);
    background: linear-gradient(180deg, var(--surface-2), transparent 80px);
}

/* Compact repeaters: always open, fields inline, tools pinned top-right */
.compact .item {
    position: relative;
}

.compact .head {
    position: absolute;
    z-index: 1;
    top: 8px;
    right: 8px;
    min-height: 0;
    padding: 0;
    background: none;
    cursor: default;
}

.compact .no,
.compact .title,
.compact .thumb,
.compact .chev {
    display: none;
}

.compact .tools {
    opacity: 1;
}

.compact .body {
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    padding: 12px 150px 12px 12px;
    border-top: 0;
    background: none;
}

.add {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 46px;
    border: 1.5px dashed var(--line-strong);
    border-radius: 14px;
    background: transparent;
    color: var(--muted);
    font-weight: 700;
    cursor: pointer;
    transition:
        border-color 0.2s,
        color 0.2s,
        background 0.2s;
}

.add:hover {
    border-color: var(--accent);
    background: var(--accent-soft);
    color: var(--accent-text);
}

.empty {
    padding: 14px;
    border-radius: 12px;
    background: var(--surface-2);
    color: var(--muted);
    font-size: 0.85rem;
    text-align: center;
}

.list-enter-active,
.list-leave-active {
    transition:
        opacity 0.25s,
        transform 0.3s var(--ease-out);
}

.list-enter-from,
.list-leave-to {
    opacity: 0;
    transform: translateY(-6px);
}

.list-move {
    transition: transform 0.35s var(--ease-out);
}

@media (max-width: 640px) {
    .body {
        grid-template-columns: minmax(0, 1fr);
    }

    .tools .btn:nth-child(3) {
        display: none;
    }

    .compact .body {
        grid-template-columns: minmax(0, 1fr);
        padding: 46px 12px 12px;
    }
}
</style>
