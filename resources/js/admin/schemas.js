// Editor schemas: one per content section (the `sections` table key).
// Each schema has cards (`groups`) of fields. A field `key` may be a dot path
// ("panel.title"). Field types: text, textarea, url, email, number, color,
// icon, icons, image, tags, list, toggle, select, group, repeater.

const cta = (key, label) => ({
    key,
    label,
    type: 'group',
    fields: [
        { key: 'label', label: 'Button text', type: 'text' },
        { key: 'href', label: 'Link', type: 'url', placeholder: '#contact or https://…' },
    ],
});

export const schemas = {
    general: {
        title: 'Brand & Navigation',
        icon: 'Globe',
        description: 'Your name, email, menu links and social profiles used across the whole site.',
        groups: [
            {
                title: 'Brand',
                fields: [
                    { key: 'brand.name', label: 'Full name', type: 'text' },
                    { key: 'brand.initials', label: 'Logo initials', type: 'text', max: 3 },
                    { key: 'brand.role', label: 'Role / title', type: 'text' },
                    { key: 'brand.email', label: 'Public email', type: 'email' },
                ],
            },
            {
                title: 'Menu links',
                description: '`target` is the section id: home, showcase, services, projects, about, contact.',
                fields: [
                    {
                        key: 'navItems',
                        type: 'repeater',
                        itemName: 'menu link',
                        itemLabel: 'label',
                        fields: [
                            { key: 'label', label: 'Label', type: 'text' },
                            {
                                key: 'target',
                                label: 'Section',
                                type: 'select',
                                options: ['home', 'showcase', 'services', 'projects', 'about', 'education', 'testimonials', 'contact'],
                            },
                            { key: 'icon', label: 'Icon', type: 'icon' },
                        ],
                    },
                ],
            },
            {
                title: 'Social profiles',
                description: 'Shown in the hero, contact panel and footer.',
                fields: [
                    {
                        key: 'socials',
                        type: 'repeater',
                        itemName: 'profile',
                        itemLabel: 'label',
                        fields: [
                            { key: 'label', label: 'Name', type: 'text' },
                            { key: 'icon', label: 'Icon', type: 'icon' },
                            { key: 'href', label: 'Profile URL', type: 'url', width: 'full' },
                        ],
                    },
                ],
            },
        ],
    },

    hero: {
        title: 'Hero',
        icon: 'Sparkles',
        description: 'The first screen visitors see.',
        groups: [
            {
                title: 'Headline',
                fields: [
                    { key: 'badge', label: 'Top badge', type: 'text', width: 'full' },
                    { key: 'titleStart', label: 'Title start', type: 'text' },
                    { key: 'titleHighlight', label: 'Highlighted words', type: 'text', help: 'Shown in the green gradient.' },
                    { key: 'titleEnd', label: 'Title end', type: 'text', width: 'full' },
                    { key: 'description', label: 'Intro paragraph', type: 'textarea' },
                ],
            },
            {
                title: 'Typing words',
                fields: [
                    { key: 'rotatingPrefix', label: 'Prefix', type: 'text' },
                    { key: 'rotatingWords', label: 'Words to type', type: 'tags', help: 'Press Enter after each word.' },
                ],
            },
            {
                title: 'Buttons',
                fields: [cta('primaryCta', 'Primary button'), cta('secondaryCta', 'Secondary button')],
            },
            {
                title: 'Photo & visuals',
                fields: [
                    { key: 'photo', label: 'Profile photo', type: 'image' },
                    { key: 'orbitIcons', label: 'Orbiting icons', type: 'icons' },
                    {
                        key: 'floatingCards',
                        label: 'Floating cards',
                        type: 'group',
                        fields: [
                            { key: 'status.title', label: 'Status title', type: 'text' },
                            { key: 'status.text', label: 'Status text', type: 'text' },
                            { key: 'projects.value', label: 'Projects number', type: 'text' },
                            { key: 'projects.text', label: 'Projects label', type: 'text' },
                        ],
                    },
                ],
            },
            {
                title: 'Stats & rating',
                fields: [
                    {
                        key: 'stats',
                        type: 'repeater',
                        itemName: 'stat',
                        itemLabel: 'label',
                        max: 4,
                        fields: [
                            { key: 'value', label: 'Number', type: 'number', min: 0 },
                            { key: 'suffix', label: 'Suffix', type: 'text', placeholder: '+ or %' },
                            { key: 'label', label: 'Label', type: 'text', width: 'full' },
                        ],
                    },
                    { key: 'rating.score', label: 'Rating score', type: 'text' },
                    { key: 'rating.text', label: 'Rating label', type: 'text' },
                ],
            },
            {
                title: 'Tech marquee',
                fields: [{ key: 'techStack', label: 'Technologies', type: 'tags' }],
            },
        ],
    },

    showcase: {
        title: 'Project Slider',
        icon: 'MonitorPlay',
        description: 'Front-page screenshots shown in the slider below the hero.',
        groups: [
            {
                title: 'Heading',
                fields: [
                    { key: 'kicker', label: 'Small label', type: 'text' },
                    { key: 'autoplay', label: 'Autoplay delay (ms)', type: 'number', min: 2000, step: 500 },
                    { key: 'title', label: 'Title', type: 'text', width: 'full' },
                    { key: 'description', label: 'Description', type: 'textarea' },
                ],
            },
            {
                title: 'Slides',
                description: 'Upload a full-page screenshot: tall images scroll on hover.',
                fields: [
                    {
                        key: 'projects',
                        type: 'repeater',
                        itemName: 'slide',
                        itemLabel: 'title',
                        itemImage: 'image',
                        fields: [
                            { key: 'title', label: 'Project name', type: 'text' },
                            { key: 'category', label: 'Category', type: 'text' },
                            { key: 'image', label: 'Front-page screenshot', type: 'image' },
                            { key: 'description', label: 'Short description', type: 'textarea' },
                            { key: 'url', label: 'Domain shown in browser bar', type: 'text', placeholder: 'example.com' },
                            { key: 'link', label: 'Live preview link', type: 'url' },
                            { key: 'color', label: 'Accent colour', type: 'color' },
                            { key: 'stack', label: 'Tech stack', type: 'tags' },
                        ],
                    },
                ],
            },
        ],
    },

    services: {
        title: 'Services',
        icon: 'Layers3',
        description: 'Service cards and the confidence panel.',
        groups: [
            {
                title: 'Heading',
                fields: [
                    { key: 'kicker', label: 'Small label', type: 'text' },
                    { key: 'icon', label: 'Label icon', type: 'icon' },
                    { key: 'title', label: 'Title', type: 'text', width: 'full' },
                    { key: 'description', label: 'Description', type: 'textarea' },
                ],
            },
            {
                title: 'Service cards',
                fields: [
                    {
                        key: 'items',
                        type: 'repeater',
                        itemName: 'service',
                        itemLabel: 'title',
                        fields: [
                            { key: 'title', label: 'Title', type: 'text' },
                            { key: 'tag', label: 'Tag', type: 'text' },
                            { key: 'icon', label: 'Icon', type: 'icon' },
                            { key: 'featured', label: 'Featured (large card)', type: 'toggle' },
                            { key: 'description', label: 'Description', type: 'textarea' },
                            { key: 'features', label: 'Features', type: 'tags' },
                        ],
                    },
                ],
            },
            {
                title: 'Confidence panel',
                fields: [
                    { key: 'panel.kicker', label: 'Small label', type: 'text' },
                    { key: 'panel.title', label: 'Title', type: 'text' },
                    { key: 'panel.description', label: 'Description', type: 'textarea' },
                    cta('panel.cta', 'Button'),
                    {
                        key: 'panel.points',
                        label: 'Delivery points',
                        type: 'repeater',
                        itemName: 'point',
                        itemLabel: 'label',
                        compact: true,
                        fields: [
                            { key: 'icon', label: 'Icon', type: 'icon' },
                            { key: 'label', label: 'Text', type: 'text' },
                        ],
                    },
                    {
                        key: 'panel.stats',
                        label: 'Stats',
                        type: 'repeater',
                        itemName: 'stat',
                        itemLabel: 'label',
                        compact: true,
                        fields: [
                            { key: 'value', label: 'Value', type: 'text' },
                            { key: 'label', label: 'Label', type: 'text' },
                        ],
                    },
                ],
            },
        ],
    },

    projects: {
        title: 'Case Studies',
        icon: 'FolderKanban',
        description: 'The stacked case-study cards.',
        groups: [
            {
                title: 'Heading',
                fields: [
                    { key: 'kicker', label: 'Small label', type: 'text' },
                    { key: 'icon', label: 'Label icon', type: 'icon' },
                    { key: 'title', label: 'Title', type: 'text', width: 'full' },
                    { key: 'description', label: 'Description', type: 'textarea' },
                ],
            },
            {
                title: 'Case studies',
                fields: [
                    {
                        key: 'items',
                        type: 'repeater',
                        itemName: 'case study',
                        itemLabel: 'title',
                        itemImage: 'image',
                        fields: [
                            { key: 'title', label: 'Title', type: 'text' },
                            { key: 'category', label: 'Category', type: 'text' },
                            { key: 'icon', label: 'Category icon', type: 'icon' },
                            { key: 'color', label: 'Accent colour', type: 'color' },
                            { key: 'description', label: 'Description', type: 'textarea' },
                            {
                                key: 'variant',
                                label: 'Preview style (when no screenshot)',
                                type: 'select',
                                options: ['analytics', 'booking', 'commerce'],
                            },
                            { key: 'link', label: 'Case study link', type: 'url' },
                            { key: 'image', label: 'Screenshot (optional)', type: 'image' },
                            {
                                key: 'metrics',
                                label: 'Key numbers',
                                type: 'repeater',
                                itemName: 'number',
                                itemLabel: 'label',
                                compact: true,
                                max: 3,
                                fields: [
                                    { key: 'value', label: 'Value', type: 'text' },
                                    { key: 'label', label: 'Label', type: 'text' },
                                ],
                            },
                            { key: 'results', label: 'Results', type: 'tags' },
                            { key: 'stack', label: 'Tech stack', type: 'tags' },
                        ],
                    },
                ],
            },
            {
                title: 'Bottom call-to-action',
                fields: [
                    { key: 'cta.text', label: 'Text', type: 'text' },
                    { key: 'cta.label', label: 'Button text', type: 'text' },
                    { key: 'cta.href', label: 'Button link', type: 'url' },
                ],
            },
        ],
    },

    about: {
        title: 'About',
        icon: 'UserRound',
        description: 'Your story, quick facts and the skills card.',
        groups: [
            {
                title: 'Story',
                fields: [
                    { key: 'kicker', label: 'Small label', type: 'text' },
                    { key: 'signature', label: 'Signature', type: 'text' },
                    { key: 'title', label: 'Title', type: 'text', width: 'full' },
                    { key: 'paragraphs', label: 'Paragraphs', type: 'list' },
                    cta('primaryCta', 'Primary button'),
                    cta('secondaryCta', 'Secondary button'),
                ],
            },
            {
                title: 'Quick facts',
                fields: [
                    {
                        key: 'facts',
                        type: 'repeater',
                        itemName: 'fact',
                        itemLabel: 'label',
                        compact: true,
                        fields: [
                            { key: 'icon', label: 'Icon', type: 'icon' },
                            { key: 'label', label: 'Label', type: 'text' },
                            { key: 'value', label: 'Value', type: 'text' },
                        ],
                    },
                ],
            },
            {
                title: 'Profile card',
                fields: [
                    { key: 'profile.photo', label: 'Avatar photo', type: 'image' },
                    { key: 'profile.title', label: 'Card label', type: 'text' },
                    { key: 'profile.subtitle', label: 'Card title', type: 'text' },
                    {
                        key: 'profile.highlights',
                        label: 'Highlights',
                        type: 'repeater',
                        itemName: 'highlight',
                        itemLabel: 'label',
                        compact: true,
                        max: 3,
                        fields: [
                            { key: 'icon', label: 'Icon', type: 'icon' },
                            { key: 'label', label: 'Text', type: 'text' },
                        ],
                    },
                    {
                        key: 'profile.skillGroups',
                        label: 'Skill tabs',
                        type: 'repeater',
                        itemName: 'tab',
                        itemLabel: 'title',
                        fields: [
                            { key: 'title', label: 'Tab name', type: 'text' },
                            { key: 'icon', label: 'Icon', type: 'icon' },
                            {
                                key: 'items',
                                label: 'Skills',
                                type: 'repeater',
                                itemName: 'skill',
                                itemLabel: 'name',
                                compact: true,
                                fields: [
                                    { key: 'name', label: 'Skill', type: 'text' },
                                    { key: 'level', label: 'Level (0–100)', type: 'number', min: 0, max: 100 },
                                ],
                            },
                        ],
                    },
                ],
            },
        ],
    },

    process: {
        title: 'Work Process',
        icon: 'Workflow',
        description: 'The 4-step timeline in the About section.',
        groups: [
            {
                title: 'Heading',
                fields: [
                    { key: 'kicker', label: 'Small label', type: 'text' },
                    { key: 'icon', label: 'Label icon', type: 'icon' },
                    { key: 'title', label: 'Title', type: 'text', width: 'full' },
                    { key: 'description', label: 'Description', type: 'textarea' },
                ],
            },
            {
                title: 'Steps',
                fields: [
                    {
                        key: 'steps',
                        type: 'repeater',
                        itemName: 'step',
                        itemLabel: 'title',
                        fields: [
                            { key: 'title', label: 'Title', type: 'text' },
                            { key: 'icon', label: 'Icon', type: 'icon' },
                            { key: 'text', label: 'Description', type: 'textarea' },
                        ],
                    },
                ],
            },
        ],
    },

    education: {
        title: 'Education',
        icon: 'GraduationCap',
        description: 'Degrees (BSc, HSC, SSC…) and certifications. Turn the whole section off if you prefer.',
        groups: [
            {
                title: 'Section',
                fields: [
                    { key: 'enabled', label: 'Show the education section on the website', type: 'toggle', width: 'full' },
                    { key: 'kicker', label: 'Small label', type: 'text' },
                    { key: 'icon', label: 'Label icon', type: 'icon' },
                    { key: 'title', label: 'Title', type: 'text', width: 'full' },
                    { key: 'description', label: 'Description', type: 'textarea' },
                ],
            },
            {
                title: 'Degrees',
                description: 'Most recent first. Remove SSC/HSC if you only want to show your degree.',
                fields: [
                    {
                        key: 'items',
                        type: 'repeater',
                        itemName: 'degree',
                        itemLabel: 'degree',
                        fields: [
                            { key: 'degree', label: 'Degree / certificate', type: 'text', placeholder: 'BSc in Computer Science & Engineering' },
                            { key: 'icon', label: 'Icon', type: 'icon' },
                            { key: 'institution', label: 'Institution', type: 'text' },
                            { key: 'location', label: 'Location', type: 'text' },
                            { key: 'period', label: 'Years', type: 'text', placeholder: '2019 – 2023' },
                            { key: 'result', label: 'Result (optional)', type: 'text', placeholder: 'CGPA 3.60 / 4.00' },
                            { key: 'description', label: 'Short note (optional)', type: 'textarea' },
                        ],
                    },
                ],
            },
            {
                title: 'Certifications & courses',
                fields: [
                    { key: 'certificationsTitle', label: 'Card title', type: 'text' },
                    { key: 'quote', label: 'Quote at the bottom', type: 'text' },
                    {
                        key: 'certifications',
                        type: 'repeater',
                        itemName: 'certification',
                        itemLabel: 'title',
                        fields: [
                            { key: 'title', label: 'Name', type: 'text' },
                            { key: 'issuer', label: 'Issuer / platform', type: 'text' },
                            { key: 'year', label: 'Year', type: 'text' },
                            { key: 'link', label: 'Certificate link (optional)', type: 'url' },
                        ],
                    },
                ],
            },
        ],
    },

    testimonials: {
        title: 'Testimonials',
        icon: 'Star',
        description: 'Client reviews, rating summary and trust cards.',
        groups: [
            {
                title: 'Heading',
                fields: [
                    { key: 'kicker', label: 'Small label', type: 'text' },
                    { key: 'autoplay', label: 'Autoplay delay (ms)', type: 'number', min: 2000, step: 500 },
                    { key: 'title', label: 'Title', type: 'text', width: 'full' },
                    { key: 'description', label: 'Description', type: 'textarea' },
                ],
            },
            {
                title: 'Rating summary',
                fields: [
                    { key: 'rating.score', label: 'Score', type: 'text' },
                    { key: 'rating.label', label: 'Label', type: 'text' },
                    { key: 'rating.note', label: 'Note', type: 'text', width: 'full' },
                ],
            },
            {
                title: 'Reviews',
                fields: [
                    {
                        key: 'items',
                        type: 'repeater',
                        itemName: 'review',
                        itemLabel: 'name',
                        itemImage: 'avatar',
                        fields: [
                            { key: 'name', label: 'Client name', type: 'text' },
                            { key: 'role', label: 'Role / company', type: 'text' },
                            { key: 'project', label: 'Project', type: 'text' },
                            { key: 'rating', label: 'Stars (1–5)', type: 'number', min: 1, max: 5 },
                            { key: 'quote', label: 'Review', type: 'textarea' },
                            { key: 'avatar', label: 'Photo (optional)', type: 'image' },
                            { key: 'color', label: 'Accent colour', type: 'color' },
                        ],
                    },
                ],
            },
            {
                title: 'Trust cards',
                fields: [
                    {
                        key: 'trust',
                        type: 'repeater',
                        itemName: 'card',
                        itemLabel: 'title',
                        compact: true,
                        fields: [
                            { key: 'icon', label: 'Icon', type: 'icon' },
                            { key: 'title', label: 'Title', type: 'text' },
                            { key: 'text', label: 'Text', type: 'textarea' },
                        ],
                    },
                ],
            },
        ],
    },

    contact: {
        title: 'Contact',
        icon: 'Send',
        description: 'Contact details and the options in the contact form.',
        groups: [
            {
                title: 'Heading',
                fields: [
                    { key: 'kicker', label: 'Small label', type: 'text' },
                    { key: 'recipient', label: 'Fallback email', type: 'email', help: 'Used if the form cannot reach the server.' },
                    { key: 'title', label: 'Title', type: 'text', width: 'full' },
                    { key: 'description', label: 'Description', type: 'textarea' },
                    { key: 'availability.text', label: 'Availability status', type: 'text' },
                    { key: 'availability.note', label: 'Availability note', type: 'text' },
                ],
            },
            {
                title: 'Contact methods',
                fields: [
                    {
                        key: 'methods',
                        type: 'repeater',
                        itemName: 'method',
                        itemLabel: 'label',
                        fields: [
                            { key: 'label', label: 'Label', type: 'text' },
                            { key: 'icon', label: 'Icon', type: 'icon' },
                            { key: 'value', label: 'Displayed value', type: 'text' },
                            { key: 'href', label: 'Link', type: 'url', placeholder: 'mailto:… / tel:… / leave empty' },
                            { key: 'copy', label: 'Show copy button', type: 'toggle' },
                        ],
                    },
                ],
            },
            {
                title: 'Form options',
                fields: [
                    {
                        key: 'projectTypes',
                        label: 'Project types',
                        type: 'repeater',
                        itemName: 'type',
                        itemLabel: 'label',
                        compact: true,
                        fields: [
                            { key: 'icon', label: 'Icon', type: 'icon' },
                            { key: 'label', label: 'Label', type: 'text' },
                        ],
                    },
                    { key: 'budgets', label: 'Budget options', type: 'tags' },
                    { key: 'messageLimit', label: 'Max message length', type: 'number', min: 100, max: 5000, step: 100 },
                ],
            },
        ],
    },

    footer: {
        title: 'Footer',
        icon: 'PanelBottom',
        description: 'Footer banner, link columns and copyright.',
        groups: [
            {
                title: 'Call-to-action banner',
                fields: [
                    { key: 'ctaKicker', label: 'Small label', type: 'text' },
                    { key: 'ctaTitle', label: 'Title', type: 'text' },
                    cta('ctaButton', 'Button'),
                ],
            },
            {
                title: 'Content',
                fields: [
                    { key: 'about', label: 'Short bio', type: 'textarea' },
                    { key: 'copyright', label: 'Copyright text', type: 'text', help: 'The year is added automatically.' },
                    { key: 'madeWith', label: 'Made-with text', type: 'text' },
                ],
            },
            {
                title: 'Link columns',
                fields: [
                    {
                        key: 'columns',
                        type: 'repeater',
                        itemName: 'column',
                        itemLabel: 'title',
                        fields: [
                            { key: 'title', label: 'Column title', type: 'text', width: 'full' },
                            {
                                key: 'links',
                                label: 'Links',
                                type: 'repeater',
                                itemName: 'link',
                                itemLabel: 'label',
                                compact: true,
                                fields: [
                                    { key: 'label', label: 'Label', type: 'text' },
                                    { key: 'href', label: 'Link', type: 'url' },
                                ],
                            },
                        ],
                    },
                ],
            },
        ],
    },

    seo: {
        title: 'SEO & Sharing',
        icon: 'Search',
        description: 'How your site appears on Google and when shared on Facebook, LinkedIn, WhatsApp or X.',
        groups: [
            {
                title: 'Search engines',
                fields: [
                    { key: 'title', label: 'Page title', type: 'text', width: 'full', max: 70, help: 'Shown as the Google headline and browser tab. Keep it under ~60 characters.' },
                    { key: 'description', label: 'Meta description', type: 'textarea', help: 'Shown under the title on Google. Aim for 140–160 characters.' },
                    { key: 'keywords', label: 'Keywords', type: 'tags' },
                    { key: 'siteUrl', label: 'Website URL', type: 'url', placeholder: 'https://yourdomain.com', help: 'Your live domain. Used for canonical links, the sitemap and share links.' },
                    { key: 'indexable', label: 'Allow search engines to index the site', type: 'toggle' },
                ],
            },
            {
                title: 'Social sharing',
                description: 'Recommended image size: 1200 × 630 px.',
                fields: [
                    { key: 'ogImage', label: 'Share image (Open Graph)', type: 'image' },
                    { key: 'ogImageAlt', label: 'Image description', type: 'text', width: 'full' },
                    { key: 'twitter', label: 'X / Twitter username', type: 'text', placeholder: '@username' },
                    { key: 'locale', label: 'Locale', type: 'select', options: ['en_US', 'en_GB', 'bn_BD'] },
                ],
            },
        ],
    },
};

export const sectionOrder = Object.keys(schemas);

/* ---------- Path + default helpers ---------- */
export const getPath = (obj, path) => path.split('.').reduce((acc, k) => (acc == null ? undefined : acc[k]), obj);

export const setPath = (obj, path, value) => {
    const keys = path.split('.');
    const last = keys.pop();
    const target = keys.reduce((acc, k) => {
        if (acc[k] == null || typeof acc[k] !== 'object') acc[k] = {};
        return acc[k];
    }, obj);
    target[last] = value;
};

export const emptyValue = (field) => {
    switch (field.type) {
        case 'number':
            return field.min ?? 0;
        case 'toggle':
            return false;
        case 'tags':
        case 'icons':
        case 'list':
        case 'repeater':
            return [];
        case 'color':
            return '#17a86e';
        case 'icon':
            return 'Sparkles';
        case 'select':
            return field.options?.[0] ?? '';
        case 'group':
            return emptyItem(field.fields);
        default:
            return '';
    }
};

export const emptyItem = (fields) => {
    const item = {};
    fields.forEach((f) => setPath(item, f.key, emptyValue(f)));
    return item;
};
