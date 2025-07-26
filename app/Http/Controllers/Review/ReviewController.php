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

        $data['review_date'] = now();
        $data['status'] = 'Approved';

        Review::create($data);
        return redirect()->back()->with('success', 'Review submitted successfully.');
    }

    public function edit($id)
    {
        $review = Review::with('product', 'customer')->findOrFail($id);
        return response()->json($review);
    }

    public function update(Request $request, int $id) {
        Review::find($id)->update($request->only([
            'product_id',
            'customer_id',
            'customer_name',
            'description',
            'rating']));
    }

    public function destroy($id)
    {
        Review::destroy($id);
    }
}
