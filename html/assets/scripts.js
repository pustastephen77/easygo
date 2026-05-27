// Minimal client-side JS for payment UI and form validation
(function(){
  function qs(sel, ctx){ return (ctx||document).querySelector(sel); }
  function qsa(sel, ctx){ return Array.from((ctx||document).querySelectorAll(sel)); }

  // Toggle payment method sections
  function togglePM() {
    var method = (qs('input[name="payment_method"]:checked')||{}).value;
    qsa('.pm-group').forEach(function(el){ el.style.display = 'none'; });
    if (!method) return;
    var el = qs('#pm-' + method.replace('_',''));
    if (el) el.style.display = '';
  }

  document.addEventListener('change', function(e){
    if (e.target && e.target.name === 'payment_method') togglePM();
  });

  // On DOM ready, initialize
  document.addEventListener('DOMContentLoaded', function(){
    togglePM();
    // Fetch and update cart count for dynamic pages
    var _lastCartCount = null;
    function updateCartCount(){
      try{
        fetch('api/cart_count.php', {cache:'no-store'})
          .then(function(r){ if (!r.ok) throw new Error('Network'); return r.json(); })
          .then(function(data){
            if (!data) return;
            var els = qsa('.cart-count');
            els.forEach(function(el){
              var newVal = String(data.count);
              if (el.textContent !== newVal){
                el.textContent = newVal;
                // animate
                el.classList.remove('pop');
                // trigger reflow
                void el.offsetWidth;
                el.classList.add('pop');
                // remove class after animation
                setTimeout(function(){ el.classList.remove('pop'); }, 500);
              }
            });
            _lastCartCount = data.count;
          }).catch(function(){/* ignore */});
      }catch(e){}
    }
    updateCartCount();
    // refresh periodically
    setInterval(updateCartCount, 30000);

    var form = qs('#checkout-form');
    if (!form) return;
    form.addEventListener('submit', function(ev){
      var btn = qs('#pay-btn');
      // basic client-side validation
      var name = qs('input[name="name"]').value.trim();
      var email = qs('input[name="email"]').value.trim();
      var pm = (qs('input[name="payment_method"]:checked')||{}).value;
      var errs = [];
      if (!name) errs.push('Name is required');
      if (!email || !/^\S+@\S+\.\S+$/.test(email)) errs.push('Valid email required');
      if (!pm) errs.push('Select a payment method');
      if (pm === 'credit_card'){
        var cc = qs('input[name="cc_number"]').value.replace(/\D/g,'');
        var cvc = qs('input[name="cc_cvc"]').value.trim();
        var ccname = qs('input[name="cc_name"]').value.trim();
        if (cc.length < 12) errs.push('Enter a valid card number');
        if (!/^[0-9]{3,4}$/.test(cvc)) errs.push('Enter a valid CVC');
        if (!ccname) errs.push('Cardholder name required');
      }
      if (pm === 'paypal'){
        var pp = qs('input[name="paypal_email"]').value.trim();
        if (!pp || !/^\S+@\S+\.\S+$/.test(pp)) errs.push('Enter a valid PayPal email');
      }
      if (pm === 'gcash'){
        var gc = qs('input[name="gcash_number"]').value.trim();
        if (!gc) errs.push('Enter a valid GCash number');
      }
      if (errs.length){
        ev.preventDefault();
        alert(errs.join('\n'));
        return false;
      }
      // disable button & show processing
      if (btn){ btn.disabled = true; btn.textContent = 'Processing...'; }
      // let form submit normally
    });
  });
})();
