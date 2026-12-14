@extends('template')

@section('content')

<div class="payment-container">

    <h1>Payment Management</h1>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error-message">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="payment-card">
        <h2>Add or Update Patient Balance</h2>

        <form action="{{ route('payments.store') }}" method="POST" class="payment-form">
            @csrf

            <label for="patient_id">Select Patient</label>

            <select name="patient_id" id="patient_id" required>
                <option value="">Choose a Patient</option>

                @foreach($patients as $patient)
                    <option value="{{ $patient->id }}"
                        @selected(old('patient_id') == $patient->id)>
                        {{ $patient->first_name }}
                        {{ $patient->last_name }}
                        (ID: {{ $patient->id }})
                    </option>
                @endforeach
            </select>

            <label for="total_due">Total Amount Due ($)</label>

            <input
                type="number"
                name="total_due"
                id="total_due"
                step="0.01"
                min="0"
                max="99999999.99"
                value="{{ old('total_due') }}"
                required
            >

            <button type="submit" class="payment-btn">
                Save Balance
            </button>
        </form>

        <form action="{{ route('payments.update-charges') }}"
              method="POST"
              class="payment-form">

            @csrf

            <label for="billing_patient_id">Patient ID</label>

            <select name="patient_id" id="billing_patient_id" required>
                <option value="">Choose a Patient</option>

                @foreach($patients as $patient)
                    <option value="{{ $patient->id }}">
                        {{ $patient->first_name }}
                        {{ $patient->last_name }}
                        (ID: {{ $patient->id }})
                    </option>
                @endforeach
            </select>

            <button type="submit" class="payment-btn">
                Update Charges
            </button>

        </form>
    </div>

    <div class="payment-card">
        <h2>Patient Balances</h2>

        <div class="table-wrapper">
            <table class="payment-table">
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Total Due</th>
                        <th>Last Updated</th>
                        <th>Make Payment</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td>
                                @if($payment->patient)
                                    {{ $payment->patient->first_name }}
                                    {{ $payment->patient->last_name }}
                                @else
                                    Unknown Patient
                                @endif
                            </td>

                            <td>
                                ${{ number_format($payment->total_due, 2) }}
                            </td>

                            <td>
                                {{ $payment->last_updated_date->format('m/d/Y') }}
                            </td>

                            <td>
                                @if($payment->total_due > 0)
                                    <form
                                        action="{{ route('payments.pay', $payment->id) }}"
                                        method="POST"
                                        class="payment-action-form"
                                    >
                                        @csrf

                                        <input
                                            type="number"
                                            name="amount"
                                            step="0.01"
                                            min="0.01"
                                            max="{{ $payment->total_due }}"
                                            placeholder="Amount"
                                            required
                                        >

                                        <button type="submit" class="payment-btn">
                                            Pay
                                        </button>
                                    </form>
                                @else
                                    <span class="paid-status">
                                        Paid in Full
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                No payment records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection