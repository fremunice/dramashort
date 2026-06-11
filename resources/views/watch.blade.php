@extends('layouts.app')

@section('title', 'DramaShort - Nonton Drama Pendek Gratis')

@section('content')
<div x-data="watchApp('{{ $platform }}', '{{ $dramaId }}', {{ $episode }})" x-init="init()" x-cloak>

    <!-- Fullscreen Video Player -->
    <div class="fixed inset-0 bg-black z-40 flex flex-col">
        <!-- Top Bar (floating over video) -->
        <div class="absolute top-0 left-0 right-0 z-50 flex items-center justify-between p-4" style="background: linear-gradient(to bottom, rgba(0,0,0,0.7) 0%, transparent 100%);">
            <a href="/detail/{{ $platform }}/{{ $dramaId }}" class="flex items-center gap-2 text-white hover:text-primary transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                <span class="text-sm font-medium">Kembali</span>
            </a>
            <div></div>
        </div>

        <!-- Video Player (fills the screen) -->
        <div class="flex-1 flex items-center justify-center relative">
            <!-- Loading Overlay -->
            <div x-show="loading" class="absolute inset-0 flex items-center justify-center bg-black/60 z-10">
                <div class="text-center">
                    <div class="inline-block animate-spin rounded-full h-10 w-10 border-4 mb-4" style="border-color: hsl(var(--primary)); border-top-color: transparent;"></div>
                    <p class="text-white text-sm">Memuat video...</p>
                </div>
            </div>

            <!-- Error Overlay -->
            <div x-show="error" class="absolute inset-0 flex items-center justify-center bg-black/80 z-10">
                <div class="text-center p-6">
                    <div class="text-5xl mb-4">⚠️</div>
                    <p class="text-white text-lg mb-4" x-text="error"></p>
                        <button @click="loadEpisode()" class="px-6 py-3 rounded-full font-semibold transition-all hover:scale-105 shadow-lg" style="background: hsl(var(--primary)); color: white;">
                            Coba Lagi
                        </button>
                    </div>
                </div>

                <!-- Video Element -->
                <video
                    id="video-player"
                    x-ref="videoPlayer"
                    class="w-full h-full max-h-screen object-contain"
                    controls
                    autoplay
                    muted
                    playsinline
                ></video>

                <!-- React Episode Navigation -->
                <div
                    id="react-watch-nav"
                    data-platform="{{ $platform }}"
                    data-drama-id="{{ $dramaId }}"
                    data-episode="{{ $episode }}"
                    data-total-episodes="100"
                ></div>
            </div>
        </div>

        <!-- Bottom Panel -->
        <div class="bg-black/90 border-t border-white/10" x-data="{ showPanel: false }">
            <button @click="showPanel = !showPanel" class="w-full py-2 px-4 flex items-center justify-between text-white/70 hover:text-white transition-colors">
                <span class="text-xs font-medium">Daftar Episode & Info</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="transition-transform duration-200" :class="showPanel ? 'rotate-180' : ''"><path d="m6 9 6 6 6-6"/></svg>
            </button>
            <div x-show="showPanel" class="px-4 pb-4 space-y-3">
                <!-- Episode Strip -->
                <div class="flex gap-1.5 overflow-x-auto scrollbar-hide">
                    <template x-for="ep in totalEpisodes" :key="ep">
                        <button @click="changeEpisode(ep)"
                                :class="ep === currentEpisode ? 'bg-primary text-white' : 'bg-white/10 text-white/70 hover:bg-white/20'"
                                class="w-10 h-10 shrink-0 rounded-lg flex items-center justify-center font-semibold text-xs transition-all relative">
                            <span x-text="ep"></span>
                            <span x-show="isLocked(ep)" class="absolute -top-1 -right-1 text-[9px]">🔒</span>
                        </button>
                    </template>
                </div>

                <!-- Drama Info -->
                <div x-show="drama" class="flex gap-3">
                    <div class="w-16 h-24 shrink-0 rounded overflow-hidden bg-white/10">
                        <img :src="(drama?.cover || drama?.posterImg) ? 'https://wsrv.nl/?url=' + encodeURIComponent(drama?.cover || drama?.posterImg) + '&w=120&output=webp&q=75' : ''"
                             :alt="drama?.title"
                             class="w-full h-full object-cover"
                             referrerpolicy="no-referrer"
                             @@error="$el.style.display='none'">
                    </div>
                    <div class="min-w-0">
                        <h3 class="font-semibold text-sm text-white truncate" x-text="drama?.title || 'Loading...'"></h3>
                        <p class="text-xs text-white/50 mt-0.5">Episode <span x-text="currentEpisode"></span></p>
                        <p class="text-xs text-white/40 mt-1 line-clamp-2" x-show="drama?.description" x-text="drama?.description || ''"></p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function watchApp(platform, dramaId, initialEpisode) {
    return {
        platform: platform,
        dramaId: dramaId,
        currentEpisode: parseInt(initialEpisode) || 1,
        drama: null,
        episodes: [],
        videoUrl: null,
        loading: true,
        error: null,
        hls: null,
        totalEpisodes: 100,
        paused: true,
        languages: [],
        currentLang: 'id',
        showLangMenu: false,

        async init() {
            await this.loadDramaInfo();
            await this.loadEpisode();
            window.addEventListener('episode-change', (e) => {
                this.changeEpisode(e.detail.ep);
            });
        },

        async loadDramaInfo() {
            try {
                const res = await fetch('/api/' + this.platform + '/detail?id=' + this.dramaId);
                const data = await res.json();
                this.drama = data.data || data;
                if (this.drama?.episodes) {
                    this.episodes = this.drama.episodes;
                    this.totalEpisodes = this.drama.totalEpisodes || this.episodes.length;
                } else {
                    this.totalEpisodes = this.drama?.totalEpisodes || 100;
                }
                const navEl = document.getElementById('react-watch-nav');
                if (navEl) navEl.setAttribute('data-total-episodes', String(this.totalEpisodes));
                window.dispatchEvent(new CustomEvent('episode-update', { detail: { currentEpisode: this.currentEpisode } }));
            } catch (e) { console.error(e); }
        },

        async loadEpisode() {
            this.loading = true;
            this.error = null;
            try {
                const res = await fetch('/api/' + this.platform + '/episode?id=' + this.dramaId + '&ep=' + this.currentEpisode + '&lang=' + this.currentLang);
                if (!res.ok) throw new Error('Gagal memuat episode');
                const data = await res.json();
                if (data.locked) throw new Error('Episode ini terkunci. Coba episode sebelumnya.');
                let url = data.videoUrl || data.url || data.hlsUrl || data.data?.videoUrl || data.data?.url || data.data?.hlsUrl || '';
                if (!url) throw new Error('Video URL tidak ditemukan');
                if (url.startsWith('//')) {
                    url = window.location.protocol + url;
                } else if (url.startsWith('/')) {
                    url = window.location.origin + url;
                }
                let proxyUrl = url;
                if (this.platform === 'dramawave') {
                    proxyUrl = url.replace(/_\d+\.m3u8$/, '.m3u8');
                }
                this.videoUrl = '/api/proxy/video?url=' + encodeURIComponent(proxyUrl);
                this.playVideo();
            } catch (e) {
                console.error(e);
                this.error = 'Gagal memuat video. Episode mungkin terkunci atau tidak tersedia.';
            } finally {
                this.loading = false;
            }
        },

        async playVideo() {
            const video = this.$refs.videoPlayer;
            if (!video || !this.videoUrl) return;
            if (this.hls) { this.hls.destroy(); this.hls = null; }
            const decodedUrl = decodeURIComponent(this.videoUrl);
            const isHls = decodedUrl.includes('.m3u8');
            if (isHls && typeof Hls !== 'undefined' && Hls.isSupported()) {
                this.hls = new Hls({
                    manifestLoadingMaxRetry: 3,
                    manifestLoadingTimeOut: 10000,
                    levelLoadingMaxRetry: 3,
                    levelLoadingTimeOut: 10000,
                    fragLoadingMaxRetry: 3,
                    fragLoadingTimeOut: 20000,
                });
                this.hls.attachMedia(video);
                this.hls.on(Hls.Events.MEDIA_ATTACHED, () => {
                    this.hls.loadSource(this.videoUrl);
                });
                this.hls.on(Hls.Events.MANIFEST_PARSED, () => {
                    video.play().catch(() => {});
                });
                this.hls.on(Hls.Events.ERROR, (event, data) => {
                    if (data.fatal) {
                        if (data.type === Hls.ErrorTypes.NETWORK_ERROR) {
                            this.hls.destroy();
                            this.hls = null;
                            video.src = this.videoUrl;
                            video.play().catch(() => {});
                        } else if (data.type === Hls.ErrorTypes.MEDIA_ERROR) {
                            this.hls.recoverMediaError();
                        }
                    }
                });
                video.onended = () => this.nextEpisode();
            } else {
                video.src = this.videoUrl;
                video.play().catch(() => {});
                video.onended = () => this.nextEpisode();
            }
        },

        isLocked(ep) {
            const epData = this.episodes?.find(e => e.episodeNumber === ep || e.number === ep);
            return epData ? epData.locked === true : false;
        },

        hasNextEpisode() { return this.currentEpisode < this.totalEpisodes; },

        nextEpisode() {
            if (this.hasNextEpisode()) {
                let next = this.currentEpisode + 1;
                while (next <= this.totalEpisodes && this.isLocked(next)) next++;
                if (next <= this.totalEpisodes) this.changeEpisode(next);
            }
        },

        previousEpisode() { if (this.currentEpisode > 1) this.changeEpisode(this.currentEpisode - 1); },

        changeEpisode(ep) {
            if (this.isLocked(ep)) {
                this.error = 'Episode ' + ep + ' terkunci. Coba episode sebelumnya.';
                return;
            }
            this.currentEpisode = parseInt(ep);
            window.history.pushState({}, '', '?ep=' + this.currentEpisode);
            this.loadEpisode();
            window.dispatchEvent(new CustomEvent('episode-update', { detail: { currentEpisode: this.currentEpisode } }));
        },
    }
}
</script>
@endpush

@endsection
