<div>
    {{-- Cabeçalho --}}
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Equipamentos Disponíveis</h1>
        <p class="text-gray-500 dark:text-gray-400 mt-1 text-sm">Equipamentos disponíveis para venda interna aos colaboradores.</p>
    </div>

    {{-- Filtros --}}
    <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl p-4 mb-6 flex flex-col sm:flex-row gap-3">
        <div class="flex-1 relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text"
                   wire:model.live.debounce.400ms="search"
                   placeholder="Buscar equipamentos..."
                   class="w-full pl-9 pr-4 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
        </div>

        <select wire:model.live="categoryFilter"
                class="px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 focus:outline-none focus:ring-2 focus:ring-red-500">
            <option value="">Todas as categorias</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>

        <select wire:model.live="statusFilter"
                class="px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 focus:outline-none focus:ring-2 focus:ring-red-500">
            <option value="">Todos os status</option>
            <option value="available">Disponível</option>
            <option value="reserved">Reservado</option>
            <option value="sold">Vendido</option>
        </select>
    </div>

    {{-- Grid --}}
    @if ($equipment->isEmpty())
        <div class="text-center py-20 text-gray-400 dark:text-gray-600">
            <svg class="w-12 h-12 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-sm">Nenhum equipamento encontrado.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($equipment as $item)
                @php
                    $cardImages = [];
                    if ($item->main_image_url) {
                        $cardImages[] = $item->main_image_url;
                    }
                    foreach ($item->images as $img) {
                        $cardImages[] = $img->image_url;
                    }

                    $statusColors = [
                        'available' => 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-400',
                        'reserved'  => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-400',
                        'sold'      => 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-400',
                        'inactive'  => 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400',
                    ];
                @endphp

                <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm overflow-hidden flex flex-col hover:shadow-md transition-shadow">

                    {{-- Carrossel de imagens --}}
                    <div class="relative aspect-[4/3] bg-gray-100 dark:bg-gray-800 overflow-hidden"
                         x-data="{ cur: 0, imgs: {{ json_encode($cardImages) }} }">

                        @if (empty($cardImages))
                            {{-- Placeholder --}}
                            <div class="absolute inset-0 flex items-center justify-center">
                                <svg class="w-10 h-10 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        @else
                            {{-- Slides --}}
                            <template x-for="(img, i) in imgs" :key="i">
                                <img :src="img"
                                     x-show="cur === i"
                                     class="absolute inset-0 w-full h-full object-cover"
                                     :alt="'Imagem ' + (i + 1)">
                            </template>

                            {{-- Navegação (só se tiver múltiplas) --}}
                            <template x-if="imgs.length > 1">
                                <div>
                                    <button @click.prevent="cur = cur === 0 ? imgs.length - 1 : cur - 1"
                                            class="absolute left-1.5 top-1/2 -translate-y-1/2 z-10 bg-black/40 hover:bg-black/60 text-white rounded-full p-1 transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                                        </svg>
                                    </button>
                                    <button @click.prevent="cur = cur === imgs.length - 1 ? 0 : cur + 1"
                                            class="absolute right-1.5 top-1/2 -translate-y-1/2 z-10 bg-black/40 hover:bg-black/60 text-white rounded-full p-1 transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </button>
                                    <div class="absolute bottom-2 left-1/2 -translate-x-1/2 z-10 flex gap-1">
                                        <template x-for="(img, i) in imgs" :key="i">
                                            <button @click="cur = i"
                                                    :class="cur === i ? 'bg-white' : 'bg-white/40'"
                                                    class="w-1.5 h-1.5 rounded-full transition-colors">
                                            </button>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        @endif

                        {{-- Badge de status --}}
                        <span class="absolute top-2 right-2 z-10 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $statusColors[$item->status] ?? 'bg-gray-100 text-gray-600' }}">
                            {{ $item->status_label }}
                        </span>
                    </div>

                    {{-- Conteúdo do card --}}
                    <div class="p-4 flex flex-col flex-1">
                        @if ($item->category)
                            <span class="text-xs text-red-600 dark:text-red-400 font-medium uppercase tracking-wide mb-1">{{ $item->category->name }}</span>
                        @endif
                        <h3 class="font-semibold text-gray-900 dark:text-gray-100 text-sm leading-tight mb-1">{{ $item->name }}</h3>
                        <p class="text-gray-500 dark:text-gray-400 text-xs leading-relaxed mb-3 flex-1 line-clamp-2">{{ $item->short_description }}</p>
                        <div class="text-lg font-bold text-red-700 dark:text-red-400 mb-3">
                            R$ {{ number_format($item->price, 2, ',', '.') }}
                        </div>
                        <a href="{{ route('equipment.show', $item->slug) }}"
                           class="w-full text-center px-4 py-2 bg-red-600 hover:bg-red-700 dark:bg-red-700 dark:hover:bg-red-600 text-white text-sm font-medium rounded-lg transition-colors">
                            Ver detalhes
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($equipment->hasPages())
            <div class="mt-8">
                {{ $equipment->links() }}
            </div>
        @endif
    @endif
</div>
