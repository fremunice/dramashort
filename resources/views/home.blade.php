@extends('layouts.app')

@section('title', 'DramaShort - Nonton Drama Pendek Gratis')

@section('content')
<div x-data="galleryTabs()" x-init="init()" x-cloak>

    <!-- Platform Tabs -->
    <div class="container mx-auto px-4 pt-4">
        <!-- Desktop Tabs -->
        <div class="hidden md:flex gap-1 overflow-x-auto scrollbar-hide pb-1 border-b border-border/50">
            <template x-for="platform in platforms" :key="platform.id">
                <button
                    @click="selectedPlatform = platform.id; switchGallery()"
                    :class="selectedPlatform === platform.id ? 'text-primary border-b-2 border-primary' : 'text-muted-foreground hover:text-foreground border-b-2 border-transparent'"
                    class="flex-shrink-0 px-4 py-2.5 text-sm font-medium transition-all duration-200 -mb-px"
                    x-text="platform.name"
                ></button>
            </template>
        </div>
        <!-- Mobile Tabs -->
        <div class="flex md:hidden gap-1 overflow-x-auto scrollbar-hide pb-1 border-b border-border/50">
            <template x-for="platform in platforms" :key="platform.id">
                <button
                    @click="selectedPlatform = platform.id; switchGallery()"
                    :class="selectedPlatform === platform.id ? 'text-primary border-b-2 border-primary' : 'text-muted-foreground hover:text-foreground border-b-2 border-transparent'"
                    class="flex-shrink-0 px-3 py-2 text-xs font-medium transition-all duration-200 -mb-px whitespace-nowrap"
                    x-text="platform.name"
                ></button>
            </template>
        </div>
    </div>

    <!-- React Gallery Mount Point -->
    <div class="container mx-auto px-4 py-4">
        <div
            data-react-gallery='{"endpoint":"/api/dramabox/trending","provider":"dramabox"}'
            id="react-gallery-root"
        ></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function galleryTabs() {
    return {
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

        selectedPlatform: 'dramabox',

        init() {
            // React mount is handled by react.tsx on DOM ready
        },

        switchGallery() {
            const root = document.getElementById('react-gallery-root');
            if (root) {
                root.setAttribute('data-react-gallery', JSON.stringify({
                    endpoint: '/api/' + this.selectedPlatform + '/trending',
                    provider: this.selectedPlatform,
                }));
                // Trigger React re-mount via the exposed function from react.tsx
                if (window.__mountGalleries) {
                    window.__mountGalleries();
                }
            }
        }
    }
}
</script>
@endpush
