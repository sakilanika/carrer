<script setup>
import { computed, ref } from 'vue';
import { ArrowUpRight, Code2 } from '@lucide/vue';
import { about } from '../data/site';
import { icon } from '../icons';
import ProcessTimeline from './ProcessTimeline.vue';

const profile = about.profile;
const activeTab = ref(0);
const activeGroup = computed(() => profile.skillGroups[activeTab.value]);
const average = computed(() =>
    Math.round(activeGroup.value.items.reduce((sum, s) => sum + s.level, 0) / activeGroup.value.items.length),
);
</script>

<template>
    <section id="about" class="about">
        <div class="layout">
            <!-- Copy -->
            <div v-reveal class="copy">
                <span class="kicker">
                    <component :is="icon(about.icon)" :size="16" />
                    {{ about.kicker }}
                </span>
                <h2>{{ about.title }}</h2>
                <p v-for="(text, i) in about.paragraphs" :key="i">{{ text }}</p>

                <div class="facts">
                    <div v-for="(fact, i) in about.facts" :key="fact.label" v-reveal="100 + i * 70" class="fact">
                        <span class="fact-icon"><component :is="icon(fact.icon)" :size="18" /></span>
                        <span>
                            <small>{{ fact.label }}</small>
                            <strong>{{ fact.value }}</strong>
                        </span>
                    </div>
                </div>

                <div class="actions">
                    <a class="btn-primary" :href="about.primaryCta.href">
                        {{ about.primaryCta.label }}
                        <span><ArrowUpRight :size="17" stroke-width="2.4" /></span>
                    </a>
                    <a class="btn-ghost" :href="about.secondaryCta.href">{{ about.secondaryCta.label }}</a>
                    <span class="signature" aria-hidden="true">{{ about.signature }}</span>
                </div>
            </div>

            <!-- Profile card -->
            <div v-reveal="140" class="profile">
                <span class="profile-glow" aria-hidden="true"></span>

                <div class="p-head">
                    <span class="avatar">
                        <img :src="profile.photo" alt="" />
                        <i class="online" aria-hidden="true"></i>
                    </span>
                    <span class="p-title">
                        <small>{{ profile.title }}</small>
                        <strong>{{ profile.subtitle }}</strong>
                    </span>
                    <span class="p-icon"><Code2 :size="22" /></span>
                </div>

                <div class="highlights">
                    <div v-for="item in profile.highlights" :key="item.label" class="hl">
                        <component :is="icon(item.icon)" :size="20" />
                        <span>{{ item.label }}</span>
                    </div>
                </div>

                <!-- Tabs -->
                <div class="tabs" role="tablist" :style="{ '--n': profile.skillGroups.length, '--t': activeTab }">
                    <span class="tab-indicator" aria-hidden="true"></span>
                    <button
                        v-for="(group, i) in profile.skillGroups"
                        :key="group.title"
                        type="button"
                        role="tab"
                        :aria-selected="activeTab === i"
                        :class="{ active: activeTab === i }"
                        @click="activeTab = i"
                    >
                        <component :is="icon(group.icon)" :size="15" />
                        {{ group.title }}
                    </button>
                </div>

                <Transition name="fade-slide" mode="out-in">
                    <div :key="activeTab" class="skills" role="tabpanel">
                        <div v-for="(skill, i) in activeGroup.items" :key="skill.name" class="skill" :style="{ '--i': i }">
                            <div class="skill-row">
                                <span>{{ skill.name }}</span>
                                <em>{{ skill.level }}%</em>
                            </div>
                            <div class="bar">
                                <i :style="{ width: `${skill.level}%` }"></i>
                            </div>
                        </div>
                    </div>
                </Transition>

                <div class="p-foot">
                    <span>Overall {{ activeGroup.title.toLowerCase() }} strength</span>
                    <strong>{{ average }}%</strong>
                </div>
            </div>
        </div>

        <ProcessTimeline />
    </section>
</template>

<style scoped>
.about {
    width: min(1160px, calc(100% - 40px));
    margin: 0 auto;
    padding: 60px 0 80px;
}

.layout {
    display: grid;
    grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.95fr);
    align-items: center;
    gap: clamp(32px, 5vw, 64px);
}

/* ---------- Copy ---------- */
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
}

.copy h2 {
    max-width: 20ch;
    margin: 16px 0 0;
    font-family: var(--font-display);
    font-size: clamp(1.9rem, 3.6vw, 2.9rem);
    font-weight: 800;
    line-height: 1.1;
    letter-spacing: -0.03em;
}

.copy p {
    max-width: 58ch;
    margin: 16px 0 0;
    color: var(--muted);
    line-height: 1.75;
}

.facts {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
    margin-top: 28px;
}

.fact {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 14px;
    border: 1px solid var(--line);
    border-radius: 16px;
    background: var(--glass);
    transition:
        border-color 0.3s,
        transform 0.35s var(--ease-spring);
}

.fact:hover {
    border-color: var(--accent-line);
    transform: translateY(-3px);
}

.fact-icon {
    display: grid;
    flex: 0 0 auto;
    width: 40px;
    height: 40px;
    place-items: center;
    border-radius: 12px;
    background: var(--accent-soft);
    color: var(--accent);
}

.fact small,
.fact strong {
    display: block;
}

.fact small {
    color: var(--muted);
    font-size: 0.74rem;
    font-weight: 600;
}

.fact strong {
    font-size: 0.95rem;
}

.actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px;
    margin-top: 30px;
}

.btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 7px 7px 7px 20px;
    border-radius: 15px;
    background: linear-gradient(135deg, var(--accent), var(--accent-strong));
    color: #fff;
    font-weight: 700;
    box-shadow: 0 14px 30px -14px var(--accent-glow);
    transition: transform 0.35s var(--ease-spring);
}

.btn-primary span {
    display: grid;
    width: 38px;
    height: 38px;
    place-items: center;
    border-radius: 11px;
    background: rgba(255, 255, 255, 0.2);
    transition: transform 0.4s var(--ease-spring);
}

.btn-primary:hover {
    transform: translateY(-3px);
}

.btn-primary:hover span {
    transform: rotate(45deg);
}

.btn-ghost {
    padding: 14px 20px;
    border: 1px solid var(--line-strong);
    border-radius: 15px;
    font-weight: 700;
    transition:
        border-color 0.25s,
        color 0.25s;
}

.btn-ghost:hover {
    border-color: var(--accent-line);
    color: var(--accent);
}

.signature {
    margin-left: 8px;
    color: var(--accent);
    font-family: 'Brush Script MT', 'Segoe Script', 'Snell Roundhand', cursive;
    font-size: 1.9rem;
    opacity: 0.85;
    transform: rotate(-6deg);
}

/* ---------- Profile card ---------- */
.profile {
    position: relative;
    padding: 24px;
    overflow: hidden;
    border: 1px solid var(--line);
    border-radius: 28px;
    background: var(--surface-solid);
    box-shadow: 0 40px 80px -40px rgba(9, 20, 16, 0.35);
}

.profile-glow {
    position: absolute;
    top: -30%;
    right: -20%;
    width: 70%;
    height: 60%;
    border-radius: 50%;
    background: radial-gradient(closest-side, var(--accent-soft), transparent);
    filter: blur(10px);
    pointer-events: none;
}

.p-head {
    position: relative;
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px;
    border-radius: 20px;
    background: linear-gradient(135deg, #0d2a20, #071510);
    color: #edf8f3;
}

.avatar {
    position: relative;
    flex: 0 0 auto;
    width: 52px;
    height: 52px;
}

.avatar img {
    width: 100%;
    height: 100%;
    border: 2px solid var(--accent);
    border-radius: 16px;
    object-fit: cover;
}

.online {
    position: absolute;
    right: -3px;
    bottom: -3px;
    width: 14px;
    height: 14px;
    border: 3px solid #0d2a20;
    border-radius: 50%;
    background: #22c55e;
}

.p-title small,
.p-title strong {
    display: block;
}

.p-title small {
    color: #a7b8b1;
    font-size: 0.78rem;
    font-weight: 600;
}

.p-title strong {
    font-family: var(--font-display);
    font-size: 1.2rem;
}

.p-icon {
    display: grid;
    width: 44px;
    height: 44px;
    margin-left: auto;
    place-items: center;
    border-radius: 13px;
    background: rgba(23, 168, 110, 0.2);
    color: #6ee1ad;
}

.highlights {
    position: relative;
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
    margin-top: 12px;
}

.hl {
    display: grid;
    gap: 10px;
    padding: 14px;
    border: 1px solid var(--line);
    border-radius: 16px;
    background: var(--surface-2);
    font-size: 0.84rem;
    font-weight: 700;
    transition:
        transform 0.35s var(--ease-spring),
        border-color 0.3s;
}

.hl svg {
    color: var(--accent);
}

.hl:hover {
    border-color: var(--accent-line);
    transform: translateY(-3px);
}

/* Tabs */
.tabs {
    position: relative;
    display: grid;
    grid-template-columns: repeat(var(--n), 1fr);
    margin-top: 18px;
    padding: 5px;
    border: 1px solid var(--line);
    border-radius: 14px;
    background: var(--surface-2);
}

.tab-indicator {
    position: absolute;
    top: 5px;
    bottom: 5px;
    left: 5px;
    width: calc((100% - 10px) / var(--n));
    border-radius: 10px;
    background: linear-gradient(135deg, var(--accent), var(--accent-strong));
    box-shadow: 0 8px 18px -8px var(--accent-glow);
    transform: translateX(calc(var(--t) * 100%));
    transition: transform 0.45s var(--ease-spring);
}

.tabs button {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 40px;
    border: 0;
    background: none;
    color: var(--muted);
    font: inherit;
    font-size: 0.86rem;
    font-weight: 700;
    cursor: pointer;
    transition: color 0.3s;
}

.tabs button.active {
    color: #fff;
}

/* Skills */
.skills {
    display: grid;
    gap: 14px;
    margin-top: 18px;
}

.skill-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 7px;
    font-size: 0.88rem;
    font-weight: 650;
}

.skill-row em {
    color: var(--accent-text);
    font-style: normal;
    font-weight: 750;
}

.bar {
    height: 8px;
    overflow: hidden;
    border-radius: 999px;
    background: var(--surface-2);
    box-shadow: inset 0 0 0 1px var(--line);
}

.bar i {
    position: relative;
    display: block;
    height: 100%;
    overflow: hidden;
    border-radius: inherit;
    background: linear-gradient(90deg, var(--accent-strong), var(--accent), var(--accent-2));
    animation: fill 1.1s var(--ease-out) both;
    animation-delay: calc(0.15s + var(--i) * 0.1s);
    animation-play-state: paused;
}

.bar i::after {
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.5), transparent);
    content: '';
    animation: shimmer 2.4s ease-in-out infinite;
}

.profile.is-revealed .bar i {
    animation-play-state: running;
}

.p-foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 20px;
    padding-top: 16px;
    border-top: 1px dashed var(--line-strong);
    color: var(--muted);
    font-size: 0.85rem;
    font-weight: 600;
}

.p-foot strong {
    color: var(--text);
    font-family: var(--font-display);
    font-size: 1.3rem;
}

.fade-slide-enter-active,
.fade-slide-leave-active {
    transition:
        opacity 0.25s,
        transform 0.3s var(--ease-out);
}

.fade-slide-enter-from {
    opacity: 0;
    transform: translateY(10px);
}

.fade-slide-leave-to {
    opacity: 0;
    transform: translateY(-10px);
}

@keyframes fill {
    from {
        width: 0;
    }
}

@keyframes shimmer {
    from {
        transform: translateX(-100%);
    }
    to {
        transform: translateX(100%);
    }
}

@media (max-width: 980px) {
    .layout {
        grid-template-columns: minmax(0, 1fr);
    }
}

@media (max-width: 640px) {
    .about {
        width: calc(100% - 32px);
        padding: 50px 0 60px;
    }

    .facts {
        grid-template-columns: 1fr;
    }

    .profile {
        padding: 16px;
    }

    .highlights {
        grid-template-columns: 1fr;
    }

    .hl {
        grid-template-columns: auto 1fr;
        align-items: center;
    }

    .tabs button svg {
        display: none;
    }

    .signature {
        display: none;
    }
}

@media (prefers-reduced-motion: reduce) {
    .bar i,
    .bar i::after {
        animation: none;
    }
}
</style>
