document.addEventListener('DOMContentLoaded', function() {
  $(document).ready(function(){
  $(function() {
    $.getJSON('../api/get_po_pr_counts.php', function(data) {
        const CountUpCtor = window.CountUp || (window.countUp && window.countUp.CountUp);
        if (CountUpCtor) {
            const poCount = new CountUpCtor('poCount', data.po);
            const prCount = new CountUpCtor('prCount', data.pr);
            if (!poCount.error) poCount.start();
            if (!prCount.error) prCount.start();
        } else {
            $('#poCount').text(data.po);
            $('#prCount').text(data.pr);
        }
    });
});

  // Delivery Status Bar Chart (Horizontal)
  var ctx = document.getElementById('deliveryStatusBarChart').getContext('2d');
  new Chart(ctx, {
    type: 'horizontalBar',
    data: {
      labels: ['On-Time', 'Delayed'],
      datasets: [{
        label: 'Deliveries',
        data: [], // <-- Erased data
        backgroundColor: ['#16ec16ff', '#9da79dff']
      }]
    },  
    options: {
      responsive: false,
      maintainAspectRatio: false,
      scales: {
        xAxes: [{
          ticks: {beginAtZero: true, max: 10, fontSize: 10},
          gridLines: {display: false}
        }],
        yAxes: [{
          barPercentage: 0.9,
          categoryPercentage: 1.0,
          ticks: {fontSize: 12}
        }]
      },
      legend: {display: false},
      animation: {
        onComplete: function() {
          var chartInstance = this.chart;
          var ctx = chartInstance.ctx;
          ctx.font = Chart.helpers.fontString(12, 'bold', Chart.defaults.global.defaultFontFamily);
          ctx.textAlign = 'left';
          ctx.textBaseline = 'middle';

          this.data.datasets.forEach(function(dataset, i) {
            var meta = chartInstance.controller.getDatasetMeta(i);
            meta.data.forEach(function(bar, index) {
              var data = dataset.data[index];
              ctx.fillStyle = '#222';
              ctx.fillText(data, bar._model.x + 8, bar._model.y);
            });
          });
        }
      }
    }
  });

  var onTimeTotal = 7; // Use your dynamic value if needed
  var delayedTotal = 4; // Use your dynamic value if needed
  var totalDeliveries = onTimeTotal + delayedTotal;
  var onTimeRate = totalDeliveries > 0 ? ((onTimeTotal / totalDeliveries) * 100).toFixed(1) : "0.0";
});
    let poDeliveryBarChart;

    // Quarter to months mapping
    const quarterMonths = {
        1: ['January', 'February', 'March'],
        2: ['April', 'May', 'June'],
        3: ['July', 'August', 'September'],
        4: ['October', 'November', 'December']
    };

    function updateMonthFilter(quarter) {
        const monthFilter = document.getElementById('monthFilter');
        monthFilter.innerHTML = '';
        // Add "Total for Quarter" option
        const totalOption = document.createElement('option');
        totalOption.value = 'total';
        totalOption.text = 'Total for Quarter';
        monthFilter.appendChild(totalOption);
        // Add months for the selected quarter
        quarterMonths[quarter].forEach((month, idx) => {
            const option = document.createElement('option');
            option.value = idx + 1 + (quarter - 1) * 3; // 1-12
            option.text = month;
            monthFilter.appendChild(option);
        });
    }

    // Dummy data generator based on quarter and month
    function getDummyData(quarter, month) {
        // Replace this with AJAX to fetch real data if needed
        // Example: Different data for each quarter/month
        if (quarter == 1 && month == 1) {
            return {
                '5_days': [2, 1, 1, 1],
                '15_days': [5, 2, 1, 1],
                '30_days': [7, 3, 2, 1],
                '60_days': [10, 4, 2, 2],
                '120_days': [15, 6, 3, 2]
            };
        } else if (quarter == 2 && month == 4) {
            return {
                '5_days': [1, 1, 0, 2],
                '15_days': [3, 1, 2, 2],
                '30_days': [5, 2, 1, 2],
                '60_days': [8, 3, 2, 1],
                '120_days': [12, 5, 2, 3]
            };
        }
        // Add more conditions or randomize for demo
        return {
            '5_days': [Math.floor(Math.random()*5), 1, 1, 1],
            '15_days': [Math.floor(Math.random()*8), 2, 1, 1],
            '30_days': [Math.floor(Math.random()*10), 3, 2, 1],
            '60_days': [Math.floor(Math.random()*12), 4, 2, 2],
            '120_days': [Math.floor(Math.random()*15), 6, 3, 2]
        };
    }

    function getQuarterMonthNumbers(quarter) {
        // Returns the month numbers for the selected quarter
        const start = (quarter - 1) * 3 + 1;
        return [start, start + 1, start + 2];
    }

    function getQuarterTotalData(quarter) {
        // Sum dummy data for all three months in the quarter
        const months = getQuarterMonthNumbers(quarter);
        let totalData = {
            '5_days': [0, 0, 0, 0],
            '15_days': [0, 0, 0, 0],
            '30_days': [0, 0, 0, 0],
            '60_days': [0, 0, 0, 0],
            '120_days': [0, 0, 0, 0]
        };
        months.forEach(month => {
            const data = getDummyData(quarter, month);
            Object.keys(totalData).forEach(key => {
                for (let i = 0; i < 4; i++) {
                    totalData[key][i] += data[key][i];
                }
            });
        });
        return totalData;
    }

    function createCharts(quarter = 1, month = 1) {
        let dummyData = window.poDeliveryData || {
            '5_days': [0, 0, 0, 0],
            '15_days': [0, 0, 0, 0],
            '30_days': [0, 0, 0, 0],
            '60_days': [0, 0, 0, 0],
            '120_days': [0, 0, 0, 0]
        };

        const ctxBar = document.getElementById('poDeliveryBarChart');
        if (ctxBar) {
            if (poDeliveryBarChart) poDeliveryBarChart.destroy();
            poDeliveryBarChart = new Chart(ctxBar.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: [
                        '5 Calendar Days',
                        '15 Calendar Days',
                        '30 Calendar Days',
                        '60 Calendar Days',
                        '120 Calendar Days'
                    ],
                    datasets: [
                        {
                            label: 'Gray',
                            backgroundColor: 'rgba(108, 117, 125, 0.7)',
                            data: [
                                dummyData['5_days'][3],
                                dummyData['15_days'][3],
                                dummyData['30_days'][3],
                                dummyData['60_days'][3],
                                dummyData['120_days'][3]
                            ]
                        },
                        {
                            label: 'Red',
                            backgroundColor: 'rgba(220, 53, 69, 0.7)',
                            data: [
                                dummyData['5_days'][2],
                                dummyData['15_days'][2],
                                dummyData['30_days'][2],
                                dummyData['60_days'][2],
                                dummyData['120_days'][2]
                            ]
                        },
                        {
                            label: 'Orange',
                            backgroundColor: 'rgba(255, 193, 7, 0.7)',
                            data: [
                                dummyData['5_days'][1],
                                dummyData['15_days'][1],
                                dummyData['30_days'][1],
                                dummyData['60_days'][1],
                                dummyData['120_days'][1]
                            ]
                        },
                        {
                            label: 'Green',
                            backgroundColor: 'rgba(40, 167, 69, 0.7)',
                            data: [
                                dummyData['5_days'][0],
                                dummyData['15_days'][0],
                                dummyData['30_days'][0],
                                dummyData['60_days'][0],
                                dummyData['120_days'][0]
                            ]
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        xAxes: [{ stacked: false }],
                        yAxes: [{
                            stacked: false,
                            ticks: {
                                beginAtZero: true,
                                stepSize: 1
                            }
                        }]
                    },
                    legend: { display: true },
                    tooltips: {
                        callbacks: {
                            label: function(tooltipItem, data) {
                                // Map dataset index to specific days left for each period
                                const periodDays = [
                                    ['Past Due', '≤3 days left', '≤1 day left', '≤5 days left'],
                                    ['Past Due', '≤7 days left', '≤1 day left', '≤15 days left'],
                                    ['Past Due', '≤15 days left', '≤1 week left', '≤30 days left'],
                                    ['Past Due', '≤30 days left', '≤1 week left', '≤60 days left'],
                                    ['Past Due', '≤60 days left', '≤7 days left', '≤120 days left']
                                ];
                                const periodIndex = tooltipItem.index;
                                const datasetIndex = tooltipItem.datasetIndex;
                                return periodDays[periodIndex][datasetIndex] + ': ' + tooltipItem.yLabel;
                            }
                        }
                    },
                    plugins: {
                        afterDraw: function(chartInstance) {
                            if (!chartInstance.tooltip._active || chartInstance.tooltip._active.length === 0) {
                                var ctx = chartInstance.chart.ctx;
                                ctx.font = Chart.helpers.fontString(14, 'bold', Chart.defaults.global.defaultFontFamily);
                                ctx.textAlign = 'center';
                                ctx.textBaseline = 'top';
                                chartInstance.data.datasets.forEach(function(dataset, i) {
                                    if (chartInstance.isDatasetVisible(i)) {
                                        var meta = chartInstance.getDatasetMeta(i);
                                        meta.data.forEach(function(bar, index) {
                                            var data = dataset.data[index];
                                            if (data > 0) {
                                                ctx.fillStyle = "#fff";
                                                ctx.fillText(data, bar._model.x, bar._model.y + 15);
                                            }
                                        });
                                    }
                                });
                            }
                        }
                    }
                }
            });
        }
    }

    // Initial setup
    updateMonthFilter(1);
    createCharts(1, 'total');

    document.getElementById('quarterFilter').addEventListener('change', function() {
        updateMonthFilter(this.value);
        const monthFilter = document.getElementById('monthFilter');
        monthFilter.selectedIndex = 0;
        createCharts(Number(this.value), monthFilter.value);
    });

    document.getElementById('monthFilter').addEventListener('change', function() {
        createCharts(Number(document.getElementById('quarterFilter').value), this.value);
    });

    // PO Delivery Status Horizontal Bar Chart (left card)
    function getPODeliveryStatusData(month) {
        // Replace with AJAX for real data if needed
        // Example: Different data for each month
        if (month == 1) return [7, 4]; // January
        if (month == 2) return [6, 5]; // February
        // ...add more months as needed...
        return [7, 4]; // Default
    }

    function renderPODeliveryStatusChart(month) {
        var ctx = document.getElementById('deliveryStatusBarChart').getContext('2d');
        if (window.poDeliveryStatusChart) window.poDeliveryStatusChart.destroy();
        window.poDeliveryStatusChart = new Chart(ctx, {
            type: 'horizontalBar',
            data: {
                labels: ['On-Time', 'Delayed'],
                datasets: [{
                    label: 'Deliveries',
                    data: getPODeliveryStatusData(month),
                    backgroundColor: ['#aeb2b9ff', '#16e416ff']
                }]
            },
            options: {
                responsive: false,
                maintainAspectRatio: false,
                scales: {
                    xAxes: [{
                        ticks: { beginAtZero: true, max: 10, fontSize: 10 },
                        gridLines: { display: false }
                    }],
                    yAxes: [{
                        barPercentage: 0.9,
                        categoryPercentage: 1.0,
                        ticks: { fontSize: 12 }
                    }]
                },
                legend: { display: false },
                animation: {
                    onComplete: function() {
                        var chartInstance = this.chart;
                        var ctx = chartInstance.ctx;
                        ctx.font = Chart.helpers.fontString(12, 'bold', Chart.defaults.global.defaultFontFamily);
                        ctx.textAlign = 'left';
                        ctx.textBaseline = 'middle';
                        this.data.datasets.forEach(function(dataset, i) {
                            var meta = chartInstance.controller.getDatasetMeta(i);
                            meta.data.forEach(function(bar, index) {
                                var data = dataset.data[index];
                                ctx.fillStyle = '#222';
                                ctx.fillText(data, bar._model.x + 8, bar._model.y);
                            });
                        });
                    }
                }
            }
        });
    }

    // Initial render for January
    renderPODeliveryStatusChart(1);


    $('#poDeliveryMonthFilter').on('change', function() {
        renderPODeliveryStatusChart(Number($(this).val()));
    });
});
