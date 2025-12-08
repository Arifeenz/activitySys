<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $foundUsers = collect();
        
        if ($search) {
            // Search Users
            $foundUsers = User::with('team')
                ->where('name', 'like', "%{$search}%")
                ->orWhere('citizen_id', 'like', "%{$search}%")
                ->get();
                
            // Search Teams logic could be here too, but listing filtered teams is easier via displaying them in groups.
        }

        // Fetch teams Grouped
        // We will fetch ALL teams and group them in View or here.
        // If sorting A1..A5, alphabetical sort on name helps.
        
        $teamsQuery = Team::with('leader')->withCount('members')->orderBy('name');
        
        if ($search) {
             $teamsQuery->where('name', 'like', "%{$search}%");
        }
        
        $allTeams = $teamsQuery->get();
        
        // Group by computed group name
        $groupedTeams = $allTeams->groupBy(function($team) {
            $name = $team->name;
            if (str_contains($name, 'ผู้บริหาร') || str_contains($name, 'Executive')) return 'Executives';
            if (str_contains($name, 'สนับสนุน') || str_contains($name, 'Support')) return 'Support';
            if (str_contains($name, 'A')) return 'A';
            if (str_contains($name, 'B')) return 'B';
            return 'Other';
        });

        // Sort keys manually to ensure order: Executives, Support, A, B, Other
        $sortedGroups = collect();
        foreach (['Executives', 'Support', 'A', 'B', 'Other'] as $key) {
            if ($groupedTeams->has($key)) {
                $sortedGroups->put($key, $groupedTeams->get($key));
            }
        }
        // Add any remaining definition if needed, but our logic covers all.
        $groupedTeams = $sortedGroups;

        return view('admin.teams.index', compact('groupedTeams', 'search', 'foundUsers'));
    }

    // ... Other methods (store, edit, update, destroy, show, addMember...) remain mostly same ...
    // Store needs to handle group_name if we want to allow creating grouped teams.
    // For now, let's update Store/Update to accept group_name if form provides it.

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:teams,name',
        ]);
        
        // Auto-assign group based on name
        $name = $request->name;
        $groupName = 'Other';
        if (str_starts_with($name, 'Team A') || str_starts_with($name, 'A')) {
            $groupName = 'A';
        } elseif (str_starts_with($name, 'Team B') || str_starts_with($name, 'B')) {
            $groupName = 'B';
        }

        Team::create([
            'name' => $name,
            'group_name' => $groupName
        ]);

        return redirect()->route('admin.teams.index')
                         ->with('success', 'Team created successfully.');
    }
    
    public function update(Request $request, Team $team)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:teams,name,' . $team->id,
            'group_name' => 'nullable|string|max:10',
        ]);

        $team->update($request->only('name', 'group_name'));
        return redirect()->route('admin.teams.index')
                         ->with('success', 'Team updated successfully.');
    }
    
    // Copying over other methods to ensure file is complete since I'm overwriting
    public function edit(Team $team)
    {
        return view('admin.teams.edit', compact('team'));
    }

    public function destroy(Team $team)
    {
        $team->delete(); 
        User::where('team_id', $team->id)->update(['team_id' => null]);
        return redirect()->route('admin.teams.index')
                         ->with('success', 'Team deleted successfully.');
    }

    public function show(Team $team)
    {
        $team->load('leader', 'members');
        $availableUsers = User::whereNull('team_id')->orderBy('name')->get();
        return view('admin.teams.show', compact('team', 'availableUsers'));
    }

    public function addMember(Request $request, Team $team)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);
        $user = User::findOrFail($request->user_id);
        $user->team_id = $team->id;
        $user->save();
        return back()->with('success', 'Member added successfully.');
    }

    public function removeMember(Team $team, User $user)
    {
        if ($user->team_id != $team->id) {
            return back()->withErrors(['error' => 'User is not in this team.']);
        }
        $user->team_id = null;
        if ($team->leader_id == $user->id) {
            $team->leader_id = null;
            $team->save();
            $user->role = 'user';
        }
        $user->save();
        return back()->with('success', 'Member removed successfully.');
    }

    public function setLeader(Team $team, User $user)
    {
        if ($user->team_id != $team->id) {
            return back()->withErrors(['error' => 'User must be a member first.']);
        }
        if ($team->leader_id && $team->leader_id !== $user->id) {
            $oldLeader = User::find($team->leader_id);
            if ($oldLeader) {
                $oldLeader->role = 'user';
                $oldLeader->save();
            }
        }
        $user->role = 'leader';
        $user->save();
        $team->leader_id = $user->id;
        $team->save();
        return back()->with('success', 'Leader updated successfully.');
    }
}
