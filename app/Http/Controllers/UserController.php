<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }
    public function index(){ $users = User::withTrashed()->paginate(12); return view('users.index', compact('users')); }
    public function create(){ return view('users.create'); }
    public function store(Request $r){ $d = $r->validate(['name'=>'required','email'=>'required|email|unique:users','password'=>'required|confirmed','profile_photo'=>'nullable|image']); if($r->hasFile('profile_photo')){ $p=$r->file('profile_photo')->store('profile','public'); $d['profile_photo_path']='storage/'.$p; } $d['password']=Hash::make($d['password']); User::create($d); return redirect()->route('users.index')->with('success','User created'); }
    public function edit(User $user){ return view('users.edit', compact('user')); }
    public function update(Request $r, User $user){ $d=$r->validate(['name'=>'required','email'=>'required|email|unique:users,email,'.$user->id,'password'=>'nullable|confirmed','profile_photo'=>'nullable|image']); if($r->hasFile('profile_photo')){ if($user->profile_photo_path){ Storage::disk('public')->delete(str_replace('storage/','',$user->profile_photo_path)); } $p=$r->file('profile_photo')->store('profile','public'); $d['profile_photo_path']='storage/'.$p; } if(!empty($d['password'])){ $d['password']=Hash::make($d['password']); } else { unset($d['password']); } $user->update($d); return redirect()->route('users.index')->with('success','Updated'); }
    public function destroy(User $user){ $user->delete(); return redirect()->route('users.index')->with('success','Deleted'); }
    public function restore($id){ $u=User::withTrashed()->findOrFail($id); $u->restore(); return redirect()->route('users.index')->with('success','Restored'); }
    public function forceDelete($id){ $u=User::withTrashed()->findOrFail($id); if($u->profile_photo_path){ Storage::disk('public')->delete(str_replace('storage/','',$u->profile_photo_path)); } $u->forceDelete(); return redirect()->route('users.index')->with('success','Permanently deleted'); }
}
