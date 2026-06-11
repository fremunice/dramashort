import React, { useState, useEffect, useRef } from 'react';

interface Episode {
    episodeNumber?: number;
    number?: number;
    title?: string;
    episodeTitle?: string;
    locked?: boolean;
}

interface EpisodeNavProps {
    currentEpisode: number;
    totalEpisodes: number;
    episodes?: Episode[];
    onEpisodeChange: (ep: number) => void;
    platform: string;
    dramaId: string;
}

function getEpNum(ep: Episode | number): number {
    if (typeof ep === 'number') return ep;
    return ep.episodeNumber ?? ep.number ?? 0;
}

function getEpTitle(ep: Episode, num: number): string {
    return ep.episodeTitle || ep.title || `Episode ${num}`;
}

const EpisodeNav: React.FC<EpisodeNavProps> = ({
    currentEpisode,
    totalEpisodes,
    episodes,
    onEpisodeChange,
    platform,
    dramaId,
}) => {
    const [drawerOpen, setDrawerOpen] = useState(false);
    const [curEp, setCurEp] = useState(currentEpisode);
    const [totEp, setTotEp] = useState(totalEpisodes);
    const drawerRef = useRef<HTMLDivElement>(null);
    const backdropRef = useRef<HTMLDivElement>(null);

    // Sync with Alpine
    useEffect(() => {
        const handler = ((e: CustomEvent) => {
            setCurEp(e.detail.currentEpisode);
            const el = document.getElementById('react-watch-nav');
            if (el) {
                const t = parseInt(el.getAttribute('data-total-episodes') || '100', 10);
                setTotEp(t);
            }
        }) as EventListener;
        window.addEventListener('episode-update', handler);
        return () => window.removeEventListener('episode-update', handler);
    }, []);

    useEffect(() => {
        setCurEp(currentEpisode);
        setTotEp(totalEpisodes);
    }, [currentEpisode, totalEpisodes]);

    // Use direct DOM manipulation as a fallback to close drawer
    const closeDrawer = () => {
        setDrawerOpen(false);
    };

    const openDrawer = () => {
        setDrawerOpen(true);
    };

    const epList = episodes?.length
        ? episodes
        : Array.from({ length: totEp }, (_, i) => ({ number: i + 1 } as Episode));

    return (
        <>
            {/* Floating buttons */}
            <div className="absolute right-3 top-1/2 -translate-y-1/2 z-20 flex flex-col gap-2">
                <button
                    onClick={() => { if (curEp > 1) onEpisodeChange(curEp - 1); }}
                    disabled={curEp <= 1}
                    className="w-9 h-9 rounded-full bg-black/50 backdrop-blur-sm flex items-center justify-center text-white/70 hover:text-white hover:bg-black/70 transition-all disabled:opacity-30 disabled:cursor-not-allowed shadow-lg"
                    title="Previous Episode"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><polyline points="15 18 9 12 15 6" /></svg>
                </button>

                <button
                    onClick={openDrawer}
                    className="w-9 h-9 rounded-full bg-black/50 backdrop-blur-sm flex items-center justify-center text-white/70 hover:text-white hover:bg-black/70 transition-all shadow-lg"
                    title="Episode List"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><line x1="8" y1="6" x2="21" y2="6" /><line x1="8" y1="12" x2="21" y2="12" /><line x1="8" y1="18" x2="21" y2="18" /><line x1="3" y1="6" x2="3.01" y2="6" /><line x1="3" y1="12" x2="3.01" y2="12" /><line x1="3" y1="18" x2="3.01" y2="18" /></svg>
                </button>

                <button
                    onClick={() => { if (curEp < totEp) onEpisodeChange(curEp + 1); }}
                    disabled={curEp >= totEp}
                    className="w-9 h-9 rounded-full bg-black/50 backdrop-blur-sm flex items-center justify-center text-white/70 hover:text-white hover:bg-black/70 transition-all disabled:opacity-30 disabled:cursor-not-allowed shadow-lg"
                    title="Next Episode"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><polyline points="9 18 15 12 9 6" /></svg>
                </button>
            </div>

            {/* Drawer */}
            {drawerOpen && (
                <>
                    <div
                        ref={backdropRef}
                        onClick={closeDrawer}
                        className="fixed inset-0 z-30 bg-black/30"
                    />
                    <div
                        ref={drawerRef}
                        className="fixed right-0 top-0 bottom-0 z-40 w-72 max-w-[80vw] overflow-y-auto shadow-2xl border-l border-white/[0.06]"
                        style={{ background: 'linear-gradient(180deg, rgba(12,12,16,0.98), rgba(8,8,12,0.99))' }}
                    >
                        <div className="sticky top-0 z-10 flex items-center justify-between px-4 py-3 border-b border-white/[0.06]" style={{ background: 'rgba(12,12,16,0.95)' }}>
                            <h2 className="text-xs font-semibold uppercase tracking-wider text-white/50">Episodes</h2>
                            <button
                                id="drawer-close-btn"
                                onClick={closeDrawer}
                                className="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 transition-colors cursor-pointer flex items-center justify-center"
                                title="Close"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" className="text-white/60">
                                    <path d="M18 6 6 18M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <div className="p-3 space-y-1">
                            {epList.map((ep, i) => {
                                const num = getEpNum(ep) || i + 1;
                                const isActive = num === curEp;
                                const locked = ep.locked === true;
                                return (
                                    <button
                                        key={num}
                                        onClick={() => {
                                            if (!locked) {
                                                onEpisodeChange(num);
                                                closeDrawer();
                                            }
                                        }}
                                        disabled={locked}
                                        className={`w-full flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-200 text-left ${isActive ? 'bg-primary/20 ring-1 ring-primary/50' : locked ? 'opacity-30 cursor-not-allowed' : 'hover:bg-white/5'}`}
                                    >
                                        <div className={`w-8 h-8 shrink-0 rounded-md flex items-center justify-center text-xs font-bold ${isActive ? 'bg-primary text-white' : 'bg-white/10 text-white/50'}`}>{num}</div>
                                        <div className="min-w-0 flex-1">
                                            <p className={`text-sm font-medium truncate ${isActive ? 'text-white' : 'text-white/70'}`}>{getEpTitle(ep, num)}</p>
                                            <p className="text-[11px] text-white/40">{locked ? 'Terkunci' : `Episode ${num}`}</p>
                                        </div>
                                        {locked ? (
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" className="text-white/30 shrink-0"><rect x="3" y="11" width="18" height="11" rx="2" ry="2" /><path d="M7 11V7a5 5 0 0 1 10 0v4" /></svg>
                                        ) : isActive ? (
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor" className="text-primary shrink-0"><polygon points="5 3 19 12 5 21 5 3" /></svg>
                                        ) : null}
                                    </button>
                                );
                            })}
                        </div>
                    </div>
                </>
            )}
        </>
    );
};

export default EpisodeNav;
