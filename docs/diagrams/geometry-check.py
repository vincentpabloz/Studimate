import re, glob
F = (26, 37, 184, 260)
for f in sorted(glob.glob('docs/diagrams/*_a4.svg')):
    d = open(f, encoding='utf-8').read()
    bad = []
    for x, y, w, h in re.findall(r'<rect x="([\d.]+)" y="([\d.]+)" width="([\d.]+)" height="([\d.]+)"', d):
        x, y, w, h = map(float, (x, y, w, h))
        if x < F[0] or y < F[1] or x+w > F[2] or y+h > F[3]:
            bad.append(f'rect {x},{y} {w}x{h}')
    for x1, y1, x2, y2 in re.findall(r'<line x1="([\d.]+)" y1="([\d.]+)" x2="([\d.]+)" y2="([\d.]+)"', d):
        a = list(map(float, (x1, y1, x2, y2)))
        if a[0] < F[0] or a[1] < F[1] or a[2] < F[0] or a[3] < F[1] or a[0] > F[2] or a[1] > F[3] or a[2] > F[2] or a[3] > F[3]:
            bad.append(f'line {a}')
    print(f.split('\\')[-1], 'OK' if not bad else ' | '.join(bad))
