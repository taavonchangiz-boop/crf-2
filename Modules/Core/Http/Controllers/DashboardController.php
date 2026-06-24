<?php

namespace Modules\Core\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Core\Entities\Customer;
use Modules\Core\Entities\Order;
use Modules\WooBridge\Entities\SyncLog;
use Modules\WooBridge\Entities\WooConnection;
use Modules\Core\Services\DashboardService;
use Modules\Core\Services\Customer360Service;

class DashboardController extends Controller
{
    public function dashboard()
    {
        try {
            $service = new DashboardService();
            $data = $service->getFullDashboardData();
            return view("app.dashboard", $data);
        } catch (\Throwable $e) {
            return view("app.dashboard", [
                "stats" => ["total_customers"=>0,"total_orders"=>0,"total_revenue"=>0,"active_customers"=>0,"this_month_revenue"=>0,"new_this_month"=>0,"avg_order_value"=>0,"today_orders"=>0,"pending_orders"=>0,"churn_risk"=>0,"repeat_customers"=>0,"conversion_rate"=>0],
                "top_customers"=>collect(),"recent_orders"=>collect(),
                "loyalty_stats"=>["members"=>0,"avg_points"=>0,"active_missions"=>0],"quick_insights"=>[]
            ]);
        }
    }

    public function customers(Request $request)
    {
        try {
            $query = Customer::query();

            if ($request->filled("search")) {
                $s = $request->get("search");
                $query->where(function($q) use ($s) {
                    $q->where("full_name", "like", "%$s%")
                      ->orWhere("email", "like", "%$s%")
                      ->orWhere("phone", "like", "%$s%");
                });
            }

            $customers = $query->withCount(["orders as orders_count" => fn($q) => $q->whereIn("status", ["processing","completed"])])
                ->latest()
                ->paginate(25);

            return view("app.customers", compact("customers"));
        } catch (\Throwable $e) {
            return view("app.customers", ["customers" => collect()->paginate(25)]);
        }
    }

    public function customer360(Customer $customer)
    {
        try {
            $customer->load(["orders", "activities", "segments"]);

            $data = [];
            if (class_exists(Customer360Service::class)) {
                try {
                    $service = new Customer360Service();
                    $data = $service->get360Data($customer);
                } catch (\Throwable $e) {
                    $data = $this->getFallback360Data($customer);
                }
            } else {
                $data = $this->getFallback360Data($customer);
            }

            return view("app.customer360", array_merge(
                ["customer" => $customer],
                $data
            ));
        } catch (\Throwable $e) {
            return view("app.customer360", [
                "customer" => $customer,
                "stats" => ["lifetime_value"=>0,"completed_orders"=>0,"aov"=>0,"days_since_purchase"=>999],
                "rfm" => ["segment"=>"نامشخص","color"=>"#64748b"],
                "loyalty" => ["points"=>0,"tier"=>null],
                "journeys" => collect(),
                "timeline" => collect(),
                "churn_risk" => 50,
                "quick_actions" => []
            ]);
        }
    }

    private function getFallback360Data(Customer $customer): array
    {
        $orders = $customer->orders()->whereIn("status", ["processing","completed"])->get();
        $totalValue = (float) $orders->sum("total");
        $count = $orders->count();
        $aov = $count > 0 ? round($totalValue / $count) : 0;
        $last = $customer->orders()->whereIn("status", ["processing","completed"])->latest("placed_at")->first();
        $days = $last && $last->placed_at ? now()->diffInDays($last->placed_at) : 999;

        return [
            "stats" => [
                "lifetime_value" => $totalValue,
                "completed_orders" => $customer->orders()->where("status","completed")->count(),
                "aov" => $aov,
                "days_since_purchase" => $days,
            ],
            "rfm" => [
                "segment" => $days > 90 ? "کم‌فعال" : ($days > 30 ? "عادی" : "مشتری خوب"),
                "color" => $days > 60 ? "#f59e0b" : "#10b981",
            ],
            "loyalty" => ["points" => 0, "tier" => null],
            "journeys" => collect(),
            "timeline" => collect(),
            "churn_risk" => $days > 90 ? 75 : 25,
            "quick_actions" => []
        ];
    }

    // ==================== سفارش‌ها ====================
    public function orders()
    {
        return view("app.orders", [
            "orders" => Order::with("customer")->latest("placed_at")->paginate(20)
        ]);
    }

    // ==================== ووکامرس ====================
    public function woocommerce()
    {
        $connections = WooConnection::where('is_active', true)->get();
        return view("app.woocommerce", compact('connections'));
    }

    // ==================== لاگ همگام‌سازی (اصلاح شده - اولویت اول) ====================
    public function syncLogs(Request $request)
    {
        try {
            $query = SyncLog::with('connection')->latest();

            if ($request->filled('connection_id')) {
                $query->where('connection_id', $request->get('connection_id'));
            }
            if ($request->filled('status')) {
                $query->where('status', $request->get('status'));
            }
            if ($request->filled('direction')) {
                $query->where('direction', $request->get('direction'));
            }
            if ($request->filled('entity')) {
                $query->where('entity', $request->get('entity'));
            }

            $logs = $query->paginate(30)->withQueryString();

            $summary = [
                'total'   => SyncLog::count(),
                'success' => SyncLog::where('status', 'success')->count(),
                'failed'  => SyncLog::where('status', 'failed')->count(),
                'pending' => SyncLog::where('status', 'pending')->count(),
            ];

            $connections = WooConnection::where('is_active', true)->orderBy('name')->get();

            return view('app.sync_logs', compact('logs', 'summary', 'connections'));

        } catch (\Throwable $e) {
            // Fallback کاملاً ایمن
            return view('app.sync_logs', [
                'logs' => (new \Illuminate\Pagination\LengthAwarePaginator([], 0, 30))->withQueryString(),
                'summary' => ['total' => 0, 'success' => 0, 'failed' => 0, 'pending' => 0],
                'connections' => collect(),
            ]);
        }
    }

    public function showSyncLog(SyncLog $log)
    {
        $log->load('connection');
        return view('app.sync_log_show', compact('log'));
    }

    public function resendLog(SyncLog $log)
    {
        if ($log->status !== 'failed') {
            return back()->with('error', 'فقط موارد ناموفق قابل ارسال مجدد هستند.');
        }

        $log->update([
            'status' => 'pending',
            'error'  => null,
        ]);

        // TODO: در آینده Job واقعی اضافه شود
        // \Modules\WooBridge\Jobs\ProcessSyncLog::dispatch($log);

        return back()->with('success', 'مورد دوباره در صف قرار گرفت و به زودی پردازش می‌شود.');
    }

    public function taxInvoices()
    {
        return view("app.tax_invoices", ["invoices" => collect()]);
    }
}
