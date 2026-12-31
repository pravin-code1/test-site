import fs from 'fs';
import path from 'path';

function convertToPhp(tsxPath, phpPath, isFeature = false) {
    let content = fs.readFileSync(tsxPath, 'utf8');

    // Remove imports
    content = content.replace(/import .* from '.*';\n/g, '');
    
    // Remove component declaration
    content = content.replace(/const [A-Za-z]+: React\.FC = \(\) => {[\s\S]*?return \(/, '');
    
    // Remove final closing tags
    content = content.replace(/\);\n};\n+export default [A-Za-z]+;/g, '');

    // Replace className with class
    content = content.replace(/className=/g, 'class=');

    // Replace htmlFor with for
    content = content.replace(/htmlFor=/g, 'for=');

    // Replace JSX comments
    content = content.replace(/\{\/\*/g, '<!--');
    content = content.replace(/\*\/\}/g, '-->');

    // Replace Framer Motion
    content = content.replace(/<motion\.div[^>]*initial=[^>]*>/g, '<div class="reveal-on-scroll opacity-0 translate-y-8 transition-all duration-700 ease-out">');
    content = content.replace(/<motion\.h1[^>]*initial=[^>]*>/g, '<h1 class="reveal-on-scroll opacity-0 translate-y-8 transition-all duration-700 ease-out">');
    content = content.replace(/<motion\.h2[^>]*initial=[^>]*>/g, '<h2 class="reveal-on-scroll opacity-0 translate-y-8 transition-all duration-700 ease-out">');
    content = content.replace(/<motion\.h3[^>]*initial=[^>]*>/g, '<h3 class="reveal-on-scroll opacity-0 translate-y-8 transition-all duration-700 ease-out">');
    content = content.replace(/<motion\.p[^>]*initial=[^>]*>/g, '<p class="reveal-on-scroll opacity-0 translate-y-8 transition-all duration-700 ease-out">');
    content = content.replace(/<motion\.svg[^>]*>/g, '<svg class="absolute inset-0 w-full h-full text-oneops-rose/50" viewBox="0 0 100 100">');
    content = content.replace(/<motion\.circle[^>]*>/g, '<circle class="draw-on-scroll transition-all duration-[1.5s] ease-out" cx="50" cy="50" r="48" fill="none" stroke="currentColor" stroke-width="2" style="stroke-dasharray: 300; stroke-dashoffset: 300;" />');
    
    content = content.replace(/<\/motion\.[a-z0-9]+>/g, (match) => {
        return match.replace('motion.', '');
    });

    // Handle React JS variables (basic)
    content = content.replace(/style=\{\{([^}]+)\}\}/g, (match, p1) => {
        return `style="${p1.replace(/['"]/g, '').replace(/,/g, ';').replace(/([A-Z])/g, '-$1').toLowerCase()}"`;
    });

    content = content.replace(/\{([^}]+)\}/g, (match, p1) => {
        // if it's a simple variable, just print it?
        // this is risky. Let's just remove the curly braces if it's a simple string.
        if (p1.startsWith("'") || p1.startsWith('"') || p1.startsWith("`")) {
            return p1.replace(/['"`]/g, '');
        }
        return match;
    });

    // Add PHP header
    const phpHeader = `<?php\n/**\n * Template File\n */\nif ( ! defined( 'ABSPATH' ) ) { exit; }\n?>\n`;

    fs.writeFileSync(phpPath, phpHeader + content.trim());
    console.log(`Converted ${tsxPath} to ${phpPath}`);
}

convertToPhp('./src/pages/Home.tsx', '../oneops-v2-native/templates/landing-page.php');
convertToPhp('./src/pages/AiCostFeature.tsx', '../oneops-v2-native/templates/feature-page.php', true);
