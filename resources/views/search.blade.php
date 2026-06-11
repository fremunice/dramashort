@extends('layouts.app')

@section('title', 'Cari Drama - DramaShort')

@section('content')
<div x-data="searchApp('{{ $query }}')" x-init="init()" x-cloak>

    <div class="container mx-auto px-4 pt-4 max-w-4xl">
        <!-- Back Button -->
        <a href="/" class="inline-flex items-center gap-2 text-muted-foreground hover:text-foreground transition-colors mb-4 text-sm">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-foreground"><path d="m15 18-6-6 6-6"/></svg>
            <span>Kembali</span>
        </a>
        <!-- Search Form -->
        <form @submit.prevent="search()" class="mb-6">
            <div class="flex gap-3">
                <input
                    type="text"
                    x-model="query"
                    placeholder="Ketik judul drama..."
                    class="search-input flex-1"
                    autofocus
                >
                <button
                    type="submit"
                    class="px-6 py-3 rounded-full font-semibold transition-all hover:scale-105 shadow-lg flex items-center gap-2"
                    style="background: var(--gradient-primary); color: hsl(var(--primary-foreground));"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                    Cari
                </button>
            </div>
        </form>

        <!-- Platform Filter -->
        <div class="flex flex-wrap gap-2 mb-8">
            <button
                @click="selectedPlatform = ''; search()"
                :class="selectedPlatform === '' ? 'bg-primary/20 ring-2 ring-primary text-primary' : 'bg-muted/50 text-muted-foreground hover:bg-muted/80'"
                class="px-4 py-2 rounded-full text-sm font-medium transition-all"
            >
                Semua
            </button>
            <template x-for="platform in platforms" :key="platform.id">
                <button
                    @click="selectedPlatform = platform.id; search()"
                    :class="selectedPlatform === platform.id ? 'bg-primary/20 ring-2 ring-primary text-primary' : 'text-muted-foreground hover:text-foreground'"
                    class="px-4 py-2 rounded-full text-sm font-medium transition-all"
                    x-text="platform.name"
                ></button>
            </template>
        </div>

        <!-- Loading State -->
        <div x-show="loading" class="text-center py-16">
            <div class="inline-block animate-spin rounded-full h-10 w-10 border-4 mb-4" style="border-color: hsl(var(--primary)); border-top-color: transparent;"></div>
            <p class="text-muted-foreground">Mencari...</p>
        </div>

        <!-- Results -->
        <div x-show="!loading && results.length > 0">
            <div class="mb-6 text-sm text-muted-foreground">
                Ditemukan <span class="text-foreground font-semibold" x-text="results.length"></span> hasil
                <span x-show="selectedPlatform"> di <span class="text-foreground font-semibold" x-text="platforms.find(p => p.id === selectedPlatform)?.name"></span></span>
                untuk "<span class="text-foreground font-semibold" x-text="query"></span>"
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3 md:gap-4">
                <template x-for="(drama, index) in results" :key="(drama.id || drama.dramaId || index) + '-' + (drama.platform || selectedPlatform)">
                    <a :href="'/detail/' + (drama.platform || selectedPlatform) + '/' + (drama.id || drama.dramaId || drama.bookId || '')"
                       class="group/card relative block card-hover">
                        <div class="aspect-[2/3] relative overflow-hidden rounded-xl bg-muted/20">
                            <img
                                :src="(drama.cover || drama.posterImg || drama.coverUrl || drama.thumbnailUrl) ? 'https://wsrv.nl/?url=' + encodeURIComponent(drama.cover || drama.posterImg || drama.coverUrl || drama.thumbnailUrl) + '&w=400&output=webp&q=80' : ''"
                                :alt="drama.title"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover/card:scale-110"
                                loading="lazy"
                                referrerpolicy="no-referrer"
                                @@error="$el.style.display='none'"
                            >
                            <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-black/80 to-transparent pointer-events-none"></div>
                            <!-- Platform Badge -->
                            <div class="absolute top-1.5 right-1.5 md:top-2 md:right-2 z-10">
                                <div class="px-1.5 py-0.5 rounded text-[10px] font-bold text-white uppercase shadow-sm leading-none" style="background-color: rgba(0,0,0,0.6); backdrop-filter: blur(4px);">
                                    <span x-text="(drama.platform || selectedPlatform).toUpperCase()"></span>
                                </div>
                            </div>
                            <!-- Center Play on Hover -->
                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover/card:opacity-100 transition-opacity duration-300">
                                <div class="w-10 h-10 md:w-12 md:h-12 rounded-full flex items-center justify-center shadow-lg transform scale-75 group-hover/card:scale-100 transition-transform duration-300" style="background: hsl(var(--primary));">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" class="text-white ml-0.5"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                                </div>
                            </div>
                        </div>
                        <div class="px-2 pt-2 md:pt-3 pb-2 rounded-b-lg" style="background: linear-gradient(to top, #5c4a2e 60%, #3d3020);">
                            <h3 class="font-display font-semibold text-sm md:text-base leading-snug line-clamp-2 text-white group-hover/card:text-primary transition-colors" x-text="drama.title || drama.bookName || 'Unknown'"></h3>
                        </div>
                    </a>
                </template>
            </div>
        </div>

        <!-- Empty State -->
        <div x-show="!loading && searched && results.length === 0" class="text-center py-16">
            <div class="text-5xl mb-4">🔍</div>
            <p class="text-xl text-muted-foreground mb-2">Tidak ada hasil ditemukan</p>
            <p class="text-sm text-muted-foreground/60">Coba kata kunci lain atau platform berbeda</p>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
function searchApp(initialQuery) {
    return {
        query: initialQuery || '',
        selectedPlatform: '',
        results: [],
        loading: false,
        searched: false,
        platforms: [
            { id: 'dramabox', name: 'DramaBox' },
            { id: 'dramabite', name: 'DramaBite' },
            { id: 'dramanova', name: 'DramaNova' },
            { id: 'dramawave', name: 'DramaWave' },
            { id: 'flickreels', name: 'FlickReels' },
            { id: 'freereels', name: 'FreeReels' },
            { id: 'goodshort', name: 'GoodShort' },
            { id: 'idrama', name: 'iDrama' },
            { id: 'melolo', name: 'Melolo' },
            { id: 'netshort', name: 'NetShort' },
            { id: 'pinedrama', name: 'PineDrama' },
            { id: 'reelshort', name: 'ReelShort' },
            { id: 'shortmax', name: 'ShortMax' },
            { id: 'starshort', name: 'StarShort' },
        ],

        init() { if (this.query) this.search(); },

        async search() {
            if (!this.query || this.query.trim() === '') return;
            this.loading = true;
            this.searched = true;
            this.results = [];
            try {
                if (this.selectedPlatform) {
                    await this.searchPlatform(this.selectedPlatform);
                } else {
                    await this.searchAllPlatforms();
                }
            } catch (e) { console.error(e); }
            finally { this.loading = false; }
        },

        async searchPlatform(platform) {
            try {
                const res = await fetch('/api/' + platform + '/search?query=' + encodeURIComponent(this.query));
                const data = await res.json();
                let items = [];
                if (Array.isArray(data)) items = data;
                else if (data.items) items = data.items;
                else if (data.data && Array.isArray(data.data)) items = data.data;
                this.results = [...this.results, ...items.map(item => ({ ...item, platform }))];
            } catch (e) { console.error('Error searching ' + platform, e); }
        },

        async searchAllPlatforms() {
            const topPlatforms = ['reelshort', 'dramabox', 'pinedrama', 'dramanova'];
            await Promise.all(topPlatforms.map(p => this.searchPlatform(p)));
        }
    }
}
</script>
@endpush
