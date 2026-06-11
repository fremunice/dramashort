/**
 * Example: Using DramaGallery with the existing Laravel API.
 *
 * Drop this component anywhere in your React tree to see a
 * Netflix-style short drama gallery powered by your backend.
 *
 * ─── Quick Start ─────────────────────────────────────────────────────
 *
 * 1. Copy DramaGallery.tsx into your own project's components folder.
 *
 * 2. Import and use:
 *
 *      import DramaGallery from './components/DramaGallery';
 *
 *      const MyPage = () => {
 *
 *        // ── Fetch adapter ───────────────────────────────────────────
 *        const fetchTrending = async (page: number) => {
 *          const res = await fetch(`/api/dramabox/trending?page=${page}`);
 *          const json = await res.json();
 *          const items = json.items || json.data || json || [];
 *          return items.map((item: any) => ({
 *            id:          item.id || item.dramaId || item.bookId,
 *            title:       item.title || item.bookName || 'Untitled',
 *            cover:       item.cover || item.posterImg || item.coverUrl || '',
 *            episodes:    item.episodes ?? item.totalEpisodes ?? item.chapterCount,
 *            exclusive:   item.exclusive ?? false,
 *            provider:    item.provider ?? 'dramabox',
 *          }));
 *        };
 *
 *        return (
 *          <div className="min-h-screen bg-neutral-950 p-6">
 *            <h1 className="text-2xl font-bold text-white mb-6">Trending Now</h1>
 *            <DramaGallery fetchDramas={fetchTrending} />
 *          </div>
 *        );
 *      };
 *
 * ─── Props ───────────────────────────────────────────────────────────
 *
 *   fetchDramas   (page: number) => Promise<Drama[]>     REQUIRED
 *   onDramaClick  (drama: Drama) => void                 optional
 *   columns       { base?, sm?, md?, lg?, xl? }          optional
 *
 * ─── Drama Type ──────────────────────────────────────────────────────
 *
 *   interface Drama {
 *     id:         string;
 *     title:      string;
 *     cover:      string;
 *     episodes?:  number;
 *     exclusive?: boolean;
 *     provider?:  string;
 *   }
 */

export { };
