@extends('layouts.app')

@section('content')
    @php
        $allImages = collect();
        if ($equipment->main_image_url) {
            $allImages->push($equipment->main_image_url);
        }
        foreach ($equipment->images as $img) {
            $allImages->push($img->image_url);
        }

        $statusColors = [
            'available' => 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-400',
            'reserved'  => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-400',
            'sold'      => 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-400',
            'inactive'  => 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400',
        ];
    @endphp

    <div class="mb-6">
        <a href="{{ route('catalog') }}" class="inline-flex items-center gap-1 text-sm text-gray-500 dark:text-gray-400 hover:text-red-700 dark:hover:text-red-400 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Voltar ao catálogo
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">

        {{-- Carrossel principal --}}
        <div x-data="{
                cur: 0,
                imgs: {{ json_encode($allImages->values()->all()) }},
                prev() { this.cur = this.cur > 0 ? this.cur - 1 : this.imgs.length - 1 },
                next() { this.cur = this.cur < this.imgs.length - 1 ? this.cur + 1 : 0 },
                go(i) { this.cur = i }
             }">

            {{-- Imagem principal --}}
            <div class="relative aspect-video bg-gray-100 dark:bg-gray-800 rounded-2xl overflow-hidden mb-3">
                @if ($allImages->isEmpty())
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="text-center text-gray-400 dark:text-gray-600">
                            <svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-sm">Sem imagem</span>
                        </div>
                    </div>
                @else
                    <template x-for="(img, i) in imgs" :key="i">
                        <img :src="img"
                             x-show="cur === i"
                             class="absolute inset-0 w-full h-full object-cover"
                             :alt="'Imagem ' + (i + 1)">
                    </template>

                    <template x-if="imgs.length > 1">
                        <div>
                            <button @click="prev()"
                                    class="absolute left-3 top-1/2 -translate-y-1/2 z-10 bg-black/40 hover:bg-black/65 text-white rounded-full p-2 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                                </svg>
                            </button>
                            <button @click="next()"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 z-10 bg-black/40 hover:bg-black/65 text-white rounded-full p-2 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                            <div class="absolute bottom-3 left-1/2 -translate-x-1/2 z-10 flex gap-1.5">
                                <template x-for="(img, i) in imgs" :key="i">
                                    <button @click="go(i)"
                                            :class="cur === i ? 'bg-white scale-110' : 'bg-white/40'"
                                            class="w-2 h-2 rounded-full transition-all">
                                    </button>
                                </template>
                            </div>
                        </div>
                    </template>
                @endif
            </div>

            {{-- Miniaturas --}}
            @if ($allImages->count() > 1)
                <div class="grid grid-cols-5 gap-2">
                    <template x-for="(img, i) in imgs" :key="i">
                        <button @click="go(i)"
                                :class="cur === i ? 'ring-2 ring-red-600 ring-offset-1' : 'opacity-60 hover:opacity-100'"
                                class="aspect-square rounded-lg overflow-hidden transition-all">
                            <img :src="img" class="w-full h-full object-cover" :alt="'Miniatura ' + (i + 1)">
                        </button>
                    </template>
                </div>
            @endif
        </div>

        {{-- Informações do equipamento --}}
        <div class="space-y-5">

            <div class="flex items-start justify-between gap-3">
                <div>
                    @if ($equipment->category)
                        <span class="text-xs font-medium text-red-600 dark:text-red-400 uppercase tracking-wide">{{ $equipment->category->name }}</span>
                    @endif
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mt-1">{{ $equipment->name }}</h1>
                </div>
                <span class="flex-shrink-0 inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusColors[$equipment->status] ?? 'bg-gray-100 text-gray-600' }}">
                    {{ $equipment->status_label }}
                </span>
            </div>

            <div class="text-3xl font-bold text-red-700 dark:text-red-400">
                R$ {{ number_format($equipment->price, 2, ',', '.') }}
            </div>

            <p class="text-gray-600 dark:text-gray-300">{{ $equipment->short_description }}</p>

            @if ($equipment->description)
                <div>
                    <h2 class="text-sm font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wide mb-2">Descrição</h2>
                    <div class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed whitespace-pre-line">{{ $equipment->description }}</div>
                </div>
            @endif

            @if ($equipment->characteristics)
                <div>
                    <h2 class="text-sm font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wide mb-2">Características Técnicas</h2>
                    <div class="bg-gray-50 dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-lg p-4 text-sm text-gray-600 dark:text-gray-400 leading-relaxed whitespace-pre-line">{{ $equipment->characteristics }}</div>
                </div>
            @endif

            <div class="bg-red-50 dark:bg-red-900/20 border border-red-100 dark:border-red-800/50 rounded-lg p-4 text-sm">
                <p class="font-medium text-red-800 dark:text-red-400 mb-1">Sobre a venda interna</p>
                <p class="text-red-700 dark:text-red-500">Este equipamento está disponível exclusivamente para colaboradores da Rogga. Clique em "Tenho Interesse" para registrar sua solicitação.</p>
            </div>

            <livewire:purchase-intent-form :equipment="$equipment" />
        </div>
    </div>
@endsection
