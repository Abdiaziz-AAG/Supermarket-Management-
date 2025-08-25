<?php include __DIR__.'/layout_start.php'; ?>
<h4 class="mb-3">Dashboard</h4>

<div class="row g-3">
  <div class="col-md-3">
    <div class="card shadow-sm h-100">
      <div class="card-body">
        <div class="text-muted small">Sales Today</div>
        <div class="fs-4 fw-bold" id="cardSalesToday">$0.00</div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm h-100">
      <div class="card-body">
        <div class="text-muted small">This Month</div>
        <div class="fs-4 fw-bold" id="cardSalesMonth">$0.00</div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm h-100">
      <div class="card-body">
        <div class="text-muted small">Orders</div>
        <div class="fs-4 fw-bold" id="cardOrders">0</div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm h-100">
      <div class="card-body">
        <div class="text-muted small">Low Stock</div>
        <div class="fs-4 fw-bold" id="cardLowStock">0</div>
      </div>
    </div>
  </div>
</div>

<div class="card shadow-sm mt-3">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <div class="fw-semibold">Sales (Last 7 days)</div>
      <div class="text-muted small">Nasiye Shop</div>
    </div>
    <canvas id="salesChart" height="90"></canvas>
  </div>
</div>

<script>
$(function(){
  $.getJSON('api/stats.php', function(res){
    $('#cardSalesToday').text(res.sales_today_formatted);
    $('#cardSalesMonth').text(res.sales_month_formatted);
    $('#cardOrders').text(res.orders);
    $('#cardLowStock').text(res.low_stock);

    const ctx = document.getElementById('salesChart');
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: res.last7.labels,
        datasets: [{label:'Sales', data: res.last7.data, tension:.3}]
      },
      options: {
        plugins:{legend:{display:false}},
        scales:{y:{beginAtZero:true}}
      }
    });
  });
});
</script>

<?php include __DIR__.'/layout_end.php'; ?>
