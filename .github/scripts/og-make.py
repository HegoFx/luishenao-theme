from PIL import Image, ImageDraw, ImageFont
import sys
src={'es':'assets/img/og-es.jpg','en':'assets/img/og-en.jpg'}
orig=Image.open('/tmp/og/orig-es.jpg').convert('RGB')  # same photo in both
bg=orig.getpixel((20,20))
FD='/usr/share/fonts/opentype/inter/'
def f(n,s): return ImageFont.truetype(FD+n,s)
txt={'es':('Meta Ads para negocios','de custom closets en USA','Homeowners prefiltrados','Tarifa fundador USD 699/mes (regular USD 999)'),
     'en':('Meta Ads for custom','closet companies in the US','Pre-qualified homeowners','Founder rate $699/mo (regular $999)')}
for lg in ('es','en'):
    W,H=1200,630
    out=Image.new('RGB',(W,H),bg)
    ph=orig.crop((715,0,1200,630))
    mask=Image.new('L',(485,630),255)
    ramp=Image.linear_gradient('L').rotate(90,expand=True).resize((110,630))
    mask.paste(ramp,(0,0))
    out.paste(ph,(715,0),mask)
    d=ImageDraw.Draw(out)
    d.text((60,88),'LUIS HENAO',font=f('InterDisplay-Black.otf',94),fill=(17,17,17))
    t=txt[lg]
    d.text((60,255),t[0],font=f('InterDisplay-Bold.otf',42),fill=(17,17,17))
    d.text((60,306),t[1],font=f('InterDisplay-Bold.otf',42),fill=(17,17,17))
    d.text((60,498),t[2],font=f('Inter-Medium.otf',25),fill=(51,97,255))
    d.text((60,538),t[3],font=f('Inter-Medium.otf',25),fill=(51,97,255))
    out.save(f'/tmp/og/new-{lg}.jpg',quality=88)
