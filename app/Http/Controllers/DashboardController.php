<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard e-commerce.
     *
     * @return \Illuminate\View\View
     */
    public function ecommerce(): View
    {
        // Di sini Anda bisa mengambil data dari database di kemudian hari.
        // Contoh data statis untuk ditampilkan di view:
        $total_orders = 20705;
        $total_customers = 84127;
        $total_revenue = 15278;

        // Mengirim data ke view dan menampilkannya
        return view('pages.dashboard.ecommerce', [
            'total_orders' => $total_orders,
            'total_customers' => $total_customers,
            'total_revenue' => $total_revenue,
        ]);
    }
}