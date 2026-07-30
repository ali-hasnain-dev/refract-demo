/// <reference types="vite/client" />
import '../css/app.css';

import React from 'react';
import { createRoot } from 'react-dom/client';
import { createInertiaApp } from '@inertiajs/react';

// User pages override vendor pages — create resources/js/Pages/Refract/Foo.tsx to customise any built-in page.
const userPages   = import.meta.glob('./Pages/**/*.tsx', { eager: false });
const vendorPages = import.meta.glob([
    '../../vendor/refract/panels/resources/js/pages/**/*.tsx',
    '../../vendor/refract/forms/resources/js/pages/**/*.tsx',
    '../../vendor/refract/widgets/resources/js/pages/**/*.tsx',
], { eager: false });

createInertiaApp({
    title: title => title || 'Admin',

    progress: { color: '#7c3aed', showSpinner: false },

    async resolve(name) {
        const userKey   = `./Pages/${name}.tsx`;
        const vendorKey = `../../vendor/refract/panels/resources/js/pages/${name}.tsx`;

        const loader = userPages[userKey] ?? vendorPages[vendorKey];

        if (!loader) {
            throw new Error(`[Refract] Page not found: "${name}". Create resources/js/Pages/${name}.tsx to add a custom page.`);
        }

        // eslint-disable-next-line @typescript-eslint/no-explicit-any
        return (await loader() as any).default;
    },

    setup({ el, App, props }) {
        createRoot(el).render(<App {...props} />);
    },
});
