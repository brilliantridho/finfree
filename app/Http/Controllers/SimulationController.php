<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Simulation;


class SimulationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_type' => 'required|in:KPR,Mobil,Motor,Laptop,Lainnya',
            'item_name' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:1',
            'down_payment' => 'required|numeric|min:0',
            'interest_rate' => 'required|numeric|min:0',
            'interest_type' => 'required|in:Flat,Efektif',
            'tenor_months' => 'required|integer|min:1',
        ]);

        $principal = $validated['price'] - $validated['down_payment'];

        if ($validated['interest_type'] === 'Flat') {
            $monthly_interest = ($principal * $validated['interest_rate'] / 100) / 12;
            $monthly_payment = ($principal / $validated['tenor_months']) + $monthly_interest;
            $total_interest = $monthly_interest * $validated['tenor_months'];
            $total_payment = $principal + $total_interest;
        } else {
            // Untuk tahap awal, tetap gunakan logika flat
            $monthly_payment = 0;
            $total_interest = 0;
            $total_payment = 0;
        }

        $simulation = Simulation::create([
            ...$validated,
            'monthly_payment' => $monthly_payment,
            'total_interest' => $total_interest,
            'total_payment' => $total_payment,
            
        ]);

        return view('simulations.result', compact('simulation'));
    }

    public function create()
        {
            return view('simulations.create');
        }

}
