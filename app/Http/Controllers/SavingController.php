<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;

class SavingController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }
    public function dashboard(){ $user = Auth::user(); $saving = $user->saving; $transactions = $user->transactions()->latest()->limit(10)->get(); return view('dashboard', compact('user','saving','transactions')); }
    public function topUp(Request $r){ $r->validate(['amount'=>'required|numeric|min:1']); $user = Auth::user(); $saving = $user->saving; $saving->balance += $r->amount; $saving->save(); Transaction::create(['user_id'=>$user->id,'type'=>'topup','amount'=>$r->amount,'note'=>$r->note]); return back()->with('success','Top up successful'); }
    public function withdraw(Request $r){ $r->validate(['amount'=>'required|numeric|min:1']); $user = Auth::user(); $saving = $user->saving; if($saving->balance < $r->amount){ return back()->withErrors(['amount'=>'Insufficient balance']); } $saving->balance -= $r->amount; $saving->save(); Transaction::create(['user_id'=>$user->id,'type'=>'withdraw','amount'=>$r->amount,'note'=>$r->note]); return back()->with('success','Withdraw successful'); }
}
