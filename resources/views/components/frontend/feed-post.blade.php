@props([
    'avatar',
    'name',
    'publishedAt',
    'content',
    'image',
    'likeCount' => '145 others',
    'commentCount' => '55 messages',
    'shareCount' => 'Shares',
])

<div class="main-desh-screen">
    <div class="desh-screen">
        <div class="user-img-profile">
            <div class="round-img">
                <img src="{{ asset($avatar) }}" alt="">
            </div>
            <div class="user-info-desh">
                <h5>{{ $name }}</h5>
                <p>{{ $publishedAt }}</p>
            </div>
        </div>
        <div class="desh-dots">
            <img src="{{ asset('theme_assets/images/desh-dots.svg') }}" alt="">
        </div>
    </div>
    <div class="user-bio">
        <p>{{ $content }}</p>
    </div>
    <div class="user-news-feed-sec">
        <img src="{{ asset($image) }}" alt="">
        <div class="public-rating-flex">
            <div class="sub-flex">
                <div class="img-1-aling">
                    <img src="{{ asset('theme_assets/images/like-heart.svg') }}" alt="">
                </div>
                <div class="img-2-aling">
                    <img src="{{ asset('theme_assets/images/thumbnail.svg') }}" alt="">
                    <p>{{ $likeCount }}</p>
                </div>
            </div>
            <div class="left-flex">
                <div class="tool-1">
                    <img src="{{ asset('theme_assets/images/black-message.svg') }}" alt="">
                    <p>{{ $commentCount }}</p>
                </div>
                <div class="tool-2">
                    <img src="{{ asset('theme_assets/images/site-tool.svg') }}" alt="">
                    <p>{{ $shareCount }}</p>
                </div>
            </div>
        </div>
        <div class="like-comment">
            <div class="like">
                <img src="{{ asset('theme_assets/images/like-btn.svg') }}" alt="">
                <p>Like</p>
            </div>
            <div class="comment">
                <img src="{{ asset('theme_assets/images/red-message.svg') }}" alt="">
                <p>Comment</p>
            </div>
            <div class="share">
                <img src="{{ asset('theme_assets/images/red-chain.svg') }}" alt="">
                <p>Share</p>
            </div>
        </div>
    </div>
    <div class="search-share">
        <div class="search-p-user">
            <img src="{{ asset('theme_assets/images/profile-user.png') }}" alt="">
        </div>
        <div class="search-bar-nav">
            <div class="mb-3">
                <input type="email" class="form-control" placeholder="write a comment.....">
            </div>
        </div>
        <div class="paper-plan-share">
            <img src="{{ asset('theme_assets/images/paper-plan.svg') }}" alt="">
        </div>
    </div>
</div>
