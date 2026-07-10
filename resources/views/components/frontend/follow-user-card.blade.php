@props([
    'image',
    'name',
    'role',
])

<div class="col-md-3">
    <div class="b-radious">
        <div class="follow-user-1">
            <img src="{{ asset($image) }}" alt="">
        </div>
        <div class="user-arrow">
            <img src="{{ asset('theme_assets/images/user-arrow.svg') }}" alt="">
        </div>
        <div class="user-name">
            <h4>{{ $name }}</h4>
            <p>{{ $role }}</p>
            <a href="#">Follow</a>
        </div>
    </div>
</div>
