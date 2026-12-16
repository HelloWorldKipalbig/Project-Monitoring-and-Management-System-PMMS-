<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request; use Illuminate\Support\Facades\Auth;
class AuthController extends Controller { public function showLogin(){return view('auth.login');} public function login(Request $request){$data=$request->validate(['email'=>'required|email','password'=>'required']); if(Auth::attempt($data, $request->boolean('remember')) && Auth::user()->is_active){$request->session()->regenerate(); return redirect()->intended(route('home'));} Auth::logout(); return back()->withErrors(['email'=>'Invalid credentials or inactive account.'])->onlyInput('email');} public function logout(Request $request){Auth::logout();$request->session()->invalidate();$request->session()->regenerateToken();return redirect()->route('login');} }
