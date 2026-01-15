document.addEventListener('DOMContentLoaded', function () {
    const hash = window.location.hash;

    const adminContent = document.querySelector('.admin-content');
    const activeMode = adminContent.dataset.activeMode;
    const activeTab = adminContent.dataset.activeTab;

    if (activeMode === 'upgradeMode') {
        document.getElementById('upgradeMode').style.display = "block";
    }
    if (activeMode === 'destroyMode') {
        document.getElementById('destroyMode').style.display = "block";
    }

    const upgradeMode = document.getElementById('upgradeMode');
    const destroyMode = document.getElementById('destroyMode');

    const ReportUserMode = document.getElementById('ReportUserMode');
    const PendingReportUserMode = document.getElementById('PendingReportUserMode');
    const ResolvedReportUserMode = document.getElementById('ResolvedReportUserMode');

    const ReportCampaignMode = document.getElementById('ReportCampaignMode');
    const PendingReportCampaignMode = document.getElementById('PendingReportCampaignMode');
    const ResolvedReportCampaignMode = document.getElementById('ResolvedReportCampaignMode');

    const ReportCommentMode = document.getElementById('ReportCommentMode');
    const PendingReportCommentMode = document.getElementById('PendingReportCommentMode');
    const ResolvedReportCommentMode = document.getElementById('ResolvedReportCommentMode');

    const BlockMode = document.getElementById('BlockMode');

    //Butões
    const upgradeModeBtn = document.getElementById('upgradeModeBtn');
    const destroyModeBtn = document.getElementById('destroyModeBtn');

    const ReportUserModeBtn = document.getElementById('ReportUserModeBtn');
    const ResolvedReportUserModeBtn = document.getElementById('ResolvedReportUserModeBtn');
    const PendingReportUserModeBtn = document.getElementById('PendingReportUserModeBtn');

    const ReportCampaignModeBtn = document.getElementById('ReportCampaignModeBtn');
    const PendingReportCampaignModeBtn = document.getElementById('PendingReportCampaignModeBtn');
    const ResolvedReportCampaignModeBtn = document.getElementById('ResolvedReportCampaignModeBtn');


    const ReportCommentModeBtn = document.getElementById('ReportCommentModeBtn');
    const PendingReportCommentModeBtn = document.getElementById('PendingReportCommentModeBtn');
    const ResolvedReportCommentModeBtn = document.getElementById('ResolvedReportCommentModeBtn');

    const BlockModeBtn = document.getElementById('BlockModeBtn');

    function resetButtons(exceptButton) {
        [upgradeModeBtn, destroyModeBtn, ReportUserModeBtn, ReportCampaignModeBtn, ReportCommentModeBtn, BlockModeBtn].forEach(btn => {
            if (exceptButton == btn) return;
            btn.style.background = '';
            btn.style.color = '';
        });
        exceptButton.style.background = '#1852f3';
        exceptButton.style.setProperty('color', '#fff', 'important');
    }

    function resetModes(exceptMode) {
        [upgradeMode, destroyMode, ReportUserMode, ReportCampaignMode, ReportCommentMode, BlockMode].forEach(mode => {
            if (exceptMode == mode) return;
            mode.style.display = 'none';
        });
        exceptMode.style.display = 'block';
    }

    resetButtons(upgradeModeBtn);

    if (activeMode === 'ReportUserMode') {
        resetModes(ReportUserMode);
        resetButtons(ReportUserModeBtn);
        PendingReportUserMode.style.display = 'none';
        ResolvedReportUserMode.style.display = 'block';

        ResolvedReportUserModeBtn.style.background = '#1852f3';
        ResolvedReportUserModeBtn.style.setProperty('color', '#fff', 'important');

        PendingReportUserModeBtn.style.background = '';
        PendingReportUserModeBtn.style.setProperty('color', '', 'important');
    } else if (activeMode === 'ReportCampaignMode') {
        resetModes(ReportCampaignMode);
        resetButtons(ReportCampaignModeBtn);
        PendingReportCampaignMode.style.display = 'none';
        ResolvedReportCampaignMode.style.display = 'block';

        ResolvedReportCampaignModeBtn.style.background = '#1852f3';
        ResolvedReportCampaignModeBtn.style.setProperty('color', '#fff', 'important');

        PendingReportCampaignModeBtn.style.background = '';
        PendingReportCampaignModeBtn.style.setProperty('color', '', 'important');
    } else if (activeMode === 'ReportCommentMode') {
        resetModes(ReportCommentMode);
        resetButtons(ReportCommentModeBtn);
        PendingReportCommentMode.style.display = 'none';
        ResolvedReportCommentMode.style.display = 'block';

        ResolvedReportCommentModeBtn.style.background = '#1852f3';
        ResolvedReportCommentModeBtn.style.setProperty('color', '#fff', 'important');

        PendingReportCommentModeBtn.style.background = '';
        PendingReportCommentModeBtn.style.setProperty('color', '', 'important');
    } else if (activeMode === 'BlockMode') {
        resetModes(BlockMode);
        resetButtons(BlockModeBtn);

        if (activeTab) {
            const tabTrigger = document.querySelector(`a[href="#${activeTab}"]`);
            if (tabTrigger) {
                new bootstrap.Tab(tabTrigger).show();
            }
        }
    } else if (hash === '#userBlock' || hash === '#campaignBlock' || hash === '#commentBlock') {
        resetModes(BlockMode);
        resetButtons(BlockModeBtn);
        const tabTrigger = document.querySelector(`a[href="${hash}"]`);
        if (tabTrigger) {
            new bootstrap.Tab(tabTrigger).show();
        }
    }

    upgradeModeBtn.addEventListener('click', function () {
        resetModes(upgradeMode);
        resetButtons(upgradeModeBtn);
    });

    destroyModeBtn.addEventListener('click', function () {
        resetModes(destroyMode);
        resetButtons(destroyModeBtn);
    });

    ReportUserModeBtn.addEventListener('click', function () {
        resetModes(ReportUserMode);
        resetButtons(ReportUserModeBtn);
    });

    ReportCampaignModeBtn.addEventListener('click', function () {
        resetModes(ReportCampaignMode);
        resetButtons(ReportCampaignModeBtn);
    });

    ReportCommentModeBtn.addEventListener('click', function () {
        resetModes(ReportCommentMode);
        resetButtons(ReportCommentModeBtn);
    });

    BlockModeBtn.addEventListener('click', function () {
        resetModes(BlockMode);
        resetButtons(BlockModeBtn);

        const defaultTab = document.querySelector('a[href="#userBlock"]');
        if (defaultTab) {
            new bootstrap.Tab(defaultTab).show();
        }
    });

    ResolvedReportUserModeBtn.addEventListener('click', function () {
        PendingReportUserMode.style.display = 'none';
        ResolvedReportUserMode.style.display = 'block';

        ResolvedReportUserModeBtn.style.background = '#1852f3';
        ResolvedReportUserModeBtn.style.setProperty('color', '#fff', 'important');

        PendingReportUserModeBtn.style.background = '';
        PendingReportUserModeBtn.style.setProperty('color', '', 'important');
    });

    PendingReportUserModeBtn.addEventListener('click', function () {
        PendingReportUserMode.style.display = 'block';
        ResolvedReportUserMode.style.display = 'none';

        PendingReportUserModeBtn.style.background = '#1852f3';
        PendingReportUserModeBtn.style.setProperty('color', '#fff', 'important');

        ResolvedReportUserModeBtn.style.background = '';
        ResolvedReportUserModeBtn.style.setProperty('color', '', 'important');
    });


    PendingReportCampaignModeBtn.addEventListener('click', function () {
        PendingReportCampaignMode.style.display = 'block';
        ResolvedReportCampaignMode.style.display = 'none';

        PendingReportCampaignModeBtn.style.background = '#1852f3';
        PendingReportCampaignModeBtn.style.setProperty('color', '#fff', 'important');

        ResolvedReportCampaignModeBtn.style.background = '';
        ResolvedReportCampaignModeBtn.style.setProperty('color', '', 'important');
    });

    ResolvedReportCampaignModeBtn.addEventListener('click', function () {
        PendingReportCampaignMode.style.display = 'none';
        ResolvedReportCampaignMode.style.display = 'block';

        ResolvedReportCampaignModeBtn.style.background = '#1852f3';
        ResolvedReportCampaignModeBtn.style.setProperty('color', '#fff', 'important');

        PendingReportCampaignModeBtn.style.background = '';
        PendingReportCampaignModeBtn.style.setProperty('color', '', 'important');
    })

    PendingReportCommentModeBtn.addEventListener('click', function () {
        PendingReportCommentMode.style.display = 'block';
        ResolvedReportCommentMode.style.display = 'none';

        PendingReportCommentModeBtn.style.background = '#1852f3';
        PendingReportCommentModeBtn.style.setProperty('color', '#fff', 'important');

        ResolvedReportCommentModeBtn.style.background = '';
        ResolvedReportCommentModeBtn.style.setProperty('color', '', 'important');

    });

    ResolvedReportCommentModeBtn.addEventListener('click', function () {
        PendingReportCommentMode.style.display = 'none';
        ResolvedReportCommentMode.style.display = 'block';

        ResolvedReportCommentModeBtn.style.background = '#1852f3';
        ResolvedReportCommentModeBtn.style.setProperty('color', '#fff', 'important');

        PendingReportCommentModeBtn.style.background = '';
        PendingReportCommentModeBtn.style.setProperty('color', '', 'important');
    })

    const flashMessages = document.querySelectorAll('.flash-message');

    flashMessages.forEach(msg => {
        let timeout = setTimeout(fadeOut, 3000);

        msg.addEventListener('mouseenter', () => clearTimeout(timeout));
        msg.addEventListener('mouseleave', () => timeout = setTimeout(fadeOut, 1000));

        function fadeOut() {
            msg.style.transition = 'opacity 0.5s ease';
            msg.style.opacity = '0';
            setTimeout(() => msg.remove(), 500);
        }
    });

    document.querySelectorAll('.report-pending-details').forEach(card => {
        const view = card.querySelector('.report-view');
        const form = card.querySelector('.report-reject-form');

        const rejectBtn = card.querySelector('.reject-btn');
        const backBtn = card.querySelector('.back-btn');

        if (rejectBtn) {
            rejectBtn.addEventListener('click', () => {
                view.style.display = 'none';
                form.style.display = 'block';
            });
        }

        if (backBtn) {
            backBtn.addEventListener('click', () => {
                form.style.display = 'none';
                view.style.display = 'block';
            });
        }
    });

    document.getElementById("adminHamburger").addEventListener("click", function () {
        document.querySelector(".admin-menu").classList.toggle("active");
    });
});