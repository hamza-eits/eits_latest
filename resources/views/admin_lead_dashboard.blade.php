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
                    <div class="col-sm-6">
                        <div class="card">
                            <div class="card-body border-secondary border-top border-3 rounded-top">
    
                                <div class="text-muted mt-4">
                                    <div id="leadsCreatedChart"></div>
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
                                    <div id="followUpDonutChart"></div>
                                    <div class="d-flex">
                                        <span class="ms-2 text-truncate mt-3"> </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
                
                <div class="row">
                    <div class="col-sm-6">
                        <div class="card">
                            <div class="card-body border-secondary border-top border-3 rounded-top">
    
                                <div class="text-muted mt-4">
                                    <div id="leadsActivityCount"></div>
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
                                    <div id="agent-lead-statuses"></div>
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
    var dates = @json($dates);
    var users = @json($users);
    var leadCreatedCount = @json($leadCreatedCount);
    var followupsCount = @json($followupsCount);
    var leadActivitiesCount = @json($leadActivitiesCount);
    var leadStatuses = @json($leadStatuses);


    Highcharts.chart('leadsCreatedChart', {

        title: {
            text: 'Agent Wise Lead Insights',
            align: 'center'
        },

        subtitle: {
            text: 'Total Number of Leads Created Count',
            align: 'center'
        },

        yAxis: {
            title: {
                text: 'Number of Leads'
            }
        },

        xAxis: {
            categories: dates.map(row => row.date), // <-- Custom dates here
            accessibility: {
                description: 'Date Range'
            }
        },

        legend: {
            layout: 'vertical',
            align: 'right',
            verticalAlign: 'middle'
        },

        plotOptions: {
            series: {
                label: {
                    connectorAllowed: false
                },
            }
        },

        series: leadCreatedCount,

        responsive: {
            rules: [{
                condition: {
                    maxWidth: 500
                },
                chartOptions: {
                    legend: {
                        layout: 'horizontal',
                        align: 'center',
                        verticalAlign: 'bottom'
                    }
                }
            }]
        }

    });
    /*
    //line chart
    Highcharts.chart('followUpChart', {

        title: {
            text: 'Agent Wise Follow Ups',
            align: 'left'
        },

        subtitle: {
            text: 'Total Number of Follow Ups Count',
            align: 'left'
        },

        yAxis: {
            title: {
                text: 'Number of Follow Ups'
            }
        },

        xAxis: {
            categories: dates.map(row => row.date), // <-- Custom dates here
            accessibility: {
                description: 'Date Range'
            }
        },

        legend: {
            layout: 'vertical',
            align: 'right',
            verticalAlign: 'middle'
        },

        plotOptions: {
            series: {
                label: {
                    connectorAllowed: false
                },
            }
        },

        series: followupsCount,

        responsive: {
            rules: [{
                condition: {
                    maxWidth: 500
                },
                chartOptions: {
                    legend: {
                        layout: 'horizontal',
                        align: 'center',
                        verticalAlign: 'bottom'
                    }
                }
            }]
        }

    });
    */
    
    Highcharts.chart('leadsActivityCount', {
        chart: {
            type: 'column'
        },
        title: {
            text: 'Lead Activity Insights',
            align: 'center'
        },

        subtitle: {
            text: 'Total Number of Activites Added By Agents',
            align: 'center'
        },

        
        xAxis: {
            // categories: ['USA', 'China', 'Brazil', 'EU', 'Argentina', 'India'],
            categories: dates.map(function (row) {
                return  row.date;  

            }),
            crosshair: true,
            accessibility: {
            description: 'Countries'
            }
        },
        yAxis: {
            min: 0,
            title: {
            text: 'Agent Wise Lead Activites '
            }
        },
        tooltip: {
            valueSuffix: ' (lead Created)'
        },
        plotOptions: {
            column: {
            pointPadding: 0.2,
            borderWidth: 0,
            borderColor: '#ccc', // light gray border for visibility
            minPointLength: 10 // ensures even 0 bars are slightly visible
            }
        },
        series: leadActivitiesCount
    });

    Highcharts.chart('followUpDonutChart', {
        chart: {
        type: 'pie',
        custom: {},
        events: {
            render() {
                const chart = this,
                    series = chart.series[0];
                let customLabel = chart.options.chart.custom.label;

                if (!customLabel) {
                    customLabel = chart.options.chart.custom.label =
                        chart.renderer.label(
                            'Total<br/>' +
                            '<strong>'+ followupsCount.total+'</strong>'
                        )
                            .css({
                                color: '#000',
                                textAnchor: 'middle'
                            })
                            .add();
                }

                const x = series.center[0] + chart.plotLeft,
                    y = series.center[1] + chart.plotTop -
                    (customLabel.attr('height') / 2);

                customLabel.attr({
                    x,
                    y
                });
                // Set font size based on chart diameter
                customLabel.css({
                    fontSize: `${series.center[2] / 12}px`
                });
            }
        }
        },
        accessibility: {
            point: {
                valueSuffix: '%'
            }
        },
        title: {
            text: 'Last 7 Days Follow Ups Insights'
        },
        subtitle: {
            text: 'Follow Ups in Last 7 Days ('+ dates[0]['date'] +'- '+dates[6]['date'] +' )'
        },
        tooltip: {
            pointFormat: '{series.name}: <b>{point.percentage:.0f}%</b>'
        },
        legend: {
            enabled: false
        },
        plotOptions: {
            series: {
                allowPointSelect: true,
                cursor: 'pointer',
                borderRadius: 8,
                dataLabels: [{
                    enabled: true,
                    distance: 20,
                    format: '{point.name}'
                }, {
                    enabled: true,
                    distance: -15,
                    format: '{point.percentage:.0f}%',
                    style: {
                        fontSize: '0.9em'
                    }
                }],
                showInLegend: true
            }
        },
        series: [{
            name: 'Registrations',
            colorByPoint: true,
            innerSize: '75%',
            data: followupsCount.userData
        }]
    });

    Highcharts.chart('agent-lead-statuses', {
        chart: {
            type: 'column'
        },
        title: {
            text: 'Agent Lead Statuses',
            align: 'center'
        },
        xAxis: {
            categories: users.map(row => row.name), 
            align: 'center'
        },
        yAxis: {
            min: 0,
            title: {
                text: 'Leads Count'
            },
            stackLabels: {
                enabled: true
            }
        },
        legend: {
            align: 'left',
            x: 0,
            verticalAlign: 'top',
            y: 0,
            floating: true,
            backgroundColor:
                Highcharts.defaultOptions.legend.backgroundColor || 'white',
            borderColor: '#CCC',
            borderWidth: 1,
            shadow: false
        },
        tooltip: {
            headerFormat: '<b>{category}</b><br/>',
            pointFormat: '{series.name}: {point.y}<br/>Total: {point.stackTotal}'
        },
        plotOptions: {
            column: {
                stacking: 'normal',
                dataLabels: {
                    enabled: true
                }
            }
        },
        series: leadStatuses
    });

</script>

@endsection
