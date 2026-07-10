@props([
    'icon' => null,
    'iconClass' => null,
    'href' => null,
    'label',
])

<div class="opt-1">
    @if ($icon)
        <img src="{{ asset($icon) }}" alt="">
    @else
        <i class="{{ $iconClass }}"></i>
    @endif

    @if ($href)
        <a href="{{ $href }}"><p>{{ $label }}</p></a>
    @else
        <p>{{ $label }}</p>
    @endif
</div>
