<?php

const STUDIMATE_COURSES = [
    'BS Psychology',
    'Criminology',
    'BS Elementary Education',
    'BS Secondary Education',
    'Accountancy',
    'Other',
];

function isStudimateCourse(string $course): bool
{
    return in_array($course, STUDIMATE_COURSES, true);
}

function studimateMajorProgramSuggestions(): array
{
    return array_values(array_filter(
        STUDIMATE_COURSES,
        static fn(string $course): bool => $course !== 'Other'
    ));
}

function studimateCourseLabel(string $course, ?string $courseOther = null): string
{
    if ($course === 'Other' && trim((string)$courseOther) !== '') {
        return trim((string)$courseOther);
    }
    return isStudimateCourse($course) ? $course : 'Other';
}

function mapLegacyMajorToCourse(string $major): array
{
    $value = mb_strtolower(trim($major));
    if ($value === '') {
        return ['Other', null];
    }
    if (str_contains($value, 'psycholog') || in_array($value, ['bs psych', 'psych'], true)) {
        return ['BS Psychology', null];
    }
    if (str_contains($value, 'criminolog') || in_array($value, ['crim', 'bs crim'], true)) {
        return ['Criminology', null];
    }
    if (str_contains($value, 'elementary education') || in_array($value, ['beed', 'b.e.e.d.'], true)) {
        return ['BS Elementary Education', null];
    }
    if (str_contains($value, 'secondary education') || in_array($value, ['bsed', 'b.s.e.d.'], true)) {
        return ['BS Secondary Education', null];
    }
    if (str_contains($value, 'account') || in_array($value, ['bsa', 'bs accountancy'], true)) {
        return ['Accountancy', null];
    }
    return ['Other', mb_substr(trim($major), 0, 150)];
}

function studimateTitleIconClass(string $title): string
{
    $value=mb_strtolower(trim($title),'UTF-8');

    $rules=[
        ['fa-brain', ['psychology','psych','mental','behavior','neuroscience','cognitive']],
        ['fa-square-root-variable', ['math','mathematics','algebra','geometry','calculus','statistics','trigonometry','equation','arithmetic']],
        ['fa-dna', ['biology','biolog','photosynthesis','genetics','anatomy','botany','zoology','cell']],
        ['fa-flask-vial', ['chemistry','chemical','organic','biochemistry','laboratory','experiment']],
        ['fa-atom', ['physics','physical','mechanics','electricity','quantum','astronomy']],
        ['fa-shield-halved', ['cyber','security','network','hacking','information technology','technology']],
        ['fa-laptop-code', ['computer','programming','coding','software','data','algorithm','coding','it']],
        ['fa-chart-line', ['economics','finance','accounting','erp','business','management','marketing','analytics']],
        ['fa-scale-balanced', ['law','legal','jurisprudence','criminal','criminology','constitution','ethics']],
        ['fa-landmark', ['history','political','government','social studies','civics','geography','world']],
        ['fa-globe', ['geography','earth','environment','international','world']],
        ['fa-heart-pulse', ['health','medical','medicine','nursing','anatomy','first aid','nutrition']],
        ['fa-palette', ['art','arts','drawing','painting','design','creativity','visual']],
        ['fa-music', ['music','musical','rhythm','instrument']],
        ['fa-book-open', ['english','literature','reading','writing','grammar','language','literacy']],
        ['fa-graduation-cap', ['education','teaching','pedagogy','elementary','secondary','school']],
        ['fa-calculator', ['number','finance','account','calculation']],
    ];

    foreach($rules as [$icon,$keywords]){
        foreach($keywords as $keyword){
            if(str_contains($value,$keyword)){
                return $icon;
            }
        }
    }
    return 'fa-book-open';
}
