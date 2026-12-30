import pathlib,sys
OUT=pathlib.Path(sys.argv[1]); U='https://grozex.com/wp-content/uploads/2026/12/'
TA=U+'work-transcript-api.jpg'; SC=U+'work-soldcomps.jpg'
ADDR='House 8, Road 1, Future Town, Mohammadpur, Dhaka'; MAIL='hello@grozex.com'
def ic(n,s=24):
    t=pathlib.Path(f'/tmp/mk/node_modules/lucide-static/icons/{n}.svg').read_text(); t=t[t.index('<svg'):]
    return ' '.join(t.replace('width="24"',f'width="{s}"').replace('height="24"',f'height="{s}"').split())
CSS='''.site-header,.site-footer,.ast-mobile-header-wrap,#masthead,#colophon,.entry-header{display:none!important}
html{scroll-behavior:smooth}@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}}
.ast-container,.site-content .ast-container{max-width:100%!important;padding:0!important}#primary,.entry-content,.site-main>article,.ast-article-single,.ast-separate-container .ast-article-single{margin:0!important;padding:0!important;max-width:100%!important}
.gz{--ink:#0f172a;--mut:#52607a;--em:#10b981;--emd:#047857;--in:#4f46e5;--tint:#f3f5fb;--line:#e3e7f1;font-family:Manrope,system-ui,sans-serif;color:var(--ink);font-size:16px;line-height:1.65;background:#fff}
.gz *{box-sizing:border-box}.gz>*{max-width:none!important;margin-left:0!important;margin-right:0!important}
.entry-content .gz a,.gz a{text-decoration:none!important}.gz :where(a){color:inherit}
.gz ul,.gz ol{list-style:none;margin:0;padding:0}.gz p{margin:0 0 16px}
.gz h1,.gz h2,.gz h3{font-family:inherit;color:inherit;font-weight:800;line-height:1.15;margin:0 0 14px;letter-spacing:-.025em;text-wrap:balance}
.gz h1{font-size:clamp(36px,4.8vw,62px)}.gz h2{font-size:clamp(28px,3.1vw,40px)}.gz h3{font-size:20px;letter-spacing:-.01em}
.gz .w{width:min(1180px,100% - 40px);margin:0 auto}.gz .sec{padding:88px 0}.gz .tint{background:var(--tint)}.gz .dark{background:var(--ink);color:#fff}
.gz .head{max-width:640px;margin-bottom:42px}.gz .head p,.gz .mut{color:var(--mut)}.gz .dark p{color:#b8c2da}
.gz .nav{border-bottom:1px solid var(--line);background:#fff;position:relative;z-index:20}.gz .nav .w{display:flex;align-items:center;justify-content:space-between;gap:20px;min-height:76px}
.gz .logo{font-size:27px;font-weight:800;letter-spacing:-.04em}
.gz .menu{display:flex;gap:28px;font-weight:700;font-size:15px;align-items:center}.gz .menu>li{position:relative;padding:8px 0}.gz .menu a:hover,.gz .menu a.on{color:var(--in)}
.gz .drop{position:absolute;left:-18px;top:100%;background:#fff;border:1px solid var(--line);border-radius:12px;padding:10px 18px;width:300px;box-shadow:0 18px 40px -20px rgba(15,23,42,.35);display:none}.gz .drop a{display:block;padding:8px 0}
.gz .menu>li:hover .drop,.gz .menu>li:focus-within .drop{display:block}
.gz details.mob{display:none;margin:0}
.gz .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:48px;padding:12px 22px;border-radius:10px;font-weight:800;background:var(--in);color:#fff;border:2px solid var(--in)}.gz .btn:hover{background:#4338ca;color:#fff}
.gz .btn.line{background:transparent;color:var(--ink);border-color:#c9d0e0}.gz .btn.line:hover{border-color:var(--ink)}
.gz .dark .btn.line{color:#fff;border-color:#475569}
.gz a:focus-visible,.gz summary:focus-visible,.gz input:focus-visible+label{outline:3px solid var(--em);outline-offset:3px}
.gz .acts{display:flex;gap:12px;flex-wrap:wrap;margin-top:28px}
.gz .hero .w{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center;padding:84px 0}.gz .hero p{font-size:19px;color:var(--mut);max-width:520px;margin:6px 0 0}
.gz .shots{position:relative;aspect-ratio:1/.86}.gz .shots a{position:absolute;width:86%;border:1px solid var(--line);border-radius:14px;overflow:hidden;background:#fff;box-shadow:0 30px 60px -30px rgba(15,23,42,.45)}
.gz .shots img{display:block;width:100%;aspect-ratio:16/9.6;object-fit:cover;object-position:top}.gz .shots a:first-child{left:0;top:0}.gz .shots a:last-child{right:0;bottom:0}
.gz .shots span{display:block;padding:9px 14px;font-weight:800;font-size:14px;border-top:1px solid var(--line)}
.gz .tri{display:grid;grid-template-columns:repeat(3,1fr)}.gz .tri>div{padding:52px 36px;border-left:1px solid #26324b}.gz .tri>div:first-child{border-left:0;padding-left:0}
.gz .tri h2{font-size:clamp(44px,5.4vw,70px);color:var(--em);margin:0 0 12px}.gz .tri>div:nth-child(2) h2{color:#a5b4fc}.gz .tri>div:nth-child(3) h2{color:#fff}
.gz .tri li a{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:12px 0;border-top:1px solid #26324b;font-weight:700}.gz .tri li a:hover{color:var(--em)}
.gz .rows a{display:grid;grid-template-columns:44px 1fr 1.5fr 24px;gap:22px;align-items:center;padding:26px 0;border-top:1px solid var(--line)}.gz .rows li:last-child a{border-bottom:1px solid var(--line)}
.gz .rows svg{color:var(--in)}.gz .rows h3{margin:0}.gz .rows p{margin:0;color:var(--mut)}.gz .rows a:hover h3{color:var(--in)}
.gz .two{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:start}
.gz .work{display:block;border:1px solid var(--line);border-radius:16px;overflow:hidden;background:#fff}.gz .work img{display:block;width:100%;aspect-ratio:16/9.4;object-fit:cover;object-position:top;border-bottom:1px solid var(--line)}.gz .work div{padding:22px 24px}.gz .work p{margin:0;color:var(--mut)}
.gz .tabs input{position:absolute;opacity:0}.gz .tabs label{display:inline-block;padding:11px 20px;border:1px solid #c9d0e0;border-radius:99px;font-weight:800;margin:0 8px 18px 0;cursor:pointer;background:#fff}
.gz .tabs input:checked+label{background:var(--emd);border-color:var(--emd);color:#fff}
.gz .tabs .pane{display:none}.gz #r1:checked~.p1,.gz #r2:checked~.p2,.gz #r3:checked~.p3{display:block}
.gz .checks li{display:flex;gap:12px;align-items:flex-start;padding:9px 0}.gz .checks svg{color:var(--em);flex:none;margin-top:3px}
.gz pre{background:#111c33;color:#dbe4ff;border:1px solid #26324b;border-radius:14px;padding:24px;font-size:13.5px;line-height:1.7;overflow:auto;margin:0}
.gz .steps{display:grid;grid-template-columns:repeat(5,1fr);gap:18px;counter-reset:s}.gz .steps li{border-top:3px solid var(--em);padding-top:16px;counter-increment:s}.gz .steps li:before{content:counter(s);font-weight:800;font-size:28px;color:var(--in)}.gz .steps h3{font-size:17px;margin:4px 0}.gz .steps p{font-size:14.5px;color:var(--mut)}
.gz .faq details{border-bottom:1px solid var(--line);padding:18px 0;margin:0}.gz .faq summary{font-weight:800;cursor:pointer}.gz .faq p{color:var(--mut);margin:10px 0 0}
.gz .cta{padding:72px 0;background:var(--ink);color:#fff}.gz .cta .w{display:flex;justify-content:space-between;align-items:center;gap:28px;flex-wrap:wrap}.gz .cta p{margin:0;color:#b8c2da}
.gz .foot{background:#0b1120;color:#a9b4ce;padding:60px 0 24px;font-size:15px}.gz .foot .cols{display:grid;grid-template-columns:1.5fr 1.2fr .8fr 1.2fr;gap:36px}.gz .foot strong{display:block;color:#fff;margin-bottom:10px}.gz .foot li{padding:4px 0}.gz .foot .end{border-top:1px solid #1e293b;margin-top:40px;padding-top:20px;font-size:13.5px}
.gz .phead{background:var(--tint);padding:76px 0}.gz .phead p{font-size:19px;color:var(--mut);max-width:640px;margin:0}
.gz .form{border:1px solid var(--line);border-radius:16px;padding:28px}.gz .wpcf7 input:not([type=submit]),.gz .wpcf7 textarea,.gz .wpcf7 select{width:100%;min-height:48px;border:1px solid #c9d0e0;border-radius:10px;background:#fff;padding:11px 14px;margin-top:6px}.gz .wpcf7 textarea{height:130px}.gz .wpcf7 label{font-weight:700;width:100%}.gz .wpcf7 input[type=submit]{background:var(--in);color:#fff;border:0;border-radius:10px;font-weight:800;padding:15px 28px;cursor:pointer}
.gz .prose{max-width:760px}.gz .prose h3{margin-top:30px}
@media(max-width:980px){.gz .menu,.gz .nav .w>.btn{display:none}.gz details.mob{display:block}.gz details.mob summary{list-style:none;cursor:pointer;padding:12px}.gz details.mob ul{position:absolute;left:0;right:0;top:100%;background:#fff;border-bottom:1px solid var(--line);padding:8px 20px 18px}.gz details.mob li a{display:block;padding:11px 0;font-weight:700}
.gz .hero .w,.gz .two,.gz .tri{grid-template-columns:1fr}.gz .hero .w{padding:52px 0;gap:36px}.gz .tri>div,.gz .tri>div:first-child{border-left:0;padding:34px 0}.gz .steps{grid-template-columns:1fr 1fr}.gz .foot .cols{grid-template-columns:1fr 1fr}}
@media(max-width:600px){.gz .sec{padding:60px 0}.gz .rows a{grid-template-columns:32px 1fr;gap:6px 14px}.gz .rows p{grid-column:2}.gz .rows a>span:last-child{display:none}.gz .steps,.gz .foot .cols{grid-template-columns:1fr}}'''
SV=[('search','seo','SEO and organic growth','Technical SEO, content and search visibility built around people who are ready to buy, not empty traffic.'),
('megaphone','digital-marketing','Digital marketing','Search ads, social campaigns and content, measured by the enquiries they bring.'),
('cloud','saas-development','SaaS development','Subscription software taken from first idea to a running product with accounts and billing.'),
('plug','web-scraping-api-development','Web scraping and API development','Data extraction, automation and documented APIs built around your workflow.'),
('code-xml','custom-software-development','Custom software development','Websites, online shops, business systems and project management tools made for how you work.')]
URL={s[1]:f'/services/{s[1]}/' for s in SV}; NAME={s[1]:s[2] for s in SV}
def header(cur):
    on=lambda u:' class="on"' if u==cur else ''
    drop=''.join(f'<li><a href="{URL[s[1]]}">{s[2]}</a></li>' for s in SV)
    rest=[('School software','/school-management-software/'),('Our work','/portfolio/'),('About','/about/'),('Contact','/contact/')]
    li=''.join(f'<li><a href="{u}"{on(u)}>{t}</a></li>' for t,u in rest)
    return (f'<header class="nav"><div class="w"><a class="logo" href="/">Grozex</a><ul class="menu"><li><a href="/services/"{on("/services/")}>Services</a><ul class="drop">{drop}</ul></li>{li}</ul>'
      f'<a class="btn" href="/contact/">Start a project</a><details class="mob"><summary aria-label="Menu">{ic("menu",26)}</summary><ul><li><a href="/services/">Services</a></li>{li}</ul></details></div></header>')
def footer():
    col=lambda h,l:f'<div><strong>{h}</strong><ul>'+''.join(f'<li><a href="{u}">{t}</a></li>' for t,u in l)+'</ul></div>'
    return (f'<footer class="foot"><div class="w"><div class="cols"><div><a class="logo" href="/" style="color:#fff">Grozex</a><p>Software and digital marketing company in Dhaka.</p></div>'
      +col('Services',[(s[2],URL[s[1]]) for s in SV])+col('Company',[('School software','/school-management-software/'),('Our work','/portfolio/'),('About','/about/'),('Contact','/contact/'),('Privacy policy','/privacy-policy/')])
      +f'<div><strong>Office</strong><p>{ADDR}</p><a href="mailto:{MAIL}">{MAIL}</a></div></div><div class="end">© Grozex</div></div></footer>')
def head(h,p=''): return f'<div class="head"><h2>{h}</h2>'+(f'<p>{p}</p>' if p else '')+'</div>'
def checks(l): return '<ul class="checks">'+''.join(f'<li>{ic("check",18)}<span>{t}</span></li>' for t in l)+'</ul>'
def work(img,url,t,d): return f'<a class="work" href="{url}" target="_blank" rel="noopener"><img src="{img}" alt="{t} website" loading="lazy"><div><h3>{t}</h3><p>{d}</p></div></a>'
WORK='<div class="two">'+work(TA,'https://transcriptapi.org/','Transcript API','Our software product that returns transcripts from video, social and podcast platforms through one API.')+work(SC,'https://soldcomps.co/','SoldComps','Our software product that gives developers and resellers eBay sold-price data through an API.')+'</div>'
STEPS=[('Discover','We learn about your business, your users and what success means.'),('Design','You see the screens and the plan, with scope and price, before we build.'),('Build','We develop in stages and show you progress.'),('Launch','We test, deploy and set up tracking.'),('Improve','We watch how people use it and make it better.')]
def process(): return '<section class="sec tint"><div class="w">'+head('How a project runs')+'<ol class="steps">'+''.join(f'<li><h3>{t}</h3><p>{d}</p></li>' for t,d in STEPS)+'</ol></div></section>'
def faq(l): return '<div class="faq">'+''.join(f'<details><summary>{q}</summary><p>{a}</p></details>' for q,a in l)+'</div>'
def faqsec(l): return '<section class="sec"><div class="w two">'+head('Common questions')+faq(l)+'</div></section>'
def cta(h='Tell us what you want to build',p='Send a short brief. We will reply with questions, a plan and a price.',b='Start a project',u='/contact/'):
    return f'<section class="cta"><div class="w"><div><h2>{h}</h2><p>{p}</p></div><a class="btn" href="{u}">{b}</a></div></section>'
def phead(h,p,acts=''): return f'<section class="phead"><div class="w"><h1>{h}</h1><p>{p}</p>{acts}</div></section>'
ROLES=[('Administrator',['Daily overview of attendance, fees due and pending requests','Charge fees by class, take payments and print receipts','Holiday calendar with Bangladesh public holidays','Publish exams, print marksheets, post notices']),
('Teacher',['Take attendance by class and date','Enter marks or mark a student absent','Class teachers see and print results for the whole class']),
('Student',['This month\'s attendance, latest result and fees due','Profile and ID card','Print marksheets and receipts','Request a correction, leave or certificate'])]
def tabs():
    h=''.join(f'<input type="radio" name="role" id="r{i}"{" checked" if i==1 else ""}><label for="r{i}">{n}</label>' for i,(n,_) in enumerate(ROLES,1))
    return '<div class="tabs">'+h+''.join(f'<div class="pane p{i}">{checks(l)}</div>' for i,(_,l) in enumerate(ROLES,1))+'</div>'
CODE='<pre aria-label="Example API request and response">GET /v1/products?query=camera\nHost: api.example.com\nAuthorization: Bearer YOUR_API_KEY\n\n200 OK\n{\n  "results": [\n    { "title": "Example item", "price": 120.00,\n      "currency": "USD" }\n  ],\n  "next_page": "abc123"\n}</pre>'
APIPTS=['A clear, documented contract for every endpoint','Authentication, input validation and rate limits','Logging and monitoring after launch','Only public or properly authorized data sources']
def page(name,cur,body):
    h=f'<!-- wp:html -->\n<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&display=swap"><style>{CSS}</style><div class="gz">{header(cur)}<main>{body}</main>{footer()}</div>\n<!-- /wp:html -->'
    assert '\n\n' not in h.split('<pre')[0]
    (OUT/f'{name}.html').write_text(h)
# home
tri=''.join(f'<div><h2>{t}</h2><p>{d}</p><ul>'+''.join(f'<li><a href="{u}">{n}{ic("arrow-up-right",18)}</a></li>' for n,u in l)+'</ul></div>' for t,d,l in [
 ('Build','Software your business can run on.',[('Custom software',URL['custom-software-development']),('SaaS development',URL['saas-development']),('School software','/school-management-software/')]),
 ('Grow','Traffic that turns into enquiries.',[('SEO',URL['seo']),('Digital marketing',URL['digital-marketing'])]),
 ('Automate','Less manual work, better data.',[('Web scraping and APIs',URL['web-scraping-api-development'])])])
rows='<ul class="rows">'+''.join(f'<li><a href="{URL[k]}"><span>{ic(i,30)}</span><h3>{n}</h3><p>{d}</p><span>{ic("arrow-up-right",20)}</span></a></li>' for i,k,n,d in SV)+'</ul>'
home=('<section class="hero"><div class="w"><div><h1>We build your software and bring it customers</h1><p>Grozex is a Dhaka company for software, SEO and digital marketing. We also run our own software products.</p><div class="acts"><a class="btn" href="/contact/">Start a project</a><a class="btn line" href="/portfolio/">See our work</a></div></div>'
 f'<div class="shots"><a href="https://transcriptapi.org/" target="_blank" rel="noopener"><img src="{TA}" alt="Transcript API, a product we run"><span>Transcript API, our product</span></a><a href="https://soldcomps.co/" target="_blank" rel="noopener"><img src="{SC}" alt="SoldComps, a product we run"><span>SoldComps, our product</span></a></div></div></section>'
 f'<section class="dark"><div class="w tri">{tri}</div></section>'
 f'<section class="sec"><div class="w">{head("Services","Pick one, or let one team handle all of it.")}{rows}</div></section>'
 f'<section class="sec tint"><div class="w two"><div>{head("School management software","One web system for administrators, teachers and students.")}<div class="acts"><a class="btn" href="/school-management-software/#demo">Request a demo</a></div></div><div>{tabs()}</div></div></section>'
 f'<section class="dark sec"><div class="w two"><div>{head("APIs with contracts, not loose endpoints")}{checks(APIPTS)}</div>{CODE}</div></section>'
 f'<section class="sec"><div class="w">{head("Products we run","We use what we offer: these are our own live products.")}{WORK}</div></section>'
 +process()+faqsec([('How long does a project take?','It depends on scope. You get a timeline with the plan, before work starts.'),('How is the price set?','We quote after understanding what you need, based on a written scope.'),('Do you work with clients outside Bangladesh?','Yes. Tell us your time zone when you write to us.'),('What should I send first?','What your business does, what you need and when you need it.')])+cta())
page('home','/',home)
page('services','/services/',phead('Services','Build, grow and automate with one delivery team.')+f'<section class="sec"><div class="w">{rows}</div></section>'+process()+cta())
# service pages
DATA={
'seo':('SEO that brings buyers, not just visits','We fix what stops search engines reading your site, then publish what your buyers search for.',
 ['Your site does not show up when people search for what you sell','Traffic arrives but nobody contacts you','You do not know which pages or keywords matter'],
 ['Technical audit and fixes','Keyword research and site structure','On-page optimisation','Content planning and writing','Link and authority work','Search Console and analytics reporting'],
 [('Can you promise the first position?','No. Nobody controls search rankings. We report what changed and what it brought.'),('How soon will I see results?','SEO usually takes months. We show progress from the technical fixes and content as we go.')]),
'digital-marketing':('Marketing measured by enquiries','Paid and social campaigns planned around who you want to reach, with tracking set up first.',
 ['Money goes into boosted posts with no clear return','Ads bring clicks but no leads','Nobody knows which channel works'],
 ['Search ad campaigns','Social media campaigns','Content and creatives','Remarketing','Landing page improvement','Tracking and reporting'],
 [('Is the ad spend included?','Ad spend is paid to the platform and is separate from our fee.'),('What do you need from us?','Your offer, your audience, a budget and access to your ad and analytics accounts.')]),
'saas-development':('From product idea to running SaaS','We design, build and operate subscription software, and we run our own products the same way.',
 ['An idea with no clear first version','A prototype that breaks with real users','Billing, accounts and usage limits still missing'],
 ['Product discovery and MVP scope','UX design and prototype','Architecture and database design','Accounts, billing and usage limits','Integrations and testing','Deployment, monitoring and support'],
 [('What should the first version include?','Only what a paying user needs to get value. We help you cut the rest.'),('Which tools do you use?','Our work includes Python, FastAPI, PostgreSQL, WordPress and Railway. We choose by what the product needs.')]),
'web-scraping-api-development':('Data pipelines and APIs you can rely on','Scheduled extraction from public or authorized sources, cleaned and delivered through a documented API.',
 ['Someone copies the same data by hand every day','A script breaks and nobody notices','Systems that need to share data cannot'],
 ['Web data extraction','Scheduling and monitoring','Cleaning and normalisation','REST API design and documentation','Authentication and rate limits','Third-party integrations'],
 [('Can you collect any data?','No. We work with publicly accessible or properly authorized sources and do not bypass access restrictions.'),('What do we receive?','The data through an API or files, with documentation.')]),
'custom-software-development':('Software shaped around your work','Websites, online shops, business systems and project management tools.',
 ['Work is spread across spreadsheets and chat','Off-the-shelf tools do not fit your process','Your website is slow or hard to update'],
 ['Company and business websites','Online shops','Management and business systems','Project management tools','Mobile-friendly web applications','Support and improvements'],
 [('Can you improve software we already have?','Send us the details. We review it and tell you whether to improve or rebuild.'),('Will we be able to update the website ourselves?','Tell us what you need to change and we plan the editing tools around that.')])}
for k,(h,p,pr,cap,q) in DATA.items():
    proof=''
    if k in('saas-development','web-scraping-api-development'): proof=f'<section class="sec"><div class="w">{head("Products we run")}{WORK}</div></section>'
    if k=='web-scraping-api-development': proof=f'<section class="dark sec"><div class="w two"><div>{head("What a delivered API includes")}{checks(APIPTS)}</div>{CODE}</div></section>'+proof
    page(k,'/services/',phead(h,p,'<div class="acts"><a class="btn" href="/contact/">Start a project</a></div>')+f'<section class="sec"><div class="w two"><div>{head("Sound familiar?")}{checks(pr)}</div><div>{head("What we do")}{checks(cap)}</div></div></section>'+proof+process()+faqsec(q)+cta())
def school(form):
    return (phead('School management software','Attendance, fees, exams, results and notices in one web system for your school.','<div class="acts"><a class="btn" href="#demo">Request a demo</a><a class="btn line" href="#features">See features</a></div>')
     +f'<section class="sec" id="features"><div class="w two">{head("What each person can do","Everyone signs in from a browser and sees their own work.")}{tabs()}</div></section>'
     +f'<section class="sec tint" id="demo"><div class="w two"><div>{head("Request a demo","Tell us about your institution and we will arrange a walkthrough.")}</div><div class="form">{form}</div></div></section>')
FORM=sys.argv[2] if len(sys.argv)>2 else '0'
page('school','/school-management-software/',school(f'[contact-form-7 id="{FORM}"]'))
page('portfolio','/portfolio/',phead('Our work','Products we run and software we have built.')+f'<section class="sec"><div class="w">{WORK}</div></section><section class="sec tint"><div class="w two">{head("School management software","A web system for administrators, teachers and students, built for a school in Bangladesh.")}<div><div class="acts" style="margin:0"><a class="btn" href="/school-management-software/">See the features</a></div></div></div></section>'+cta())
page('about','/about/',phead('About Grozex','A software and digital marketing company based in Mohammadpur, Dhaka.')+f'<section class="sec"><div class="w two"><div>{head("What we do")}<p class="mut">We build websites, software and APIs for businesses, help them get found through SEO and marketing, and run software products of our own.</p></div><div>{head("How we work with you")}{checks(["A written scope and price before building","Progress you can see while we build","Plain reporting on what was done","Support after launch"])}</div></div></section>'+process()+cta())
info=f'<ul class="checks"><li>{ic("map-pin",20)}<span>{ADDR}</span></li><li>{ic("mail",20)}<a href="mailto:{MAIL}">{MAIL}</a></li></ul>'
page('contact','/contact/',phead('Start a project','Tell us what you need and when you need it.')+f'<section class="sec"><div class="w two"><div>{head("Reach us","Include your business, what you need and your expected timeline.")}{info}</div><div class="form">[contact-form-7 id="1229" title="Contact form 1"]</div></div></section>')
old=pathlib.Path('/home/claude/portfolio/wordpress/pages/privacy-policy.html').read_text()
prose=old[old.index('<div class="w prose">')+len('<div class="w prose">'):]; prose=prose[:prose.index('</div></section>')]
page('privacy-policy','/privacy-policy/',phead('Privacy policy','How we handle the information you send us.')+f'<section class="sec"><div class="w prose">{prose}</div></section>')
