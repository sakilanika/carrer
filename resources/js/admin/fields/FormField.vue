<script setup>
// Renders one schema field bound to `model[field.key]` (dot paths allowed).
// Mutates the reactive model in place. Self-recursive for `group` fields;
// `RepeaterField` and `FormField` are registered globally in main.js.
import { computed } from 'vue';
import { Link } from '@lucide/vue';
import { emptyValue, getPath, setPath } from '../schemas';
import TagsField from './TagsField.vue';
import ListField from './ListField.vue';
import IconPicker from './IconPicker.vue';
import ImageField from './ImageField.vue';

const props = defineProps({
    field: { type: Object, required: true },
    model: { type: Object, required: true },
});

const value = computed({
    get: () => getPath(props.model, props.field.key),
    set: (v) => setPath(props.model, props.field.key, v),
});

// Make sure structured values exist before child editors mutate them.
const ensure = () => {
    const current = value.value;
    const t = props.field.type;
    if (['tags', 'icons', 'list', 'repeater'].includes(t) && !Array.isArray(current)) value.value = [];
    if (t === 'group' && (current == null || typeof current !== 'object')) value.value = emptyValue(props.field);
};
ensure();

const wide = computed(
    () =>
        props.field.width === 'full' ||
        (!props.field.width && ['textarea', 'tags', 'icons', 'list', 'image', 'group', 'repeater'].includes(props.field.type)),
);

const id = `f-${Math.random().toString(36).slice(2, 9)}`;
</script>

<template>
    <div class="field" :class="{ wide, [`t-${field.type}`]: true }">
        <label v-if="field.label && field.type !== 'toggle'" class="label" :for="id">{{ field.label }}</label>

        <!-- Simple inputs -->
        <input
            v-if="['text', 'email'].includes(field.type)"
            :id="id"
            v-model="value"
            class="input"
            :type="field.type"
            :maxlength="field.max"
            :placeholder="field.placeholder"
        />

        <div v-else-if="field.type === 'url'" class="with-icon">
            <Link :size="15" />
            <input :id="id" v-model="value" class="input" type="text" :placeholder="field.placeholder ?? 'https://'" />
        </div>

        <input
            v-else-if="field.type === 'number'"
            :id="id"
            v-model.number="value"
            class="input"
            type="number"
            :min="field.min"
            :max="field.max"
            :step="field.step ?? 1"
        />

        <textarea v-else-if="field.type === 'textarea'" :id="id" v-model="value" class="textarea" rows="3" :placeholder="field.placeholder"></textarea>

        <select v-else-if="field.type === 'select'" :id="id" v-model="value" class="select">
            <option v-for="opt in field.options" :key="opt" :value="opt">{{ opt }}</option>
        </select>

        <div v-else-if="field.type === 'color'" class="color">
            <input :id="id" v-model="value" type="color" />
            <input v-model="value" class="input" type="text" maxlength="9" />
        </div>

        <label v-else-if="field.type === 'toggle'" class="toggle">
            <input v-model="value" type="checkbox" />
            <span class="track"><i></i></span>
            <span>{{ field.label }}</span>
        </label>

        <!-- Rich inputs -->
        <IconPicker v-else-if="field.type === 'icon'" v-model="value" />
        <IconPicker v-else-if="field.type === 'icons'" v-model="value" multiple />
        <TagsField v-else-if="field.type === 'tags'" v-model="value" :placeholder="field.placeholder" />
        <ListField v-else-if="field.type === 'list'" v-model="value" />
        <ImageField v-else-if="field.type === 'image'" v-model="value" />

        <!-- Nested -->
        <div v-else-if="field.type === 'group'" class="group-box">
            <FormField v-for="sub in field.fields" :key="sub.key" :field="sub" :model="value" />
        </div>

        <RepeaterField v-else-if="field.type === 'repeater'" :field="field" :items="value" />

        <p v-if="field.help" class="help">{{ field.help }}</p>
    </div>
</template>

<style scoped>
.field {
    min-width: 0;
}

.field.wide {
    grid-column: 1 / -1;
}

.with-icon {
    position: relative;
}

.with-icon svg {
    position: absolute;
    top: 50%;
    left: 13px;
    color: var(--muted);
    transform: translateY(-50%);
    pointer-events: none;
}

.with-icon .input {
    padding-left: 36px;
}

.color {
    display: flex;
    gap: 8px;
}

.color input[type='color'] {
    flex: 0 0 44px;
    width: 44px;
    height: 44px;
    padding: 4px;
    border: 1px solid var(--line-strong);
    border-radius: 12px;
    background: var(--surface-2);
    cursor: pointer;
}

.color input[type='color']::-webkit-color-swatch-wrapper {
    padding: 0;
}

.color input[type='color']::-webkit-color-swatch {
    border: 0;
    border-radius: 8px;
}

.color .input {
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    text-transform: uppercase;
}

/* Toggle switch */
.toggle {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    min-height: 44px;
    margin-top: 22px;
    font-size: 0.88rem;
    font-weight: 650;
    cursor: pointer;
}

.toggle input {
    position: absolute;
    opacity: 0;
}

.track {
    position: relative;
    width: 42px;
    height: 24px;
    border-radius: 999px;
    background: var(--line-strong);
    transition: background 0.25s;
}

.track i {
    position: absolute;
    top: 3px;
    left: 3px;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #fff;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
    transition: transform 0.3s var(--ease-spring);
}

.toggle input:checked + .track {
    background: var(--accent);
}

.toggle input:checked + .track i {
    transform: translateX(18px);
}

.toggle input:focus-visible + .track {
    outline: 2px solid var(--accent);
    outline-offset: 2px;
}

.group-box {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
    padding: 16px;
    border: 1px dashed var(--line-strong);
    border-radius: 16px;
    background: var(--surface-2);
}

@media (max-width: 640px) {
    .group-box {
        grid-template-columns: minmax(0, 1fr);
    }
}
</style>
