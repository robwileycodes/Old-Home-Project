<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\HealthcareUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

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

            $payment->save();
        });

        return redirect()->route('payments.index')
            ->with('success', 'Simulated payment recorded successfully.');
    }

    public function updateCharges(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|integer|exists:healthcare_users,id',
        ]);

        $patientId = $request->integer('patient_id');

        $patient = HealthcareUser::where('id', $patientId)
            ->where('role', 'patient')
            ->firstOrFail();

        $result = DB::transaction(function () use ($patient) {

            $today = Carbon::today();

            $admission = DB::table('patients')
                ->where('user_id', $patient->id)
                ->first();

            if (!$admission || !$admission->admission_date) {
                throw ValidationException::withMessages([
                    'patient_id' => 'This patient needs an admission date before billing.',
                ]);
            }

            $admissionDate = Carbon::parse($admission->admission_date)
                ->startOfDay();

            if ($admissionDate->gt($today)) {
                throw ValidationException::withMessages([
                    'patient_id' => 'Admission date cannot be in the future.',
                ]);
            }

            $payment = Payment::where('patient_id', $patient->id)
                ->lockForUpdate()
                ->first();

            if (!$payment) {
                $payment = Payment::create([
                    'patient_id' => $patient->id,
                    'total_due' => 0,
                    'last_updated_date' => $admissionDate
                        ->copy()
                        ->subDay()
                        ->toDateString(),
                ]);
            }

            $lastUpdate = Carbon::parse($payment->last_updated_date)
                ->startOfDay();

            if ($lastUpdate->gte($today)) {
                return [
                    'updated' => false,
                    'charges' => 0,
                ];
            }

            $start = $lastUpdate->copy()->addDay();

            if ($start->lt($admissionDate)) {
                $start = $admissionDate->copy();
            }

            $days = (int) $start->diffInDays($today) + 1;

            $dailyCents = $days * 1000;

            $appointmentCount = DB::table('appointments')
                ->where('patient_id', $patient->id)
                ->whereDate('appointment_date', '>=', $start->toDateString())
                ->whereDate('appointment_date', '<=', $today->toDateString())
                ->where('status', '!=', 'cancelled')
                ->count();

            $appointmentCents = $appointmentCount * 5000;

            $prescriptions = DB::table('prescriptions')
                ->where('patient_id', $patient->id)
                ->whereDate('created_at', '<=', $today->toDateString())
                ->get();

            $medicineCents = 0;

            foreach ($prescriptions as $prescription) {
                $medicineStart = Carbon::parse($prescription->created_at)
                    ->startOfDay();

                if ($medicineStart->lt($start)) {
                    $medicineStart = $start->copy();
                }

                $medicineEnd = $today->copy();

                if ($prescription->duration_days !== null) {
                    $prescribedEnd = Carbon::parse($prescription->created_at)
                        ->startOfDay()
                        ->addDays($prescription->duration_days - 1);

                    if ($prescribedEnd->lt($medicineEnd)) {
                        $medicineEnd = $prescribedEnd;
                    }
                }

                if ($medicineStart->lte($medicineEnd)) {
                    $medicineDays = (int) $medicineStart
                        ->diffInDays($medicineEnd) + 1;

                    $medicineCents += (int) round(
                        ($medicineDays * 500) / 30
                    );
                }
            }

            $newChargesCents =
                $dailyCents +
                $appointmentCents +
                $medicineCents;

            $existingCents = (int) round(
                ((float) $payment->total_due) * 100
            );

            $newTotalCents = $existingCents + $newChargesCents;

            if ($newTotalCents > 9999999999) {
                throw ValidationException::withMessages([
                    'patient_id' => 'The calculated balance exceeds the allowed maximum.',
                ]);
            }

            $payment->total_due = number_format(
                $newTotalCents / 100,
                2,
                '.',
                ''
            );

            $payment->last_updated_date = $today->toDateString();

            $payment->save();

            return [
                'updated' => true,
                'charges' => $newChargesCents / 100,
            ];
        });

        if (!$result['updated']) {
            return redirect()->route('payments.index')
                ->with('success', 'Charges are already up to date.');
        }

        return redirect()->route('payments.index')
            ->with(
                'success',
                'Billing updated. Added $' .
                number_format($result['charges'], 2) .
                ' in charges.'
            );
    }
}