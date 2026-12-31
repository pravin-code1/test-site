import React, { useState } from 'react';
import { motion, AnimatePresence } from 'framer-motion';
import { Link } from 'react-router-dom';
import { 
  ArrowRight, Key, DollarSign, Shield, Activity, Users, 
  Check, X, Star, ChevronDown, Server, Zap, ShieldCheck, Database, AlertTriangle
} from 'lucide-react';

const Home: React.FC = () => {
  const [openFaq, setOpenFaq] = useState<number | null>(null);

  const toggleFaq = (index: number) => {
    setOpenFaq(openFaq === index ? null : index);
  };

  const drawVariants = {
    hidden: { pathLength: 0, opacity: 0 },
    visible: { 
      pathLength: 1, 
      opacity: 1, 
      transition: { pathLength: { delay: 0.2, type: "spring", duration: 1.5, bounce: 0 }, opacity: { delay: 0.2, duration: 0.1 } }
    }
  };

  return (
    <div className="bg-oneops-offwhite text-oneops-charcoal">
      {/* HERO SECTION */}
      <section className="relative min-h-screen bg-oneops-charcoal2 overflow-hidden flex flex-col justify-center py-20 px-8">
        <div className="absolute right-[-400px] top-1/2 -translate-y-1/2 w-[900px] h-[900px] rounded-full border border-white/5" />
        <div className="absolute right-[-200px] top-1/2 -translate-y-1/2 w-[600px] h-[600px] rounded-full border border-white/5" />
        
        <div className="max-w-[1180px] mx-auto w-full grid grid-cols-1 lg:grid-cols-2 gap-20 items-center relative z-10">
          <div>
            <motion.div 
              initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.6 }}
              className="inline-flex items-center gap-2 font-heading text-[10px] font-bold tracking-[0.18em] uppercase text-oneops-rose mb-6"
            >
              <span className="w-6 h-[1px] bg-oneops-rose" />
              Enterprise AI Operations
            </motion.div>
            
            <motion.h1 
              initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.6, delay: 0.1 }}
              className="font-heading text-4xl md:text-5xl lg:text-6xl font-light text-[#F0E8E5] tracking-tight leading-[1.08] mb-6"
            >
              Every AI key.<br />Every team.<br />
              <strong className="font-extrabold text-oneops-rose block">One platform.</strong>
            </motion.h1>
            
            <motion.p 
              initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.6, delay: 0.2 }}
              className="text-[17px] font-light text-[#F0E8E5]/55 max-w-[480px] leading-[1.75] mb-10"
            >
              OneOps is the enterprise AI Governance platform which serves as the control plane for enterprise AI. Manage keys, track spend by team and person, enforce budgets, and govern access across every AI model your company uses.
            </motion.p>
            
            <motion.div 
              initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.6, delay: 0.3 }}
              className="flex items-center gap-4 flex-wrap"
            >
              <button className="font-heading text-xs font-bold tracking-widest uppercase text-white bg-oneops-red py-3.5 px-8 rounded-md inline-flex items-center gap-2 hover:bg-oneops-red-deep hover:-translate-y-[1px] transition-all">
                Book a demo
                <ArrowRight size={14} strokeWidth={2.5} />
              </button>
              <a href="#problem" className="font-heading text-xs font-semibold tracking-widest uppercase text-[#F0E8E5]/70 py-3.5 px-7 rounded-md border border-[#F0E8E5]/15 inline-flex items-center gap-2 hover:border-[#F0E8E5]/40 hover:text-[#F0E8E5] transition-all">
                See how it works
              </a>
            </motion.div>
            
            <motion.div 
              initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.6, delay: 0.4 }}
              className="flex items-center gap-5 mt-12 pt-8 border-t border-white/5"
            >
              <span className="text-[11px] font-medium tracking-[0.06em] text-[#F0E8E5]/30 whitespace-nowrap">Trusted by teams at</span>
              <div className="flex items-center gap-6 flex-wrap font-heading text-xs font-semibold tracking-widest text-[#F0E8E5]/20 uppercase">
                <span>Acme Corp</span>
                <span>Nexus AI</span>
                <span>Meridian</span>
                <span>Vortex Labs</span>
              </div>
            </motion.div>
          </div>
          
          {/* Dashboard Mockup Component */}
          <motion.div 
            initial={{ opacity: 0, scale: 0.95 }} animate={{ opacity: 1, scale: 1 }} transition={{ duration: 0.8, delay: 0.3 }}
            className="hidden lg:block relative perspective-1000"
          >
            <div className="bg-[#1E1820] rounded-2xl border border-white/10 overflow-hidden shadow-2xl transform rotate-y-[-5deg] rotate-x-[5deg]">
              <div className="bg-[#2A2230] p-3 px-5 flex items-center justify-between border-b border-white/5">
                <div className="flex gap-1.5">
                  <div className="w-2.5 h-2.5 rounded-full bg-[#5A4A52]" />
                  <div className="w-2.5 h-2.5 rounded-full bg-[#5A4A52]" />
                  <div className="w-2.5 h-2.5 rounded-full bg-[#5A4A52]" />
                </div>
                <div className="font-heading text-[11px] font-semibold tracking-widest text-[#F0E8E5]/40">ONEOPS DASHBOARD</div>
                <div className="w-12" />
              </div>
              <div className="grid grid-cols-[150px_1fr]">
                <div className="bg-[#1A1620] py-4 border-r border-white/5 h-[400px]">
                  {['Dashboard', 'API Keys', 'Teams', 'Spend', 'Members', 'Knowledge'].map((item, i) => (
                    <div key={item} className={`px-4 py-2 text-[11px] font-medium flex items-center gap-2 ${i === 0 ? 'bg-oneops-red/15 text-oneops-rose' : 'text-[#F0E8E5]/30'}`}>
                      <div className="w-1.5 h-1.5 rounded-full bg-current" /> {item}
                    </div>
                  ))}
                  <div className="m-4 mt-8 p-3 bg-oneops-red/15 rounded-md">
                    <div className="text-[8px] text-[#F0E8E5]/30 uppercase tracking-widest mb-1">Budget</div>
                    <div className="text-[13px] font-semibold text-[#F0E8E5] font-heading mb-1.5">82%</div>
                    <div className="h-[3px] bg-white/10 rounded-full overflow-hidden">
                      <motion.div initial={{ width: 0 }} animate={{ width: '82%' }} transition={{ duration: 1, delay: 1 }} className="h-full bg-amber-500 rounded-full" />
                    </div>
                    <div className="text-[8px] text-amber-500 mt-1">9 days left</div>
                  </div>
                </div>
                <div className="p-4 bg-[#1E1820]">
                  <div className="grid grid-cols-3 gap-2 mb-3">
                    <div className="bg-[#2A2230] rounded-lg p-3 border border-white/5">
                      <div className="text-[9px] font-medium tracking-wider text-[#F0E8E5]/30 mb-1 uppercase">Total Spend</div>
                      <div className="font-heading text-lg font-semibold text-[#F0E8E5] leading-none">$8,240</div>
                      <div className="text-[9px] text-emerald-500 mt-1">+12% vs Apr</div>
                    </div>
                    <div className="bg-[#2A2230] rounded-lg p-3 border border-white/5">
                      <div className="text-[9px] font-medium tracking-wider text-[#F0E8E5]/30 mb-1 uppercase">Active Keys</div>
                      <div className="font-heading text-lg font-semibold text-[#F0E8E5] leading-none">14</div>
                      <div className="text-[9px] text-amber-500 mt-1">2 expiring</div>
                    </div>
                    <div className="bg-[#2A2230] rounded-lg p-3 border border-white/5">
                      <div className="text-[9px] font-medium tracking-wider text-[#F0E8E5]/30 mb-1 uppercase">Members</div>
                      <div className="font-heading text-lg font-semibold text-[#F0E8E5] leading-none">23</div>
                      <div className="text-[9px] text-emerald-500 mt-1">4 teams</div>
                    </div>
                  </div>
                  <div className="bg-[#2A2230] rounded-lg p-3 border border-white/5 mb-2">
                    <div className="text-[10px] font-semibold tracking-wider text-[#F0E8E5]/40 mb-2.5 uppercase">Team Spend</div>
                    {[
                      { name: 'Dev', w: '75%', color: 'bg-blue-500', amt: '$3.2k' },
                      { name: 'Mktg', w: '52%', color: 'bg-emerald-500', amt: '$2.2k' },
                      { name: 'Sales', w: '38%', color: 'bg-amber-500', amt: '$1.6k' },
                      { name: 'Ops', w: '18%', color: 'bg-purple-500', amt: '$760' }
                    ].map((t, i) => (
                      <div key={t.name} className="flex items-center gap-2 mb-2 last:mb-0">
                        <div className="text-[10px] text-[#F0E8E5]/60 w-[40px] shrink-0">{t.name}</div>
                        <div className="flex-1 h-1 bg-white/10 rounded-full overflow-hidden">
                          <motion.div initial={{ width: 0 }} animate={{ width: t.w }} transition={{ duration: 1, delay: 1 + (i*0.1) }} className={`h-full rounded-full ${t.color}`} />
                        </div>
                        <div className="text-[10px] text-[#F0E8E5]/40 w-[30px] text-right">{t.amt}</div>
                      </div>
                    ))}
                  </div>
                  <div className="bg-[#2A2230] rounded-lg p-3 border border-white/5">
                    <div className="text-[10px] font-semibold tracking-wider text-[#F0E8E5]/40 mb-2.5 uppercase">API Keys</div>
                    <div className="flex justify-between items-center text-[10px] text-[#F0E8E5]/60 mb-2">
                      <span>Claude Sonnet 4</span>
                      <span className="font-mono">sk-ant-...4f2a</span>
                      <span className="bg-emerald-500/20 text-emerald-400 px-1.5 py-0.5 rounded text-[8px]">Active</span>
                    </div>
                    <div className="flex justify-between items-center text-[10px] text-amber-500/80 mb-2">
                      <span>Gemini 1.5 Pro</span>
                      <span className="font-mono">AIza...8xKj</span>
                      <span className="bg-amber-500/20 text-amber-400 px-1.5 py-0.5 rounded text-[8px]">Expiring</span>
                    </div>
                    <div className="flex justify-between items-center text-[10px] text-amber-500/80">
                      <span>GPT-4o</span>
                      <span className="font-mono">sk-...9aBc</span>
                      <span className="bg-amber-500/20 text-amber-400 px-1.5 py-0.5 rounded text-[8px]">Expiring</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </motion.div>
        </div>
      </section>

      {/* STATS */}
      <section className="bg-oneops-charcoal text-white py-12 border-b border-[#2A2030]">
        <div className="max-w-[1180px] mx-auto px-8 grid grid-cols-2 md:grid-cols-4 gap-8 divide-x divide-white/10">
          {[
            { num: '40+', label: 'AI providers supported' },
            { num: '100%', label: 'key-level visibility' },
            { num: '0', label: 'keys living in Slack or Notion' },
            { num: '1', label: 'platform to manage them all' }
          ].map((stat, i) => (
            <div key={i} className="px-4 text-center">
              <div className="font-heading text-4xl font-light text-oneops-rose mb-2">{stat.num}</div>
              <div className="text-xs text-white/60 tracking-wider uppercase font-medium">{stat.label}</div>
            </div>
          ))}
        </div>
      </section>

      {/* PROBLEM */}
      <section id="problem" className="py-24 bg-oneops-offwhite">
        <div className="max-w-[1180px] mx-auto px-8">
          <div className="text-center mb-16">
            <div className="font-heading text-xs font-bold tracking-widest uppercase text-oneops-rose mb-4">The problem</div>
            <h2 className="font-heading text-3xl md:text-4xl text-oneops-charcoal font-light leading-tight">
              Your teams are using 12 AI tools.<br />
              <b className="font-bold">You have no idea who authorized half of them.</b>
            </h2>
          </div>
          
          <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
            <motion.div whileHover={{ y: -5 }} className="bg-white p-8 rounded-2xl shadow-sm border border-oneops-border">
              <div className="w-12 h-12 rounded-xl bg-oneops-red/10 flex items-center justify-center text-oneops-red mb-6">
                <Key size={24} />
              </div>
              <h3 className="font-heading text-xl font-bold mb-4">Keys scattered everywhere</h3>
              <p className="text-oneops-text2 leading-relaxed text-sm">API keys living in Slack threads, Notion pages, and engineers' .env files. No rotation schedule, no audit trail, no visibility into who has what.</p>
            </motion.div>
            
            <motion.div whileHover={{ y: -5 }} className="bg-white p-8 rounded-2xl shadow-sm border border-oneops-border">
              <div className="w-12 h-12 rounded-xl bg-oneops-red/10 flex items-center justify-center text-oneops-red mb-6">
                <DollarSign size={24} />
              </div>
              <h3 className="font-heading text-xl font-bold mb-4">Spend is a complete mystery</h3>
              <p className="text-oneops-text2 leading-relaxed text-sm">You get a $14,000 invoice from Anthropic at month-end and spend two days piecing together which team burned it &ndash; with no person-level breakdown anywhere.</p>
            </motion.div>
            
            <motion.div whileHover={{ y: -5 }} className="bg-white p-8 rounded-2xl shadow-sm border border-oneops-border">
              <div className="w-12 h-12 rounded-xl bg-oneops-red/10 flex items-center justify-center text-oneops-red mb-6">
                <Shield size={24} />
              </div>
              <h3 className="font-heading text-xl font-bold mb-4">Zero access governance</h3>
              <p className="text-oneops-text2 leading-relaxed text-sm">Marketing has access to the same models as your infrastructure team &ndash; no usage policies, no budget limits, no offboarding process when someone leaves.</p>
            </motion.div>
          </div>
        </div>
      </section>

      {/* FEATURES SECTION (DEEP DIVE) */}
      <section className="py-24 bg-white border-t border-oneops-border" id="oneops-features">
        <div className="max-w-[1180px] mx-auto px-8">
          <div className="font-heading text-xs font-bold tracking-widest uppercase text-oneops-red mb-4 text-center">What OneOps does</div>
          <h2 className="font-heading text-3xl md:text-4xl text-oneops-charcoal font-light leading-tight mb-20 text-center">
            Everything your AI operations team needs<br />
            <b className="font-extrabold text-oneops-charcoal">in one dashboard.</b>
          </h2>
          
          {/* Feature 1 - Key Vault */}
          <div className="grid md:grid-cols-2 gap-16 items-center mb-32">
            <motion.div whileInView={{ opacity: 1, x: 0 }} initial={{ opacity: 0, x: -50 }} viewport={{ once: true }}>
              <div className="w-full bg-[#1A1620] p-6 rounded-2xl shadow-2xl relative border border-[#2A2230]">
                <div className="font-heading text-[10px] font-bold tracking-[0.1em] uppercase text-oneops-red mb-4">API Key Vault</div>
                <div className="bg-[#2A2230] rounded-xl overflow-hidden text-sm mb-4">
                  <div className="grid grid-cols-4 p-3 bg-[#332A3B] text-[#F0E8E5]/50 text-[10px] uppercase tracking-wider font-semibold">
                    <div className="col-span-2">Key / Provider</div>
                    <div>Team</div>
                    <div>Monthly</div>
                    <div>Status</div>
                  </div>
                  <div className="grid grid-cols-5 p-3 border-b border-white/5 items-center text-xs">
                    <div className="col-span-2">
                      <div className="text-[#F0E8E5] font-semibold">Claude Sonnet 4</div>
                      <div className="text-[#F0E8E5]/40 font-mono mt-1 text-[9px]">sk-ant-...4f2a</div>
                    </div>
                    <div className="text-[#F0E8E5]/70">Development</div>
                    <div className="text-[#F0E8E5] font-semibold">$1,840</div>
                    <div><span className="bg-emerald-500/20 text-emerald-400 px-2 py-1 rounded-md text-[9px] font-bold tracking-wider uppercase">Active</span></div>
                  </div>
                  <div className="grid grid-cols-5 p-3 border-b border-oneops-red/30 items-center bg-oneops-red/10 text-xs">
                    <div className="col-span-2">
                      <div className="text-oneops-rose font-semibold">Gemini 1.5 Pro</div>
                      <div className="text-oneops-rose/70 font-mono mt-1 text-[9px]">AIza...8xKj</div>
                    </div>
                    <div className="text-[#F0E8E5]/70">Marketing</div>
                    <div className="text-[#F0E8E5] font-semibold">$1,490</div>
                    <div><span className="bg-oneops-red/30 text-oneops-rose px-2 py-1 rounded-md text-[9px] font-bold tracking-wider uppercase">Expiring</span></div>
                  </div>
                  <div className="grid grid-cols-5 p-3 border-b border-white/5 items-center text-xs">
                    <div className="col-span-2">
                      <div className="text-[#F0E8E5] font-semibold">Bedrock Titan</div>
                      <div className="text-[#F0E8E5]/40 font-mono mt-1 text-[9px]">AKIA...7P3M</div>
                    </div>
                    <div className="text-[#F0E8E5]/70">Development</div>
                    <div className="text-[#F0E8E5] font-semibold">$1,340</div>
                    <div><span className="bg-emerald-500/20 text-emerald-400 px-2 py-1 rounded-md text-[9px] font-bold tracking-wider uppercase">Active</span></div>
                  </div>
                </div>
                <motion.div 
                  initial={{ opacity: 0, scale: 0.9 }} whileInView={{ opacity: 1, scale: 1 }} viewport={{ once: true }} transition={{ delay: 0.3 }}
                  className="text-oneops-red font-semibold flex items-center gap-2 text-xs"
                >
                  <AlertTriangle size={14} />
                  Gemini key expires in 6 days &ndash; renew now
                </motion.div>
              </div>
            </motion.div>
            
            <motion.div whileInView={{ opacity: 1, x: 0 }} initial={{ opacity: 0, x: 50 }} viewport={{ once: true }}>
              <div className="text-xs font-bold tracking-widest text-oneops-text3 mb-3">01 &ndash; Key Vault</div>
              <h3 className="font-heading text-3xl font-light text-oneops-charcoal leading-tight mb-4">
                One vault for every<br /><b className="font-extrabold text-oneops-red">AI key you own</b>
              </h3>
              <p className="text-oneops-text2 leading-relaxed mb-6">Centrally store, rotate, and monitor API keys for Claude, Gemini, OpenAI, Bedrock, Groq, Mistral, and 40+ other providers. No more keys scattered across .env files and Slack threads.</p>
              
              <ul className="space-y-3">
                {[
                  "Expiry alerts at 14, 7, and 3 days &ndash; Slack + email",
                  "Full audit log of every key action &ndash; who touched what, when",
                  "One-click rotation without cycling the underlying provider key"
                ].map((text, i) => (
                  <li key={i} className="flex gap-3 text-sm font-medium text-oneops-charcoal items-start">
                    <Check size={16} className="text-oneops-red shrink-0 mt-0.5" strokeWidth={3} />
                    <span dangerouslySetInnerHTML={{__html: text}} />
                  </li>
                ))}
              </ul>
            </motion.div>
          </div>

          {/* Feature 2 - Spend Tracking */}
          <div className="grid md:grid-cols-2 gap-16 items-center mb-32 flex-col-reverse md:flex-row">
            <motion.div whileInView={{ opacity: 1, x: 0 }} initial={{ opacity: 0, x: -50 }} viewport={{ once: true }} className="order-2 md:order-1">
              <div className="text-xs font-bold tracking-widest text-oneops-text3 mb-3">02 &ndash; Spend Tracking</div>
              <h3 className="font-heading text-3xl font-light text-oneops-charcoal leading-tight mb-4">
                Know exactly what<br /><b className="font-extrabold text-oneops-red">AI costs &ndash; and who.</b>
              </h3>
              <p className="text-oneops-text2 leading-relaxed mb-6">Track spending by provider, model, team, and individual member in real time. Set monthly budgets with hard caps. No more end-of-month invoice surprises.</p>
              
              <ul className="space-y-3">
                {[
                  "Per-person spend attribution &ndash; every API call tracked to a name",
                  "Budget alerts at 50%, 75%, 90% &ndash; soft or hard caps",
                  "Export spend reports for finance chargebacks"
                ].map((text, i) => (
                  <li key={i} className="flex gap-3 text-sm font-medium text-oneops-charcoal items-start">
                    <Check size={16} className="text-oneops-red shrink-0 mt-0.5" strokeWidth={3} />
                    <span dangerouslySetInnerHTML={{__html: text}} />
                  </li>
                ))}
              </ul>
            </motion.div>

            <motion.div whileInView={{ opacity: 1, x: 0 }} initial={{ opacity: 0, x: 50 }} viewport={{ once: true }} className="order-1 md:order-2">
              <div className="w-full bg-white p-6 rounded-2xl shadow-xl border border-oneops-border">
                <div className="font-heading text-[10px] font-bold tracking-[0.1em] uppercase text-oneops-text3 mb-6">Team Spend &ndash; May 2025</div>
                <div className="space-y-4 mb-6">
                  {[
                    { name: 'Development', w: '75%', color: 'bg-blue-500', amt: '$3,180' },
                    { name: 'Marketing', w: '52%', color: 'bg-emerald-500', amt: '$2,210' },
                    { name: 'Sales', w: '38%', color: 'bg-amber-500', amt: '$1,620' },
                    { name: 'Operations', w: '18%', color: 'bg-purple-500', amt: '$760' },
                  ].map((item, i) => (
                    <div key={item.name}>
                      <div className="flex justify-between text-sm font-semibold mb-2">
                        <div className="flex items-center gap-2">
                          <div className={`w-2 h-2 rounded-sm ${item.color}`} />
                          {item.name}
                        </div>
                        <span>{item.amt}</span>
                      </div>
                      <div className="h-2 bg-oneops-offwhite rounded-full overflow-hidden">
                        <motion.div initial={{ width: 0 }} whileInView={{ width: item.w }} viewport={{ once: true }} transition={{ duration: 1, delay: 0.2 + (i*0.1) }} className={`h-full rounded-full ${item.color}`} />
                      </div>
                    </div>
                  ))}
                </div>
                <div className="grid grid-cols-2 gap-4">
                  <div className="bg-oneops-offwhite p-4 rounded-xl">
                    <div className="text-[10px] text-oneops-text3 uppercase tracking-wider mb-1">Total</div>
                    <div className="font-heading text-2xl font-light text-oneops-charcoal">$8,240</div>
                    <div className="text-[11px] text-emerald-500 font-semibold mt-1">+12% vs Apr</div>
                  </div>
                  <div className="bg-oneops-red/5 border border-oneops-red/20 p-4 rounded-xl">
                    <div className="text-[10px] text-oneops-text3 uppercase tracking-wider mb-1">Forecast</div>
                    <div className="font-heading text-2xl font-light text-oneops-charcoal">$9,820</div>
                    <div className="text-[11px] text-oneops-red font-semibold mt-1">82% of budget</div>
                  </div>
                </div>
              </div>
            </motion.div>
          </div>

          {/* Feature 3 - Access Control */}
          <div className="grid md:grid-cols-2 gap-16 items-center mb-32">
            <motion.div whileInView={{ opacity: 1, x: 0 }} initial={{ opacity: 0, x: -50 }} viewport={{ once: true }}>
              <div className="w-full bg-white p-6 rounded-2xl shadow-xl border border-oneops-border">
                <div className="font-heading text-[10px] font-bold tracking-[0.1em] uppercase text-oneops-text3 mb-6">Team Access Control</div>
                <div className="space-y-4">
                  {/* DEV */}
                  <div className="p-4 rounded-xl border border-oneops-border border-l-4 border-l-blue-500">
                    <div className="flex justify-between items-center mb-3">
                      <div className="flex items-center gap-3">
                        <div className="w-8 h-8 bg-blue-50 text-blue-600 rounded-md flex items-center justify-center font-heading text-[10px] font-bold">DEV</div>
                        <div className="font-semibold text-sm">Development</div>
                      </div>
                      <div className="text-xs text-oneops-text2">8 members</div>
                    </div>
                    <div className="flex flex-wrap gap-2">
                      <span className="bg-blue-50 text-blue-700 text-[10px] font-bold px-2 py-1 rounded-full">Claude Sonnet 4</span>
                      <span className="bg-amber-50 text-amber-700 text-[10px] font-bold px-2 py-1 rounded-full">Bedrock Titan</span>
                      <span className="bg-blue-50 text-blue-700 text-[10px] font-bold px-2 py-1 rounded-full">Claude Haiku</span>
                    </div>
                  </div>
                  {/* MAR */}
                  <div className="p-4 rounded-xl border border-oneops-border border-l-4 border-l-emerald-500">
                    <div className="flex justify-between items-center mb-3">
                      <div className="flex items-center gap-3">
                        <div className="w-8 h-8 bg-emerald-50 text-emerald-600 rounded-md flex items-center justify-center font-heading text-[10px] font-bold">MAR</div>
                        <div className="font-semibold text-sm">Marketing</div>
                      </div>
                      <div className="text-xs text-oneops-text2">6 members</div>
                    </div>
                    <div className="flex flex-wrap gap-2">
                      <span className="bg-emerald-50 text-emerald-700 text-[10px] font-bold px-2 py-1 rounded-full">Gemini 1.5 Pro</span>
                      <span className="bg-emerald-50 text-emerald-700 text-[10px] font-bold px-2 py-1 rounded-full">Gemini Flash</span>
                    </div>
                  </div>
                  {/* SAL */}
                  <div className="p-4 rounded-xl border border-oneops-border border-l-4 border-l-amber-500">
                    <div className="flex justify-between items-center mb-3">
                      <div className="flex items-center gap-3">
                        <div className="w-8 h-8 bg-amber-50 text-amber-600 rounded-md flex items-center justify-center font-heading text-[10px] font-bold">SAL</div>
                        <div className="font-semibold text-sm">Sales</div>
                      </div>
                      <div className="text-xs text-oneops-text2">5 members</div>
                    </div>
                    <div className="flex flex-wrap gap-2">
                      <span className="bg-gray-100 text-gray-700 text-[10px] font-bold px-2 py-1 rounded-full">GPT-4o</span>
                      <span className="bg-gray-100 text-gray-700 text-[10px] font-bold px-2 py-1 rounded-full">GPT-3.5 Turbo</span>
                    </div>
                  </div>
                </div>
              </div>
            </motion.div>
            
            <motion.div whileInView={{ opacity: 1, x: 0 }} initial={{ opacity: 0, x: 50 }} viewport={{ once: true }}>
              <div className="text-xs font-bold tracking-widest text-oneops-text3 mb-3">03 &ndash; Access Control</div>
              <h3 className="font-heading text-3xl font-light text-oneops-charcoal leading-tight mb-4">
                Give each team<br /><b className="font-extrabold text-oneops-red">the right model.</b>
              </h3>
              <p className="text-oneops-text2 leading-relaxed mb-6">Assign specific AI models to specific teams with zero code changes. Dev gets Claude + Bedrock. Marketing gets Gemini. Sales gets GPT-4o. Reconfigure access in seconds.</p>
              
              <ul className="space-y-3">
                {[
                  "SSO/SCIM &ndash; auto-provision and deprovision via Okta, Azure AD",
                  "Role-based permissions &ndash; Admin, Team Lead, Member, Viewer",
                  "Instant access revocation &ndash; no key rotation required"
                ].map((text, i) => (
                  <li key={i} className="flex gap-3 text-sm font-medium text-oneops-charcoal items-start">
                    <Check size={16} className="text-oneops-red shrink-0 mt-0.5" strokeWidth={3} />
                    <span dangerouslySetInnerHTML={{__html: text}} />
                  </li>
                ))}
              </ul>
            </motion.div>
          </div>

          {/* Feature 4 - PII Guardrails */}
          <div className="grid md:grid-cols-2 gap-16 items-center mb-32 flex-col-reverse md:flex-row">
            <motion.div whileInView={{ opacity: 1, x: 0 }} initial={{ opacity: 0, x: -50 }} viewport={{ once: true }} className="order-2 md:order-1">
              <div className="text-xs font-bold tracking-widest text-oneops-text3 mb-3">04 &ndash; PII Guardrails</div>
              <h3 className="font-heading text-3xl font-light text-oneops-charcoal leading-tight mb-4">
                Stop sensitive data from<br /><b className="font-extrabold text-oneops-red">leaving your org.</b>
              </h3>
              <p className="text-oneops-text2 leading-relaxed mb-6">Every prompt your team sends is scanned in real time before it reaches any LLM provider. Names, emails, SSNs, card numbers, medical records, financial data &ndash; all caught and handled before they leave your network.</p>
              
              <ul className="space-y-3">
                {[
                  "Block, redact, or alert &ndash; configurable per team or provider",
                  "Detects 20+ PII types &ndash; names, emails, SSNs, IBANs, health data, and more",
                  "Full violation log for GDPR, HIPAA, and SOC 2 audits",
                  "Custom rules &ndash; flag internal project names, client IDs, proprietary terms"
                ].map((text, i) => (
                  <li key={i} className="flex gap-3 text-sm font-medium text-oneops-charcoal items-start">
                    <Check size={16} className="text-oneops-red shrink-0 mt-0.5" strokeWidth={3} />
                    <span dangerouslySetInnerHTML={{__html: text}} />
                  </li>
                ))}
              </ul>
            </motion.div>

            <motion.div whileInView={{ opacity: 1, x: 0 }} initial={{ opacity: 0, x: 50 }} viewport={{ once: true }} className="order-1 md:order-2">
              <div className="w-full bg-white p-6 rounded-2xl shadow-xl border border-oneops-border">
                <div className="font-heading text-[10px] font-bold tracking-[0.1em] uppercase text-oneops-text3 mb-4">PII Guardrail &ndash; Live Scan</div>
                
                <div className="bg-oneops-offwhite rounded-xl p-4 border border-oneops-border mb-4 text-sm leading-relaxed relative overflow-hidden">
                  Write a follow-up email to <span className="bg-red-100 text-red-800 border border-red-200 px-1.5 py-0.5 rounded font-semibold text-xs">John Smith</span> at <span className="bg-red-100 text-red-800 border border-red-200 px-1.5 py-0.5 rounded font-semibold text-xs">john@acme.com</span> about the Q3 contract renewal worth <span className="bg-amber-100 text-amber-800 border border-amber-200 px-1.5 py-0.5 rounded font-semibold text-xs">$240,000</span>
                  
                  <motion.div 
                    initial={{ width: 0 }} whileInView={{ width: '100%' }} viewport={{ once: true }} transition={{ duration: 1.5, ease: "linear" }}
                    className="absolute top-0 left-0 h-[2px] bg-oneops-red"
                  />
                  <div className="absolute -top-1 right-2 bg-oneops-red text-white text-[8px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">Scanning...</div>
                </div>

                <div className="bg-red-50 border border-red-200 rounded-xl p-4 mb-4">
                  <div className="flex gap-2 items-center text-red-700 font-bold text-[10px] tracking-wider uppercase mb-3">
                    <AlertTriangle size={14} /> 3 PII violations detected
                  </div>
                  <div className="space-y-2 text-xs">
                    <div className="flex justify-between items-center">
                      <span className="flex items-center gap-2"><span className="w-1.5 h-1.5 rounded-full bg-red-500" />Person name detected</span>
                      <span className="bg-red-200 text-red-800 font-bold text-[9px] px-2 py-0.5 rounded-full">REDACTED</span>
                    </div>
                    <div className="flex justify-between items-center">
                      <span className="flex items-center gap-2"><span className="w-1.5 h-1.5 rounded-full bg-red-500" />Email address detected</span>
                      <span className="bg-red-200 text-red-800 font-bold text-[9px] px-2 py-0.5 rounded-full">REDACTED</span>
                    </div>
                    <div className="flex justify-between items-center">
                      <span className="flex items-center gap-2"><span className="w-1.5 h-1.5 rounded-full bg-amber-500" />Financial amount &ndash; logged</span>
                      <span className="bg-amber-200 text-amber-800 font-bold text-[9px] px-2 py-0.5 rounded-full">FLAGGED</span>
                    </div>
                  </div>
                </div>

                <div className="bg-emerald-50 border border-emerald-200 rounded-xl p-4">
                  <div className="text-emerald-700 font-bold text-[10px] tracking-wider uppercase mb-2 flex gap-1 items-center"><Check size={12}/> Sanitised prompt sent to LLM</div>
                  <div className="text-emerald-800 text-sm leading-relaxed">
                    Write a follow-up email to <span className="bg-emerald-200 px-1 rounded font-semibold">[NAME]</span> at <span className="bg-emerald-200 px-1 rounded font-semibold">[EMAIL]</span> about the Q3 contract renewal worth <span className="bg-amber-100 px-1 rounded font-semibold text-amber-900">[AMOUNT]</span>
                  </div>
                </div>
              </div>
            </motion.div>
          </div>

          {/* Feature 5 - Knowledge Base */}
          <div className="grid md:grid-cols-2 gap-16 items-center">
            <motion.div whileInView={{ opacity: 1, x: 0 }} initial={{ opacity: 0, x: -50 }} viewport={{ once: true }}>
              <div className="w-full bg-white p-6 rounded-2xl shadow-xl border border-oneops-border">
                <div className="font-heading text-[10px] font-bold tracking-[0.1em] uppercase text-oneops-text3 mb-4">Knowledge Base &ndash; Context Savings</div>
                
                <div className="space-y-2 mb-6">
                  {[
                    { title: 'Brand voice guidelines', tokens: '847', color: 'text-blue-600', bg: 'bg-blue-50', icon: Database },
                    { title: 'Product feature descriptions', tokens: '1,240', color: 'text-emerald-600', bg: 'bg-emerald-50', icon: Check },
                    { title: 'Target persona definitions', tokens: '620', color: 'text-amber-600', bg: 'bg-amber-50', icon: Users },
                  ].map((item, i) => {
                    const Icon = item.icon;
                    return (
                      <div key={i} className="flex items-center gap-3 p-3 bg-oneops-offwhite border border-oneops-border rounded-xl">
                        <div className={`w-8 h-8 ${item.bg} ${item.color} rounded-lg flex items-center justify-center shrink-0`}>
                          <Icon size={16} />
                        </div>
                        <div className="flex-1">
                          <div className="text-sm font-bold text-oneops-charcoal">{item.title}</div>
                          <div className="text-[10px] text-oneops-text3">Marketing &middot; {item.tokens} tokens &middot; auto-injected</div>
                        </div>
                        <div className="bg-emerald-100 text-emerald-800 text-[9px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full">Active</div>
                      </div>
                    );
                  })}
                </div>

                <div className="bg-oneops-charcoal p-5 rounded-xl grid grid-cols-3 divide-x divide-white/10 text-center">
                  <div>
                    <div className="font-heading text-2xl font-light text-[#F0E8E5]">2,707</div>
                    <div className="text-[9px] text-[#F0E8E5]/40 mt-1 uppercase tracking-wider">Tokens auto-injected</div>
                  </div>
                  <div>
                    <div className="font-heading text-2xl font-bold text-oneops-rose">$0</div>
                    <div className="text-[9px] text-[#F0E8E5]/40 mt-1 uppercase tracking-wider">Extra cost per member</div>
                  </div>
                  <div>
                    <div className="font-heading text-2xl font-light text-emerald-400">$840</div>
                    <div className="text-[9px] text-[#F0E8E5]/40 mt-1 uppercase tracking-wider">Saved / month (team of 6)</div>
                  </div>
                </div>
              </div>
            </motion.div>
            
            <motion.div whileInView={{ opacity: 1, x: 0 }} initial={{ opacity: 0, x: 50 }} viewport={{ once: true }}>
              <div className="text-xs font-bold tracking-widest text-oneops-text3 mb-3">05 &ndash; Team Knowledge Base</div>
              <h3 className="font-heading text-3xl font-light text-oneops-charcoal leading-tight mb-4">
                Your team's context,<br /><b className="font-extrabold text-oneops-red">auto-injected. Zero waste.</b>
              </h3>
              <p className="text-oneops-text2 leading-relaxed mb-6">Build a team-specific knowledge base &ndash; brand guidelines, codebase conventions, product specs, client context. OneOps automatically injects the right KB into every LLM request, so your team never has to paste background context again.</p>
              
              <ul className="space-y-3">
                {[
                  "Team-scoped &ndash; Marketing, Dev, Sales each get their own KB",
                  "Versioned and owned &ndash; every doc has an author and review date",
                  "Smart injection &ndash; only relevant KB chunks sent, not the whole library"
                ].map((text, i) => (
                  <li key={i} className="flex gap-3 text-sm font-medium text-oneops-charcoal items-start">
                    <Check size={16} className="text-oneops-red shrink-0 mt-0.5" strokeWidth={3} />
                    <span dangerouslySetInnerHTML={{__html: text}} />
                  </li>
                ))}
              </ul>
            </motion.div>
          </div>

        </div>
      </section>

      {/* HOW IT WORKS */}
      <section className="py-24 bg-oneops-blush text-center" id="oneops-how">
        <div className="max-w-[1180px] mx-auto px-8">
          <div className="font-heading text-xs font-bold tracking-widest uppercase text-oneops-red mb-4">Setup in minutes</div>
          <h2 className="font-heading text-3xl md:text-4xl text-oneops-charcoal font-light leading-tight mb-4">
            Connect. Assign. <b className="font-extrabold text-oneops-red">Control.</b>
          </h2>
          <p className="text-oneops-text2 mb-16 max-w-[600px] mx-auto">Three steps to full visibility over every AI tool in your company.</p>

          <div className="grid md:grid-cols-3 gap-8 relative">
            <div className="hidden md:block absolute top-12 left-[15%] right-[15%] h-[1px] border-t-2 border-dashed border-oneops-red/20 -z-10" />
            
            {[
              { num: '01', title: 'Connect your providers', text: 'Paste in your API keys for any AI provider &ndash; Claude, OpenAI, Gemini, Bedrock, Mistral, Groq, and more. OneOps vaults them with AES-256 encryption immediately.', icon: Database },
              { num: '02', title: 'Create teams, assign models', text: 'Set up your teams and choose which AI models each one can access. Define monthly budgets per team or per person. Sync with Okta or Azure AD via SCIM.', icon: Users },
              { num: '03', title: 'Track, alert, optimize', text: 'Watch spend in real time. Get alerts before limits are hit. Rotate keys on schedule. Pull reports for finance. One dashboard for all of it &ndash; forever.', icon: Activity }
            ].map((step, i) => {
              const Icon = step.icon;
              return (
                <div key={i} className="bg-white p-8 rounded-2xl shadow-sm border border-oneops-border flex flex-col items-center">
                  <div className="w-16 h-16 bg-oneops-red text-white rounded-full flex items-center justify-center font-heading text-2xl font-bold mb-6 relative">
                    {step.num}
                    <motion.svg className="absolute inset-0 w-full h-full text-oneops-rose/50" viewBox="0 0 100 100">
                      <motion.circle cx="50" cy="50" r="48" fill="none" stroke="currentColor" strokeWidth="2" strokeDasharray="300" variants={drawVariants} initial="hidden" whileInView="visible" viewport={{ once: true }} />
                    </motion.svg>
                  </div>
                  <h3 className="font-heading text-xl font-bold mb-3">{step.title}</h3>
                  <p className="text-sm text-oneops-text2 leading-relaxed" dangerouslySetInnerHTML={{__html: step.text}}></p>
                </div>
              );
            })}
          </div>
        </div>
      </section>

      {/* COMPARISON */}
      <section className="py-24 bg-oneops-charcoal text-white border-t border-[#2A2030]" id="oneops-compare">
        <div className="max-w-[900px] mx-auto px-8">
          <div className="text-center mb-16">
            <div className="font-heading text-xs font-bold tracking-widest uppercase text-oneops-rose mb-4">How we're different</div>
            <h2 className="font-heading text-3xl md:text-4xl text-[#F0E8E5] font-light leading-tight mb-4">
              Built for operations teams,<br />
              <b className="font-extrabold text-oneops-rose">not just developers.</b>
            </h2>
            <p className="text-[#F0E8E5]/60 max-w-[600px] mx-auto">LiteLLM and Portkey are great for routing API calls. OneOps is the AI gateway built above them—providing AI governance, spend oversight, policy management, and LLM observability for enterprise teams.</p>
          </div>

          <div className="bg-[#2A2230] rounded-2xl overflow-hidden border border-white/10 shadow-2xl">
            <div className="grid grid-cols-4 p-5 border-b border-white/10 bg-[#1E1820] text-[10px] uppercase tracking-wider font-bold">
              <div className="col-span-1">Capability</div>
              <div className="text-center text-white/50">LiteLLM</div>
              <div className="text-center text-white/50">Portkey</div>
              <div className="text-center text-oneops-rose">OneOps</div>
            </div>
            
            {[
              { cap: 'Primary user', l: 'Developer', p: 'Developer / Platform Eng', o: 'IT \u00b7 Finance \u00b7 Ops \u00b7 Team leads' },
              { cap: 'API gateway / routing', l: 'Yes', p: 'Yes', o: 'Lightweight proxy' },
              { cap: 'Team-based model assignment', l: 'No', p: 'Partial', o: 'Yes' },
              { cap: 'Individual spend by employee', l: 'No', p: 'No', o: 'Yes' },
              { cap: 'SaaS seat license tracking', l: 'No', p: 'No', o: 'Yes' },
              { cap: 'Key lifecycle & expiry alerts', l: 'Partial', p: 'Yes', o: 'Yes' },
              { cap: 'Budget hard caps per person', l: 'No', p: 'Team-level only', o: 'Person + team' },
              { cap: 'Enterprise knowledge base', l: 'No', p: 'No', o: 'Yes' },
              { cap: 'HRIS sync (Workday, BambooHR)', l: 'No', p: 'No', o: 'Yes' },
              { cap: 'Non-technical UI', l: 'Dev-focused', p: 'Dev-focused', o: 'Business-first' },
              { cap: 'PII guardrails \u2013 block / redact before LLM', l: 'No', p: 'Basic', o: '20+ PII types' },
              { cap: 'Team knowledge base + auto-injection', l: 'No', p: 'No', o: 'Context savings built-in' },
            ].map((row, i) => (
              <motion.div whileHover={{ backgroundColor: 'rgba(255,255,255,0.02)' }} key={i} className="grid grid-cols-4 p-5 border-b border-white/5 text-sm items-center transition-colors">
                <div className="col-span-1 text-[#F0E8E5]/80 font-medium pr-4">{row.cap}</div>
                
                <div className="text-center text-[#F0E8E5]/40 flex justify-center text-xs">
                  {row.l === 'Yes' ? <Check size={18} className="text-white/60" /> : row.l === 'No' ? <span className="text-white/20">—</span> : row.l}
                </div>
                
                <div className="text-center text-[#F0E8E5]/40 flex justify-center text-xs">
                  {row.p === 'Yes' ? <Check size={18} className="text-white/60" /> : row.p === 'No' ? <span className="text-white/20">—</span> : row.p}
                </div>
                
                <div className="text-center text-oneops-rose font-bold flex justify-center items-center gap-2 text-xs">
                  {row.o === 'Yes' ? <Check size={18} strokeWidth={3} /> : row.o}
                </div>
              </motion.div>
            ))}
          </div>
        </div>
      </section>

      {/* TESTIMONIALS */}
      <section className="py-24 bg-white" id="oneops-testimonials">
        <div className="max-w-[1180px] mx-auto px-8">
          <div className="text-center mb-16">
            <div className="font-heading text-xs font-bold tracking-widest uppercase text-oneops-rose mb-4">What teams say</div>
            <h2 className="font-heading text-3xl md:text-4xl text-oneops-charcoal font-light leading-tight">
              Trusted by AI teams<br />
              <b className="font-bold">at fast-moving companies.</b>
            </h2>
          </div>

          <div className="grid md:grid-cols-3 gap-6">
            {[
              { text: "Finally one place to see that Marketing is burning through Gemini credits and Dev has 3 expired Bedrock keys. We caught a $4,000 overage before it happened.", author: "Morgan K.", role: "CTO, Series B SaaS", color: "bg-oneops-red", letters: "MK" },
              { text: "When a developer left, we revoked their AI access in 30 seconds from a single screen. Before OneOps that would have been a 2-hour audit across five different provider dashboards.", author: "Sarah R.", role: "Head of IT Security, 300-person fintech", color: "bg-oneops-mauve", letters: "SR" },
              { text: "Finance asked me which departments were driving our AI costs. I pulled a full breakdown by team, model, and person in 2 minutes. That used to be a week-long spreadsheet exercise.", author: "Tom L.", role: "VP Operations, 500-person enterprise", color: "bg-oneops-charcoal", letters: "TL" }
            ].map((t, i) => (
              <motion.div whileHover={{ y: -5 }} key={i} className="bg-oneops-offwhite p-8 rounded-2xl border border-oneops-border flex flex-col">
                <div className="flex gap-1 mb-6 text-oneops-red">
                  {[1,2,3,4,5].map(star => <motion.div key={star} variants={drawVariants} initial="hidden" whileInView="visible" viewport={{ once: true }}><Star size={16} fill="currentColor" /></motion.div>)}
                </div>
                <p className="text-oneops-charcoal font-medium leading-relaxed text-sm mb-8 flex-1">"{t.text}"</p>
                <div className="flex items-center gap-4">
                  <div className={`w-10 h-10 rounded-full ${t.color} text-white flex items-center justify-center font-bold text-sm`}>
                    {t.letters}
                  </div>
                  <div>
                    <div className="font-bold text-sm">{t.author}</div>
                    <div className="text-[11px] text-oneops-text2 uppercase tracking-wider">{t.role}</div>
                  </div>
                </div>
              </motion.div>
            ))}
          </div>
        </div>
      </section>

      {/* PRICING */}
      <section className="py-24 bg-oneops-offwhite border-t border-oneops-border" id="oneops-pricing">
        <div className="max-w-[1180px] mx-auto px-8">
          <div className="text-center mb-16">
            <div className="font-heading text-xs font-bold tracking-widest uppercase text-oneops-rose mb-4">Pricing</div>
            <h2 className="font-heading text-3xl md:text-4xl text-oneops-charcoal font-light leading-tight mb-4">
              Simple pricing that<br />
              <b className="font-bold">scales with your team.</b>
            </h2>
            <p className="text-oneops-text2">All plans include a 14-day free trial. No credit card required.</p>
          </div>

          <div className="grid md:grid-cols-3 gap-8 items-center max-w-[1000px] mx-auto">
            {/* Starter */}
            <div className="bg-white p-8 rounded-3xl border border-oneops-border shadow-sm">
              <div className="font-heading text-xl font-bold mb-2">Starter</div>
              <div className="mb-4">
                <span className="text-4xl font-heading font-light">$49</span><span className="text-oneops-text2">/month</span>
              </div>
              <p className="text-sm text-oneops-text2 mb-8 h-10">For small teams getting started with AI governance.</p>
              
              <ul className="space-y-4 mb-8 text-sm">
                {['Up to 3 teams', '10 AI provider keys', '25 team members', 'Basic spend tracking', 'Email alerts'].map((f, i) => (
                  <li key={i} className="flex gap-3 items-center text-oneops-charcoal">
                    <Check size={16} className="text-oneops-red shrink-0" strokeWidth={3} /> {f}
                  </li>
                ))}
              </ul>
              <button className="w-full py-3 rounded-lg border-2 border-oneops-red text-oneops-red font-bold text-sm tracking-wider uppercase hover:bg-oneops-red hover:text-white transition-colors">Start free trial</button>
            </div>

            {/* Growth (Most Popular) */}
            <div className="bg-oneops-charcoal p-8 rounded-3xl border border-[#2A2030] shadow-2xl relative transform md:scale-105 z-10">
              <div className="absolute -top-4 left-1/2 -translate-x-1/2 bg-oneops-red text-white text-[10px] font-bold tracking-widest uppercase px-4 py-1.5 rounded-full shadow-lg">Most Popular</div>
              <div className="font-heading text-xl font-bold mb-2 text-white">Growth</div>
              <div className="mb-4 text-white">
                <span className="text-4xl font-heading font-light">$199</span><span className="text-[#F0E8E5]/50">/month</span>
              </div>
              <p className="text-sm text-[#F0E8E5]/70 mb-8 h-10">For growing companies managing AI across multiple departments.</p>
              
              <ul className="space-y-4 mb-8 text-sm text-[#F0E8E5]">
                {['Up to 10 teams', 'Unlimited API keys', '100 team members', 'Full analytics + budget alerts', 'Slack integration', 'Knowledge base', 'SSO (Google, Microsoft)'].map((f, i) => (
                  <li key={i} className="flex gap-3 items-center">
                    <Check size={16} className="text-oneops-rose shrink-0" strokeWidth={3} /> {f}
                  </li>
                ))}
              </ul>
              <button className="w-full py-3 rounded-lg bg-oneops-red text-white font-bold text-sm tracking-wider uppercase hover:bg-oneops-red-deep transition-colors shadow-lg">Start free trial</button>
            </div>

            {/* Enterprise */}
            <div className="bg-white p-8 rounded-3xl border border-oneops-border shadow-sm">
              <div className="font-heading text-xl font-bold mb-2">Enterprise</div>
              <div className="mb-4">
                <span className="text-4xl font-heading font-light">Custom</span>
              </div>
              <p className="text-sm text-oneops-text2 mb-8 h-10">For large organizations with complex compliance needs.</p>
              
              <ul className="space-y-4 mb-8 text-sm">
                {['Unlimited teams & members', 'SAML/SCIM SSO', 'SOC 2 Type II + HIPAA', 'Private cloud / VPC deploy', 'HRIS sync + finance export', 'Dedicated success manager'].map((f, i) => (
                  <li key={i} className="flex gap-3 items-center text-oneops-charcoal">
                    <Check size={16} className="text-oneops-red shrink-0" strokeWidth={3} /> {f}
                  </li>
                ))}
              </ul>
              <button className="w-full py-3 rounded-lg border-2 border-oneops-charcoal text-oneops-charcoal font-bold text-sm tracking-wider uppercase hover:bg-oneops-charcoal hover:text-white transition-colors">Book a demo</button>
            </div>
          </div>
        </div>
      </section>

      {/* FAQ */}
      <section className="py-24 bg-white" id="oneops-faq">
        <div className="max-w-[800px] mx-auto px-8">
          <div className="text-center mb-16">
            <div className="font-heading text-xs font-bold tracking-widest uppercase text-oneops-rose mb-4">FAQ</div>
            <h2 className="font-heading text-3xl md:text-4xl text-oneops-charcoal font-light leading-tight">
              Frequently Asked<br /><b className="font-bold">Questions</b>
            </h2>
          </div>

          <div className="space-y-4">
            {[
              { q: 'What is OneOps?', a: 'OneOps is an enterprise AI governance platform that helps organizations discover, govern, optimize, and securely manage their AI ecosystem (LLMs or AI tools) such as OpenAI, Claude, Amazon Bedrock, etc. from a single dashboard.' },
              { q: 'Why does my organization need an LLM observability tool like OneOps?', a: 'As AI adoption grows, employees often use multiple AI tools without centralized oversight, creating security, compliance, and cost challenges. OneOps helps organizations discover all AI tools used across the enterprise, govern AI access with centralized policies, monitor AI usage and spending, and secure API keys.' },
              { q: 'Which AI tools and LLM providers does OneOps support?', a: 'OneOps supports integration with leading LLM providers and AI tools such as OpenAI, Anthropic Claude, Google Gemini, Amazon Bedrock, Groq, and Mistral AI.' },
              { q: 'Can OneOps help organizations enforce secure AI usage policies?', a: 'Yes. OneOps enables organizations to enforce AI governance policies across users, teams, and AI providers. Its built-in AI guardrails help detect sensitive information—including PII—before it is shared with AI models.' },
            ].map((faq, i) => (
              <div key={i} className="border border-oneops-border rounded-xl overflow-hidden bg-oneops-offwhite/50">
                <button 
                  onClick={() => toggleFaq(i)}
                  className="w-full flex justify-between items-center p-6 text-left font-bold text-lg hover:bg-oneops-offwhite transition-colors"
                >
                  {faq.q}
                  <motion.div animate={{ rotate: openFaq === i ? 180 : 0 }} className="text-oneops-red shrink-0 ml-4">
                    <ChevronDown size={20} />
                  </motion.div>
                </button>
                <AnimatePresence>
                  {openFaq === i && (
                    <motion.div 
                      initial={{ height: 0, opacity: 0 }} animate={{ height: 'auto', opacity: 1 }} exit={{ height: 0, opacity: 0 }}
                      className="overflow-hidden"
                    >
                      <div className="p-6 pt-0 text-oneops-text2 leading-relaxed">
                        {faq.a}
                      </div>
                    </motion.div>
                  )}
                </AnimatePresence>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* BOTTOM CTA */}
      <section className="relative py-32 bg-oneops-charcoal2 overflow-hidden flex justify-center text-center">
        {/* Animated Background Gradients */}
        <motion.div 
          animate={{ scale: [1, 1.2, 1], opacity: [0.3, 0.5, 0.3] }} transition={{ duration: 10, repeat: Infinity, ease: "linear" }}
          className="absolute -top-40 -right-40 w-[600px] h-[600px] bg-oneops-red/20 rounded-full blur-[100px]" 
        />
        <motion.div 
          animate={{ scale: [1, 1.5, 1], opacity: [0.2, 0.4, 0.2] }} transition={{ duration: 15, repeat: Infinity, ease: "linear" }}
          className="absolute -bottom-40 -left-40 w-[500px] h-[500px] bg-oneops-rose/20 rounded-full blur-[100px]" 
        />
        
        <div className="relative z-10 max-w-[800px] px-8">
          <h2 className="font-heading text-4xl md:text-5xl text-[#F0E8E5] font-light leading-tight mb-6">
            Stop managing AI access<br />
            <strong className="font-extrabold text-oneops-rose">in Slack.</strong>
          </h2>
          <p className="text-lg font-light text-[#F0E8E5]/60 mb-10 max-w-[600px] mx-auto leading-relaxed">
            OneOps gives your enterprise the visibility, control, and AI governance layer that your AI stack has been missing &ndash; from day one.
          </p>
          <div className="flex flex-col sm:flex-row items-center justify-center gap-4">
            <button className="font-heading text-sm font-bold tracking-widest uppercase text-white bg-oneops-red py-4 px-10 rounded-md inline-flex items-center gap-2 hover:bg-oneops-red-deep transition-all w-full sm:w-auto justify-center">
              Book a demo
              <ArrowRight size={16} strokeWidth={2.5} />
            </button>
            <button className="font-heading text-sm font-bold tracking-widest uppercase text-[#F0E8E5] border border-[#F0E8E5]/20 hover:bg-white/5 py-4 px-10 rounded-md transition-all w-full sm:w-auto justify-center">
              Start free trial
            </button>
          </div>
        </div>
      </section>

    </div>
  );
};

export default Home;
