<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio</title>
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
</head>
<body>
    <nav>
        <div class="logo">
            <h2>Portfolio</h2>
        </div>
        <ul class="nav-links">
            <li><a href="{{asset('skill')}}">Skill</a></li>
            <li><a href="{{asset('about')}}">About</a></li>
            <li><a href="{{asset('service')}}">Services</a></li>
            <li><a href="#">Contact</a></li>
        </ul>
    </nav>
    <div class="main">
        <div class="content">
            <div class="introText">
                <h3>Hello,It's Me</h3>
                <h1>Raja</h1>
                <h3>And I'm</h3>
                <p>a Developer with extensive experience for over 1 years.<br>
                    expertise is to create and website design,Frontend design,and....</p>
            </div>
            <div class="user">
                <img style="border:2px solid black; border-radius:50px;" src="{{ asset('image/raja.png') }}" alt="My Photo" width="305">
            </div>
        </div>
        <div class="customerReview">
            <div class="reviews-container">
                <div class="review-cards">
                    @foreach($reviews as $review)
                    <div class="card">
                        <p>{{ $review->userReview }}</p>
                        <span>- {{ $review->userName }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="userReviewForm">
                <h2>Submit Your Review</h2>
                @if(session('success'))
               <div class="alert alert-success">{{ session('success') }}</div>
               @endif
                <form id="reviewForm" method="post" action="/review" autocomplete="off">
                    @csrf
                    <label for="userName">Name:</label>
                    <input type="text" id="userName" name="userName" required>
                    <label for="userReview">Review:</label>
                    <textarea id="userReview" name="userReview" required></textarea>
                    <button type="submit">Submit Review</button>
                </form>
            </div>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>