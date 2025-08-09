<x-filament::page>


    @if(method_exists($this, 'getStats'))
        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($this->getStats() as $statKey => $stat)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                    <div class="flex items-center">
                        @if(isset($stat['icon']) && isset($stat['color']))
                            <div class="p-3 rounded-full bg-{{ $stat['color'] }}-100 dark:bg-{{ $stat['color'] }}-900/50">
                                <x-filament::icon
                                    :icon="$stat['icon']"
                                    class="h-6 w-6 text-{{ $stat['color'] }}-600 dark:text-{{ $stat['color'] }}-400"
                                />
                            </div>
                        @endif
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                {{ $stat['label'] ?? ucfirst($statKey) }}
                            </p>
                            <p class="text-2xl font-semibold text-gray-900 dark:text-white">
                                {{ $stat['count'] ?? $stat }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @if(method_exists($this, 'getWidgets'))
        <div class="mt-6">
            <x-filament-widgets::widgets :widgets="$this->getWidgets()" :columns="2" />
        </div>
    @endif
</x-filament::page>
