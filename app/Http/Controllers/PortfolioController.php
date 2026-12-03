<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    /**
     * Display the portfolio home page.
     */
    public function index(Request $request): View
    {
        $projectsUnavailable = false;

        try {
            $projects = Project::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();
        } catch (\Throwable $e) {
            Log::warning('Database connection failed while loading portfolio projects: '.$e->getMessage());
            $projects = collect();
            $projectsUnavailable = true;
        }

        $categories = [
            'all' => 'All Projects ('.$projects->count().')',
            'full-stack' => 'Web Applications ('.$projects->where('category', 'full-stack')->count().')',
            'backend-api' => 'Backend & APIs ('.$projects->where('category', 'backend-api')->count().')',
            'dev-tool' => 'Developer Tools ('.$projects->where('category', 'dev-tool')->count().')',
            'personal-site' => 'Personal Websites ('.$projects->where('category', 'personal-site')->count().')',
        ];

        return view('portfolio', [
            'projects' => $projects,
            'categories' => $categories,
            'projectsUnavailable' => $projectsUnavailable,
        ]);
    }

    /**
     * Return JSON data for an individual project modal or inspection.
     */
    public function show(Project $project): JsonResponse
    {
        return response()->json([
            'project' => $project,
        ]);
    }

    /**
     * Store an incoming contact message.
     */
    public function contact(StoreContactMessageRequest $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();
        unset($validated['company_hp']);

        try {
            $message = ContactMessage::create([
                ...$validated,
                'ip_address' => $request->ip(),
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed to save contact message to database: '.$e->getMessage());
            $message = new ContactMessage([
                ...$validated,
                'ip_address' => $request->ip(),
            ]);
        }

        try {
            $adminEmail = config('mail.admin_address', 'gamergoblin889@gmail.com');
            Mail::to($adminEmail)->send(new ContactMessageReceived($message));
        } catch (\Throwable $e) {
            Log::error('Failed to dispatch contact message email: '.$e->getMessage());
        }

        $successText = 'Thanks for getting in touch, '.$message->name.'! I have received your message and will reply to '.$message->email.' as soon as I can.';

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $successText,
            ], 201);
        }

        return redirect()
            ->to(url()->previous().'#contact')
            ->with('success', $successText);
    }
}
