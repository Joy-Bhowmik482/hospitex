@extends('includePage')

@section('title', 'Patient profile | Hospitex')

@section('content')
<div class="patient-profile">
    <header class="patient-profile-header">
        <div>
            <a class="patient-back-link" href="{{ route('patients.index') }}">← Patient directory</a>
            <h1>{{ $patient->first_name }} {{ $patient->last_name }}</h1>
            <p><span data-print-reference-source>Patient record #{{ str_pad($patient->id, 5, '0', STR_PAD_LEFT) }}</span> · {{ $patient->status }}</p>
        </div>
        <a class="app-button-primary" href="{{ route('patients.edit', $patient) }}">Edit patient</a>
    </header>

    <section class="patient-summary" aria-label="Patient record summary">
        <article><span>Appointments</span><strong>{{ number_format($patient->appointments_count) }}</strong></article>
        <article><span>Admissions</span><strong>{{ number_format($patient->admissions_count) }}</strong></article>
        <article><span>Lab orders</span><strong>{{ number_format($patient->lab_orders_count) }}</strong></article>
        <article><span>Invoices</span><strong>{{ number_format($patient->invoices_count) }}</strong></article>
    </section>

    <div class="patient-profile-grid">
        <section class="patient-card" aria-labelledby="patient-details-title">
            <div class="patient-card-heading"><h2 id="patient-details-title">Patient details</h2></div>
            <dl class="patient-fields">
                <div><dt>Age</dt><dd>{{ $patient->age ?: 'Not recorded' }}</dd></div>
                <div><dt>Gender</dt><dd>{{ $patient->gender }}</dd></div>
                <div><dt>Email</dt><dd><a href="mailto:{{ $patient->email }}">{{ $patient->email }}</a></dd></div>
                <div><dt>Phone</dt><dd><a href="tel:{{ $patient->phone }}">{{ $patient->phone }}</a></dd></div>
                <div class="patient-field-wide"><dt>Address</dt><dd>{{ $patient->address ?: 'Not recorded' }}</dd></div>
                <div><dt>Blood type</dt><dd>{{ $patient->blood_type ?: 'Not recorded' }}</dd></div>
                <div><dt>Date admitted</dt><dd>{{ $patient->date_admitted?->format('d M Y') ?? 'Not recorded' }}</dd></div>
            </dl>
        </section>

        <section class="patient-card" aria-labelledby="patient-medical-title">
            <div class="patient-card-heading"><h2 id="patient-medical-title">Medical information</h2></div>
            <dl class="patient-fields patient-fields-single">
                <div><dt>Allergies</dt><dd>{{ $patient->allergies ?: 'None recorded' }}</dd></div>
                <div><dt>Medical conditions</dt><dd>{{ $patient->medical_conditions ?: 'None recorded' }}</dd></div>
                <div><dt>Emergency contact</dt><dd>{{ $patient->emergency_contact_name ?: 'Not recorded' }}</dd></div>
                <div><dt>Emergency phone</dt><dd>
                    @if ($patient->emergency_contact_phone)
                        <a href="tel:{{ $patient->emergency_contact_phone }}">{{ $patient->emergency_contact_phone }}</a>
                    @else
                        Not recorded
                    @endif
                </dd></div>
                @if ($patient->notes)
                    <div><dt>Notes</dt><dd class="whitespace-pre-line">{{ $patient->notes }}</dd></div>
                @endif
            </dl>
        </section>
    </div>

    <div class="patient-history-grid">
        <section class="patient-card" aria-labelledby="patient-appointments-title">
            <div class="patient-card-heading">
                <h2 id="patient-appointments-title">Appointments</h2>
                <span>{{ $patient->appointments_count }} total</span>
            </div>
            @forelse ($patient->appointments as $appointment)
                <a class="patient-history-item" href="{{ route('appointments.show', $appointment) }}">
                    <span><strong>{{ $appointment->appointment_date?->format('d M Y, H:i') }}</strong>
                        <span>{{ $appointment->doctor?->name ?? 'Doctor not assigned' }} · {{ $appointment->status }}</span></span>
                    <span aria-hidden="true">›</span>
                </a>
            @empty
                <p class="patient-history-empty">No appointments recorded.</p>
            @endforelse
        </section>

        <section class="patient-card" aria-labelledby="patient-admissions-title">
            <div class="patient-card-heading">
                <h2 id="patient-admissions-title">Admissions</h2>
                <span>{{ $patient->admissions_count }} total</span>
            </div>
            @forelse ($patient->admissions as $admission)
                <a class="patient-history-item" href="{{ route('admissions.show', $admission) }}">
                    <span><strong>{{ $admission->admission_no }} · {{ $admission->status }}</strong>
                        <span>{{ $admission->department?->name ?? 'Department not recorded' }} · {{ $admission->admitted_at?->format('d M Y') }}</span></span>
                    <span aria-hidden="true">›</span>
                </a>
            @empty
                <p class="patient-history-empty">No admissions recorded.</p>
            @endforelse
        </section>

        <section class="patient-card" aria-labelledby="patient-labs-title">
            <div class="patient-card-heading">
                <h2 id="patient-labs-title">Laboratory orders</h2>
                <span>{{ $patient->lab_orders_count }} total</span>
            </div>
            @forelse ($patient->labOrders as $order)
                <a class="patient-history-item" href="{{ route('lab-orders.show', $order) }}">
                    <span><strong>{{ $order->order_no }}</strong>
                        <span>{{ ucfirst(str_replace('_', ' ', $order->status)) }} · {{ $order->ordered_at?->format('d M Y') }}
                            @if ($order->items->isNotEmpty())
                                · {{ $order->items->count() }} test{{ $order->items->count() === 1 ? '' : 's' }}
                            @endif
                        </span></span>
                    <span aria-hidden="true">›</span>
                </a>
            @empty
                <p class="patient-history-empty">No laboratory orders recorded.</p>
            @endforelse
        </section>

        <section class="patient-card" aria-labelledby="patient-invoices-title">
            <div class="patient-card-heading">
                <h2 id="patient-invoices-title">Invoices</h2>
                <span>{{ $patient->invoices_count }} total</span>
            </div>
            @forelse ($patient->invoices as $invoice)
                <a class="patient-history-item" href="{{ route('invoices.show', $invoice) }}">
                    <span><strong>{{ $invoice->invoice_no }} · {{ $invoice->status }}</strong>
                        <span>{{ $invoice->invoice_date?->format('d M Y') }} · {{ number_format((float) $invoice->net_total, 2) }}</span></span>
                    <span aria-hidden="true">›</span>
                </a>
            @empty
                <p class="patient-history-empty">No invoices recorded.</p>
            @endforelse
        </section>
    </div>
</div>
@endsection
