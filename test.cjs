const fs = require('fs'); 
const homeContent = fs.readFileSync('c:/xampp2/htdocs/pr/resources/views/home.blade.php', 'utf8'); 
const enContent = fs.readFileSync('c:/xampp2/htdocs/pr/resources/lang/en/messages.php', 'utf8'); 
const frContent = fs.readFileSync('c:/xampp2/htdocs/pr/resources/lang/fr/messages.php', 'utf8'); 
const regex = /__\('messages\.([^']+)'\)/g; 
let match; 
const keysInHome = new Set(); 
while ((match = regex.exec(homeContent)) !== null) { 
    keysInHome.add(match[1]); 
} 
const missingInEn = Array.from(keysInHome).filter(key => !enContent.includes("'" + key + "'")); 
const missingInFr = Array.from(keysInHome).filter(key => !frContent.includes("'" + key + "'")); 
console.log('Missing in EN:', missingInEn); 
console.log('Missing in FR:', missingInFr);
