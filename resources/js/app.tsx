import '../css/app.css';
import './bootstrap';

import { createInertiaApp } from '@inertiajs/react';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createRoot, hydrateRoot } from 'react-dom/client';
import { QueryClient, QueryClientProvider } from '@tanstack/react-query';
import { useState } from 'react';

const appName = import.meta.env.VITE_APP_NAME || 'OpenSeller';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.tsx`,
            import.meta.glob('./Pages/**/*.tsx'),
        ),
    setup({ el, App, props }) {
        const root = createRoot(el);

        const AppWithProviders = () => {
            const [queryClient] = useState(() => new QueryClient());

            // Check for Arabic language to set RTL
            const lang = props.initialPage.props.auth?.user?.language || 'fr';
            if (lang === 'ar') {
                document.documentElement.dir = 'rtl';
                document.documentElement.lang = 'ar';
            } else {
                document.documentElement.dir = 'ltr';
                document.documentElement.lang = lang;
            }

            return (
                <QueryClientProvider client={queryClient}>
                    <App {...props} />
                </QueryClientProvider>
            );
        };

        if (import.meta.env.SSR) {
            hydrateRoot(el, <AppWithProviders />);
            return;
        }

        root.render(<AppWithProviders />);
    },
    progress: {
        color: '#22c55e',
    },
});
