@extends('layouts.app')

@section('title', 'Pricing - DormFinder')

@section('content')
@php
$plans = [
  'owner' => [
    [
      'name' => 'Free', 'price' => 0, 'period' => 'forever', 'color' => '#6b7280', 'accent' => '#f3f4f6', 'badge' => null,
      'features' => ['1 property listing', 'Up to 3 photos', 'Basic property info', 'Student enquiries via form', 'Standard search placement'],
      'missing' => ['No verified badge', 'No contact number shown', 'No analytics', 'No featured placement'],
      'cta' => 'Get Started Free'
    ],
    [
      'name' => 'Standard', 'price' => 299, 'period' => 'month', 'color' => '#2563eb', 'accent' => '#eff6ff', 'badge' => 'Most Popular',
      'features' => ['Up to 3 listings', 'Up to 10 photos per listing', '✅ Verified Owner Badge', 'Phone & WhatsApp number visible', 'Student enquiry notifications', 'Basic listing analytics', 'Priority over Free listings'],
      'missing' => [],
      'cta' => 'Start Standard'
    ],
    [
      'name' => 'Premium', 'price' => 699, 'period' => 'month', 'color' => '#7c3aed', 'accent' => '#f5f3ff', 'badge' => 'Best Value',
      'features' => ['Unlimited listings', 'Up to 20 photos per listing', '✅ Verified Owner Badge', '📌 Featured placement in search', 'WhatsApp quick-contact button', 'Full analytics dashboard', 'Video tour upload', 'Priority customer support', 'Monthly performance report'],
      'missing' => [],
      'cta' => 'Go Premium'
    ],
    [
      'name' => 'Elite', 'price' => 1499, 'period' => 'month', 'color' => '#b45309', 'accent' => '#fffbeb', 'badge' => '🏆 Top Tier',
      'features' => ['Everything in Premium', '🥇 Top of search results always', 'Homepage featured card', 'Social media promotion', 'Dedicated account manager', 'Dromfinder Verified Property seal', 'Student shortlisting tool', 'Early access to new features'],
      'missing' => [],
      'cta' => 'Go Elite'
    ]
  ],
  'student' => [
    [
      'name' => 'Free', 'price' => 0, 'period' => 'forever', 'color' => '#6b7280', 'accent' => '#f3f4f6', 'badge' => null,
      'features' => ['Browse all listings', '3 contact reveals per day', 'Basic search & filter', 'Save up to 5 listings', 'Submit reviews'],
      'missing' => ['No price alerts', 'No early access', 'Limited contacts'],
      'cta' => 'Join Free'
    ],
    [
      'name' => 'Student Pro', 'price' => 49, 'period' => 'month', 'color' => '#059669', 'accent' => '#ecfdf5', 'badge' => '🎓 Best for Students',
      'features' => ['Unlimited contact reveals', '⚡ Early access to new listings', 'Price drop alerts via SMS', 'Save & compare unlimited listings', '✅ Verified Student Badge', '🏅 Trusted Tenant profile boost', 'Priority enquiry response', 'Exclusive student-only deals'],
      'missing' => [],
      'cta' => 'Get Student Pro',
      'yearlyPrice' => 299
    ]
  ]
];

$boosts = [
  ['name' => 'Basic Boost', 'price' => 99, 'duration' => '7 days', 'desc' => 'Top placement for 7 days'],
  ['name' => 'Super Boost', 'price' => 249, 'duration' => '30 days', 'desc' => 'Top placement + highlighted badge'],
  ['name' => 'City Featured', 'price' => 499, 'duration' => '30 days', 'desc' => 'Homepage featured card']
];

$verifications = [
  ['name' => 'Owner Verification', 'price' => 199, 'type' => 'One-time', 'desc' => 'NID check, property document check', 'icon' => '🏠', 'color' => '#2563eb'],
  ['name' => 'Student Verification', 'price' => 49, 'type' => 'One-time', 'desc' => 'Student ID upload verified by team', 'icon' => '🎓', 'color' => '#059669']
];

$reviews = [
  ['name' => 'Rafiqul Islam', 'role' => 'Property Owner, Sylhet', 'avatar' => 'RI', 'color' => '#2563eb', 'text' => 'Got 5 new tenants within the first week of listing on Dromfinder. The Premium plan is absolutely worth it!', 'stars' => 5],
  ['name' => 'Nusrat Jahan', 'role' => 'Student, SUST', 'avatar' => 'NJ', 'color' => '#059669', 'text' => 'Found my mess within 2 days! The verified badges gave me confidence that the listing was real and safe.', 'stars' => 5],
  ['name' => 'Karim Hossain', 'role' => 'Property Owner, Dhaka', 'avatar' => 'KH', 'color' => '#7c3aed', 'text' => 'The analytics dashboard showed me which listings get more views. Helped me improve my photos and descriptions.', 'stars' => 4]
];

$reviewBlocks = [
  [
    'icon' => '🎓', 'title' => 'Students Review Properties', 'color' => '#059669', 'bg' => '#ecfdf5',
    'items' => ['Accuracy of listing', 'Cleanliness', 'Value for money', 'Owner communication', 'Location & safety']
  ],
  [
    'icon' => '🏠', 'title' => 'Owners Review Students', 'color' => '#2563eb', 'bg' => '#eff6ff',
    'items' => ['Payment timeliness', 'Cleanliness of property', 'Communication', 'Overall behaviour', 'Builds Trusted Tenant badge']
  ],
  [
    'icon' => '🎁', 'title' => 'Review Rewards', 'color' => '#7c3aed', 'bg' => '#f5f3ff',
    'items' => ['10 Dromfinder Points per review', 'Points redeemable for discounts', "'Highly Reviewed' badge at 10+ reviews", 'Monthly Top Property featured free', 'Trusted Tenant badge for students']
  ]
];

$faqs = [
  ['q' => 'Can I upgrade or downgrade my plan anytime?', 'a' => 'Yes! You can change your plan at any time. Upgrades take effect immediately. Downgrades apply from the next billing cycle.'],
  ['q' => 'What payment methods are accepted?', 'a' => 'We accept bKash, Nagad, Rocket, and all major debit/credit cards for seamless Bangladeshi payments.'],
  ['q' => 'How does the commission model work?', 'a' => 'For online bookings made through Dromfinder, we charge a 5–10% platform fee on the monthly rent. Owners receive the rest directly.'],
  ['q' => 'Can I list my property for free?', 'a' => 'Absolutely! The Free plan lets you list one property with basic info. Upgrade when you\'re ready for more visibility and features.'],
  ['q' => 'How are reviews verified?', 'a' => 'Only students who have made a confirmed booking or stay can leave a review. This prevents fake reviews and ensures authenticity.']
];
@endphp

<!-- We use vanilla JS for interactivity -->
<div style="min-height: 100vh; background: linear-gradient(135deg, #f0f9ff 0%, #faf5ff 50%, #f0fdf4 100%); font-family: 'Segoe UI', 'Helvetica Neue', sans-serif; padding: 0 0 80px 0;">

  <!-- Header -->
  <div style="text-align: center; padding: 64px 24px 40px;">
    <div style="display: inline-block; background: #fff; border-radius: 40px; padding: 6px 20px; font-size: 13px; font-weight: 700; color: #2563eb; border: 1px solid #bfdbfe; margin-bottom: 20px; letter-spacing: 0.5px;">
      💼 Dromfinder Plans & Pricing
    </div>
    <h1 style="font-size: clamp(28px, 5vw, 48px); font-weight: 900; color: #111; margin: 0 0 16px; line-height: 1.15;">
      Simple, Transparent Pricing
    </h1>
    <p style="font-size: 17px; color: #6b7280; max-width: 520px; margin: 0 auto 36px; line-height: 1.6;">
      Whether you're a student finding your next home or an owner growing your rental business — Dromfinder has a plan for you.
    </p>

    <!-- Tab Toggle -->
    <div style="display: inline-flex; background: #fff; border-radius: 14px; padding: 5px; box-shadow: 0 2px 16px #0000001a; gap: 4px;">
      <button id="tabOwner" onclick="switchTab('owner')" style="padding: 10px 24px; border-radius: 10px; border: none; background: #2563eb; color: #fff; font-weight: 700; font-size: 14px; cursor: pointer; transition: all 0.2s; font-family: inherit;">
        🏠 I'm a Property Owner
      </button>
      <button id="tabStudent" onclick="switchTab('student')" style="padding: 10px 24px; border-radius: 10px; border: none; background: transparent; color: #6b7280; font-weight: 700; font-size: 14px; cursor: pointer; transition: all 0.2s; font-family: inherit;">
        🎓 I'm a Student
      </button>
    </div>
  </div>

  <!-- Plans Grid -->
  <div style="display: flex; flex-wrap: wrap; gap: 24px; justify-content: center; max-width: 1200px; margin: 0 auto; padding: 0 24px;">
    @foreach(['owner', 'student'] as $role)
      @foreach($plans[$role] as $index => $plan)
        @php
          $isFree = $plan['price'] === 0;
          $hasYearly = isset($plan['yearlyPrice']);
          $borderColor = $plan['badge'] ? $plan['color'] : '#e5e7eb';
          $boxShadow = $plan['badge'] ? '0 8px 40px ' . $plan['color'] . '22' : '0 2px 12px #0000000a';
          $boxShadowHover = $plan['badge'] ? '0 16px 48px ' . $plan['color'] . '33' : '0 16px 48px #0000001a';
          $display = $role === 'student' ? 'display: none;' : '';
          $priceDisplay = $isFree ? 'Free' : '৳' . $plan['price'];
          $btnBg = $isFree ? '#f3f4f6' : $plan['color'];
          $btnColor = $isFree ? '#374151' : '#fff';
        @endphp
        <div class="plan-card role-{{ $role }}" data-hover-shadow="{{ $boxShadowHover }}" data-shadow="{{ $boxShadow }}" style="{{ $display }} background: #fff; border-radius: 20px; border: 2px solid {{ $borderColor }}; padding: 32px 28px; position: relative; box-shadow: {{ $boxShadow }}; transition: transform 0.2s, box-shadow 0.2s; cursor: default; flex: 1 1 220px; min-width: 220px; max-width: 300px;" onmouseenter="this.style.transform='translateY(-6px)'; this.style.boxShadow=this.getAttribute('data-hover-shadow');" onmouseleave="this.style.transform='translateY(0)'; this.style.boxShadow=this.getAttribute('data-shadow');">
          
          @if($plan['badge'])
            <div style="position: absolute; top: -14px; left: 50%; transform: translateX(-50%); background: {{ $plan['color'] }}; color: #fff; border-radius: 20px; padding: 4px 16px; font-size: 12px; font-weight: 700; white-space: nowrap; font-family: inherit;">
              {{ $plan['badge'] }}
            </div>
          @endif

          <div style="font-family: 'Segoe UI', sans-serif;">
            <div style="font-size: 13px; font-weight: 700; color: {{ $plan['color'] }}; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px;">
              {{ $plan['name'] }}
            </div>

            <div style="display: flex; align-items: flex-end; gap: 4px; margin-bottom: 4px;">
              <span id="price-{{ $role }}-{{ $index }}" style="font-size: 36px; font-weight: 900; color: #111; line-height: 1;">
                {{ $priceDisplay }}
              </span>
              @if(!$isFree)
                <span id="period-{{ $role }}-{{ $index }}" style="font-size: 13px; color: #6b7280; margin-bottom: 6px;">
                  /{{ $plan['period'] }}
                </span>
              @endif
            </div>

            @if($hasYearly)
              <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 16px;">
                <span style="font-size: 12px; color: #6b7280;">Monthly</span>
                <div onclick="toggleYearly('{{ $role }}', '{{ $index }}', '{{ $plan[&quot;price&quot;] }}', '{{ $plan[&quot;yearlyPrice&quot;] }}', '{{ $plan[&quot;color&quot;] }}')" id="toggle-bg-{{ $role }}-{{ $index }}" style="width: 40px; height: 20px; border-radius: 10px; background: #d1d5db; position: relative; cursor: pointer; transition: background 0.2s;">
                  <div id="toggle-dot-{{ $role }}-{{ $index }}" style="width: 16px; height: 16px; border-radius: 50%; background: #fff; position: absolute; top: 2px; left: 2px; transition: left 0.2s;"></div>
                </div>
                <span style="font-size: 12px; color: #6b7280;">Yearly <span style="color: #059669; font-weight: 700;">Save 50%</span></span>
              </div>
            @else
              <div style="height: 36px;"></div> <!-- Spacer -->
            @endif

            <hr style="border: none; border-top: 1px solid #f3f4f6; margin: 16px 0;" />

            <ul style="list-style: none; padding: 0; margin: 0 0 20px 0; display: flex; flex-direction: column; gap: 8px;">
              @foreach($plan['features'] as $f)
                <li style="font-size: 13px; color: #374151; display: flex; gap: 8px; align-items: flex-start;">
                  <span style="color: {{ $plan['color'] }}; font-weight: 700; margin-top: 1px;">✓</span> {{ $f }}
                </li>
              @endforeach
              @foreach($plan['missing'] ?? [] as $f)
                <li style="font-size: 13px; color: #9ca3af; display: flex; gap: 8px; align-items: flex-start;">
                  <span style="color: #d1d5db;">✗</span> {{ $f }}
                </li>
              @endforeach
            </ul>

            <button style="width: 100%; padding: 12px 0; border-radius: 12px; background: {{ $btnBg }}; color: {{ $btnColor }}; border: none; font-size: 14px; font-weight: 700; cursor: pointer; transition: opacity 0.2s; font-family: inherit;" onmouseenter="this.style.opacity='0.85'" onmouseleave="this.style.opacity='1'">
              {{ $plan['cta'] }}
            </button>
          </div>
        </div>
      @endforeach
    @endforeach
  </div>

  <!-- Boost Section (Owner only) -->
  <div id="owner-boosts" style="max-width: 900px; margin: 56px auto 0; padding: 0 24px;">
    <div style="text-align: center; margin-bottom: 28px;">
      <h2 style="font-size: 26px; font-weight: 800; color: #111; margin: 0 0 8px;">⚡ One-Time Listing Boosts</h2>
      <p style="color: #6b7280; font-size: 15px;">Need a quick push? Boost any listing without changing your plan.</p>
    </div>
    <div style="display: flex; gap: 16px; flex-wrap: wrap; justify-content: center;">
      @foreach($boosts as $b)
        <div style="background: #fff; border-radius: 16px; padding: 24px 28px; border: 1px solid #e5e7eb; flex: 1 1 200px; max-width: 260px; box-shadow: 0 2px 12px #0000000a; text-align: center;">
          <div style="font-size: 22px; font-weight: 900; color: #111; margin-bottom: 4px;">৳{{ $b['price'] }}</div>
          <div style="font-size: 14px; font-weight: 700; color: #374151; margin-bottom: 6px;">{{ $b['name'] }}</div>
          <div style="font-size: 12px; color: #6b7280; margin-bottom: 16px;">{{ $b['desc'] }} • {{ $b['duration'] }}</div>
          <button style="width: 100%; padding: 9px 0; border-radius: 10px; background: #fef3c7; color: #92400e; border: none; font-size: 13px; font-weight: 700; cursor: pointer; font-family: inherit;">Add Boost</button>
        </div>
      @endforeach
    </div>
  </div>

  <!-- Verification & Trust Badges -->
  <div style="max-width: 900px; margin: 56px auto 0; padding: 0 24px;">
    <div style="text-align: center; margin-bottom: 28px;">
      <h2 style="font-size: 26px; font-weight: 800; color: #111; margin: 0 0 8px;">🛡️ Verification & Trust Badges</h2>
      <p style="color: #6b7280; font-size: 15px;">Build trust on both sides with our one-time verification process.</p>
    </div>
    <div style="display: flex; gap: 16px; flex-wrap: wrap; justify-content: center;">
      @foreach($verifications as $v)
        <div style="background: #fff; border-radius: 16px; padding: 24px 28px; border: 1px solid {{ $v['color'] . '44' }}; flex: 1 1 200px; max-width: 320px; box-shadow: 0 2px 12px #0000000a; display: flex; gap: 16px; align-items: center;">
          <div style="font-size: 36px;">{{ $v['icon'] }}</div>
          <div style="flex: 1;">
            <div style="font-size: 15px; font-weight: 800; color: #111; margin-bottom: 4px;">{{ $v['name'] }}</div>
            <div style="font-size: 13px; color: #6b7280; margin-bottom: 8px; line-height: 1.4;">{{ $v['desc'] }}</div>
            <div style="display: flex; align-items: center; gap: 8px;">
              <span style="font-size: 18px; font-weight: 900; color: {{ $v['color'] }};">৳{{ $v['price'] }}</span>
              <span style="font-size: 12px; color: #9ca3af; font-weight: 600; background: #f3f4f6; padding: 2px 8px; border-radius: 12px;">{{ $v['type'] }}</span>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>

  <!-- Review System Section -->
  <div style="max-width: 900px; margin: 64px auto 0; padding: 0 24px;">
    <div style="background: #fff; border-radius: 24px; padding: 40px 40px 36px; box-shadow: 0 4px 32px #0000000f; border: 1px solid #e5e7eb;">
      <div style="text-align: center; margin-bottom: 32px;">
        <h2 style="font-size: 26px; font-weight: 800; color: #111; margin: 0 0 10px;">⭐ How Our Review System Works</h2>
        <p style="color: #6b7280; font-size: 15px; max-width: 500px; margin: 0 auto;">
          Trust is everything. Our two-way review system protects both students and property owners.
        </p>
      </div>

      <div style="display: flex; gap: 20px; flex-wrap: wrap; margin-bottom: 32px;">
        @foreach($reviewBlocks as $block)
          <div style="flex: 1 1 200px; background: {{ $block['bg'] }}; border-radius: 16px; padding: 20px 20px 24px; border: 1px solid {{ $block['color'] . '22' }};">
            <div style="font-size: 28px; margin-bottom: 10px;">{{ $block['icon'] }}</div>
            <div style="font-size: 14px; font-weight: 800; color: {{ $block['color'] }}; margin-bottom: 12px;">{{ $block['title'] }}</div>
            <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 6px;">
              @foreach($block['items'] as $item)
                <li style="font-size: 12.5px; color: #374151; display: flex; gap: 6px;">
                  <span style="color: {{ $block['color'] }}; font-weight: 700;">•</span> {{ $item }}
                </li>
              @endforeach
            </ul>
          </div>
        @endforeach
      </div>

      <!-- Sample Reviews -->
      <h3 style="font-size: 16px; font-weight: 800; color: #111; margin-bottom: 16px;">What People Are Saying</h3>
      <div style="display: flex; gap: 16px; flex-wrap: wrap;">
        @foreach($reviews as $r)
          <div style="flex: 1 1 200px; background: #fafafa; border-radius: 14px; padding: 16px 18px; border: 1px solid #f3f4f6;">
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
              <div style="width: 36px; height: 36px; border-radius: 50%; background: {{ $r['color'] }}; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800;">
                {{ $r['avatar'] }}
              </div>
              <div>
                <div style="font-size: 13px; font-weight: 700; color: #111;">{{ $r['name'] }}</div>
                <div style="font-size: 11px; color: #9ca3af;">{{ $r['role'] }}</div>
              </div>
            </div>
            <div style="display: flex; gap: 2px;">
              @for($i = 1; $i <= 5; $i++)
                @php
                  $starColor = $i <= $r['stars'] ? '#f59e0b' : '#d1d5db';
                @endphp
                <span style="color: {{ $starColor }}; font-size: 14px;">★</span>
              @endfor
            </div>
            <p style="font-size: 12.5px; color: #4b5563; margin-top: 8px; line-height: 1.5;">{{ $r['text'] }}</p>
          </div>
        @endforeach
      </div>
    </div>
  </div>

  <!-- FAQ -->
  <div style="max-width: 700px; margin: 56px auto 0; padding: 0 24px;">
    <h2 style="font-size: 22px; font-weight: 800; color: #111; text-align: center; margin-bottom: 24px;">❓ Frequently Asked Questions</h2>
    @foreach($faqs as $faq)
      <div style="background: #fff; border-radius: 14px; padding: 18px 22px; margin-bottom: 12px; border: 1px solid #e5e7eb;">
        <div style="font-size: 14px; font-weight: 700; color: #111; margin-bottom: 6px;">Q: {{ $faq['q'] }}</div>
        <div style="font-size: 13px; color: #6b7280; line-height: 1.6;">{{ $faq['a'] }}</div>
      </div>
    @endforeach
  </div>

  <!-- CTA Banner -->
  <div style="max-width: 800px; margin: 56px auto 0; padding: 0 24px;">
    <div style="background: linear-gradient(135deg, #2563eb, #7c3aed); border-radius: 24px; padding: 40px 40px; text-align: center; color: #fff;">
      <h2 style="font-size: 28px; font-weight: 900; margin: 0 0 12px;">Ready to Get Started?</h2>
      <p style="font-size: 15px; opacity: 0.85; margin: 0 0 28px;">
        Join thousands of students and owners already using Dromfinder across Bangladesh.
      </p>
      <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
        <a href="{{ route('owner.properties.create') }}" style="padding: 13px 32px; border-radius: 12px; background: #fff; color: #2563eb; font-weight: 800; font-size: 15px; text-decoration: none; display: inline-block;">
          List Your Property
        </a>
        <a href="{{ route('student.search') }}" style="padding: 13px 32px; border-radius: 12px; border: 2px solid rgba(255,255,255,0.5); background: transparent; color: #fff; font-weight: 700; font-size: 15px; text-decoration: none; display: inline-block;">
          Find a Room
        </a>
      </div>
    </div>
  </div>
</div>

<script>
  let currentTab = 'owner';
  let yearlyState = {}; // { 'student-1': true }

  function switchTab(tab) {
    currentTab = tab;
    // Toggle active styles on buttons
    const btnOwner = document.getElementById('tabOwner');
    const btnStudent = document.getElementById('tabStudent');
    
    if(tab === 'owner') {
      btnOwner.style.background = '#2563eb';
      btnOwner.style.color = '#fff';
      btnStudent.style.background = 'transparent';
      btnStudent.style.color = '#6b7280';
      document.getElementById('owner-boosts').style.display = 'block';
    } else {
      btnStudent.style.background = '#059669';
      btnStudent.style.color = '#fff';
      btnOwner.style.background = 'transparent';
      btnOwner.style.color = '#6b7280';
      document.getElementById('owner-boosts').style.display = 'none';
    }

    // Show/hide plan cards
    document.querySelectorAll('.plan-card').forEach(el => {
      el.style.display = 'none';
    });
    document.querySelectorAll('.role-' + tab).forEach(el => {
      el.style.display = 'block';
    });
  }

  function toggleYearly(role, index, monthlyPrice, yearlyPrice, color) {
    const key = role + '-' + index;
    const isYearly = !yearlyState[key];
    yearlyState[key] = isYearly;

    const bg = document.getElementById('toggle-bg-' + key);
    const dot = document.getElementById('toggle-dot-' + key);
    const priceEl = document.getElementById('price-' + key);
    const periodEl = document.getElementById('period-' + key);

    if(isYearly) {
      bg.style.background = color;
      dot.style.left = '22px';
      priceEl.innerText = '৳' + yearlyPrice;
      periodEl.innerText = '/year';
    } else {
      bg.style.background = '#d1d5db';
      dot.style.left = '2px';
      priceEl.innerText = '৳' + monthlyPrice;
      periodEl.innerText = '/month';
    }
  }
</script>
@endsection
