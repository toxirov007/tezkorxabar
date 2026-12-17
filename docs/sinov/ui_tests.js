const { chromium } = require('playwright');
const B='http://127.0.0.1:8000';const R=[];
const rec=(no,area,steps,expected,actual,ok)=>R.push({no,area,steps,expected,actual,ok});
(async()=>{const b=await chromium.launch();
// 14.1 three widths
const pages=['/','/yangiliklar','/yangilik/1','/ruknlar','/rukn/sport','/mualliflar','/muallif/1','/aloqa','/haqida','/kirish'];
const admin=['/admin','/admin/yangiliklar','/admin/yangiliklar/20','/admin/yangiliklar/yangi','/admin/tahrir-navbati','/admin/fayllar','/admin/ruknlar','/admin/mualliflar','/admin/foydalanuvchilar','/admin/xabarlar'];
let bad=[];let n=0;
for(const w of [360,768,1280]){const ctx=await b.newContext({viewport:{width:w,height:800}});const p=await ctx.newPage();
 await p.goto(B+'/kirish');await p.fill('#l-email','admin');await p.fill('#l-password','admin');await Promise.all([p.waitForNavigation(),p.press('#l-password','Enter')]);
 for(const u of pages.concat(admin)){await p.goto(B+u);n++;const sw=await p.evaluate(()=>document.documentElement.scrollWidth);if(sw>w)bad.push(u+'@'+w+'='+sw);}
 await ctx.close();}
rec('14.1','Interfeys','20 ta sahifani (10 ommaviy, 10 boshqaruv) 360, 768 va 1280 px kenglikda ochish','Gorizontal aylantirish paydo bo‘lmaydi',`${n} ta ochilish; kenglikdan oshganlar: ${bad.length? bad.join(', '):'yo‘q'}`,bad.length===0);
// 14.2 keyboard login
{const p=await b.newPage();await p.goto(B+'/kirish');let found=false;
 for(let i=0;i<40;i++){await p.keyboard.press('Tab');if(await p.evaluate(()=>document.activeElement.id)==='l-email'){found=true;break;}}
 const outline=await p.evaluate(()=>getComputedStyle(document.activeElement).outlineStyle);
 await p.keyboard.type('muharrir@tezkorxabar.uz');await p.keyboard.press('Tab');await p.keyboard.type('Muharrir2026');
 await Promise.all([p.waitForNavigation(),p.keyboard.press('Enter')]);
 rec('14.2','Interfeys (klaviatura)','Faqat Tab, matn kiritish va Enter bilan tizimga kirish','Fokus ko‘rinadi, forma klaviaturadan yuboriladi',`Tab bilan email maydoniga yetildi: ${found}; fokus chizig‘i: ${outline}; kirishdan keyin manzil: ${new URL(p.url()).pathname}`,found&&outline!=='none'&&p.url().endsWith('/admin'));
 await p.close();}
// 14.3 JS validation contact
{const p=await b.newPage();let posted=false;p.on('request',r=>{if(r.method()==='POST')posted=true});await p.goto(B+'/aloqa');
 await p.fill('#c-name','A');await p.fill('#c-email','notogri-email');await p.fill('#c-message','qisqa');await p.click('main form[data-validate] button[type=submit]');await p.waitForTimeout(300);
 const errs=await p.$$eval('.maydon-xato, .xato-matn, [data-error]',e=>e.map(x=>x.textContent.trim()).filter(Boolean));
 rec('14.3','JavaScript validatsiya','Aloqa formasida qisqa ism, noto‘g‘ri email va qisqa xabar bilan “Yuborish”','So‘rov serverga ketmaydi, maydonlar yonida xato chiqadi',`POST yuborildi: ${posted}; xatolar: ${errs.length} ta (${errs.slice(0,2).join(' / ')})`,!posted&&errs.length>=2);
 await p.close();}
// 14.4 reading time + 14.5 live filter
{const ctx=await b.newContext();const p=await ctx.newPage();await p.goto(B+'/kirish');await p.fill('#l-email','muxbir@tezkorxabar.uz');await p.fill('#l-password','Muxbir2026');await Promise.all([p.waitForNavigation(),p.press('#l-password','Enter')]);
 await p.goto(B+'/admin/yangiliklar/yangi');await p.fill('#n-body',Array(540).fill('so‘z').join(' '));await p.waitForTimeout(200);
 const t=(await p.textContent('#n-reading')).trim();
 rec('14.4','JavaScript hisoblash','Yangilik matniga 540 so‘z yozish','So‘zlar soni va o‘qish vaqti (180 so‘z/daqiqa → 3 daqiqa) darhol hisoblanadi',t,/540/.test(t)&&/3/.test(t));
 await ctx.close();}
{const ctx=await b.newContext();const p=await ctx.newPage();await p.goto(B+'/kirish');await p.fill('#l-email','admin');await p.fill('#l-password','admin');await Promise.all([p.waitForNavigation(),p.press('#l-password','Enter')]);
 await p.goto(B+'/admin/ruknlar');const all=await p.$$eval('#rukn-jadvali tbody tr',r=>r.length);await p.fill('#rb-q','spo');await p.waitForTimeout(200);
 const vis=await p.$$eval('#rukn-jadvali tbody tr',r=>r.filter(x=>x.offsetParent!==null).length);
 rec('14.5','JavaScript filtr','Ruknlar jadvalidagi tezkor qidiruvga “spo” yozish','Sahifani yangilamasdan faqat mos qatorlar qoladi',`Jami ${all} qator, ko‘rinayotgani ${vis}`,all>1&&vis===1);
 await ctx.close();}
console.log(R.map(r=>(r.ok?'PASS ':'FAIL ')+r.no+' '+r.actual).join('\n'));
require('fs').writeFileSync('./tests_ui.json',JSON.stringify(R,null,1));
await b.close();})();
