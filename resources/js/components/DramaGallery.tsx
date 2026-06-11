import React, { useState, useEffect, useRef, useCallback } from 'react';
import { motion, AnimatePresence } from 'framer-motion';

// ─── Types ──────────────────────────────────────────────────────────────
interface Drama {
    id: string;
    title: string;
    cover: string;
    episodes?: number;
    exclusive?: boolean;
    provider?: string;
}

interface DramaGalleryProps {
    fetchDramas: (page: number) => Promise<Drama[]>;
    onDramaClick?: (drama: Drama) => void;
}

// ─── Skeleton Card ──────────────────────────────────────────────────────
const SkeletonCard: React.FC = () => (
    <div className="aspect-[2/3] rounded-lg bg-white/5 animate-pulse overflow-hidden">
        <div className="w-full h-full bg-gradient-to-b from-white/5 to-white/[0.02]" />
    </div>
);

// ─── Drama Card ─────────────────────────────────────────────────────────
const DramaCard: React.FC<{
    drama: Drama;
    index: number;
    onClick?: (drama: Drama) => void;
}> = ({ drama, index, onClick }) => (
    <motion.a
        href={`/detail/${drama.provider || 'dramabox'}/${drama.id}`}
        initial={{ opacity: 0, y: 20 }}
        animate={{ opacity: 1, y: 0 }}
        transition={{ duration: 0.35, delay: Math.min(index * 0.03, 0.3), ease: 'easeOut' }}
        whileHover={{ y: -6 }}
        onClick={(e) => {
            if (onClick) {
                e.preventDefault();
                onClick(drama);
            }
        }}
        className="group/card relative block cursor-pointer outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-[10px] bg-[#1a1a28] overflow-hidden transition-transform duration-300 hover:shadow-xl hover:shadow-black/50 border border-[#3a3a4a]"
    >
        {/* Cover image */}
        <div className="relative">
            <img
                src={drama.cover
                    ? `https://wsrv.nl/?url=${encodeURIComponent(drama.cover)}&w=400&output=webp&q=80`
                    : ''}
                alt={drama.title}
                loading="lazy"
                className="w-full aspect-[2/3] object-cover block bg-[#1a1a28] transition-all duration-300 group-hover/card:brightness-110"
                onError={(e) => { (e.target as HTMLImageElement).style.display = 'none'; }}
            />

            {/* Source badge - top left */}
            {drama.provider && (
                <span className="absolute top-[8px] left-[8px] z-10 text-xs font-bold tracking-[0.4px] px-[7px] py-[2px] rounded-[4px] text-primary border border-white/[0.08] uppercase"
                    style={{ background: 'rgba(0,0,0,0.7)', backdropFilter: 'blur(8px)' }}>
                    {({
                        dramabox: 'DramaBox', reelshort: 'ReelShort', shortmax: 'ShortMax',
                        netshort: 'NetShort', goodshort: 'GoodShort', dramawave: 'DramaWave',
                        flickreels: 'FlickReels', freereels: 'FreeReels', idrama: 'iDrama',
                        dramanova: 'DramaNova', starshort: 'StarShort', dramabite: 'DramaBite',
                        melolo: 'Melolo', pinedrama: 'PineDrama', moboreels: 'MoboReels',
                        flareflow: 'FlareFlow', stardusttv: 'StardustTV',
                    } as Record<string, string>)[drama.provider] || drama.provider}
                </span>
            )}

            {/* Exclusive badge */}
            {drama.exclusive && (
                <span className="absolute top-[8px] right-[8px] z-10 text-[9px] font-bold uppercase tracking-wider text-white px-[5px] py-[2px] rounded-[4px]"
                    style={{ background: 'linear-gradient(135deg, #e50914, #b20710)' }}>
                    Exclusive
                </span>
            )}

            {/* Episode badge - centered bottom of image */}
            {drama.episodes && drama.episodes > 0 && (
                <span className="absolute left-1/2 -translate-x-1/2 z-10 text-[10px] font-bold tracking-[0.5px] px-[8px] py-[2px] rounded-full whitespace-nowrap text-white"
                    style={{ background: 'rgba(0,0,0,0.75)', bottom: '46px' }}>
                    {drama.episodes} Eps
                </span>
            )}
        </div>

        {/* Card info - title */}
        <div className="px-[10px] pt-[10px] pb-[10px] relative"
            style={{ background: 'linear-gradient(to top, #5c4a2e 60%, #3d3020)' }}>
            <h3 className="text-[13px] md:text-[14px] font-semibold text-[#f0f0f5] overflow-hidden text-ellipsis whitespace-nowrap leading-[1.3]">
                {drama.title}
            </h3>
        </div>
    </motion.a>
);

// ─── Main Gallery Component ─────────────────────────────────────────────
const DramaGallery: React.FC<DramaGalleryProps> = ({
    fetchDramas,
    onDramaClick,

}) => {
    const [dramas, setDramas] = useState<Drama[]>([]);
    const [page, setPage] = useState(1);
    const [loading, setLoading] = useState(true);
    const [loadingMore, setLoadingMore] = useState(false);
    const [hasMore, setHasMore] = useState(true);
    const [error, setError] = useState<string | null>(null);
    const sentinelRef = useRef<HTMLDivElement>(null);

    // Grid: auto-fill with responsive min card width
    const gridCols = 'grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 2xl:grid-cols-7 gap-[14px]';

    // ── Load initial data ──────────────────────────────────────────────
    const loadInitial = useCallback(async () => {
        setLoading(true);
        setError(null);
        try {
            const items = await fetchDramas(1);
            setDramas(items);
            setHasMore(items.length >= 20);
        } catch (e) {
            setError('Failed to load dramas. Please try again.');
            console.error(e);
        } finally {
            setLoading(false);
        }
    }, [fetchDramas]);

    useEffect(() => {
        loadInitial();
    }, [loadInitial]);

    // ── Load more (pagination) ─────────────────────────────────────────
    const loadMore = useCallback(async () => {
        if (loadingMore || !hasMore) return;
        setLoadingMore(true);
        const nextPage = page + 1;
        try {
            const items = await fetchDramas(nextPage);
            if (items.length > 0) {
                setDramas((prev) => [...prev, ...items]);
                setPage(nextPage);
                setHasMore(items.length >= 20);
            } else {
                setHasMore(false);
            }
        } catch (e) {
            console.error(e);
            setHasMore(false);
        } finally {
            setLoadingMore(false);
        }
    }, [page, loadingMore, hasMore, fetchDramas]);

    // ── Infinite scroll via IntersectionObserver ───────────────────────
    useEffect(() => {
        if (!sentinelRef.current) return;
        const observer = new IntersectionObserver(
            (entries) => {
                if (entries[0].isIntersecting && hasMore && !loadingMore && !loading) {
                    loadMore();
                }
            },
            { rootMargin: '400px' },
        );
        observer.observe(sentinelRef.current);
        return () => observer.disconnect();
    }, [hasMore, loadingMore, loading, loadMore]);

    // ── Reset on fetchDramas change ────────────────────────────────────
    useEffect(() => {
        setDramas([]);
        setPage(1);
        setHasMore(true);
        loadInitial();
    }, [fetchDramas, loadInitial]);

    // ── Render ─────────────────────────────────────────────────────────
    return (
        <div className="w-full">
            {/* Error state */}
            {error && (
                <div className="flex flex-col items-center justify-center py-20 text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" className="text-red-500 mb-4">
                        <circle cx="12" cy="12" r="10" /><line x1="12" y1="8" x2="12" y2="12" /><line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                    <p className="text-neutral-400 text-sm mb-4">{error}</p>
                    <button
                        onClick={loadInitial}
                        className="px-5 py-2 rounded-full text-sm font-semibold bg-white/10 text-white hover:bg-white/20 transition-all"
                    >
                        Try Again
                    </button>
                </div>
            )}

            {/* Skeleton loading */}
            {loading && !error && (
                <div className={gridCols}>
                    {Array.from({ length: 12 }).map((_, i) => (
                        <SkeletonCard key={`skeleton-${i}`} />
                    ))}
                </div>
            )}

            {/* Drama grid */}
            {!loading && !error && (
                <>
                    <div className={gridCols}>
                        <AnimatePresence mode="popLayout">
                            {dramas.map((drama, index) => (
                                <DramaCard
                                    key={`${drama.provider || ''}-${drama.id}`}
                                    drama={drama}
                                    index={index}
                                    onClick={onDramaClick}
                                />
                            ))}
                        </AnimatePresence>
                    </div>

                    {/* Infinite scroll sentinel */}
                    {hasMore && (
                        <div ref={sentinelRef} className="w-full py-6 flex justify-center">
                            {loadingMore ? (
                                <div className="flex items-center gap-2 text-neutral-500 text-sm">
                                    <svg className="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none">
                                        <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4" />
                                        <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                                    </svg>
                                    Loading more...
                                </div>
                            ) : (
                                <button
                                    onClick={loadMore}
                                    className="px-5 py-2 rounded-full text-sm font-semibold bg-white/10 text-white/70 hover:bg-white/20 hover:text-white transition-all"
                                >
                                    Load More
                                </button>
                            )}
                        </div>
                    )}

                    {/* Empty state */}
                    {!hasMore && dramas.length === 0 && (
                        <div className="flex flex-col items-center justify-center py-20 text-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" className="text-neutral-600 mb-4">
                                <rect x="2" y="2" width="20" height="20" rx="2.18" ry="2.18" /><line x1="7" y1="2" x2="7" y2="22" /><line x1="17" y1="2" x2="17" y2="22" /><line x1="2" y1="12" x2="22" y2="12" /><line x1="2" y1="7" x2="7" y2="7" /><line x1="2" y1="17" x2="7" y2="17" /><line x1="17" y1="7" x2="22" y2="7" /><line x1="17" y1="17" x2="22" y2="17" />
                            </svg>
                            <p className="text-neutral-500 text-sm">No dramas found</p>
                        </div>
                    )}
                </>
            )}
        </div>
    );
};

export default DramaGallery;
