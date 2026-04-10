@extends('template.tmp')
@section('title', 'Balance Sheet')
@section('content')

    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">

                <div class="row justify-content-center">
                    <div class="col-md-10">
                        <form action="{{ url('comparison-reports/balance-sheet') }}" method="GET" class="align-items-end">

                            @include('comparison_reports._search')

                        </form>

                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-md-10 text-center mt-3">
                        {{-- ASSETS TABLE --}}
                        <div class="card mb-4">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered text-nowrap">
                                        <thead>
                                            <tr class="bg-dark text-white">
                                                <th class="text-start" style="width: 400px">ASSETS</th>
                                                @foreach ($dates as $date)
                                                    <th style="width: 100px" class="text-center">{{ $date['label'] }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php $assetTotals = array_fill(0, count($dates), 0); @endphp

                                            @forelse($asset as $level3)
                                                @php $totals = array_fill(0, count($dates), 0); @endphp

                                                <tr>
                                                    <th class="text-start">{{ $level3['level3Name'] }}</th>
                                                    @foreach ($dates as $date)
                                                        <th class="text-center"></th>
                                                    @endforeach
                                                </tr>

                                                @foreach ($level3['level4'] as $level4)
                                                    <tr>
                                                        <td class="text-start" style="padding-left: 30px;">
                                                            {{ $level4['name'] }}</td>
                                                        @foreach ($level4['data'] as $i => $data)
                                                            @php
                                                                $amount = $data['dr'] - $data['cr'];
                                                                $totals[$i] += $amount;
                                                            @endphp
                                                            <td class="text-end">{{ number_format($amount, 2) }}</td>
                                                        @endforeach
                                                    </tr>
                                                @endforeach

                                                <tr class="table-light fw-bold">
                                                    <td>{{ $level3['level3Name'] }} Total</td>
                                                    @foreach ($totals as $i => $total)
                                                        @php $assetTotals[$i] += $total; @endphp
                                                        <td class="text-end">{{ number_format($total, 2) }}</td>
                                                    @endforeach
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="{{ count($dates) + 1 }}" class="text-center">No data
                                                        available</td>
                                                </tr>
                                            @endforelse

                                            <tr class="table-success fw-bold">
                                                <td>Assets Grand Total</td>
                                                @foreach ($assetTotals as $total)
                                                    <td class="text-end">{{ number_format($total, 2) }}</td>
                                                @endforeach
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        {{-- LIBALITIY TABLE --}}
                        <div class="card mb-4">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered text-nowrap">
                                        <thead>
                                            <tr class="bg-dark text-white">
                                                <th class="text-start" style="width: 400px">LIABILITIES</th>
                                                @foreach ($dates as $date)
                                                    <th style="width: 100px" class="text-center">{{ $date['label'] }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $liabilityTotals = array_fill(0, count($dates), 0);
                                            @endphp

                                            @forelse($liability as $level3)
                                                @php $totals = array_fill(0, count($dates), 0); @endphp

                                                <tr>
                                                    <th class="text-start">{{ $level3['level3Name'] }}</th>
                                                    @foreach ($dates as $date)
                                                        <th class="text-center"></th>
                                                    @endforeach
                                                </tr>

                                                @foreach ($level3['level4'] as $level4)
                                                    <tr>
                                                        <td class="text-start" style="padding-left: 30px;">
                                                            {{ $level4['name'] }}</td>
                                                        @foreach ($level4['data'] as $i => $data)
                                                            @php
                                                                $amount = $data['cr'] - $data['dr'];
                                                                $totals[$i] += $amount;
                                                            @endphp
                                                            <td class="text-end">{{ number_format($amount, 2) }}</td>
                                                        @endforeach
                                                    </tr>
                                                @endforeach

                                                <tr class="table-light fw-bold">
                                                    <td>{{ $level3['level3Name'] }} Total</td>
                                                    @foreach ($totals as $i => $total)
                                                        @php $liabilityTotals[$i] += $total; @endphp
                                                        <td class="text-end">{{ number_format($total, 2) }}</td>
                                                    @endforeach
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="{{ count($dates) + 1 }}" class="text-center">No data
                                                        available</td>
                                                </tr>
                                            @endforelse

                                            <tr class="table-danger fw-bold">
                                                <td>Liability Grand Total</td>
                                                @foreach ($liabilityTotals as $total)
                                                    <td class="text-end">{{ number_format($total, 2) }}</td>
                                                @endforeach
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        {{-- EQUITY TABLE --}}
                        <div class="card mb-4">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered text-nowrap">
                                        <thead>
                                            <tr class="bg-dark text-white">
                                                <th class="text-start" style="width: 400px">EQUITY</th>
                                                @foreach ($dates as $date)
                                                    <th style="width: 100px" class="text-center">{{ $date['label'] }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $equityTotals = array_fill(0, count($dates), 0);
                                            @endphp

                                            @forelse($equity as $level3)
                                                @php $totals = array_fill(0, count($dates), 0); @endphp

                                                <tr>
                                                    <th class="text-start">{{ $level3['level3Name'] }}</th>
                                                    @foreach ($dates as $date)
                                                        <th class="text-center"></th>
                                                    @endforeach
                                                </tr>

                                                @foreach ($level3['level4'] as $level4)
                                                    <tr>
                                                        <td class="text-start" style="padding-left: 30px;">
                                                            {{ $level4['name'] }}</td>
                                                        @foreach ($level4['data'] as $i => $data)
                                                            @php
                                                                $amount = $data['cr'] - $data['dr'];
                                                                $totals[$i] += $amount;
                                                            @endphp
                                                            <td class="text-end">{{ number_format($amount, 2) }}</td>
                                                        @endforeach
                                                    </tr>
                                                @endforeach

                                                <tr class="table-light fw-bold">
                                                    <td>{{ $level3['level3Name'] }} Total</td>
                                                    @foreach ($totals as $i => $total)
                                                        @php $equityTotals[$i] += $total; @endphp
                                                        <td class="text-end">{{ number_format($total, 2) }}</td>
                                                    @endforeach
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="{{ count($dates) + 1 }}" class="text-center">No data
                                                        available</td>
                                                </tr>
                                            @endforelse

                                            <tr class="table-primary fw-bold">
                                                <td>Equity Grand Total</td>
                                                @foreach ($equityTotals as $total)
                                                    <td class="text-end">{{ number_format($total, 2) }}</td>
                                                @endforeach
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END: Content-->

@endsection
