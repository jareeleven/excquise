import re
good = """  const heroSubs = [
    "Soda Orange \u2014 L'\u00e9clat m\u00e9diterran\u00e9en, intense et rafra\u00eechissant.",
    "Soda Citron \u2014 Une fra\u00eecheur p\u00e9tillante, vive et naturelle.",
    "Soda Pomme Verte \u2014 Le croquant fruit\u00e9, l\u00e9ger et d\u00e9salt\u00e9rant.",
    "Soda Cassis \u2014 L'intensit\u00e9 fruit\u00e9e, profonde et gourmande.",
    "Soda Pomme Rouge \u2014 La douceur fruit\u00e9e, g\u00e9n\u00e9reuse et rafra\u00eechissante.",
    "Soda Bitter \u2014 Le caract\u00e8re affirm\u00e9, entre amertume et \u00e9l\u00e9gance."
  ];"""
for path in ['app.js','docs/app.js','wp-theme/exquise-1928/assets/js/app.js']:
    s=open(path,encoding='utf-8',errors='ignore').read()
    m=re.search(r'  const heroSubs = \[.*?\];',s,re.S)
    if m:
        s=s[:m.start()]+good+s[m.end():]
        open(path,'w',encoding='utf-8').write(s)
        print('fixed',path)
    else:
        print('NOT FOUND',path)
