<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Agent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function top10ProductsSold()
    {
        // $topProducts = OrderDetail::select('product_id', DB::raw('SUM(qty) as total_qty_sold'))
        //     ->with('product') // Assuming OrderDetail has a relationship to Product
        //     ->groupBy('product_id')
        //     ->orderByDesc('total_qty_sold')
        //     ->limit(10)
        //     ->get();

        return response()->json(OrderDetail::top10ProductsSold());
    }

    public function top10CustomersByPurchase()
    {
        // $topCustomers = Order::select('customer_id', DB::raw('SUM(payment_final) as total_purchase'))
        //     ->with('customer.user') // Assuming Order has a relationship to Customer
        //     ->groupBy('customer_id')
        //     ->orderByDesc('total_purchase')
        //     ->limit(10)
        //     ->get();

        return response()->json(Order::top10CustomersByPurchase());
    }

    public function top10AgentsByCustomerAcquisition()
    {
        // $topAgents = Agent::select('agent.id', 'agent.store_name', DB::raw('COUNT(customer.id) as total_customers_acquired'))
        //     ->join('customer', 'agent.id', '=', 'customer.referral_id')
        //     ->groupBy('agent.id', 'agent.store_name')
        //     ->orderByDesc('total_customers_acquired')
        //     ->limit(10)
        //     ->get();

        return response()->json(Agent::top10ByCustomerAcquisition());
    }

    public function listOrders(Request $request)
    {
        $query = Order::with(['customer.user', 'orderDetails.product']);

        // Filter by delivery_date range
        if ($request->has('start_date') && $request->start_date != '' && $request->has('end_date') && $request->end_date != '') {
            $startDate = $request->start_date;
            $endDate = $request->end_date;
            $query->whereBetween(DB::raw('DATE(delivery_date)'), [$startDate, $endDate]);
        }

        // Search by order invoice_id, customer name, etc.
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('invoice_id', 'like', '%' . $search . '%')
                  ->orWhere('name', 'like', '%' . $search . '%') // Order name
                  ->orWhereHas('customer.user', function($q_user) use ($search) {
                      $q_user->where('first_name', 'like', '%' . $search . '%')
                             ->orWhere('last_name', 'like', '%' . $search . '%');
                  });
            });
        }

        $orders = $query->paginate(10); // Paginate orders
        return response()->json($orders);
    }

    public function showOrder($id)
    {
        $order = Order::with(['customer.user', 'orderDetails.product'])->findOrFail($id);
        return response()->json($order);
    }
}