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

let fixes = 0;
files.forEach(file => {
    let content = fs.readFileSync(file, 'utf8');
    let original = content;

    // Body tag cleanup - making sure all backgrounds are light and text is dark
    // Strip bg-[#...], bg-black, bg-gray-900 etc. from body tags
    content = content.replace(/<body([^>]*)class="([^"]*)"/gi, (match, p1, classes) => {
        // Remove dark background classes
        let newClasses = classes
            .replace(/bg-\[#[0-9a-fA-F]+\]/g, '') // removes bg-[#05050A]
            .replace(/bg-black/g, '')
            .replace(/text-black/g, '') // we will re-add a consistent one
            .replace(/text-white/g, '')
            .replace(/selection:bg-purple-500\/30/g, '')
            .replace(/\s+/g, ' ').trim();
        
        // Ensure no leftover bg-gray-900 etc
        newClasses = newClasses.replace(/bg-gray-\d+/g, '');

        if (!newClasses.includes('bg-[#FAFAFA]')) {
            newClasses = 'bg-[#FAFAFA] text-kuro selection:bg-kurogreen selection:text-black ' + newClasses;
        }
        return `<body${p1}class="${newClasses.trim()}"`;
    });

    // Remove text-black where it accidentally destroys contrast inside dark buttons or navs
    // For example, in nav links '<a href="/jasa-website" class="text-sm font-medium text-black">Jasa Website</a>'
    // My script previously changed text-white to text-black. If it's a link, text-kuro or text-gray-800 is fine, but text-kuro inside green button breaks?
    // btn-primary is black background, green text: `color: #7ED956;` in CSS. Tailwind text-black on the button would override it.
    
    // Quick cleanup of the html class again
    content = content.replace(/<html(.*?)class="([^"]*)"/gi, (match, p1, p2) => {
        let cleanClass = p2.replace(/dark/g, '').trim();
        return `<html${p1}` + (cleanClass ? ` class="${cleanClass}"` : '') + '>';
    });

    if (content !== original) {
        fs.writeFileSync(file, content, 'utf8');
        fixes++;
    }
});
console.log('Fixed body backgrounds in ' + fixes + ' files.');
