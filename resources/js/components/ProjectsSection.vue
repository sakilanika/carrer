<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { ArrowUpRight, Check, ExternalLink, Lock, MessageCircle } from '@lucide/vue';
import { projects } from '../data/site';
import { icon } from '../icons';
import SectionHeading from './SectionHeading.vue';
import DashboardMock from './DashboardMock.vue';

const items = projects.items;
const pad = (n) => String(n).padStart(2, '0');

/* ---------- Stacking effect: earlier cards shrink as the next one covers them ---------- */
const cardRefs = ref([]);
let ticking = false;

const update = () => {
    ticking = false;
    const cards = cardRefs.value;
    const stacked = window.matchMedia('(min-width: 981px)').matches;

    cards.forEach((card, i) => {
        const next = cards[i + 1];
        if (!stacked || !next) {
            card.style.setProperty('--p', 0);
            return;
        }
        const rect = card.getBoundingClientRect();
        const nextRect = next.getBoundingClientRect();
        const distance = nextRect.top - rect.top;
        const p = 1 - Math.min(1, Math.max(0, (distance - 24) / rect.height));
        card.style.setProperty('--p', p.toFixed(3));
    });
};

const onScroll = () => {
    if (!ticking) {
        ticking = true;
        requestAnimationFrame(update);
    }
};

onMounted(() => {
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
    <section id="projects" class="projects">
        <SectionHeading
            :kicker="projects.kicker"
            :icon="projects.icon"
            :title="projects.title"
            :description="projects.description"
        >
            <div class="count">
                <strong>{{ pad(items.length) }}</strong>
                <span>Featured<br />case studies</span>
            </div>
        </SectionHeading>

        <div class="stack">
            <article
                v-for="(project, index) in items"
                :key="project.title"
                ref="cardRefs"
                class="case"
                :style="{ '--c': project.color, '--i': index }"
            >
                <div class="case-inner">
                    <span class="case-glow" aria-hidden="true"></span>

                    <!-- Info -->
                    <div class="info">
                        <div class="info-top">
                            <span class="num">{{ pad(index + 1) }}<small>/ {{ pad(items.length) }}</small></span>
                            <span class="cat">
                                <component :is="icon(project.icon)" :size="15" />
                                {{ project.category }}
                            </span>
                        </div>

                        <h3>{{ project.title }}</h3>
                        <p>{{ project.description }}</p>

                        <div class="metrics">
                            <div v-for="metric in project.metrics" :key="metric.label">
                                <strong>{{ metric.value }}</strong>
                                <span>{{ metric.label }}</span>
                            </div>
                        </div>

                        <ul class="results">
                            <li v-for="result in project.results" :key="result">
                                <Check :size="14" stroke-width="3" />
                                {{ result }}
                            </li>
                        </ul>

                        <div class="foot">
                            <div class="stack-tags">
                                <span v-for="tech in project.stack" :key="tech">{{ tech }}</span>
                            </div>
                            <a class="view" :href="project.link">
                                View case study
                                <span><ArrowUpRight :size="16" stroke-width="2.4" /></span>
                            </a>
                        </div>
                    </div>

                    <!-- Preview -->
                    <div class="preview">
                        <div class="frame">
                            <div class="chrome">
                                <div class="dots"><i></i><i></i><i></i></div>
                                <span class="url"><Lock :size="10" /> app.{{ project.title.split(' ')[0].toLowerCase() }}.io</span>
                                <ExternalLink :size="13" class="ext" />
                            </div>
                            <div class="screen">
                                <img v-if="project.image" :src="project.image" :alt="`${project.title} screenshot`" loading="lazy" />
                                <DashboardMock v-else :color="project.color" :variant="project.variant" :title="project.title" />
                            </div>
                        </div>
                    </div>
                </div>
            </article>
        </div>

        <div v-reveal class="cta">
            <span class="cta-icon"><MessageCircle :size="22" /></span>
            <p>
                <strong>{{ projects.cta.text }}</strong>
                <span>Tell me about it and get a clear plan within 24 hours.</span>
            </p>
            <a :href="projects.cta.href">
                {{ projects.cta.label }}
                <ArrowUpRight :size="17" stroke-width="2.4" />
            </a>
        </div>
    </section>
</template>

<style scoped>
.projects {
    width: min(1160px, calc(100% - 40px));
    margin: 0 auto;
    padding: 60px 0 80px;
}

.count {
    display: flex;
    align-items: center;
    gap: 12px;
}

.count strong {
    color: transparent;
    font-family: var(--font-display);
    font-size: 3.6rem;
    font-weight: 800;
    line-height: 1;
    -webkit-text-stroke: 1.5px var(--accent);
}

.count span {
    color: var(--muted);
    font-size: 0.85rem;
    font-weight: 650;
    line-height: 1.35;
}

/* ---------- Sticky stack ---------- */
.stack {
    display: grid;
    gap: 28px;
}

.case {
    --p: 0;
    position: sticky;
    top: calc(104px + var(--i) * 26px);
}

.case-inner {
    position: relative;
    display: grid;
    grid-template-columns: minmax(0, 0.95fr) minmax(0, 1.05fr);
    align-items: center;
    gap: 44px;
    min-height: 500px;
    padding: 40px;
    overflow: hidden;
    border: 1px solid var(--line);
    border-radius: 32px;
    background: var(--surface-solid);
    box-shadow: 0 -20px 60px -30px rgba(9, 20, 16, 0.3);
    transform-origin: center top;
    transform: scale(calc(1 - var(--p) * 0.06));
    filter: brightness(calc(1 - var(--p) * 0.18));
    will-change: transform;
}

.case-glow {
    position: absolute;
    top: -30%;
    right: -10%;
    width: 70%;
    height: 90%;
    border-radius: 50%;
    background: radial-gradient(closest-side, color-mix(in srgb, var(--c) 22%, transparent), transparent);
    pointer-events: none;
}

/* Info */
.info {
    position: relative;
}

.info-top {
    display: flex;
    align-items: center;
    gap: 14px;
}

.num {
    font-family: var(--font-display);
    font-size: 1.1rem;
    font-weight: 800;
}

.num small {
    margin-left: 4px;
    color: var(--muted);
    font-size: 0.8rem;
}

.cat {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 12px;
    border-radius: 999px;
    background: color-mix(in srgb, var(--c) 12%, transparent);
    color: var(--c);
    font-size: 0.78rem;
    font-weight: 750;
}

.info h3 {
    margin: 20px 0 0;
    font-family: var(--font-display);
    font-size: clamp(1.6rem, 2.6vw, 2.2rem);
    font-weight: 800;
    line-height: 1.12;
    letter-spacing: -0.025em;
}

.info p {
    max-width: 44ch;
    margin: 12px 0 0;
    color: var(--muted);
    line-height: 1.7;
}

.metrics {
    display: flex;
    gap: 12px;
    margin-top: 24px;
}

.metrics div {
    display: grid;
    flex: 1;
    padding: 14px 16px;
    border: 1px solid var(--line);
    border-radius: 16px;
    background: var(--surface-2);
}

.metrics strong {
    color: var(--c);
    font-family: var(--font-display);
    font-size: 1.45rem;
    font-weight: 800;
}

.metrics span {
    color: var(--muted);
    font-size: 0.78rem;
    font-weight: 600;
}

.results {
    display: flex;
    flex-wrap: wrap;
    gap: 8px 18px;
    margin: 20px 0 0;
    padding: 0;
    list-style: none;
}

.results li {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 0.88rem;
    font-weight: 650;
}

.results svg {
    padding: 3px;
    border-radius: 6px;
    background: color-mix(in srgb, var(--c) 15%, transparent);
    color: var(--c);
    box-sizing: content-box;
}

.foot {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-top: 28px;
    padding-top: 22px;
    border-top: 1px dashed var(--line-strong);
}

.stack-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.stack-tags span {
    padding: 5px 10px;
    border: 1px solid var(--line);
    border-radius: 8px;
    color: var(--muted);
    font-size: 0.74rem;
    font-weight: 650;
}

.view {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 6px 6px 6px 16px;
    border-radius: 13px;
    background: var(--c);
    color: #fff;
    font-size: 0.86rem;
    font-weight: 700;
    box-shadow: 0 12px 24px -12px var(--c);
    transition: transform 0.35s var(--ease-spring);
}

.view span {
    display: grid;
    width: 30px;
    height: 30px;
    place-items: center;
    border-radius: 9px;
    background: rgba(255, 255, 255, 0.2);
    transition: transform 0.4s var(--ease-spring);
}

.view:hover {
    transform: translateY(-2px);
}

.view:hover span {
    transform: rotate(45deg);
}

/* Preview */
.preview {
    position: relative;
    perspective: 1400px;
}

.preview::before {
    position: absolute;
    inset: 12% 6% -6%;
    border-radius: 30px;
    background: var(--c);
    filter: blur(50px);
    opacity: 0.25;
    content: '';
}

.frame {
    position: relative;
    overflow: hidden;
    border: 1px solid var(--line-strong);
    border-radius: 18px;
    background: var(--surface-solid);
    box-shadow: 0 40px 80px -40px rgba(9, 20, 16, 0.55);
    transform: rotateY(-8deg) rotateX(4deg);
    transition: transform 0.7s var(--ease-out);
}

.case:hover .frame {
    transform: rotateY(0) rotateX(0) translateY(-6px);
}

.chrome {
    display: flex;
    align-items: center;
    gap: 10px;
    height: 34px;
    padding: 0 12px;
    border-bottom: 1px solid var(--line);
    background: var(--surface-2);
}

.dots {
    display: flex;
    gap: 5px;
}

.dots i {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: #ff5f57;
}

.dots i:nth-child(2) {
    background: #febc2e;
}

.dots i:nth-child(3) {
    background: #28c840;
}

.url {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    margin: 0 auto;
    padding: 4px 12px;
    border-radius: 7px;
    background: var(--surface-solid);
    color: var(--muted);
    font-size: 0.7rem;
    font-weight: 600;
}

.url svg {
    color: var(--accent);
}

.ext {
    color: var(--muted);
}

.screen {
    aspect-ratio: 16 / 11;
    overflow: hidden;
}

.screen img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top;
}

/* ---------- CTA strip ---------- */
.cta {
    display: flex;
    align-items: center;
    gap: 18px;
    margin-top: 40px;
    padding: 18px 18px 18px 22px;
    border: 1px solid var(--line);
    border-radius: 22px;
    background: var(--glass);
    backdrop-filter: blur(12px);
}

.cta-icon {
    display: grid;
    flex: 0 0 auto;
    width: 50px;
    height: 50px;
    place-items: center;
    border-radius: 15px;
    background: var(--accent-soft);
    color: var(--accent);
}

.cta p {
    display: grid;
    gap: 3px;
    margin: 0;
}

.cta strong {
    font-family: var(--font-display);
    font-size: 1.1rem;
}

.cta p span {
    color: var(--muted);
    font-size: 0.9rem;
}

.cta a {
    display: inline-flex;
    flex: 0 0 auto;
    align-items: center;
    gap: 8px;
    margin-left: auto;
    padding: 14px 20px;
    border-radius: 14px;
    background: linear-gradient(135deg, var(--accent), var(--accent-strong));
    color: #fff;
    font-weight: 700;
    box-shadow: 0 14px 30px -14px var(--accent-glow);
    transition: transform 0.35s var(--ease-spring);
}

.cta a:hover {
    transform: translateY(-3px);
}

/* ---------- Responsive ---------- */
@media (max-width: 980px) {
    .case {
        position: relative;
        top: auto;
    }

    .case-inner {
        grid-template-columns: 1fr;
        min-height: 0;
        gap: 32px;
        padding: 30px;
    }

    .preview {
        order: -1;
    }

    .frame {
        transform: none;
    }
}

@media (max-width: 640px) {
    .projects {
        width: calc(100% - 32px);
        padding: 50px 0 70px;
    }

    .case-inner {
        padding: 18px;
        border-radius: 24px;
    }

    .count strong {
        font-size: 2.8rem;
    }

    .screen {
        aspect-ratio: 4 / 3.6;
    }

    .foot {
        flex-direction: column;
        align-items: stretch;
    }

    .view {
        justify-content: space-between;
    }

    .cta {
        flex-direction: column;
        align-items: flex-start;
    }

    .cta a {
        width: 100%;
        justify-content: center;
        margin-left: 0;
    }
}
</style>
