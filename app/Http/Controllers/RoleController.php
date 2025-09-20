<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    public function add(Request $request)
    {

        $request->validate([
            'role' => 'required|string|max:255',
        ]);

        // Save the role to the database
        DB::beginTransaction();
        try {
            $role = Role::create([
                'role' => $request->role,
            ]);
            DB::commit();
            return redirect()->back()->with('success', 'Role created');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('failed', 'Role failed to be created');
        }
    }

    public function deleteRole(Request $request)
    {
        DB::beginTransaction();
        try {
            Role::destroy($request->id);
            DB::commit();
            return redirect()->back()->with('success', 'Role deleted successfully');
        } catch (Exception $e) {
            DB::rollBack();
            if ($e->getCode() == 23000)
                return redirect()->back()->with('failed', "there was an error deleting the Role");
            return redirect()->back()->with('failed', $e->getMessage());
        }
    }
}
