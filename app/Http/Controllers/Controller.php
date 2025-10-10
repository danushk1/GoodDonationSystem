<?php
// app/Http/Controllers/Controller.php - Corrected: Extend BaseController and use traits inside the class
namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    /**
     * The "booted" method of the class.
     *
     * @return void
     */
    protected function booted()
    {
        //
    }

    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
}