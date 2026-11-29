@props([
    'sponsor',
])

@php
    /** @var \App\Models\Sponsor $sponsor */
    $logoUrl = $sponsor->getFirstMediaUrl('logo', 'thumb');
    $logoSize = $sponsor->logoDisplaySize();
@endphp

<li>
    <a href="{{ $sponsor->website }}"
       target="_blank"
       title="{{ $sponsor->name }}"
       @style(["background-color: {$sponsor->background_color}" => $sponsor->background_color !== null])
       class="flex h-24 items-center justify-center rounded-lg bg-white p-5 transition hover:ring-2 hover:ring-primary-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
    >
        @if ($logoUrl === '')
            <span @class([
                'text-lg font-semibold',
                'text-zinc-900' => $sponsor->background_color === null,
                'text-white' => $sponsor->background_color !== null,
            ])>{{ $sponsor->name }}</span>
        @else
            <img src="{{ $logoUrl }}"
                 alt="{{ $sponsor->name }}"
                 width="{{ $logoSize['width'] }}"
                 height="{{ $logoSize['height'] }}"
                 loading="lazy"
                 class="max-w-full object-contain"
                 style="width: {{ $logoSize['width'] }}px; height: {{ $logoSize['height'] }}px;"
            >
        @endif
    </a>
</li>
