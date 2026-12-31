import React from 'react';
import { Link } from 'react-router-dom';

const Footer: React.FC = () => {
  return (
    <footer className="bg-oneops-charcoal2 text-white/50 py-12 border-t border-white/5">
      <div className="max-w-[1180px] mx-auto px-8 grid grid-cols-1 md:grid-cols-4 gap-8">
        <div className="col-span-1 md:col-span-2">
          <Link to="/" className="flex items-center gap-2 mb-4">
            <span className="font-heading font-light tracking-[2px] text-xl text-oneops-offwhite">
              ONE<b className="font-bold text-oneops-rose">OPS</b>
            </span>
          </Link>
          <p className="text-sm max-w-sm">
            Enterprise AI Operations Platform. Manage keys, track spend, enforce budgets, and govern access across every AI model.
          </p>
        </div>
        <div>
          <h4 className="text-white font-medium mb-4 text-sm">Product</h4>
          <ul className="flex flex-col gap-2 text-sm">
            <li><Link to="/" className="hover:text-white transition-colors">Platform Overview</Link></li>
            <li><Link to="/ai-cost" className="hover:text-white transition-colors">Cost Management</Link></li>
            <li><a href="#" className="hover:text-white transition-colors">Access Governance</a></li>
            <li><a href="#" className="hover:text-white transition-colors">Security</a></li>
          </ul>
        </div>
        <div>
          <h4 className="text-white font-medium mb-4 text-sm">Company</h4>
          <ul className="flex flex-col gap-2 text-sm">
            <li><a href="#" className="hover:text-white transition-colors">About Us</a></li>
            <li><a href="#" className="hover:text-white transition-colors">Blog</a></li>
            <li><a href="#" className="hover:text-white transition-colors">Contact</a></li>
          </ul>
        </div>
      </div>
      <div className="max-w-[1180px] mx-auto px-8 mt-12 pt-8 border-t border-white/5 text-xs text-center md:text-left flex flex-col md:flex-row justify-between">
        <p>&copy; {new Date().getFullYear()} OneOps. All rights reserved.</p>
        <div className="flex gap-4 mt-4 md:mt-0">
          <a href="#" className="hover:text-white">Privacy Policy</a>
          <a href="#" className="hover:text-white">Terms of Service</a>
        </div>
      </div>
    </footer>
  );
};

export default Footer;
