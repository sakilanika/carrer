<script setup>
import { ArrowDown, ArrowUp, Plus, Trash2 } from '@lucide/vue';

const model = defineModel({ type: Array, default: () => [] });

const move = (i, dir) => {
    const t = i + dir;
    if (t < 0 || t >= model.value.length) return;
    const [v] = model.value.splice(i, 1);
    model.value.splice(t, 0, v);
};
</script>

<template>
    <div class="list">
        <div v-for="(_, i) in model" :key="i" class="row">
            <textarea v-model="model[i]" class="textarea" rows="3"></textarea>
            <div class="tools">
                <button type="button" class="btn btn-ghost btn-icon btn-sm" :disabled="i === 0" title="Move up" @click="move(i, -1)"><ArrowUp :size="15" /></button>
                <button type="button" class="btn btn-ghost btn-icon btn-sm" :disabled="i === model.length - 1" title="Move down" @click="move(i, 1)"><ArrowDown :size="15" /></button>
                <button type="button" class="btn btn-ghost btn-icon btn-sm btn-danger" title="Remove" @click="model.splice(i, 1)"><Trash2 :size="15" /></button>
            </div>
        </div>
        <button type="button" class="btn btn-sm" @click="model.push('')"><Plus :size="15" /> Add paragraph</button>
    </div>
</template>

<style scoped>
.list {
    display: grid;
    gap: 10px;
    justify-items: start;
}

.row {
    display: flex;
    gap: 8px;
    width: 100%;
}

.tools {
    display: grid;
    align-content: start;
    gap: 2px;
}
</style>
