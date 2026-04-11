import fs from 'fs';
import path from 'path';

function walk(dir) {
    let results = [];
    const list = fs.readdirSync(dir);
    list.forEach(file => {
        const filePath = path.join(dir, file);
        const stat = fs.statSync(filePath);
        if (stat && stat.isDirectory()) {
            results = results.concat(walk(filePath));
        } else {
            if (filePath.endsWith('.blade.php')) results.push(filePath);
        }
    });
    return results;
}

const files = walk('resources/views');

const styleRegex = /<style>[\s\S]*?<\/style>/i;

const newStyle = `<style>
        body { 
            background-color: #FAFAFA; 
            color: #111827; 
            font-family: 'Outfit', sans-serif; 
            -webkit-font-smoothing: antialiased;
        }
        
        /* Clean panels instead of heavy acrylic */
        .acrylic, .glass-table-container, .acrylic-panel, .acrylic-card {
            background: #FFFFFF;
            border: 1px solid #E5E7EB;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease;
            border-radius: 0.25rem;
        }
        .acrylic:hover, .acrylic-card:hover {
            border-color: #7ED956;
            box-shadow: 0 4px 12px rgba(126, 217, 86, 0.1);
            transform: translateY(-2px);
        }
        
        .nav-acrylic {
            background: rgba(255, 255, 255, 0.98);
            border-bottom: 1px solid #E5E7EB;
        }
        
        .grid-bg {
            position: relative;
            background: #F9FAFB;
            border: 1px solid #E5E7EB;
            border-radius: 0.25rem;
        }
        .grid-bg::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-image: radial-gradient(#D1D5DB 1px, transparent 1px);
            background-size: 20px 20px;
            pointer-events: none;
            z-index: 0;
            opacity: 0.5;
        }
        .grid-bg > * { position: relative; z-index: 1; }
        
        .btn {
            padding: 0.5rem 1rem;
            border-radius: 0.125rem; /* Sharp rounded-sm */
            font-weight: 600;
            font-size: 0.85rem;
            border: 1px solid #E5E7EB;
            background: #ffffff;
            color: #111827;
            transition: all 0.15s ease;
            cursor: pointer;
            box-shadow: 0 1px 2px rgba(0,0,0,0.02);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .btn:hover { 
            background: #F3F4F6; 
            border-color: #D1D5DB; 
        }
        .btn:active { transform: translateY(1px); }
        
        .btn-primary {
            border: 1px solid #000000;
            background: #000000;
            color: #7ED956;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .btn-primary:hover { 
            background: #7ED956; 
            border-color: #7ED956;
            color: #000000;
            box-shadow: 0 4px 12px rgba(126,217,86,0.2); 
        }
        
        .chip { 
            font-size: 10px; 
            font-weight: 700;
            padding: 4px 8px; 
            border-radius: 0.125rem; 
            border: 1px solid #E5E7EB; 
            background: #F9FAFB; 
            color: #374151;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        .input {
            width: 100%;
            border-radius: 0.125rem;
            background: #FFFFFF;
            border: 1px solid #D1D5DB;
            padding: 0.6rem 1rem;
            font-size: 0.9rem;
            outline: none;
            color: #111827;
            transition: all 0.15s ease;
        }
        .input:hover {
            border-color: #9CA3AF;
        }
        .input:focus { 
            border-color: #000000; 
            box-shadow: 0 0 0 1px #000000; 
        }
        
        select.input {
            background-color: #FFFFFF;
        }
        
        .table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        .table th { 
            text-align: left; 
            font-size: 11px; 
            font-weight: 700;
            letter-spacing: 0.05em; 
            text-transform: uppercase; 
            color: #6B7280; 
            padding: 14px 16px; 
            background: #F9FAFB;
            border-bottom: 1px solid #E5E7EB;
        }
        .table td { 
            padding: 14px 16px; 
            border-bottom: 1px solid #E5E7EB; 
            vertical-align: middle; 
            color: #111827;
        }
        .table tr:last-child td { border-bottom: none; }
        .table tr:hover td { background: #F9FAFB; }
        
        .modal-backdrop { 
            background: rgba(0, 0, 0, 0.4); 
            backdrop-filter: blur(2px);
        }
        
        /* Scrollbar */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #F3F4F6; }
        ::-webkit-scrollbar-thumb { background: #D1D5DB; border-radius: 0; }
        ::-webkit-scrollbar-thumb:hover { background: #9CA3AF; }
        
        /* Disable bloat features for a truly clean view */
        .ambient-orb { display: none !important; }
        .glow { display: none !important; }
    </style>`;

let fixes = 0;
files.forEach(file => {
    let content = fs.readFileSync(file, 'utf8');
    
    if (content.match(styleRegex)) {
        content = content.replace(styleRegex, newStyle);
    }
    
    // Adjust rounded corners across all HTML classes
    content = content.replace(/rounded-full/g, 'rounded-sm');
    content = content.replace(/rounded-3xl/g, 'rounded-md');
    // We already have rounded-md, let's just make it all crisp
    content = content.replace(/rounded-2xl/g, 'rounded-md');
    content = content.replace(/rounded-\[2\.?.?rem\]/g, 'rounded-md');
    content = content.replace(/rounded-xl/g, 'rounded-md');
    content = content.replace(/rounded-lg/g, 'rounded-sm');

    // Reduce drop shadows and replace with border logic where possible, or extremely light shadows
    content = content.replace(/shadow-\[.*?\]/g, 'shadow-sm');
    content = content.replace(/shadow-xl/g, 'shadow-sm');
    content = content.replace(/shadow-lg/g, 'shadow-sm');
    content = content.replace(/shadow-2xl/g, 'shadow-md');

    // Make the gradient text in welcome a solid green for cleaner aesthetic
    content = content.replace(/class="text-gradient"/g, 'class="text-kurogreen"');
    
    // Convert button in welcome 'Mulai Kolaborasi' to match btn-primary aesthetic directly in Tailwind classes since inline styles were used originally
    content = content.replace(/bg-kurogreen text-kuro font-bold/g, 'border border-kuro bg-kuro text-kurogreen font-bold hover:bg-kurogreen hover:text-kuro');
    
    // Navigation buttons styling
    content = content.replace(/bg-gray-100\/50/g, 'bg-transparent');
    
    // Remove background ambient orb div cluster in welcome.blade.php
    content = content.replace(/<!-- Ambient Effects -->[\s\S]*?<\/div>\s*<\/div>/, '<!-- Ambient Effects Removed for Clean Aesthetic -->');

    fs.writeFileSync(file, content, 'utf8');
    fixes++;
});
console.log('Cleaned up theme in ' + fixes + ' files.');
