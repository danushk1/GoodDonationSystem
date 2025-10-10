<?php
// app/Http/Controllers/DashboardController.php
namespace App\Http\Controllers;

use App\Services\DonationService;
use App\Services\InventoryService;
use Illuminate\Support\Collection;
class DashboardController extends Controller
{
    public function __construct(
        private DonationService $donationService,
        private InventoryService $inventoryService
    ) {}

    public function index()
{
    $topProducts = collect($this->donationService->getTopDonatedProducts());
    $topDonators = collect($this->donationService->getTopDonators());
    $lowStock = collect($this->inventoryService->getLowStockProducts());

    // Chart data
    $chartData = [
        'labels' => $topProducts->pluck('label'),
        'data' => $topProducts->pluck('data'),
    ];

    return view('dashboard', compact('topProducts', 'topDonators', 'lowStock', 'chartData'));
}
}
