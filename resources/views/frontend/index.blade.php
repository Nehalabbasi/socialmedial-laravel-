@extends('frontend.websiteLatest')

@php
  $followSuggestions = array_fill(0, 5, [
    'image' => 'theme_assets/images/user-follow-1.png',
    'name' => 'Anisa Keena',
    'role' => 'Designer',
  ]);

  $postContent = 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Eum eligendi molestiae eaque maxime laudantium odit eos, laborum nihil, rerum temporibus quaerat unde, qui magni repudiandae deserunt. Exercitationem ab quaerat at!';
  $feedPosts = [
    [
      'avatar' => 'theme_assets/images/Ellipse-user.png',
      'name' => 'Danny Quinn',
      'publishedAt' => '5 hrs',
      'image' => 'theme_assets/images/news-feed-1.png',
    ],
    [
      'avatar' => 'theme_assets/images/Ellipse 14@2x.png',
      'name' => 'Stanley Burton',
      'publishedAt' => '5 hrs',
      'image' => 'theme_assets/images/Rectangle 56@2x.png',
    ],
    [
      'avatar' => 'theme_assets/images/Profile Picture@2x.png',
      'name' => 'Jason Gutierrez',
      'publishedAt' => '5 hrs',
      'image' => 'theme_assets/images/Rectangle 57@2x.png',
    ],
    [
      'avatar' => 'theme_assets/images/jesus-2.png',
      'name' => 'Jesus Cooper',
      'publishedAt' => '5 hrs',
      'image' => 'theme_assets/images/soccar.png',
    ],
    [
      'avatar' => 'theme_assets/images/Ellipse 31.png',
      'name' => 'Aneesa Keena',
      'publishedAt' => '5 hrs',
      'image' => 'theme_assets/images/trash-card.png',
    ],
  ];
@endphp

@section('content')
<section class="user__profile__section__center">
  <div class="container">
    <div class="row">
      <div class="col-md-4">
        <div class="ct_stick_main">
          <div class="profile-rating">
            <div class="p-pic-2">
              <img src="{{ asset('theme_assets/images/Group PP.png') }}" alt="">
              <h4>Noah Olivia Fernandes</h4>
              <p>@nolivia</p>
            </div>
            <div class="numbering">
              <ul>
                <li>
                  <p>59</p>
                  <span>post</span>
                </li>
                <li>
                  <p>129</p>
                  <span>Friends</span>
                </li>
                <li>
                  <p>234</p>
                  <span>Media</span>
                </li>
                <li>
                  <p>8</p>
                  <span>Groups</span>
                </li>
              </ul>
            </div>
            <div class="media-btn">
              <div class="btn-1">
                <a href="#">Edit Profile</a>
              </div>
              <div class="btn-2">
                <a href="#">Send Message</a>
              </div>
            </div>
          </div>
          <div class="occassions-event">
            <h6>What's Happenning</h6>
            <div class="person-bio">
              <div class="celebrity">
                <p>Celebrity <span>Live</span>
                </p>
                <h5>Happy birhtday <span>Osaha</span>
                </h5>
                <p>Trending with <br>
                  <span>#happybirthdayosaha</span>
                </p>
              </div>
              <div class="celeb-profile">
                <img src="{{ asset('theme_assets/images/celeb-1.png') }}" alt="">
              </div>
            </div>
            <div class="see-more">
              <a href="#">See More</a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-8">
        <div class="edit-video">
          <img src="{{ asset('theme_assets/images/video-bg.png') }}" alt="">
          <div class="video-play">
            <img src="{{ asset('theme_assets/images/video-icn.svg') }}" alt="">
          </div>
          <div class="video-edit">
            <a href="#">Edit Profile</a>
          </div>
        </div>
        <div class="home-page-tabs">
          <ul class="tabs-custom-nav">
            <li>
              <a href="#tab1" class="current">News Feed</a>
            </li>
            <li>
              <a href="#tab2">Friends</a>
            </li>
            <li>
              <a href="#tab3">Market Place</a>
            </li>
          </ul>
          <div class="tabs-custom general">
            <div id="tab1" class="selected tab-content-panel">
              <div class="search-options">
                <div class="mb-3">
                  <input type="email" class="form-control" id="exampleFormControlInput8" placeholder="What in your mind.">
                  <div class="search-user">
                    <img src="{{ asset('theme_assets/images/search-icn-user.svg') }}" alt="">
                  </div>
                  <div class="search-plus">
                    <img src="{{ asset('theme_assets/images/user-plus.svg') }}" alt="">
                  </div>
                </div>
                <div class="">
                  <div class="narrow-arrow">
                    <h4>Follow People</h4>
                    <i class="fa-solid fa-arrow-right"></i>
                  </div>
                  <div class="row user-slider">
                    @foreach ($followSuggestions as $suggestion)
                      <x-frontend.follow-user-card
                        :image="$suggestion['image']"
                        :name="$suggestion['name']"
                        :role="$suggestion['role']"
                      />
                    @endforeach
                  </div>
                </div>
              </div>
            </div>
            <div id="tab2" class="tab-content-panel">
              <!-- <h3>(place nav and tabs anywhere separately) tab 2</h3> -->
            </div>
            <div id="tab3" class="tab-content-panel">
              <!-- <h3>(place nav and tabs anywhere separately) tab 3</h3> -->
            </div>
          </div>
        </div>
        @foreach ($feedPosts as $post)
          <x-frontend.feed-post
            :avatar="$post['avatar']"
            :name="$post['name']"
            :published-at="$post['publishedAt']"
            :content="$postContent"
            :image="$post['image']"
          />
        @endforeach
      </div>
    </div>
  </div>
</section>
@endsection
