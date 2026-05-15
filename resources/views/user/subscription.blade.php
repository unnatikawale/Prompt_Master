@extends('layouts.app')

@section('content')
<div class="container py-5 main-content">
    <div class="text-center mb-5">
        <h1 class="fw-bold mb-2">Choose Your Plan</h1>
        <p class="text-muted mb-0">Flexible pricing for every need. Billed per <span class="text-primary">plan interval</span>.</p>
    </div>

    @if(isset($plans) && $plans->count())
        <div class="row g-4 justify-content-center">
            @php
                $gradients = [
                    ['#45b7ff', '#6a5bf5'], // blue to indigo
                    ['#7b5df9', '#ff4f9a'], // purple to pink
                    ['#22d68a', '#1aa4ff'], // green to blue
                    ['#ff8a00', '#e52e71'], // orange to magenta
                ];
            @endphp

            @foreach($plans as $idx => $plan)
                @php
                    $g = $gradients[$idx % count($gradients)];
                    $gradientCss = "linear-gradient(90deg, {$g[0]}, {$g[1]})";
                @endphp
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="pricing-card h-100 shadow-sm">
                        <div class="badge-ribbon" style="background: {{ $gradientCss }};">
                            <div class="price fw-bold">${{ number_format($plan->price ?? 0, 0) }}</div>
                        </div>

                        <div class="card-inner">
                            <div class="text-uppercase fw-bold mb-1" style="letter-spacing: .06em; color: #6c63ff;">
                                {{ strtoupper($plan->name) }}
                            </div>
                            <div class="text-muted small mb-3">per {{ $plan->interval === 'year' ? 'year' : 'month' }}</div>

                            <ul class="feature-list list-unstyled mb-4">
                                @php
                                    $features = is_array($plan->features) ? $plan->features : array_filter(preg_split('/\r?\n/', (string)($plan->description ?? '' )));
                                    // Ensure at least a few lines for layout
                                    if (empty($features)) {
                                        $features = [
                                            'Access to curated prompts',
                                            'Email support',
                                            'Dashboard analytics',
                                            'Community access',
                                            'Cancel anytime',
                                        ];
                                    }
                                @endphp
                                @foreach($features as $i => $feat)
                                    <li class="d-flex align-items-start gap-2 mb-2">
                                        <span class="check" aria-hidden="true"></span>
                                        <span>{{ $feat }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <button type="button" class="btn order-btn w-100 open-purchase-modal"
                                data-plan-id="{{ $plan->id }}"
                                data-plan-name="{{ $plan->name }}"
                                data-plan-price="{{ $plan->price }}"
                                data-plan-interval="{{ $plan->interval }}"
                                style="background: {{ $gradientCss }};">
                                Buy Plan
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center text-muted py-5">No plans available.</div>
    @endif
</div>

<style>
    .pricing-card {
        position: relative;
        border-radius: 18px;
        background: #fff;
        overflow: hidden;
    }
    .pricing-card .badge-ribbon {
        position: relative;
        height: 68px;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
    }
    .pricing-card .badge-ribbon::before,
    .pricing-card .badge-ribbon::after {
        content: '';
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 46px;
        height: 12px;
        background: inherit;
        filter: brightness(0.9);
    }
    .pricing-card .badge-ribbon::before { left: -12px; border-top-left-radius: 12px; border-bottom-left-radius: 12px; }
    .pricing-card .badge-ribbon::after { right: -12px; border-top-right-radius: 12px; border-bottom-right-radius: 12px; }
    .pricing-card .price { color: #fff; text-shadow: 0 2px 6px rgba(0,0,0,.2); }

    .pricing-card .card-inner { padding: 1.5rem; }

    .feature-list .check {
        width: 20px; height: 20px; flex: 0 0 20px; border-radius: 50%;
        background: #21c779; position: relative; margin-top: 2px;
    }
    .feature-list .check::after {
        content: ''; position: absolute; left: 6px; top: 3px; width: 6px; height: 10px; border: solid #fff; border-width: 0 2px 2px 0; transform: rotate(45deg);
    }
    .feature-list .check.x { background: #ff4f70; }
    .feature-list .check.x::after { width: 10px; height: 2px; border: none; background: #fff; left: 5px; top: 9px; transform: rotate(45deg); box-shadow: 0 0 0 0 #fff; }
    .feature-list .check.x::before { content: ''; position: absolute; width: 10px; height: 2px; background: #fff; left: 5px; top: 9px; transform: rotate(-45deg); }

    .order-btn { color: #fff; border: none; border-radius: 999px; padding: .6rem 1rem; font-weight: 600; }
    .order-btn:hover { opacity: .95; color: #fff; }
</style>
<!-- Purchase Modal -->
<div id="purchaseModal" class="pmodal" aria-hidden="true" style="display:none;">
  <div class="pmodal-dialog">
    <div class="pmodal-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0" id="pmTitle">Choose plan</h5>
      <button type="button" class="pm-close" aria-label="Close">×</button>
    </div>
    <div class="pmodal-body">
      <!-- Step 1: Choose billing -->
      <div class="pm-step" id="pmStep1">
        <div class="d-flex gap-2 mb-3">
          <!-- <span class="badge bg-danger-subtle text-danger fw-semibold">Free Trial</span> -->
          <button class="pm-tab active" data-billing="recurring">Recurring</button>
          <button class="pm-tab" data-billing="one-time">One-time</button>
        </div>
        <!-- Notes for tabs -->
        <div id="pmNotesRecurring">
          
        </div>
        <div id="pmNotesOnetime" style="display:none;">
          
        </div>

        <!-- Recurring options (default) -->
        <div class="pm-options" id="pmRecurringOpts">
          <label class="pm-radio">
            <input type="radio" name="pmCycle" value="monthly" checked>
            <div>
              <div class="fw-semibold">Monthly</div>
              <div class="text-muted small" id="pmMonthlyPrice">₹0.00</div>
            </div>
          </label>
          <label class="pm-radio">
            <input type="radio" name="pmCycle" value="yearly">
            <div>
              <div class="fw-semibold d-flex align-items-center gap-2">Yearly <span class="badge bg-primary-subtle text-primary">Best Value</span></div>
              <div class="text-muted small" id="pmYearlyPrice">₹0.00</div>
            </div>
          </label>
        </div>

        <!-- One-time options -->
        <div class="pm-options" id="pmOnetimeOpts" style="display:none; max-height:220px; overflow:auto;">
          <label class="pm-radio">
            <input type="radio" name="pmOnetime" value="12m" checked>
            <div>
              <div class="fw-semibold">12 months</div>
              <div class="text-muted small" id="pm12mPrice">₹0.00</div>
            </div>
          </label>
          <label class="pm-radio">
            <input type="radio" name="pmOnetime" value="1m">
            <div>
              <div class="fw-semibold">1 month</div>
              <div class="text-muted small" id="pm1mPrice">₹0.00</div>
            </div>
          </label>
          <label class="pm-radio">
            <input type="radio" name="pmOnetime" value="1w">
            <div>
              <div class="fw-semibold">1 week</div>
              <div class="text-muted small" id="pm1wPrice">₹0.00</div>
            </div>
          </label>
          <label class="pm-radio">
            <input type="radio" name="pmOnetime" value="1d">
            <div>
              <div class="fw-semibold">1 day</div>
              <div class="text-muted small" id="pm1dPrice">₹0.00</div>
            </div>
          </label>
        </div>

        <div class="small text-muted mt-2" id="pmEndsOn" style="display:none;">
          Ends on <span id="pmEndsOnDate"></span>
        </div>

        <div class="d-flex justify-content-between text-muted small mt-3">
          <div id="pmDueTodayLabel">Due today <span class="text-success">(30 days free)</span></div>
          <div id="pmDueToday">₹0.00</div>
        </div>
        <button class="btn btn-primary w-100 mt-3" id="pmNext">Pay and Activate</button>
      </div>
    </div>
  </div>
</div>

<style>
  .pmodal{position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:2000;display:flex;align-items:center;justify-content:center;padding:20px}
  .pmodal-dialog{background:#fff;border-radius:14px;max-width:820px;width:100%;box-shadow:0 10px 30px rgba(0,0,0,.2);overflow:hidden}
  .pmodal-header{padding:16px 20px;border-bottom:1px solid #eee}
  .pm-close{background:#f3f4f6;border:none;border-radius:8px;width:36px;height:36px;font-size:20px;line-height:1}
  .pmodal-body{padding:22px}
  .pm-tab{border:1px solid #e0e0ff;background:#f6f7ff;color:#4a44ff;border-radius:12px;padding:6px 12px;font-weight:600}
  .pm-tab.active{background:#4a44ff;color:#fff}
  .pm-options{display:flex;flex-direction:column;gap:10px}
  .pm-radio{display:flex;gap:12px;align-items:center;border:1px solid #e5e7eb;border-radius:12px;padding:12px}
  .pm-payopt{display:flex;gap:12px;align-items:center;border:1px solid #e5e7eb;border-radius:12px;padding:14px;margin-bottom:10px}
  .pm-upi input, .pm-upi select{height:44px}
  .pm-card input, .pm-card select{height:44px}
  @media (max-width: 600px){.pmodal-dialog{max-width:95%}}
</style>

<script>
  (function(){
    const modal = document.getElementById('purchaseModal');
    const closeBtn = modal.querySelector('.pm-close');
    const step1 = document.getElementById('pmStep1');
    const nextBtn = document.getElementById('pmNext');
    const due1 = document.getElementById('pmDueToday');
    const monthlyPriceEl = document.getElementById('pmMonthlyPrice');
    const yearlyPriceEl = document.getElementById('pmYearlyPrice');
    const tabs = modal.querySelectorAll('.pm-tab');
    const title = document.getElementById('pmTitle');
    const notesRecurring = document.getElementById('pmNotesRecurring');
    const notesOnetime = document.getElementById('pmNotesOnetime');
    const recurringOpts = document.getElementById('pmRecurringOpts');
    const onetimeOpts = document.getElementById('pmOnetimeOpts');
    const dueTodayLabel = document.getElementById('pmDueTodayLabel');
    const endsOn = document.getElementById('pmEndsOn');
    const endsOnDate = document.getElementById('pmEndsOnDate');
    const onetimeRadios = () => modal.querySelectorAll('input[name="pmOnetime"]');
    const cycleRadios = () => modal.querySelectorAll('input[name="pmCycle"]');

    // Inject current authenticated user details for prefilling payment page
    const currentUser = {
      name: @json(auth()->user()->name ?? ''),
      email: @json(auth()->user()->email ?? ''),
      phone: @json(auth()->user()->mobile_number ?? ''),
    };
    let selectedPlan = { id:null, name:'', price:0, interval:'month' };
    let billing = 'recurring';
    let cycle = 'monthly';
    let duration = '12m'; // for one-time
    let lastOnetimePrice = 0; // cache computed one-time price for redirect

    function formatINR(v){
      try{ return new Intl.NumberFormat('en-IN',{style:'currency',currency:'INR'}).format(v); }catch(e){return '₹'+(v||0)}
    }

    function openModal(btn){
      selectedPlan = {
        id: parseInt(btn.dataset.planId),
        name: btn.dataset.planName,
        price: parseFloat(btn.dataset.planPrice || 0),
        interval: btn.dataset.planInterval
      };

      // compute display prices (yearly as 12x monthly with 2 months free example)
      const monthly = selectedPlan.price;
      const yearly = Math.round(monthly * 12 * 0.8333); // ~2 months off
      monthlyPriceEl.textContent = formatINR(monthly);
      yearlyPriceEl.textContent = `${formatINR(yearly)} (approx ₹${Math.round(yearly/12)}/mo)`;
      // One-time pricing derived from monthly
      const p12m = Math.round(monthly * 12);
      const p1m  = Math.round(monthly);
      const p1w  = Math.round(monthly / 4);
      const p1d  = Math.max(1, Math.round(monthly / 30));
      modal.querySelector('#pm12mPrice').textContent = formatINR(p12m);
      modal.querySelector('#pm1mPrice').textContent  = formatINR(p1m);
      modal.querySelector('#pm1wPrice').textContent  = formatINR(p1w);
      modal.querySelector('#pm1dPrice').textContent  = formatINR(p1d);

      // Defaults
      due1.textContent = formatINR(0);
      title.textContent = 'Choose plan';

      modal.style.display='flex';
      step1.style.display='block';
      document.body.style.overflow='hidden';
    }

    function closeModal(){ modal.style.display='none'; document.body.style.overflow=''; }

    document.querySelectorAll('.open-purchase-modal').forEach(btn=>{
      btn.addEventListener('click',()=>openModal(btn));
    });
    closeBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', (e)=>{ if(e.target===modal) closeModal(); });

    // tabs
    tabs.forEach(tab=>{
      tab.addEventListener('click',()=>{
        tabs.forEach(t=>t.classList.remove('active'));
        tab.classList.add('active');
        billing = tab.dataset.billing; // 'recurring' or 'one-time'
        // Toggle sections
        if(billing==='recurring'){
          notesRecurring.style.display='block';
          notesOnetime.style.display='none';
          recurringOpts.style.display='flex';
          onetimeOpts.style.display='none';
          endsOn.style.display='none';
          dueTodayLabel.innerHTML = 'Due today <span class="text-success">(30 days free)</span>';
          due1.textContent = formatINR(0);
        }else{
          notesRecurring.style.display='none';
          notesOnetime.style.display='block';
          recurringOpts.style.display='none';
          onetimeOpts.style.display='flex';
          dueTodayLabel.textContent = 'Due today';
          // Recompute shown due for selected duration
          updateOnetimeSummary();
        }
      });
    });

    // cycle change
    cycleRadios().forEach(r=>{
      r.addEventListener('change',()=>{ cycle = r.value; });
    });

    // one-time duration change
    function updateOnetimeSummary(){
      const sel = [...onetimeRadios()].find(x=>x.checked)?.value || '12m';
      duration = sel;
      // pick price text
      let price = 0, days = 0;
      const m = selectedPlan.price;
      if(sel==='12m'){ price = Math.round(m*12); days = 365; }
      if(sel==='1m'){ price = Math.round(m); days = 30; }
      if(sel==='1w'){ price = Math.round(m/4); days = 7; }
      if(sel==='1d'){ price = Math.max(1, Math.round(m/30)); days = 1; }
      due1.textContent = formatINR(price);
      lastOnetimePrice = price;
      // end date
      const end = new Date();
      end.setDate(end.getDate()+days);
      endsOnDate.textContent = end.toLocaleDateString(undefined,{ day:'2-digit', month:'long', year:'numeric'});
      endsOn.style.display='block';
    }
    onetimeRadios().forEach(r=>{ r.addEventListener('change', updateOnetimeSummary); });

    function getSelectedAmount(){
      if(billing === 'recurring'){
        if(cycle === 'yearly'){
          return Math.round((selectedPlan.price || 0) * 12 * 0.8333); // yearly discounted
        }
        return Math.round(selectedPlan.price || 0); // monthly
      }
      // one-time uses the cached value (sync with UI)
      if(!lastOnetimePrice){
        const m = selectedPlan.price || 0;
        lastOnetimePrice = Math.round(m*12); // default '12m'
      }
      return lastOnetimePrice;
    }

    nextBtn.addEventListener('click', ()=>{
      // Redirect to Razorpay index page with selected plan and user details
      const params = new URLSearchParams({
        plan_id: String(selectedPlan.id ?? ''),
        plan_name: selectedPlan.name ?? '',
        billing,
        cycle,
        duration,
        amount: String(getSelectedAmount()),
        name: currentUser.name || '',
        email: currentUser.email || '',
        phone: currentUser.phone || '',
      });
      window.location.href = `${"{{ url('/razorpay') }}"}?${params.toString()}`;
    });

    // Removed Step 2 and card/UPI form logic for single-step flow
  })();
</script>
@endsection
