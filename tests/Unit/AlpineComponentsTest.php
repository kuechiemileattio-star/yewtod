<?php

/*
 * Garde-fou (D79) : dans resources/js/components.js, une méthode appelée par un
 * événement (x-on) voit dans « this.$el » l'élément qui a reçu l'événement, pas
 * la racine x-data qui porte les data-*. C'est ce qui empêchait d'enregistrer le
 * texte des sections. Toute lecture doit passer par « this.$root ».
 */
it('ne lit jamais this.$el dans les composants Alpine', function () {
    $js = file_get_contents(resource_path('js/components.js'));
    $code = preg_replace('~/\*.*?\*/|//[^\n]*~s', '', $js);

    expect($code)->not->toContain('this.$el');
});

it('envoie le texte riche immédiatement quand le champ perd le focus', function () {
    $view = file_get_contents(resource_path('views/livewire/dashboard/content-editor.blade.php'));

    expect($view)->toContain('x-on:blur="flush"')
        ->and(file_get_contents(resource_path('js/components.js')))->toContain('flush()');
});

it('garde toutes les sections affichées : le sommaire fait défiler, il ne masque rien (D80)', function () {
    $js = file_get_contents(resource_path('js/components.js'));
    $toc = substr($js, strpos($js, "Alpine.data('sectionToc'"), 2500);

    expect($toc)->not->toContain('.hidden =')
        ->and($toc)->toContain('scrollIntoView');
});
