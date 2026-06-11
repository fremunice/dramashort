import React, { useEffect, useCallback } from 'react';
import { motion, AnimatePresence } from 'framer-motion';

// ─── Types ──────────────────────────────────────────────────────────────
interface Drama {
    id: string;
    title: string;
    cover: string;
    episodes?: number;
    exclusive?: boolean;
    provider?: string;
    description?: string;
    genre?: string[];
}

interface DramaModalProps {
    drama: Drama | null;
    open: boolean;
    onClose: () => void;
    onWatch?: (drama: Drama, episode?: number) => void;
}

// ─── Overlay ────────────────────────────────────────────────────────────
const Overlay: React.FC<{ onClick: () => void }> = ({ onClick }) => (
    <motion.div
        initial={{ opacity: 0 }}
        animate={{ opacity: 1 }}
        exit={{ opacity: 0 }}
        transition={{ duration: 0.2 }}
        onClick={onClick}
        className="fixed inset-0 z-50 bg-black/70 backdrop-blur-sm"
    />
);

// ─── Episode Button ─────────────────────────────────────────────────────
const EpisodeBtn: React.FC<{
    num: number;
    selected?: boolean;
    onClick: () => void;
}> = ({ num, selected, onClick }) => (
    <motion.button
        whileHover={{ scale: 1.05, y: -2 }}
        whileTap={{ scale: 0.95 }}
        onClick={onClick}
        className={`w-10 h-10 rounded-lg flex items-center justify-center text-xs font-semibold transition-all duration-200 ${selected
                ? 'bg-primary text-white shadow-lg shadow-primary/30'
                : 'bg-white/5 text-white/60 hover:bg-white/10 hover:text-white hover:shadow-md'
            }`}
    >
        {num}
    </motion.button>
);

// ─── Modal ──────────────────────────────────────────────────────────────
const DramaModal: React.FC<DramaModalProps> = ({ drama, open, onClose, onWatch }) => {
    // Close on Escape
    const handleKeyDown = useCallback(
        (e: KeyboardEvent) => {
            if (e.key === 'Escape') onClose();
        },
        [onClose],
    );

    useEffect(() => {
        if (open) document.addEventListener('keydown', handleKeyDown);
        return () => document.removeEventListener('keydown', handleKeyDown);
    }, [open, handleKeyDown]);

    // Lock body scroll when open
    useEffect(() => {
        if (open) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
        return () => { document.body.style.overflow = ''; };
    }, [open]);

    return (
        <AnimatePresence>
            {open && drama && (
                <>
                    {/* Backdrop */}
                    <Overlay onClick={onClose} />

                    {/* Modal */}
                    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 pointer-events-none">
                        <motion.div
                            initial={{ opacity: 0, scale: 0.92, y: 30 }}
                            animate={{ opacity: 1, scale: 1, y: 0 }}
                            exit={{ opacity: 0, scale: 0.92, y: 20 }}
                            transition={{ type: 'spring', damping: 28, stiffness: 300 }}
                            onClick={(e) => e.stopPropagation()}
                            className="pointer-events-auto w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-[32px] border border-white/[0.06] shadow-2xl"
                            style={{
                                background: 'linear-gradient(145deg, rgba(18,18,22,0.96), rgba(10,10,14,0.98))',
                                backdropFilter: 'blur(32px)',
                                WebkitBackdropFilter: 'blur(32px)',
                            }}
                        >
                            {/* ── Close Button ──────────────────────────────────── */}
                            <button
                                onClick={onClose}
                                className="absolute top-4 right-4 z-10 w-8 h-8 rounded-full bg-black/40 backdrop-blur-sm flex items-center justify-center hover:bg-black/60 transition-colors"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" className="text-white/70">
                                    <path d="M18 6 6 18M6 6l12 12" />
                                </svg>
                            </button>

                            {/* ── Content ───────────────────────────────────────── */}
                            <div className="p-5 pb-2">
                                <div className="flex gap-4">
                                    {/* Poster */}
                                    <div className="w-24 h-36 shrink-0 rounded-xl overflow-hidden bg-white/5 shadow-lg ring-1 ring-white/[0.06]">
                                        {drama.cover ? (
                                            <img
                                                src={`https://wsrv.nl/?url=${encodeURIComponent(drama.cover)}&w=200&output=webp&q=80`}
                                                alt={drama.title}
                                                className="w-full h-full object-cover"
                                                onError={(e) => { (e.target as HTMLImageElement).style.display = 'none'; }}
                                            />
                                        ) : (
                                            <div className="w-full h-full flex items-center justify-center bg-white/5">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1" className="text-white/20">
                                                    <rect x="2" y="2" width="20" height="20" rx="2.18" ry="2.18" />
                                                </svg>
                                            </div>
                                        )}
                                    </div>

                                    {/* Info */}
                                    <div className="min-w-0 flex-1 pt-1">
                                        <h2 className="text-base font-bold text-white leading-snug line-clamp-2">
                                            {drama.title}
                                        </h2>

                                        {drama.provider && (
                                            <p className="text-[11px] font-medium uppercase tracking-wider text-primary/80 mt-1.5">
                                                {drama.provider}
                                            </p>
                                        )}

                                        {drama.episodes !== undefined && (
                                            <p className="text-xs text-white/50 mt-1 flex items-center gap-1.5">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="currentColor" className="text-primary/70">
                                                    <polygon points="5 3 19 12 5 21 5 3" />
                                                </svg>
                                                {drama.episodes} Episodes
                                            </p>
                                        )}

                                        {/* Genre chips */}
                                        {drama.genre && drama.genre.length > 0 && (
                                            <div className="flex flex-wrap gap-1 mt-2">
                                                {drama.genre.slice(0, 3).map((g, i) => (
                                                    <span key={i} className="px-2 py-0.5 rounded-full text-[9px] font-medium bg-white/10 text-white/50">
                                                        {g}
                                                    </span>
                                                ))}
                                            </div>
                                        )}
                                    </div>
                                </div>

                                {/* Synopsis */}
                                {drama.description && (
                                    <p className="text-xs text-white/50 leading-relaxed mt-4 line-clamp-3">
                                        {drama.description}
                                    </p>
                                )}
                            </div>

                            {/* ── Bookmark / Save Button ────────────────────────── */}
                            <div className="px-5 pb-2">
                                <motion.button
                                    whileHover={{ scale: 1.01 }}
                                    whileTap={{ scale: 0.98 }}
                                    onClick={() => onWatch?.(drama)}
                                    className="w-full py-2.5 rounded-xl font-semibold text-sm flex items-center justify-center gap-2 transition-all shadow-lg"
                                    style={{
                                        background: 'linear-gradient(135deg, hsl(280,100%,70%), hsl(320,100%,65%))',
                                        color: 'white',
                                    }}
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                                        <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z" />
                                    </svg>
                                    Bookmark / Simpan
                                </motion.button>
                            </div>

                            {/* ── Divider ────────────────────────────────────────── */}
                            <div className="mx-5 h-px bg-white/[0.06]" />

                            {/* ── Episodes ────────────────────────────────────────── */}
                            <div className="p-5 pt-3">
                                <h3 className="text-xs font-semibold uppercase tracking-wider text-white/40 mb-3">
                                    Episodes
                                </h3>
                                <div className="flex flex-wrap gap-2">
                                    {Array.from({ length: Math.min(drama.episodes ?? 0, 100) }, (_, i) => i + 1).map(
                                        (num) => (
                                            <EpisodeBtn
                                                key={num}
                                                num={num}
                                                onClick={() => onWatch?.(drama, num)}
                                            />
                                        ),
                                    )}
                                </div>

                                {/* "More" indicator if more than 100 */}
                                {(drama.episodes ?? 0) > 100 && (
                                    <p className="text-center text-[11px] text-white/30 mt-3">
                                        + {(drama.episodes ?? 0) - 100} more episodes
                                    </p>
                                )}
                            </div>
                        </motion.div>
                    </div>
                </>
            )}
        </AnimatePresence>
    );
};

export default DramaModal;
