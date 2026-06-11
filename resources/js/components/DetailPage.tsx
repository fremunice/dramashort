import React, { useState, useEffect } from 'react';
import { motion } from 'framer-motion';

// Types
interface DramaDetail {
    id?: string;
    dramaId?: string;
    bookId?: string;
    title?: string;
    bookName?: string;
    cover?: string;
    posterImg?: string;
    posterImgUrl?: string;
    description?: string;
    synopsis?: string;
    categoryNames?: string[];
    genres?: string[];
    totalEpisodes?: number;
    episodes?: any[];
    defaultLanguage?: string;
}

interface DetailPageProps {
    platform: string;
    dramaId: string;
}

function getCover(data: DramaDetail): string {
    return data.cover || data.posterImg || data.posterImgUrl || '';
}

function getTitle(data: DramaDetail, platform?: string): string {
    return data.title || data.bookName || (platform ? platform.charAt(0).toUpperCase() + platform.slice(1) + ' Drama' : 'Unknown');
}

function getDescription(data: DramaDetail): string {
    const desc = data.description || data.synopsis || '';
    if (desc.startsWith('http') || desc.includes('.m3u8') || desc.includes('.mp4')) {
        return '';
    }
    return desc;
}

const DetailPage: React.FC<DetailPageProps> = ({ platform, dramaId }) => {
    const [data, setData] = useState<DramaDetail | null>(null);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState<string | null>(null);
    const [showFullDesc, setShowFullDesc] = useState(false);
    useEffect(() => {
        (async () => {
            setLoading(true);
            setError(null);
            try {
                const res = await fetch("/api/" + platform + "/detail?id=" + dramaId);
                if (!res.ok) throw new Error("Failed to load");
                const json = await res.json();
                setData(json.data || json);
            } catch (e) {
                setError("Gagal memuat detail drama.");
            } finally {
                setLoading(false);
            }
        })();
    }, [platform, dramaId]);

    if (loading) {
        return (
            <div className="min-h-screen bg-neutral-950">
                <div className="w-full h-[40vh] bg-white/5 animate-pulse" />
                <div className="px-4 py-4 space-y-3">
                    <div className="h-7 w-3/4 bg-white/5 rounded animate-pulse" />
                    <div className="h-4 w-1/3 bg-white/5 rounded animate-pulse" />
                    <div className="h-10 w-full bg-white/5 rounded-xl animate-pulse mt-4" />
                    <div className="h-20 w-full bg-white/5 rounded-xl animate-pulse" />
                </div>
            </div>
        );
    }

    if (error || !data) {
        return (
            <div className="min-h-screen bg-neutral-950 flex items-center justify-center px-4">
                <div className="text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" className="text-red-500 mx-auto mb-3">
                        <circle cx="12" cy="12" r="10" /><line x1="12" y1="8" x2="12" y2="12" /><line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                    <p className="text-neutral-400 text-sm mb-4">{error || "Drama tidak ditemukan"}</p>
                    <a href="/" className="inline-block px-5 py-2 rounded-full text-sm font-semibold bg-white/10 text-white hover:bg-white/20 transition-all">Kembali</a>
                </div>
            </div>
        );
    }

    const cover = getCover(data);
    const title = getTitle(data, platform);
    const description = getDescription(data);
    const totalEps = data.totalEpisodes || 0;
    const isLongDesc = description.length > 150;
    const displayDesc = showFullDesc ? description : description.slice(0, 150);

    return (
        <div className="min-h-screen bg-neutral-950 text-white">
            <div className="max-w-7xl mx-auto px-4 py-6 md:py-10">
                <a href="/" className="inline-flex items-center gap-2 text-neutral-400 hover:text-white transition-colors mb-4 md:mb-6 text-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" className="text-white">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                    <span>Kembali</span>
                </a>

                <div className="grid grid-cols-1 md:grid-cols-[280px_1fr] gap-6 md:gap-10">
                    <div className="relative group mx-auto md:mx-0 w-full max-w-[280px]">
                        <div className="aspect-[2/3] relative overflow-hidden rounded-xl bg-neutral-800 shadow-xl ring-1 ring-white/[0.06]">
                            {cover ? (
                                <img src={"https://wsrv.nl/?url=" + encodeURIComponent(cover) + "&w=400&output=webp&q=85"}
                                    alt={title}
                                    className="w-full h-full object-cover"
                                    onError={(e) => { (e.target as HTMLImageElement).style.display = "none"; }} />
                            ) : (
                                <div className="w-full h-full flex items-center justify-center bg-neutral-800">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1" className="text-neutral-600">
                                        <rect x="2" y="2" width="20" height="20" rx="2.18" ry="2.18" />
                                    </svg>
                                </div>
                            )}
                            <div className="absolute top-2 left-2 z-10 px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider text-white bg-black/60 backdrop-blur-sm">
                                {platform}
                            </div>
                            <a href={"/watch/" + platform + "/" + dramaId}
                                className="absolute inset-0 rounded-xl flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity bg-black/40">
                                <div className="w-12 h-12 rounded-full flex items-center justify-center shadow-lg"
                                    style={{ background: "linear-gradient(135deg, hsl(280,100%,70%), hsl(320,100%,65%))" }}>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" className="text-white ml-0.5">
                                        <polygon points="5 3 19 12 5 21 5 3" />
                                    </svg>
                                </div>
                            </a>
                        </div>
                    </div>

                    <div className="min-w-0">
                        <motion.h1 initial={{ opacity: 0, y: 10 }} animate={{ opacity: 1, y: 0 }}
                            className="text-2xl md:text-3xl font-bold text-white leading-tight">
                            {title}
                        </motion.h1>

                        <div className="flex flex-wrap items-center gap-3 mt-2 text-sm text-neutral-400">
                            <span className="flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor" className="text-primary">
                                    <polygon points="5 3 19 12 5 21 5 3" />
                                </svg>
                                {totalEps} Episode
                            </span>
                            {data.defaultLanguage && (
                                <span className="px-1.5 py-0.5 rounded text-[10px] font-medium uppercase bg-white/10 text-white/60">
                                    {data.defaultLanguage}
                                </span>
                            )}
                        </div>

                        {(data.categoryNames?.length ?? 0) > 0 && (
                            <div className="flex flex-wrap gap-1.5 mt-3">
                                {data.categoryNames!.map((cat, i) => (
                                    <span key={i} className="px-2 py-0.5 rounded-full text-[10px] font-medium bg-white/10 text-white/60">{cat}</span>
                                ))}
                            </div>
                        )}

                        <div className="flex justify-center mt-4 md:mt-6">
                            <motion.a href={"/watch/" + platform + "/" + dramaId}
                                initial={{ opacity: 0, y: 10 }} animate={{ opacity: 1, y: 0 }} transition={{ delay: 0.1 }}
                                className="flex items-center justify-center gap-2.5 w-full py-3 rounded-xl font-semibold text-base shadow-lg"
                                style={{ background: "linear-gradient(135deg, hsl(45, 100%, 55%), hsl(40, 100%, 40%))", color: "white" }}>
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                    <polygon points="5 3 19 12 5 21 5 3" />
                                </svg>
                                Tonton Sekarang
                            </motion.a>
                        </div>

                        {description && (
                            <div className="mt-4 md:mt-6">
                                <h3 className="text-xs font-semibold uppercase tracking-wider text-neutral-500 mb-1.5">DeScription</h3>
                                <p className="text-sm text-neutral-300 leading-relaxed text-justify">
                                    {isLongDesc && !showFullDesc ? displayDesc + "..." : description}
                                </p>
                                {isLongDesc && (
                                    <button onClick={() => setShowFullDesc(!showFullDesc)}
                                        className="mt-1 text-xs font-medium text-primary hover:text-primary/80 transition-colors">
                                        {showFullDesc ? "Tutup" : "Lihat Selengkapnya"}
                                    </button>
                                )}
                            </div>
                        )}

                        {/* Episode List (commented out)
                        {totalEps > 0 && (
                            <div className="mt-6">
                                <h3 className="text-xs font-semibold uppercase tracking-wider text-neutral-500 mb-3">
                                    Daftar Episode
                                </h3>
                                <div className="flex flex-wrap gap-2">
                                    {Array.from({ length: Math.min(totalEps, 100) }, (_, i) => i + 1).map((num) => (
                                        <motion.a
                                            key={num}
                                            href={"/watch/" + platform + "/" + dramaId + "?ep=" + num}
                                            whileHover={{ scale: 1.05, y: -2 }}
                                            whileTap={{ scale: 0.95 }}
                                            className="w-10 h-10 rounded-lg flex items-center justify-center text-xs font-semibold transition-all duration-200 bg-white/5 text-white/60 hover:bg-white/10 hover:text-white hover:shadow-md"
                                        >
                                            {num}
                                        </motion.a>
                                    ))}
                                </div>
                                {totalEps > 100 && (
                                    <p className="text-center text-[11px] text-white/30 mt-3">
                                        + {totalEps - 100} episode lainnya
                                    </p>
                                )}
                            </div>
                        )}
                        */}

                        <div className="h-8" />
                    </div>
                </div>
            </div>
        </div>
    );
};

export default DetailPage;
