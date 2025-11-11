<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
    // Page show karne ke liye (reviews ke saath)
    public function index()
    {
        // Database se reviews fetch karenge
        $reviews = Review::latest()->get();

        // Aapka main portfolio page (jisme cards aur form hai)
        return view('index', compact('reviews'));
    }

    // Form page (agar alag rakhna ho)
    public function create()
    {
        return view('reviewform');
    }

    // Review save karne ka code
    public function store(Request $request)
    {
        $request->validate([
            'userName' => 'required|string|max:255',
            'userReview' => 'required|string',
        ]);

        $review = new Review();
        $review->userName = $request->userName;
        $review->userReview = $request->userReview;
        $review->save();

        // Save hone ke baad index page pe redirect karenge
        return redirect('/')->with('success','successfull');
    }
}