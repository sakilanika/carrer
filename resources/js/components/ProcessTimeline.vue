<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { process } from '../data/site';
import { icon } from '../icons';
import SectionHeading from './SectionHeading.vue';

const steps = process.steps;
const trackRef = ref(null);
const progress = ref(0);

// Step i lights up once the fill line reaches it.
const reached = computed(() => Math.floor(progress.value * (steps.length - 1) + 0.001));

let ticking = false;
const update = () => {
    ticking = false;
    if (!trackRef.value) return;
    const rect = trackRef.value.getBoundingClientRect();
    const vh = window.innerHeight;
    const p = (vh * 0.75 - rect.top) / Math.max(rect.height, vh * 0.35);
    progress.value = Math.min(1, Math.max(0, p));
};

const onScroll = () => {
    if (!ticking) {
        ticking = true;
        requestAnimationFrame(update);
    }
};

onMounted(() => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        progress.value = 1;
        return;
    }
    update();
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll);
});

onBeforeUnmount(() => {
    window.removeEventListener('scroll', onScroll);
    window.removeEventListener('resize', onScroll);
});
</script>

<template>
    <div class="process">
        <SectionHeading
            :kicker="process.kicker"
            :icon="process.icon"
            :title="process.title"
            :description="process.description"
            align="center"
        />

        <div ref="trackRef" class="timeline" :style="{ '--p': progress }">
            <span class="track" aria-hidden="true"><i></i></span>

            <article
                v-for="(step, i) in steps"
                :key="step.title"
                class="step"
                :class="{ active: i <= reached }"
                :style="{ '--i': i }"
            >
                <div class="node">
                    <span class="node-ring" aria-hidden="true"></span>
                    <span class="node-icon"><component :is="icon(step.icon)" :size="22" /></span>
                </div>

                <div class="body">
                    <span class="no">{{ String(i + 1).padStart(2, '0') }}</span>
                    <h3>{{ step.title }}</h3>
                    <p>{{ step.text }}</p>
                </div>
            </article>
        </div>
    </div>
</template>

<style scoped>
.process {
    margin-top: 110px;
}

.timeline {
    --p: 0;
    position: relative;
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
}

/* Horizontal track through the node centres */
.track {
    position: absolute;
    top: 33px;
    right: 12.5%;
    left: 12.5%;
    height: 3px;
    border-radius: 3px;
    background: repeating-linear-gradient(90deg, var(--line-strong) 0 8px, transparent 8px 14px);
}

.track i {
    position: absolute;
    inset: 0;
    border-radius: inherit;
    background: linear-gradient(90deg, var(--accent), var(--accent-2));
    box-shadow: 0 0 14px var(--accent-glow);
    transform: scaleX(var(--p));
    transform-origin: left;
    transition: transform 0.15s linear;
}

.step {
    position: relative;
    display: grid;
    grid-template-rows: auto 1fr;
    justify-items: center;
    text-align: center;
}

.node {
    position: relative;
    display: grid;
    width: 68px;
    height: 68px;
    place-items: center;
}

.node-ring {
    position: absolute;
    inset: 0;
    border: 1px solid var(--line-strong);
    border-radius: 22px;
    background: var(--bg);
    transition:
        border-color 0.4s,
        box-shadow 0.4s;
}

.node-icon {
    position: relative;
    display: grid;
    width: 52px;
    height: 52px;
    place-items: center;
    border-radius: 16px;
    background: var(--surface-solid);
    color: var(--muted);
    box-shadow: 0 8px 20px -12px rgba(9, 20, 16, 0.4);
    transition:
        background 0.4s,
        color 0.4s,
        transform 0.5s var(--ease-spring);
}

.step.active .node-ring {
    border-color: var(--accent-line);
    box-shadow:
        0 0 0 6px var(--accent-soft),
        0 14px 30px -12px var(--accent-glow);
}

.step.active .node-icon {
    background: linear-gradient(145deg, var(--accent), var(--accent-strong));
    color: #fff;
    transform: rotate(-6deg) scale(1.04);
}

.body {
    position: relative;
    width: 100%;
    height: calc(100% - 22px);
    margin-top: 22px;
    padding: 24px 20px;
    overflow: hidden;
    border: 1px solid var(--line);
    border-radius: 22px;
    background: var(--glass);
    backdrop-filter: blur(10px);
    opacity: 0.55;
    transform: translateY(10px);
    transition:
        opacity 0.5s,
        transform 0.6s var(--ease-out),
        border-color 0.4s;
}

.step.active .body {
    opacity: 1;
    transform: none;
}

.step:hover .body {
    border-color: var(--accent-line);
}

.no {
    position: absolute;
    top: 6px;
    right: 14px;
    color: transparent;
    font-family: var(--font-display);
    font-size: 2.8rem;
    font-weight: 800;
    -webkit-text-stroke: 1px var(--line-strong);
}

.body h3 {
    font-family: var(--font-display);
    font-size: 1.2rem;
    font-weight: 750;
}

.body p {
    margin: 10px 0 0;
    color: var(--muted);
    font-size: 0.9rem;
    line-height: 1.65;
}

/* Vertical timeline on small screens */
@media (max-width: 900px) {
    .process {
        margin-top: 80px;
    }

    .timeline {
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .track {
        top: 34px;
        bottom: 34px;
        left: 33px;
        right: auto;
        width: 3px;
        height: auto;
        background: repeating-linear-gradient(180deg, var(--line-strong) 0 8px, transparent 8px 14px);
    }

    .track i {
        transform: scaleY(var(--p));
        transform-origin: top;
    }

    .step {
        grid-template-columns: 68px 1fr;
        align-items: start;
        gap: 16px;
        justify-items: stretch;
        text-align: left;
    }

    .step {
        grid-template-rows: none;
    }

    .body {
        height: auto;
        margin-top: 0;
        padding: 18px;
    }
}
</style>
