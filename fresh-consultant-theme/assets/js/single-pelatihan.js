document.addEventListener('DOMContentLoaded', function () {
    const tabButtons = document.querySelectorAll('.detail-tab-btn');
    const tabPanels = document.querySelectorAll('.detail-tab-panel');

    tabButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = btn.getAttribute('data-tab');

            tabButtons.forEach(function (b) {
                b.classList.remove('is-active');
                b.setAttribute('aria-selected', 'false');
            });

            tabPanels.forEach(function (panel) {
                panel.classList.remove('is-active');
            });

            btn.classList.add('is-active');
            btn.setAttribute('aria-selected', 'true');

            const activePanel = document.getElementById(targetId);
            if (activePanel) {
                activePanel.classList.add('is-active');
            }
        });
    });

    const accordionTriggers = document.querySelectorAll('.modul-accordion-header');
    accordionTriggers.forEach(function (trigger) {
        trigger.addEventListener('click', function () {
            const card = trigger.closest('.modul-accordion-card');
            if (!card) return;

            const isOpen = card.classList.toggle('is-open');
            trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    });
});

const modal = document.getElementById('pendaftaranWizardModal');
const closeBtn = document.getElementById('closeWizardModal');
const openTriggers = document.querySelectorAll('.btn-daftar-primary, [data-open-wizard]');
const stepPanels = document.querySelectorAll('.wizard-step-panel');
const stepCounter = document.getElementById('wizardStepCounter');
const stepLabel = document.getElementById('wizardStepLabel');
const progressBars = document.querySelectorAll('.wizard-bar');

const stepLabels = {
    1: 'Kebutuhan Pelatihan',
    2: 'Data Kontak PIC',
    3: 'Konfirmasi & Catatan',
};

function setWizardStep(stepNum) {
    const target = Number(stepNum) || 1;
    stepPanels.forEach(function (panel) {
        panel.classList.toggle('is-active', Number(panel.getAttribute('data-step')) === target);
    });

    if (stepCounter) {
        stepCounter.textContent = 'Langkah ' + target + ' dari 3';
    }
    if (stepLabel && stepLabels[target]) {
        stepLabel.textContent = stepLabels[target];
    }

    progressBars.forEach(function (bar) {
        const barNum = Number(bar.getAttribute('data-bar'));
        bar.classList.toggle('is-done', barNum <= target);
    });
}

function openModal() {
    if (!modal) return;
    setWizardStep(1);
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    if (!modal) return;
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
}

openTriggers.forEach(function (trigger) {
    trigger.addEventListener('click', function (e) {
        if (!modal) return;
        e.preventDefault();
        openModal();
    });
});

if (closeBtn) {
    closeBtn.addEventListener('click', closeModal);
}

if (modal) {
    modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            closeModal();
        }
    });
}

document.querySelectorAll('.btn-wizard-next').forEach(function (btn) {
    btn.addEventListener('click', function () {
        const currentPanel = btn.closest('.wizard-step-panel');
        if (currentPanel) {
            const requiredInputs = currentPanel.querySelectorAll('[required]');
            for (let i = 0; i < requiredInputs.length; i++) {
                if (!requiredInputs[i].checkValidity()) {
                    requiredInputs[i].reportValidity();
                    return;
                }
            }
        }
        setWizardStep(btn.getAttribute('data-next'));
    });
});

document.querySelectorAll('.btn-wizard-prev').forEach(function (btn) {
    btn.addEventListener('click', function () {
        setWizardStep(btn.getAttribute('data-prev'));
    });
});