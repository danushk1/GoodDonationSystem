<?php

namespace App\Http\Controllers;

use App\Http\Requests\DonationRequest;
use App\Models\DonationTransaction;
use App\Models\Product;
use App\Models\User;
use App\Services\DonationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class DonationController extends Controller
{
    public function __construct(private DonationService $donationService)
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $this->authorize('viewAny', DonationTransaction::class);
        $donations = DonationTransaction::with(['user', 'items.product'])->paginate(10);
        return view('donations.index', compact('donations'));
    }

    public function create()
    {
        $this->authorize('create', DonationTransaction::class);
        $products = Product::with('inventory')->get();
        $users = User::all();
        return view('donations.create', compact('products', 'users'));
    }

    public function store(DonationRequest $request): JsonResponse
    {
        $user = Auth::user();
        Log::info('DonationController store started', [
            'user_id' => $user->id,
            'request_data' => $request->validated(),
            'roles' => $user->getRoleNames(),
            'permissions' => $user->getAllPermissions()->pluck('name'),
        ]);

        $this->authorize('create', DonationTransaction::class);

        try {
            $transaction = $this->donationService->createDonation($request->validated(), Auth::user());
            Log::info('Donation created successfully', ['transaction_id' => $transaction->id]);
            return response()->json(['success' => true, 'message' => 'Donation recorded successfully!']);
        } catch (\Exception $e) {
            Log::error('Donation creation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->validated(),
            ]);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function history()
    {
        $this->authorize('viewAny', DonationTransaction::class);
        $history = DonationTransaction::where('user_id', Auth::id())->with('items.product')->paginate(10);
        return view('donations.history', compact('history'));
    }
}