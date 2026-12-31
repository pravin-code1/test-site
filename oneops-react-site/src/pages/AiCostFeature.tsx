import React, { useState } from 'react';
import { motion, AnimatePresence } from 'framer-motion';
import { ArrowRight, TrendingUp, ShieldAlert, BarChart3, Users, Network, Maximize, Target, Activity, AlertTriangle, ArrowRightCircle } from 'lucide-react';

const AiCostFeature: React.FC = () => {
  const [activeTab, setActiveTab] = useState('spend');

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
              AI Cost Management
            </motion.div>
            
            <motion.h1 
              initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.6, delay: 0.1 }}
              className="font-heading text-4xl md:text-5xl lg:text-6xl font-light text-[#F0E8E5] tracking-tight leading-[1.08] mb-6"
            >
              Total control over<br />
              <strong className="font-extrabold text-oneops-rose block">total AI spend.</strong>
            </motion.h1>
            
            <motion.p 
              initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.6, delay: 0.2 }}
              className="text-[17px] font-light text-[#F0E8E5]/55 max-w-[480px] leading-[1.75] mb-10"
            >
              OneOps simplifies AI Cost Management with one dashboard to track spend across providers, catch budget overruns, and uncover hidden waste across your AI stack.
            </motion.p>
            
            <motion.div 
              initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.6, delay: 0.3 }}
              className="flex items-center gap-4 flex-wrap"
            >
              <button className="font-heading text-xs font-bold tracking-widest uppercase text-white bg-oneops-red py-3.5 px-8 rounded-md inline-flex items-center gap-2 hover:bg-oneops-red-deep hover:-translate-y-[1px] transition-all">
                Book a Demo
                <ArrowRight size={14} strokeWidth={2.5} />
              </button>
              <a href="#problem-section" className="font-heading text-xs font-semibold tracking-widest uppercase text-[#F0E8E5]/70 py-3.5 px-7 rounded-md border border-[#F0E8E5]/15 inline-flex items-center gap-2 hover:border-[#F0E8E5]/40 hover:text-[#F0E8E5] transition-all">
                See How it Works
              </a>
            </motion.div>
          </div>
          
          {/* Cost Widget Mockup */}
          <motion.div 
            initial={{ opacity: 0, scale: 0.95 }} animate={{ opacity: 1, scale: 1 }} transition={{ duration: 0.8, delay: 0.3 }}
            className="hidden lg:block relative perspective-1000"
          >
            <div className="bg-[#1E1820]/60 backdrop-blur-xl rounded-[20px] border border-white/10 p-8 shadow-[0_40px_80px_rgba(0,0,0,0.5)] transform rotate-y-[-5deg] rotate-x-[5deg]">
              
              <div className="flex justify-between items-center mb-8">
                <div className="font-heading text-[11px] font-bold tracking-[0.1em] text-[#F0E8E5]/50 uppercase">AI SPEND ANALYTICS</div>
                <div className="text-[11px] text-[#F0E8E5]/30 bg-white/5 px-3 py-1 rounded-full">This Month</div>
              </div>

              <div className="mb-8">
                <div className="text-xs text-[#F0E8E5]/50 mb-2">Total AI Spend</div>
                <div className="font-heading text-6xl font-light text-[#F0E8E5] leading-none tracking-tight mb-3">
                  $14,850<span className="text-2xl text-[#F0E8E5]/30">.00</span>
                </div>
                <div className="inline-flex items-center gap-1.5 bg-oneops-red/15 text-oneops-rose px-2.5 py-1 rounded-md text-[11px] font-semibold">
                  <TrendingUp size={12} strokeWidth={3} />
                  +24% vs last month
                </div>
              </div>

              <div className="flex flex-col gap-4 mb-8">
                {[
                  { name: 'OpenAI', amt: '$8,500', pct: '57%', color: 'bg-[#C23B2E]' },
                  { name: 'Anthropic', amt: '$4,100', pct: '28%', color: 'bg-[#D4857A]' },
                  { name: 'Google Vertex', amt: '$2,250', pct: '15%', color: 'bg-[#7A5C6E]' }
                ].map((item, i) => (
                  <div key={item.name} className="flex flex-col gap-1.5">
                    <div className="flex justify-between text-xs text-[#F0E8E5]/70">
                      <span>{item.name}</span>
                      <span className="font-heading font-semibold text-[#F0E8E5]">{item.amt}</span>
                    </div>
                    <div className="h-1.5 bg-white/5 rounded-full overflow-hidden">
                      <motion.div initial={{ width: 0 }} animate={{ width: item.pct }} transition={{ duration: 1, delay: 1 + (i*0.2) }} className={`h-full rounded-full ${item.color}`} />
                    </div>
                  </div>
                ))}
              </div>

              <div className="bg-oneops-red/10 border border-oneops-red/20 p-4 rounded-xl flex items-start gap-3">
                <ShieldAlert size={16} className="text-oneops-red shrink-0 mt-0.5" />
                <div className="text-xs text-[#F0E8E5]/80 leading-relaxed">
                  <strong className="text-[#F0E8E5]">Q3 Budget Warning:</strong> 95% consumed. Overrun imminent across 2 teams.
                </div>
              </div>

            </div>
          </motion.div>
        </div>
      </section>

      {/* THE PROBLEM */}
      <section id="problem-section" className="py-24 bg-white border-b border-oneops-border">
        <div className="max-w-[1180px] mx-auto px-8">
          <div className="text-center mb-16">
            <motion.div initial={{ opacity: 0, y: 20 }} whileInView={{ opacity: 1, y: 0 }} viewport={{ once: true }} className="font-heading text-xs font-bold tracking-widest uppercase text-oneops-rose mb-4">The Problem</motion.div>
            <motion.h2 initial={{ opacity: 0, y: 20 }} whileInView={{ opacity: 1, y: 0 }} viewport={{ once: true }} transition={{ delay: 0.1 }} className="font-heading text-3xl md:text-4xl text-oneops-charcoal font-light leading-tight mb-4">
              Nobody's watching the AI bill until it's <b className="font-bold text-oneops-charcoal">too big to ignore.</b>
            </motion.h2>
            <motion.p initial={{ opacity: 0, y: 20 }} whileInView={{ opacity: 1, y: 0 }} viewport={{ once: true }} transition={{ delay: 0.2 }} className="text-oneops-text2 max-w-[700px] mx-auto leading-relaxed">
              Different teams use different AI tools and AI providers, and each one has its own bill. No one adds it all up &mdash; until the finance team gets a surprise invoice and has to figure out where it came from.
            </motion.p>
          </div>
          
          <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
            <motion.div initial={{ opacity: 0, y: 20 }} whileInView={{ opacity: 1, y: 0 }} viewport={{ once: true }} transition={{ delay: 0.1 }} className="bg-oneops-offwhite p-8 rounded-2xl border border-oneops-border shadow-sm">
              <div className="w-12 h-12 rounded-xl bg-oneops-red/10 flex items-center justify-center text-oneops-red mb-6">
                <ShieldAlert size={24} />
              </div>
              <h3 className="font-heading text-xl font-bold mb-4">No one owns the total</h3>
              <p className="text-oneops-text2 leading-relaxed text-sm">Every team pays for its own AI tools separately. There's no single number anyone can point to.</p>
            </motion.div>
            
            <motion.div initial={{ opacity: 0, y: 20 }} whileInView={{ opacity: 1, y: 0 }} viewport={{ once: true }} transition={{ delay: 0.2 }} className="bg-oneops-offwhite p-8 rounded-2xl border border-oneops-border shadow-sm">
              <div className="w-12 h-12 rounded-xl bg-oneops-red/10 flex items-center justify-center text-oneops-red mb-6">
                <Activity size={24} />
              </div>
              <h3 className="font-heading text-xl font-bold mb-4">Problems show up too late</h3>
              <p className="text-oneops-text2 leading-relaxed text-sm">Most teams only find out they've overspent when the bill arrives, not before.</p>
            </motion.div>
            
            <motion.div initial={{ opacity: 0, y: 20 }} whileInView={{ opacity: 1, y: 0 }} viewport={{ once: true }} transition={{ delay: 0.3 }} className="bg-oneops-offwhite p-8 rounded-2xl border border-oneops-border shadow-sm">
              <div className="w-12 h-12 rounded-xl bg-oneops-red/10 flex items-center justify-center text-oneops-red mb-6">
                <Target size={24} />
              </div>
              <h3 className="font-heading text-xl font-bold mb-4">AI usage is hard to track</h3>
              <p className="text-oneops-text2 leading-relaxed text-sm">With teams using different tools, understanding who is spending what can be difficult. Token usage and consumption remain scattered across providers.</p>
            </motion.div>
          </div>
        </div>
      </section>

      {/* CAPABILITIES / TABS */}
      <section className="py-24 bg-oneops-charcoal text-white relative border-b border-[#2A2030]">
        <div className="max-w-[1180px] mx-auto px-8">
          
          <div className="text-center mb-16">
            <motion.div initial={{ opacity: 0, y: 20 }} whileInView={{ opacity: 1, y: 0 }} viewport={{ once: true }} className="font-heading text-xs font-bold tracking-widest uppercase text-oneops-rose mb-4">What you can do with AI Cost Management</motion.div>
            <motion.h2 initial={{ opacity: 0, y: 20 }} whileInView={{ opacity: 1, y: 0 }} viewport={{ once: true }} transition={{ delay: 0.1 }} className="font-heading text-3xl md:text-4xl text-[#F0E8E5] font-light leading-tight mb-4">
              Turn AI spend into an everyday practice,<br /> <b className="font-bold text-[#F0E8E5]">not a monthly surprise.</b>
            </motion.h2>
            <motion.p initial={{ opacity: 0, y: 20 }} whileInView={{ opacity: 1, y: 0 }} viewport={{ once: true }} transition={{ delay: 0.2 }} className="text-[#F0E8E5]/60 max-w-[600px] mx-auto leading-relaxed">
              Five capabilities, one platform &mdash; from first dashboard view to enforced budget.
            </motion.p>
          </div>

          <motion.div initial={{ opacity: 0, y: 20 }} whileInView={{ opacity: 1, y: 0 }} viewport={{ once: true }} transition={{ delay: 0.3 }} className="flex overflow-x-auto pb-4 mb-8 justify-start lg:justify-center border-b border-white/10 hide-scrollbar gap-8">
            {[
              { id: 'spend', label: 'AI Spend Management' },
              { id: 'usage', label: 'AI Usage Analytics' },
              { id: 'budget', label: 'AI Budget Management' },
              { id: 'optimize', label: 'AI Cost Optimization' }
            ].map(tab => (
              <button 
                key={tab.id}
                onClick={() => setActiveTab(tab.id)}
                className={`pb-4 whitespace-nowrap font-heading text-sm font-bold tracking-widest uppercase transition-colors relative ${activeTab === tab.id ? 'text-oneops-rose' : 'text-[#F0E8E5]/40 hover:text-[#F0E8E5]/80'}`}
              >
                {tab.label}
                {activeTab === tab.id && (
                  <motion.div layoutId="activeTabLine" className="absolute bottom-0 left-0 right-0 h-0.5 bg-oneops-rose" />
                )}
              </button>
            ))}
          </motion.div>

          <div className="bg-[#1E1820] border border-[#2A2030] rounded-2xl p-8 lg:p-12 shadow-2xl relative overflow-hidden min-h-[400px]">
            <AnimatePresence mode="wait">
              {activeTab === 'spend' && (
                <motion.div key="spend" initial={{ opacity: 0, y: 10 }} animate={{ opacity: 1, y: 0 }} exit={{ opacity: 0, y: -10 }} transition={{ duration: 0.3 }} className="grid lg:grid-cols-2 gap-12 items-center">
                  <div>
                    <div className="text-oneops-rose font-heading font-bold text-sm tracking-widest uppercase mb-4">01</div>
                    <h3 className="font-heading text-3xl text-white font-light mb-6">Track AI spending with smarter AI Spend Management</h3>
                    <p className="text-white/60 leading-relaxed">OneOps gives you a centralized view of spending across providers, models, teams, and applications, making it easier to understand where your AI budget is going.</p>
                  </div>
                  <div className="bg-[#2A2230] p-6 rounded-xl border border-white/5">
                    <div className="space-y-4">
                      {[
                        { name: 'OpenAI', w: '72%', color: 'bg-[#C23B2E]', amt: '$4,120' },
                        { name: 'Claude', w: '58%', color: 'bg-[#D4857A]', amt: '$3,340' },
                        { name: 'Gemini', w: '31%', color: 'bg-[#7A5C6E]', amt: '$1,780' },
                        { name: 'Bedrock', w: '24%', color: 'bg-[#4CAF78]', amt: '$1,340' },
                        { name: 'Azure', w: '19%', color: 'bg-[#E88A4A]', amt: '$1,105' },
                      ].map((item, i) => (
                        <div key={item.name} className={`flex items-center gap-3 ${i !== 0 ? 'pt-4 border-t border-white/5' : ''}`}>
                          <div className="w-[60px] text-xs text-white/70">{item.name}</div>
                          <div className="flex-1 h-1.5 bg-white/5 rounded-full overflow-hidden">
                            <motion.div initial={{ width: 0 }} animate={{ width: item.w }} transition={{ duration: 1, delay: i * 0.1 }} className={`h-full rounded-full ${item.color}`} />
                          </div>
                          <div className="w-[50px] text-right text-xs font-semibold text-white/90">{item.amt}</div>
                        </div>
                      ))}
                    </div>
                  </div>
                </motion.div>
              )}

              {activeTab === 'usage' && (
                <motion.div key="usage" initial={{ opacity: 0, y: 10 }} animate={{ opacity: 1, y: 0 }} exit={{ opacity: 0, y: -10 }} transition={{ duration: 0.3 }} className="grid lg:grid-cols-2 gap-12 items-center">
                  <div>
                    <div className="text-oneops-rose font-heading font-bold text-sm tracking-widest uppercase mb-4">02</div>
                    <h3 className="font-heading text-3xl text-white font-light mb-6">Gain Better Control with AI Usage Analytics</h3>
                    <p className="text-white/60 leading-relaxed">A dashboard tells you the number went up. OneOps tells you why &mdash; broken down to the dimension that actually explains it and helps to control it.</p>
                  </div>
                  <div className="bg-[#2A2230] p-6 rounded-xl border border-white/5 flex flex-wrap gap-3 justify-center items-center min-h-[250px]">
                    {['Team', 'User', 'Application', 'API key', 'Provider', 'Model', 'Project'].map((chip, i) => (
                      <motion.span 
                        key={chip} 
                        initial={{ opacity: 0, scale: 0.8 }} animate={{ opacity: 1, scale: 1 }} transition={{ delay: i * 0.1 }}
                        className="bg-white/5 border border-white/10 text-white/80 px-4 py-2 rounded-full text-sm font-medium shadow-sm hover:bg-white/10 hover:border-oneops-rose transition-colors cursor-pointer"
                      >
                        {chip}
                      </motion.span>
                    ))}
                  </div>
                </motion.div>
              )}

              {activeTab === 'budget' && (
                <motion.div key="budget" initial={{ opacity: 0, y: 10 }} animate={{ opacity: 1, y: 0 }} exit={{ opacity: 0, y: -10 }} transition={{ duration: 0.3 }} className="grid lg:grid-cols-2 gap-12 items-center">
                  <div>
                    <div className="text-oneops-rose font-heading font-bold text-sm tracking-widest uppercase mb-4">03</div>
                    <h3 className="font-heading text-3xl text-white font-light mb-6">AI Budget Management</h3>
                    <p className="text-white/60 leading-relaxed">Budget overruns are rarely dramatic &mdash; they're a slow drift nobody notices until the invoice arrives. Set thresholds by team, department, project, or provider.</p>
                  </div>
                  <div className="flex flex-col justify-center items-center min-h-[250px] w-full">
                    <div className="w-full max-w-[400px] bg-[#2A2230] p-5 rounded-xl border border-white/5 mb-4">
                      <div className="flex justify-between items-center mb-3 text-sm">
                        <span className="text-white/80 font-medium">Marketing &middot; Claude budget</span>
                        <span className="text-amber-400 font-bold font-heading">82% used</span>
                      </div>
                      <div className="h-2 bg-white/10 rounded-full overflow-hidden mb-3">
                        <motion.div initial={{ width: 0 }} animate={{ width: '82%' }} transition={{ duration: 1 }} className="h-full bg-amber-500 rounded-full" />
                      </div>
                      <div className="text-[11px] text-white/40 uppercase tracking-widest font-semibold text-right">9 days left in cycle</div>
                    </div>
                    
                    <motion.div initial={{ opacity: 0, y: 10 }} animate={{ opacity: 1, y: 0 }} transition={{ delay: 0.8 }} className="w-full max-w-[400px] bg-oneops-red/10 border border-oneops-red/20 p-4 rounded-xl flex items-start gap-3">
                      <AlertTriangle size={16} className="text-oneops-red shrink-0 mt-0.5" />
                      <div className="text-xs text-oneops-rose leading-relaxed font-medium">
                        Projected to exceed budget in 6 days at current burn rate
                      </div>
                    </motion.div>
                  </div>
                </motion.div>
              )}

              {activeTab === 'optimize' && (
                <motion.div key="optimize" initial={{ opacity: 0, y: 10 }} animate={{ opacity: 1, y: 0 }} exit={{ opacity: 0, y: -10 }} transition={{ duration: 0.3 }} className="grid lg:grid-cols-2 gap-12 items-center">
                  <div>
                    <div className="text-oneops-rose font-heading font-bold text-sm tracking-widest uppercase mb-4">04</div>
                    <h3 className="font-heading text-3xl text-white font-light mb-6">Drive Smarter AI Cost Optimization</h3>
                    <p className="text-white/60 leading-relaxed">The better move is to spend what you're already spending more precisely. OneOps surfaces where to start.</p>
                  </div>
                  <div className="w-full flex justify-center min-h-[250px]">
                    <div className="grid grid-cols-2 gap-4 w-full max-w-[400px]">
                      <motion.div initial={{ opacity: 0, y: 10 }} animate={{ opacity: 1, y: 0 }} transition={{ delay: 0.1 }} className="bg-[#2A2230] border border-white/5 p-4 rounded-xl flex flex-col gap-2 hover:bg-white/5 transition-colors cursor-pointer">
                        <span className="text-oneops-rose font-bold">→</span>
                        <span className="text-sm text-white/80 font-medium">Compare provider cost</span>
                      </motion.div>
                      <motion.div initial={{ opacity: 0, y: 10 }} animate={{ opacity: 1, y: 0 }} transition={{ delay: 0.2 }} className="bg-[#2A2230] border border-white/5 p-4 rounded-xl flex flex-col gap-2 hover:bg-white/5 transition-colors cursor-pointer">
                        <span className="text-oneops-rose font-bold">→</span>
                        <span className="text-sm text-white/80 font-medium">Find underutilized usage</span>
                      </motion.div>
                      <motion.div initial={{ opacity: 0, y: 10 }} animate={{ opacity: 1, y: 0 }} transition={{ delay: 0.3 }} className="col-span-2 bg-[#2A2230] border border-white/5 p-4 rounded-xl flex flex-col gap-2 hover:bg-white/5 transition-colors cursor-pointer">
                        <span className="text-oneops-rose font-bold">→</span>
                        <span className="text-sm text-white/80 font-medium">Trim token consumption</span>
                      </motion.div>
                    </div>
                  </div>
                </motion.div>
              )}
            </AnimatePresence>
          </div>

        </div>
      </section>

      {/* BOTTOM CTA */}
      <section className="py-24 bg-oneops-red text-center relative overflow-hidden">
        <motion.div animate={{ scale: [1, 1.2, 1], opacity: [0.1, 0.2, 0.1] }} transition={{ duration: 8, repeat: Infinity, ease: "linear" }} className="absolute -top-20 -right-20 w-[400px] h-[400px] bg-white rounded-full blur-[80px]" />
        
        <div className="max-w-[800px] mx-auto px-8 relative z-10">
          <motion.h2 initial={{ opacity: 0, y: 20 }} whileInView={{ opacity: 1, y: 0 }} viewport={{ once: true }} className="font-heading text-3xl md:text-5xl text-white font-light leading-tight mb-6">
            Stop finding out about AI spend<br /> <b className="font-bold">from the invoice.</b>
          </motion.h2>
          <motion.p initial={{ opacity: 0, y: 20 }} whileInView={{ opacity: 1, y: 0 }} viewport={{ once: true }} transition={{ delay: 0.1 }} className="text-white/80 text-lg mb-10 leading-relaxed max-w-[600px] mx-auto">
            Connect your accounts and see your real spend breakdown easily and get visibility before costs get out of hand.
          </motion.p>
          <motion.button initial={{ opacity: 0, y: 20 }} whileInView={{ opacity: 1, y: 0 }} viewport={{ once: true }} transition={{ delay: 0.2 }} className="font-heading text-sm font-bold tracking-widest uppercase text-oneops-red bg-white py-4 px-10 rounded-md inline-flex items-center justify-center gap-2 hover:bg-oneops-offwhite transition-all w-full sm:w-auto shadow-xl">
            Book a Demo
          </motion.button>
        </div>
      </section>

    </div>
  );
};

export default AiCostFeature;
