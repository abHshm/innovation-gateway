<?php

namespace App\Http\Controllers;

use App\Models\Idea;
use App\Models\Partner;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Project::with('owner')->latest();
        if (! $user->isStaff()) {
            $query->where('owner_id', $user->id);
        }
        if ($request->filled('stage')) {
            $query->where('stage', $request->stage);
        }

        return view('projects.index', ['projects' => $query->paginate(10)->withQueryString()]);
    }

    public function show(Request $request, Project $project)
    {
        $this->ensureCanView($request, $project);
        $project->load(['owner', 'updates.user', 'partners', 'idea']);

        return view('projects.show', [
            'project' => $project,
            'allPartners' => Partner::where('status', 'active')->whereNotIn('id', $project->partners->pluck('id'))->get(),
        ]);
    }

    /** Turn an approved idea into an incubated project. */
    public function storeFromIdea(Request $request, Idea $idea)
    {
        abort_unless($idea->status === 'approved', 422, __('Only approved ideas can be incubated.'));

        if ($idea->project) {
            return redirect()->route('projects.show', $idea->project);
        }

        $project = Project::create([
            'idea_id' => $idea->id,
            'owner_id' => $idea->user_id,
            'title' => $idea->title,
            'description' => $idea->summary,
            'stage' => 'incubating',
            'start_date' => now(),
        ]);

        return redirect()->route('projects.show', $project)->with('success', __('The project has entered incubation.'));
    }

    public function updateStage(Request $request, Project $project)
    {
        $data = $request->validate(['stage' => 'required|in:'.implode(',', Project::STAGES)]);
        $project->update($data);

        return back()->with('success', __('Project stage updated.'));
    }

    public function addUpdate(Request $request, Project $project)
    {
        $this->ensureCanView($request, $project);
        $data = $request->validate(['body' => 'required|string|max:2000']);
        $project->updates()->create($data + ['user_id' => $request->user()->id]);

        return back()->with('success', __('Update posted.'));
    }

    public function attachPartner(Request $request, Project $project)
    {
        $data = $request->validate(['partner_id' => 'required|exists:partners,id']);
        $project->partners()->syncWithoutDetaching([$data['partner_id']]);

        return back()->with('success', __('Partner linked to the project.'));
    }

    public function detachPartner(Project $project, Partner $partner)
    {
        $project->partners()->detach($partner->id);

        return back()->with('success', __('Partner removed from the project.'));
    }

    private function ensureCanView(Request $request, Project $project): void
    {
        $user = $request->user();
        abort_unless($user->isStaff() || $project->owner_id === $user->id, 403);
    }
}
