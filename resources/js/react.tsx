import React from 'react';
import { createRoot, Root } from 'react-dom/client';
import DramaGallery from './components/DramaGallery';

// Mount point identifier
const MOUNT_ATTR = 'data-react-gallery';

// Track roots for re-mounting
const roots = new Map<Element, Root>();

// Initialize all gallery mount points
function mountGalleries() {
    document.querySelectorAll(`[${MOUNT_ATTR}]`).forEach((el) => {
        // Unmount existing root if present
        if (roots.has(el)) {
            roots.get(el)!.unmount();
        }

        const props = JSON.parse(el.getAttribute(MOUNT_ATTR) || '{}');
        const root = createRoot(el);
        roots.set(el, root);

        // Build fetch function from endpoint config
        const fetchDramas = async (page: number) => {
            const endpoint = props.endpoint || '/api/dramabox/trending';
            const res = await fetch(`${endpoint}?page=${page}`);
            if (!res.ok) return [];
            const json = await res.json();
            const items = json.items || json.data || json || [];
            return (Array.isArray(items) ? items : []).map((item: any) => ({
                id: item.id || item.dramaId || item.bookId || '',
                title: item.title || item.bookName || 'Untitled',
                cover: item.cover || item.posterImg || item.coverUrl || '',
                episodes: item.episodes ?? item.totalEpisodes ?? item.chapterCount ?? 0,
                exclusive: item.exclusive ?? false,
                provider: props.provider || item.provider || 'dramabox',
                description: item.description || item.synopsis || '',
                genre: item.categoryNames || item.genres || [],
            }));
        };

        root.render(<DramaGallery fetchDramas={fetchDramas} />);
    });
}

// Expose for Alpine.js to trigger re-mount on platform switch
(window as any).__mountGalleries = mountGalleries;

// Mount on DOM ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mountGalleries);
} else {
    mountGalleries();
}
