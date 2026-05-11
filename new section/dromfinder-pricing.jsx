import { useState } from "react";

const plans = {
  owner: [
    {
      name: "Free",
      price: 0,
      period: "forever",
      color: "#6b7280",
      accent: "#f3f4f6",
      badge: null,
      features: [
        "1 property listing",
        "Up to 3 photos",
        "Basic property info",
        "Student enquiries via form",
        "Standard search placement",
      ],
      missing: [
        "No verified badge",
        "No contact number shown",
        "No analytics",
        "No featured placement",
      ],
      cta: "Get Started Free",
    },
    {
      name: "Standard",
      price: 299,
      period: "month",
      color: "#2563eb",
      accent: "#eff6ff",
      badge: "Most Popular",
      features: [
        "Up to 3 listings",
        "Up to 10 photos per listing",
        "✅ Verified Owner Badge",
        "Phone & WhatsApp number visible",
        "Student enquiry notifications",
        "Basic listing analytics",
        "Priority over Free listings",
      ],
      missing: [],
      cta: "Start Standard",
    },
    {
      name: "Premium",
      price: 699,
      period: "month",
      color: "#7c3aed",
      accent: "#f5f3ff",
      badge: "Best Value",
      features: [
        "Unlimited listings",
        "Up to 20 photos per listing",
        "✅ Verified Owner Badge",
        "📌 Featured placement in search",
        "WhatsApp quick-contact button",
        "Full analytics dashboard",
        "Video tour upload",
        "Priority customer support",
        "Monthly performance report",
      ],
      missing: [],
      cta: "Go Premium",
    },
    {
      name: "Elite",
      price: 1499,
      period: "month",
      color: "#b45309",
      accent: "#fffbeb",
      badge: "🏆 Top Tier",
      features: [
        "Everything in Premium",
        "🥇 Top of search results always",
        "Homepage featured card",
        "Social media promotion",
        "Dedicated account manager",
        "Dromfinder Verified Property seal",
        "Student shortlisting tool",
        "Early access to new features",
      ],
      missing: [],
      cta: "Go Elite",
    },
  ],
  student: [
    {
      name: "Free",
      price: 0,
      period: "forever",
      color: "#6b7280",
      accent: "#f3f4f6",
      badge: null,
      features: [
        "Browse all listings",
        "3 contact reveals per day",
        "Basic search & filter",
        "Save up to 5 listings",
        "Submit reviews",
      ],
      missing: [
        "No price alerts",
        "No early access",
        "Limited contacts",
      ],
      cta: "Join Free",
    },
    {
      name: "Student Pro",
      price: 49,
      period: "month",
      color: "#059669",
      accent: "#ecfdf5",
      badge: "🎓 Best for Students",
      features: [
        "Unlimited contact reveals",
        "⚡ Early access to new listings",
        "Price drop alerts via SMS",
        "Save & compare unlimited listings",
        "✅ Verified Student Badge",
        "🏅 Trusted Tenant profile boost",
        "Priority enquiry response",
        "Exclusive student-only deals",
      ],
      missing: [],
      cta: "Get Student Pro",
      yearlyPrice: 299,
    },
  ],
};

const boosts = [
  { name: "Basic Boost", price: 99, duration: "7 days", desc: "Top placement for 7 days" },
  { name: "Super Boost", price: 249, duration: "30 days", desc: "Top placement + highlighted badge" },
  { name: "City Featured", price: 499, duration: "30 days", desc: "Homepage featured card" },
];

const verifications = [
  { name: "Owner Verification", price: 199, type: "One-time", desc: "NID check, property document check", icon: "🏠", color: "#2563eb" },
  { name: "Student Verification", price: 49, type: "One-time", desc: "Student ID upload verified by team", icon: "🎓", color: "#059669" },
];

const reviews = [
  {
    name: "Rafiqul Islam",
    role: "Property Owner, Sylhet",
    avatar: "RI",
    color: "#2563eb",
    text: "Got 5 new tenants within the first week of listing on Dromfinder. The Premium plan is absolutely worth it!",
    stars: 5,
  },
  {
    name: "Nusrat Jahan",
    role: "Student, SUST",
    avatar: "NJ",
    color: "#059669",
    text: "Found my mess within 2 days! The verified badges gave me confidence that the listing was real and safe.",
    stars: 5,
  },
  {
    name: "Karim Hossain",
    role: "Property Owner, Dhaka",
    avatar: "KH",
    color: "#7c3aed",
    text: "The analytics dashboard showed me which listings get more views. Helped me improve my photos and descriptions.",
    stars: 4,
  },
];

function Stars({ count }) {
  return (
    <div style={{ display: "flex", gap: 2 }}>
      {[1, 2, 3, 4, 5].map((i) => (
        <span key={i} style={{ color: i <= count ? "#f59e0b" : "#d1d5db", fontSize: 14 }}>★</span>
      ))}
    </div>
  );
}

function PlanCard({ plan, isOwner }) {
  const isFree = plan.price === 0;
  const [yearly, setYearly] = useState(false);

  return (
    <div style={{
      background: "#fff",
      borderRadius: 20,
      border: `2px solid ${plan.badge ? plan.color : "#e5e7eb"}`,
      padding: "32px 28px",
      position: "relative",
      boxShadow: plan.badge ? `0 8px 40px ${plan.color}22` : "0 2px 12px #0000000a",
      transition: "transform 0.2s, box-shadow 0.2s",
      cursor: "default",
      flex: "1 1 220px",
      minWidth: 220,
      maxWidth: 300,
    }}
      onMouseEnter={e => { e.currentTarget.style.transform = "translateY(-6px)"; e.currentTarget.style.boxShadow = `0 16px 48px ${plan.color}33`; }}
      onMouseLeave={e => { e.currentTarget.style.transform = "translateY(0)"; e.currentTarget.style.boxShadow = plan.badge ? `0 8px 40px ${plan.color}22` : "0 2px 12px #0000000a"; }}
    >
      {plan.badge && (
        <div style={{
          position: "absolute", top: -14, left: "50%", transform: "translateX(-50%)",
          background: plan.color, color: "#fff", borderRadius: 20, padding: "4px 16px",
          fontSize: 12, fontWeight: 700, whiteSpace: "nowrap", fontFamily: "inherit",
        }}>
          {plan.badge}
        </div>
      )}

      <div style={{ fontFamily: "'Segoe UI', sans-serif" }}>
        <div style={{ fontSize: 13, fontWeight: 700, color: plan.color, textTransform: "uppercase", letterSpacing: 1, marginBottom: 6 }}>
          {plan.name}
        </div>

        <div style={{ display: "flex", alignItems: "flex-end", gap: 4, marginBottom: 4 }}>
          <span style={{ fontSize: 36, fontWeight: 900, color: "#111", lineHeight: 1 }}>
            {isFree ? "Free" : `৳${yearly && plan.yearlyPrice ? plan.yearlyPrice : plan.price}`}
          </span>
          {!isFree && (
            <span style={{ fontSize: 13, color: "#6b7280", marginBottom: 6 }}>
              /{yearly && plan.yearlyPrice ? "year" : plan.period}
            </span>
          )}
        </div>

        {plan.yearlyPrice && (
          <div style={{ display: "flex", alignItems: "center", gap: 8, marginBottom: 16 }}>
            <span style={{ fontSize: 12, color: "#6b7280" }}>Monthly</span>
            <div
              onClick={() => setYearly(!yearly)}
              style={{
                width: 40, height: 20, borderRadius: 10,
                background: yearly ? plan.color : "#d1d5db",
                position: "relative", cursor: "pointer", transition: "background 0.2s",
              }}
            >
              <div style={{
                width: 16, height: 16, borderRadius: "50%", background: "#fff",
                position: "absolute", top: 2, left: yearly ? 22 : 2, transition: "left 0.2s",
              }} />
            </div>
            <span style={{ fontSize: 12, color: "#6b7280" }}>Yearly <span style={{ color: "#059669", fontWeight: 700 }}>Save 50%</span></span>
          </div>
        )}

        <hr style={{ border: "none", borderTop: "1px solid #f3f4f6", margin: "16px 0" }} />

        <ul style={{ listStyle: "none", padding: 0, margin: "0 0 20px 0", display: "flex", flexDirection: "column", gap: 8 }}>
          {plan.features.map((f, i) => (
            <li key={i} style={{ fontSize: 13, color: "#374151", display: "flex", gap: 8, alignItems: "flex-start" }}>
              <span style={{ color: plan.color, fontWeight: 700, marginTop: 1 }}>✓</span> {f}
            </li>
          ))}
          {plan.missing && plan.missing.map((f, i) => (
            <li key={i} style={{ fontSize: 13, color: "#9ca3af", display: "flex", gap: 8, alignItems: "flex-start" }}>
              <span style={{ color: "#d1d5db" }}>✗</span> {f}
            </li>
          ))}
        </ul>

        <button style={{
          width: "100%", padding: "12px 0", borderRadius: 12,
          background: isFree ? "#f3f4f6" : plan.color,
          color: isFree ? "#374151" : "#fff",
          border: "none", fontSize: 14, fontWeight: 700,
          cursor: "pointer", transition: "opacity 0.2s", fontFamily: "inherit",
        }}
          onMouseEnter={e => e.currentTarget.style.opacity = "0.85"}
          onMouseLeave={e => e.currentTarget.style.opacity = "1"}
        >
          {plan.cta}
        </button>
      </div>
    </div>
  );
}

export default function DromfinderPricing() {
  const [tab, setTab] = useState("owner");

  return (
    <div style={{
      minHeight: "100vh",
      background: "linear-gradient(135deg, #f0f9ff 0%, #faf5ff 50%, #f0fdf4 100%)",
      fontFamily: "'Segoe UI', 'Helvetica Neue', sans-serif",
      padding: "0 0 80px 0",
    }}>

      {/* Header */}
      <div style={{ textAlign: "center", padding: "64px 24px 40px" }}>
        <div style={{
          display: "inline-block", background: "#fff", borderRadius: 40,
          padding: "6px 20px", fontSize: 13, fontWeight: 700, color: "#2563eb",
          border: "1px solid #bfdbfe", marginBottom: 20, letterSpacing: 0.5,
        }}>
          💼 Dromfinder Plans & Pricing
        </div>
        <h1 style={{ fontSize: "clamp(28px, 5vw, 48px)", fontWeight: 900, color: "#111", margin: "0 0 16px", lineHeight: 1.15 }}>
          Simple, Transparent Pricing
        </h1>
        <p style={{ fontSize: 17, color: "#6b7280", maxWidth: 520, margin: "0 auto 36px", lineHeight: 1.6 }}>
          Whether you're a student finding your next home or an owner growing your rental business — Dromfinder has a plan for you.
        </p>

        {/* Tab Toggle */}
        <div style={{
          display: "inline-flex", background: "#fff", borderRadius: 14,
          padding: 5, boxShadow: "0 2px 16px #0000001a", gap: 4,
        }}>
          {[
            { key: "owner", label: "🏠 I'm a Property Owner", color: "#2563eb" },
            { key: "student", label: "🎓 I'm a Student", color: "#059669" },
          ].map(t => (
            <button key={t.key} onClick={() => setTab(t.key)} style={{
              padding: "10px 24px", borderRadius: 10, border: "none",
              background: tab === t.key ? t.color : "transparent",
              color: tab === t.key ? "#fff" : "#6b7280",
              fontWeight: 700, fontSize: 14, cursor: "pointer",
              transition: "all 0.2s", fontFamily: "inherit",
            }}>
              {t.label}
            </button>
          ))}
        </div>
      </div>

      {/* Plans Grid */}
      <div style={{
        display: "flex", flexWrap: "wrap", gap: 24, justifyContent: "center",
        maxWidth: 1200, margin: "0 auto", padding: "0 24px",
      }}>
        {plans[tab].map((plan, i) => (
          <PlanCard key={i} plan={plan} isOwner={tab === "owner"} />
        ))}
      </div>

      {/* Boost Section (Owner only) */}
      {tab === "owner" && (
        <div style={{ maxWidth: 900, margin: "56px auto 0", padding: "0 24px" }}>
          <div style={{ textAlign: "center", marginBottom: 28 }}>
            <h2 style={{ fontSize: 26, fontWeight: 800, color: "#111", margin: "0 0 8px" }}>⚡ One-Time Listing Boosts</h2>
            <p style={{ color: "#6b7280", fontSize: 15 }}>Need a quick push? Boost any listing without changing your plan.</p>
          </div>
          <div style={{ display: "flex", gap: 16, flexWrap: "wrap", justifyContent: "center" }}>
            {boosts.map((b, i) => (
              <div key={i} style={{
                background: "#fff", borderRadius: 16, padding: "24px 28px",
                border: "1px solid #e5e7eb", flex: "1 1 200px", maxWidth: 260,
                boxShadow: "0 2px 12px #0000000a", textAlign: "center",
              }}>
                <div style={{ fontSize: 22, fontWeight: 900, color: "#111", marginBottom: 4 }}>৳{b.price}</div>
                <div style={{ fontSize: 14, fontWeight: 700, color: "#374151", marginBottom: 6 }}>{b.name}</div>
                <div style={{ fontSize: 12, color: "#6b7280", marginBottom: 16 }}>{b.desc} • {b.duration}</div>
                <button style={{
                  width: "100%", padding: "9px 0", borderRadius: 10,
                  background: "#fef3c7", color: "#92400e", border: "none",
                  fontSize: 13, fontWeight: 700, cursor: "pointer", fontFamily: "inherit",
                }}>Add Boost</button>
              </div>
            ))}
          </div>
        </div>
      )}

      {/* Verification & Trust Badges */}
      <div style={{ maxWidth: 900, margin: "56px auto 0", padding: "0 24px" }}>
        <div style={{ textAlign: "center", marginBottom: 28 }}>
          <h2 style={{ fontSize: 26, fontWeight: 800, color: "#111", margin: "0 0 8px" }}>🛡️ Verification & Trust Badges</h2>
          <p style={{ color: "#6b7280", fontSize: 15 }}>Build trust on both sides with our one-time verification process.</p>
        </div>
        <div style={{ display: "flex", gap: 16, flexWrap: "wrap", justifyContent: "center" }}>
          {verifications.map((v, i) => (
            <div key={i} style={{
              background: "#fff", borderRadius: 16, padding: "24px 28px",
              border: `1px solid ${v.color}44`, flex: "1 1 200px", maxWidth: 320,
              boxShadow: "0 2px 12px #0000000a", display: "flex", gap: 16, alignItems: "center"
            }}>
              <div style={{ fontSize: 36 }}>{v.icon}</div>
              <div style={{ flex: 1 }}>
                <div style={{ fontSize: 15, fontWeight: 800, color: "#111", marginBottom: 4 }}>{v.name}</div>
                <div style={{ fontSize: 13, color: "#6b7280", marginBottom: 8, lineHeight: 1.4 }}>{v.desc}</div>
                <div style={{ display: "flex", alignItems: "center", gap: 8 }}>
                  <span style={{ fontSize: 18, fontWeight: 900, color: v.color }}>৳{v.price}</span>
                  <span style={{ fontSize: 12, color: "#9ca3af", fontWeight: 600, background: "#f3f4f6", padding: "2px 8px", borderRadius: 12 }}>{v.type}</span>
                </div>
              </div>
            </div>
          ))}
        </div>
      </div>

      {/* Review System Section */}
      <div style={{ maxWidth: 900, margin: "64px auto 0", padding: "0 24px" }}>
        <div style={{
          background: "#fff", borderRadius: 24, padding: "40px 40px 36px",
          boxShadow: "0 4px 32px #0000000f", border: "1px solid #e5e7eb",
        }}>
          <div style={{ textAlign: "center", marginBottom: 32 }}>
            <h2 style={{ fontSize: 26, fontWeight: 800, color: "#111", margin: "0 0 10px" }}>⭐ How Our Review System Works</h2>
            <p style={{ color: "#6b7280", fontSize: 15, maxWidth: 500, margin: "0 auto" }}>
              Trust is everything. Our two-way review system protects both students and property owners.
            </p>
          </div>

          <div style={{ display: "flex", gap: 20, flexWrap: "wrap", marginBottom: 32 }}>
            {[
              {
                icon: "🎓",
                title: "Students Review Properties",
                color: "#059669",
                bg: "#ecfdf5",
                items: ["Accuracy of listing", "Cleanliness", "Value for money", "Owner communication", "Location & safety"],
              },
              {
                icon: "🏠",
                title: "Owners Review Students",
                color: "#2563eb",
                bg: "#eff6ff",
                items: ["Payment timeliness", "Cleanliness of property", "Communication", "Overall behaviour", "Builds Trusted Tenant badge"],
              },
              {
                icon: "🎁",
                title: "Review Rewards",
                color: "#7c3aed",
                bg: "#f5f3ff",
                items: ["10 Dromfinder Points per review", "Points redeemable for discounts", "'Highly Reviewed' badge at 10+ reviews", "Monthly Top Property featured free", "Trusted Tenant badge for students"],
              },
            ].map((block, i) => (
              <div key={i} style={{
                flex: "1 1 200px", background: block.bg,
                borderRadius: 16, padding: "20px 20px 24px",
                border: `1px solid ${block.color}22`,
              }}>
                <div style={{ fontSize: 28, marginBottom: 10 }}>{block.icon}</div>
                <div style={{ fontSize: 14, fontWeight: 800, color: block.color, marginBottom: 12 }}>{block.title}</div>
                <ul style={{ listStyle: "none", padding: 0, margin: 0, display: "flex", flexDirection: "column", gap: 6 }}>
                  {block.items.map((item, j) => (
                    <li key={j} style={{ fontSize: 12.5, color: "#374151", display: "flex", gap: 6 }}>
                      <span style={{ color: block.color, fontWeight: 700 }}>•</span> {item}
                    </li>
                  ))}
                </ul>
              </div>
            ))}
          </div>

          {/* Sample Reviews */}
          <h3 style={{ fontSize: 16, fontWeight: 800, color: "#111", marginBottom: 16 }}>What People Are Saying</h3>
          <div style={{ display: "flex", gap: 16, flexWrap: "wrap" }}>
            {reviews.map((r, i) => (
              <div key={i} style={{
                flex: "1 1 200px", background: "#fafafa", borderRadius: 14,
                padding: "16px 18px", border: "1px solid #f3f4f6",
              }}>
                <div style={{ display: "flex", alignItems: "center", gap: 10, marginBottom: 10 }}>
                  <div style={{
                    width: 36, height: 36, borderRadius: "50%", background: r.color,
                    color: "#fff", display: "flex", alignItems: "center", justifyContent: "center",
                    fontSize: 12, fontWeight: 800,
                  }}>{r.avatar}</div>
                  <div>
                    <div style={{ fontSize: 13, fontWeight: 700, color: "#111" }}>{r.name}</div>
                    <div style={{ fontSize: 11, color: "#9ca3af" }}>{r.role}</div>
                  </div>
                </div>
                <Stars count={r.stars} />
                <p style={{ fontSize: 12.5, color: "#4b5563", marginTop: 8, lineHeight: 1.5 }}>{r.text}</p>
              </div>
            ))}
          </div>
        </div>
      </div>

      {/* FAQ */}
      <div style={{ maxWidth: 700, margin: "56px auto 0", padding: "0 24px" }}>
        <h2 style={{ fontSize: 22, fontWeight: 800, color: "#111", textAlign: "center", marginBottom: 24 }}>❓ Frequently Asked Questions</h2>
        {[
          { q: "Can I upgrade or downgrade my plan anytime?", a: "Yes! You can change your plan at any time. Upgrades take effect immediately. Downgrades apply from the next billing cycle." },
          { q: "What payment methods are accepted?", a: "We accept bKash, Nagad, Rocket, and all major debit/credit cards for seamless Bangladeshi payments." },
          { q: "How does the commission model work?", a: "For online bookings made through Dromfinder, we charge a 5–10% platform fee on the monthly rent. Owners receive the rest directly." },
          { q: "Can I list my property for free?", a: "Absolutely! The Free plan lets you list one property with basic info. Upgrade when you're ready for more visibility and features." },
          { q: "How are reviews verified?", a: "Only students who have made a confirmed booking or stay can leave a review. This prevents fake reviews and ensures authenticity." },
        ].map((faq, i) => (
          <div key={i} style={{
            background: "#fff", borderRadius: 14, padding: "18px 22px",
            marginBottom: 12, border: "1px solid #e5e7eb",
          }}>
            <div style={{ fontSize: 14, fontWeight: 700, color: "#111", marginBottom: 6 }}>Q: {faq.q}</div>
            <div style={{ fontSize: 13, color: "#6b7280", lineHeight: 1.6 }}>{faq.a}</div>
          </div>
        ))}
      </div>

      {/* CTA Banner */}
      <div style={{ maxWidth: 800, margin: "56px auto 0", padding: "0 24px" }}>
        <div style={{
          background: "linear-gradient(135deg, #2563eb, #7c3aed)",
          borderRadius: 24, padding: "40px 40px", textAlign: "center", color: "#fff",
        }}>
          <h2 style={{ fontSize: 28, fontWeight: 900, margin: "0 0 12px" }}>Ready to Get Started?</h2>
          <p style={{ fontSize: 15, opacity: 0.85, margin: "0 0 28px" }}>
            Join thousands of students and owners already using Dromfinder across Bangladesh.
          </p>
          <div style={{ display: "flex", gap: 12, justifyContent: "center", flexWrap: "wrap" }}>
            <button style={{
              padding: "13px 32px", borderRadius: 12, border: "none",
              background: "#fff", color: "#2563eb", fontWeight: 800,
              fontSize: 15, cursor: "pointer", fontFamily: "inherit",
            }}>List Your Property</button>
            <button style={{
              padding: "13px 32px", borderRadius: 12,
              border: "2px solid rgba(255,255,255,0.5)",
              background: "transparent", color: "#fff", fontWeight: 700,
              fontSize: 15, cursor: "pointer", fontFamily: "inherit",
            }}>Find a Room</button>
          </div>
        </div>
      </div>
    </div>
  );
}
