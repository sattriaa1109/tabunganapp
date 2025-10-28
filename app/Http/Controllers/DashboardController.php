<?php

namespace App\Http\Controllers;

use App\Models\Savings;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {
        $totalIncome = Savings::where('type', 'income')->sum('amount');
        $totalExpenses = Savings::where('type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpenses;

        return view('dashboard.index', compact('totalIncome', 'totalExpenses', 'balance'));
    }
}
