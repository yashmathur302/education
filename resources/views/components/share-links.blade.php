{{--
    Round buttons that share the given page on Facebook, X (Twitter),
    Instagram, WhatsApp or Pinterest.

    Instagram has no web address for sharing a link, so its button is
    handled by resources/js/modules/share-links.js: on phones it opens the
    phone's share menu (where Instagram can be picked); on computers it
    copies the post link and opens Instagram to paste it.
--}}
@props([
    'url',
    'title',
    'image' => null,
])

@php
    $encodedUrl = rawurlencode($url);
    $encodedTitle = rawurlencode($title);

    $networks = [
        [
            'label' => 'Share on Facebook',
            'icon' => 'facebook',
            'href' => "https://www.facebook.com/sharer/sharer.php?u={$encodedUrl}",
        ],
        [
            'label' => 'Share on X (Twitter)',
            'icon' => 'x-twitter',
            'href' => "https://twitter.com/intent/tweet?url={$encodedUrl}&text={$encodedTitle}",
        ],
        [
            'label' => 'Share on Instagram',
            'icon' => 'instagram',
            'href' => 'https://www.instagram.com/',
            'instagram' => true,
        ],
        [
            'label' => 'Share on WhatsApp',
            'icon' => 'whatsapp',
            'href' => 'https://wa.me/?text=' . rawurlencode($title . ' ' . $url),
        ],
        [
            'label' => 'Share on Pinterest',
            'icon' => 'pinterest',
            'href' => "https://pinterest.com/pin/create/button/?url={$encodedUrl}&description={$encodedTitle}"
                . ($image ? '&media=' . rawurlencode($image) : ''),
        ],
    ];
@endphp

<ul {{ $attributes->class('flex flex-wrap items-center gap-2') }}>
    @foreach ($networks as $network)
        <li class="relative">
            <a
                href="{{ $network['href'] }}"
                target="_blank"
                rel="noopener"
                class="flex size-9 items-center justify-center rounded-full bg-lagoon text-white transition-colors hover:bg-brand motion-safe:hover:animate-[pop_0.3s_ease-out]"
                aria-label="{{ $network['label'] }}"
                @if ($network['instagram'] ?? false)
                    data-share-instagram
                    data-share-url="{{ $url }}"
                    data-share-title="{{ $title }}"
                @endif
            >
                <x-dynamic-component :component="'icons.' . $network['icon']" class="size-4" />
            </a>
        </li>
    @endforeach
</ul>
