from pypdf import PdfReader, PdfWriter
import shutil

src = 'docs/diagrams/studimate_diagrams_a4.pdf'
shutil.copyfile(src, 'docs/diagrams/studimate_diagrams_a4_v2.pdf')
r = PdfReader(src)
names = ['page1_context.pdf', 'page2_use_case.pdf', 'page3_erd.pdf', 'page4_data_flow.pdf']
for page, name in zip(r.pages, names):
    w = PdfWriter()
    w.add_page(page)
    with open('docs/diagrams/' + name, 'wb') as f:
        w.write(f)
    print(name, 'written')
