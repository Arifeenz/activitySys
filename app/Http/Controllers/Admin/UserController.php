<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Team;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()->with('team');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('citizen_id', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $teams = Team::all();
        return view('admin.users.create', compact('teams'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'citizen_id' => 'required|numeric|digits:13|unique:users,citizen_id',
            'name' => 'required|string|max:255',
            'team_id' => 'nullable|exists:teams,id',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,leader,user',
        ]);

        User::create([
            'citizen_id' => $request->citizen_id,
            'name' => $request->name,
            'password' => Hash::make($request->password),
            'team_id' => $request->team_id,
            'role' => $request->role,
            'position' => $request->position,
            'work_group' => $request->work_group,
            'religion' => $request->religion,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $teams = Team::all();
        return view('admin.users.edit', compact('user', 'teams'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'citizen_id' => 'required|numeric|digits:13|unique:users,citizen_id,' . $user->id,
            'name' => 'required|string|max:255',
            'team_id' => 'nullable|exists:teams,id',
        ]);

        $data = $request->except(['password']);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }

    public function showImportForm()
    {
        return view('admin.users.import');
    }

    public function import(Request $request)
    {
        set_time_limit(300); // Increase execution time limit to 5 minutes

        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt',
        ]);

        $file = $request->file('csv_file');
        $handle = fopen($file->getPathname(), 'r');
        
        // Skip header
        fgetcsv($handle); 

        // 1. Pre-load Teams to reduce DB queries
        // Key: Trimmed Name, Value: ID
        $teamsToCheck = []; 
        // We will cache teams as we go or pre-load. Pre-loading all might be good.
        $teamsCache = Team::pluck('id', 'name')->mapWithKeys(function ($item, $key) {
            return [trim($key) => $item];
        })->toArray();

        // 2. Pre-hash password (HUGE Performance Gain)
        $defaultPasswordHash = Hash::make('123456');

        DB::beginTransaction();
        try {
            while (($row = fgetcsv($handle)) !== false) {
                // Mapping:
                // 0: citizen_id, 1: name, 2: position, 3: work_group, 4: religion, 5: team, 6: role
                if (count($row) < 7) continue;

                $citizen_id = trim($row[0]);
                $name = trim($row[1]);
                $position = trim($row[2]);
                $work_group = trim($row[3]);
                $religion = trim($row[4]);
                $teamName = trim($row[5]);
                $role = strtolower(trim($row[6])); 
                // Default role if empty or valid
                if (!in_array($role, ['admin', 'leader', 'user'])) {
                    $role = 'user';
                }

                // Resolve Team
                $teamId = null;
                if (!empty($teamName)) {
                    if (isset($teamsCache[$teamName])) {
                        $teamId = $teamsCache[$teamName];
                    } else {
                        // Create and Cache
                        $newTeam = Team::create(['name' => $teamName]);
                        $teamId = $newTeam->id;
                        $teamsCache[$teamName] = $teamId;
                    }
                }

                // Check and Upsert User
                $user = User::where('citizen_id', $citizen_id)->first();
                
                if (!$user) {
                    // Create New
                    $user = new User();
                    $user->citizen_id = $citizen_id;
                    $user->password = $defaultPasswordHash; // Use pre-hashed
                    $user->role = $role;
                } else {
                    // Update Existing (Do NOT reset password)
                     // Optional: If you want to force role update? Yes.
                    $user->role = $role;
                }
                
                // Common Fields Update
                $user->name = $name;
                $user->position = $position;
                $user->work_group = $work_group;
                $user->religion = $religion;
                $user->team_id = $teamId;
                $user->save();
            }
            DB::commit();
            return redirect()->route('admin.users.import')->with('success', 'Imported successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error importing CSV: ' . $e->getMessage()]);
        }
    }
}
