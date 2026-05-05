<?php

namespace App\Http\Controllers;

use App\Models\AiTool;
use App\Services\AiToolRunner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AiToolController extends Controller
{
    public function index(Request $request): View
    {
        $customer = $request->user()->portalCustomer();

        return view('ai-tools.index', [
            'tools' => AiTool::query()->active()->orderBy('name')->get(),
            'runs' => $customer->aiToolRuns()->with('tool')->latest()->limit(10)->get(),
            'customer' => $customer,
        ]);
    }

    public function show(Request $request, AiTool $tool): View
    {
        abort_unless($tool->is_active, 404);

        $customer = $request->user()->portalCustomer();
        abort_if($tool->requires_membership && ! $customer->hasActiveMembership(), 403);

        return view('ai-tools.show', [
            'tool' => $tool,
            'runs' => $customer->aiToolRuns()->where('ai_tool_id', $tool->id)->latest()->limit(5)->get(),
            'runsToday' => $this->runsToday($tool, $customer->id),
        ]);
    }

    public function run(Request $request, AiTool $tool, AiToolRunner $runner): RedirectResponse
    {
        abort_unless($tool->is_active, 404);

        $customer = $request->user()->portalCustomer();
        abort_if($tool->requires_membership && ! $customer->hasActiveMembership(), 403);

        if ($this->runsToday($tool, $customer->id) >= $tool->daily_limit) {
            return back()->with('ai_status', 'Daily limit reached for this tool.');
        }

        $data = $request->validate([
            'business_name' => ['required', 'string', 'max:255'],
            'audience' => ['required', 'string', 'max:255'],
            'offer' => ['required', 'string', 'max:255'],
            'goal' => ['nullable', 'string', 'max:255'],
            'tone' => ['nullable', 'string', 'max:255'],
        ]);

        $run = $runner->run($tool, $customer, $data);

        return redirect()
            ->route('ai-tools.show', $tool)
            ->with('ai_status', 'Draft generated and saved.')
            ->with('ai_run_id', $run->id);
    }

    private function runsToday(AiTool $tool, int $customerId): int
    {
        return $tool->runs()
            ->where('customer_id', $customerId)
            ->whereDate('created_at', today())
            ->count();
    }
}
