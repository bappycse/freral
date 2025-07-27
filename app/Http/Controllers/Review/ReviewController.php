<?php

namespace App\Http\Controllers\Review;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
class ReviewController extends Controller {
    public function index()
    {
        $data['reviews'] = Review::with('product')->get();
        $data['products'] = Product::limit(100)->get();
        $data['customers'] = Customer::limit(100)->get();
        return view('admin.pages.reviews.index', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'customer_id' => 'required|integer',
            'customer_name' => 'required|string',
            'description' => 'required|string',
            'rating' => 'required|integer',
        ]);

        $existingReview = Review::where('product_id', $request->product_id)
            ->where('customer_id', $request->customer_id)
            ->first();

        if ($existingReview) {
            return redirect()->back()->withErrors([
                'error' => 'You have already submitted a review for this product.',
            ]);
        }

        $data = $request->only([
            'product_id',
            'customer_id',
            'customer_name',
            'description',
            'rating',
        ]);
        $data['description'] = strip_tags($data['description']);
        $data['review_date'] = now();
        $data['status'] = 'Approved';

        Review::create($data);
        return redirect()->back()->with('success', 'Review submitted successfully.');
    }

    public function edit(int $id)
    {
        $review = Review::with('product')->findOrFail($id);
        return response()->json([
            'id' => $review->id,
            'product_id' => $review->product_id,
            'customer_id' => $review->customer_id,
            'customer_name' => $review->customer_name,
            'description' => strip_tags($review->description), // 👈 Optional safety
            'rating' => $review->rating,
        ]);
    }

    public function update(Request $request, int $id)
    {
        // Validate input
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'customer_id' => 'required|integer|exists:customers,id',
            'customer_name' => 'required|string|max:255',
                                    'description' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        // Check if review exists
        $review = Review::findOrFail($id);

        // Check for duplicate (optional: skip if updating same customer/product)
        $duplicate = Review::where('product_id', $request->product_id)
            ->where('customer_id', $request->customer_id)
            ->where('id', '!=', $id)
            ->exists();

        if ($duplicate) {
            return back()->withErrors(['duplicate' => 'This customer has already reviewed this product.']);
        }

        // Update review
        $review->update([
            'product_id'    => $request->product_id,
            'customer_id'   => $request->customer_id,
            'customer_name' => $request->customer_name,
            'description'   => $request->description,
            'rating'        => $request->rating,
            'status'        => 'Approved',               // Auto-approve
            'review_date'   => now()->toDateString(),    // Set current date
        ]);

        return redirect()->route('admin.reviews.index')->with('success', 'Review updated successfully.');
    }


    public function destroy($id)
    {
        Review::destroy($id);
        return redirect()->route('admin.reviews.index')->with('success', 'Review deleted successfully.');
    }
}
