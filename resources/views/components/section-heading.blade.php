@props(['title', 'subtitle' => null, 'actionText' => null, 'actionUrl' => null])
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md border-b border-light-outline-variant pb-gutter-lg mb-gutter-xl">
    <div class="flex flex-col gap-gutter-xs">
        @if($subtitle)
            <span class="font-mono text-label-sm uppercase text-light-secondary">
                {{ $subtitle }}
            </span>
        @endif
        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">
            {{ $title }}
        </h2>
    </div>
    @if($actionText && $actionUrl)
        <a href="{{ $actionUrl }}" class="font-label text-label-lg text-light-primary border-b border-light-primary pb-1 hover:text-light-secondary transition-colors w-fit">
            {{ $actionText }}
        </a>
    @endif
</div>
