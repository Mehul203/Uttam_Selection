<?php include 'db.php'; ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FAQ | Uttam Selection Shop - Children’s Wear</title>
    <meta name="description" content="Frequently asked questions for Uttam Selection Shop (Children’s Wear): sizes, returns/exchanges, delivery, payment, timings, alterations, and care.">
    <meta name="robots" content="index,follow">
    <link rel="canonical" href="/faqs.html">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
      :root { --primary:#0b7; --muted:#6c757d; }
      * { box-sizing: border-box; }
      body { margin:0; font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; }
      header { padding:24px 0; border-bottom:1px solid #eee; background:#ffffffcc; backdrop-filter: blur(6px); position: sticky; top:0; z-index: 10; }
      h1 { margin: 6px 0 4px; }
      p.sub { color:var(--muted); margin:0; }
      .faq-wrap { margin: 28px 0 60px; }
      .shadow-soft { box-shadow: 0 6px 20px #0000000d; }
      .accordion-item { border: none; }
      .accordion-button { gap: 10px; padding: 1rem 1.25rem; font-weight: 600; }
      .accordion-button:focus { box-shadow: none; }
      .accordion-button .lead-icon { width: 28px; height: 28px; display:grid; place-items:center; border-radius: 999px; background: #e6fff4; color:#0a7; font-size: 16px; }
      .accordion-button::after { transition: transform .25s ease; }
      .accordion-button:not(.collapsed)::after { transform: rotate(180deg); }
      .accordion-button.collapsed { background: #fff; }
      .accordion-button:hover { background:#f8f9fa; }
      .badge-soft { background: #f1f3f5; color:#495057; }
      .accordion-body { opacity: 0; transform: translateY(-4px); transition: opacity .25s ease, transform .25s ease; }
      .accordion-collapse.collapsing .accordion-body { opacity: 0; }
      .accordion-collapse.collapse.show .accordion-body { opacity: 1; transform: translateY(0); }
      .contact { background: #f9fffc; border:1px solid #e6fff4; }
      footer { border-top:1px solid #eee; }
      /* Scroll reveal */
      .reveal { opacity: 0; transform: translateY(16px); transition: opacity .5s ease, transform .5s ease; }
      .reveal.visible { opacity: 1; transform: none; }
      @media (max-width: 576px) {
        header { padding:16px 0; }
        h1 { font-size: 1.5rem; }
      }
    </style>
    <script type="application/ld+json">
      {
        "@context": "https://schema.org",
        "@type": "FAQPage",
        "mainEntity": [
          {
            "@type": "Question",
            "name": "What sizes are available for children’s wear?",
            "acceptedAnswer": {"@type":"Answer","text":"We stock sizes from Newborn up to 14+ Years. Fits can vary by brand, so please refer to the size chart or ask our staff for assistance."}
          },
          {
            "@type": "Question",
            "name": "What is your return/exchange policy?",
            "acceptedAnswer": {"@type":"Answer","text":"Unused, unwashed items with original tags can be exchanged within 7 days with the original bill. Hygiene products (e.g., innerwear/socks) are not eligible for exchange."}
          },
          {
            "@type": "Question",
            "name": "Do you offer delivery/home delivery?",
            "acceptedAnswer": {"@type":"Answer","text":"Home delivery is available in nearby areas. Minimum order value and delivery charges may apply depending on location."}
          },
          {
            "@type": "Question",
            "name": "What payment methods do you accept?",
            "acceptedAnswer": {"@type":"Answer","text":"We accept Cash, UPI (PhonePe/Google Pay/Paytm), and major debit/credit cards."}
          },
          {
            "@type": "Question",
            "name": "What are your store timings?",
            "acceptedAnswer": {"@type":"Answer","text":"We are open daily from 10:30 AM to 9:00 PM (timings may vary on festivals/special days)."}
          },
          {
            "@type": "Question",
            "name": "Do you offer alterations/customization?",
            "acceptedAnswer": {"@type":"Answer","text":"Basic alterations are available (charges/turnaround depend on the product). Please consult in-store during trial."}
          },
          {
            "@type": "Question",
            "name": "How should I wash/care for the clothes?",
            "acceptedAnswer": {"@type":"Answer","text":"Always check the wash-care label. Use gentle wash in cold water, wash dark and light colors separately, avoid bleach, and avoid prolonged direct sunlight."}
          }
        ]
      }
    </script>
  </head>
  <body>
    <header>
      <div class="container">
        <h1>Frequently Asked Questions (FAQ)</h1>
        <p class="sub">Uttam Selection Shop — Children’s Wear</p>
      </div>
    </header>

    <main class="container faq-wrap">
      <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
          <div class="accordion shadow-soft rounded-3 reveal" id="faqAccordion">
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#q1" aria-expanded="true" aria-controls="q1">
                  <span class="lead-icon"><i class="bi bi-rulers"></i></span>
                  What sizes are available for children’s wear?
                </button>
              </h2>
              <div id="q1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  We carry sizes from <strong>Newborn</strong> to <strong>14+ Years</strong>. Fits may vary by brand. Refer to our in-store size chart or ask our team for the best fit.
                  <div class="mt-2 d-flex gap-2 flex-wrap"><span class="badge rounded-pill badge-soft">Newborn–14Y</span><span class="badge rounded-pill badge-soft">Size Help</span></div>
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q2" aria-expanded="false" aria-controls="q2">
                  <span class="lead-icon"><i class="bi bi-arrow-repeat"></i></span>
                  What is your return/exchange policy?
                </button>
              </h2>
              <div id="q2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  Unused, unwashed items with <strong>original tags</strong> can be exchanged within <strong>7 days</strong> with the <strong>original bill</strong>. Hygiene items (e.g., <em>innerwear/socks</em>) are not exchangeable.
                  <div class="mt-2 d-flex gap-2 flex-wrap"><span class="badge rounded-pill badge-soft">7-Day Exchange</span><span class="badge rounded-pill badge-soft">Bill Required</span></div>
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q3" aria-expanded="false" aria-controls="q3">
                  <span class="lead-icon"><i class="bi bi-truck"></i></span>
                  Do you offer delivery/home delivery?
                </button>
              </h2>
              <div id="q3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  <strong>Home delivery</strong> is available in nearby areas. <em>Minimum order value</em> and <em>delivery charges</em> may apply depending on the location.
                  <div class="mt-2 d-flex gap-2 flex-wrap"><span class="badge rounded-pill badge-soft">Local Delivery</span><span class="badge rounded-pill badge-soft">Min. Order</span></div>
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q4" aria-expanded="false" aria-controls="q4">
                  <span class="lead-icon"><i class="bi bi-credit-card"></i></span>
                  What payment methods do you accept?
                </button>
              </h2>
              <div id="q4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  We accept <strong>Cash</strong>, <strong>UPI</strong> (PhonePe/Google Pay/Paytm), and major <strong>Debit/Credit Cards</strong>.
                  <div class="mt-2 d-flex gap-2 flex-wrap"><span class="badge rounded-pill badge-soft">Cash</span><span class="badge rounded-pill badge-soft">UPI</span><span class="badge rounded-pill badge-soft">Cards</span></div>
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q5" aria-expanded="false" aria-controls="q5">
                  <span class="lead-icon"><i class="bi bi-clock-history"></i></span>
                  What are your store timings?
                </button>
              </h2>
              <div id="q5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  We are open daily from <strong>10:30 AM – 9:00 PM</strong>. Timings may change on festivals/special days.
                  <div class="mt-2 d-flex gap-2 flex-wrap"><span class="badge rounded-pill badge-soft">Open Daily</span></div>
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q6" aria-expanded="false" aria-controls="q6">
                  <span class="lead-icon"><i class="bi bi-scissors"></i></span>
                  Do you offer alterations/customization?
                </button>
              </h2>
              <div id="q6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  We provide basic <strong>alterations</strong> (charges/turnaround depend on the product). Please consult in-store during your trial.
                  <div class="mt-2 d-flex gap-2 flex-wrap"><span class="badge rounded-pill badge-soft">Alteration</span></div>
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q7" aria-expanded="false" aria-controls="q7">
                  <span class="lead-icon"><i class="bi bi-droplet-half"></i></span>
                  How should I wash/care for the clothes?
                </button>
              </h2>
              <div id="q7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  Always check the <strong>wash-care label</strong>. Use gentle wash with cold water, wash dark and light colors separately, avoid bleach, and avoid prolonged direct sunlight.
                  <div class="mt-2 d-flex gap-2 flex-wrap"><span class="badge rounded-pill badge-soft">Care Tips</span></div>
                </div>
              </div>
            </div>
          </div>

          <section class="contact rounded-3 p-3 mt-4">
            <strong>Contact:</strong>
            <p class="mb-2 mt-1">Uttam Selection Shop — Children’s Wear</p>
            <div class="d-grid gap-2 gap-md-3 d-md-flex">
              <a class="btn btn-outline-dark d-inline-flex align-items-center" href="tel:+91 9512149013">
                <i class="bi bi-telephone me-2"></i>
                Call: +91 8849744811 
              </a>
              <a class="btn btn-success d-inline-flex align-items-center" target="" rel="noopener" href="https://wa.me/918849744811?text=Hello%20Uttam%20Selection%2C%20I%20have%20a%20query.">
                <i class="bi bi-whatsapp me-2"></i>
                WhatsApp Us
              </a>
              
             
              </a>
            </div>
          
          </section>
        </div>
      </div>
    </main>

   

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
      const yearEl = document.getElementById('year');
      if (yearEl) { yearEl.textContent = new Date().getFullYear(); }
      // Scroll reveal animation
      const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.15 });
      document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));
    </script>
  </body>
</html>


