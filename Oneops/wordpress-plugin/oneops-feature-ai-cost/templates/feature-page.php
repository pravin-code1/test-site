<?php
/**
 * OneOps Feature: AI Cost Management Template
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<div class="oneops-wrap">

<!-- ═══════════ HERO ═══════════ -->
<section class="hero">
  <div class="hero-bg-ring" style="width:900px;height:900px;right:-400px;top:50%;transform:translateY(-50%);"></div>
  <div class="hero-bg-ring" style="width:600px;height:600px;right:-200px;top:50%;transform:translateY(-50%);"></div>
  <div class="hero-inner">
    <div>
      <div class="hero-label animate-fadeup">
        <span class="hero-label-line"></span>
        AI Cost Management
      </div>
      <h1 class="hero-h1 animate-fadeup delay-1">
        Total control over<br>
        <strong>total AI spend.</strong>
      </h1>
      <p class="hero-sub animate-fadeup delay-2">
        OneOps simplifies AI Cost Management with one dashboard to track spend across providers, catch budget overruns, and uncover hidden waste across your AI stack.
      </p>
      <div class="hero-actions animate-fadeup delay-3">
        <button type="button" class="btn-hero-primary oneops-popup-btn">
          Book a Demo
          <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><line x1="3" y1="8" x2="13" y2="8" stroke="white" stroke-width="1.8" stroke-linecap="round"/><polyline points="9,4 13,8 9,12" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <a href="#problem-section" class="btn-hero-ghost">See How it Works</a>
      </div>
    </div>

    <!-- Cost Widget Mockup -->
    <div class="hero-dashboard animate-fadeup delay-3">
      <div class="cost-widget" style="background: rgba(30, 24, 32, 0.6); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.08); border-radius: 20px; padding: 32px; box-shadow: 0 40px 80px rgba(0,0,0,0.5);">
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px;">
          <div style="font-family: 'Montserrat', sans-serif; font-size: 11px; font-weight: 700; letter-spacing: 0.1em; color: rgba(240,232,229,0.5);">AI SPEND ANALYTICS</div>
          <div style="font-size: 11px; color: rgba(240,232,229,0.3); background: rgba(255,255,255,0.05); padding: 4px 12px; border-radius: 12px;">This Month</div>
        </div>

        <div style="margin-bottom: 32px;">
          <div style="font-size: 12px; color: rgba(240,232,229,0.5); margin-bottom: 8px;">Total AI Spend</div>
          <div style="font-family: 'Montserrat', sans-serif; font-size: 56px; font-weight: 200; color: #F0E8E5; line-height: 1; letter-spacing: -1.5px; margin-bottom: 12px;">
            $14,850<span style="font-size: 24px; color: rgba(240,232,229,0.3);">.00</span>
          </div>
          <div style="display: inline-flex; align-items: center; gap: 6px; background: rgba(194,59,46,0.15); color: #D4857A; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 600;">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline><polyline points="17 6 23 6 23 12"></polyline></svg>
            +24% vs last month
          </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 16px; margin-bottom: 32px;">
          <div style="display: flex; flex-direction: column; gap: 6px;">
            <div style="display: flex; justify-content: space-between; font-size: 12px; color: rgba(240,232,229,0.7);">
              <span>OpenAI</span>
              <span style="font-family: 'Montserrat', sans-serif; font-weight: 600;">$8,500</span>
            </div>
            <div style="height: 6px; background: rgba(255,255,255,0.05); border-radius: 3px; overflow: hidden;">
              <div style="height: 100%; width: 57%; background: #C23B2E; border-radius: 3px;"></div>
            </div>
          </div>
          
          <div style="display: flex; flex-direction: column; gap: 6px;">
            <div style="display: flex; justify-content: space-between; font-size: 12px; color: rgba(240,232,229,0.7);">
              <span>Anthropic</span>
              <span style="font-family: 'Montserrat', sans-serif; font-weight: 600;">$4,100</span>
            </div>
            <div style="height: 6px; background: rgba(255,255,255,0.05); border-radius: 3px; overflow: hidden;">
              <div style="height: 100%; width: 28%; background: #D4857A; border-radius: 3px;"></div>
            </div>
          </div>

          <div style="display: flex; flex-direction: column; gap: 6px;">
            <div style="display: flex; justify-content: space-between; font-size: 12px; color: rgba(240,232,229,0.7);">
              <span>Google Vertex</span>
              <span style="font-family: 'Montserrat', sans-serif; font-weight: 600;">$2,250</span>
            </div>
            <div style="height: 6px; background: rgba(255,255,255,0.05); border-radius: 3px; overflow: hidden;">
              <div style="height: 100%; width: 15%; background: #7A5C6E; border-radius: 3px;"></div>
            </div>
          </div>
        </div>

        <div style="background: rgba(194,59,46,0.1); border: 1px solid rgba(194,59,46,0.2); padding: 16px; border-radius: 12px; display: flex; align-items: flex-start; gap: 12px;">
          <svg style="flex-shrink: 0; margin-top: 2px;" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#C23B2E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
          <div style="font-size: 12px; color: rgba(240,232,229,0.8); line-height: 1.5;">
            <strong style="color: #F0E8E5;">Q3 Budget Warning:</strong> 95% consumed. Overrun imminent across 2 teams.
          </div>
        </div>

      </div>
    </div>
  </div>
</section>

<!-- ═══════════ THE PROBLEM ═══════════ -->
<section id="problem-section" class="section section-alt">
  <div class="container">
    <div class="section-center animate-fadeup reveal">
      <div class="section-eyebrow">The Problem</div>
      <h2 class="section-h2">Nobody's watching the AI bill until it's <b>too big to ignore.</b></h2>
      <p class="section-sub center">Different teams use different AI tools and AI providers, and each one has its own bill. No one adds it all up — until the finance team gets a surprise invoice and has to figure out where it came from.</p>
    </div>
    
    <div class="problem-grid">
      <!-- Problem 1 -->
      <div class="problem-card animate-fadeup reveal">
        <div class="problem-icon">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#C23B2E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
        </div>
        <h3 class="problem-title">No one owns the total</h3>
        <p class="problem-body">Every team pays for its own AI tools separately. There's no single number anyone can point to.</p>
      </div>
      <!-- Problem 2 -->
      <div class="problem-card animate-fadeup reveal delay-1">
        <div class="problem-icon">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#C23B2E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
        </div>
        <h3 class="problem-title">Problems show up too late</h3>
        <p class="problem-body">Most teams only find out they've overspent when the bill arrives, not before.</p>
      </div>
      <!-- Problem 3 -->
      <div class="problem-card animate-fadeup reveal delay-2">
        <div class="problem-icon">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#C23B2E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="22" y1="12" x2="18" y2="12"></line><line x1="6" y1="12" x2="2" y2="12"></line><line x1="12" y1="6" x2="12" y2="2"></line><line x1="12" y1="22" x2="12" y2="18"></line></svg>
        </div>
        <h3 class="problem-title">AI usage is hard to track</h3>
        <p class="problem-body">With teams using different tools, understanding who is spending what can be difficult. Token usage and consumption remain scattered across providers.</p>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════ CAPABILITIES ═══════════ -->
<section class="section section-dark">
  <div class="container">
    <div class="section-center animate-fadeup reveal">
      <div class="section-eyebrow">What you can do with AI Cost Management</div>
      <h2 class="section-h2 light">Turn AI spend into an everyday practice, <b>not a monthly surprise.</b></h2>
      <p class="section-sub center light">Five capabilities, one platform — from first dashboard view to enforced budget.</p>
    </div>
    
    <div class="tabs-nav animate-fadeup reveal">
      <button class="tab-btn active" data-tab="spend">AI Spend Management</button>
      <button class="tab-btn" data-tab="usage">AI Usage Analytics</button>
      <button class="tab-btn" data-tab="budget">AI Budget Management</button>
      <button class="tab-btn" data-tab="optimize">AI Cost Optimization</button>
    </div>

    <div class="tab-panel active" id="panel-spend">
      <div>
        <span class="tab-index">01</span>
        <h3>Track AI spending with smarter AI Spend Management</h3>
        <p>OneOps gives you a centralized view of spending across providers, models, teams, and applications, making it easier to understand where your AI budget is going.</p>
      </div>
      <div class="panel-visual">
        <div class="dash-team-row" style="border-top:none;"><div class="dash-team-name">OpenAI</div><div class="dash-bar-track"><div class="dash-bar-fill" style="width:72%; background:#C23B2E;"></div></div><div class="dash-team-amt">$4,120</div></div>
        <div class="dash-team-row"><div class="dash-team-name">Claude</div><div class="dash-bar-track"><div class="dash-bar-fill" style="width:58%; background:#D4857A;"></div></div><div class="dash-team-amt">$3,340</div></div>
        <div class="dash-team-row"><div class="dash-team-name">Gemini</div><div class="dash-bar-track"><div class="dash-bar-fill" style="width:31%; background:#7A5C6E;"></div></div><div class="dash-team-amt">$1,780</div></div>
        <div class="dash-team-row"><div class="dash-team-name">Bedrock</div><div class="dash-bar-track"><div class="dash-bar-fill" style="width:24%; background:#4CAF78;"></div></div><div class="dash-team-amt">$1,340</div></div>
        <div class="dash-team-row"><div class="dash-team-name">Azure</div><div class="dash-bar-track"><div class="dash-bar-fill" style="width:19%; background:#E88A4A;"></div></div><div class="dash-team-amt">$1,105</div></div>
      </div>
    </div>

    <div class="tab-panel" id="panel-usage">
      <div>
        <span class="tab-index">02</span>
        <h3>Gain Better Control with AI Usage Analytics</h3>
        <p>A dashboard tells you the number went up. OneOps tells you why — broken down to the dimension that actually explains it and helps to control it.</p>
      </div>
      <div class="panel-visual">
        <div class="chip-row">
          <span class="chip">Team</span>
          <span class="chip">User</span>
          <span class="chip">Application</span>
          <span class="chip">API key</span>
          <span class="chip">Provider</span>
          <span class="chip">Model</span>
          <span class="chip">Project</span>
        </div>
      </div>
    </div>

    <div class="tab-panel" id="panel-budget">
      <div>
        <span class="tab-index">03</span>
        <h3>AI Budget Management</h3>
        <p>Budget overruns are rarely dramatic — they're a slow drift nobody notices until the invoice arrives. Set thresholds by team, department, project, or provider.</p>
      </div>
      <div class="panel-visual">
        <div class="budget-card">
          <div class="budget-head"><span class="name">Marketing · Claude budget</span><span class="pct">82% used</span></div>
          <div class="budget-track"><div class="budget-fill"></div></div>
          <div class="budget-meta">9 days left in cycle</div>
        </div>
        <div class="mock-alert">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
          Projected to exceed budget in 6 days at current burn rate
        </div>
      </div>
    </div>

    <div class="tab-panel" id="panel-optimize">
      <div>
        <span class="tab-index">04</span>
        <h3>Drive Smarter AI Cost Optimization</h3>
        <p>The better move is to spend what you're already spending more precisely. OneOps surfaces where to start.</p>
      </div>
      <div class="panel-visual">
        <div class="lever-grid">
          <div class="lever"><span class="idx">→</span>Compare provider cost</div>
          <div class="lever"><span class="idx">→</span>Find underutilized usage</div>
          <div class="lever" style="grid-column:1/-1;"><span class="idx">→</span>Trim token consumption</div>
        </div>
      </div>
    </div>


  </div>
</section>

<!-- ═══════════ CTA / GET STARTED ═══════════ -->
<section class="cta-section animate-fadeup reveal">
  <div class="cta-inner">
    <h2 class="cta-h2">Stop finding out about AI spend<br><b>from the invoice.</b></h2>
    <p class="cta-sub">
      Connect your accounts and see your real spend breakdown easily and get visibility before costs get out of hand.
    </p>
    <div class="cta-actions">
      <button type="button" class="btn-cta-white oneops-popup-btn">
        Book a Demo
      </button>
    </div>
  </div>
</section>

</div>
