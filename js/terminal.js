/* ==========================================================================
   DEVELOPER CLI TERMINAL CONTROLLER (DYNAMIC & STANDARDIZED V3.0)
   ========================================================================== */

class DeveloperTerminal {
  constructor() {
    this.bodyEl = document.getElementById('terminal-body');
    this.inputEl = document.getElementById('terminal-input');
    this.history = [];
    this.historyIndex = -1;

    if (!this.bodyEl || !this.inputEl) return;

    this.init();
  }

  init() {
    this.inputEl.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') {
        const command = this.inputEl.value.trim();
        if (command) {
          this.executeCommand(command);
          this.history.push(command);
          this.historyIndex = this.history.length;
          this.inputEl.value = '';
        }
      } else if (e.key === 'ArrowUp') {
        if (this.historyIndex > 0) {
          this.historyIndex--;
          this.inputEl.value = this.history[this.historyIndex];
        }
      } else if (e.key === 'ArrowDown') {
        if (this.historyIndex < this.history.length - 1) {
          this.historyIndex++;
          this.inputEl.value = this.history[this.historyIndex];
        } else {
          this.historyIndex = this.history.length;
          this.inputEl.value = '';
        }
      }
    });

    const actionBtns = document.querySelectorAll('.term-action-btn, .term-quick-btn');
    actionBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        const cmd = btn.getAttribute('data-cmd');
        if (cmd) {
          this.executeCommand(cmd);
          this.inputEl.focus();
        }
      });
    });
  }

  escapeHtml(str) {
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;');
  }

  appendLine(userCmd, outputHtml) {
    const line = document.createElement('div');
    line.className = 'terminal-line';
    line.innerHTML = `
      <div><span class="prompt-user">sahashra@dev</span>:<span class="prompt-dir">~/portfolio$</span>&nbsp;<span class="cmd-text">${this.escapeHtml(userCmd)}</span></div>
      <div class="terminal-output">${outputHtml}</div>
    `;
    this.bodyEl.appendChild(line);
    this.bodyEl.scrollTop = this.bodyEl.scrollHeight;
  }

  getProjectsList() {
    if (window.portfolioData && Array.isArray(window.portfolioData.projects)) {
      return window.portfolioData.projects;
    }
    return [];
  }

  executeCommand(cmd) {
    const cleanCmd = cmd.toLowerCase().trim();
    const projects = this.getProjectsList();
    const projCount = projects.length || 12;

    if (window.audioController) {
      window.audioController.playKeystrokeSound();
    }

    switch (cleanCmd) {
      case 'help':
        this.appendLine(cmd, `
          <strong>Available CLI Commands:</strong><br/>
          • <span class="terminal-accent">about</span> &nbsp;&nbsp;&nbsp;- Developer background, role &amp; qualifications<br/>
          • <span class="terminal-accent">skills</span> &nbsp;&nbsp;- Full technical stack (Backend, Frontend, Mobile)<br/>
          • <span class="terminal-accent">projects</span> - List all ${projCount} deployed systems &amp; apps<br/>
          • <span class="terminal-accent">contact</span> &nbsp;- Email, WhatsApp &amp; Social profiles<br/>
          • <span class="terminal-accent">theme cyber|emerald|amber</span> - Switch accent theme<br/>
          • <span class="terminal-accent">clear</span> &nbsp;&nbsp;&nbsp;- Clear terminal history
        `);
        break;

      case 'about':
        this.appendLine(cmd, `
          <strong>Sahashra Janith Damsara</strong> | Full-Stack Software Engineer<br/>
          🏢 Current Role: Software Developer at Mr.Link Technology (2025 – Present)<br/>
          🎓 Qualifications: NVQ Level 4 in Software Development &amp; Diploma in ICT (NVTI)<br/>
          🚀 Portfolio: ${projCount} Deployed Systems (WMS, POS, LMS, E-Commerce &amp; Mobile Apps)<br/>
          📍 Location: Galle, Sri Lanka
        `);
        break;

      case 'skills':
        this.appendLine(cmd, `
          <strong>Technical Stack:</strong><br/>
          [Backend] &nbsp;: PHP 8, MySQL, REST APIs, PayHere SDK, WMS/POS Engines<br/>
          [Frontend] : JavaScript (ES6+), HTML5, CSS3, Modern Glassmorphic UI, Three.js<br/>
          [Mobile] &nbsp;&nbsp;: Flutter &amp; Dart, Native Android (Java &amp; XML), Biometric Auth<br/>
          [Tools] &nbsp;&nbsp;&nbsp;: Git, GitHub, Android Studio, VS Code, XAMPP
        `);
        break;

      case 'projects': {
        const rows = projects.length
          ? projects.map((p, idx) => {
              const num = String(idx + 1).padStart(2, '0');
              const title = this.escapeHtml(p.title);
              const link = p.demoUrl && /^https?:\/\//i.test(p.demoUrl)
                ? ` — <a href="${this.escapeHtml(p.demoUrl)}" target="_blank" rel="noopener noreferrer" style="color:var(--accent-cyan);">${this.escapeHtml(p.demoUrl.replace(/^https?:\/\//, '').replace(/\/$/, ''))}</a>`
                : ' — <span style="color:#64748b;">Private / Client Deployment</span>';
              return `${num}. ${title}${link}`;
            }).join('<br/>')
          : 'No projects loaded.';
        this.appendLine(cmd, `<strong>Deployed Systems &amp; Apps (${projCount}):</strong><br/>${rows}`);
        break;
      }

      case 'contact':
        this.appendLine(cmd, `
          <strong>Direct Contact Information:</strong><br/>
          📧 Email &nbsp;&nbsp;&nbsp;&nbsp;: <a href="mailto:sahashrajanith@gmail.com" style="color:var(--accent-cyan);">sahashrajanith@gmail.com</a><br/>
          📱 Phone/WA : <a href="https://wa.me/94773093941" target="_blank" rel="noopener noreferrer" style="color:var(--accent-cyan);">+94 77 309 3941</a><br/>
          🐙 GitHub &nbsp;&nbsp;: <a href="https://github.com/sahashrajanith" target="_blank" rel="noopener noreferrer" style="color:var(--accent-cyan);">github.com/sahashrajanith</a><br/>
          💼 LinkedIn : <a href="https://www.linkedin.com/in/sahashra-janith-6422353a1" target="_blank" rel="noopener noreferrer" style="color:var(--accent-cyan);">linkedin.com/in/sahashra-janith-6422353a1</a>
        `);
        break;

      case 'theme cyber':
      case 'theme emerald':
      case 'theme amber': {
        const themeName = cleanCmd.split(' ')[1];
        const themeClass = `theme-${themeName}`;
        document.body.classList.remove('theme-cyber', 'theme-emerald', 'theme-amber');
        document.body.classList.add(themeClass);
        try { localStorage.setItem('sj_theme', themeClass); } catch (e) {}
        this.appendLine(cmd, `<span class="terminal-success">Switched to ${themeName.toUpperCase()} theme!</span>`);
        break;
      }

      case 'clear':
        this.bodyEl.innerHTML = `
          <div class="terminal-line"><span class="terminal-success">Terminal cleared. Type 'help' for options.</span></div>
        `;
        break;

      default:
        this.appendLine(cmd, `
          <span style="color:#ff5f56;">Command not recognized: '${this.escapeHtml(cmd)}'. Type <span class="terminal-accent">'help'</span> for command list.</span>
        `);
        break;
    }
  }
}

document.addEventListener('DOMContentLoaded', () => {
  window.devTerminal = new DeveloperTerminal();
});
