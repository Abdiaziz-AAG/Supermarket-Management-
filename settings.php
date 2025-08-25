<?php include __DIR__.'/layout_start.php'; ?>
<h4 class="mb-3">Settings</h4>
<div class="card shadow-sm">
  <div class="card-body">
    <form id="formSettings">
      <div class="row g-2">
        <div class="col-md-4"><label class="form-label">Shop Name</label><input name="shop_name" id="shop_name" class="form-control" value="Nasiye Shop"></div>
        <div class="col-md-6"><label class="form-label">Shop Location</label><input name="shop_location" id="shop_location" class="form-control" value="Zone-K Hodan, Mogadishu Somalia"></div>
        <div class="col-md-2"><label class="form-label">Currency</label><input name="currency" id="currency" class="form-control" value="USD"></div>
      </div>
      <div class="row g-2 mt-1">
        <div class="col-md-3"><label class="form-label">Tax %</label><input type="number" step="0.01" name="tax_percent" id="tax_percent" class="form-control" value="0"></div>
      </div>
      <div class="mt-3"><button class="btn btn-success">Save</button></div>
    </form>
  </div>
</div>
<script>
$('#formSettings').on('submit', function(e){
  e.preventDefault();
  $.post('api/stats.php', $(this).serialize()+'&save_settings=1', function(){ alert('Saved'); });
});
$(function(){
  $.getJSON('api/stats.php', {get_settings:1}, function(s){
    if(s){
      $('#shop_name').val(s.shop_name);
      $('#shop_location').val(s.shop_location);
      $('#currency').val(s.currency);
      $('#tax_percent').val(s.tax_percent);
    }
  });
});
</script>
<?php include __DIR__.'/layout_end.php'; ?>
