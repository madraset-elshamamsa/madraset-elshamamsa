<?php
/** Explicit curriculum mapping. Names are reviewed fallbacks for legacy course keys.
 * Do not infer a child's stage from a birthday, a roster, or a course they browse.
 */
return [
    ['key'=>'nursery', 'level_label'=>'المستوى الأول', 'short_level_label'=>'الأول', 'label'=>'حضانة', 'short_label'=>'حضانة', 'icon'=>'fas fa-seedling',
        'suffixes'=>['nursery', 'kindergarten'], 'names'=>['حضانة']],
    ['key'=>'primary-1-2', 'level_label'=>'المستوى الثاني', 'short_level_label'=>'الثاني', 'label'=>'أولى وثانية ابتدائي', 'short_label'=>'أولى وثانية', 'icon'=>'fas fa-leaf',
        'suffixes'=>['primary-1-2'], 'names'=>['أولى وثانية ابتدائي', 'أولى وتانية ابتدائي']],
    ['key'=>'primary-3-4', 'level_label'=>'المستوى الثالث', 'short_level_label'=>'الثالث', 'label'=>'ثالثة ورابعة ابتدائي', 'short_label'=>'ثالثة ورابعة', 'icon'=>'fas fa-book-open',
        'suffixes'=>['primary-3-4'], 'names'=>['ثالثة ورابعة ابتدائي', 'تالتة ورابعة ابتدائي']],
    ['key'=>'primary-5-6', 'level_label'=>'المستوى الرابع', 'short_level_label'=>'الرابع', 'label'=>'خامسة وسادسة ابتدائي', 'short_label'=>'خامسة وسادسة', 'icon'=>'fas fa-compass',
        'suffixes'=>['primary-5-6'], 'names'=>['خامسة وسادسة ابتدائي']],
    ['key'=>'preparatory-secondary', 'level_label'=>'المستوى الخامس', 'short_level_label'=>'الخامس', 'label'=>'إعدادي وثانوي', 'short_label'=>'إعدادي وثانوي', 'icon'=>'fas fa-star',
        'suffixes'=>['e3dady', 'preparatory', 'secondary'], 'names'=>['إعدادي', 'اعدادي', 'إعدادي وثانوي', 'ثانوي']],
];
