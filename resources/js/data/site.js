// Site content is rendered into the page by Laravel (window.__SITE__), merged from
// resources/content/defaults.json and whatever the admin panel has saved.
const content = window.__SITE__ ?? {};
const general = content.general ?? {};

export const brand = general.brand ?? {};
export const navItems = general.navItems ?? [];
export const socials = general.socials ?? [];

export const hero = content.hero ?? {};
export const showcase = content.showcase ?? { projects: [] };
export const services = content.services ?? { items: [], panel: { points: [], stats: [] } };
export const projects = content.projects ?? { items: [] };
export const about = content.about ?? {};
export const process = content.process ?? { steps: [] };
export const education = content.education ?? { enabled: false, items: [], certifications: [] };
export const testimonials = content.testimonials ?? { items: [], trust: [] };
export const contact = content.contact ?? { methods: [], projectTypes: [], budgets: [] };
export const footer = content.footer ?? { columns: [] };
