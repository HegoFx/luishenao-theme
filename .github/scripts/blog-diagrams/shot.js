const {chromium}=require('playwright');const fs=require('fs');
(async()=>{const b=await chromium.launch();const p=await b.newPage({viewport:{width:1600,height:900}});
for(const f of fs.readdirSync('html').filter(x=>x.endsWith('.html'))){await p.goto('file://'+process.cwd()+'/html/'+f);await p.screenshot({path:'png/'+f.replace('.html','.png')});}
await b.close();})();
