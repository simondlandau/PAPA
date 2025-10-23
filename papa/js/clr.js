$(document).ready(function(){
  $.ajax({
    url: "http://jahara.hopto.org/Jahara/clrdata.php",
    method: "GET",
    success: function(data) {
      console.log(data);
      var resclr = [];
      var heads = [];

      for(var i in data) {
        resclr.push(data[i].resclr);
        heads.push(data[i].heads);
      }

      var chartdata = {
        labels: resclr,
        datasets : [
          {
            label: 'Counsellor / Resident Count',
            backgroundColor: [
            '#E84A5F',
            '#2F9599',
            'yellow',
            '#BC85A3',
            '#F8B195',
            '#4a86e8',
            '#93c47d',
            'darkgrey'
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
