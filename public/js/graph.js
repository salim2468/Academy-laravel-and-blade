let chart;
function renderChart(data = [], ctx, title='Title', key, value, destroyChartInstance = true) {
    const labels = [];
    const finalData = [];
    
    for(const key in data) {
        const x = [];
        const labelValues = {
        data: [],
        label: '',
        borderWidth: 1,
        };
        
        data[key].forEach((item, index) => {
            labels.push(item.name);
            labelValues.data.push(item[value]);
            labelValues.label = key;
        });
        finalData.push(labelValues);
    }
    
    if (chart && destroyChartInstance) {
        chart.destroy();
    }
    
    chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [...new Set(labels)],
            datasets: finalData,
        },
        options: {
          scales: {
            y: {
              beginAtZero: true,
              display: true,
            }
            },
            plugins: {
                // subtitle: {
                //     text:'student',
                //     display: true,
                // },
                title: {
                    text:title,
                    display: true,
                },
                legend: {
                    // title: {
                    // display:true,
                    // text: title,
                    // font:{
                    //     weight: 'bold',
                    //     },
                    // },
                    position: 'right',
                    display: true,
                    align:'start',
                    position: "bottom",
                    labels: {
                        // color: 'rgb(255, 99, 132)'
                    }
                }
            }
        }
    });
}