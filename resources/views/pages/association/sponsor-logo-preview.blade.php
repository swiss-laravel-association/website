@php
    $variants = [
        'a' => [
            'title' => 'A — Current',
            'text' => 'What laravel.swiss shows today. Logos fill the full cell width; .svg and .webp files are inverted.',
        ],
        'b' => [
            'title' => 'B — Light tiles, same max size',
            'text' => 'Every logo sits on a white tile of the same height and is limited to max-h-12. No filters, so brand colours stay. A sponsor background colour replaces the white.',
        ],
        'c' => [
            'title' => 'C — Light tiles, sizes normalised by aspect ratio',
            'text' => 'Like B, but each logo covers roughly the same area: wide logos get shorter, square logos taller. Width and height are calculated from the image file.',
        ],
        'd' => [
            'title' => 'D — Dark tiles, white monochrome logos',
            'text' => 'All logos turned white (brightness-0 invert) on dark tiles, sizes normalised. Matches the dark site, but brand colours are lost and logos with a solid background (Infinity) turn into white blocks. Sponsors with a background colour keep their coloured tile.',
        ],
    ];
@endphp

<x-app-layout>
    <x-sla-ui.container class="max-w-5xl space-y-20 py-12">
        <div>
            <flux:heading size="xl" level="1">Sponsor logo preview</flux:heading>
            <flux:text>Local only. {{ $logos->count() }} active sponsors, rendered in four styles.</flux:text>
        </div>

        @foreach ($variants as $key => $variant)
            <section id="variant-{{ $key }}">
                <flux:heading size="lg" level="2">{{ $variant['title'] }}</flux:heading>
                <flux:text class="max-w-3xl">{{ $variant['text'] }}</flux:text>

                <ul @class([
                    'mt-8 grid grid-cols-1 min-[450px]:grid-cols-2 sm:grid-cols-3 lg:grid-cols-4',
                    'gap-8 items-center' => $key === 'a',
                    'gap-4' => $key !== 'a',
                ])>
                    @foreach ($logos as $logo)
                        @php
                            /** @var \App\Models\Sponsor $sponsor */
                            $sponsor = $logo['sponsor'];
                            $sizeStyle = "width: {$logo['size']['width']}px; height: {$logo['size']['height']}px;";
                        @endphp

                        @if ($key === 'a')
                            <x-sponsoring.item :img="$logo['url']"
                                               :url="$sponsor->website"
                                               :name="$sponsor->name"
                                               :background-color="$sponsor->background_color"
                            />
                        @else
                            <li>
                                <a href="{{ $sponsor->website }}"
                                   target="_blank"
                                   title="{{ $sponsor->name }}"
                                   @style(["background-color: {$sponsor->background_color}" => $sponsor->background_color !== null])
                                   @class([
                                       'flex h-24 items-center justify-center rounded-lg p-5 transition',
                                       'bg-white hover:ring-2 hover:ring-primary-500' => $key !== 'd',
                                       'bg-mist-900 ring-1 ring-white/5 hover:ring-white/20' => $key === 'd',
                                   ])
                                >
                                    @if ($logo['url'] === '')
                                        <span @class([
                                            'text-lg font-semibold',
                                            'text-zinc-900' => $key !== 'd',
                                            'text-white' => $key === 'd',
                                        ])>{{ $sponsor->name }}</span>
                                    @else
                                        <img src="{{ $logo['url'] }}"
                                             alt="{{ $sponsor->name }}"
                                             loading="lazy"
                                             @if ($key !== 'b') style="{{ $sizeStyle }}" @endif
                                             @class([
                                                 'object-contain',
                                                 'max-h-12 max-w-full' => $key === 'b',
                                                 'max-w-full' => $key !== 'b',
                                                 'brightness-0 invert opacity-80 transition hover:opacity-100' => $key === 'd' && $sponsor->background_color === null,
                                             ])
                                        >
                                    @endif
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </section>
        @endforeach
    </x-sla-ui.container>
</x-app-layout>
