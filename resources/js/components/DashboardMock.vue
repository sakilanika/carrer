<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { Bell, Search } from '@lucide/vue';

const props = defineProps({
    color: { type: String, default: '#17a86e' },
    variant: { type: String, default: 'analytics' }, // analytics | booking | commerce
    title: { type: String, default: 'Dashboard' },
});

const kpis = {
    analytics: [
        { label: 'Revenue', value: '$48.2k', trend: '+12.4%' },
        { label: 'Active users', value: '2,318', trend: '+8.1%' },
        { label: 'MRR growth', value: '18.6%', trend: '+2.3%' },
    ],
    booking: [
        { label: 'Bookings', value: '128', trend: '+16' },
        { label: 'Pending', value: '36', trend: '-4' },
        { label: 'Show-up rate', value: '94%', trend: '+3%' },
    ],
    commerce: [
        { label: 'Orders', value: '1,204', trend: '+9.2%' },
        { label: 'Sales', value: '$9.8k', trend: '+14%' },
        { label: 'Customers', value: '312', trend: '+21' },
    ],
}[props.variant];

const booked = new Set([2, 4, 5, 9, 11, 12, 16, 18, 19, 23, 25, 26]);
const orders = [
    { status: 'Paid', tone: 'ok' },
    { status: 'Pending', tone: 'warn' },
    { status: 'Shipped', tone: 'info' },
    { status: 'Paid', tone: 'ok' },
];

const root = ref(null);
const live = ref(false);
let io;

onMounted(() => {
    io = new IntersectionObserver(
        ([entry]) => {
            if (entry.isIntersecting) {
                live.value = true;
                io.disconnect();
            }
        },
        { threshold: 0.3 },
    );
    io.observe(root.value);
});

onBeforeUnmount(() => io?.disconnect());
</script>

<template>
    <div ref="root" class="dash" :class="{ live }" :style="{ '--c': color }" aria-hidden="true">
        <aside class="side">
            <span class="logo"><i></i></span>
            <span v-for="n in 5" :key="n" class="nav" :class="{ on: n === 1 }"><i></i><b></b></span>
        </aside>

        <div class="main">
            <div class="top">
                <span class="search"><Search :size="11" /><b></b></span>
                <span class="top-right">
                    <Bell :size="13" />
                    <span class="avatar"></span>
                </span>
            </div>

            <span class="title">{{ title }}</span>

            <div class="kpis">
                <div v-for="(kpi, i) in kpis" :key="kpi.label" class="kpi" :style="{ '--i': i }">
                    <small>{{ kpi.label }}</small>
                    <strong>{{ kpi.value }}</strong>
                    <em :class="{ down: kpi.trend.startsWith('-') }">{{ kpi.trend }}</em>
                </div>
            </div>

            <!-- Analytics: area chart + donut -->
            <div v-if="variant === 'analytics'" class="panel split">
                <svg class="chart" viewBox="0 0 300 110" preserveAspectRatio="none">
                    <defs>
                        <linearGradient :id="`fill-${variant}`" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" :stop-color="color" stop-opacity="0.35" />
                            <stop offset="100%" :stop-color="color" stop-opacity="0" />
                        </linearGradient>
                    </defs>
                    <g class="gridlines">
                        <line v-for="y in [25, 55, 85]" :key="y" x1="0" x2="300" :y1="y" :y2="y" />
                    </g>
                    <path
                        class="area"
                        :fill="`url(#fill-${variant})`"
                        d="M0 92 C30 80 45 86 70 70 S115 40 140 52 S190 30 215 34 S260 14 300 10 L300 110 L0 110 Z"
                    />
                    <path
                        class="line"
                        d="M0 92 C30 80 45 86 70 70 S115 40 140 52 S190 30 215 34 S260 14 300 10"
                        pathLength="1"
                    />
                    <circle class="dot" cx="215" cy="34" r="4" />
                </svg>
                <div class="donut">
                    <svg viewBox="0 0 42 42">
                        <circle class="ring-bg" cx="21" cy="21" r="15.9" />
                        <circle class="ring" cx="21" cy="21" r="15.9" pathLength="100" />
                    </svg>
                    <strong>72%</strong>
                </div>
            </div>

            <!-- Booking: calendar -->
            <div v-else-if="variant === 'booking'" class="panel">
                <div class="cal-head"><b v-for="n in 7" :key="n"></b></div>
                <div class="cal">
                    <span
                        v-for="n in 28"
                        :key="n"
                        :class="{ booked: booked.has(n), today: n === 12 }"
                        :style="{ '--n': n }"
                    ></span>
                </div>
            </div>

            <!-- Commerce: orders table -->
            <div v-else class="panel table">
                <div v-for="(order, i) in orders" :key="i" class="row" :style="{ '--i': i }">
                    <span class="thumb"></span>
                    <span class="cell"><b></b><b class="short"></b></span>
                    <span class="pill" :class="order.tone">{{ order.status }}</span>
                    <span class="amount"></span>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.dash {
    --soft: color-mix(in srgb, var(--c) 14%, var(--surface-solid));
    --ln: color-mix(in srgb, var(--text) 10%, transparent);
    display: grid;
    grid-template-columns: 52px 1fr;
    height: 100%;
    background: var(--surface-solid);
    color: var(--text);
    font-size: 10px;
}

b,
i {
    display: block;
}

/* Sidebar */
.side {
    display: grid;
    align-content: start;
    justify-items: center;
    gap: 10px;
    padding: 14px 0;
    border-right: 1px solid var(--ln);
    background: var(--surface-2);
}

.logo {
    display: grid;
    width: 26px;
    height: 26px;
    margin-bottom: 8px;
    place-items: center;
    border-radius: 8px;
    background: var(--c);
}

.logo i {
    width: 10px;
    height: 10px;
    border-radius: 3px;
    background: rgba(255, 255, 255, 0.8);
}

.nav {
    display: grid;
    width: 30px;
    height: 30px;
    place-items: center;
    border-radius: 9px;
}

.nav i {
    width: 12px;
    height: 12px;
    border-radius: 4px;
    background: var(--ln);
}

.nav b {
    display: none;
}

.nav.on {
    background: var(--soft);
}

.nav.on i {
    background: var(--c);
}

/* Main */
.main {
    display: flex;
    flex-direction: column;
    gap: 12px;
    min-width: 0;
    padding: 14px 16px 16px;
}

.top {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.search {
    display: flex;
    align-items: center;
    gap: 6px;
    width: 45%;
    height: 24px;
    padding: 0 9px;
    border: 1px solid var(--ln);
    border-radius: 8px;
    color: var(--muted);
}

.search b {
    width: 50%;
    height: 5px;
    border-radius: 3px;
    background: var(--ln);
}

.top-right {
    display: flex;
    align-items: center;
    gap: 10px;
    color: var(--muted);
}

.avatar {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--c), color-mix(in srgb, var(--c) 40%, #fff));
}

.title {
    font-family: var(--font-display);
    font-size: 13px;
    font-weight: 750;
}

/* KPIs */
.kpis {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 8px;
}

.kpi {
    display: grid;
    gap: 2px;
    padding: 10px;
    border: 1px solid var(--ln);
    border-radius: 11px;
    background: var(--surface-solid);
    opacity: 0;
    transform: translateY(8px);
    transition:
        opacity 0.5s,
        transform 0.6s var(--ease-out);
    transition-delay: calc(0.2s + var(--i) * 0.1s);
}

.live .kpi {
    opacity: 1;
    transform: none;
}

.kpi small {
    overflow: hidden;
    color: var(--muted);
    font-weight: 600;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.kpi strong {
    font-family: var(--font-display);
    font-size: 15px;
    font-weight: 800;
}

.kpi em {
    width: fit-content;
    padding: 1px 6px;
    border-radius: 999px;
    background: color-mix(in srgb, #17a86e 15%, transparent);
    color: #17a86e;
    font-size: 9px;
    font-style: normal;
    font-weight: 700;
}

.kpi em.down {
    background: color-mix(in srgb, #ef4444 15%, transparent);
    color: #ef4444;
}

.panel {
    flex: 1;
    min-height: 0;
    padding: 12px;
    border: 1px solid var(--ln);
    border-radius: 12px;
}

/* Analytics */
.split {
    display: grid;
    grid-template-columns: 1fr 26%;
    align-items: center;
    gap: 12px;
}

.chart {
    width: 100%;
    height: 100%;
    min-height: 80px;
    overflow: visible;
}

.gridlines line {
    stroke: var(--ln);
    stroke-dasharray: 3 4;
}

.line {
    fill: none;
    stroke: var(--c);
    stroke-linecap: round;
    stroke-width: 2.5;
    stroke-dasharray: 1;
    stroke-dashoffset: 1;
    transition: stroke-dashoffset 1.6s var(--ease-out) 0.4s;
}

.area {
    opacity: 0;
    transition: opacity 1s 1s;
}

.dot {
    fill: var(--surface-solid);
    stroke: var(--c);
    stroke-width: 2.5;
    opacity: 0;
    transition: opacity 0.4s 1.6s;
}

.live .line {
    stroke-dashoffset: 0;
}

.live .area,
.live .dot {
    opacity: 1;
}

.live .dot {
    animation: pulse-dot 2s 2s infinite;
}

.donut {
    position: relative;
    display: grid;
    place-items: center;
}

.donut svg {
    width: 100%;
    transform: rotate(-90deg);
}

.ring-bg,
.ring {
    fill: none;
    stroke-width: 5;
}

.ring-bg {
    stroke: var(--ln);
}

.ring {
    stroke: var(--c);
    stroke-linecap: round;
    stroke-dasharray: 0 100;
    transition: stroke-dasharray 1.4s var(--ease-out) 0.6s;
}

.live .ring {
    stroke-dasharray: 72 100;
}

.donut strong {
    position: absolute;
    font-family: var(--font-display);
    font-size: 12px;
}

/* Booking calendar */
.cal-head,
.cal {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 5px;
}

.cal-head {
    margin-bottom: 6px;
}

.cal-head b {
    height: 5px;
    border-radius: 3px;
    background: var(--ln);
}

.cal span {
    aspect-ratio: 1.5;
    border-radius: 6px;
    background: var(--surface-2);
    border: 1px solid var(--ln);
}

.cal span.booked {
    border-color: transparent;
    background: var(--soft);
    box-shadow: inset 3px 0 0 var(--c);
    opacity: 0;
    transform: scale(0.6);
    transition:
        opacity 0.4s,
        transform 0.5s var(--ease-spring);
    transition-delay: calc(0.3s + var(--n) * 35ms);
}

.cal span.today {
    background: var(--c);
    box-shadow: 0 6px 14px -6px var(--c);
}

.live .cal span.booked {
    opacity: 1;
    transform: none;
}

/* Commerce table */
.table {
    display: grid;
    align-content: start;
    gap: 7px;
}

.row {
    display: grid;
    grid-template-columns: 22px 1fr auto 40px;
    align-items: center;
    gap: 10px;
    padding: 6px 8px;
    border-radius: 9px;
    background: var(--surface-2);
    opacity: 0;
    transform: translateX(-10px);
    transition:
        opacity 0.4s,
        transform 0.5s var(--ease-out);
    transition-delay: calc(0.3s + var(--i) * 0.12s);
}

.live .row {
    opacity: 1;
    transform: none;
}

.thumb {
    width: 22px;
    height: 22px;
    border-radius: 6px;
    background: linear-gradient(135deg, var(--c), color-mix(in srgb, var(--c) 40%, #fff));
}

.cell {
    display: grid;
    gap: 4px;
}

.cell b {
    width: 80%;
    height: 5px;
    border-radius: 3px;
    background: var(--ln);
}

.cell b.short {
    width: 50%;
}

.pill {
    padding: 2px 7px;
    border-radius: 999px;
    font-size: 8.5px;
    font-weight: 700;
}

.pill.ok {
    background: color-mix(in srgb, #17a86e 16%, transparent);
    color: #17a86e;
}

.pill.warn {
    background: color-mix(in srgb, #f59e0b 18%, transparent);
    color: #d97706;
}

.pill.info {
    background: color-mix(in srgb, #3b82f6 16%, transparent);
    color: #3b82f6;
}

.amount {
    height: 6px;
    border-radius: 3px;
    background: var(--text);
    opacity: 0.6;
}

@keyframes pulse-dot {
    50% {
        r: 6;
    }
}

@media (max-width: 640px) {
    .dash {
        grid-template-columns: 40px 1fr;
    }

    .main {
        padding: 10px;
        gap: 9px;
    }

    .kpi strong {
        font-size: 12px;
    }
}
</style>
