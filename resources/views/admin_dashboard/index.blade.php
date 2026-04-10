@extends('template.tmp')

@section('title', 'Dashboard')


@section('content')
<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" />

<style id="compiled-css" type="text/css">
    h5 ,h2{
        color: white !important;
    }
    .card {
    background-color: #fff;
    border-radius: 10px;
    border: none;
    position: relative;
    color: red;
    margin-bottom: 30px;
    box-shadow: 0 0.46875rem 2.1875rem rgba(90,97,105,0.1), 0 0.9375rem 1.40625rem rgba(90,97,105,0.1), 0 0.25rem 0.53125rem rgba(90,97,105,0.12), 0 0.125rem 0.1875rem rgba(90,97,105,0.1);
    }
    .l-bg-cherry {
        background: linear-gradient(to right, #493240, #f09) !important;
        color: #fff;
    }

    .l-bg-blue-dark {
        background: linear-gradient(to right, #373b44, #4286f4) !important;
        color: #fff;
    }

    .l-bg-green-dark {
        background: linear-gradient(to right, #0a504a, #38ef7d) !important;
        color: #fff;
    }

    .l-bg-orange-dark {
        background: linear-gradient(to right, #a86008, #ffba56) !important;
        color: #fff;
    }

    .card .card-statistic-3 .card-icon-large .fas, .card .card-statistic-3 .card-icon-large .far, .card .card-statistic-3 .card-icon-large .fab, .card .card-statistic-3 .card-icon-large .fal {
        font-size: 110px;
    }

    .card .card-statistic-3 .card-icon {
        text-align: center;
        line-height: 50px;
        margin-left: 15px;
        color: #000;
        position: absolute;
        right: -5px;
        top: 20px;
        opacity: 0.1;
    }
    
    .l-bg-cyan {
        background: linear-gradient(135deg, #289cf5, #84c0ec) !important;
        color: #fff;
    }

    .l-bg-green {
        background: linear-gradient(135deg, #23bdb8 0%, #43e794 100%) !important;
        color: #fff;
    }

    .l-bg-orange {
        background: linear-gradient(to right, #f9900e, #ffba56) !important;
        color: #fff;
    }

    .l-bg-cyan {
        background: linear-gradient(135deg, #289cf5, #84c0ec) !important;
        color: #fff;
    }
    


    /* Navy Blue Background */
    .l-bg-navy {
        background: linear-gradient(135deg, #003366, #1e3a5f) !important; /* Darker Navy Blue */
        color: #fff;
    }

    /* Sky Blue Gradient - Modern and Fresh */
    .l-bg-skyblue {
        background: linear-gradient(135deg, #00aaff, #0099cc) !important; /* Light to Dark Sky Blue */
        color: #fff;
    }

    /* Teal Gradient - Vibrant and Professional */
    .l-bg-teal {
        background: linear-gradient(135deg, #008080, #00b5b5) !important; /* Dark to Light Teal */
        color: #fff;
    }

    /* Light Green Gradient - Refreshing and Clean */
    .l-bg-lightgreen {
        background: linear-gradient(135deg, #7bbf5f, #9fdf6b) !important; /* Soft Green Gradient */
        color: #fff;
    }

    /* Coral Gradient - Warm and Inviting */
    .l-bg-coral {
        background: linear-gradient(135deg, #ff6f61, #ff9a8b) !important; /* Warm Coral to Soft Pink */
        color: #fff;
    }

    /* Dark Purple Gradient - Bold and Sophisticated */
    .l-bg-purple {
        background: linear-gradient(135deg, #5e2a8c, #8e44ad) !important; /* Deep Purple to Violet */
        color: #fff;
    }

    /* Electric Blue Gradient - Bold and Eye-Catching */
    .l-bg-electricblue {
        background: linear-gradient(135deg, #1d72b8, #2f88d3) !important; /* Electric Blue */
        color: #fff;
    }
    
</style>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">

                <!-- start page title -->
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.12.1/css/all.min.css" integrity="sha256-mmgLkCYLUQbXn0B1SRqzHar6dCnv9oZFPEC1g1cwlkk=" crossorigin="anonymous" />

                <div class="row">
                    <x-dashboard-card 
                        title="Today Cash" 
                        value="{{ $todayReceipts['cash'] }}"
                        icon="" 
                        cardBg="l-bg-cherry" 
                    />

                    <x-dashboard-card 
                        title="ADCB Bank" 
                        icon="" 
                        value="{{ $todayReceipts['bank1'] }}"
                        cardBg="l-bg-blue-dark" 
                    />

                    <x-dashboard-card 
                        title="bank2" 
                        value="{{ $todayReceipts['bank2'] }}"
                        icon="" 
                        cardBg="l-bg-green-dark" 
                    />

                    <x-dashboard-card 
                        title="Total Today Sales"   
                        value="{{ $todayReceipts['total'] }}"
                        icon="" 
                        cardBg="l-bg-orange-dark" 
                        currency=""
                    />
                </div>


                <div class="row ">
                    <x-dashboard-card 
                        title="Customer Balance" 
                        value="{{ $data['customerBalance'] }}"
                        icon="" 
                        cardBg="l-bg-coral" 
                    />

                    <x-dashboard-card 
                        title="Supplier Outstanding" 
                        value="{{ $data['supplerOutstanding'] }}"
                        icon="" 
                        cardBg="l-bg-orange" 
                    />

                    <x-dashboard-card 
                        title="Today Income" 
                        icon="" 
                        value="{{ $data['todayIncome'] }}"
                        cardBg="l-bg-teal" 
                    />

                    

                    <x-dashboard-card 
                        title="Year Profit and Loss"   
                        value="{{ $data['yearlyPnl'] }}"
                        icon="" 
                        cardBg="l-bg-electricblue" 
                        currency=""
                    />
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="card">
                            <div class="card-body border-secondary border-top border-3 rounded-top">
    
                                <div class="text-muted mt-4">
                                    <div id="cash-and-bank-summary"></div>
                                    <div class="d-flex">
                                        <span class="ms-2 text-truncate mt-3"> </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="card">
                            <div class="card-body border-secondary border-top border-3 rounded-top">
    
                                <div class="text-muted mt-4">
                                    <div id="monthly-item-wise-sale"></div>
                                    <div class="d-flex">
                                        <span class="ms-2 text-truncate mt-3"> </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

               



            </div>
            <!-- end row -->
        </div>
    </div>



    </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->


    </div>

    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/series-label.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/modules/export-data.js"></script>
    <script src="https://code.highcharts.com/modules/accessibility.js"></script>
    
    
    <script>
        // Decode the PHP JSON data into JavaScript variable
        var cashAndBankSummary = @json($cashAndBankSummary);

        // Create the chart
        Highcharts.chart('cash-and-bank-summary', {
            chart: {
                type: 'column'
            },
            title: {
                text: 'Cash and Bank Summary'
            },
            accessibility: {
                announceNewData: {
                    enabled: true
                }
            },
            xAxis: {
                type: 'category'
            },
            yAxis: {
                title: {
                    text: 'Amount'
                }
            },
            legend: {
                enabled: false
            },
            plotOptions: {
                series: {
                    borderWidth: 0,
                    dataLabels: {
                        enabled: true,
                        format: '{point.y:.1f}' // Formats the number with one decimal point
                    }
                }
            },
            series: [{
                name: "",
                colorByPoint: true,
                data: cashAndBankSummary.map(function(summary) {
                    return {
                        name: summary.name, // Custom label for item
                        y: parseFloat(summary.balance) // Value for item
                    };
                })
            }]
        });
    </script>


<script>
    var itemWiseSale = @json($itemWiseSale);
    // eslint-disable-next-line max-len
    // Data retrieved from https://www.ssb.no/en/transport-og-reiseliv/landtransport/statistikk/bilparken
    // Radialize the colors
        Highcharts.setOptions({
            colors: Highcharts.getOptions().colors.map(function (color) {
                return {
                    radialGradient: {
                        cx: 0.5,
                        cy: 0.3,
                        r: 0.7
                    },
                    stops: [
                        [0, color],
                        [1, Highcharts.color(color).brighten(-0.3).get('rgb')] // darken
                    ]
                };
            })
        });

        // Build the chart
        Highcharts.chart('monthly-item-wise-sale', {
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: null,
                plotShadow: false,
                type: 'pie'
            },
            title: {
                text: 'Item Wise Sale - ' + '{{ date('M') }}'
            },
            tooltip: {
                pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
            },
            accessibility: {
                point: {
                    valueSuffix: '%'
                }
            },
            plotOptions: {
                pie: {
                    allowPointSelect: true,
                    cursor: 'pointer',
                    dataLabels: {
                        enabled: true,
                        format: '<span style="font-size: 1.2em"><b>{point.name}</b>' +
                            '</span><br>' +
                            '<span style="opacity: 0.6">{point.percentage:.1f} ' +
                            '%</span>',
                        connectorColor: 'rgba(128,128,128,0.5)'
                    }
                }
            },
            series: [{
                name: "",
                colorByPoint: true,
                data: itemWiseSale.map(function(summary) {
                    return {
                        name: summary.name, // Custom label for item
                        y: parseFloat(summary.amount) // Value for item
                    };
                })
            }]
        });

</script>
    


@endsection
