<div>
    {{-- Cabeçalho --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Intenções de Compra</h1>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-0.5">Solicitações de compra enviadas pelos colaboradores.</p>
        </div>
        <a href="{{ route('admin.equipment') }}"
           class="px-4 py-2 border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 text-sm font-medium rounded-lg transition-colors self-start sm:self-auto">
            ← Equipamentos
        </a>
    </div>

    {{-- Filtros --}}
    <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl p-4 mb-4 flex flex-col sm:flex-row gap-3">
        <div class="flex-1 relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text"
                   wire:model.live.debounce.400ms="search"
                   placeholder="Buscar por nome ou e-mail..."
                   class="w-full pl-9 pr-4 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
        </div>
        <select wire:model.live="statusFilter"
                class="px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 focus:outline-none focus:ring-2 focus:ring-red-500">
            <option value="">Todos os status</option>
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}">{{ $label }}</option>
            @endforeach
        </select>
    </div>

    {{-- Tabela --}}
    <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl overflow-hidden shadow-sm">
        @if ($intents->isEmpty())
            <div class="text-center py-16 text-gray-400 dark:text-gray-600">
                <svg class="w-10 h-10 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <p class="text-sm">Nenhuma intenção de compra encontrada.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                        <tr>
                            <th class="text-left px-4 py-3 font-medium text-gray-600 dark:text-gray-400">Equipamento</th>
                            <th class="text-left px-4 py-3 font-medium text-gray-600 dark:text-gray-400">Comprador</th>
                            <th class="text-left px-4 py-3 font-medium text-gray-600 dark:text-gray-400 hidden md:table-cell">Contato</th>
                            <th class="text-left px-4 py-3 font-medium text-gray-600 dark:text-gray-400">Status</th>
                            <th class="text-left px-4 py-3 font-medium text-gray-600 dark:text-gray-400 hidden lg:table-cell">Data</th>
                            <th class="text-right px-4 py-3 font-medium text-gray-600 dark:text-gray-400">Alterar status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($intents as $intent)
                            @php
                                $statusColors = [
                                    'new'       => 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-400',
                                    'analyzing' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-400',
                                    'approved'  => 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-400',
                                    'refused'   => 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-400',
                                    'completed' => 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400',
                                ];
                            @endphp
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                <td class="px-4 py-3">
                                    <span class="font-medium text-gray-900 dark:text-gray-100">{{ $intent->equipment?->name ?? '—' }}</span>
                                    @if ($intent->equipment)
                                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">
                                            R$ {{ number_format($intent->equipment->price, 2, ',', '.') }}
                                        </p>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <span class="font-medium text-gray-900 dark:text-gray-100">{{ $intent->buyer_name }}</span>
                                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">{{ $intent->buyer_email }}</p>
                                </td>
                                <td class="px-4 py-3 hidden md:table-cell text-gray-500 dark:text-gray-400">
                                    {{ $intent->buyer_phone ?? '—' }}
                                    @if ($intent->notes)
                                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5 max-w-xs truncate" title="{{ $intent->notes }}">
                                            {{ $intent->notes }}
                                        </p>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $statusColors[$intent->status] ?? 'bg-gray-100 text-gray-600' }}">
                                        {{ $intent->status_label }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 hidden lg:table-cell text-gray-400 dark:text-gray-500 text-xs">
                                    {{ $intent->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <select wire:change="updateStatus({{ $intent->id }}, $event.target.value)"
                                            class="text-xs border border-gray-200 dark:border-gray-600 rounded-lg px-2 py-1.5 bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 focus:outline-none focus:ring-2 focus:ring-red-500">
                                        @foreach ($statuses as $value => $label)
                                            <option value="{{ $value }}" {{ $intent->status === $value ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($intents->hasPages())
                <div class="px-4 py-3 border-t border-gray-100 dark:border-gray-800">
                    {{ $intents->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
