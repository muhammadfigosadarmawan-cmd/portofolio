@props(['kicker', 'title'])
<div {{ $attributes }}>
  <div class="flex items-center gap-2 mb-space-xs">
    <span class="w-6 h-0.5 bg-primary"></span>
    <span class="font-label-code text-label-code text-primary uppercase font-bold tracking-widest">{{ $kicker }}</span>
  </div>
  <h2 class="font-headline-lg-mobile text-headline-lg-mobile md:font-headline-lg md:text-headline-lg font-bold text-on-surface leading-tight mb-space-xs">{{ $title }}</h2>
  @if (trim((string) $slot) !== '')
  <p class="font-body-md text-body-md text-on-surface-variant mb-space-lg max-w-2xl">{{ $slot }}</p>
  @endif
</div>
