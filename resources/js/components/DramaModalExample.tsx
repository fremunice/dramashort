/**
 * Example: Integrating DramaModal with DramaGallery.
 *
 * ─── Quick Start ─────────────────────────────────────────────────────
 *
 * 1. Import both components:
 *
 *    import DramaGallery from './components/DramaGallery';
 *    import DramaModal from './components/DramaModal';
 *
 * 2. Use together:
 *
 *    const MyPage = () => {
 *      const [selected, setSelected] = useState<Drama | null>(null);
 *      const [modalOpen, setModalOpen] = useState(false);
 *
 *      return (
 *        <div className="min-h-screen bg-neutral-950 p-6">
 *          <DramaGallery
 *            fetchDramas={fetchTrending}
 *            onDramaClick={(drama) => {
 *              setSelected(drama);
 *              setModalOpen(true);
 *            }}
 *          />
 *          <DramaModal
 *            drama={selected}
 *            open={modalOpen}
 *            onClose={() => setModalOpen(false)}
 *            onWatch={(drama, ep) => {
 *              window.location.href = `/watch/${drama.provider}/${drama.id}${ep ? `?ep=${ep}` : ''}`;
 *            }}
 *          />
 *        </div>
 *      );
 *    };
 *
 * ─── Props ───────────────────────────────────────────────────────────
 *
 *   DramaModal:
 *     drama     Drama | null       REQUIRED
 *     open      boolean            REQUIRED
 *     onClose   () => void         REQUIRED
 *     onWatch   (drama, ep?) => void  optional
 *
 *   Drama type now includes optional fields for the modal:
 *     description?: string
 *     genre?:       string[]
 */

export { };
