/* ==========================================================================
   PROJECT VAULT & 3D PERSPECTIVE CARD CONTROLLER (SAHASHRA JANITH V4.0)
   ========================================================================== */

const projectsData = [
  {
    id: 'zenith-academy',
    title: 'Zenith Academy — LMS & Exam Portal',
    category: 'fullstack',
    desc: 'Online academy platform with timed examinations, automated grading, student dashboards, and digital course resources.',
    image: 'assets/images/Screenshot_2026-08-27_111452.webp',
    tags: ['PHP', 'MySQL', 'JavaScript', 'LMS', 'Exam Engine'],
    demoUrl: 'https://exampro.site/',
    githubUrl: 'https://github.com/sahashrajanith',
    longDesc: 'Zenith Academy is a full-featured Learning Management & Online Examination System engineered to streamline tuition institute operations.',
    features: [
      'Timed online examination & automated grading engine',
      'Student portal for lecture notes, recordings & schedules',
      'Instructor analytics dashboard for attendance and scores',
      'Role-based access control on a secure PHP/MySQL backend'
    ]
  }
];

class ProjectVault {
  constructor() {
    this.container = document.getElementById('projects-grid');
    this.modalOverlay = document.getElementById('project-modal');
    this.modalCard = document.getElementById('modal-content-area');
    this.modalCloseBtn = document.getElementById('modal-close');

    this.init();
  }

  init() {
    if (!this.container) return;
    this.data = (window.portfolioData && Array.isArray(window.portfolioData.projects) && window.portfolioData.projects.length)
      ? window.portfolioData.projects
      : projectsData;

    if (!window.portfolioData || !window.portfolioData.projects) {
      fetch('api/get_data.php')
        .then(res => res.json())
        .then(liveData => {
          if (liveData && Array.isArray(liveData.projects) && liveData.projects.length > 0) {
            this.data = liveData.projects;
            this.renderProjects(this.data);
            this.updateFilterCounts();
          }
        })
        .catch(() => {});
    }

    this.renderProjects(this.data);
    this.initFilters();
    this.updateFilterCounts();
    this.initModalEvents();
  }

  escapeHtml(str) {
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  getHostnameLabel(p) {
    if (p.demoUrl && /^https?:\/\//i.test(p.demoUrl) && !p.demoUrl.includes('github.com')) {
      try {
        return new URL(p.demoUrl).hostname.replace(/^www\./, '');
      } catch (e) {}
    }
    const fallbackLabels = {
      enterprise: 'enterprise-system.app',
      fullstack: 'lms-portal.app',
      ecom: 'storefront.app',
      mobile: 'mobile-app.apk',
      frontend: 'web-platform.app'
    };
    return fallbackLabels[p.category] || 'production-app';
  }

  isRealLiveDemo(url) {
    return Boolean(url && /^https?:\/\//i.test(url) && !url.includes('github.com'));
  }

  initFilters() {
    const buttons = document.querySelectorAll('.project-filter-btn');
    buttons.forEach(btn => {
      btn.addEventListener('click', (e) => {
        buttons.forEach(b => b.classList.remove('active'));
        const targetBtn = e.currentTarget;
        targetBtn.classList.add('active');
        const cat = targetBtn.getAttribute('data-filter');
        const filtered = cat === 'all'
          ? this.data
          : this.data.filter(p => p.category === cat);
        this.renderProjects(filtered);
        if (window.audioController) window.audioController.playClickSound();
      });
    });
  }

  updateFilterCounts() {
    if (!this.data) return;
    const counts = { all: this.data.length, enterprise: 0, fullstack: 0, ecom: 0, mobile: 0, frontend: 0 };
    this.data.forEach(p => {
      counts[p.category] = (counts[p.category] || 0) + 1;
    });
    document.querySelectorAll('.filter-count').forEach(badge => {
      const cat = badge.getAttribute('data-count');
      if (counts[cat] !== undefined) {
        badge.textContent = counts[cat];
      }
    });
  }

  renderProjects(items) {
    const categoryLabels = {
      enterprise: '<i class="fa-solid fa-warehouse"></i> WMS &amp; POS',
      fullstack: '<i class="fa-solid fa-graduation-cap"></i> LMS &amp; Education',
      ecom: '<i class="fa-solid fa-cart-shopping"></i> E-Commerce',
      frontend: '<i class="fa-solid fa-globe"></i> Web Platform',
      mobile: '<i class="fa-brands fa-android"></i> Mobile App'
    };

    this.container.innerHTML = items.map(p => {
      const img = p.image || 'assets/images/project_creative_web.webp';
      const badgeHtml = categoryLabels[p.category] || '<i class="fa-solid fa-code"></i> Live Project';
      const tags = Array.isArray(p.tags) ? p.tags : (typeof p.tags === 'string' ? p.tags.split(',') : ['Fullstack']);
      const titleSafe = this.escapeHtml(p.title);
      const descSafe = this.escapeHtml(p.desc || '');
      const hostLabel = this.escapeHtml(this.getHostnameLabel(p));
      const hasLive = this.isRealLiveDemo(p.demoUrl);
      const hasGithub = Boolean(p.githubUrl && /^https?:\/\//i.test(p.githubUrl));

      return `
        <article class="project-card tilt-card" data-id="${this.escapeHtml(p.id)}">
          <div class="project-browser-bar">
            <div class="browser-dots">
              <span class="browser-dot dot-red"></span>
              <span class="browser-dot dot-yellow"></span>
              <span class="browser-dot dot-green"></span>
            </div>
            <span class="browser-url-pill">${hostLabel}</span>
          </div>
          <div class="project-img-wrapper">
            <img src="${this.escapeHtml(img)}" alt="${titleSafe}" class="project-img" loading="lazy" width="600" height="338" onerror="this.onerror=null;this.src='assets/images/project_creative_web.webp';" />
            <div class="project-overlay"></div>
          </div>
          <div class="project-body">
            <div class="project-meta-row">
              <span class="project-card-badge">${badgeHtml}</span>
              ${hasLive ? '<span class="project-live-pill">Live</span>' : ''}
            </div>
            <h3 class="project-title">${titleSafe}</h3>
            <p class="project-desc">${descSafe}</p>
            <div class="project-tags">
              ${tags.slice(0, 5).map(t => `<span class="tag">${this.escapeHtml(t.trim())}</span>`).join('')}
            </div>
            <div class="project-footer">
              <button class="link-btn open-details-btn" data-id="${this.escapeHtml(p.id)}">
                <span>View Deep Dive</span>
                <i class="fa-solid fa-arrow-right" style="font-size:0.78rem;"></i>
              </button>
              <div class="project-footer-actions">
                ${hasLive ? `<a href="${this.escapeHtml(p.demoUrl)}" target="_blank" rel="noopener noreferrer" class="project-ext-link" title="Open Live Site" aria-label="Open ${titleSafe} Live Site"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>` : ''}
                ${hasGithub ? `<a href="${this.escapeHtml(p.githubUrl)}" target="_blank" rel="noopener noreferrer" class="project-ext-link" title="View on GitHub" aria-label="View ${titleSafe} on GitHub"><i class="fa-brands fa-github"></i></a>` : ''}
              </div>
            </div>
          </div>
        </article>
      `;
    }).join('');

    this.applyTiltEffect();
    this.bindDetailButtons();
  }

  applyTiltEffect() {
    if (window.matchMedia('(pointer: coarse)').matches) return;
    const cards = this.container.querySelectorAll('.tilt-card');
    cards.forEach(card => {
      card.addEventListener('mousemove', (e) => {
        const rect = card.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;

        const centerX = rect.width / 2;
        const centerY = rect.height / 2;

        const rotateX = ((y - centerY) / centerY) * -6;
        const rotateY = ((x - centerX) / centerX) * 6;

        card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.015, 1.015, 1.015)`;
        card.style.setProperty('--mouse-x', `${(x / rect.width) * 100}%`);
        card.style.setProperty('--mouse-y', `${(y / rect.height) * 100}%`);
      });

      card.addEventListener('mouseleave', () => {
        card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)';
      });

      card.addEventListener('mouseenter', () => {
        if (window.audioController) window.audioController.playHoverSound();
      });
    });
  }

  bindDetailButtons() {
    this.container.querySelectorAll('.open-details-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const id = btn.getAttribute('data-id');
        const project = (this.data && this.data.find(p => p.id === id)) || projectsData.find(p => p.id === id);
        if (project) this.openModal(project);
      });
    });
  }

  openModal(p) {
    if (!this.modalOverlay || !this.modalCard) return;

    const img = p.image || 'assets/images/project_creative_web.webp';
    const titleSafe = this.escapeHtml(p.title);
    const longDesc = this.escapeHtml(p.longDesc || p.desc || 'Production software application engineered by Sahashra Janith.');
    const features = Array.isArray(p.features) && p.features.length ? p.features : [
      'Custom full-stack architecture tailored to client workflow',
      'Normalized MySQL database with fast search & reporting',
      'Responsive dark/modern interface across desktop & mobile'
    ];
    const tags = Array.isArray(p.tags) ? p.tags : (typeof p.tags === 'string' ? p.tags.split(',') : ['Fullstack']);
    const hasLive = this.isRealLiveDemo(p.demoUrl);
    const hasGithub = Boolean(p.githubUrl && /^https?:\/\//i.test(p.githubUrl));

    this.modalCard.innerHTML = `
      <div style="position:relative; width:100%; height:290px; overflow:hidden; border-radius:20px 20px 0 0; background:#090d14;">
        <img src="${this.escapeHtml(img)}" alt="${titleSafe}" style="width:100%; height:100%; object-fit:cover;" onerror="this.onerror=null;this.src='assets/images/project_creative_web.webp';" />
        <div style="position:absolute; inset:0; background:linear-gradient(to top, #0d1117 0%, rgba(13,17,23,0.25) 55%, transparent 100%);"></div>
      </div>
      <div style="padding: 28px 32px 32px 32px;">
        <span style="font-family:var(--font-mono); color:var(--accent-cyan); font-size:0.8rem; letter-spacing:0.08em;">PROJECT CASE STUDY</span>
        <h2 style="font-family:var(--font-display); font-size:1.7rem; margin:8px 0 14px 0; color:#fff;">${titleSafe}</h2>
        <p style="color:var(--text-secondary); font-size:1rem; line-height:1.7; margin-bottom:22px;">${longDesc}</p>

        <h4 style="font-family:var(--font-display); font-size:1.05rem; margin-bottom:12px; color:#fff;">Key Features &amp; Architecture</h4>
        <ul style="list-style:none; display:flex; flex-direction:column; gap:10px; margin-bottom:24px;">
          ${features.map(f => `
            <li style="display:flex; align-items:flex-start; gap:10px; color:var(--text-secondary); font-size:0.94rem;">
              <i class="fa-solid fa-circle-check" style="color:var(--accent-cyan); margin-top:4px; font-size:0.85rem;"></i>
              <span>${this.escapeHtml(f)}</span>
            </li>
          `).join('')}
        </ul>

        <div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:26px;">
          ${tags.map(t => `<span class="tag" style="padding:5px 13px; font-size:0.8rem;">${this.escapeHtml(t.trim())}</span>`).join('')}
        </div>

        <div class="modal-actions-row">
          ${hasLive ? `
            <a href="${this.escapeHtml(p.demoUrl)}" target="_blank" rel="noopener noreferrer" class="btn-primary" style="padding:11px 22px; font-size:0.9rem;">
              <span>Open Live Site</span>
              <i class="fa-solid fa-arrow-up-right-from-square"></i>
            </a>
          ` : ''}
          ${hasGithub ? `
            <a href="${this.escapeHtml(p.githubUrl)}" target="_blank" rel="noopener noreferrer" class="modal-btn-outline">
              <i class="fa-brands fa-github"></i>
              <span>View GitHub</span>
            </a>
          ` : ''}
          <a href="#contact" class="${hasLive ? 'modal-btn-outline' : 'btn-primary'}" onclick="window.projectVault.closeModal()" style="padding:11px 22px; font-size:0.9rem;">
            <span>Discuss Similar System</span>
            <i class="fa-solid fa-paper-plane"></i>
          </a>
        </div>
      </div>
    `;

    this.modalOverlay.classList.add('active');
    document.body.style.overflow = 'hidden';
    if (window.audioController) window.audioController.playClickSound();
  }

  initModalEvents() {
    if (this.modalCloseBtn) {
      this.modalCloseBtn.addEventListener('click', () => {
        this.closeModal();
      });
    }

    if (this.modalOverlay) {
      this.modalOverlay.addEventListener('click', (e) => {
        if (e.target === this.modalOverlay) {
          this.closeModal();
        }
      });
    }

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && this.modalOverlay && this.modalOverlay.classList.contains('active')) {
        this.closeModal();
      }
    });
  }

  closeModal() {
    if (this.modalOverlay) {
      this.modalOverlay.classList.remove('active');
      document.body.style.overflow = '';
      if (window.audioController) window.audioController.playClickSound();
    }
  }
}

document.addEventListener('DOMContentLoaded', () => {
  window.projectVault = new ProjectVault();
});
