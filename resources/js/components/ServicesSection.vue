<script setup>
import { ArrowRight, ArrowUpRight, Check, CheckCircle2, Database, Monitor, Server, ShieldCheck } from '@lucide/vue';
import { services } from '../data/site';
import { icon } from '../icons';
import SectionHeading from './SectionHeading.vue';

const pad = (n) => String(n).padStart(2, '0');

// Spotlight: track the pointer inside each card
const onMove = (e) => {
    const el = e.currentTarget;
    const r = el.getBoundingClientRect();
    el.style.setProperty('--x', `${e.clientX - r.left}px`);
    el.style.setProperty('--y', `${e.clientY - r.top}px`);
};

const layers = [
    { icon: Monitor, label: 'Vue 3 SPA', sub: 'Components · Router · Pinia' },
    { icon: Server, label: 'Laravel API', sub: 'Auth · Validation · Jobs' },
    { icon: Database, label: 'MySQL', sub: 'Migrations · Eloquent' },
];
</script>

<template>
    <section id="services" class="services">
        <SectionHeading
            :kicker="services.kicker"
            :icon="services.icon"
            :title="services.title"
            :description="services.description"
        >
            <a href="#contact" class="head-link">
                Get a free quote
                <ArrowUpRight :size="17" />
            </a>
        </SectionHeading>

        <!-- Bento grid -->
        <div class="bento">
            <article
                v-for="(item, index) in services.items"
                :key="item.title"
                v-reveal="index * 90"
                class="card"
                :class="{ featured: item.featured }"
                @pointermove="onMove"
            >
                <span class="spot" aria-hidden="true"></span>
                <span class="index" aria-hidden="true">{{ pad(index + 1) }}</span>

                <div class="card-top">
                    <span class="icon-tile">
                        <component :is="icon(item.icon)" :size="24" />
                    </span>
                    <span class="tag">{{ item.tag }}</span>
                </div>

                <h3>{{ item.title }}</h3>
                <p>{{ item.description }}</p>

                <!-- Featured illustration: data flow through the stack -->
                <div v-if="item.featured" class="stack" aria-hidden="true">
                    <template v-for="(layer, i) in layers" :key="layer.label">
                        <div class="layer" :style="{ '--i': i }">
                            <span class="layer-icon"><component :is="layer.icon" :size="17" /></span>
                            <span>
                                <strong>{{ layer.label }}</strong>
                                <small>{{ layer.sub }}</small>
                            </span>
                            <ShieldCheck class="layer-ok" :size="16" />
                        </div>
                        <span v-if="i < layers.length - 1" class="flow"><i></i><i></i></span>
                    </template>
                </div>

                <ul>
                    <li v-for="feature in item.features" :key="feature">
                        <span class="check"><Check :size="13" stroke-width="3" /></span>
                        {{ feature }}
                    </li>
                </ul>

                <a href="#contact" class="card-link">
                    Discuss this service
                    <ArrowRight :size="16" />
                </a>
            </article>
        </div>

        <!-- Confidence panel -->
        <div v-reveal class="panel">
            <span class="beam" aria-hidden="true"></span>
            <div class="panel-inner">
                <span class="panel-glow" aria-hidden="true"></span>

                <div class="panel-copy">
                    <span class="panel-kicker">
                        <ShieldCheck :size="16" />
                        {{ services.panel.kicker }}
                    </span>
                    <h3>{{ services.panel.title }}</h3>
                    <p>{{ services.panel.description }}</p>

                    <div class="panel-stats">
                        <div v-for="stat in services.panel.stats" :key="stat.label">
                            <strong>{{ stat.value }}</strong>
                            <span>{{ stat.label }}</span>
                        </div>
                    </div>

                    <a class="panel-cta" :href="services.panel.cta.href">
                        {{ services.panel.cta.label }}
                        <span><ArrowUpRight :size="17" stroke-width="2.4" /></span>
                    </a>
                </div>

                <div class="points">
                    <div
                        v-for="(point, i) in services.panel.points"
                        :key="point.label"
                        v-reveal="150 + i * 70"
                        class="point"
                    >
                        <span class="point-icon"><component :is="icon(point.icon)" :size="20" /></span>
                        <span class="point-label">{{ point.label }}</span>
                        <CheckCircle2 class="point-check" :size="18" />
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.services {
    width: min(1160px, calc(100% - 40px));
    margin: 0 auto;
    padding: 60px 0 80px;
}

.head-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 18px;
    border: 1px solid var(--line-strong);
    border-radius: 14px;
    background: var(--glass);
    font-size: 0.9rem;
    font-weight: 700;
    white-space: nowrap;
    transition:
        border-color 0.25s,
        color 0.25s,
        transform 0.3s var(--ease-spring);
}

.head-link:hover {
    border-color: var(--accent-line);
    color: var(--accent);
    transform: translateY(-2px);
}

/* ---------- Bento ---------- */
.bento {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
}

.card {
    --x: 50%;
    --y: 0%;
    position: relative;
    display: flex;
    flex-direction: column;
    padding: 26px;
    overflow: hidden;
    border: 1px solid var(--line);
    border-radius: 24px;
    background: var(--surface-solid);
    isolation: isolate;
    transition:
        transform 0.4s var(--ease-out),
        border-color 0.3s,
        box-shadow 0.4s;
}

.card.featured {
    grid-row: span 2;
    background:
        radial-gradient(90% 60% at 100% 0%, var(--accent-soft), transparent 70%),
        var(--surface-solid);
}

.card:last-child:nth-child(4) {
    grid-column: span 2;
}

.card:hover {
    border-color: var(--accent-line);
    box-shadow: 0 30px 60px -30px rgba(9, 20, 16, 0.35);
    transform: translateY(-6px);
}

.spot {
    position: absolute;
    z-index: -1;
    inset: 0;
    background: radial-gradient(380px circle at var(--x) var(--y), var(--accent-soft), transparent 60%);
    opacity: 0;
    transition: opacity 0.4s;
}

.card:hover .spot {
    opacity: 1;
}

.index {
    position: absolute;
    top: 14px;
    right: 22px;
    color: transparent;
    font-family: var(--font-display);
    font-size: 4.2rem;
    font-weight: 800;
    line-height: 1;
    -webkit-text-stroke: 1px var(--line-strong);
    transition: -webkit-text-stroke-color 0.3s;
}

.card:hover .index {
    -webkit-text-stroke-color: var(--accent-line);
}

.card-top {
    display: flex;
    align-items: center;
    gap: 12px;
}

.icon-tile {
    position: relative;
    display: grid;
    width: 54px;
    height: 54px;
    place-items: center;
    border-radius: 17px;
    background: linear-gradient(145deg, var(--accent), var(--accent-strong));
    color: #fff;
    box-shadow:
        0 14px 28px -12px var(--accent-glow),
        inset 0 1px 0 rgba(255, 255, 255, 0.3);
    transition: transform 0.5s var(--ease-spring);
}

.icon-tile::after {
    position: absolute;
    inset: -5px;
    border: 1px dashed var(--accent-line);
    border-radius: 21px;
    content: '';
    opacity: 0;
    transition: opacity 0.3s;
}

.card:hover .icon-tile {
    transform: rotate(-8deg) scale(1.06);
}

.card:hover .icon-tile::after {
    opacity: 1;
    animation: spin 8s linear infinite;
}

.tag {
    padding: 5px 11px;
    border-radius: 999px;
    background: var(--accent-soft);
    color: var(--accent-text);
    font-size: 0.72rem;
    font-weight: 750;
    letter-spacing: 0.03em;
    text-transform: uppercase;
}

.card h3 {
    margin: 22px 0 0;
    font-family: var(--font-display);
    font-size: 1.35rem;
    font-weight: 750;
    letter-spacing: -0.02em;
}

.featured h3 {
    font-size: 1.7rem;
}

.card p {
    margin: 10px 0 0;
    color: var(--muted);
    line-height: 1.65;
}

.card ul {
    display: grid;
    gap: 10px;
    margin: 20px 0 0;
    padding: 0;
    list-style: none;
}

.card:last-child:nth-child(4) ul {
    grid-template-columns: repeat(3, auto);
    justify-content: start;
    column-gap: 22px;
}

.card li {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.92rem;
    font-weight: 600;
}

.check {
    display: grid;
    flex: 0 0 auto;
    width: 22px;
    height: 22px;
    place-items: center;
    border-radius: 7px;
    background: var(--accent-soft);
    color: var(--accent);
}

.card-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    width: fit-content;
    margin-top: auto;
    padding-top: 24px;
    color: var(--accent-text);
    font-size: 0.88rem;
    font-weight: 700;
}

.card-link svg {
    transition: transform 0.35s var(--ease-spring);
}

.card-link:hover svg {
    transform: translateX(5px);
}

/* Featured stack illustration */
.stack {
    display: grid;
    margin-top: 24px;
    padding: 16px;
    border: 1px solid var(--line);
    border-radius: 18px;
    background: var(--surface-2);
}

.layer {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 11px 12px;
    border: 1px solid var(--line);
    border-radius: 14px;
    background: var(--surface-solid);
    box-shadow: 0 8px 20px -14px rgba(9, 20, 16, 0.4);
    transition: transform 0.4s var(--ease-spring);
    transition-delay: calc(var(--i) * 60ms);
}

.card:hover .layer {
    transform: translateX(calc(6px + var(--i) * 4px));
}

.layer-icon {
    display: grid;
    width: 34px;
    height: 34px;
    place-items: center;
    border-radius: 10px;
    background: var(--accent-soft);
    color: var(--accent);
}

.layer strong,
.layer small {
    display: block;
}

.layer strong {
    font-size: 0.88rem;
}

.layer small {
    color: var(--muted);
    font-size: 0.72rem;
    font-weight: 600;
}

.layer-ok {
    margin-left: auto;
    color: var(--accent);
}

.flow {
    position: relative;
    width: 2px;
    height: 22px;
    margin-left: 28px;
    background: repeating-linear-gradient(to bottom, var(--accent-line) 0 4px, transparent 4px 8px);
}

.flow i {
    position: absolute;
    left: -2px;
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--accent);
    box-shadow: 0 0 8px var(--accent);
    animation: flow-down 1.8s linear infinite;
}

.flow i + i {
    animation-name: flow-up;
    animation-delay: -0.9s;
    background: var(--accent-3);
    box-shadow: 0 0 8px var(--accent-3);
    left: 2px;
    opacity: 0.8;
}

/* ---------- Confidence panel ---------- */
.panel {
    position: relative;
    margin-top: 16px;
    padding: 1px;
    overflow: hidden;
    border-radius: 28px;
    background: rgba(110, 225, 173, 0.18);
}

.beam {
    position: absolute;
    inset: -60%;
    background: conic-gradient(from 0deg, transparent 0 70%, var(--accent) 80%, #6ee1ad 85%, transparent 92%);
    animation: spin 7s linear infinite;
}

.panel-inner {
    position: relative;
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1.05fr);
    gap: 40px;
    padding: 44px;
    overflow: hidden;
    border-radius: 27px;
    background:
        linear-gradient(160deg, #0d2a20 0%, #071510 60%),
        #071510;
    color: #edf8f3;
}

.panel-glow {
    position: absolute;
    top: -40%;
    left: -10%;
    width: 60%;
    height: 120%;
    background: radial-gradient(closest-side, rgba(23, 168, 110, 0.35), transparent);
    filter: blur(30px);
    pointer-events: none;
}

.panel-copy {
    position: relative;
}

.panel-kicker {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 14px;
    border: 1px solid rgba(110, 225, 173, 0.3);
    border-radius: 999px;
    background: rgba(23, 168, 110, 0.14);
    color: #6ee1ad;
    font-size: 0.8rem;
    font-weight: 700;
}

.panel h3 {
    max-width: 18ch;
    margin: 18px 0 0;
    font-family: var(--font-display);
    font-size: clamp(1.6rem, 2.8vw, 2.3rem);
    font-weight: 800;
    line-height: 1.12;
    letter-spacing: -0.025em;
}

.panel p {
    max-width: 46ch;
    margin: 14px 0 0;
    color: #a7b8b1;
    line-height: 1.7;
}

.panel-stats {
    display: flex;
    gap: 28px;
    margin-top: 28px;
}

.panel-stats div {
    display: grid;
}

.panel-stats strong {
    font-family: var(--font-display);
    font-size: 1.6rem;
    font-weight: 800;
    background: linear-gradient(120deg, #fff, #6ee1ad);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.panel-stats span {
    color: #a7b8b1;
    font-size: 0.8rem;
    font-weight: 600;
}

.panel-cta {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    margin-top: 30px;
    padding: 7px 7px 7px 20px;
    border-radius: 15px;
    background: #fff;
    color: #071510;
    font-weight: 750;
    transition: transform 0.35s var(--ease-spring);
}

.panel-cta span {
    display: grid;
    width: 38px;
    height: 38px;
    place-items: center;
    border-radius: 11px;
    background: var(--accent);
    color: #fff;
    transition: transform 0.4s var(--ease-spring);
}

.panel-cta:hover {
    transform: translateY(-3px);
}

.panel-cta:hover span {
    transform: rotate(45deg);
}

.points {
    position: relative;
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    align-content: center;
    gap: 12px;
}

.point {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px;
    border: 1px solid rgba(237, 248, 243, 0.1);
    border-radius: 18px;
    background: rgba(237, 248, 243, 0.04);
    backdrop-filter: blur(8px);
    transition:
        transform 0.35s var(--ease-spring),
        border-color 0.3s,
        background 0.3s;
}

.point:hover {
    border-color: rgba(110, 225, 173, 0.4);
    background: rgba(23, 168, 110, 0.1);
    transform: translateY(-4px);
}

.point-icon {
    display: grid;
    flex: 0 0 auto;
    width: 42px;
    height: 42px;
    place-items: center;
    border-radius: 13px;
    background: linear-gradient(145deg, rgba(23, 168, 110, 0.35), rgba(23, 168, 110, 0.1));
    color: #6ee1ad;
}

.point-label {
    font-size: 0.9rem;
    font-weight: 650;
    line-height: 1.35;
}

.point-check {
    flex: 0 0 auto;
    margin-left: auto;
    color: var(--accent);
}

/* ---------- Keyframes ---------- */
@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

@keyframes flow-down {
    from {
        top: -4px;
        opacity: 0;
    }
    20% {
        opacity: 1;
    }
    to {
        top: 100%;
        opacity: 0;
    }
}

@keyframes flow-up {
    from {
        top: 100%;
        opacity: 0;
    }
    20% {
        opacity: 0.8;
    }
    to {
        top: -4px;
        opacity: 0;
    }
}

/* ---------- Responsive ---------- */
@media (max-width: 980px) {
    .bento {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .card.featured {
        grid-row: auto;
        grid-column: span 2;
    }

    .card:last-child:nth-child(4) {
        grid-column: span 2;
    }

    .panel-inner {
        grid-template-columns: 1fr;
        padding: 32px;
    }
}

@media (max-width: 640px) {
    .services {
        width: calc(100% - 32px);
        padding: 50px 0 70px;
    }

    .bento {
        grid-template-columns: 1fr;
    }

    .card.featured,
    .card:last-child:nth-child(4) {
        grid-column: auto;
    }

    .card:last-child:nth-child(4) ul {
        grid-template-columns: 1fr;
    }

    .card {
        padding: 22px;
    }

    .panel-inner {
        padding: 24px;
    }

    .points {
        grid-template-columns: 1fr;
    }

    .panel-stats {
        gap: 20px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .beam,
    .flow i,
    .card:hover .icon-tile::after {
        animation: none;
    }
}
</style>
