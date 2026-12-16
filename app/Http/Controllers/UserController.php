<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class UserController extends Controller
{
    private function admin(Request $request): void { abort_unless($request->user()->isAdmin(), 403); }
    public function index(Request $request) { $this->admin($request); return view('users.index', ['users'=>User::orderBy('name')->get()]); }
    public function create(Request $request) { $this->admin($request); return view('users.form', ['account'=>new User]); }
    public function store(Request $request) { $this->admin($request); $data=$this->validated($request, true); $data['password']=Hash::make($data['password']); User::create($data); return redirect()->route('users.index')->with('success','Credential created.'); }
    public function edit(Request $request, User $user) { $this->admin($request); return view('users.form', ['account'=>$user]); }
    public function update(Request $request, User $user) { $this->admin($request); $data=$this->validated($request, false); if (!empty($data['password'])) $data['password']=Hash::make($data['password']); else unset($data['password']); $user->update($data); return redirect()->route('users.index')->with('success','Credential updated.'); }
    public function destroy(Request $request, User $user) { $this->admin($request); abort_if($user->is($request->user()), 422, 'You cannot delete your own administrator account.'); $user->delete(); return back()->with('success','Credential deleted.'); }
    private function validated(Request $request, bool $requiredPassword): array { return $request->validate(['name'=>'required|string|max:255','email'=>'required|email|max:255|unique:users,email,'.($request->route('user')?->id ?? 'NULL'),'role'=>'required|in:admin,engineer,staff,user','is_active'=>'nullable|boolean','password'=>($requiredPassword?'required|':'nullable|').'string|min:8|confirmed']); }
}
