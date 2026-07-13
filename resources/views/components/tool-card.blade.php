@props(['title', 'description', 'icon', 'href', 'badge' => null])

<a href="{{ $href }}" class="group block bg-white dark:bg-dark-surface border border-gray-200 dark:border-dark-border rounded-lg p-6 hover:shadow-md hover:border-primary-300 dark:hover:border-primary-700 transition-all duration-200">
    <div class="flex items-start justify-between mb-3">
        <div class="text-3xl">{{ $icon }}</div>
        @if($badge)
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-primary-100 text-primary-800 dark:bg-primary-900/30 dark:text-primary-300">
                {{ $badge }}
            </span>
        @endif
    </div>
    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors">
        {{ $title }}
    </h3>
    <p class="text-sm text-gray-600 dark:text-slate-400 leading-relaxed">
        {{ $description }}
    </p>
</a>
