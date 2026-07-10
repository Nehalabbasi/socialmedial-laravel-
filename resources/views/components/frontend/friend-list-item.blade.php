@props([
    'image',
    'name',
    'lastSeen' => null,
    'online' => false,
])

<div class="user_profile_left">
    <div class="user_img_left">
        <img src="{{ asset($image) }}" alt="">
        <h2>{{ $name }}</h2>
    </div>
    <div class="user_lsat_status online_status">
        @if ($online)
            <img src="{{ asset('theme_assets/images/Oval-green-sign-dot.svg') }}" alt="">
        @else
            <span>{{ $lastSeen }}</span>
        @endif
    </div>
</div>
