{{--
    Image with an automatic WebP version: when a .webp file with the same
    name sits next to the JPG/PNG in public/, browsers that support WebP
    load that smaller file instead. Other attributes go on the <img>.

    Usage: <x-picture src="images/blog/post.jpg" alt="" width="1200" height="654" class="..." />
    picture-class: classes for the <picture> wrapper itself (e.g. its order in a grid).
--}}
@props([
    'src',
    'alt' => '',
    'pictureClass' => null,
])

@php
    $webpPath = preg_replace('/\.(jpe?g|png)$/i', '.webp', $src);
    $hasWebp = $webpPath !== $src && file_exists(public_path($webpPath));
@endphp

<picture{!! $pictureClass ? ' class="' . e($pictureClass) . '"' : '' !!}>
    @if ($hasWebp)
        <source srcset="{{ asset($webpPath) }}" type="image/webp">
    @endif
    <img src="{{ asset($src) }}" alt="{{ $alt }}" {{ $attributes }}>
</picture>
