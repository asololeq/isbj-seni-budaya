@props(['title', 'subtitle' => null, 'actionText' => null, 'actionUrl' => null])
<div class="flex flex-col md:flex-row md:items-end justify-between mb-10 pb-6 border-b border-slate-200">
    <div>
        @if($subtitle)
            <span class="text-xs uppercase tracking-widest text-[#142744]/60 font-semibold mb-2 block font-mono">
                {{ $subtitle }}
            </span>
        @endif
        <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-[#142744]">
            {{ $title }}
        </h2>
    </div>
    @if($actionText && $actionUrl)
        <div class="mt-4 md:mt-0">
            <a href="{{ $actionUrl }}" class="inline-flex items-center text-xs font-bold uppercase tracking-widest text-[#142744] hover:text-[#8AB9E8] transition-colors group">
                {{ $actionText }}
                <svg class="ml-2 w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </a>
        </div>
    @endif
</div>
