<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\HealthcareUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('patient')->get();

        $patients = HealthcareUser::where('role', 'patient')->get();

        return view('payments', compact('payments', 'patients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:healthcare_users,id',
            'total_due' => 'required|numeric|min:0|max:99999999.99|decimal:0,2',
        ]);

        $patient = HealthcareUser::where('id', $validated['patient_id'])
            ->where('role', 'patient')
            ->firstOrFail();

        $payment = Payment::where('patient_id', $patient->id)->first();

        if ($payment) {
            $payment->update([
                'total_due' => $validated['total_due'],
                'last_updated_date' => now()->toDateString(),
            ]);
        } else {
            Payment::create([
                'patient_id' => $patient->id,
                'total_due' => $validated['total_due'],
                'last_updated_date' => now()->toDateString(),
            ]);
        }

        return redirect()->route('payments.index')
            ->with('success', 'Payment balance saved successfully.');
    }

    public function pay(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|gt:0|max:99999999.99|decimal:0,2',
        ]);

        DB::transaction(function () use ($payment, $validated) {
            $payment = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            $dueCents = (int) round(((float) $payment->total_due) * 100);
            $paidCents = (int) round(((float) $validated['amount']) * 100);

            if ($paidCents > $dueCents) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment cannot exceed the remaining balance.',
                ]);
            }

            $payment->total_due = number_format(
                ($dueCents - $paidCents) / 100,
                2,
                '.',
                ''
            );

            $payment->last_updated_date = now()->toDateString();
            $payment->save();
        });

        return redirect()->route('payments.index')
            ->with('success', 'Simulated payment recorded successfully.');
    }
}