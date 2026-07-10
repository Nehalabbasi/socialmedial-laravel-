@php
    $sidebarOptions = [
        ['icon' => 'theme_assets/images/boxes-shape.svg', 'href' => 'index.php', 'label' => 'News Feed'],
        ['icon' => 'theme_assets/images/icon-new-1.svg', 'href' => 'user-screen-2.php', 'label' => 'Explore'],
        ['icon' => 'theme_assets/images/broken-chain.svg', 'href' => 'kindness-chain.php', 'label' => 'Kindness Chain'],
        ['icon' => 'theme_assets/images/icon-new-3.svg', 'label' => 'Random Act'],
        ['icon' => 'theme_assets/images/broken-chain.svg', 'href' => 'my-kindness-chain.php', 'label' => 'My Kindness Chain'],
        ['icon' => 'theme_assets/images/icon-new-4.svg', 'href' => 'favorites.php', 'label' => 'Favorite'],
        ['icon' => 'theme_assets/images/icon-new-5.svg', 'label' => 'Notifications'],
        ['icon' => 'theme_assets/images/icon-new-6.svg', 'href' => 'chat-screen.php', 'label' => 'Message'],
        ['icon' => 'theme_assets/images/broken-chain.svg', 'label' => 'Start New Chain'],
        ['icon' => 'theme_assets/images/icon-new-7.svg', 'href' => 'user-screen-4.php', 'label' => 'Market Place'],
        ['iconClass' => 'fa-solid fa-users', 'href' => 'groups.php', 'label' => 'Groups'],
    ];

    $friends = [
        ['image' => 'theme_assets/images/cynthia-cox.png', 'name' => 'Cynthia Cox', 'lastSeen' => '11min'],
        ['image' => 'theme_assets/images/side-bar-user-1.png', 'name' => 'Danny Quinn', 'online' => true],
        ['image' => 'theme_assets/images/side-bar-user-2.png', 'name' => 'Morgan', 'lastSeen' => '11min'],
        ['image' => 'theme_assets/images/side-bar-user-3.png', 'name' => 'Stanley Burton', 'online' => true],
        ['image' => 'theme_assets/images/side-bar-user-4.png', 'name' => 'Allen Anderson', 'online' => true],
        ['image' => 'theme_assets/images/side-bar-user-5.png', 'name' => 'Lucas West', 'lastSeen' => '11min'],
        ['image' => 'theme_assets/images/side-bar-user-6.png', 'name' => 'Danny Moore', 'lastSeen' => '11min'],
        ['image' => 'theme_assets/images/side-bar-user-7.png', 'name' => 'Jason Gutrierrez', 'online' => true],
        ['image' => 'theme_assets/images/side-bar-user-8.png', 'name' => 'Jesus Cooper', 'online' => true],
        ['image' => 'theme_assets/images/side-bar-user-9.png', 'name' => 'Joshua Hunt', 'lastSeen' => '11min'],
        ['image' => 'theme_assets/images/side-bar-user-10.png', 'name' => 'Jimmy Maxell', 'online' => true],
        ['image' => 'theme_assets/images/side-bar-user-4.png', 'name' => 'Allen Anderson', 'online' => true],
    ];
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>KindSoulz</title>
	<meta property="og:locale" content="en_US" />
	<meta property="fb:app_id" content="" />
	<meta property="og:type" content="article" />
	<meta property="og:title" content="" />
	<meta property="og:description" content="" />
	<meta property="og:site_name" content="" />
	<meta property="og:image" content="" />
	<meta property="og:image:secure_url" content="" />
	<meta property="og:image:width" content="1024" />
	<meta property="og:image:height" content="576" />
	<meta name="twitter:card" content="summary" />
	<meta name="twitter:site" content="" />
	<meta name="twitter:title" content="" />
	<meta name="twitter:description" content="" />
	<meta name="twitter:image" content="" />
	<meta name="twitter:image:alt" content="" />
	<link rel="icon" href="/favicon.ico" type="image/x-icon" />
	<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
	<link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
	<link href="css/slick.css" rel="stylesheet">
	<!-- LIBRARIES -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
	<!-- CUSTOM CSS -->
	<link rel="stylesheet" href="{{ asset('theme_assets/css/style.css') }}">
	<link rel="stylesheet" href="{{ asset('theme_assets/css/bootstrap.css') }}">
	<link rel="stylesheet" href="{{ asset('theme_assets/css/jquery.fancybox.min.css') }}">
	<link rel="stylesheet" href="{{ asset('theme_assets/css/slick.css') }}">
</head>

<body>
    <header>
        <section class="header-sec">
            <div class="container-fluid">
                <div class="row">
                <div class="col-md-3">
                    <div class="main-logo">
                        <img src="{{ asset('theme_assets/images/logo.png')}}" alt="">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="search-field">
                    <div class="mb-3">
                        <input type="email" class="form-control" id="exampleFormControlInput6" placeholder="Search">
                        <span><i class="fa-solid fa-magnifying-glass"></i></span>
                    </div>
                    </div>
                </div>
                <div class="col-md-3">
                  <ul class="site-icons">
                        <li> <a href="#"><i class="fa-solid fa-user-plus"></i></a> </li>
                        <li> <a href="#"><i class="fa-regular fa-comment-dots"></i></a> </li>
                        <li> <a href="#"><i class="fa-regular fa-bell"></i></a> </li>
                        <li> <a href="posts.php"> <img src="{{ asset('theme_assets/images/user-profile.png')}}" alt=""> </a> </li>
                    </ul>
                  </div>
                </div>
            </div>
        </section>
    </header>
    <div class="left-side-bar">
        <div class="user-info">
            <img src="{{ asset('theme_assets/images/user-profile.png') }}" alt="">
            <p>Noah Olivia Fernandes<br> <span>@nolivia</span></p>
        </div>
        @foreach ($sidebarOptions as $option)
            <x-frontend.sidebar-option
                :icon="$option['icon'] ?? null"
                :icon-class="$option['iconClass'] ?? null"
                :href="$option['href'] ?? null"
                :label="$option['label']"
            />
        @endforeach
    </div>
    <main class="app-container">
        @yield('content')

        <div class="friend-list">
            <div class="freind_suggest_heading">
                <h4>Your Freinds</h4>
            </div>
            @foreach ($friends as $friend)
                <x-frontend.friend-list-item
                    :image="$friend['image']"
                    :name="$friend['name']"
                    :last-seen="$friend['lastSeen'] ?? null"
                    :online="$friend['online'] ?? false"
                />
            @endforeach
            <div class="input_user_search">
                <span><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="text" placeholder="search....">
            </div>
        </div>
</main>
<script src="{{ asset('theme_assets/js/jquery.min.js') }}"></script>
<script  src="{{ asset('theme_assets/js/bootstrap.min.js') }}"></script>
<script  src="{{ asset('theme_assets/js/slick.js') }}"></script>
<!--<script  src="js/jquery.fancybox.min.js"></script>-->
<script  src="{{ asset('theme_assets/js/wow.js') }}"></script>
<script  src="{{ asset('theme_assets/js/functions.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.js"integrity="sha512-WNZwVebQjhSxEzwbettGuQgWxbpYdoLf7mH+25A7sfQbbxKeS5SQ9QBf97zOY4nOlwtksgDA/czSTmfj4DUEiQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
<script>
    AOS.init();
</script>
</body>
</html>
