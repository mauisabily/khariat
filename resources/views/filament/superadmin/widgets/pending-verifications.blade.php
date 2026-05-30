<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            <div class="flex items-center gap-2">
                <x-heroicon-o-shield-check class="w-5 h-5 text-primary-500" />
                Pengesahan Tertunggak
            </div>
        </x-slot>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($getStats() as $stat)
            <div class="rounded-xl border border-gray-200 dark:border-gray-700 p-4">
                <div class="flex items-center gap-3">
                    <div @class([
                        'rounded-lg p-2',
                        'bg-warning-500/10 text-warning-500' => $stat['color'] === 'warning',
                        'bg-success-500/10 text-success-500' => $stat['color'] === 'success',
                        'bg-primary-500/10 text-primary-500' => $stat['color'] === 'primary',
                    ])>
                        <x-dynamic-component :component="$stat['icon']" class="w-5 h-5" />
                    </div>
                    <div>
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $stat['label'] }}</div>
                        <div class="text-2xl font-bold">{{ $stat['value'] }}</div>
                        <div class="text-xs text-gray-400">{{ $stat['description'] }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
