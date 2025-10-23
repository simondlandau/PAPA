$(document).ready(function(){
  $.ajax({
    url: "http://jahara.hopto.org/Jahara/resdata.php",
    method: "GET",
    success: function(data) {
      console.log(data);
      var resloc = [];
      var heads = [];

      for(var i in data) {
        resloc.push(data[i].resloc);
        heads.push(data[i].heads);
      }

      var chartdata = {
        labels: resloc,
        datasets : [
          {
            label: 'Resident Count',
            backgroundColor: [
            'rgb(153, 102, 255)',
            'rgb(75, 192, 192)',
            'rgb(255, 206, 86)',
            'olive',
         ],
            color: 'red',
            borderColor: 'blue',
            hoverBackgroundColor: 'lightgrey',
            hoverBorderColor: 'green',
            data: heads
          }
        ]
      };

      var ctx = $("#mycanvas");

Chart.plugins.register({
    beforeDraw: function(c) {
        c.legend.options.labels.fontColor = 'white';
    }
});


      var barGraph = new Chart(ctx, {
        type: 'doughnut',
        data: chartdata,
        color: 'blue'
      });
    },
    error: function(data) {
      console.log(data);
    }
  });
});
