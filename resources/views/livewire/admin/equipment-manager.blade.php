<div>
    {{-- Cabeçalho --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Gerenciar Equipamentos</h1>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-0.5">Cadastre e gerencie os equipamentos disponíveis para venda interna.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.purchase-intents') }}"
               class="px-4 py-2 border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 text-sm font-medium rounded-lg transition-colors">
                Intenções de Compra
            </a>
            <button wire:click="openCreate"
                    class="px-4 py-2 bg-red-600 hover:bg-red-700 dark:bg-red-700 dark:hover:bg-red-600 text-white text-sm font-semibold rounded-lg transition-colors">
                + Novo Equipamento
            </button>
        </div>
    </div>

    {{-- Formulário --}}
    @if ($showForm)
        <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm mb-6 overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 dark:border-gray-800">
                <h2 class="font-semibold text-gray-900 dark:text-gray-100">
                    {{ $editingId ? 'Editar Equipamento' : 'Novo Equipamento' }}
                </h2>
                <button wire:click="closeForm" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form wire:submit="save" class="p-5 grid grid-cols-1 md:grid-cols-2 gap-4">

                {{-- Nome --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nome <span class="text-red-500">*</span></label>
                    <input type="text" wire:model="name"
                           class="w-full px-3 py-2 border rounded-lg text-sm bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent {{ $errors->has('name') ? 'border-red-400' : 'border-gray-200 dark:border-gray-600' }}"
                           placeholder="Ex: Notebook Dell Latitude">
                    @error('name') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                {{-- Descrição curta --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Descrição curta <span class="text-red-500">*</span></label>
                    <input type="text" wire:model="shortDescription"
                           class="w-full px-3 py-2 border rounded-lg text-sm bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent {{ $errors->has('shortDescription') ? 'border-red-400' : 'border-gray-200 dark:border-gray-600' }}"
                           placeholder="Resumo exibido nos cards do catálogo">
                    @error('shortDescription') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                {{-- Descrição completa --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Descrição completa <span class="text-red-500">*</span></label>
                    <textarea wire:model="description" rows="4"
                              class="w-full px-3 py-2 border rounded-lg text-sm bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent resize-none {{ $errors->has('description') ? 'border-red-400' : 'border-gray-200 dark:border-gray-600' }}"
                              placeholder="Descrição detalhada do equipamento..."></textarea>
                    @error('description') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                {{-- Características --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Características técnicas</label>
                    <textarea wire:model="characteristics" rows="3"
                              class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent resize-none"
                              placeholder="Uma característica por linha. Ex:&#10;Processador: Intel Core i5&#10;RAM: 8 GB&#10;SSD: 256 GB"></textarea>
                    <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">Uma característica por linha.</p>
                </div>

                {{-- Preço --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Preço (R$) <span class="text-red-500">*</span></label>
                    <input type="number" wire:model="price" step="0.01" min="0"
                           class="w-full px-3 py-2 border rounded-lg text-sm bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent {{ $errors->has('price') ? 'border-red-400' : 'border-gray-200 dark:border-gray-600' }}"
                           placeholder="0,00">
                    @error('price') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                {{-- Status --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status <span class="text-red-500">*</span></label>
                    <select wire:model="status"
                            class="w-full px-3 py-2 border rounded-lg text-sm bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent {{ $errors->has('status') ? 'border-red-400' : 'border-gray-200 dark:border-gray-600' }}">
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                {{-- Categoria --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Categoria <span class="text-red-500">*</span></label>
                    <select wire:model="categoryId"
                            class="w-full px-3 py-2 border rounded-lg text-sm bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent {{ $errors->has('categoryId') ? 'border-red-400' : 'border-gray-200 dark:border-gray-600' }}">
                        <option value="">Selecione uma categoria</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('categoryId') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                {{-- Imagem principal --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Imagem principal
                        @if ($editingId) <span class="font-normal text-gray-400 dark:text-gray-500">(deixe vazio para manter a atual)</span> @endif
                    </label>
                    <input type="file" wire:model="mainImage" accept="image/*"
                           class="w-full text-sm text-gray-500 dark:text-gray-400
                                  file:mr-3 file:py-1.5 file:px-4 file:border-0 file:rounded-lg
                                  file:text-sm file:font-medium file:bg-red-50 file:text-red-700
                                  dark:file:bg-red-900/30 dark:file:text-red-400
                                  hover:file:bg-red-100 dark:hover:file:bg-red-900/50
                                  border border-gray-200 dark:border-gray-600 rounded-lg cursor-pointer">
                    @error('mainImage') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    @if ($mainImage)
                        <img src="{{ $mainImage->temporaryUrl() }}" class="mt-2 h-20 rounded-lg object-cover border border-gray-200 dark:border-gray-600">
                    @endif
                </div>

                {{-- Imagens adicionais --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Imagens adicionais
                        <span class="font-normal text-gray-400 dark:text-gray-500">(galeria — selecione várias de uma vez)</span>
                    </label>
                    <input type="file" wire:model="additionalImages" accept="image/*" multiple
                           class="w-full text-sm text-gray-500 dark:text-gray-400
                                  file:mr-3 file:py-1.5 file:px-4 file:border-0 file:rounded-lg
                                  file:text-sm file:font-medium file:bg-red-50 file:text-red-700
                                  dark:file:bg-red-900/30 dark:file:text-red-400
                                  hover:file:bg-red-100 dark:hover:file:bg-red-900/50
                                  border border-gray-200 dark:border-gray-600 rounded-lg cursor-pointer">
                    @error('additionalImages.*') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror

                    {{-- Preview das novas imagens --}}
                    @if (count($additionalImages) > 0)
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach ($additionalImages as $img)
                                <img src="{{ $img->temporaryUrl() }}" class="h-16 rounded-lg object-cover border border-gray-200 dark:border-gray-600">
                            @endforeach
                        </div>
                    @endif

                    {{-- Imagens existentes (ao editar) --}}
                    @if (count($existingImages) > 0)
                        <div class="mt-3">
                            <p class="text-xs text-gray-500 dark:text-gray-400 mb-2">Imagens atuais da galeria:</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($existingImages as $img)
                                    <div class="relative group">
                                        <img src="{{ $img['url'] }}" class="h-16 w-16 rounded-lg object-cover border border-gray-200 dark:border-gray-600">
                                        <button type="button"
                                                wire:click="deleteImage({{ $img['id'] }})"
                                                wire:confirm="Remover esta imagem?"
                                                class="absolute -top-1.5 -right-1.5 bg-red-600 hover:bg-red-700 text-white rounded-full w-5 h-5 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Ações --}}
                <div class="md:col-span-2 flex justify-end gap-3 pt-2 border-t border-gray-100 dark:border-gray-800">
                    <button type="button" wire:click="closeForm"
                            class="px-4 py-2 border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 text-sm font-medium rounded-lg transition-colors">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="px-6 py-2 bg-red-600 hover:bg-red-700 dark:bg-red-700 dark:hover:bg-red-600 text-white text-sm font-semibold rounded-lg transition-colors">
                        {{ $editingId ? 'Salvar alterações' : 'Cadastrar equipamento' }}
                    </button>
                </div>
            </form>
        </div>
    @endif

    {{-- Busca --}}
    <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl p-4 mb-4">
        <div class="relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" wire:model.live.debounce.400ms="search" placeholder="Buscar por nome..."
                   class="w-full pl-9 pr-4 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
        </div>
    </div>

    {{-- Tabela --}}
    <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl overflow-hidden shadow-sm">
        @if ($equipment->isEmpty())
            <div class="text-center py-16 text-gray-400 dark:text-gray-600">
                <p class="text-sm">Nenhum equipamento encontrado.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                        <tr>
                            <th class="text-left px-4 py-3 font-medium text-gray-600 dark:text-gray-400 w-12">Img</th>
                            <th class="text-left px-4 py-3 font-medium text-gray-600 dark:text-gray-400">Nome</th>
                            <th class="text-left px-4 py-3 font-medium text-gray-600 dark:text-gray-400 hidden sm:table-cell">Categoria</th>
                            <th class="text-left px-4 py-3 font-medium text-gray-600 dark:text-gray-400">Status</th>
                            <th class="text-right px-4 py-3 font-medium text-gray-600 dark:text-gray-400">Preço</th>
                            <th class="text-right px-4 py-3 font-medium text-gray-600 dark:text-gray-400">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($equipment as $item)
                            @php
                                $statusColors = [
                                    'available' => 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-400',
                                    'reserved'  => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-400',
                                    'sold'      => 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-400',
                                    'inactive'  => 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400',
                                ];
                            @endphp
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                <td class="px-4 py-3">
                                    @if ($item->main_image_url)
                                        <img src="{{ $item->main_image_url }}" alt="{{ $item->name }}"
                                             class="w-10 h-10 rounded-lg object-cover border border-gray-200 dark:border-gray-700">
                                    @else
                                        <div class="w-10 h-10 rounded-lg bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                                            <svg class="w-4 h-4 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <span class="font-medium text-gray-900 dark:text-gray-100">{{ $item->name }}</span>
                                </td>
                                <td class="px-4 py-3 hidden sm:table-cell text-gray-500 dark:text-gray-400">
                                    {{ $item->category?->name ?? '—' }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $statusColors[$item->status] ?? 'bg-gray-100 text-gray-600' }}">
                                        {{ $item->status_label }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right font-medium text-gray-900 dark:text-gray-100">
                                    R$ {{ number_format($item->price, 2, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <button wire:click="openEdit({{ $item->id }})"
                                                class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300 text-xs font-medium transition-colors px-2 py-1 rounded hover:bg-red-50 dark:hover:bg-red-900/20">
                                            Editar
                                        </button>
                                        @if ($item->status !== 'inactive')
                                            <button wire:click="deactivate({{ $item->id }})"
                                                    wire:confirm="Desativar este equipamento?"
                                                    class="text-gray-400 dark:text-gray-500 hover:text-red-600 dark:hover:text-red-400 text-xs font-medium transition-colors px-2 py-1 rounded hover:bg-red-50 dark:hover:bg-red-900/20">
                                                Desativar
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($equipment->hasPages())
                <div class="px-4 py-3 border-t border-gray-100 dark:border-gray-800">
                    {{ $equipment->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
