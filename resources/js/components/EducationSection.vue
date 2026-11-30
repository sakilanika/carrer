<script setup>
import { Award, BadgeCheck, CalendarDays, ExternalLink, MapPin, Quote } from '@lucide/vue';
import { education } from '../data/site';
import { icon } from '../icons';
import SectionHeading from './SectionHeading.vue';

const items = education.items ?? [];
const certs = education.certifications ?? [];
</script>

<template>
    <section v-if="education.enabled !== false && (items.length || certs.length)" id="education" class="education">
        <SectionHeading
            :kicker="education.kicker"
            :icon="education.icon"
            :title="education.title"
            :description="education.description"
        />

        <div class="layout" :class="{ single: !certs.length }">
            <!-- Degrees timeline -->
            <ol v-if="items.length" class="timeline">
                <span class="line" aria-hidden="true"><i></i></span>
                <li v-for="(item, i) in items" :key="i" v-reveal="i * 110" class="entry">
                    <span class="node"><component :is="icon(item.icon || 'GraduationCap')" :size="20" /></span>

                    <article class="card">
                        <div class="card-top">
                            <span v-if="item.period" class="period"><CalendarDays :size="14" /> {{ item.period }}</span>
                            <span v-if="item.result" class="result"><Award :size="14" /> {{ item.result }}</span>
                        </div>
                        <h3>{{ item.degree }}</h3>
                        <p class="inst">
                            <strong>{{ item.institution }}</strong>
                            <span v-if="item.location"><MapPin :size="13" /> {{ item.location }}</span>
                        </p>
                        <p v-if="item.description" class="desc">{{ item.description }}</p>
                    </article>
                </li>
            </ol>

            <!-- Certifications -->
            <aside v-if="certs.length" v-reveal="150" class="certs">
                <span class="certs-glow" aria-hidden="true"></span>
                <div class="certs-head">
                    <span class="certs-icon"><BadgeCheck :size="22" /></span>
                    <h3>{{ education.certificationsTitle || 'Certifications' }}</h3>
                </div>

                <ul>
                    <li v-for="(cert, i) in certs" :key="i">
                        <component :is="cert.link ? 'a' : 'div'" :href="cert.link || undefined" :target="cert.link ? '_blank' : undefined" rel="noopener" class="cert">
                            <span class="cert-no">{{ String(i + 1).padStart(2, '0') }}</span>
                            <span class="cert-text">
                                <strong>{{ cert.title }}</strong>
                                <small>{{ cert.issuer }}<template v-if="cert.year"> · {{ cert.year }}</template></small>
                            </span>
                            <ExternalLink v-if="cert.link" class="cert-ext" :size="15" />
                        </component>
                    </li>
                </ul>

                <blockquote v-if="education.quote">
                    <Quote :size="18" />
                    {{ education.quote }}
                </blockquote>
            </aside>
        </div>
    </section>
</template>

<style scoped>
.education {
    width: min(1160px, calc(100% - 40px));
    margin: 0 auto;
    padding: 60px 0 80px;
}

.layout {
    display: grid;
    grid-template-columns: minmax(0, 1.25fr) minmax(0, 0.85fr);
    align-items: start;
    gap: 28px;
}

.layout.single {
    grid-template-columns: minmax(0, 1fr);
    max-width: 760px;
}

/* ---------- Timeline ---------- */
.timeline {
    position: relative;
    display: grid;
    gap: 18px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.line {
    position: absolute;
    top: 26px;
    bottom: 26px;
    left: 25px;
    width: 2px;
    overflow: hidden;
    border-radius: 2px;
    background: linear-gradient(180deg, var(--accent), var(--accent-2) 60%, var(--line-strong));
}

.line i {
    position: absolute;
    left: -2px;
    width: 6px;
    height: 60px;
    border-radius: 6px;
    background: linear-gradient(180deg, transparent, #fff, transparent);
    opacity: 0.8;
    animation: travel 3.5s ease-in-out infinite;
}

.entry {
    position: relative;
    display: grid;
    grid-template-columns: 52px minmax(0, 1fr);
    gap: 18px;
}

.node {
    position: relative;
    z-index: 1;
    display: grid;
    width: 52px;
    height: 52px;
    place-items: center;
    border-radius: 16px;
    background: linear-gradient(145deg, var(--accent), var(--accent-strong));
    color: #fff;
    box-shadow:
        0 0 0 6px var(--bg),
        0 12px 26px -10px var(--accent-glow);
    transition: transform 0.4s var(--ease-spring);
}

.entry:hover .node {
    transform: rotate(-8deg) scale(1.06);
}

.card {
    padding: 22px;
    border: 1px solid var(--line);
    border-radius: 22px;
    background: var(--surface-solid);
    transition:
        transform 0.35s var(--ease-spring),
        border-color 0.3s,
        box-shadow 0.35s;
}

.entry:hover .card {
    border-color: var(--accent-line);
    box-shadow: 0 24px 50px -30px rgba(9, 20, 16, 0.4);
    transform: translateX(6px);
}

.card-top {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.period,
.result {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 11px;
    border-radius: 999px;
    font-size: 0.76rem;
    font-weight: 750;
}

.period {
    background: var(--accent-soft);
    color: var(--accent-text);
}

.result {
    background: rgba(245, 179, 1, 0.14);
    color: #b7791f;
}

:global(.dark) .result {
    color: #f5c451;
}

.card h3 {
    margin-top: 14px;
    font-family: var(--font-display);
    font-size: 1.2rem;
    font-weight: 750;
    letter-spacing: -0.015em;
}

.inst {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px 14px;
    margin: 6px 0 0;
    font-size: 0.92rem;
}

.inst span {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    color: var(--muted);
    font-size: 0.84rem;
    font-weight: 600;
}

.desc {
    margin: 10px 0 0;
    color: var(--muted);
    font-size: 0.9rem;
    line-height: 1.65;
}

/* ---------- Certifications ---------- */
.certs {
    position: sticky;
    top: 110px;
    padding: 26px;
    overflow: hidden;
    border-radius: 26px;
    background: linear-gradient(160deg, #0d2a20, #071510 70%);
    color: #edf8f3;
    isolation: isolate;
}

.certs-glow {
    position: absolute;
    z-index: -1;
    top: -30%;
    right: -30%;
    width: 80%;
    height: 70%;
    border-radius: 50%;
    background: radial-gradient(closest-side, rgba(23, 168, 110, 0.4), transparent);
    filter: blur(20px);
}

.certs-head {
    display: flex;
    align-items: center;
    gap: 12px;
}

.certs-icon {
    display: grid;
    width: 44px;
    height: 44px;
    place-items: center;
    border-radius: 13px;
    background: rgba(23, 168, 110, 0.22);
    color: #6ee1ad;
}

.certs h3 {
    font-family: var(--font-display);
    font-size: 1.15rem;
}

.certs ul {
    display: grid;
    gap: 8px;
    margin: 20px 0 0;
    padding: 0;
    list-style: none;
}

.cert {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    border: 1px solid rgba(237, 248, 243, 0.08);
    border-radius: 16px;
    background: rgba(237, 248, 243, 0.04);
    transition:
        border-color 0.3s,
        background 0.3s,
        transform 0.35s var(--ease-spring);
}

a.cert:hover,
.cert:hover {
    border-color: rgba(110, 225, 173, 0.35);
    background: rgba(23, 168, 110, 0.1);
    transform: translateX(4px);
}

.cert-no {
    display: grid;
    flex: 0 0 auto;
    width: 34px;
    height: 34px;
    place-items: center;
    border-radius: 10px;
    background: linear-gradient(145deg, var(--accent), var(--accent-strong));
    font-family: var(--font-display);
    font-size: 0.78rem;
    font-weight: 800;
}

.cert-text {
    min-width: 0;
}

.cert-text strong,
.cert-text small {
    display: block;
}

.cert-text strong {
    font-size: 0.9rem;
}

.cert-text small {
    margin-top: 2px;
    color: #a7b8b1;
    font-size: 0.78rem;
    font-weight: 600;
}

.cert-ext {
    flex: 0 0 auto;
    margin-left: auto;
    color: #6ee1ad;
}

blockquote {
    display: flex;
    gap: 10px;
    margin: 20px 0 0;
    padding-top: 18px;
    border-top: 1px solid rgba(237, 248, 243, 0.1);
    color: #c9d8d2;
    font-size: 0.9rem;
    font-style: italic;
    line-height: 1.6;
}

blockquote svg {
    flex: 0 0 auto;
    color: #6ee1ad;
}

@keyframes travel {
    from {
        top: -60px;
    }
    to {
        top: 100%;
    }
}

@media (max-width: 980px) {
    .layout {
        grid-template-columns: minmax(0, 1fr);
    }

    .certs {
        position: relative;
        top: auto;
    }
}

@media (max-width: 640px) {
    .education {
        width: calc(100% - 32px);
        padding: 50px 0 60px;
    }

    .entry {
        grid-template-columns: 42px minmax(0, 1fr);
        gap: 12px;
    }

    .node {
        width: 42px;
        height: 42px;
        border-radius: 13px;
    }

    .line {
        left: 20px;
    }

    .card {
        padding: 18px;
    }

    .entry:hover .card {
        transform: none;
    }
}

@media (prefers-reduced-motion: reduce) {
    .line i {
        animation: none;
        display: none;
    }
}
</style>
