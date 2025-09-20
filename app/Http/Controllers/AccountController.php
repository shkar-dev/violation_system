<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'email' => 'required',
            'role' => 'required',
        ]);

        $account = new User();
        $account->name = $request->username;
        $account->email = $request->email;
        $account->role_id = $request->role;
        $account->password = Hash::make($request->password);
        // if ($request->password) {
        // }
        $account->save();
        return redirect()->back()->with('success', 'account created successfully');
    }

    public function delete(Request $request)
    {
        DB::beginTransaction();
        try {
            User::destroy($request->id);
            DB::commit();
            return redirect()->back()->with('success', 'User deleted successfully');
        } catch (Exception $e) {
            DB::rollBack();
            if ($e->getCode() == 23000)
                return redirect()->back()->with('failed', "there was an error deleting the Role");
            return redirect()->back()->with('failed', $e->getMessage());
        }
    }
}
