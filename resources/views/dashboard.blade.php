@extends('includePage')

@section('title', 'Dashboard | Hospitex')

@section('content')
@php
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good Morning' : ($hour < 18 ? 'Good Afternoon' : 'Good Evening');
    $patientAction = $quickActions->firstWhere('route', 'patients.create');
    $appointmentsModule = $modules->firstWhere('route', 'appointments.index');
    $dashboardStats = collect($stats)->keyBy('label');
    $heroMetrics = collect([
        ['label' => 'Appointments today', 'stat' => $dashboardStats->get("Today's appointments")],
        ['label' => 'Active doctors', 'stat' => $dashboardStats->get('Active doctors')],
        ['label' => 'Available beds', 'stat' => $dashboardStats->get('Available beds')],
    ])->filter(fn (array $metric): bool => is_array($metric['stat']))->values();
@endphp

<svg class="dashboard-icon-sprite" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
    <symbol id="icon-users" viewBox="0 0 24 24">
        <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
        <circle cx="10" cy="7" r="4"/>
        <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
    </symbol>
    <symbol id="icon-calendar" viewBox="0 0 24 24">
        <rect x="3" y="5" width="18" height="16" rx="2"/>
        <path d="M16 3v4M8 3v4M3 11h18"/>
        <path d="m9 16 2 2 4-4"/>
    </symbol>
    <symbol id="icon-stethoscope" viewBox="0 0 24 24">
        <path d="M6 3v5a4 4 0 0 0 8 0V3M4 3h4M12 3h4"/>
        <path d="M10 12v2a5 5 0 0 0 10 0v-1"/>
        <circle cx="20" cy="11" r="2"/>
        <path d="M15 19v1a2 2 0 0 0 4 0v-1"/>
    </symbol>
    <symbol id="icon-clipboard" viewBox="0 0 24 24">
        <rect x="5" y="4" width="14" height="17" rx="2"/>
        <path d="M9 4.5V3h6v1.5M9 11h6M9 15h6"/>
    </symbol>
    <symbol id="icon-bed" viewBox="0 0 24 24">
        <path d="M3 18V6M3 15h18v6M21 18V9a2 2 0 0 0-2-2h-6v8"/>
        <path d="M3 11h5a2 2 0 0 1 2 2v2M7 10h1"/>
    </symbol>
    <symbol id="icon-flask" viewBox="0 0 24 24">
        <path d="M9 3h6M10 3v7l-5.3 8.2A2.5 2.5 0 0 0 6.8 22h10.4a2.5 2.5 0 0 0 2.1-3.8L14 10V3"/>
        <path d="M8 16h8"/>
    </symbol>
    <symbol id="icon-shield-check" viewBox="0 0 24 24">
        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/>
        <path d="m9 12 2 2 4-4"/>
    </symbol>
    <symbol id="icon-receipt" viewBox="0 0 24 24">
        <path d="M4 3v18l3-2 3 2 2-2 3 2 2-2 3 2V3l-3 2-3-2-2 2-3-2-3 2-3-2Z"/>
        <path d="M9 9h6M9 13h6M9 17h3"/>
    </symbol>
    <symbol id="icon-box" viewBox="0 0 24 24">
        <path d="m12 3 9 5-9 5-9-5 9-5Z"/>
        <path d="M3 8v9l9 5 9-5V8M12 13v9M7.5 5.5l9 5"/>
    </symbol>
    <symbol id="icon-chart" viewBox="0 0 24 24">
        <path d="M3 3v18h18M8 15l4-4 3 3 6-7"/>
        <path d="M16 7h5v5"/>
    </symbol>
    <symbol id="icon-settings" viewBox="0 0 24 24">
        <path d="M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8Z"/>
        <path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.6a8 8 0 0 1-1.5.9l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.5-.9l-1.7.6-1.4-2.4 1.4-1.1a7 7 0 0 1 0-1.8l-1.4-1.1 1.4-2.4 1.7.6a8 8 0 0 1 1.5-.9l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.5.9l1.7-.6 1.4 2.4-1.4 1.1a7 7 0 0 1 0 1.7Z" transform="translate(-1 -2)"/>
    </symbol>
    <symbol id="icon-arrow-up-right" viewBox="0 0 24 24">
        <path d="M7 17 17 7M8 7h9v9"/>
    </symbol>
    <symbol id="icon-plus" viewBox="0 0 24 24">
        <path d="M12 5v14M5 12h14"/>
    </symbol>
</svg>

<div class="dashboard">
    <section class="dashboard-hero" aria-labelledby="dashboard-title">
        <time class="dashboard-date" datetime="{{ now()->toDateString() }}">
            <span class="dashboard-date-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <rect x="3.5" y="5" width="17" height="16" rx="3"></rect>
                    <path d="M8 3.5v3M16 3.5v3M3.5 10h17"></path>
                </svg>
            </span>
            <span>
                <span class="dashboard-date-label">Today · {{ now()->format('l') }}</span>
                <strong>{{ now()->format('d M Y') }}</strong>
            </span>
        </time>
        <div class="dashboard-hero-copy">
            <p class="dashboard-eyebrow"><span aria-hidden="true"></span> HOSPITEX CARE WORKSPACE</p>
            <h1 id="dashboard-title">{{ $greeting }}, <span>{{ auth()->user()->name }}</span></h1>
            <p class="dashboard-hero-description">Your hospital operations, connected and under control.</p>
            <div class="dashboard-hero-actions">
                @if ($patientAction)
                    <a class="dashboard-button dashboard-button--primary" href="{{ $patientAction['url'] }}">
                        <svg aria-hidden="true"><use href="#icon-plus"/></svg>
                        Register patient
                    </a>
                @endif
                @if ($appointmentsModule)
                    <a class="dashboard-button dashboard-button--secondary" href="{{ $appointmentsModule['url'] }}">View appointments</a>
                @endif
            </div>
        </div>
        <div class="dashboard-hero-visual">
            <div class="dashboard-hero-art-wrap" aria-hidden="true">
                <svg class="dashboard-hero-art" viewBox="0 0 520 350" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="hero-screen" x1="120" y1="66" x2="397" y2="296" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#fff" stop-opacity=".98"/>
                            <stop offset="1" stop-color="#DDF6EC" stop-opacity=".96"/>
                        </linearGradient>
                        <linearGradient id="hero-scrubs" x1="379" y1="220" x2="478" y2="336" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#72E0B8"/>
                            <stop offset="1" stop-color="#1B9B7C"/>
                        </linearGradient>
                        <linearGradient id="hero-coat" x1="418" y1="255" x2="450" y2="338" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#fff"/>
                            <stop offset="1" stop-color="#D9F0E7"/>
                        </linearGradient>
                    </defs>
                    <circle cx="302" cy="176" r="153" fill="#7DE4BF" fill-opacity=".12"/>
                    <circle cx="302" cy="176" r="121" stroke="#B8F4D9" stroke-opacity=".14"/>
                    <circle cx="302" cy="176" r="91" stroke="#B8F4D9" stroke-opacity=".1"/>
                    <path d="M19 219h72l17-28 25 58 22-43h29l16-22 18 35h34" stroke="#9CF0D1" stroke-opacity=".23" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="91" y="63" width="303" height="237" rx="28" fill="#073B36" fill-opacity=".24"/>
                    <rect x="82" y="53" width="303" height="237" rx="28" fill="url(#hero-screen)" stroke="#fff" stroke-opacity=".65" stroke-width="2"/>
                    <rect x="102" y="72" width="263" height="34" rx="11" fill="#E8F6F0"/>
                    <circle cx="121" cy="89" r="5" fill="#31A982"/>
                    <path d="M137 88h82" stroke="#376C60" stroke-opacity=".62" stroke-width="5" stroke-linecap="round"/>
                    <rect x="310" y="81" width="38" height="16" rx="8" fill="#C9EFDE"/>
                    <circle cx="321" cy="89" r="3" fill="#16866B"/>
                    <path d="M331 89h9" stroke="#16866B" stroke-width="2" stroke-linecap="round"/>
                    <rect x="103" y="119" width="159" height="111" rx="17" fill="#F6FBF8"/>
                    <path d="M119 204h128M119 179h128M119 154h128" stroke="#DCEBE4" stroke-width="1.5"/>
                    <path d="M119 195h18l12-22 17 36 16-28 13 8 15-23 13 17h24" stroke="#149878" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="276" y="119" width="89" height="50" rx="14" fill="#EAF7F1"/>
                    <circle cx="297" cy="144" r="10" fill="#39B891" fill-opacity=".2"/>
                    <path d="m292 144 4 4 7-8" stroke="#16866B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M315 140h34M315 149h25" stroke="#5F8278" stroke-width="3" stroke-linecap="round"/>
                    <rect x="276" y="179" width="89" height="51" rx="14" fill="#F0F6FC"/>
                    <path d="M289 214v-10M302 214v-20M315 214v-14M328 214v-27M341 214v-17M354 214v-23" stroke="#4E91A3" stroke-width="7" stroke-linecap="round"/>
                    <rect x="103" y="244" width="262" height="27" rx="10" fill="#E7F5EE"/>
                    <circle cx="119" cy="257.5" r="5" fill="#36B389"/>
                    <path d="M132 258h111" stroke="#5B8275" stroke-width="4" stroke-linecap="round"/>
                    <path d="M246 258h37" stroke="#9BBDB1" stroke-width="4" stroke-linecap="round"/>
                    <circle cx="445" cy="177" r="34" fill="#F4B894"/>
                    <path d="M410 177c-2-26 12-45 36-45 21 0 34 14 35 36-11-3-18-11-22-21-9 13-27 21-49 21v9Z" fill="#174B45"/>
                    <path d="M378 325c4-56 28-91 67-91 38 0 63 35 68 91" fill="url(#hero-scrubs)"/>
                    <path d="m426 239 19 27 20-27 22 17-11 69h-61l-11-69 22-17Z" fill="url(#hero-coat)"/>
                    <path d="m438 271 7 11 8-11" stroke="#45AE8E" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M445 282v17" stroke="#45AE8E" stroke-width="2.5" stroke-linecap="round"/>
                    <rect x="45" y="94" width="55" height="55" rx="18" fill="#fff" fill-opacity=".16" stroke="#fff" stroke-opacity=".24"/>
                    <path d="M72.5 107v29M58 121.5h29" stroke="#C1F7E0" stroke-width="5" stroke-linecap="round"/>
                    <circle cx="423" cy="78" r="6" fill="#FFD29B"/>
                    <circle cx="67" cy="265" r="5" fill="#91EFCB"/>
                    <circle cx="475" cy="112" r="4" fill="#B2F4D8"/>
                </svg>
            </div>
            <div class="dashboard-hero-caption">
                <span class="dashboard-hero-caption-icon"><svg aria-hidden="true"><use href="#icon-shield-check"/></svg></span>
                <span><strong>Connected care teams</strong><small>One workspace, all in sync</small></span>
            </div>
        </div>
        @if ($heroMetrics->isNotEmpty())
            <div class="dashboard-hero-metrics" role="group" aria-label="Live hospital operations">
                @foreach ($heroMetrics as $metric)
                    @if (isset($metric['stat']['url']))
                        <a class="dashboard-hero-metric" href="{{ $metric['stat']['url'] }}">
                    @else
                        <div class="dashboard-hero-metric">
                    @endif
                        <strong>{{ number_format($metric['stat']['value']) }}</strong>
                        <span>{{ $metric['label'] }}</span>
                    @if (isset($metric['stat']['url']))
                        </a>
                    @else
                        </div>
                    @endif
                @endforeach
            </div>
        @endif
    </section>

    @if ($quickActions->isNotEmpty())
        <section class="dashboard-section" aria-labelledby="quick-actions-title">
            <div class="dashboard-section-heading">
                <div>
                    <span class="dashboard-section-kicker">Common tasks</span>
                    <h2 id="quick-actions-title">Quick access</h2>
                </div>
            </div>
            <nav class="dashboard-quick-actions" aria-label="Quick access">
                @foreach ($quickActions as $action)
                    <a class="dashboard-quick-action dashboard-quick-action--{{ $action['tone'] }}" href="{{ $action['url'] }}">
                        <span class="dashboard-quick-action-icon" aria-hidden="true">
                            <svg><use href="#icon-{{ $action['icon'] }}"/></svg>
                        </span>
                        <span>{{ $action['label'] }}</span>
                    </a>
                @endforeach
            </nav>
        </section>
    @endif

    <section class="dashboard-section" aria-labelledby="modules-title">
        <div class="dashboard-section-heading">
            <div>
                <span class="dashboard-section-kicker">Everything in its place</span>
                <h2 id="modules-title">Your workspaces</h2>
                <p>Open a module to continue managing its records.</p>
            </div>
        </div>
        <div class="dashboard-modules">
            @foreach ($modules as $module)
                <a class="dashboard-module dashboard-module--{{ $module['tone'] }}" href="{{ $module['url'] }}">
                    <span class="dashboard-module-icon" aria-hidden="true">
                        <svg><use href="#icon-{{ $module['icon'] }}"/></svg>
                    </span>
                    <span class="dashboard-module-title">{{ $module['title'] }}</span>
                    <span class="dashboard-module-description">{{ $module['description'] }}</span>
                    <span class="dashboard-module-arrow"><svg aria-hidden="true"><use href="#icon-arrow-up-right"/></svg></span>
                </a>
            @endforeach
        </div>
    </section>

    <section class="dashboard-section" aria-labelledby="overview-title">
        <div class="dashboard-section-heading">
            <div>
                <span class="dashboard-section-kicker">A clear picture of today</span>
                <h2 id="overview-title">Hospital at a glance</h2>
                <p>Live totals from your current hospital records.</p>
            </div>
        </div>
        <div class="dashboard-stats">
            @foreach ($stats as $stat)
                @if (isset($stat['url']))
                    <a href="{{ $stat['url'] }}"
                       class="dashboard-stat dashboard-stat-link dashboard-stat--{{ $stat['tone'] }}"
                       aria-label="{{ $stat['label'] }}: {{ number_format($stat['value']) }}. {{ $stat['note'] }}">
                @else
                    <article class="dashboard-stat dashboard-stat--{{ $stat['tone'] }}">
                @endif
                    <span class="dashboard-stat-icon" aria-hidden="true">
                        <svg><use href="#icon-{{ $stat['icon'] }}"/></svg>
                    </span>
                    <div class="dashboard-stat-content">
                        <span class="dashboard-stat-label">{{ $stat['label'] }}</span>
                        <strong class="dashboard-stat-value">{{ number_format($stat['value']) }}</strong>
                        <span class="dashboard-stat-note">{{ $stat['note'] }}</span>
                    </div>
                @if (isset($stat['url']))
                    </a>
                @else
                    </article>
                @endif
            @endforeach
        </div>
    </section>

    <section class="dashboard-section" aria-labelledby="analytics-title">
        <div class="dashboard-section-heading dashboard-analytics-heading">
            <div>
                <span class="dashboard-section-kicker">Signals from your live records</span>
                <h2 id="analytics-title">Operational analytics</h2>
                <p>Real activity counts. Billed revenue excludes cancelled invoices and is not cash collected.</p>
            </div>
            <form method="GET" action="{{ route('dashboard') }}" class="dashboard-period-filter">
                <label for="analytics-period">Reporting period</label>
                <select id="analytics-period" name="analytics_period">
                    <option value="7d" @selected($analyticsPeriod === '7d')>Past 7 days</option>
                    <option value="30d" @selected($analyticsPeriod === '30d')>Past 30 days</option>
                    <option value="6m" @selected($analyticsPeriod === '6m')>Past 6 months</option>
                </select>
                <button type="submit" class="dashboard-button dashboard-button--secondary">Apply</button>
            </form>
        </div>
        <div class="dashboard-analytics-grid">
            <x-report.chart
                chartId="dashboard-patient-registration-trend"
                title="Patient registrations"
                type="line"
                :data="$analytics['patientRegistrations']"
                :height="230"
            />
            <x-report.chart
                chartId="dashboard-appointment-activity"
                title="Appointment activity"
                type="bar"
                :data="$analytics['appointmentActivity']"
                :height="230"
            />
            <x-report.chart
                chartId="dashboard-invoiced-revenue"
                title="Invoiced revenue"
                type="line"
                :data="$analytics['invoicedRevenue']"
                :height="230"
            />
            <x-report.chart
                chartId="dashboard-bed-occupancy"
                title="Bed occupancy"
                type="doughnut"
                :data="$analytics['bedOccupancy']"
                :height="230"
            />
            <x-report.chart
                chartId="dashboard-laboratory-activity"
                title="Laboratory activity"
                type="doughnut"
                :data="$analytics['laboratoryActivity']"
                :height="230"
            />
            <x-report.chart
                chartId="dashboard-operational-activity"
                title="Operational activity"
                type="line"
                :data="$analytics['operationalActivity']"
                :height="260"
            />
        </div>
    </section>

    <section class="dashboard-section" aria-labelledby="operations-title">
        <div class="dashboard-section-heading">
            <div>
                <span class="dashboard-section-kicker">What needs attention</span>
                <h2 id="operations-title">Operational overview</h2>
                <p>Upcoming work and recent account activity.</p>
            </div>
        </div>

        <div id="attention" class="dashboard-columns">
            <section class="dashboard-panel" aria-labelledby="appointments-title">
                <div class="dashboard-panel-heading">
                    <span class="dashboard-panel-icon dashboard-panel-icon--orange"><svg aria-hidden="true"><use href="#icon-calendar"/></svg></span>
                    <h3 id="appointments-title">Upcoming appointments</h3>
                    <span class="dashboard-panel-count">{{ $upcomingAppointments->count() }}</span>
                </div>
                <div class="dashboard-list">
                    @forelse ($upcomingAppointments as $appointment)
                        <a class="dashboard-list-item" href="{{ route('appointments.show', $appointment) }}">
                            <span class="dashboard-row-main">
                                <span class="dashboard-row-avatar dashboard-row-avatar--blue" aria-hidden="true">{{ mb_strtoupper(mb_substr($appointment->patient?->first_name ?? 'P', 0, 1)) }}</span>
                                <span class="dashboard-row-copy">
                                    <strong>{{ trim(($appointment->patient?->first_name ?? '') . ' ' . ($appointment->patient?->last_name ?? '')) ?: 'Patient record unavailable' }}</strong>
                                    <span>{{ $appointment->doctor?->name ?? 'Doctor not assigned' }}</span>
                                </span>
                            </span>
                            <span class="dashboard-row-tail">
                                <time datetime="{{ $appointment->appointment_date?->toIso8601String() }}">{{ $appointment->appointment_date?->format('d M, H:i') }}</time>
                                <span class="dashboard-status dashboard-status--{{ strtolower(str_replace(' ', '-', $appointment->status)) }}">{{ $appointment->status }}</span>
                            </span>
                        </a>
                    @empty
                        <p class="dashboard-empty">No upcoming appointments are scheduled.</p>
                    @endforelse
                </div>
            </section>

            <section class="dashboard-panel" aria-labelledby="lab-orders-title">
                <div class="dashboard-panel-heading">
                    <span class="dashboard-panel-icon dashboard-panel-icon--cyan"><svg aria-hidden="true"><use href="#icon-flask"/></svg></span>
                    <h3 id="lab-orders-title">Active laboratory orders</h3>
                    <span class="dashboard-panel-count">{{ $activeLabOrders->count() }}</span>
                </div>
                <div class="dashboard-list">
                    @forelse ($activeLabOrders as $order)
                        <a class="dashboard-list-item" href="{{ route('lab-orders.show', $order) }}">
                            <span class="dashboard-row-main">
                                <span class="dashboard-row-avatar dashboard-row-avatar--cyan" aria-hidden="true"><svg><use href="#icon-flask"/></svg></span>
                                <span class="dashboard-row-copy">
                                    <strong>{{ $order->order_no }}</strong>
                                    <span>{{ trim(($order->patient?->first_name ?? '') . ' ' . ($order->patient?->last_name ?? '')) ?: 'Patient record unavailable' }}</span>
                                </span>
                            </span>
                            <span class="dashboard-row-tail">
                                <time datetime="{{ $order->ordered_at?->toDateString() }}">{{ $order->ordered_at?->format('d M Y') }}</time>
                                <span class="dashboard-status dashboard-status--{{ str_replace('_', '-', $order->status) }}">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span>
                            </span>
                        </a>
                    @empty
                        <p class="dashboard-empty">There are no active laboratory orders.</p>
                    @endforelse
                </div>
            </section>

            <section class="dashboard-panel" aria-labelledby="invoices-title">
                <div class="dashboard-panel-heading">
                    <span class="dashboard-panel-icon dashboard-panel-icon--amber"><svg aria-hidden="true"><use href="#icon-receipt"/></svg></span>
                    <h3 id="invoices-title">Open invoices</h3>
                    <span class="dashboard-panel-count">{{ $openInvoices->count() }}</span>
                </div>
                <div class="dashboard-list">
                    @forelse ($openInvoices as $invoice)
                        <a class="dashboard-list-item" href="{{ route('invoices.show', $invoice) }}">
                            <span class="dashboard-row-main">
                                <span class="dashboard-row-avatar dashboard-row-avatar--amber" aria-hidden="true"><svg><use href="#icon-receipt"/></svg></span>
                                <span class="dashboard-row-copy">
                                    <strong>{{ $invoice->invoice_no }}</strong>
                                    <span>{{ trim(($invoice->patient?->first_name ?? '') . ' ' . ($invoice->patient?->last_name ?? '')) ?: 'Patient record unavailable' }}</span>
                                </span>
                            </span>
                            <span class="dashboard-row-tail">
                                <time datetime="{{ $invoice->invoice_date?->toDateString() }}">{{ $invoice->invoice_date?->format('d M Y') }}</time>
                                <span class="dashboard-status dashboard-status--{{ strtolower($invoice->status) }}">{{ $invoice->status }}</span>
                            </span>
                        </a>
                    @empty
                        <p class="dashboard-empty">There are no open invoices.</p>
                    @endforelse
                </div>
            </section>

            <section class="dashboard-panel" aria-labelledby="activity-title">
                <div class="dashboard-panel-heading">
                    <span class="dashboard-panel-icon dashboard-panel-icon--violet"><svg aria-hidden="true"><use href="#icon-chart"/></svg></span>
                    <h3 id="activity-title">Recent activity</h3>
                    <span class="dashboard-panel-count">{{ $recentActivity->count() }}</span>
                </div>
                <div class="dashboard-list">
                    @forelse ($recentActivity as $activity)
                        <div class="dashboard-list-item dashboard-list-item--activity">
                            <span class="dashboard-row-main">
                                <span class="dashboard-row-avatar dashboard-row-avatar--violet" aria-hidden="true">{{ mb_strtoupper(mb_substr($activity->user?->name ?? 'S', 0, 1)) }}</span>
                                <span class="dashboard-row-copy">
                                    <strong>{{ $activity->description ?: ucfirst(str_replace('_', ' ', $activity->action)) }}</strong>
                                    <span>{{ $activity->user?->name ?? 'System' }}</span>
                                </span>
                            </span>
                            <time class="dashboard-activity-time" datetime="{{ $activity->created_at?->toIso8601String() }}">{{ $activity->created_at?->diffForHumans() }}</time>
                        </div>
                    @empty
                        <p class="dashboard-empty">No recent activity has been recorded.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </section>
</div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
@endpush
