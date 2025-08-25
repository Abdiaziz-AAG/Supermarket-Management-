<?php include __DIR__.'/layout_start_pos.php'; ?>
<h4 class="mb-3">New Sale</h4>

<div class="row g-3">
  <div class="col-lg-8">
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="row g-2 align-items-end">
          <div class="col-md-5">
            <label class="form-label">Scan / Search Product (Code or Name)</label>
            <input id="scan" class="form-control" placeholder="Scan barcode or type">
          </div>
          <div class="col-md-3">
            <label class="form-label">Customer Name</label>
            <input id="custName" class="form-control" placeholder="Optional">
          </div>
          <div class="col-md-2">
            <label class="form-label">Type</label>
            <select id="custType" class="form-select">
              <option value="retail">Retail</option>
              <option value="wholesale">Wholesale</option>
            </select>
          </div>
          <div class="col-md-2">
            <button class="btn btn-primary w-100" id="btnAdd">Add</button>
          </div>
        </div>

        <div class="table-responsive mt-3">
          <table class="table table-sm align-middle">
            <thead class="table-light">
              <tr><th>Code</th><th>Name</th><th class="text-end">Price</th><th class="text-end">Qty</th><th class="text-end">Total</th><th></th></tr>
            </thead>
            <tbody id="cart"></tbody>
          </table>
        </div>

        <div class="row g-2">
          <div class="col-md-3">
            <label class="form-label">Discount %</label>
            <input id="discount" type="number" class="form-control" value="0">
          </div>
          <div class="col-md-3">
            <label class="form-label">Tax %</label>
            <input id="tax" type="number" class="form-control" value="0">
          </div>
          <div class="col-md-6 text-end">
            <div class="fw-semibold">Subtotal: <span id="subt">0.00</span></div>
            <div class="fw-semibold">Grand Total: <span id="grand">0.00</span></div>
          </div>
        </div>

        <div class="mt-3 d-flex gap-2 justify-content-end">
          <button class="btn btn-success" id="btnSave">Save & Print</button>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="fw-semibold mb-2">Receipt Preview</div>
        <div id="receiptZone">
          <div class="receipt">
            <div class="text-center">
              <div class="fw-bold">Nasiye Shop</div>
              <div class="small text-muted">Zone-K Hodan, Mogadishu Somalia</div>
            </div>
            <div class="small mt-2" id="rDate">Date: --</div>
            <div class="small">Customer: <span id="rCust">-</span></div>
            <hr class="my-2">
            <div id="rItems" class="small"></div>
            <hr class="my-2">
            <div class="small d-flex justify-content-between"><span>Subtotal</span><span id="rSubt">0.00</span></div>
            <div class="small d-flex justify-content-between"><span>Discount</span><span id="rDisc">0.00</span></div>
            <div class="small d-flex justify-content-between"><span>Tax</span><span id="rTax">0.00</span></div>
            <div class="small d-flex justify-content-between fw-bold"><span>Total</span><span id="rTotal">0.00</span></div>
            <div class="text-center small text-muted mt-2">Thank you!</div>
          </div>
        </div>
        <button class="btn btn-dark w-100 mt-2" id="btnPrint">Print (80mm)</button>
      </div>
    </div>
  </div>
</div>

<style>
/* Thermal receipt style */
.receipt{ width: 76mm; background:#fff; padding:10px; font-family: "Courier New", monospace; color:#111; }
@media print {
  @page { size: 80mm auto; margin: 3mm; }
  body * { visibility: hidden !important; }
  #receiptZone, #receiptZone * { visibility: visible !important; }
  #receiptZone { position: absolute; left:0; top:0; }
}
</style>

<script>
let cart = [];
function renderCart(){
  const tb = $('#cart').empty();
  let subtotal = 0;
  cart.forEach((i,idx)=>{
    const total = i.price * i.qty;
    subtotal += total;
    const tr = $('<tr/>');
    tr.append(`<td>${i.sku}</td>`);
    tr.append(`<td>${i.name}</td>`);
    tr.append(`<td class="text-end"><input type="number" step="0.01" class="form-control form-control-sm text-end price" data-i="${idx}" value="${i.price}"></td>`);
    
    // Qty input + buttons
    tr.append(`
      <td class="text-end d-flex gap-1">
        <button class="btn btn-sm btn-outline-secondary qty-minus" data-i="${idx}">-</button>
        <input type="number" class="form-control form-control-sm text-center qty" data-i="${idx}" value="${i.qty}" style="max-width:60px;">
        <button class="btn btn-sm btn-outline-secondary qty-plus" data-i="${idx}">+</button>
      </td>
    `);
    
    tr.append(`<td class="text-end">${total.toFixed(2)}</td>`);
    tr.append(`<td class="text-end"><button class="btn btn-sm btn-outline-danger rem" data-i="${idx}">x</button></td>`);
    tb.append(tr);
  });
  const disc = parseFloat($('#discount').val()||0);
  const tax = parseFloat($('#tax').val()||0);
  const discAmount = subtotal*(disc/100);
  const taxed = (subtotal - discAmount)*(1+tax/100);
  $('#subt').text(subtotal.toFixed(2));
  $('#grand').text(taxed.toFixed(2));

  // receipt preview
  $('#rDate').text('Date: ' + new Date().toLocaleString());
  $('#rCust').text($('#custName').val()||'-');
  const itemsDiv = $('#rItems').empty();
  cart.forEach(i=>{
    itemsDiv.append(`<div class="d-flex justify-content-between"><span>${i.name} x${i.qty}</span><span>${(i.price*i.qty).toFixed(2)}</span></div>`);
  });
  $('#rSubt').text(subtotal.toFixed(2));
  $('#rDisc').text(discAmount.toFixed(2));
  $('#rTax').text(((subtotal-discAmount)*tax/100).toFixed(2));
  $('#rTotal').text(taxed.toFixed(2));
}

// update cart live
$(document).on('input','.qty,.price,#discount,#tax,#custName', renderCart);
$(document).on('click','.rem', function(){ cart.splice($(this).data('i'),1); renderCart(); });

// qty buttons
$(document).on('click','.qty-plus', function(){
  let i = $(this).data('i');
  cart[i].qty += 1;
  renderCart();
});
$(document).on('click','.qty-minus', function(){
  let i = $(this).data('i');
  if(cart[i].qty > 1) cart[i].qty -= 1;
  renderCart();
});

function searchProduct(q, cb){
  $.getJSON('api/products.php', {q}, function(res){
    if(res && res.length) cb(res[0]);
    else alert('Product not found');
  });
}
$('#btnAdd').on('click', function(){
  const q = $('#scan').val().trim();
  if(!q) return;
  searchProduct(q, function(p){
    const found = cart.find(i=>i.id==p.id);
    if(found) found.qty += 1;
    else cart.push({id:p.id, sku:p.sku, name:p.name, price: Number(p.price), qty:1});
    $('#scan').val('');
    renderCart();
  });
});
$('#scan').on('keydown', function(e){
  if(e.key==='Enter'){ e.preventDefault(); $('#btnAdd').click(); }
});

$('#btnSave').on('click', function(){
  if(!cart.length){ alert('Cart is empty'); return; }
  const payload = {
    customer_name: $('#custName').val(),
    customer_type: $('#custType').val(),
    discount: $('#discount').val()||0,
    tax: $('#tax').val()||0,
    items: JSON.stringify(cart)
  };
  $.post('api/sales.php', payload, function(res){
    try{ res = JSON.parse(res); }catch(e){}
    if(res.success){
      window.open('print_receipt.php?id='+res.sale_id, '_blank');
      cart = []; renderCart();
    } else {
      alert(res.message || 'Error saving sale');
    }
  });
});

$('#btnPrint').on('click', function(){
  window.print();
});

renderCart();
</script>

<?php include __DIR__.'/layout_end_pos.php'; ?>
