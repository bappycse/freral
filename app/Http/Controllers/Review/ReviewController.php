<?php

namespace App\Http\Controllers\Review;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
class ReviewController extends Controller {

      function __construct()
    {
        $this->middleware('permission:review-list|review-create|review-edit|review-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:review-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:review-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:review-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $data['reviews'] = Review::with('product')->get();
        $data['products'] = Product::limit(20)->get();
        $data['customers'] = Customer::limit(20)->get();
        return view('admin.pages.reviews.index', $data);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => 'required|integer',
            'customer_id' => 'required|integer',
            'customer_name' => 'required|string',
            'web_id' => 'required|integer',
            'description' => 'required|string',
            'rating' =>'required|integer',
        ]);

        $existingReview = Review::where('product_id', $request->product_id)
            ->where('customer_id', $request->customer_id)
            ->first();

       /* if ($existingReview) {
            return redirect()->back()->withErrors([
                'error' => 'You have already submitted a review for this product.',
            ]);
        }*/

        $data = $request->only([
            'product_id',
            'customer_id',
            'customer_name',
            'web_id',
            'description',
            'rating',
        ]);
        $data['description'] = strip_tags($data['description']);
        $data['review_date'] = now();
        $data['status'] = true;

        Review::create($data);
        return redirect()->back()->with('success', 'Review submitted successfully.');
    }

    public function edit(int $id): JsonResponse
    {
        $review = Review::with('product')->findOrFail($id);
        return response()->json([
            'id' => $review->id,
            'product_id' => $review->product_id,
            'product_name' => $review->product->name ?? '',
            'customer_id' => $review->customer_id,
            'customer_name' => $review->customer_name,
            'web_id' => $review->web_id,
            'description' => strip_tags($review->description),
            'rating' => $review->rating,
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'product_id' => 'required|integer',
            'customer_id' => 'required|integer',
            'customer_name' => 'required|string',
            'web_id' => 'required|integer',
            'description' => 'required|string',
            'rating' => 'required|integer',
        ]);

        $review = Review::findOrFail($id);

        $duplicate = Review::where('product_id', $request->product_id)
            ->where('customer_id', $request->customer_id)
            ->where('id', '!=', $id)
            ->exists();

        if ($duplicate) {
            return back()->withErrors(['duplicate' => 'This customer has already reviewed this product.']);
        }

        $review->update([
            'product_id'    => $request->product_id,
            'customer_id'   => $request->customer_id,
            'customer_name' => $request->customer_name,
            'web_id' =>        $request->web_id,
            'description' =>   $request->description,
            'rating'        => $request->rating,
            'review_date'   => now()->toDateString(),
        ]);

        return redirect()->route('admin.reviews.index')->with('success', 'Review updated successfully.');
    }

    public function statusChange(int $id): RedirectResponse
    {
        $review = Review::findOrFail($id);
        $review->status = !$review->status; // toggle: 1 -> 0, 0 -> 1
        $review->save();
        return back()->with('success', 'Review status updated successfully.');
    }

    public function destroy($id): RedirectResponse
    {
        Review::destroy($id);
        return redirect()->route('admin.reviews.index')->with('success', 'Review deleted successfully.');
    }
    public function productSearch(Request $request): JsonResponse
    {
        $search = $request->q;
        $products = Product::where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('sku', 'like', '%' . $search . '%');
            })
            ->select('id', 'name')
            ->limit(20)
            ->get();

        return response()->json($products->map(function ($product) {
            return ['id' => $product->id, 'text' => $product->name];
        }));
    }
    public function customerSearch(Request $request): JsonResponse
    {
        $search = $request->q;
        $customers = Customer::where('name', 'like', '%' . $search . '%')
            ->select('id', 'name')
            ->limit(20)
            ->get();

        return response()->json($customers->map(function ($customer) {
            return ['id' => $customer->id, 'text' => $customer->name];
        }));
    }

}
