import { createRoot } from 'react-dom/client';
import HashChainDemo from './islands/HashChainDemo.jsx';
import LiveStats from './islands/LiveStats.jsx';
import TrackerConsole from './islands/TrackerConsole.jsx';

/**
 * React islands: Blade renders a working no-JS fallback inside each
 * [data-react] element, and React replaces it with the interactive version.
 */
const components = { HashChainDemo, LiveStats, TrackerConsole };

function mountIslands() {
    document.querySelectorAll('[data-react]').forEach((el) => {
        const Component = components[el.dataset.react];
        if (!Component || el.dataset.reactMounted) return;

        let props = {};
        try {
            props = JSON.parse(el.dataset.props || '{}');
        } catch (error) {
            console.error('SiBersih: props tidak valid untuk', el.dataset.react, error);
            return;
        }

        el.dataset.reactMounted = 'true';
        el.replaceChildren();
        createRoot(el).render(<Component {...props} />);
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mountIslands, { once: true });
} else {
    mountIslands();
}
