import React from 'react';
import { createRoot } from 'react-dom/client';
import DetailPage from './components/DetailPage';

function mountDetail() {
    const el = document.getElementById('react-detail-root');
    if (!el) return;

    const platform = el.getAttribute('data-platform') || '';
    const dramaId = el.getAttribute('data-drama-id') || '';

    const root = createRoot(el);
    root.render(<DetailPage platform={platform} dramaId={dramaId} />);

    // Store for potential unmount
    (window as any).__detailRoot = root;
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mountDetail);
} else {
    mountDetail();
}
