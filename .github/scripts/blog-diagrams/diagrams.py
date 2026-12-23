"""Blog diagrams (22). Flow: python3 diagrams.py . && mkdir -p png && node shot.js, then resize PNGs to 1200x675 WebP into assets/img/<slug>-diagram.webp. Edit the data (add(...) calls) to change a diagram."""
import html, json, pathlib, subprocess, sys

D = []
def add(slug, lang, before, alt, title, kind, cols, note=''):
    D.append(dict(slug=slug, lang=lang, before=before, alt=alt, title=title, kind=kind, cols=cols, note=note))

# kind: steps (numbered, arrows) | chain (operators between) | compare (vs) | cards
add('speed-to-lead-closet-companies','en','## What to say in the first text',
    'The 5-minute reply system for a new closet lead','The 5-minute reply system','steps',
    [('Instant auto text','From your business number'),('Alert to your phone','Name, zip, budget, project'),('Call within 5 minutes','If you can, otherwise the text buys time'),('2 follow-ups same day','One text, one call, different hours'),('1 more try next morning','Then stop')])
add('home-improvement-lead-generation-closets','en','## 7 sources compared',
    'Formula: total spent divided by jobs signed equals cost per signed job','The only formula you need','chain',
    [('Total spent on the source',''),('÷',''),('Jobs you signed from it',''),('=',''),('Cost per signed job','Track it by source for 90 days')])
add('how-to-choose-marketing-agency-closet-company','en','## Red flags',
    'Three things to check in any agency: ownership, results and contract','What to check before you sign','cards',
    [('You own it',['Ad account','Pixel','Contact list','Creative']),('They report real results',['Booked estimates','Cost per booked estimate','How leads are filtered','Follow-up speed']),('The contract is fair',['Plain language','Clear exit','Ad spend paid by you','No guaranteed sales'])])
add('facebook-ads-cost-closet-company','en','## How much should you spend per month?',
    'Example funnel from $1,500 of ad spend to 3 signed jobs','Working backwards: an example with round numbers','chain',
    [('$1,500','ad spend'),('→',''),('34','leads'),('→',''),('17','reached'),('→',''),('10','booked estimates'),('→',''),('3','signed jobs')],
    'Illustrative example, not a promise of results. Use your own numbers.')
add('google-business-profile-closet-companies','en','## Step 1: Set up the basics correctly',
    'Five steps to a Google Business Profile that brings calls','Five steps to a profile that brings calls','steps',
    [('Basics','Name, category, area, phone'),('Services','Each one with a description'),('Photos','Your own installs, monthly'),('Reviews','Ask, then reply to all'),('Weekly habits','15 minutes')])
add('local-seo-closet-companies','en','## 1. Start with your Google profile',
    'The pieces of local SEO for a closet company','The pieces of local SEO','steps',
    [('Google profile','Weeks to months'),('Service and city pages','Months'),('Consistent details','Months'),('Reviews and mentions','Ongoing'),('Helpful articles','Long term')])
add('crm-closet-companies-gohighlevel','en','## Options compared',
    'A closet lead pipeline from new lead to signed or lost','A simple closet pipeline','steps',
    [('New lead','Auto text sent'),('Contacted','Replied or called'),('Consultation booked','Reminders on'),('Estimate sent','Follow-up schedule'),('Signed or lost','Record the reason')])
add('follow-up-closet-estimate','en','## Scripts you can adapt',
    'Follow-up timeline after a closet estimate','Follow-up schedule after an estimate','steps',
    [('Same day','Text: thanks, proposal sent'),('Day 2 or 3','Call, then text'),('Day 5 to 7','Add something useful'),('Day 10 to 14','Friendly last check-in')])
add('qualify-closet-leads-questions','en','## Common mistakes',
    'Scoring closet leads A, B or C','Score every lead A, B or C','cards',
    [('A: book first',['In your area','Clear project','Realistic budget','Timeline within 3 months']),('B: nurture',['In your area','Interested','Budget or timeline vague','Follow up']),('C: decline or redirect',['Outside your area','Far from buying','Budget far below your range'])])
add('closet-ad-creative-what-to-show','en','## Common mistakes',
    'How to test closet ad creative without wasting budget','The creative test loop','steps',
    [('Make 3 to 5 ads','Different creative types'),('Same audience, same offer','Test only the creative'),('Run at least a week','Enough spend to compare'),('Judge by cost per booked estimate','Not likes'),('Keep the best, remix it','Refresh every few weeks')])
add('reduce-no-shows-closet-estimates','en','## 6. Make rescheduling easy',
    'Reminder sequence that reduces no-shows','The reminder sequence','steps',
    [('Right after booking','Confirmation with details'),('1 day before','Confirm or reschedule'),('Morning of','Name and arrival window'),('On the way','Heading your way')])
add('closet-partnerships-designers-realtors-builders','en','## How to start',
    'Four kinds of partners and what each one cares about','Who refers you, and what they care about','cards',
    [('Interior designers',['Quality and finishes','Clear client communication']),('Realtors',['Speed','Reliability','Fair pricing']),('Builders and remodelers',['On-time installs','Working around other trades']),('Home organizers',['A clear referral process'])])
add('facebook-ads-for-contractors','en','## 1. Targeting: smaller is usually better',
    'The six parts of a Facebook ad that books estimates','Six parts of an ad that books estimates','steps',
    [('Targeting','Your real radius'),('Creative','Your own work'),('Offer','An easy next step'),('Form','Filter before you drive'),('Budget','Enough to learn'),('Follow-up','Reply in minutes')])
add('facebook-ads-for-leads','en','## The questions that filter tire kickers',
    'From ad to booked estimate with a filtered lead form','From ad to booked estimate','steps',
    [('Ad with your own installs',''),('Instant form','Budget, timeline, zip code'),('Reply in 5 minutes',''),('Booked estimate','')])
add('facebook-ads-vs-boost-post','en','## When boosting is fine',
    'Boost post optimizes for likes, an Ads Manager campaign for leads','What each one optimizes for','compare',
    [('Boost post',['Likes, comments, views','No qualifying questions','Very limited testing','Cost per estimate unknown']),('Ads Manager campaign',['Leads or booked calls','Instant form with questions','Built-in A/B testing','Cost per booked estimate measured'])])
add('google-ads-vs-facebook-ads','en','## Why closets are a visual sale',
    'Google captures intent, Facebook and Instagram create discovery','Intent vs discovery','compare',
    [('Google',['Homeowner is searching now','High intent','Expensive clicks','Franchises compete with you']),('Facebook and Instagram',['Reach them before they search','Show your own work','Lower cost per lead','Needs a filter form'])])
add('is-angi-leads-worth-it','en','## Where Angi Leads helps a closet company',
    'Shared leads compared with leads that are only yours','Shared leads vs your own leads','compare',
    [('Shared lead',['Several pros get the same homeowner','Competing on price','You pay per lead, sold or not']),('Your own lead',['Only you get the homeowner','You control the offer','You judge it by cost per signed job'])])
add('angi-leads-en-espanol','es','## Cuándo sí te conviene Angi',
    'Lead compartido frente a lead que es solo tuyo','Lead compartido vs lead solo tuyo','compare',
    [('Lead compartido',['Varios profesionales reciben al mismo cliente','Compites por precio','Pagas por lead, vendas o no']),('Lead solo tuyo',['Solo tú recibes al cliente','Tú controlas la oferta','Lo mides por costo por closet vendido'])])
add('como-conseguir-clientes-negocio-closets','es','## 1. Anuncios en Facebook e Instagram con filtro',
    'Cinco fuentes de clientes para un negocio de closets','Cinco fuentes de clientes','steps',
    [('Anuncios con filtro','Volumen constante'),('Perfil de Google','Con reseñas'),('Referidos','Con sistema'),('Alianzas','Quien ya habla con tus clientes'),('Contenido','De tus propios trabajos')])
add('como-hacer-publicidad-en-facebook','es','## ¿Cuánto cuesta la publicidad en Facebook?',
    'Pasos para crear un anuncio que trae clientes de closets','De la campaña al cliente','steps',
    [('Campaña','Objetivo Clientes potenciales'),('Ubicación','Donde de verdad trabajas'),('Formulario','Presupuesto, fecha, zip code'),('Anuncios','Dos o tres distintos'),('Responder','En menos de 5 minutos')])
add('que-es-un-lead','es','## Los tipos de lead que vas a encontrar',
    'De lead a cliente: las cuatro etapas','De lead a cliente','steps',
    [('Lead','Dejó sus datos'),('Lead calificado','Presupuesto, zona y plazo'),('Estimate agendado','Aceptó que vayas a medir'),('Cliente','Firmó y pagó el depósito')])
add('thumbtack-en-espanol','es','## La alternativa: clientes que son solo tuyos',
    'Thumbtack y Angi: parecidos, ambos comparten solicitudes','Thumbtack y Angi, lado a lado','compare',
    [('Thumbtack',['Vende solicitudes de clientes','Las comparte con varios profesionales','Más control con el presupuesto semanal']),('Angi',['Vende solicitudes de clientes','Las comparte con varios profesionales','Suele tener más volumen en algunas zonas'])])

CSS = """
*{box-sizing:border-box;margin:0}
body{width:1600px;height:900px;background:radial-gradient(1200px 700px at 85% -10%,#1d2c63 0%,#0b1020 60%);color:#f2f5ff;font-family:Inter,'Inter Display',sans-serif;padding:0 80px;display:flex;flex-direction:column;justify-content:center}
h1{font-size:54px;font-weight:700;letter-spacing:-.025em;margin-bottom:12px}
.bar{width:90px;height:6px;border-radius:3px;background:linear-gradient(90deg,#5B82EA,#8DA9FF);margin-bottom:46px}
.row{display:flex;align-items:stretch;gap:18px;flex:none}
.box{flex:1;min-height:330px;background:#141b33;border:1px solid #2a3560;border-radius:22px;padding:34px 28px;display:flex;flex-direction:column;gap:12px}
.num{width:44px;height:44px;border-radius:50%;background:#5B82EA;color:#fff;font-weight:700;font-size:24px;display:flex;align-items:center;justify-content:center}
.head{font-size:32px;font-weight:700;letter-spacing:-.015em;line-height:1.15;color:#fff}
.sub{font-size:25px;line-height:1.35;color:#aab6e0}
ul{list-style:none;padding:0;display:flex;flex-direction:column;gap:12px;margin-top:6px}
li{font-size:29px;line-height:1.3;color:#d5dcf5;padding-left:26px;position:relative}
li:before{content:'';position:absolute;left:0;top:13px;width:11px;height:11px;border-radius:50%;background:#8DA9FF}
.op{display:flex;align-items:center;font-size:54px;color:#8DA9FF;font-weight:300}
.vs{align-self:center;font-size:30px;color:#8DA9FF;font-weight:700}
.big{font-size:64px;font-weight:800;letter-spacing:-.04em;color:#8DA9FF;line-height:1}
.chain .box{justify-content:center}
.chain .head.small{font-size:34px}
.note{margin-top:26px;font-size:22px;color:#8f9bc7}
"""
def page(d):
    k=d['kind']; parts=[]
    for i,c in enumerate(d['cols']):
        if k=='chain':
            if c[0] in ('÷','=','→','+'): parts.append(f'<div class="op">{c[0]}</div>'); continue
            big = len(c[0])<=7
            parts.append('<div class="box">'+(f'<div class="big">{html.escape(c[0])}</div>' if big else f'<div class="head small">{html.escape(c[0])}</div>')+(f'<div class="sub">{html.escape(c[1])}</div>' if c[1] else '')+'</div>')
        elif k=='steps':
            n=sum(1 for x in d['cols'][:i])+1
            parts.append(f'<div class="box"><div class="num">{n}</div><div class="head">{html.escape(c[0])}</div>'+(f'<div class="sub">{html.escape(c[1])}</div>' if c[1] else '')+'</div>')
            if i<len(d['cols'])-1: parts.append('<div class="op" style="font-size:40px">›</div>')
        else:
            parts.append(f'<div class="box"><div class="head">{html.escape(c[0])}</div><ul>'+''.join(f'<li>{html.escape(x)}</li>' for x in c[1])+'</ul></div>')
            if k=='compare' and i==0: parts.append('<div class="vs">vs</div>')
    note=f'<div class="note">{html.escape(d["note"])}</div>' if d['note'] else ''
    return f'<!doctype html><meta charset=utf-8><style>{CSS}</style><h1>{html.escape(d["title"])}</h1><div class=bar></div><div class="row {k}">{"".join(parts)}</div>{note}'

if __name__=='__main__':
    theme=pathlib.Path(sys.argv[1]); out=pathlib.Path('html'); out.mkdir(exist_ok=True)
    for d in D: (out/f'{d["slug"]}-diagram.html').write_text(page(d))
    json.dump(D,open('diagrams.json','w'),ensure_ascii=False,indent=1)
    print(len(D),'diagramas')
