<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use App\Models\Purchase;
use App\Models\Quotation;
use App\Models\Supplier;
use App\Models\Transfer;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
	public function dashboard()
	{
		$sales = ProductOrder::with('customer')->orderBy('id', 'DESC')->take(10)->get();
		$quotations = Quotation::with('customer')->orderBy('id', 'DESC')->take(10)->get();
		$purchases = Purchase::with('supplier')->orderBy('id', 'DESC')->take(10)->get();
		$transfers = Transfer::with('warehouse', 'toWarehouse')->orderBy('id', 'DESC')->take(10)->get();
		$customers = Customer::with('customer_address')->orderBy('id', 'DESC')->take(10)->get();
		$suppliers = Supplier::orderBy('id', 'DESC')->take(10)->get();

		// Create an array to store the previous 12 months
		 $currentDate = Carbon::now();
		$lastMonthStart = $currentDate->copy()->subMonth()->startOfMonth();
		$lastMonthEnd = $currentDate->copy()->subMonth()->endOfMonth();

		$currentMonthStart = $currentDate->copy()->startOfMonth();
		$currentMonthEnd = $currentDate->copy()->endOfMonth();

		$previousMonths = [];
		for ($i = 0; $i < 10; $i++) {
			$month = $currentDate->format('M-Y');
			array_push($previousMonths, $month);

			// Move to the previous month for the next iteration
			$currentDate->subMonth();
		}
		$previousMonths = array_reverse($previousMonths);

		// sale data for chart;
		$monthlySaleSum = [];
		 $salesData = ProductOrder::selectRaw('SUM(grand_total) as total, DATE_FORMAT(order_date, "%b-%Y") as month_year')
			->whereBetween('order_date', [
				now()->subMonths(10)->startOfMonth(),
				$currentMonthEnd
			])
			->groupBy('month_year')
			->orderBy('month_year', 'asc')
			->pluck('total', 'month_year')
			->all();
		$monthlySaleSum = array_map(function ($month) {
			return (float) $month;
		}, array_slice(array_values(array_replace(array_fill(0, 10, 0), $salesData)), -10));



		// Purchase data for chart; purchase_date total_amount
		$monthlyPurchaseSum = [];
		$purchaseData = Purchase::selectRaw('SUM(total_amount) as total, DATE_FORMAT(purchase_date, "%b-%Y") as month_year')
			->whereBetween('purchase_date', [
				now()->subMonths(10)->startOfMonth(),
				$currentMonthEnd
			])
			->groupBy('month_year')
			->orderBy('month_year', 'asc')
			->pluck('total', 'month_year')
			->all();
		$monthlyPurchaseSum = array_map(function ($month) {
			return (float) $month;
		}, array_slice(array_values(array_replace(array_fill(0, 10, 0), $purchaseData)), -10));


		//best selling products

		$lastMonthTopProducts = ProductOrderItem::whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])
			->groupBy('product_id')
			->select('product_name', 'product_sku', \DB::raw('COUNT(*) as order_count'))
			->orderByDesc('order_count')
			->take(10)
			->get();

		$lastMonthTopSellingProducts = [];


		foreach ($lastMonthTopProducts as  $value) {
			$data = [
				$value->product_name . '<br>(' . $value->product_sku . ')',
				$value->order_count
			];
			array_push($lastMonthTopSellingProducts, $data);
		}

		 $thisMonthTopProducts = ProductOrderItem::whereBetween('created_at', [$currentMonthStart, $currentMonthEnd])
			->groupBy('product_id')
			->select('product_name', 'product_sku', \DB::raw('COUNT(*) as order_count'))
			->orderByDesc('order_count')
			->take(10)
			->get();
		$thisMonthTopSellingProducts = [];

		foreach ($thisMonthTopProducts as  $value) {
			$data = [
				$value->product_name . '<br>(' . $value->product_sku . ')',
				$value->order_count
			];
			array_push($thisMonthTopSellingProducts, $data);
		}


		return view('admin.pages.dashboard', compact(
			'sales',
			'quotations',
			'purchases',
			'transfers',
			'customers',
			'suppliers',
			'previousMonths',
			'monthlySaleSum',
			'monthlyPurchaseSum',
			'lastMonthTopSellingProducts',
			'thisMonthTopSellingProducts',
		));
	}

	function solution($s)
	{
		$total_number = strlen($s);
		$new_letter_array = array($s);
		$n = 0;
		for ($i = 0; $i <= $total_number; $i++) {
			if ($i % 2 == 0) {
				$arr[$i] = $new_letter_array[$i];
			} else {
				$n = $total_number - $i;
				$arr[$i] = $new_letter_array[$n];
			}
			if ($i >= $n) {
				exit;
			}
		}
		print_r($arr);
		//echo implode(" ",$arr);
	}
}
