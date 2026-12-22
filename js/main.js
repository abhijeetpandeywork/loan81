/**
 * LOAN81 - Master JavaScript Controller
 * Dynamic Calculations, Interactive Sliders, Lead Wizard, and UX Handlers
 */

document.addEventListener('DOMContentLoaded', () => {
  initMobileMenu();
  initHeroSliders();
  initEmiCalculator();
  initFaqAccordion();
  initDocsTabs();
  initLeadModal();
  initFormSubmissions();
});

/* ==========================================================================
   1. MOBILE MENU & HEADER SCROLL
   ========================================================================== */
function initMobileMenu() {
  const mobileToggle = document.querySelector('.mobile-toggle');
  const drawer = document.getElementById('mobileDrawer');
  const overlay = document.getElementById('drawerOverlay');
  const closeBtn = document.getElementById('drawerCloseBtn');
  const navMenu = document.querySelector('.nav-menu');
  const header = document.querySelector('.main-header');

  const openDrawer = () => {
    if (drawer) {
      drawer.classList.add('active');
      const b = drawer.querySelector('.drawer-body');
      if (b) b.scrollTop = 0;
    }
    if (overlay) overlay.classList.add('active');
    if (navMenu) navMenu.classList.add('active');
    if (mobileToggle) mobileToggle.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
  };

  const closeDrawer = () => {
    if (drawer) drawer.classList.remove('active');
    if (overlay) overlay.classList.remove('active');
    if (navMenu) navMenu.classList.remove('active');
    if (mobileToggle) mobileToggle.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  };

  if (mobileToggle) {
    mobileToggle.addEventListener('click', (e) => {
      e.stopPropagation();
      const isOpen = (drawer && drawer.classList.contains('active')) || (navMenu && navMenu.classList.contains('active'));
      if (isOpen) {
        closeDrawer();
      } else {
        openDrawer();
      }
    });
  }

  if (closeBtn) {
    closeBtn.addEventListener('click', closeDrawer);
  }

  if (overlay) {
    overlay.addEventListener('click', closeDrawer);
  }

  // Close when clicking any nav link or CTA button inside drawer
  if (drawer) {
    drawer.querySelectorAll('a, .open-lead-modal').forEach(el => {
      el.addEventListener('click', closeDrawer);
    });
  }

  // Header scroll elevation
  window.addEventListener('scroll', () => {
    if (header) {
      if (window.scrollY > 20) {
        header.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.08)';
      } else {
        header.style.boxShadow = '0 2px 15px rgba(0, 0, 0, 0.05)';
      }
    }
  });
}

/* ==========================================================================
   2. HERO QUICK LEAD SLIDER & PRESET CHIPS
   ========================================================================== */
function initHeroSliders() {
  const heroSlider = document.getElementById('heroLoanAmountSlider');
  const heroDisplay = document.getElementById('heroLoanAmountDisplay');
  const amountChips = document.querySelectorAll('.quick-amount-chips .amount-chip');

  if (heroSlider && heroDisplay) {
    const updateHeroDisplay = (val) => {
      const numericVal = parseInt(val || heroSlider.value, 10);
      heroDisplay.textContent = '₹' + formatIndianCurrency(numericVal);
      updateSliderTrack(heroSlider);

      // Update active chip state
      if (amountChips.length) {
        amountChips.forEach(chip => {
          if (parseInt(chip.dataset.val, 10) === numericVal) {
            chip.classList.add('active');
          } else {
            chip.classList.remove('active');
          }
        });
      }
    };

    heroSlider.addEventListener('input', () => updateHeroDisplay());
    updateHeroDisplay();

    // Click handler for preset chips
    amountChips.forEach(chip => {
      chip.addEventListener('click', () => {
        const val = parseInt(chip.dataset.val, 10);
        heroSlider.value = val;
        updateHeroDisplay(val);
      });
    });
  }
}

/* ==========================================================================
   3. INTERACTIVE EMI & LOAN CALCULATOR
   ========================================================================== */
function initEmiCalculator() {
  // Tabs
  const tabBtns = document.querySelectorAll('.calc-tab-btn');
  const monthlyCalcWrap = document.getElementById('monthlyCalcWrap');
  const flexiCalcWrap = document.getElementById('flexiCalcWrap');

  if (tabBtns.length > 0) {
    tabBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        tabBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const mode = btn.getAttribute('data-mode');
        if (mode === 'flexi') {
          if (monthlyCalcWrap) monthlyCalcWrap.style.display = 'none';
          if (flexiCalcWrap) flexiCalcWrap.style.display = 'block';
          calculateFlexiLoan();
        } else {
          if (monthlyCalcWrap) monthlyCalcWrap.style.display = 'block';
          if (flexiCalcWrap) flexiCalcWrap.style.display = 'none';
          calculateMonthlyEmi();
        }
      });
    });
  }

  // Monthly Sliders
  const monthlyAmount = document.getElementById('emiAmount');
  const monthlyRate = document.getElementById('emiRate');
  const monthlyTenure = document.getElementById('emiTenure');

  // Monthly Displays
  const emiAmountDisplay = document.getElementById('emiAmountDisplay');
  const emiRateDisplay = document.getElementById('emiRateDisplay');
  const emiTenureDisplay = document.getElementById('emiTenureDisplay');

  // Summary Elements
  const summaryMonthlyEmi = document.getElementById('summaryMonthlyEmi');
  const summaryPrincipal = document.getElementById('summaryPrincipal');
  const summaryInterest = document.getElementById('summaryInterest');
  const summaryTotalPayable = document.getElementById('summaryTotalPayable');

  function calculateMonthlyEmi() {
    if (!monthlyAmount || !monthlyRate || !monthlyTenure) return;

    const P = parseFloat(monthlyAmount.value);
    const annualRate = parseFloat(monthlyRate.value);
    const months = parseInt(monthlyTenure.value, 10);

    // Update displays
    if (emiAmountDisplay) emiAmountDisplay.textContent = '₹' + formatIndianCurrency(P);
    if (emiRateDisplay) emiRateDisplay.textContent = annualRate.toFixed(1) + '%';
    if (emiTenureDisplay) emiTenureDisplay.textContent = months + ' Months (' + (months / 12).toFixed(1) + ' Yrs)';

    updateSliderTrack(monthlyAmount);
    updateSliderTrack(monthlyRate);
    updateSliderTrack(monthlyTenure);

    // Formula: E = P * r * (1+r)^n / ((1+r)^n - 1)
    const r = (annualRate / 12) / 100;
    let emi = 0;
    if (r === 0) {
      emi = P / months;
    } else {
      emi = (P * r * Math.pow(1 + r, months)) / (Math.pow(1 + r, months) - 1);
    }

    const totalPayable = emi * months;
    const totalInterest = totalPayable - P;

    if (summaryMonthlyEmi) summaryMonthlyEmi.textContent = '₹' + formatIndianCurrency(Math.round(emi));
    if (summaryPrincipal) summaryPrincipal.textContent = '₹' + formatIndianCurrency(Math.round(P));
    if (summaryInterest) summaryInterest.textContent = '₹' + formatIndianCurrency(Math.round(totalInterest));
    if (summaryTotalPayable) summaryTotalPayable.textContent = '₹' + formatIndianCurrency(Math.round(totalPayable));

    // Dynamic visual ratio bar
    const barPrincipal = document.getElementById('emiBarPrincipal');
    const barInterest = document.getElementById('emiBarInterest');
    if (barPrincipal && barInterest && totalPayable > 0) {
      const pPct = Math.max(10, Math.min(90, (P / totalPayable) * 100));
      const iPct = 100 - pPct;
      barPrincipal.style.width = pPct.toFixed(1) + '%';
      barInterest.style.width = iPct.toFixed(1) + '%';
      barPrincipal.title = 'Principal: ' + pPct.toFixed(0) + '%';
      barInterest.title = 'Interest: ' + iPct.toFixed(0) + '%';
    }
  }

  if (monthlyAmount && monthlyRate && monthlyTenure) {
    [monthlyAmount, monthlyRate, monthlyTenure].forEach(input => {
      input.addEventListener('input', calculateMonthlyEmi);
    });
    calculateMonthlyEmi();
  }

  // Flexi Short-Term Calculator (Days-based)
  const flexiAmount = document.getElementById('flexiAmount');
  const flexiDays = document.getElementById('flexiDays');
  const flexiRate = document.getElementById('flexiRate');

  const flexiAmountDisplay = document.getElementById('flexiAmountDisplay');
  const flexiDaysDisplay = document.getElementById('flexiDaysDisplay');
  const flexiRateDisplay = document.getElementById('flexiRateDisplay');

  const flexiTotalPayable = document.getElementById('flexiTotalPayable');
  const flexiTotalInterest = document.getElementById('flexiTotalInterest');

  function calculateFlexiLoan() {
    if (!flexiAmount || !flexiDays || !flexiRate) return;

    const P = parseFloat(flexiAmount.value);
    const days = parseInt(flexiDays.value, 10);
    const dailyRate = parseFloat(flexiRate.value);

    if (flexiAmountDisplay) flexiAmountDisplay.textContent = '₹' + formatIndianCurrency(P);
    if (flexiDaysDisplay) flexiDaysDisplay.textContent = days + ' Days';
    if (flexiRateDisplay) flexiRateDisplay.textContent = dailyRate.toFixed(2) + '% / Day';

    updateSliderTrack(flexiAmount);
    updateSliderTrack(flexiDays);
    updateSliderTrack(flexiRate);

    const interest = P * (dailyRate / 100) * days;
    const total = P + interest;

    if (flexiTotalInterest) flexiTotalInterest.textContent = '₹' + formatIndianCurrency(Math.round(interest));
    if (flexiTotalPayable) flexiTotalPayable.textContent = '₹' + formatIndianCurrency(Math.round(total));
  }

  if (flexiAmount && flexiDays && flexiRate) {
    [flexiAmount, flexiDays, flexiRate].forEach(input => {
      input.addEventListener('input', calculateFlexiLoan);
    });
  }
}

function updateSliderTrack(slider) {
  const min = parseFloat(slider.min) || 0;
  const max = parseFloat(slider.max) || 100;
  const val = parseFloat(slider.value) || 0;
  const percentage = ((val - min) / (max - min)) * 100;
  slider.style.background = `linear-gradient(to right, #0052ff 0%, #0052ff ${percentage}%, #e2e8f0 ${percentage}%, #e2e8f0 100%)`;
}

function formatIndianCurrency(num) {
  return Number(num).toLocaleString('en-IN');
}

/* ==========================================================================
   4. FAQ ACCORDION
   ========================================================================== */
function initFaqAccordion() {
  const faqItems = document.querySelectorAll('.faq-item');

  faqItems.forEach(item => {
    const questionBtn = item.querySelector('.faq-question');
    const answer = item.querySelector('.faq-answer');

    if (questionBtn && answer) {
      questionBtn.addEventListener('click', () => {
        const isActive = item.classList.contains('active');

        // Close other items
        faqItems.forEach(other => {
          if (other !== item) {
            other.classList.remove('active');
            const otherAns = other.querySelector('.faq-answer');
            if (otherAns) otherAns.style.maxHeight = null;
          }
        });

        // Toggle current
        if (!isActive) {
          item.classList.add('active');
          answer.style.maxHeight = answer.scrollHeight + 'px';
        } else {
          item.classList.remove('active');
          answer.style.maxHeight = null;
        }
      });
    }
  });
}

/* ==========================================================================
   5. ELIGIBILITY & DOCUMENT CHECKLIST TABS
   ========================================================================== */
function initDocsTabs() {
  const docTabBtns = document.querySelectorAll('.docs-tab-btn');
  const salariedView = document.getElementById('docsSalariedView');
  const selfEmployedView = document.getElementById('docsSelfEmployedView');

  if (docTabBtns.length > 0) {
    docTabBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        docTabBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const target = btn.getAttribute('data-target');
        if (target === 'self-employed') {
          if (salariedView) salariedView.style.display = 'none';
          if (selfEmployedView) selfEmployedView.style.display = 'grid';
        } else {
          if (salariedView) salariedView.style.display = 'grid';
          if (selfEmployedView) selfEmployedView.style.display = 'none';
        }
      });
    });
  }
}

/* ==========================================================================
   6. MULTI-STEP MODAL LEAD APPLICATION WIZARD
   ========================================================================== */
function initLeadModal() {
  const modal = document.getElementById('leadModalOverlay');
  const openButtons = document.querySelectorAll('.open-lead-modal');
  const closeBtn = document.getElementById('closeModalBtn');
  const nextBtns = document.querySelectorAll('.wizard-next-btn');
  const prevBtns = document.querySelectorAll('.wizard-prev-btn');
  const steps = document.querySelectorAll('.wizard-step');
  const progressBars = document.querySelectorAll('.progress-step');

  let currentStep = 1;

  function setStep(stepNum) {
    currentStep = stepNum;
    steps.forEach(s => s.classList.remove('active'));
    progressBars.forEach((p, idx) => {
      if (idx < stepNum) {
        p.classList.add('active');
      } else {
        p.classList.remove('active');
      }
    });

    const targetStepEl = document.getElementById(`wizardStep${stepNum}`);
    if (targetStepEl) targetStepEl.classList.add('active');
  }

  function openModal(prefilledLoanType = '') {
    if (modal) {
      modal.classList.add('active');
      document.body.style.overflow = 'hidden';
      const loanSelect = document.getElementById('wizardLoanType');
      if (loanSelect) {
        if (prefilledLoanType && Array.from(loanSelect.options).some(opt => opt.value === prefilledLoanType)) {
          loanSelect.value = prefilledLoanType;
        } else if (!loanSelect.value) {
          loanSelect.value = 'Personal Loan';
        }
      }
      setStep(1);
    }
  }

  function closeModal() {
    if (modal) {
      modal.classList.remove('active');
      document.body.style.overflow = '';
    }
  }

  openButtons.forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const loanType = btn.getAttribute('data-loan-type') || '';
      openModal(loanType);
    });
  });

  if (closeBtn) closeBtn.addEventListener('click', closeModal);

  if (modal) {
    modal.addEventListener('click', (e) => {
      if (e.target === modal) closeModal();
    });
  }

  nextBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      if (validateStep(currentStep)) {
        if (currentStep < 3) {
          setStep(currentStep + 1);
        }
      }
    });
  });

  prevBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      if (currentStep > 1) {
        setStep(currentStep - 1);
      }
    });
  });

  function validateStep(step) {
    if (step === 1) {
      const loanType = document.getElementById('wizardLoanType');
      const amount = document.getElementById('wizardLoanAmount');
      if (loanType && !loanType.value) {
        alert('Please select a loan type.');
        return false;
      }
      if (amount && (!amount.value || amount.value < 10000)) {
        alert('Please enter a valid loan amount (min ₹10,000).');
        return false;
      }
    } else if (step === 2) {
      const city = document.getElementById('wizardCity');
      const income = document.getElementById('wizardMonthlyIncome');
      if (city && !city.value.trim()) {
        alert('Please enter your city/location.');
        return false;
      }
      if (income && !income.value) {
        alert('Please enter your estimated monthly income.');
        return false;
      }
    }
    return true;
  }
}

/* ==========================================================================
   7. FORM SUBMISSIONS & WHATSAPP BRIDGE
   ========================================================================== */
function initFormSubmissions() {
  // Hero Quick Form
  const heroForm = document.getElementById('heroQuickForm');
  if (heroForm) {
    heroForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const loanType = document.getElementById('heroLoanType') ? document.getElementById('heroLoanType').value : 'Personal Loan';
      const amount = document.getElementById('heroLoanAmountSlider') ? document.getElementById('heroLoanAmountSlider').value : '500000';
      const name = document.getElementById('heroFullName') ? document.getElementById('heroFullName').value.trim() : '';
      const phone = document.getElementById('heroPhone') ? document.getElementById('heroPhone').value.trim() : '';
      const cibil = document.getElementById('heroCibil') ? document.getElementById('heroCibil').value : '750+';
      const city = document.getElementById('heroCity') ? document.getElementById('heroCity').value.trim() : '';

      if (!phone || phone.length < 10) {
        alert('Please enter a valid 10-digit mobile number.');
        return;
      }

      handleLeadSuccess({
        source: 'Hero Quick Form',
        name: name,
        loan_type: loanType,
        loanType: loanType,
        amount: amount,
        cibil_score: cibil,
        cibilScore: cibil,
        phone: phone,
        city: city
      });
    });
  }

  // Homepage Dedicated Enquiry Form
  const homeEnquiryForm = document.getElementById('homeFullEnquiryForm');
  if (homeEnquiryForm) {
    homeEnquiryForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('homeFullName') ? document.getElementById('homeFullName').value.trim() : '';
      const phone = document.getElementById('homePhone') ? document.getElementById('homePhone').value.trim() : '';
      const loanType = document.getElementById('homeLoanType') ? document.getElementById('homeLoanType').value : 'Personal Loan';
      const amount = document.getElementById('homeLoanAmount') ? document.getElementById('homeLoanAmount').value : '';
      const employmentType = document.getElementById('homeEmployment') ? document.getElementById('homeEmployment').value : '';
      const monthlyIncome = document.getElementById('homeMonthlyIncome') ? document.getElementById('homeMonthlyIncome').value : '';
      const cibil = document.getElementById('homeCibil') ? document.getElementById('homeCibil').value : '750+';
      const city = document.getElementById('homeCity') ? document.getElementById('homeCity').value.trim() : '';

      if (!phone || phone.length < 10) {
        alert('Please enter a valid 10-digit mobile number.');
        return;
      }

      handleLeadSuccess({
        source: 'Homepage Direct Application',
        name: name,
        phone: phone,
        loan_type: loanType,
        loanType: loanType,
        amount: amount,
        employment_type: employmentType,
        employmentType: employmentType,
        monthly_income: monthlyIncome,
        monthlyIncome: monthlyIncome,
        cibil_score: cibil,
        cibilScore: cibil,
        city: city
      });
    });
  }

  // Wizard Final Submit
  const wizardForm = document.getElementById('wizardLeadForm');
  if (wizardForm) {
    wizardForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('wizardFullName') ? document.getElementById('wizardFullName').value.trim() : '';
      const phone = document.getElementById('wizardPhone') ? document.getElementById('wizardPhone').value.trim() : '';
      const email = document.getElementById('wizardEmail') ? document.getElementById('wizardEmail').value.trim() : '';
      const loanType = document.getElementById('wizardLoanType') ? document.getElementById('wizardLoanType').value : 'Personal Loan';
      const amount = document.getElementById('wizardLoanAmount') ? document.getElementById('wizardLoanAmount').value : '';
      const employmentType = document.getElementById('wizardEmployment') ? document.getElementById('wizardEmployment').value : '';
      const monthlyIncome = document.getElementById('wizardMonthlyIncome') ? document.getElementById('wizardMonthlyIncome').value : '';
      const cibil = document.getElementById('wizardCibil') ? document.getElementById('wizardCibil').value : '750+';
      const city = document.getElementById('wizardCity') ? document.getElementById('wizardCity').value.trim() : '';

      if (!phone || phone.length < 10) {
        alert('Please enter a valid 10-digit mobile number.');
        return;
      }

      handleLeadSuccess({
        source: 'Multi-Step Modal Wizard',
        name: name,
        phone: phone,
        email: email,
        loan_type: loanType,
        loanType: loanType,
        amount: amount,
        employment_type: employmentType,
        employmentType: employmentType,
        monthly_income: monthlyIncome,
        monthlyIncome: monthlyIncome,
        cibil_score: cibil,
        cibilScore: cibil,
        city: city
      });
    });
  }

  // Contact Page Form
  const contactForm = document.getElementById('contactPageForm');
  if (contactForm) {
    contactForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('contactName') ? document.getElementById('contactName').value.trim() : '';
      const phone = document.getElementById('contactPhone') ? document.getElementById('contactPhone').value.trim() : '';
      const email = document.getElementById('contactEmail') ? document.getElementById('contactEmail').value.trim() : '';
      const loanType = document.getElementById('contactLoanType') ? document.getElementById('contactLoanType').value : 'General Query';
      const cibil = document.getElementById('contactCibil') ? document.getElementById('contactCibil').value : '';
      const message = document.getElementById('contactMessage') ? document.getElementById('contactMessage').value.trim() : '';

      if (!phone || phone.replace(/\D/g, '').length < 10) {
        alert('Please enter a valid 10-digit mobile number.');
        return;
      }

      handleLeadSuccess({
        source: 'Contact Page Inquiry',
        name: name,
        phone: phone,
        email: email,
        loan_type: loanType,
        loanType: loanType,
        cibil_score: cibil,
        cibilScore: cibil,
        message: message
      });
    });
  }
}

async function handleLeadSuccess(data) {
  let savedResp = null;
  try {
    const res = await fetch('api/submit_lead.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(data)
    });
    savedResp = await res.json();
    console.log('Lead saved to DB:', savedResp);
  } catch (e) {
    console.log('Lead sync error:', e);
    alert('Unable to submit your enquiry right now. Please try again or call +91 8766354399.');
    return;
  }

  if (!savedResp || !savedResp.success) {
    alert((savedResp && savedResp.message) || 'Submission failed. Please check your details and try again.');
    return;
  }

  // Fire Meta Pixel Lead event ONLY after verified successful form entry
  if (typeof fbq === 'function') {
    try {
      const eventOpts = savedResp.lead_id ? { eventID: 'lead_' + savedResp.lead_id } : undefined;
      fbq('track', 'Lead', {
        content_name: data.loanType || data.loan_type || 'Loan Inquiry',
        content_category: data.source || 'Loan Advisory',
        value: Number(data.amount) || 0,
        currency: 'INR'
      }, eventOpts);
    } catch (e) {}
  }

  // Display confirmation alert or toast
  const message = `Thank you! Your loan inquiry has been submitted to Loan81 advisors.\n\nOur senior loan advisor will contact you at +91 ${data.phone} within 15-30 minutes.`;
  alert(message);

  // Close modal if open
  const modal = document.getElementById('leadModalOverlay');
  if (modal) modal.classList.remove('active');
  document.body.style.overflow = '';

  // Direct option to continue on WhatsApp
  const proceedToWhatsApp = confirm("Would you like to connect immediately with our senior advisor on WhatsApp for instant approval assistance?");
  if (proceedToWhatsApp) {
    const nameText = data.name ? `• Name: ${data.name}\n` : '';
    const cibilText = data.cibil_score ? `• CIBIL Score: ${data.cibil_score}\n` : '';
    const waText = encodeURIComponent(
      `Hello Loan81! I need assistance with a loan.\n\n` +
      nameText +
      `• Loan Type: ${data.loanType || 'General Loan'}\n` +
      `• Required Amount: ₹${data.amount ? formatIndianCurrency(data.amount) : 'Discuss on call'}\n` +
      cibilText +
      `• City: ${data.city || 'Delhi NCR'}\n` +
      `• My Contact: ${data.phone}\n\nPlease share the best bank offers and eligibility.`
    );
    window.open(`https://wa.me/918766354399?text=${waText}`, '_blank');
  }
}

