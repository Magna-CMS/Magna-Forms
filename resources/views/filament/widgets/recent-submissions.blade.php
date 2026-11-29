<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            <span class="inline-flex items-center gap-2">
                Recent form submissions
                <x-filament::badge color="gray">{{ number_format($total) }}</x-filament::badge>
            </span>
        </x-slot>

        <x-slot name="afterHeader">
            <x-filament::link :href="$url" size="sm">View all</x-filament::link>
        </x-slot>

        @if($rows === [])
            <p class="text-sm text-gray-500 dark:text-gray-400">No submissions yet.</p>
        @else
            <ul class="divide-y divide-gray-100 dark:divide-gray-800">
                @foreach($rows as $row)
                    <li>
                        <a href="{{ $row['url'] }}" class="flex items-start justify-between gap-4 py-2 hover:bg-gray-50 dark:hover:bg-white/5">
                            <span class="min-w-0">
                                <span class="block text-sm font-medium text-gray-900 dark:text-white">{{ $row['form'] }}</span>
                                @if($row['preview'] !== '')
                                    <span class="block truncate text-sm text-gray-500 dark:text-gray-400">{{ $row['preview'] }}</span>
                                @endif
                            </span>
                            <span class="shrink-0 text-xs text-gray-400 dark:text-gray-500" title="{{ $row['at']->format('d M Y H:i') }}">
                                {{ $row['at']->diffForHumans() }}
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
