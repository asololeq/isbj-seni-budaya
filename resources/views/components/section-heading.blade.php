@props(['title', 'subtitle' => null, 'actionText' => null, 'actionUrl' => null])
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md border-b border-light-outline-variant pb-gutter-md mb-gutter-xl">
    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">
        {{ $title }}
    </h2>
    @if($actionText && $actionUrl)
        <a href="{{ $actionUrl }}" class="inline-flex items-center justify-center px-gutter-lg py-gutter-md bg-white text-[#142744] border border-[#C5C6CE] rounded-sm font-label text-label-lg hover:bg-[#DCEEFF] hover:border-[#142744] transition-colors w-fit">
            {{ $actionText }}
        </a>
    @endif
</div>
