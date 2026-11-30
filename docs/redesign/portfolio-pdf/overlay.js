const pp=require(process.argv[2]);
(async()=>{const b=await pp.launch({executablePath:'/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',headless:'new'});
const p=await b.newPage();await p.goto('file://'+process.argv[3],{waitUntil:'networkidle0'});await p.evaluateHandle('document.fonts.ready');
await p.pdf({path:process.argv[4],width:'11.6933in',height:'8.2633in',printBackground:true,omitBackground:true});await b.close();})();
