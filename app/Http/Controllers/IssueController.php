<?php

namespace App\Http\Controllers;

use App\Http\Requests\IssueRequest;
use App\Models\IssueTransaction;
use App\Models\Product;
use App\Models\User;
use App\Services\IssueService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class IssueController extends Controller
{
    public function __construct(private IssueService $issueService)
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $issues = IssueTransaction::with(['user', 'items.product'])->paginate(10);
        return view('issues.index', compact('issues'));
    }

    public function create()
    {
        $products = Product::with('inventory')->get();
        $users = User::all();
        return view('issues.create', compact('products', 'users'));
    }

    public function store(IssueRequest $request): JsonResponse
    {
        Log::info('IssueController store started', [
            'user_id' => Auth::id(),
            'request_data' => $request->validated(),
            'roles' => Auth::user()->getRoleNames(),
            'permissions' => Auth::user()->getAllPermissions()->pluck('name'),
        ]);

        $this->authorize('create', IssueTransaction::class);

        try {
            $transaction = $this->issueService->createIssue($request->validated(), Auth::user());
            Log::info('Issue created successfully', ['transaction_id' => $transaction->id]);
            return response()->json(['success' => true, 'message' => 'Issue recorded successfully!']);
        } catch (\Exception $e) {
            Log::error('Issue creation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->validated(),
            ]);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function history()
    {
        $history = IssueTransaction::where('user_id', Auth::id())->with('items.product')->paginate(10);
        return view('issues.history', compact('history'));
    }
}