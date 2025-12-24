<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\User_wallet_history;
use App\Models\Booking_table;
use App\Models\Partner_review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


use PDF;

class PDFController extends Controller
{

    public function generatePDF(Request $request){
        $user__id = $request->user__id; 
        $startDate = $request->startDate; 
        $endDate = $request->endDate; 

		$user_data = User::where('id', $user__id)->first();

		$data_count = User_wallet_history::selectRaw('SUM(partner_amount) as price_total,SUM(shipping_cost) as shipping_total, COUNT(user_wallet_history.id) as total_orders, users.assign_payment as assignpayment')
			->join('users', 'user_wallet_history.supplier_id', '=', 'users.id')
			->whereDate('user_wallet_history.created_at', '>=', $startDate)
			->whereDate('user_wallet_history.created_at', '<=', $endDate)
			->where('user_wallet_history.status', 'completed')
			->where('supplier_id', $user__id)
			->groupBy('users.assign_payment')
			->get();

		$order_users_list = Booking_table::select('booking_table.*' , 'users.name as partner_user_name', 'users.email as partner_user_email', 'customers.name as user_name', 'customers.email as user_email')
		->join('users', 'booking_table.profile_id', '=', 'users.id')
		->join('users as customers', 'booking_table.user_id', '=', 'customers.id')
		->whereDate('booking_table.created_at', '>=', $startDate)
		->whereDate('booking_table.created_at', '<=', $endDate)
		->where('booking_table.payment_status', 'completed')
		->where('booking_table.profile_id', $user__id)
		->get();


		$order_users_list_count = Booking_table::select('booking_table.service_name', 'booking_table.price','booking_table.payment_status', DB::raw('COUNT(booking_table.service_name) AS count'))
		->whereDate('booking_table.created_at', '>=', $startDate)
		->whereDate('booking_table.created_at', '<=', $endDate)
		->where('booking_table.profile_id', $user__id)
		->where('booking_table.payment_status', 'completed')
		->groupBy('booking_table.service_name')
		->get();

		$reviews = Partner_review::select('partner_reviews.*', 'booking_table.service_name', 'users.name as customer_name')
		->join('users', 'partner_reviews.user_id', '=', 'users.id')
		->join('booking_table', function($join) {
			$join->on('partner_reviews.partner_id', '=', 'booking_table.profile_id')
				->on('partner_reviews.booking_id', '=', 'booking_table.id');
		})
		->whereDate('partner_reviews.created_at', '>=', $startDate)
		->whereDate('partner_reviews.created_at', '<=', $endDate)
		->where('partner_reviews.partner_id', $user__id)
		->orderBy('partner_reviews.rating', 'DESC')
		->groupBy('partner_reviews.id')
		->limit(3)
		->get(); 
		
		$reviews_count = DB::table(DB::raw('(SELECT 1 AS rating
		UNION SELECT 2
		UNION SELECT 3
		UNION SELECT 4
		UNION SELECT 5) AS sequence'))
		->leftJoin('partner_reviews', function ($join) use ($user__id, $startDate, $endDate) {
		$join->on('sequence.rating', '=', 'partner_reviews.rating')
		->where('partner_reviews.partner_id', '=', $user__id)
		->whereDate('partner_reviews.created_at', '>=', $startDate)
		->whereDate('partner_reviews.created_at', '<=', $endDate);
		})
		->select('sequence.rating', DB::raw('COALESCE(COUNT(partner_reviews.rating), 0) AS count'))
		->groupBy('sequence.rating')
		->orderBy('sequence.rating', 'DESC')
		->get();
		
			
			if(isset($data_count[0]['price_total']) && isset($data_count[0])){
			}else{
				$pdf = PDF::loadView('pdf.report', ['err' => 'No result found !']);
				return $pdf->download('report.pdf');
				return;
			}

			$price_total   = $data_count[0]->price_total ?? 0;
			$shipping_total   = $data_count[0]->shipping_total ?? 0;
         	$price_total = $price_total + $shipping_total;

			$assignpayment = $data_count[0]->assignpayment ?? 0;
			// if(isset($price_total)){
			// 	$price_total = $price_total * ($assignpayment/100);
			// }
			$total_orders  = $data_count[0]->total_orders ?? 0;

            $data = [
                'title' => 'Report',
                'data_count' => $data_count,
                'order_users_list' => $order_users_list,
                'reviews' => $reviews,
                'reviews_count' => $reviews_count,
                'price_total' => $price_total,
                'assignpayment' => $assignpayment,
                'total_orders' => $total_orders,
                'startDate' => $startDate,
                'endDate' => $endDate,
                'user_data' => $user_data,
                'order_users_list_count' => $order_users_list_count,
            ];
            $pdf = PDF::loadView('pdf.report', $data);
            return $pdf->download('report.pdf');

    }



	public function generatePDFsummary(Request $request){
        $user__id = $request->user__id; 
		$user_data = User::where('id', $user__id)->first();
		$order_users_list = Booking_table::select(
			'booking_table.*' , 
			'users.name as partner_user_name', 
			'users.email as partner_user_email', 
			'customers.name as user_name', 
			'customers.email as user_email',
			'user_wallet_history.is_cancelled',
			\DB::raw('MONTH(booking_table.booking_date) as month'),
            \DB::raw('YEAR(booking_table.booking_date) as year')
		)
		->join('user_wallet_history', 'user_wallet_history.id', '=', 'booking_table.order_id')
		->join('users', 'booking_table.profile_id', '=', 'users.id')
		->join('users as customers', 'booking_table.user_id', '=', 'customers.id')
		// ->where('booking_table.payment_status', 'completed')
		->where('booking_table.profile_id', $user__id)
		->orderBy('booking_table.booking_date')
		->get();
		$completed_count = 0;
		foreach ($order_users_list as $order) {
		   if ($order['payment_status'] === 'completed') {
			   $completed_count++;
		   }
		}
		$pending_count = 0;
		foreach ($order_users_list as $order) {
		   if ($order['payment_status'] === 'in-progress') {
			   $pending_count++;
		   }
		}
		$cancelled_count = 0;
		foreach ($order_users_list as $order) {
		   if ($order['is_cancelled'] == '1') {
			   $cancelled_count++;
		   }
		}
		$total_order = count($order_users_list); // total order
		$completed_order = $completed_count; // completed order 
		$pending_order = $pending_count; // completed order 
		$cancelled_order = $cancelled_count; // cancelled order 
		$data = [
			'total_order' => $total_order,
			'completed_order' => $completed_order,
			'pending_order' => $pending_order,
			'cancelled_order' => $cancelled_order,
			'title' => 'Report',
			'order_users_list' => $order_users_list,
			'user_data' => $user_data,
		];
		$pdf = PDF::loadView('pdf.summary_report', $data);
		return $pdf->download('summary_report.pdf');

    }

}