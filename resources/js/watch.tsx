import React from 'react';
import { createRoot } from 'react-dom/client';
import EpisodeNav from './components/EpisodeNav';

function mountWatch() {
    const el = document.getElementById('react-watch-nav');
    if (!el) return;

    const platform = el.getAttribute('data-platform') || '';
    const dramaId = el.getAttribute('data-drama-id') || '';
    const initialEp = parseInt(el.getAttribute('data-episode') || '1', 10);
    const totalEps = parseInt(el.getAttribute('data-total-episodes') || '100', 10);

    const root = createRoot(el);

    const handleEpisodeChange = (ep: number) => {
        window.history.pushState({}, '', `?ep=${ep}`);
        window.dispatchEvent(new CustomEvent('episode-change', { detail: { ep } }));
    };

    root.render(
        <EpisodeNav
            currentEpisode={initialEp}
            totalEpisodes={totalEps}
            onEpisodeChange={handleEpisodeChange}
            platform={platform}
            dramaId={dramaId}
        />
    );
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mountWatch);
} else {
    mountWatch();
}
