import React, { useState, useEffect } from 'react';
import { Link, useLocation } from 'react-router-dom';
import { Menu, X } from 'lucide-react';

const Navbar: React.FC = () => {
  const [isScrolled, setIsScrolled] = useState(false);
  const [isMenuOpen, setIsMenuOpen] = useState(false);
  const location = useLocation();

  useEffect(() => {
    const handleScroll = () => {
      setIsScrolled(window.scrollY > 20);
    };
    window.addEventListener('scroll', handleScroll);
    return () => window.removeEventListener('scroll', handleScroll);
  }, []);

  const isDark = location.pathname === '/' || location.pathname === '/ai-cost'; // Hero sections are dark

  return (
    <nav className={`fixed w-full z-50 transition-all duration-300 ${isScrolled ? 'bg-oneops-charcoal2/90 backdrop-blur-md shadow-lg py-3 border-b border-white/5' : 'bg-transparent py-5'}`}>
      <div className="max-w-[1180px] mx-auto px-8 flex justify-between items-center">
        <Link to="/" className="flex items-center gap-2 z-50">
          <span className={`font-heading font-light tracking-[2px] text-xl ${isScrolled || isDark ? 'text-oneops-offwhite' : 'text-oneops-charcoal'}`}>
            ONE<b className="font-bold text-oneops-rose">OPS</b>
          </span>
        </Link>

        {/* Desktop Nav */}
        <div className="hidden md:flex items-center gap-8">
          <Link to="/" className={`font-medium text-sm transition-colors ${isScrolled || isDark ? 'text-white/70 hover:text-white' : 'text-oneops-charcoal/70 hover:text-oneops-charcoal'}`}>
            Platform
          </Link>
          <Link to="/ai-cost" className={`font-medium text-sm transition-colors ${isScrolled || isDark ? 'text-white/70 hover:text-white' : 'text-oneops-charcoal/70 hover:text-oneops-charcoal'}`}>
            AI Cost Management
          </Link>
          <button className="font-heading text-xs font-bold tracking-widest uppercase bg-oneops-red hover:bg-oneops-red-deep text-white py-2.5 px-6 rounded-md transition-colors">
            Book a Demo
          </button>
        </div>

        {/* Mobile Toggle */}
        <button 
          className="md:hidden z-50 text-white" 
          onClick={() => setIsMenuOpen(!isMenuOpen)}
        >
          {isMenuOpen ? <X size={24} /> : <Menu size={24} className={isScrolled || isDark ? 'text-white' : 'text-oneops-charcoal'} />}
        </button>

        {/* Mobile Menu */}
        {isMenuOpen && (
          <div className="fixed inset-0 bg-oneops-charcoal2 pt-24 px-8 flex flex-col gap-6 md:hidden">
            <Link to="/" onClick={() => setIsMenuOpen(false)} className="text-white text-xl font-medium border-b border-white/10 pb-4">Platform</Link>
            <Link to="/ai-cost" onClick={() => setIsMenuOpen(false)} className="text-white text-xl font-medium border-b border-white/10 pb-4">AI Cost Management</Link>
            <button className="font-heading text-sm font-bold tracking-widest uppercase bg-oneops-red text-white py-4 rounded-md mt-4">
              Book a Demo
            </button>
          </div>
        )}
      </div>
    </nav>
  );
};

export default Navbar;
