<?php

namespace App\Http\Controllers;

use App\Models\User;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UsersExport;

class AdminController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }
    public function index(){ $users = User::paginate(20); return view('admin.index', compact('users')); }
    public function export(){ return Excel::download(new UsersExport, 'users.xlsx'); }
}
