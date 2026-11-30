<script setup>
import { icon as resolveIcon } from '../icons';

defineProps({
    kicker: { type: String, default: '' },
    icon: { type: String, default: 'Sparkles' },
    title: { type: String, required: true },
    description: { type: String, default: '' },
    align: { type: String, default: 'split' }, // 'split' | 'center'
});
</script>

<template>
    <div class="heading" :class="`heading-${align}`">
        <div v-reveal class="heading-copy">
            <span v-if="kicker" class="kicker">
                <component :is="resolveIcon(icon)" :size="16" />
                {{ kicker }}
            </span>
            <h2>{{ title }}</h2>
            <p v-if="description">{{ description }}</p>
        </div>
        <div v-if="$slots.default" v-reveal="120" class="heading-aside">
            <slot />
        </div>
    </div>
</template>

<style scoped>
.heading {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 24px;
    margin-bottom: 44px;
}

.heading-center {
    flex-direction: column;
    align-items: center;
    text-align: center;
}

.heading-center p,
.heading-center h2 {
    margin-right: auto;
    margin-left: auto;
}

.kicker {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 14px;
    border: 1px solid var(--accent-line);
    border-radius: 999px;
    background: var(--accent-soft);
    color: var(--accent-text);
    font-size: 0.8rem;
    font-weight: 700;
    letter-spacing: 0.02em;
}

h2 {
    max-width: 24ch;
    margin: 16px 0 0;
    font-family: var(--font-display);
    font-size: clamp(1.9rem, 3.6vw, 3rem);
    font-weight: 800;
    line-height: 1.08;
    letter-spacing: -0.03em;
    text-wrap: balance;
}

p {
    max-width: 54ch;
    text-wrap: pretty;
    margin: 14px 0 0;
    color: var(--muted);
    line-height: 1.7;
}

@media (max-width: 980px) {
    .heading-split {
        flex-direction: column;
        align-items: flex-start;
    }

    .heading-aside {
        width: 100%;
    }
}
</style>
