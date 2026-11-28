@props([
    'phase' => '01',
    'title' => 'Module Title',
    'description' => '',
    'icon' => 'boxes',
    'features' => [],
    'available' => false,
    'href' => '#',
    'buttonLabel' => 'Coming Soon',
    'statusLabel' => 'Coming Soon',
])

<div class="relative flex flex-col bg-white rounded-2xl border {{ $available ? 'border-slate-200 hover:border-[#3B5B7A]/40 shadow-sm hover:shadow-lg' : 'border-slate-200/80 opacity-90' }} p-6 sm:p-8 transition-all duration-200">
    <!-- Top Accent Bar for Active Module -->
    @if ($available)
        <div class="absolute top-0 left-0 right-0 h-1 rounded-t-2xl bg-[#F59E0B]"></div>
    @endif

    <!-- Icon -->
    <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 mb-5 {{ $available ? 'bg-[#172B4D]' : 'bg-slate-100' }}">
        <i data-lucide="{{ $icon }}" class="w-6 h-6 {{ $available ? 'text-[#F59E0B]' : 'text-slate-400' }}"></i>
    </div>

    <!-- Title & Description -->
    <div class="flex-1 mb-6">
        <h3 class="text-lg font-bold text-[#172B4D] tracking-tight mb-2">{{ $title }}</h3>
        <p class="text-sm text-[#718096] leading-relaxed">{{ $description }}</p>
    </div>

    <!-- Action Button -->
    <div>
        @if ($available)
            <a href="{{ $href }}"
               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white font-semibold text-sm shadow-sm transition-colors group">
                <span>{{ $buttonLabel }}</span>
                <i data-lucide="arrow-right" class="w-4 h-4 text-[#F59E0B] group-hover:translate-x-0.5 transition-transform"></i>
            </a>
        @else
            <button type="button"
                    disabled
                    aria-disabled="true"
                    class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-slate-100 text-slate-400 border border-slate-200 font-semibold text-sm cursor-not-allowed">
                <i data-lucide="clock" class="w-4 h-4"></i>
                <span>Coming Soon</span>
            </button>
        @endif
    </div>
</div>
