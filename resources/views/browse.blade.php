@extends('layouts.app')

@section('title', 'Jelajahi - DramaShort')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex items-center gap-3 mb-6">
        <div class="w-1 h-6 rounded-full" style="background: hsl(var(--primary));"></div>
        <h1 class="text-2xl font-bold font-display text-foreground">Jelajahi</h1>
    </div>

    @if(isset($data['error']))
        <div class="glass rounded-xl p-4 text-sm" style="background: hsl(0, 84%, 60% / 0.15); color: hsl(0, 84%, 60%);">
            {{ $data['message'] ?? 'Gagal memuat data' }}
        </div>
    @elseif(!empty($data))
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-3 md:gap-4">
            @foreach($data as $item)
                <a href="{{ route('detail', ['id' => $item['id'] ?? $item['dramaId'] ?? $item['drama_id'] ?? $item['_id'] ?? '', 'source' => $source]) }}" class="group/card relative block card-hover">
                    <div class="aspect-[2/3] rounded-xl overflow-hidden bg-muted/20 relative">
                        <img src="{{ $item['cover'] ?? $item['posterImg'] ?? $item['thumbnail'] ?? $item['poster'] ?? $item['image'] ?? '' }}"
                             alt="{{ $item['title'] ?? 'Drama' }}"
                             class="w-full h-full object-cover transition-transform duration-500 group-hover/card:scale-110"
                             loading="lazy"
                             onerror="this.style.display='none'">
                        <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-black/80 to-transparent pointer-events-none"></div>
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover/card:opacity-100 transition-opacity duration-300">
                            <div class="w-12 h-12 rounded-full flex items-center justify-center shadow-lg transform scale-75 group-hover/card:scale-100 transition-transform duration-300" style="background: hsl(var(--primary));">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" class="text-white ml-0.5"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                            </div>
                        </div>
                    </div>
                    <div class="px-2 pt-2 md:pt-3 pb-2 rounded-b-lg" style="background: linear-gradient(to top, #5c4a2e 60%, #3d3020);">
                        <h3 class="font-display font-semibold text-sm md:text-base leading-snug line-clamp-2 text-white group-hover/card:text-primary transition-colors">
                            {{ $item['title'] ?? $item['name'] ?? 'Unknown' }}
                        </h3>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <p class="text-muted-foreground text-center py-12">Tidak ada data.</p>
    @endif
</div>
@endsection
