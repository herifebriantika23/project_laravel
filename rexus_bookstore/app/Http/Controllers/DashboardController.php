<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung total data untuk kartu statistik
        $totalBooks = Book::count();
        $totalCategories = Category::count();
        $totalPublishers = Publisher::count();
        $totalStock = Book::sum('stock');

        // Ambil 5 kategori teratas (bisa disesuaikan)
        $categories = Category::withCount('books')
            ->withSum('books', 'stock') // untuk area chart
            ->take(5)
            ->get();

        // Siapkan data untuk Chart.js
        $chartLabels = $categories->pluck('name');
        $chartValues = $categories->pluck('books_count');      
        $chartStockValues = $categories->pluck('books_sum_stock'); 

        // Kirim semua data ke view
        return view('dashboard.index', compact(
            'totalBooks',
            'totalCategories',
            'totalPublishers',
            'totalStock',
            'chartLabels',
            'chartValues',
            'chartStockValues'
        ));
    }
}
