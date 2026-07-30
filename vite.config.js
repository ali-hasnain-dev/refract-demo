import { defineConfig } from 'vite';
import { existsSync, statSync } from 'fs';
import path from 'path';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';
import tailwindcss from '@tailwindcss/vite';

// Use symlink paths (not realpathSync) so bare-module imports resolve from project node_modules.
const vendor = path.resolve(__dirname, 'vendor/refract');
const panelsJs        = path.join(vendor, 'panels/resources/js');
const formsJs         = path.join(vendor, 'forms/resources/js');
const tablesJs        = path.join(vendor, 'tables/resources/js');
const supportJs       = path.join(vendor, 'support/resources/js');
const uiReactJs       = path.join(vendor, 'ui-react/resources/js');
const widgetsJs       = path.join(vendor, 'widgets/resources/js');
const infolistsJs     = path.join(vendor, 'infolists/resources/js');
const notificationsJs = path.join(vendor, 'notifications/resources/js');
// @refract/client and @refract/protocol are framework-agnostic TS-only
// packages (no React) — their entry lives under src/, not resources/js/.
const clientJs   = path.join(vendor, 'client/src');
const protocolJs = path.join(vendor, 'protocol/src');

const allVendorPackages = [panelsJs, formsJs, tablesJs, supportJs, uiReactJs, widgetsJs, infolistsJs, notificationsJs, clientJs, protocolJs];

const crossPackageMap = [
    [panelsJs, 'components/form',    path.join(formsJs,   'components/form')],
    [panelsJs, 'components/fields',  path.join(formsJs,   'components/fields')],
    [panelsJs, 'components/ui',      path.join(supportJs, 'components')],
    [panelsJs, 'components/table',   path.join(tablesJs,  'components')],
    [panelsJs, 'components/widgets', path.join(widgetsJs, 'components')],
    [panelsJs, 'types',              path.join(supportJs, 'types')],
    [panelsJs, 'lib',                path.join(supportJs, 'lib')],
    [tablesJs, 'ui',                 path.join(supportJs, 'components')],
    [widgetsJs, 'types',             path.join(supportJs, 'types')],
    [widgetsJs, 'lib',               path.join(supportJs, 'lib')],
    [infolistsJs, 'types',           path.join(supportJs, 'types')],
    [infolistsJs, 'lib',             path.join(supportJs, 'lib')],
];

function resolveFile(base) {
    // existsSync() is true for directories too — only accept it as-is when it's
    // actually a file, otherwise fall through to the index.* lookup below.
    if (existsSync(base) && statSync(base).isFile()) return base;
    for (const ext of ['.tsx', '.ts', '.js', '/index.tsx', '/index.ts', '/index.js']) {
        if (existsSync(base + ext)) return base + ext;
    }
    return null;
}

// Vendor source also uses bare `@refract/x` imports directly (not just
// relative cross-package imports), e.g. panels' components/ui/Card.tsx does
// `import { Card } from '@refract/support'`. These aren't real npm
// packages — resolve them straight to each vendor package's entry file.
const bareVendorMap = {
    '@refract/support':       supportJs,
    '@refract/ui-react':      uiReactJs,
    '@refract/forms':         formsJs,
    '@refract/tables':        tablesJs,
    '@refract/widgets':       widgetsJs,
    '@refract/infolists':     infolistsJs,
    '@refract/notifications': notificationsJs,
    '@refract/client':        clientJs,
    '@refract/protocol':      protocolJs,
};

const refractResolve = {
    name: 'refract-cross-package-resolve',
    resolveId(id, importer) {
        if (Object.prototype.hasOwnProperty.call(bareVendorMap, id)) {
            return resolveFile(bareVendorMap[id]);
        }

        if (!importer) return null;
        if (!id.startsWith('.')) return null;
        if (!allVendorPackages.some(pkg => importer.startsWith(pkg))) return null;

        const abs = path.resolve(path.dirname(importer), id);

        for (const [pkgBase, subPath, target] of crossPackageMap) {
            if (!importer.startsWith(pkgBase)) continue;
            const from = path.join(pkgBase, subPath);
            if (abs === from || abs.startsWith(from + '/') || abs.startsWith(from + path.sep)) {
                return resolveFile(abs.replace(from, target));
            }
        }

        return resolveFile(abs);
    },
};

export default defineConfig({
    plugins: [
        refractResolve,
        react(),
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.tsx'],
            refresh: true,
        }),
        tailwindcss(),
    ],

    resolve: {
        // Keep symlink paths so bare-module imports (react, lucide-react, etc.)
        // resolve via node_modules in the project root, not via real vendor paths.
        preserveSymlinks: true,
    },

    server: {
        watch: {
            ignored: [
                '**/storage/framework/views/**',
                // Defensive: `vendor/refract/*` are path-repo symlinks straight into
                // the refract monorepo checkout. None of those packages' own
                // vendor/node_modules/.git dirs (PHP test deps, JS tooling, etc.)
                // should ever be watched — if one of those trees is huge, chokidar
                // can blow past the OS's inotify watch limit (ENOSPC) and crash the
                // whole dev server silently, which looks exactly like "changes
                // aren't applying".
                '**/vendor/refract/**/vendor/**',
                '**/vendor/refract/**/node_modules/**',
                '**/vendor/refract/**/.git/**',
                // The app's OWN Composer vendor tree (laravel/framework, nesbot/carbon,
                // etc.) has nothing Vite needs to react to, but nothing excluded it
                // either — on a big dependency tree that alone can blow the OS's
                // inotify watch limit (ENOSPC), crashing the dev server on startup.
                // Exclude all of vendor/ *except* vendor/refract/ (which must stay
                // watched — that's the live-reload path for monorepo package edits).
                (filePath) => filePath.includes(`${path.sep}vendor${path.sep}`) && !filePath.includes(`${path.sep}vendor${path.sep}refract${path.sep}`),
            ],
        },
    },
});
