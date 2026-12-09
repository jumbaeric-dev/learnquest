import re, sys, glob

class P:
    def __init__(s, src, consts, methods):
        s.t = s.tok(src); s.i = 0; s.consts = consts; s.methods = methods
    @staticmethod
    def tok(src):
        out=[]; i=0; n=len(src)
        while i<n:
            c=src[i]
            if c.isspace(): i+=1; continue
            if src.startswith('//',i): i=src.index('\n',i); continue
            if src.startswith('/*',i): i=src.index('*/',i)+2; continue
            if c=="'":
                j=i+1; b=[]
                while src[j]!="'":
                    if src[j]=='\\' and src[j+1] in "'\\": b.append(src[j+1]); j+=2
                    else: b.append(src[j]); j+=1
                out.append(('s',''.join(b))); i=j+1; continue
            if c=='"':
                j=i+1; b=[]
                while src[j]!='"':
                    if src[j]=='\\':
                        e=src[j+1]; b.append({'n':'\n','t':'\t','"':'"','\\':'\\','$':'$'}.get(e,'\\'+e)); j+=2
                    else:
                        if src[j]=='$': raise Exception('dollar sign in double-quoted string')
                        b.append(src[j]); j+=1
                out.append(('s',''.join(b))); i=j+1; continue
            m=re.match(r'\d+',src[i:])
            if m: out.append(('n',int(m.group()))); i+=len(m.group()); continue
            m=re.match(r'\$this->[A-Za-z_]\w*',src[i:])
            if m: out.append(('this',m.group()[7:])); i+=len(m.group()); continue
            m=re.match(r'self::[A-Za-z_]\w*',src[i:])
            if m: out.append(('self',m.group()[6:])); i+=len(m.group()); continue
            m=re.match(r'[A-Za-z_]\w*',src[i:])
            if m: out.append(('id',m.group())); i+=len(m.group()); continue
            if src.startswith('=>',i): out.append(('p','=>')); i+=2; continue
            out.append(('p',c)); i+=1
        return out
    def peek(s): return s.t[s.i] if s.i<len(s.t) else (None,None)
    def eat(s,v=None):
        k,x=s.t[s.i]
        if v is not None and x!=v: raise Exception(f'expected {v} got {x}')
        s.i+=1; return k,x
    def expr(s):
        v=s.atom()
        while s.peek()==('p','.'):
            s.eat(); r=s.atom(); v=str(v)+str(r)
        return v
    def atom(s):
        k,x=s.eat()
        if k in ('s','n'): return x
        if k=='id':
            return {'null':None,'true':True,'false':False}[x]
        if k=='p' and x=='[':
            items=[]; keyed={}
            while s.peek()!=('p',']'):
                v=s.expr()
                if s.peek()==('p','=>'): s.eat(); keyed[v]=s.expr()
                else: items.append(v)
                if s.peek()==('p',','): s.eat()
            s.eat(); return keyed if keyed else items
        if k=='this':
            s.eat('('); s.eat(')'); return s.methods[x]()
        if k=='self':
            if s.peek()==('p','('):
                s.eat(); args=[]
                while s.peek()!=('p',')'):
                    args.append(s.expr())
                    if s.peek()==('p',','): s.eat()
                s.eat(); return call(x,args)
            return s.consts[x]
        raise Exception(f'unexpected token {k} {x}')

SAFETY='Be kind and encouraging. Never ask for or accept real names, addresses, phone numbers, passwords, bank details, or photos. Stay on the lesson topic. If the child seems upset or unsafe, gently suggest talking to a trusted grown-up.'

def call(fn,a):
    if fn=='course': return dict(title=a[0],description=a[1],age_group=a[2],modules=a[3])
    if fn=='module': return dict(title=a[0],description=a[1],lessons=a[2])
    if fn=='lesson':
        acts=a[3]; q=0
        for x in acts:
            if x['type']=='quiz' and x['title'] is None: q+=1; x['title']=f'Quick Check {q}'
        return dict(title=a[0],summary=a[1],skills=a[2],activities=acts,minutes=a[4] if len(a)>4 else 8,xp=sum(x['xp'] for x in acts))
    if fn=='checkup': return call('lesson',[a[0],a[1],a[2],a[3],6])
    if fn=='story': return dict(type='story',title=a[0],xp=3,content=dict(story_text=a[1]))
    if fn=='video': return dict(type='video',title=a[0],xp=5,content=dict(transcript=a[1]))
    if fn=='quiz': return dict(type='quiz',title=a[4] if len(a)>4 else None,xp=5,content=dict(question=a[0],options=a[1],answer=a[2]))
    if fn=='project': return dict(type='project',title=a[0],xp=10,content=dict(project_description=a[1]+'\n\n'+'\n'.join(f'{i+1}. {s}' for i,s in enumerate(a[2]))))
    if fn=='aiChat': return dict(type='ai_chat',title=a[0],xp=8,content=dict(goal=a[1],system_prompt=a[3]+' '+SAFETY,instructions=a[2]))
    if fn=='challenge': return dict(type='coding_challenge',title=a[0],xp=10,content=dict(challenge=a[1]))
    raise Exception('unknown builder '+fn)

def load(path):
    src=open(path,encoding='utf-8').read().replace('\r','')
    consts={m.group(1):m.group(2).replace("\\'","'") for m in re.finditer(r"const (\w+) = '((?:[^'\\]|\\.)*)';",src)}
    methods={}
    def mk(body): return lambda: P(body,consts,methods).expr()
    for m in re.finditer(r'function (\w+)\(\): array\s*\{\s*return (.*?);\s*\}\s*(?=\n\s*(?:private|protected|public|\}|/\*\*))',src,re.S):
        methods[m.group(1)]=mk(m.group(2))
    slug=re.search(r"return '([a-z0-9-]+)';",src).group(1)
    return slug,methods['courses']()

def validate(courses,known):
    errs=[]; t=dict(modules=0,lessons=0,acts=0,xp=0)
    for ci,c in enumerate(courses):
        if c['age_group'] not in ('3-5','6-9','10-14'): errs.append(f'course {ci}: bad age group')
        for mi,m in enumerate(c['modules']):
            t['modules']+=1; seen=set()
            for li,l in enumerate(m['lessons']):
                p=f'c{ci}/m{mi}/l{li}'
                if 'summary' not in l or not l.get('title') or not l['summary']:
                    errs.append(p+': not a lesson (title/summary missing). Keys: '+', '.join(l.keys())); continue
                if l['title'] in seen: errs.append(p+': duplicate lesson '+l['title'])
                seen.add(l['title']); t['lessons']+=1
                for s in l['skills']:
                    if s not in known: errs.append(p+': unknown skill '+s)
                titles=set()
                for ai,a in enumerate(l['activities']):
                    ap=f'{p}/a{ai} ({a.get("title")})'; t['acts']+=1; t['xp']+=a['xp']
                    if a['title'] in titles: errs.append(ap+': duplicate activity title')
                    titles.add(a['title']); d=a['content']
                    if a['type']=='quiz':
                        o=d['options']; lab=[x.strip().lower() for x in o]
                        if not 2<=len(o)<=6: errs.append(ap+': needs 2-6 options')
                        if len(set(lab))!=len(lab): errs.append(ap+': options not distinct')
                        if not (isinstance(d['answer'],int) and 0<=d['answer']<len(o)): errs.append(ap+': answer index out of range')
                    if a['type']=='video' and len(d['transcript'])<10: errs.append(ap+': transcript too short')
                    if a['type']=='ai_chat':
                        if not 10<=len(d['goal'])<=500: errs.append(ap+': goal must be 10-500 chars')
    return errs,t

root=sys.argv[1]
sk=open(root+'/database/seeders/SkillSeeder.php',encoding='utf-8').read()+open(root+'/database/seeders/WorldSkillsSeeder.php',encoding='utf-8').read()
known=set(re.findall(r"'([A-Z][A-Za-z &,\-']+)'\s*=>",sk))
bad=0
for f in sorted(glob.glob(root+'/database/seeders/*.php')):
    if 'extends WorldContentSeeder' not in open(f,encoding='utf-8').read(): continue
    name=f.split('/')[-1]
    try: slug,courses=load(f)
    except Exception as e: print(f'{name}: COULD NOT PARSE ({e!r})'); bad+=1; continue
    errs,t=validate(courses,known)
    print(f"{name:55} {courses[0]['age_group']:>5}  lessons={t['lessons']} activities={t['acts']} xp={t['xp']}  {'OK' if not errs else 'ERRORS'}")
    for e in errs[:10]: print('     ',e)
    bad+=bool(errs)
sys.exit(1 if bad else 0)