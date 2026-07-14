<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddTeamMemberRequest;
use App\Http\Requests\StoreTeamRequest;
use App\Http\Requests\UpdateTeamRequest;
use App\Models\Team;
use App\Models\User;
use App\Notifications\TeamMemberAddedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class TeamController extends Controller
{
    public function index(Request $request)
    {
        $teams = $request->user()->teams()->with('owner', 'members')->get();

        return Inertia::render('Teams/TeamList', ['teams' => $teams]);
    }

    public function store(StoreTeamRequest $request)
    {
        $team = Team::create([
            'owner_id' => $request->user()->id,
            'name' => $request->input('name'),
            'description' => $request->input('description'),
        ]);

        $team->members()->attach($request->user()->id, ['role' => 'owner']);

        return Inertia::location(route('teams.show', $team));
    }

    public function show(Team $team)
    {
        $this->authorizeTeam($team);

        return Inertia::render('Teams/TeamDetails', [
            'team' => $team->load('owner', 'members', 'projects'),
        ]);
    }

    public function update(UpdateTeamRequest $request, Team $team)
    {
        $this->authorizeAdmin($team);

        $team->update($request->validated());

        return back();
    }

    public function destroy(Team $team)
    {
        $this->authorizeAdmin($team);

        $team->delete();

        return Inertia::location(route('teams.index'));
    }

    public function addMember(AddTeamMemberRequest $request, Team $team)
    {
        $this->authorizeAdmin($team);

        $user = User::where('email', $request->input('email'))->first();

        if (! $user) {
            return back()->withErrors(['email' => 'No user found with this email address.']);
        }

        if ($user->id === auth()->id()) {
            return back()->withErrors(['email' => 'You cannot add yourself to the team.']);
        }

        if ($team->members()->where('user_id', $user->id)->exists()) {
            return back()->withErrors(['email' => 'This user is already a member of the team.']);
        }

        DB::transaction(function () use ($team, $user, $request) {
            $team->members()->attach($user->id, ['role' => $request->input('role')]);

            $user->notify(new TeamMemberAddedNotification(
                $team,
                $request->user(),
                $request->input('role'),
            ));
        });

        return back()->with('success', "{$user->name} has been added to the team.");
    }

    public function removeMember(Team $team, int $user)
    {
        $this->authorizeAdmin($team);

        if (! $team->members()->where('user_id', $user)->exists()) {
            return back()->withErrors(['user' => 'User is not a member of this team.']);
        }

        $team->members()->detach($user);

        return back();
    }

    protected function authorizeTeam(Team $team): void
    {
        abort_unless(
            $team->owner_id === auth()->id() || $team->members()->where('user_id', auth()->id())->exists(),
            403,
            'You are not a member of this team.'
        );
    }

    protected function authorizeAdmin(Team $team): void
    {
        $userId = auth()->id();

        if ($team->owner_id === $userId) {
            return;
        }

        $member = $team->members()->where('user_id', $userId)->first();

        abort_unless(
            $member && in_array($member->pivot->role, ['owner', 'admin']),
            403,
            'Only team owners and admins can perform this action.'
        );
    }
}
